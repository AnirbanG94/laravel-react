<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\ErrorService;
use App\Models\Merchant;

class MerchantController extends Controller
{
    // Only allow authenticated users
    

    /**
     * Merchant listing
     */
    public function index()
    {
        try {
            $merchants = Merchant::all(); // you can add pagination
            return view('merchant.index', compact('merchants'));
        } catch (\Exception $e) {
            Log::error('Merchant listing error', ['exception' => $e->getMessage()]);
            return back()->withErrors(['message' => 'Unable to fetch merchants']);
        }
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('merchant.create');
    }

    /**
     * Store merchant (AJAX)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:merchants,email',
            'phone' => 'nullable|string',
        ]);

        try {
            $merchant = Merchant::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Merchant created successfully',
                'data' => $merchant
            ], 201); // HTTP Created
        } catch (\Exception $e) {
            Log::error('Merchant creation failed', ['exception' => $e->getMessage()]);

            $error = ErrorService::get('SERVER_INTERNAL_ERROR');
            return response()->json([
                'success' => false,
                'message' => $error['message']
            ], $error['status']);
        }
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $merchant = Merchant::find($id);

        if (!$merchant) {
            return redirect()->route('merchant.index')->withErrors([
                'message' => 'Merchant not found'
            ]);
        }

        return view('merchant.edit', compact('merchant'));
    }

    /**
     * Update merchant (AJAX)
     */
    public function update(Request $request, $id)
    {
        $merchant = Merchant::find($id);

        if (!$merchant) {
            $error = ErrorService::get('USER_NOT_FOUND');
            return response()->json([
                'success' => false,
                'message' => $error['message']
            ], $error['status']);
        }

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:merchants,email,' . $id,
            'phone' => 'nullable|string',
        ]);

        try {
            $merchant->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Merchant updated successfully',
                'data' => $merchant
            ], 200);
        } catch (\Exception $e) {
            Log::error('Merchant update failed', ['exception' => $e->getMessage()]);

            $error = ErrorService::get('SERVER_INTERNAL_ERROR');
            return response()->json([
                'success' => false,
                'message' => $error['message']
            ], $error['status']);
        }
    }
}
