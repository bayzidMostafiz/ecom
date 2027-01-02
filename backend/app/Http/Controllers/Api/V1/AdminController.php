<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function overview(): JsonResponse
    {
        return response()->json([
            'kpis' => [
                'total_users' => User::count(),
                'total_customers' => User::where('type', 'customer')->count(),
                'total_vendors' => Vendor::count(),
                'active_vendors' => Vendor::where('status', 'active')->count(),
                'pending_vendors' => Vendor::where('status', 'pending')->count(),
                'total_products' => Product::count(),
                'published_products' => Product::published()->count(),
                'pending_products' => Product::pendingApproval()->count(),
                'total_categories' => Category::count(),
                'total_brands' => Brand::count(),
            ],
            'recent_products' => Product::with(['vendor:id,store_name', 'category:id,name'])
                ->latest()
                ->limit(5)
                ->get(['id', 'vendor_id', 'category_id', 'name', 'sku', 'price', 'stock_qty', 'approval_status', 'status', 'created_at']),
            'recent_vendors' => Vendor::with('user:id,name,email')
                ->latest()
                ->limit(5)
                ->get(['id', 'user_id', 'store_name', 'slug', 'commission_rate', 'rating_avg', 'status', 'created_at']),
        ]);
    }

    public function vendors(Request $request): JsonResponse
    {
        $query = Vendor::with('user:id,name,email,phone')->withCount('products');

        if ($status = $request->string('status')->value()) {
            $query->where('status', $status);
        }

        if ($search = $request->string('search')->trim()->value()) {
            $query->where('store_name', 'like', "%{$search}%");
        }

        return response()->json($query->latest()->paginate($request->integer('per_page', 20)));
    }

    public function updateVendorStatus(Request $request, Vendor $vendor): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,under_review,active,rejected,suspended'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        if ($data['status'] === 'active' && ! $vendor->verified_at) {
            $data['verified_at'] = now();
        }

        $vendor->update($data);

        return response()->json(['data' => $vendor->fresh('user:id,name,email')]);
    }

    public function customers(Request $request): JsonResponse
    {
        $query = User::where('type', 'customer')->with('customerGroup:id,name,discount_percent');

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return response()->json($query->latest()->paginate($request->integer('per_page', 20)));
    }

    public function categories(): JsonResponse
    {
        $categories = Category::with('parent:id,name')
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();

        return response()->json(['data' => $categories]);
    }

    public function storeCategory(Request $request): JsonResponse
    {
        $data = $request->validate([
            'parent_id' => ['nullable', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(4));
        $category = Category::create($data);

        return response()->json(['data' => $category], 201);
    }

    public function destroyCategory(Category $category): JsonResponse
    {
        $category->delete();

        return response()->json(['message' => 'Category archived successfully.']);
    }
}
