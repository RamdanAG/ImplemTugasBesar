<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TableController extends Controller
{
    public function index()
    {
        $tables = RestaurantTable::orderByRaw('LENGTH(table_number), table_number')->simplePaginate(20);

        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.form', ['table' => new RestaurantTable(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        RestaurantTable::create([
            'table_number' => $data['table_number'],
            'qr_token' => $this->tokenBaru(),
            'is_active' => true,
        ]);

        return redirect()->route('admin.tables.index')->with('success', 'Meja ditambahkan.');
    }

    public function edit(RestaurantTable $table)
    {
        return view('admin.tables.form', compact('table'));
    }

    public function update(Request $request, RestaurantTable $table)
    {
        $data = $this->validasi($request, $table);

        $table->update([
            'table_number' => $data['table_number'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.tables.index')->with('success', 'Meja diperbarui.');
    }

    public function toggleActive(RestaurantTable $table)
    {
        $table->update(['is_active' => !$table->is_active]);

        return back()->with('success', 'Meja ' . $table->table_number . ($table->is_active ? ' diaktifkan.' : ' dinonaktifkan.'));
    }

    private function validasi(Request $request, ?RestaurantTable $table = null): array
    {
        $request->merge(['table_number' => trim((string) $request->input('table_number'))]);

        return $request->validate([
            'table_number' => [
                'required', 'string', 'max:20',
                'regex:/^[A-Za-z0-9][A-Za-z0-9 \-]*$/',
                Rule::unique('restaurant_tables', 'table_number')->ignore($table?->id),
            ],
        ]);
    }

    private function tokenBaru(): string
    {
        do {
            $token = Str::random(32);
        } while (RestaurantTable::where('qr_token', $token)->exists());

        return $token;
    }
}
