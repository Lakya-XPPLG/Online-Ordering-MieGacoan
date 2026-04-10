<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMenuController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $kategori = $request->get('kategori', 'makanan');
        $menus = Menu::where('kategori', $kategori)->paginate(12);

        return view('admin.menus.index', compact('menus', 'kategori'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.menus.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama_produk' => 'required|string|max:255',
                'kategori' => 'required|in:makanan,minuman,snack',
                'harga' => 'required|numeric|min:0',
                'stok' => 'required|integer|min:0',
                'has_spice_levels' => 'nullable|boolean',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $data = $request->only(['nama_produk', 'kategori', 'harga', 'stok']);
            $data['has_spice_levels'] = $request->kategori === 'makanan'
                ? $request->boolean('has_spice_levels')
                : false;

            if ($request->hasFile('foto')) {
                $data['foto'] = $request->file('foto')->store('menus', 'public');
            }

            Menu::create($data);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Menu berhasil ditambahkan'
                ]);
            }

            return redirect()->route('admin.menus.index', ['kategori' => $request->kategori])
                            ->with('success', 'Menu berhasil ditambahkan');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menyimpan menu'
                ], 500);
            }
            throw $e;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $menu = Menu::findOrFail($id);
        return view('admin.menus.show', compact('menu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $menu = Menu::findOrFail($id);
        return view('admin.menus.edit', compact('menu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $menu = Menu::findOrFail($id);

            $request->validate([
                'nama_produk' => 'required|string|max:255',
                'kategori' => 'required|in:makanan,minuman,snack',
                'harga' => 'required|numeric|min:0',
                'stok' => 'required|integer|min:0',
                'has_spice_levels' => 'nullable|boolean',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $data = $request->only(['nama_produk', 'kategori', 'harga', 'stok']);
            $data['has_spice_levels'] = $request->kategori === 'makanan'
                ? $request->boolean('has_spice_levels')
                : false;

            if ($request->hasFile('foto')) {
                // Delete old photo
                if ($menu->foto) {
                    Storage::disk('public')->delete($menu->foto);
                }
                $data['foto'] = $request->file('foto')->store('menus', 'public');
            }

            $menu->update($data);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Menu berhasil diupdate'
                ]);
            }

            return redirect()->route('admin.menus.index', ['kategori' => $request->kategori])
                            ->with('success', 'Menu berhasil diupdate');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat mengupdate menu'
                ], 500);
            }
            throw $e;
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $menu = Menu::findOrFail($id);

        // Delete photo
        if ($menu->foto) {
            Storage::disk('public')->delete($menu->foto);
        }

        $menu->delete();

        return redirect()->back()->with('success', 'Menu berhasil dihapus');
    }

    /**
     * Toggle availability status
     */
    public function toggleAvailability($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->update(['is_available' => !$menu->is_available]);

        return response()->json([
            'success' => true,
            'is_available' => $menu->is_available,
            'message' => $menu->is_available ? 'Menu diaktifkan' : 'Menu dinonaktifkan'
        ]);
    }

    /**
     * Update stock
     */
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'stok' => 'required|integer|min:0',
        ]);

        $menu = Menu::findOrFail($id);
        $menu->update(['stok' => $request->stok]);

        return response()->json([
            'success' => true,
            'stok' => $menu->stok,
            'is_stok_terbatas' => $menu->is_stok_terbatas,
            'is_stok_terakhir' => $menu->is_stok_terakhir,
            'message' => 'Stok berhasil diupdate'
        ]);
    }
}
