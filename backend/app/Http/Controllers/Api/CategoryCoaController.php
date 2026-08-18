<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryCoaRequest;
use App\Http\Requests\UpdateCategoryCoaRequest;
use App\Http\Resources\CategoryCoaResource;
use App\Models\CategoryCoa;
use Illuminate\Http\Request;

class CategoryCoaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = CategoryCoa::orderBy('name')->get();

        return response()->json([
            'success' => true,
            'message' => 'Categories found.',
            'data'    => CategoryCoaResource::collection($categories),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryCoaRequest $request)
    {
        $category = CategoryCoa::create($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Category created successfully.',
            'data'    => new CategoryCoaResource($category),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(CategoryCoa $categoryCoa)
    {
        return response()->json([
            'success' => true,
            'message' => 'Category found.',
            'data'    => new CategoryCoaResource($categoryCoa),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryCoaRequest $request, CategoryCoa $categoryCoa)
    {
        $categoryCoa->update($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully.',
            'data'    => new CategoryCoaResource($categoryCoa),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CategoryCoa $categoryCoa)
    {
        if ($categoryCoa->chartOfAccounts()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Category cannot be deleted because it is still being used in Chart of Accounts.',
            ], 422);
        }


        $categoryCoa->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully.',
        ]);
    }
}
