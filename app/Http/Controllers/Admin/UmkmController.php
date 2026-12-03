<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UmkmController extends Controller
{
    // Menampilkan daftar UMKM
    public function index(Request $request)
    {
        $umkms = Umkm::withCount('products')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.umkms.index', compact('umkms'));
    }

    // Menampilkan form tambah UMKM
    public function create()
    {
        return view('admin.umkms.create');
    }

    // Menyimpan UMKM baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'logo_path' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name'])
            . '-' . Str::lower(Str::random(5));

        Umkm::create($validated);

        return redirect()
            ->route('admin.umkms.index')
            ->with('success', 'UMKM berhasil ditambahkan!');
    }

    // Menampilkan form edit UMKM
    public function edit(Umkm $umkm)
    {
        return view('admin.umkms.edit', compact('umkm'));
    }

    // Memperbarui UMKM
    public function update(Request $request, Umkm $umkm)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'logo_path' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($umkm->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name'])
                . '-' . Str::lower(Str::random(5));
        }

        $umkm->update($validated);

        return redirect()
            ->route('admin.umkms.index')
            ->with('success', 'Data UMKM berhasil diperbarui!');
    }

    // Menghapus UMKM
    public function destroy(Umkm $umkm)
    {
        // Cegah penghapusan jika UMKM masih memiliki produk
        if ($umkm->products()->exists()) {
            return redirect()
                ->route('admin.umkms.index')
                ->with('error', 'UMKM tidak bisa dihapus karena masih memiliki produk. Pindahkan atau hapus produknya terlebih dahulu.');
        }

        $umkm->delete();

        return redirect()
            ->route('admin.umkms.index')
            ->with('success', 'UMKM berhasil dihapus!');
    }
}