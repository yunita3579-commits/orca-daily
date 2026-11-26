<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // SEMENTARA: daftar produk contoh.
    // Nanti diganti ambil dari tabel produk (punya Rendy).
    private function products(): array
    {
        return [
            1 => ['name' => 'Nugget Ayam 500gr', 'price' => 35000],
            2 => ['name' => 'Sosis Sapi 1kg',    'price' => 55000],
            3 => ['name' => 'Bakso Ikan 500gr',  'price' => 30000],
            4 => ['name' => 'Dimsum Ayam isi 20', 'price' => 45000],
        ];
    }

    public function checkout()
    {
        return view('orders.checkout', ['products' => $this->products()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name'    => 'required|string|max:100',
            'customer_phone'   => ['required', 'regex:/^[0-9+\- ]{9,15}$/'],
            'customer_address' => 'required|string|max:500',
            'notes'            => 'nullable|string|max:500',
            'qty'              => 'required|array',
            'qty.*'            => 'nullable|integer|min:0|max:99',
        ], [
            'customer_phone.regex' => 'Format No. HP tidak valid.',
        ]);

        // Harga selalu diambil dari server, bukan dari form
        $products = $this->products();
        $items = [];
        $total = 0;

        foreach ($data['qty'] as $id => $qty) {
            $qty = (int) $qty;
            if ($qty < 1 || !isset($products[$id])) {
                continue;
            }
            $subtotal = $products[$id]['price'] * $qty;
            $items[] = [
                'product_id'   => $id,
                'product_name' => $products[$id]['name'],
                'price'        => $products[$id]['price'],
                'quantity'     => $qty,
                'subtotal'     => $subtotal,
            ];
            $total += $subtotal;
        }

        if (empty($items)) {
            return back()->withInput()->withErrors(['qty' => 'Pilih minimal 1 produk.']);
        }

        // Simpan order + item sekaligus (kalau satu gagal, semua dibatalkan)
        $order = DB::transaction(function () use ($data, $items, $total) {
            $order = Order::create([
                'invoice_number'   => Order::generateInvoiceNumber(),
                'customer_name'    => $data['customer_name'],
                'customer_phone'   => $data['customer_phone'],
                'customer_address' => $data['customer_address'],
                'notes'            => $data['notes'] ?? null,
                'total_price'      => $total,
                'status'           => 'pending',
            ]);

            $order->items()->createMany($items);

            return $order;
        });

        return redirect()->route('orders.success')->with('invoice', $order->invoice_number);
    }

    public function success()
    {
        if (!session('invoice')) {
            return redirect('/checkout');
        }

        return view('orders.success', ['invoice' => session('invoice')]);
    }

        public function track(Request $request)
    {
        $order = null;
        $searched = false;

        if ($request->filled('invoice') && $request->filled('phone')) {
            $searched = true;

            // Harus cocok dua-duanya: invoice + No. HP
            $order = Order::with('items')
                ->where('invoice_number', strtoupper(trim($request->invoice)))
                ->where('customer_phone', trim($request->phone))
                ->first();
        }

        return view('orders.track', compact('order', 'searched'));
    }

        public function adminIndex(Request $request)
    {
        $orders = Order::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = trim($request->q);
                $query->where(function ($sub) use ($q) {
                    $sub->where('invoice_number', 'like', "%{$q}%")
                        ->orWhere('customer_name', 'like', "%{$q}%")
                        ->orWhere('customer_phone', 'like', "%{$q}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders', compact('orders'));
    }

        public function adminShow(Order $order)
    {
        $order->load('items');

        return view('admin.order_detail', compact('order'));
    }

         public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,diproses,dikirim,selesai,dibatalkan',
        ]);

        $order->update(['status' => $data['status']]);

        return redirect('/admin/orders/' . $order->id)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
      public function destroy(Order $order)
    {
        $invoice = $order->invoice_number;

        $order->delete();

        return redirect('/admin/orders')
            ->with('success', "Pesanan {$invoice} berhasil dihapus.");
    }
        public function nota(Order $order)
    {
        $order->load('items');

        return view('admin.order_nota', compact('order'));
    }
        public function cancel(Request $request, Order $order)
    {
        $phone = trim((string) $request->phone);

        // No. HP harus cocok, sama seperti waktu melacak
        if ($order->customer_phone !== $phone) {
            abort(403);
        }

        $back = '/lacak-pesanan?' . http_build_query([
            'invoice' => $order->invoice_number,
            'phone'   => $phone,
        ]);

        if ($order->status !== 'pending') {
            return redirect($back)
                ->with('error', 'Pesanan sudah diproses, tidak bisa dibatalkan. Silakan hubungi admin.');
        }

        $order->update(['status' => 'dibatalkan']);

        return redirect($back)->with('success', 'Pesanan berhasil dibatalkan.');
    }
} 