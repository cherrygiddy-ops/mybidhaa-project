<?php

namespace Botble\Ecommerce\Services\Products;

use Botble\Base\Facades\BaseHelper;
use Botble\Ecommerce\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class GetProductService
{
    public function getProduct(
        Request $request,
        $category = null,
        $brand = null,
        array $with = [],
        array $withCount = [],
        array $conditions = []
    ): Collection|LengthAwarePaginator {
        $num = $request->integer('num') ?: $request->integer('per-page') ?: $request->input('per_page');

        if (! $num) {
            $num = (int) theme_option('number_of_products_per_page', 12);
        }

        $keyword = $request->input('q') ?: $request->input('keyword') ?: $request->input('search');

        if ($keyword) {
            // ✅ Try Meilisearch first
            $results = Product::search(BaseHelper::stringify($keyword))->paginate($num);

            if ($results->total() > 0) {
                return $results;
            }
        }

        // 🔄 Fallback: normal Eloquent query
        $query = Product::query()
            ->with($with)
            ->withCount($withCount);

        if ($category) {
            $query->where('category_id', $category);
        }

        if ($brand) {
            $query->where('brand_id', $brand);
        }

        if (! empty($conditions)) {
            $query->where($conditions);
        }

        // 📌 Filtering
        $filters = [];
        if ($category) {
            $filters[] = 'category_id = ' . (int) $category;
        }
        if ($brand) {
            $filters[] = 'brand_id = ' . (int) $brand;
        }
        if ($request->filled('status')) {
            $filters[] = 'status = ' . (int) $request->input('status');
        }
        if ($request->filled('is_featured')) {
            $filters[] = 'is_featured = ' . (int) $request->input('is_featured');
        }

        if (! empty($filters)) {
            $query->whereRaw(implode(' AND ', $filters));
        }

        // 📌 Sorting
        $sortBy = $request->input('sort_by', 'created_at'); // default field
        $sortDir = $request->input('sort_dir', 'desc');     // default direction

        $allowedSorts = ['created_at', 'price', 'name', 'updated_at'];
        $allowedDirs  = ['asc', 'desc'];

        if (in_array($sortBy, $allowedSorts) && in_array(strtolower($sortDir), $allowedDirs)) {
            $query->orderBy($sortBy, $sortDir);
        }

        return $query->paginate($num);
    }
}
