<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductCollection;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\Categories;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\ProductResource;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Dedoc\Scramble\Attributes\PathParameter;



class ProductController extends BaseController
{

    public function index(Request $request): JsonResponse
    {
        $search = $request->input('search');
        $per_page = $request->input('per_page', 10);
        $sort_by = $request->input('sort_by', 'id');
        $sort_order = $request->input('sort_order', 'asc');
        $query = Product::with('category')
            ->where(function ($query) use ($search) {
                if ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('code', 'like', '%' . $search . '%');
                }
            });
        $query->orderBy($sort_by, $sort_order);
        $data = $query->paginate($per_page);


        return $this->sendResponse(
            ProductResource::collection($data),
            'Products retrieved successfully'
        );
    }

    public function filterByCategory(): JsonResponse
    {
        $categoryId = app('category_id');

        if (!$categoryId) {
            return $this->sendError('Category header required', []);
        }

        $data = Product::with('category')
            ->where('category_id', $categoryId)
            ->get();

        return $this->sendResponse(ProductResource::collection($data), 'Products filtered by category retrieved successfully');
    }



    public function store(Request $request): JsonResponse
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'code' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'required|boolean',
            'user_created_id' => 'required|exists:users,id',
            'img_url' => 'nullable|url'

        ]);
        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->error());
        }

        $product = Product::create($validator->validate());

        return $this->sendResponse(new ProductResource($product), 'Product added Successfully');
    }

    #[PathParameter('id', description: "Search by id", type: 'integer',)]
    public function show($id): JsonResponse
    {
        $product =  Product::find($id);

        if (is_null($product)) {
            return $this->sendError('Product Not Found');
        }

        return $this->sendResponse(new ProductResource($product), 'Product retrive Succesfully');
    }


    public function update(Request $request, Product $product): JsonResponse
    {
        $validator = validator::make($request->all(), [
            'name' => 'required|string',
            'code' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'required|boolean',
            'user_created_id' => 'required|exists:users,id',
            'img_url' => 'nullable|url'
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation', $validator->errors());
        }

        $validatedData = $validator->validated();

        $product->update($validatedData);

        return $this->sendResponse(new ProductResource($product), 'Product Updated');
    }


    public function destroy(Product $product): JsonResponse
    {
        $product->delete();


        return $this->sendResponse([], 'Product Deleted');
    }
}