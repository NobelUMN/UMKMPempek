<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Stok;

class DashboardController extends Controller
{
    // Fungsi untuk menampilkan form login
    public function showLoginForm()
    {
        return view('welcome');
    }

    // Fungsi untuk menangani login
    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        if ($email == 'admin@pempek.com' && $password == '123456') {
            session(['logged_in' => true]);

            // Ambil data stok dan transaksi
            $stok = DB::table('stok')->get();
            $pelanggan =DB::table('pelanggan')->get();
            $orders = Order::with('pelanggan')->get();
            $orders = Order::with('stok')->get();

            return view('admin', compact('stok', 'pelanggan', 'orders')); // <-- tambahkan 'pelanggan'
        }

        return back()->with('error', 'Email atau password salah.');
    }

    // Fungsi untuk logout
    public function logout()
    {
        session()->forget('logged_in');
        return redirect('/login');
    }

public function adminDashboard()
{
    if (!session()->has('logged_in')) {
        return redirect('/login');
    }

    // Ambil data stok, transaksi, dan pelanggan
    $stok = DB::table('stok')->get();
    $pelanggan = DB::table('pelanggan')->get();
    $orders = Order::with('pelanggan')->get();
    $orders = Order::with('stok')->get();

    return view('admin', compact('stok', 'pelanggan', 'orders')); // <-- tambahkan 'pelanggan'
}



public function createOrder(Request $request)
{
    $stok = Stok::find($request->stok_id);

    Order::create([
        'stok_id'     => $stok->id,
        'nama_produk' => $stok->nama_produk,
        'harga'       => $stok->harga,
        'jumlah'      => $request->jumlah,
    ]);

    return redirect('/admin')->with('success', 'Pesanan berhasil ditambahkan!');
}


    // Fungsi untuk menampilkan form tambah stok
    public function createStokForm()
    {
        return view('createStok');
    }

    // Fungsi untuk menyimpan stok baru
    public function storeStok(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|integer',
            'kategori' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $fotoFile = $request->file('foto');
            $fotoData = file_get_contents($fotoFile->getRealPath());
        } else {
            $fotoData = null;
        }

        \App\Models\Stok::create([
            'nama_produk' => $request->input('nama_produk'),
            'harga' => $request->input('harga'),
            'kategori' => $request->input('kategori'),
            'foto' => $fotoData,
        ]);

        return redirect()->route('admin')->with('success', 'Produk berhasil ditambahkan!');
    }

    // Fungsi untuk menampilkan form edit stok
    public function editStokForm($id)
    {
        $stok = \App\Models\Stok::findOrFail($id);
        return view('editStok', compact('stok'));
    }

    // Fungsi untuk mengupdate stok
    public function updateStok(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|integer',
            'kategori' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $stok = \App\Models\Stok::findOrFail($id);

        if ($request->hasFile('foto')) {
            $fotoFile = $request->file('foto');
            $stok->foto = file_get_contents($fotoFile->getRealPath());
        }
        $stok->nama_produk = $request->input('nama_produk');
        $stok->harga = $request->input('harga');
        $stok->kategori = $request->input('kategori');
        $stok->save();

        return redirect()->route('admin')->with('success', 'Produk berhasil diperbarui!');
    }

    // Fungsi untuk menghapus stok
    public function deleteStok($id)
    {
        $stok = \App\Models\Stok::findOrFail($id);
        if ($stok->foto && \Storage::disk('public')->exists($stok->foto)) {
            \Storage::disk('public')->delete($stok->foto);
        }
        $stok->delete();
        return redirect()->route('admin')->with('success', 'Produk berhasil dihapus!');
    }

      public function index()
    {
        $stok = \App\Models\Stok::all();
        $pelanggan = DB::table('pelanggan')->get();
        $orders = Order::with('pelanggan')->get();
        $orders = Order::with('stok')->get();

        return view('admin', compact('stok', 'pelanggan', 'orders'));
    }

}

