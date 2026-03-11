<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserVerificationController extends Controller
{
    /**
     * Helper to map string statuses to integer constants
     */
    private function getStatusInt($status)
    {
        return match ($status) {
            'pending' => 0,
            'approved' => 1,
            'rejected' => 2,
            'blocked' => 3,
            default => null,
        };
    }

    /**
     * List all users with their documents and bank details
     */
    public function index(Request $request)
    {
        $query = User::with(['media', 'bankDetail.media'])
                     ->where('user_type', '!=', 'admin');

        // Optional role filter
        if ($request->filled('user_type')) {
            $query->where('user_type', $request->user_type);
        }

        // Global search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('mobile_number', 'like', "%{$search}%");
            });
        }

        // Tab count data (before applying status filter)
        $counts = [
            'all'      => (clone $query)->count(),
            'pending'  => (clone $query)->where('status', 0)->count(),
            'approved' => (clone $query)->where('status', 1)->count(),
            'rejected' => (clone $query)->where('status', 2)->count(),
        ];

        // Status Filter
        if ($request->filled('status') && $request->status !== 'all') {
            $statusInt = $this->getStatusInt($request->status);
            if ($statusInt !== null) {
                $query->where('status', $statusInt);
            }
        }

        // Pagination
        $perPage = $request->input('per_page', 15);
        $paginator = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => \App\Http\Resources\UserResource::collection($paginator->items()),
            'counts'  => $counts,
            'meta'    => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
            ]
        ]);
    }

    /**
     * Show single user with all documents
     */
    public function show($id)
    {
        $numericId = str_replace('usr_', '', $id);
        $user = User::with(['media', 'bankDetail.media'])->findOrFail($numericId);

        return response()->json([
            'success' => true,
            'data' => new \App\Http\Resources\UserResource($user)
        ]);
    }

    /**
     * Approve user
     * Sets status = 1 (Approved)
     */
    public function approve(Request $request, $id)
    {
        $request->validate([
            'user_type' => 'required|string',
        ]);

        $numericId = str_replace('usr_', '', $id);
        $user = User::findOrFail($numericId);
        $user->status = 1;
        $user->user_type = $request->user_type; // Set the selected role
        $user->reject_reason = null;
        $user->save();

        if ($user->bankDetail) {
            $user->bankDetail->update(['status' => 'approved']);
        }

        return response()->json([
            'success' => true,
            'message' => 'User approved successfully.',
            'data' => new \App\Http\Resources\UserResource($user)
        ]);
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'reason' => 'nullable|string',
            'step'   => 'nullable', // now supports string or array for multi-select
        ]);

        $numericId = str_replace('usr_', '', $id);
        $user = User::findOrFail($numericId);
        $user->status = 2; // User level rejected
        
        $reason = $request->reason ?? 'Rejected';
        $user->reject_reason = $reason;
        $user->save();

        // Parse steps into a generic array of lowercase strings
        $stepsRaw = is_array($request->step) ? $request->step : [$request->step];
        $steps = array_map(function($val) {
            return strtolower(str_replace([' ', '-'], '_', $val ?? ''));
        }, $stepsRaw);

        // Check if bank or personal details are rejected. If none specified, assume all.
        $hasBank = count(array_intersect(['bank', 'bank_details', 'bank_detail', 'passbook_images'], $steps)) > 0;
        $hasPersonal = count(array_intersect(['personal', 'personal_details', 'personal_detail', 'aadhar'], $steps)) > 0;
        
        if (empty(array_filter($steps))) {
            $hasBank = true;
            $hasPersonal = true;
        }

        // 1. Update Bank Details status mapped to "Bank Details" step
        if ($user->bankDetail) {
            $user->bankDetail->update(['status' => $hasBank ? 'rejected' : 'approved']);
        }

        // 2. Update Aadhar Images status mapped to "Personal Details" step
        // We set a custom property 'status' directly onto the Spatie Media record.
        $front = $user->getFirstMedia('aadhar_front');
        if ($front) {
            $front->setCustomProperty('status', $hasPersonal ? 'rejected' : 'approved');
            $front->save();
        }

        $back = $user->getFirstMedia('aadhar_back');
        if ($back) {
            $back->setCustomProperty('status', $hasPersonal ? 'rejected' : 'approved');
            $back->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'User rejected successfully.',
            'data' => new \App\Http\Resources\UserResource($user)
        ]);
    }
}
