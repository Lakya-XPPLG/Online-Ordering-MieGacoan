<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerMenuController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (session('customer_id') || Auth::check()) {
                return $next($request);
            }
            return redirect('/');
        });
    }

    /**
     * Display menu for customers
     */
    public function index(Request $request)
    {
        $kategori = $request->get('kategori', 'makanan');
        $menus = Menu::kategori($kategori)->available()->get();

        return view('menu', compact('menus', 'kategori'));
    }

    /**
     * Get menu data for AJAX updates
     */
    public function getMenuData(Request $request)
    {
        $kategori = $request->get('kategori', 'makanan');
        $menus = Menu::kategori($kategori)->available()->get();

        return response()->json([
            'menus' => $menus->map(function ($menu) {
                return [
                    'id' => $menu->id,
                    'nama_produk' => $menu->nama_produk,
                    'harga' => $menu->harga,
                    'stok' => $menu->stok,
                    'is_available' => $menu->is_available,
                    'is_stok_terbatas' => $menu->is_stok_terbatas,
                    'is_stok_terakhir' => $menu->is_stok_terakhir,
                    'has_spice_levels' => $menu->has_spice_levels,
                    'foto' => $menu->foto ? asset('storage/' . $menu->foto) : null,
                ];
            })
        ]);
    }

    /**
     * Save cart to session for checkout
     */
    public function saveCart(Request $request)
    {
        $cart = $request->input('cart', []);
        
        // Validate cart data
        if (empty($cart)) {
            return response()->json(['success' => false, 'message' => 'Keranjang kosong'], 400);
        }

        // Store cart in session
        session(['cart_data' => $cart]);

        return response()->json(['success' => true, 'message' => 'Keranjang disimpan']);
    }
}
