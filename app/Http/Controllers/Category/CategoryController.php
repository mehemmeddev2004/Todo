<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class CategoryController extends Controller
{
    /**
     * Bütün kateqoriyaları göstərir.
     */
    public function index()
    {
        try {
            $categories = Category::latest()->get();

            return Inertia::render('Categories/Index', [
                'categories' => $categories->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'description' => $category->description,
                        'created_at' => $category->created_at?->format('d.m.Y H:i'),
                    ];
                }),
            ]);
        } catch (Exception $e) {
            Log::error('Kateqoriyalar yüklənərkən xəta: ' . $e->getMessage());

            return Inertia::render('Categories/Index', [
                'categories' => [],
                'error' => 'Kateqoriyalar yüklənərkən xəta baş verdi. Zəhmət olmasa daha sonra yenidən yoxlayın.',
            ]);
        }
    }

    /**
     * Yeni kateqoriya yaradır.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:categories,name',
                'description' => 'nullable|string',
            ]);

            Category::create($validated);

            return redirect()->route('categories.index')
                ->with('success', 'Kateqoriya uğurla yaradıldı.');
        } catch (Exception $e) {
            Log::error('Kateqoriya yaradılarkən xəta: ' . $e->getMessage());

            return back()->with('error', 'Kateqoriya yaradılarkən xəta baş verdi. Zəhmət olmasa yenidən cəhd edin.');
        }
    }

    /**
     * Yeni kateqoriya yaratmaq üçün form göstərir.
     */
    public function create()
    {
        return Inertia::render('Categories/Create');
    }

    /**
     * Göstərilən kateqoriyanı silir.
     */
    /**
     * Göstərilən kateqoriyanı silir.
     */
    public function destroy(Category $category)
    {
        try {
            $category->delete();

            return back()->with('success', 'Kateqoriya uğurla silindi.');
        } catch (Exception $e) {
            Log::error('Kateqoriya silinərkən xəta: ' . $e->getMessage());

            return back()->with('error', 'Kateqoriya silinərkən xəta baş verdi.');
        }
    }
}
