<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('menuItems')->orderBy('name')->simplePaginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.form', ['category' => new Category()]);
    }

    public function store(Request $request)
    {
        Category::create($this->validasi($request));

        return redirect()->route('admin.categories.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validasi($request, $category));

        return redirect()->route('admin.categories.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->menuItems()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Kategori masih dipakai oleh menu, jadi tidak bisa dihapus. Pindahkan atau hapus menunya dulu.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori dihapus.');
    }

    private function validasi(Request $request, ?Category $category = null): array
    {
        $request->merge(['name' => trim((string) $request->input('name'))]);

        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($category?->id),
                function (string $attribute, mixed $value, $fail) use ($category): void {
                    $normalized = mb_strtolower(trim((string) $value), 'UTF-8');
                    $query = Category::query()->whereRaw('LOWER(name) = ?', [$normalized]);

                    if ($category) {
                        $query->where('id', '!=', $category->id);
                    }

                    if ($query->exists()) {
                        $fail('Nama kategori sudah digunakan.');
                    }
                },
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
