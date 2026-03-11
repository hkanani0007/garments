<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Api\BaseApiController;

use App\Models\User;
use App\Models\BankDetail;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends BaseApiController
{
    /**
     * Helper to store media using Spatie MediaLibrary
     */
    protected function storeMediaFile($model, $file, $name)
    {
        if ($file) {
            // Clear existing media in the collection to replace it
            $model->clearMediaCollection($name);
            
            if (is_array($file)) {
                foreach ($file as $value) {
                    $model->addMedia($value)->toMediaCollection($name);
                }
            } else {
                $model->addMedia($file)->toMediaCollection($name);
            }
        }
        return true;
    }

    // ========================================================================
    // 1. REGISTER
    // POST /v1/auth/register
    // ========================================================================
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'                => 'required|string|max:255',
            'email'               => 'required|string|email|max:255|unique:users,email',
            'mobile'              => 'required|string|max:15|unique:users,mobile_number',
            'password'            => 'required|string|min:6',
            'account_holder_name' => 'required|string|max:255',
            'account_number'      => 'required|string|max:255',
            'ifsc_code'           => 'required|string|size:11',
            'aadhar_front'        => 'required|image|max:5120',
            'aadhar_back'         => 'required|image|max:5120',
            'passbook_images'   => 'required|image|max:5120',
        ], [
            'email.email'             => 'Enter a valid email',
            'mobile.size'             => 'Mobile number must be 10 digits',
            'aadhar_front.required'   => 'Aadhar front image is required',
            'ifsc_code.size'          => 'IFSC code must be 11 characters',
            '*.max'                   => 'File size exceeds the 5MB limit',
            'email.unique'            => 'An account with this email or mobile already exists',
            'mobile.unique'           => 'An account with this email or mobile already exists',
        ]);

        if ($validator->fails()) {
            // If duplicate
            $errors = $validator->errors();
            if ($errors->has('email') && str_contains($errors->first('email'), 'already exists') || 
                $errors->has('mobile') && str_contains($errors->first('mobile'), 'already exists')) {
                return response()->json([
                    'success' => false,
                    'message' => 'An account with this email or mobile already exists'
                ], 409);
            }
            
            // File size
            foreach($errors->all() as $err) {
                if (str_contains($err, '5MB limit')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'File size exceeds the 5MB limit'
                    ], 413);
                }
            }

            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => collect($errors->messages())->map(fn($e) => $e[0])
            ], 400);
        }

        try {
            DB::beginTransaction();

            $user = User::create([
                'full_name'     => $request->name,
                'email'         => $request->email,
                'mobile_number' => $request->mobile,
                'password'      => Hash::make($request->password),
                'user_type'     => 'worker',
                'status'        => 0, // Pending Verification
            ]);

            $bankDetail = BankDetail::create([
                'user_id'             => $user->id,
                'account_holder_name' => $request->account_holder_name,
                'account_number'      => $request->account_number,
                'ifsc_code'           => $request->ifsc_code,
                'status'              => 'pending',
            ]);

            // Upload files
            $this->storeMediaFile($user, $request->file('aadhar_front'), 'aadhar_front');
            $this->storeMediaFile($user, $request->file('aadhar_back'), 'aadhar_back');

            if ($request->hasFile('passbook_images')) {
                $this->storeMediaFile($bankDetail, $request->file('passbook_images'), 'passbook_images');
            }

            DB::commit();

            $user->load(['media', 'bankDetail.media']);
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Registration successful. Awaiting admin approval.',
                'data'    => [
                    'token' => $token,
                    'user'  => new UserResource($user)
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Internal server error',
                'error'   => env('APP_DEBUG') ? $e->getMessage() : null
            ], 500);
        }
    }

    // ========================================================================
    // 2. LOGIN
    // POST /v1/auth/login
    // ========================================================================
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
        ], [
            'email.required' => 'Email is required',
            'password.min'   => 'Password must be at least 6 characters'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => collect($validator->errors()->messages())->map(fn($e) => $e[0])
            ], 400);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password'
            ], 401);
        }

        // Check if blocked (status = 3 => blocked / suspended)
        if ($user->status == 3) {
            return response()->json([
                'success' => false,
                'message' => 'Your account has been suspended. Contact support.'
            ], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data'    => [
                'token'        => $token,
                'access_token' => $token, // For frontend compatibility
                'user'         => new UserResource($user->load(['media', 'bankDetail.media']))
            ]
        ], 200);
    }

    // ========================================================================
    // 3. ME (Profile)
    // GET /v1/auth/me
    // ========================================================================
    public function me(Request $request)
    {
        $user = $request->user()->load(['media', 'bankDetail.media']);

        return response()->json([
            'success' => true,
            'message' => 'User fetched',
            'data'    => new UserResource($user)
        ], 200);
    }

    // ========================================================================
    // 4. RESUBMIT DOCUMENTS
    // PUT /v1/auth/resubmit
    // ========================================================================
    public function resubmit(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'aadhar_front'    => 'nullable|image|max:5120',
            'aadhar_back'     => 'nullable|image|max:5120',
            'passbook_images' => 'nullable|image|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => collect($validator->errors()->messages())->map(fn($e) => $e[0])
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Update documents if new files are provided
            // Replacing only the documents that have been uploaded in this request
            if ($request->hasFile('aadhar_front')) {
                $this->storeMediaFile($user, $request->file('aadhar_front'), 'aadhar_front');
            }

            if ($request->hasFile('aadhar_back')) {
                $this->storeMediaFile($user, $request->file('aadhar_back'), 'aadhar_back');
            }

            if ($request->hasFile('passbook_images')) {
                $bankDetail = $user->bankDetail;
                if (!$bankDetail) {
                    $bankDetail = BankDetail::create(['user_id' => $user->id, 'status' => 'pending']);
                }
                $this->storeMediaFile($bankDetail, $request->file('passbook_images'), 'passbook_images');
            }

            // Set user status to pending (0)
            $user->status = 0;
            $user->reject_reason = null;
            $user->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Documents resubmitted. Awaiting admin review.',
                'data'    => [
                    'status' => 'pending'
                ]
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Internal server error',
                'error'   => env('APP_DEBUG') ? $e->getMessage() : null
            ], 500);
        }
    }

    // ========================================================================
    // 5. REFRESH TOKEN
    // POST /v1/auth/refresh-token
    // ========================================================================
    public function refreshToken(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string',
        ]);

        if ($validator->fails()) {
             return response()->json([
                'success' => false,
                'message' => 'Validation failed'
            ], 400);
        }

        $tokenStr = $request->input('token');
        $tokenModel = PersonalAccessToken::findToken($tokenStr);

        if (!$tokenModel || !$tokenModel->tokenable) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired refresh token'
            ], 401);
        }

        $user = $tokenModel->tokenable;
        $tokenModel->delete();

        $newToken = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Token refreshed',
            'data'    => [
                'token' => $newToken
            ]
        ], 200);
    }

    // ========================================================================
    // 6. LOGOUT
    // POST /v1/auth/logout
    // ========================================================================
    public function logout(Request $request)
    {
        if ($request->user()) {
            $request->user()->currentAccessToken()->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ], 200);
    }

    // ========================================================================
    // 7. FORGOT PASSWORD
    // POST /v1/auth/forgot-password
    // ========================================================================
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $status = \Illuminate\Support\Facades\Password::sendResetLink($request->only('email'));

        if ($status === \Illuminate\Support\Facades\Password::RESET_LINK_SENT) {
            return response()->json(['success' => true, 'message' => __($status)]);
        }

        return response()->json(['success' => false, 'message' => __($status), 'errors' => ['email' => [__($status)]]], 400);
    }

    // ========================================================================
    // 8. RESET PASSWORD
    // POST /v1/auth/reset-password
    // ========================================================================
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = \Illuminate\Support\Facades\Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(\Illuminate\Support\Str::random(60));
                $user->save();

                event(new \Illuminate\Auth\Events\PasswordReset($user));
            }
        );

        if ($status === \Illuminate\Support\Facades\Password::PASSWORD_RESET) {
            return response()->json(['success' => true, 'message' => __($status)]);
        }

        return response()->json(['success' => false, 'message' => __($status), 'errors' => ['email' => [__($status)]]], 400);
    }
}
