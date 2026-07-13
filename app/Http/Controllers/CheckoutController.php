<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!session('customer_id') && !Auth::check()) {
                return redirect('/');
            }
            return $next($request);
        });
    }

    /**
     * Show checkout form
     */
    public function showCheckoutForm(Request $request)
    {
        try {
            // Get cart from session - use get instead of pull to preserve data
            $cart = session()->get('cart_data', []);
            
            Log::info('ShowCheckout - Cart from session:', ['cart' => $cart]);
            
            if (empty($cart)) {
                return redirect('/menu')->with('error', 'Keranjang Anda kosong!');
            }

            // Calculate total and fetch menu items
            $cartItems = [];
            $totalHarga = 0;

            foreach ($cart as $menuId => $item) {
                $resolvedMenuId = $item['menu_id'] ?? $menuId;
                $menu = Menu::find($resolvedMenuId);
                if ($menu && isset($item['jumlah']) && $item['jumlah'] > 0) {
                    if ($item['jumlah'] > $menu->stok) {
                        return redirect('/menu')->with('error', 'Stok tidak mencukupi untuk ' . $menu->nama_produk . '. Tersisa: ' . $menu->stok . ', jumlah di keranjang: ' . $item['jumlah']);
                    }

                    $subtotal = $menu->harga * $item['jumlah'];
                    $totalHarga += $subtotal;
                    $cartItems[] = [
                        'menu' => $menu,
                        'jumlah' => $item['jumlah'],
                        'spice_level' => $item['spice_level'] ?? null,
                        'subtotal' => $subtotal,
                    ];
                }
            }

            if (empty($cartItems)) {
                return redirect('/menu')->with('error', 'Keranjang Anda kosong!');
            }

            Log::info('ShowCheckout - Cart items prepared:', ['count' => count($cartItems), 'total' => $totalHarga]);

            return view('checkout', compact('cartItems', 'totalHarga'));
        } catch (\Exception $e) {
            Log::error('ShowCheckout error:', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect('/menu')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Store the order
     */
    public function storeOrder(Request $request)
    {
        try {
            $validated = $request->validate([
                'metode_pembayaran' => 'required|in:cash,qris',
            ]);

            // Get cart from request or session
            $cart = $request->input('cart', session()->get('cart_data', []));

            if ($request->has('cart')) {
                session(['cart_data' => $cart]);
            }

            Log::info('Checkout - Cart data:', ['cart' => $cart]);

            if (empty($cart)) {
                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'Keranjang Anda kosong!'], 400);
                }
                return redirect('/menu')->with('error', 'Keranjang Anda kosong!');
            }

            $customerId = session('customer_id');
            $customer = Customer::find($customerId);

            Log::info('Checkout - Customer:', ['customer_id' => $customerId, 'customer' => $customer?->toArray()]);

            if (!$customer) {
                return redirect('/')->with('error', 'Anda harus login pertama!');
            }

            // Calculate total harga
            $totalHarga = 0;
            $orderItems = [];

            foreach ($cart as $menuId => $item) {
                $resolvedMenuId = $item['menu_id'] ?? $menuId;
                $menu = Menu::find($resolvedMenuId);
                if ($menu && isset($item['jumlah']) && $item['jumlah'] > 0) {
                    if ($item['jumlah'] > $menu->stok) {
                        return $this->insufficientStockResponse($request, $menu, $item['jumlah']);
                    }

                    $spiceLevel = $item['spice_level'] ?? null;
                    if ($menu->has_spice_levels) {
                        if (!is_numeric($spiceLevel) || (int) $spiceLevel < 1 || (int) $spiceLevel > 8) {
                            return $this->invalidSpiceLevelResponse($request, $menu);
                        }
                        $spiceLevel = (int) $spiceLevel;
                    } else {
                        $spiceLevel = null;
                    }

                    $subtotal = $menu->harga * $item['jumlah'];
                    $totalHarga += $subtotal;
                    $orderItems[] = [
                        'menuId' => $resolvedMenuId,
                        'menu' => $menu,
                        'jumlah' => $item['jumlah'],
                        'spice_level' => $spiceLevel,
                        'subtotal' => $subtotal,
                    ];
                }
            }

            Log::info('Checkout - Order items:', ['items' => count($orderItems), 'total' => $totalHarga]);

            if (empty($orderItems)) {
                return redirect('/menu')->with('error', 'Keranjang Anda kosong!');
            }

            $order = DB::transaction(function () use ($customerId, $customer, $totalHarga, $orderItems, $validated) {
                // Create order
                $order = Order::create([
                    'customer_id' => $customerId,
                    'table_id' => $customer->table->id,
                    'total_harga' => $totalHarga,
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                    'status_pembayaran' => 'belum_bayar',
                ]);

                Log::info('Checkout - Order created:', ['order_id' => $order->id]);

                // Create order items and decrease stock
                foreach ($orderItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $item['menuId'],
                        'jumlah' => $item['jumlah'],
                        'spice_level' => $item['spice_level'],
                        'harga_satuan' => $item['menu']->harga,
                        'subtotal' => $item['subtotal'],
                    ]);
                    
                    // Decrease stock
                    $item['menu']->decrement('stok', $item['jumlah']);
                }

                Log::info('Checkout - All items created successfully', ['order_id' => $order->id]);

                return $order;
            });

            // Clear cart from session
            session()->forget('cart_data');
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pesanan berhasil dibuat! ID Pesanan: #' . $order->id,
                    'order_id' => $order->id,
                ]);
            }

            return redirect('/menu')->with('success', 'Pesanan berhasil dibuat! ID Pesanan: #' . $order->id);
        } catch (\Exception $e) {
            Log::error('Checkout error:', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat membuat pesanan: ' . $e->getMessage()], 500);
            }
            return redirect('/menu')->with('error', 'Terjadi kesalahan saat membuat pesanan: ' . $e->getMessage());
        }
    }

    private function insufficientStockResponse(Request $request, Menu $menu, int $quantity)
    {
        $message = 'Stok tidak mencukupi untuk ' . $menu->nama_produk . '. Tersisa: ' . $menu->stok . ', jumlah diminta: ' . $quantity . '.';

        if ($request->wantsJson()) {
            return response()->json(['success' => false, 'message' => $message], 422);
        }

        return redirect('/menu')->with('error', $message);
    }

    private function invalidSpiceLevelResponse(Request $request, Menu $menu)
    {
        $message = 'Level kepedasan untuk menu ' . $menu->nama_produk . ' tidak valid.';

        if ($request->wantsJson()) {
            return response()->json(['success' => false, 'message' => $message], 422);
        }

        return redirect('/menu')->with('error', $message);
    }
}
