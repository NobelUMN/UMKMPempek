<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function user()
{
    $stok = \DB::table('stok')->get();
    $kategori = \DB::table('stok')->select('kategori')->distinct()->pluck('kategori');
    return view('user', compact('stok', 'kategori'));
}

    public function order(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'no_telp' => 'required|string|max:20',
                'alamat' => 'required|string|max:255',
                'cart' => 'required'
            ]);

            $pelanggan = Pelanggan::create([
                'nama' => $validated['nama'],
                'no_telp' => $validated['no_telp'],
                'alamat' => $validated['alamat'],
            ]);

            $cart = json_decode($request->cart, true);

            if (!$cart || count($cart) == 0) {
                return response()->json(['success' => false, 'message' => 'Cart kosong']);
            }

            foreach ($cart as $item) {
                Order::create([
                    'pelanggan_id' => $pelanggan->id,
                    'stok_id' => $item['id'],
                    'nama_produk' => $item['name'],
                    'harga' => $item['price'],
                    'jumlah' => $item['qty'],
                ]);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
