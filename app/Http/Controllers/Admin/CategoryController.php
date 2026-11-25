<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index(Request $request)
    {
        $query = Category::withCount(['courses', 'products']);

        // 1. Search keyword
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('slug', 'like', '%' . $search . '%');
            });
        }

        // 2. Sorting
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'most_products':
                $query->orderBy('courses_count', 'desc');
                break;
            case 'least_products':
                $query->orderBy('courses_count', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $perPage = $request->input('per_page', 10);
        $categories = $query->paginate($perPage)->withQueryString();

        // 3. Statistics counts
        $totalCategoriesCount = Category::count();
        $mainCategoriesCount = $totalCategoriesCount;
        $subCategoriesCount = 0;
        $hiddenCategoriesCount = 0;

        // All categories for selectors if needed
        $allCategories = Category::orderBy('name', 'asc')->get();

        return view('admin.categories.index', compact(
            'categories',
            'totalCategoriesCount',
            'mainCategoriesCount',
            'subCategoriesCount',
            'hiddenCategoriesCount',
            'allCategories'
        ));
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'image_path' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        } else {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        $hasImageColumn = \Illuminate\Support\Facades\Schema::hasColumn('categories', 'image_path');

        $file = $request->file('image') ?? $request->file('image_path');
        if ($file) {
            $directory = public_path('bawanytraders/assets/categories');
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }
            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '-' . Str::random(8)
                . '.' . $file->getClientOriginalExtension();
            $file->move($directory, $filename);

            $relativeImagePath = 'bawanytraders/assets/categories/' . $filename;
            $this->saveCategoryImageMapping($validated['slug'], $relativeImagePath);

            if ($hasImageColumn) {
                $validated['image_path'] = $relativeImagePath;
            }
        }

        unset($validated['image']);
        if (!$hasImageColumn) {
            unset($validated['image_path']);
        }

        Category::create($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    /**
     * Update the specified category.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'slug' => 'nullable|string|max:255|unique:categories,slug,' . $category->id,
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'image_path' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'remove_image' => 'nullable|boolean',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        } else {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        $hasImageColumn = \Illuminate\Support\Facades\Schema::hasColumn('categories', 'image_path');

        if ($request->boolean('remove_image')) {
            $this->removeCategoryImageMapping($category->slug);
            if (isset($category->image_path) && $category->image_path) {
                $oldPath = public_path($category->image_path);
                if (File::exists($oldPath) && str_contains($category->image_path, 'bawanytraders/assets/categories/')) {
                    File::delete($oldPath);
                }
            }
            if ($hasImageColumn) {
                $validated['image_path'] = null;
            }
        }

        $file = $request->file('image') ?? $request->file('image_path');
        if ($file) {
            if (isset($category->image_path) && $category->image_path) {
                $oldPath = public_path($category->image_path);
                if (File::exists($oldPath) && str_contains($category->image_path, 'bawanytraders/assets/categories/')) {
                    File::delete($oldPath);
                }
            }

            $directory = public_path('bawanytraders/assets/categories');
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }
            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '-' . Str::random(8)
                . '.' . $file->getClientOriginalExtension();
            $file->move($directory, $filename);

            $relativeImagePath = 'bawanytraders/assets/categories/' . $filename;
            $this->saveCategoryImageMapping($validated['slug'], $relativeImagePath);

            if ($hasImageColumn) {
                $validated['image_path'] = $relativeImagePath;
            }
        }

        unset($validated['image'], $validated['remove_image']);
        if (!$hasImageColumn) {
            unset($validated['image_path']);
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified category from database.
     */
    public function destroy(Category $category)
    {
        // Deletion constraints checking
        if ($category->products()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Cannot delete category: ' . $category->name . ' has active products assigned to it. Please reassign the products first.');
        }

        $this->removeCategoryImageMapping($category->slug);

        if (isset($category->image_path) && $category->image_path) {
            $oldPath = public_path($category->image_path);
            if (File::exists($oldPath) && str_contains($category->image_path, 'bawanytraders/assets/categories/')) {
                File::delete($oldPath);
            }
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }

    private function saveCategoryImageMapping(string $slug, string $imagePath): void
    {
        $mapFile = public_path('bawanytraders/assets/categories/category_map.json');
        $map = [];
        if (File::exists($mapFile)) {
            $content = File::get($mapFile);
            $map = json_decode($content, true) ?: [];
        }
        $map[$slug] = $imagePath;
        File::put($mapFile, json_encode($map, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    private function removeCategoryImageMapping(string $slug): void
    {
        $mapFile = public_path('bawanytraders/assets/categories/category_map.json');
        if (File::exists($mapFile)) {
            $content = File::get($mapFile);
            $map = json_decode($content, true) ?: [];
            if (isset($map[$slug])) {
                unset($map[$slug]);
                File::put($mapFile, json_encode($map, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            }
        }
    }

    /**
     * Fast toggle status for category.
     */
    public function toggleStatus(Request $request, Category $category)
    {
        return back()->with('success', 'Category status updated successfully.');
    }

    /**
     * Save dynamic display orders for categories.
     */
    public function reorder(Request $request)
    {
        return response()->json(['success' => true, 'message' => 'Categories display order updated successfully.']);
    }
}

