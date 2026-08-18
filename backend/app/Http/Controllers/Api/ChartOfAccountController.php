<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreChartOfAccountRequest;
use App\Http\Requests\UpdateChartOfAccountRequest;
use App\Http\Resources\ChartOfAccountResource;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;

class ChartOfAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $accounts = ChartOfAccount::with('category')
            ->orderBy('code')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Chart of accounts retrieved successfully.',
            'data'    => ChartOfAccountResource::collection($accounts),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreChartOfAccountRequest $request)
    {
        $account = ChartOfAccount::create($request->validated());
        $account->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Chart of account created successfully.',
            'data'    => new ChartOfAccountResource($account),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(ChartOfAccount $chartOfAccount)
    {
        $chartOfAccount->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Chart of account detail retrieved successfully.',
            'data'    => new ChartOfAccountResource($chartOfAccount),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateChartOfAccountRequest $request, ChartOfAccount $chartOfAccount)
    {
        $chartOfAccount->update($request->validated());
        $chartOfAccount->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Chart of account updated successfully.',
            'data'    => new ChartOfAccountResource($chartOfAccount),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ChartOfAccount $chartOfAccount)
    {
        if ($chartOfAccount->transactions()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This account cannot be deleted because it is still used in a transaction.',
            ], 422);
        }

        $chartOfAccount->delete();

        return response()->json([
            'success' => true,
            'message' => 'Chart of account deleted successfully.',
        ]);
    }
}
