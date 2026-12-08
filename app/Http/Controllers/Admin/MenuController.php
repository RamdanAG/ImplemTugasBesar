<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        $menus = MenuItem::with('category')->orderBy('name')->simplePaginate(15);

        return view('admin.menus.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menus.form', [
            'menu' => new MenuItem(['is_available' => true]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menu', 'public');
        }

        MenuItem::create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu ditambahkan.');
    }

    public function edit(MenuItem $menuItem)
    {
        return view('admin.menus.form', [
            'menu' => $menuItem,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('image')) {
            $baru = $request->file('image')->store('menu', 'public');
            $this->hapusGambar($menuItem->image);
            $data['image'] = $baru;
        }

        $menuItem->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu diperbarui.');
    }

    public function destroy(MenuItem $menuItem)
    {
        if ($menuItem->orderItems()->exists()) {
            return redirect()->route('admin.menus.index')
                ->with('error', 'Menu ini sudah pernah dipesan, jadi tidak bisa dihapus. Ubah ketersediaannya menjadi tidak tersedia.');
        }

        $this->hapusGambar($menuItem->image);
        $menuItem->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Menu dihapus.');
    }

    public function toggleAvailability(MenuItem $menuItem)
    {
        $menuItem->update(['is_available' => !$menuItem->is_available]);

        return back()->with('success', $menuItem->name . ($menuItem->is_available ? ' sekarang tersedia.' : ' sekarang tidak tersedia.'));
    }

    private function validasi(Request $request): array
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'is_available' => $request->boolean('is_available'),
        ]);

        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'is_available' => ['boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($data['image']);

        return $data;
    }

    private function hapusGambar(?string $path): void
    {
        if ($path && str_starts_with($path, 'menu/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
