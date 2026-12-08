<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::all();
        $requestedCategoryId = $request->query('category');
        $selectedCategoryId = null;

        if (is_string($requestedCategoryId) && ctype_digit($requestedCategoryId)) {
            $selectedCategory = $categories->first(
                static fn (Category $category): bool => (string) $category->id === $requestedCategoryId
            );

            $selectedCategoryId = $selectedCategory ? (string) $selectedCategory->id : null;
        }

        $requestedSearch = $request->query('search');
        $search = is_string($requestedSearch) ? trim($requestedSearch) : '';

        $products = Product::query()
            ->with('categoryRecord')
            ->when($selectedCategoryId !== null, function (Builder $query) use ($selectedCategoryId): void {
                $query->where('category', $selectedCategoryId);
            })
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $productQuery) use ($search): void {
                    $productQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('categoryRecord', function (Builder $categoryQuery) use ($search): void {
                            $categoryQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('id')
            ->get();

        return view('home.index', [
            'products' => $products,
            'categories' => $categories,
            'selectedCategoryId' => $selectedCategoryId,
            'search' => $search,
        ]);
    }
}
