<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Product::query()
            ->with(['vendor:id,store_name,slug', 'category:id,name,slug', 'brand:id,name,slug', 'images']);

        // Storefront only exposes published & approved products
        if (! $request->is('api/v1/admin/*')) {
            $query->published();
        }

        if ($search = $request->string('search')->trim()->value()) {
            $query->whereFullText(['name', 'short_description'], $search);
        }

        if ($categoryId = $request->integer('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($vendorId = $request->integer('vendor_id')) {
            $query->where('vendor_id', $vendorId);
        }

        if ($approval = $request->string('approval_status')->value()) {
            $query->where('approval_status', $approval);
        }

        return ProductResource::collection(
            $query->latest()->paginate($request->integer('per_page', 20))
        );
    }

    public function vendorIndex(Request $request): AnonymousResourceCollection
    {
        $vendor = $request->user()->vendor;
        abort_unless($vendor, 403, 'Vendor profile not found.');

        $products = Product::query()
            ->where('vendor_id', $vendor->id)
            ->with(['category:id,name,slug', 'brand:id,name,slug', 'images'])
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return ProductResource::collection($products);
    }

    public function show(Product $product): ProductResource
    {
        $product->load([
            'vendor:id,store_name,slug',
            'category:id,name,slug',
            'brand:id,name,slug',
            'images',
            'variants.attributeValues.attribute',
        ]);

        return new ProductResource($product);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_price' => ['nullable', 'numeric', 'gte:price'],
            'stock_qty' => ['integer', 'min:0'],
            'status' => ['in:draft,published,archived'],
        ]);

        $vendor = $request->user()?->vendor;
        $isAdmin = $request->user()?->hasAnyRole(['super-admin', 'admin', 'staff']);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(5));
        $data['vendor_id'] = $isAdmin ? $request->input('vendor_id') : $vendor?->id;
        $data['approval_status'] = $isAdmin ? 'approved' : 'pending';

        $product = Product::create($data);

        return (new ProductResource($product->load(['category', 'brand', 'vendor'])))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Product $product): ProductResource
    {
        $isAdmin = $request->user()?->hasAnyRole(['super-admin', 'admin', 'staff']);
        if (! $isAdmin) {
            abort_unless($product->vendor_id === $request->user()?->vendor?->id, 403);
        }

        $data = $request->validate([
            'category_id' => ['sometimes', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'name' => ['sometimes', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'compare_price' => ['nullable', 'numeric', 'min:0'],
            'stock_qty' => ['sometimes', 'integer', 'min:0'],
            'status' => ['sometimes', 'in:draft,published,archived'],
        ]);

        $product->update($data);

        return new ProductResource($product->fresh(['category', 'brand', 'vendor', 'images']));
    }

    public function updateApproval(Request $request, Product $product): ProductResource
    {
        $data = $request->validate([
            'approval_status' => ['required', 'in:pending,approved,rejected'],
            'rejection_reason' => ['nullable', 'string', 'required_if:approval_status,rejected'],
        ]);

        $product->update($data);

        return new ProductResource($product);
    }

    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json(['message' => 'Product archived successfully.']);
    }
}
