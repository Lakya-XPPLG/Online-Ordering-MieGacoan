<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display list of orders
     */
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'table', 'admin', 'items.menu']);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($builder) use ($search) {
                $builder->where('id', $search)
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('table', function ($tableQuery) use ($search) {
                        $tableQuery->where('table_number', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('items.menu', function ($menuQuery) use ($search) {
                        $menuQuery->where('nama_produk', 'like', '%' . $search . '%');
                    });
            });
        }

        // Filter by status pembayaran
        if ($request->filled('status')) {
            $query->where('status_pembayaran', $request->status);
        }

        // Filter by metode pembayaran
        if ($request->filled('metode')) {
            $query->where('metode_pembayaran', $request->metode);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.orders._list', compact('orders'))->render(),
            ]);
        }

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Show single order
     */
    public function show(Order $order)
    {
        $order->load(['customer', 'table', 'admin', 'items.menu']);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus(Request $request, Order $order)
    {
        try {
            $validated = $request->validate([
                'status_pembayaran' => 'required|in:belum_bayar,sudah_bayar',
            ]);

            $order->update([
                'status_pembayaran' => $validated['status_pembayaran'],
                'admin_id' => \Auth::id(),
            ]);

            // Return JSON for AJAX requests
            if ($request->expectsJson() || $request->header('Accept') === 'application/json') {
                return response()->json([
                    'success' => true,
                    'message' => 'Status pembayaran berhasil diperbarui!',
                    'data' => $order->fresh()
                ], 200);
            }

            // Return redirect for form submissions
            return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->header('Accept') === 'application/json') {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $e->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->header('Accept') === 'application/json') {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Delete order
     */
    public function destroy(Order $order)
    {
        // Restore stock if order is deleted
        foreach ($order->items as $item) {
            $item->menu->increment('stok', $item->jumlah);
        }

        $order->delete();

        return redirect()->back()->with('success', 'Pesanan berhasil dihapus!');
    }
}
