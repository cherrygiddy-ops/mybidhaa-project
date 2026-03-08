<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use Botble\Ecommerce\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::query()
            ->where('status', 'published');

        if ($keyword = $request->query('keyword')) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        if ($categoryId = $request->query('category_id')) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('id', $categoryId);
            });
        }

        $perPage = min(max((int) $request->query('per_page', 12), 1), 50);

        $paginator = $query
            ->with(['categories:id,name,slug', 'slugable'])
            ->latest('id')
            ->paginate($perPage)
            ->appends($request->query());

        return response()->json([
            'data' => ProductResource::collection($paginator),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
                'last_page'    => $paginator->lastPage(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $product = Product::with(['categories:id,name,slug', 'slugable'])
            ->where('status', 'published')
            ->findOrFail($id);

        return response()->json([
            'data' => new ProductResource($product),
        ]);
    }
}
