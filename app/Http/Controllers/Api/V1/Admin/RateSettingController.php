<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\RateSetting;
use Illuminate\Http\Request;

class RateSettingController extends Controller
{
    public function index()
    {
        $global = RateSetting::whereNull('product_id')->first();
        $overrides = RateSetting::whereNotNull('product_id')
            ->with('product:id,d_number,fabric_name,category')
            ->get()
            ->map(function ($rate) {
                return array_merge($rate->toArray(), [
                    'd_number' => $rate->product->d_number ?? '-',
                    'fabric_name' => $rate->product->fabric_name ?? '-',
                    'category' => $rate->product->category ?? '-',
                ]);
            });

        return response()->json([
            'success' => true,
            'data' => [
                'global' => $global,
                'overrides' => $overrides
            ]
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'kariger_rate' => 'required|numeric',
            'thread_cutting_rate' => 'required|numeric',
            'button_rate' => 'required|numeric',
            'handwork_rate' => 'required|numeric',
            'press_rate' => 'required|numeric',
        ]);

        if (empty($validated['product_id'])) {
            $rate = RateSetting::whereNull('product_id')->first();
            if ($rate) {
                $rate->update($validated);
            } else {
                $validated['created_by'] = $request->user()->id;
                $rate = RateSetting::create($validated);
            }
        } else {
            $rate = RateSetting::updateOrCreate(
                ['product_id' => $validated['product_id']],
                array_merge($validated, ['created_by' => $request->user()->id])
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Rates updated successfully.',
            'data' => $rate
        ]);
    }
}
