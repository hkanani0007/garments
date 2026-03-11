<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Helper to map status integer to string
     */
    private function mapStatus($status)
    {
        return match ((int)$status) {
            0 => 'pending',
            1 => 'approved',
            2 => 'rejected',
            3 => 'blocked',
            default => 'pending',
        };
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $aadharFront = $this->getFirstMedia('aadhar_front');
        $aadharBack = $this->getFirstMedia('aadhar_back');

        // Format aadhar response
        $idProof = [
            'aadhar_front' => $aadharFront ? [
                'url' => $aadharFront->getUrl(),
                'uploaded_at' => $aadharFront->created_at->toIso8601String(),
                'status' => $aadharFront->getCustomProperty('status', $this->mapStatus($this->status)), 
            ] : null,
            'aadhar_back' => $aadharBack ? [
                'url' => $aadharBack->getUrl(),
                'uploaded_at' => $aadharBack->created_at->toIso8601String(),
                'status' => $aadharBack->getCustomProperty('status', $this->mapStatus($this->status)),
            ] : null,
        ];

        // Format passbook response
        $passbookMedia = null;
        if ($this->relationLoaded('bankDetail') && $this->bankDetail) {
            $passbookMedia = $this->bankDetail->getFirstMedia('passbook_images');
        }

        $bankDetails = $this->whenLoaded('bankDetail', function() use ($passbookMedia) {
            return [
                'account_holder_name' => $this->bankDetail->account_holder_name,
                'account_number' => '****' . substr($this->bankDetail->account_number, -4),
                'ifsc_code' => $this->bankDetail->ifsc_code,
                'ifsc_verified' => $this->bankDetail->status === 'approved' || $this->bankDetail->status === 1,
                'passbook_images' => $passbookMedia ? [
                    'url' => $passbookMedia->getUrl(),
                    'uploaded_at' => $passbookMedia->created_at->toIso8601String(),
                    'status' => $this->bankDetail->status ?? 'pending',
                ] : null,
            ];
        });

        // Handle nested or absent bankDetail elegantly
        if ($this->relationLoaded('bankDetail') && !$this->bankDetail) {
            $bankDetails = null;
        }
        
        // Ensure "under_review" matches "pending"
        $statusStr = $this->mapStatus($this->status);

        if ($idProof['aadhar_front'] && $statusStr === 'pending') {
             $idProof['aadhar_front']['status'] = 'under_review';
        }
        if ($idProof['aadhar_back'] && $statusStr === 'pending') {
             $idProof['aadhar_back']['status'] = 'under_review';
        }

        if (is_array($bankDetails) && isset($bankDetails['passbook_images']) && $statusStr === 'pending') {
             $bankDetails['passbook_images']['status'] = 'under_review';
        }

        return [
            'id' => $this->id,
            'name' => $this->full_name,
            'email' => $this->email,
            'mobile' => $this->mobile_number,
            'role' => $this->user_type,
            'user_type' => $this->user_type, // For frontend compatibility
            'status' => $statusStr,
            'rejection_reason' => $this->reject_reason,
            'rejection_title' => $this->reject_reason ? 'Application Rejected' : null,
            'submitted_at' => $this->created_at->toIso8601String(),
            'reviewed_at' => (in_array($this->status, [1, 2]) && $this->updated_at) ? $this->updated_at->toIso8601String() : null,
            'id_proof' => $idProof,
            'bank_details' => $bankDetails,
        ];
    }
}
