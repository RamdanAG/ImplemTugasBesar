<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use App\Support\QrImage;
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

    public function qr(RestaurantTable $table)
    {
        $url = QrImage::menuUrl($table->qr_token);
        $svg = QrImage::svgInline($url, 300);

        return view('admin.tables.qr', compact('table', 'url', 'svg'));
    }

    public function qrDownload(RestaurantTable $table)
    {
        $svg = QrImage::svg(QrImage::menuUrl($table->qr_token), 600);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="qr-meja-' . Str::slug($table->table_number) . '.svg"',
        ]);
    }

    public function regenerateToken(RestaurantTable $table)
    {
        $table->update(['qr_token' => $this->tokenBaru()]);

        return redirect()->route('admin.tables.qr', $table)
            ->with('success', 'Token meja ' . $table->table_number . ' dibuat ulang. QR Code lama tidak berlaku lagi, cetak QR yang baru.');
    }

    private function validasi(Request $request, ?RestaurantTable $table = null): array
    {
        $request->merge(['table_number' => trim((string) $request->input('table_number'))]);

        return $request->validate([
            'table_number' => [
                'required', 'string', 'max:20',
                'regex:/^[A-Za-z0-9][A-Za-z0-9 \-]*$/',
                Rule::unique('restaurant_tables', 'table_number')->ignore($table?->id),
                function (string $attribute, mixed $value, $fail) use ($table): void {
                    $normalized = mb_strtolower(trim((string) $value), 'UTF-8');
                    $query = RestaurantTable::query()->whereRaw('LOWER(table_number) = ?', [$normalized]);

                    if ($table) {
                        $query->where('id', '!=', $table->id);
                    }

                    if ($query->exists()) {
                        $fail('Nomor meja sudah digunakan.');
                    }
                },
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
