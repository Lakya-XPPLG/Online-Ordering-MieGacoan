<?php

namespace App\Http\Controllers;

use App\Models\Table;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerLoginController extends Controller
{
    /**
     * Show the customer login form
     */
    public function showCustomerLogin()
    {
        return view('customer.login');
    }

    /**
     * Handle customer login
     */
    public function customerLogin(Request $request)
    {
        $request->validate([
            'table_number' => 'required|integer',
            'name' => 'required|string|max:255|alpha',
        ]);

        $table = Table::where('table_number', $request->table_number)->first();

        if (!$table) {
            return back()->withErrors(['table_number' => 'Nomor meja tidak ditemukan.']);
        }

        // Create customer session
        $customer = Customer::create([
            'name' => $request->name,
            'table_id' => $table->id,
            'logged_in_at' => now(),
        ]);

        // Store in session
        session(['customer_id' => $customer->id, 'table_number' => $table->table_number]);

        return redirect('/menu');
    }

    /**
     * Show admin access form (with secret code)
     */
    public function showAdminAccess()
    {
        return view('admin-access');
    }

    /**
     * Verify admin secret code
     */
    public function verifyAdminCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        if ($request->code === '00') {
            session(['admin_access' => true]);
            return redirect('/login');
        }

        return back()->withErrors(['code' => 'Kode rahasia tidak valid.']);
    }

    /**
     * Logout customer
     */
    public function logout()
    {
        $customerId = session('customer_id');
        
        if ($customerId) {
            $customer = Customer::find($customerId);
            if ($customer) {
                $customer->update(['logged_out_at' => now()]);
            }
        }

        session()->forget(['customer_id', 'table_number']);
        return redirect('/');
    }
}
