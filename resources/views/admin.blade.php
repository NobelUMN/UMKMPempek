<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard Admin - Pempek Mak Nobel</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

  <!-- Sidebar -->
  <aside class="w-60 bg-white border-r flex flex-col">
    <div class="p-6">
      <h1 class="text-xl font-bold leading-tight text-blue-700">Pempek<br>Mak Nobel</h1>
    </div>
    <nav class="flex-1">
      <ul class="space-y-2 px-4">
        <li>
          <button onclick="showSection('customer')" id="sidebar-customer" class="block w-full text-left rounded px-4 py-2 font-semibold transition {{ request()->get('tab', 'customer') == 'customer' ? 'bg-blue-600 text-white' : 'text-blue-600 hover:bg-blue-50' }}">Customer</button>
        </li>
        <li>
          <button onclick="showSection('product')" id="sidebar-product" class="block w-full text-left rounded px-4 py-2 font-semibold transition {{ request()->get('tab') == 'product' ? 'bg-blue-600 text-white' : 'text-blue-600 hover:bg-blue-50' }}">Product</button>
        </li>
        <li>
          <button onclick="showSection('transaction')" id="sidebar-transaction" class="block w-full text-left rounded px-4 py-2 font-semibold transition {{ request()->get('tab') == 'transaction' ? 'bg-blue-600 text-white' : 'text-blue-600 hover:bg-blue-50' }}">Transaction</button>
        </li>
      </ul>
    </nav>
    <div class="p-4"></div>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-8 bg-gray-100">

    <!-- Header Admin -->
    <div class="flex justify-end items-center mb-6">
      <span class="text-sm text-gray-600 mr-2">Admin</span>
      <div class="w-6 h-6 rounded-full bg-blue-600"></div>
    </div>

    <!-- Customer Section -->
    <section id="section-customer" class="hidden">
      <h3 class="text-lg font-semibold text-blue-700 mb-4 border-b pb-2">Customer</h3>
      <div class="overflow-x-auto">
        <table class="min-w-full text-gray-700">
          <thead>
            <tr class="border-b">
              <th class="px-6 py-3 text-left font-medium text-gray-500">Name</th>
              <th class="px-6 py-3 text-left font-medium text-gray-500">No Telp</th>
              <th class="px-6 py-3 text-left font-medium text-gray-500">Alamat</th>
              <th class="px-6 py-3 text-left font-medium text-gray-500">Terakhir Order</th>
            </tr>
          </thead>
          <tbody class="bg-white">
            @foreach ($pelanggan as $cust)
              <tr class="rounded-lg shadow mb-2 bg-white">
                <td class="px-6 py-4">{{ $cust->nama }}</td>
                <td class="px-6 py-4">{{ $cust->no_telp }}</td>
                <td class="px-6 py-4">{{ $cust->alamat }}</td>
                <td class="px-6 py-4">
                  {{ optional($orders->where('pelanggan_id', $cust->id)->sortByDesc('created_at')->first())->created_at ? optional($orders->where('pelanggan_id', $cust->id)->sortByDesc('created_at')->first())->created_at->format('Y-m-d') : '-' }}
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>

    <!-- Product Section -->
    <section id="section-product" class="hidden">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-blue-700 border-b pb-2">Product</h3>
        <a href="{{ route('stok.create') }}" class="bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700">Tambah Produk</a>
      </div>
      <div class="overflow-x-auto">
        <table class="min-w-full text-gray-700">
          <thead>
            <tr class="border-b">
              <th class="px-6 py-3 text-left font-medium text-gray-500">Nama Produk</th>
              <th class="px-6 py-3 text-left font-medium text-gray-500">Harga</th>
              <th class="px-6 py-3 text-left font-medium text-gray-500">Kategori</th>
              <th class="px-6 py-3 text-left font-medium text-gray-500">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white">
            @foreach($stok as $item)
              <tr class="hover:bg-blue-50 transition">
                <td class="px-6 py-4">{{ $item->nama_produk }}</td>
                <td class="px-6 py-4">Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                <td class="px-6 py-4">{{ $item->kategori }}</td>
                <td class="px-6 py-4">
                  <a href="{{ route('stok.edit', $item->id) }}" class="text-blue-600 hover:underline">Edit</a> |
                  <a href="{{ route('stok.delete', $item->id) }}" class="text-red-600 hover:underline">Delete</a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>

    <!-- Transaction Section -->
    <section id="section-transaction" class="hidden">
      <h3 class="text-lg font-semibold text-blue-700 mb-4 border-b pb-2">Transaction</h3>
      <div class="overflow-x-auto">
        <table class="min-w-full text-gray-700">
          <thead>
            <tr class="border-b">
              <th class="px-6 py-3 text-left font-medium text-gray-500">Nama Pelanggan</th>
              <th class="px-6 py-3 text-left font-medium text-gray-500">Nama Produk</th>
              <th class="px-6 py-3 text-left font-medium text-gray-500">Jumlah</th>
              <th class="px-6 py-3 text-left font-medium text-gray-500">Total</th>
              <th class="px-6 py-3 text-center font-medium text-gray-500">Status</th>
            </tr>
          </thead>
          <tbody class="bg-white">
            @foreach ($orders as $order)
              <tr>
                <td class="px-6 py-4">{{ $order->pelanggan->nama ?? '-' }}</td>
                <td class="px-6 py-4">{{ $order->stok->nama_produk ?? '-' }}</td>
                <td class="px-6 py-4">{{ $order->jumlah }}</td>
                <td class="px-6 py-4">Rp{{ number_format($order->harga * $order->jumlah, 0, ',', '.') }}</td>
                <td class="px-6 py-4 text-center">
                  <input type="checkbox" class="form-checkbox">
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>

    <!-- Logout -->
    <div class="mt-10 text-center">
      <a href="/logout" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Logout</a>
    </div>

  </main>
</div>

<script>
  // Show only the selected section
  function showSection(section) {
    // Simpan tab ke localStorage
    localStorage.setItem('adminTab', section);

    document.getElementById('section-customer').style.display = section === 'customer' ? 'block' : 'none';
    document.getElementById('section-product').style.display = section === 'product' ? 'block' : 'none';
    document.getElementById('section-transaction').style.display = section === 'transaction' ? 'block' : 'none';

    // Sidebar active state
    document.getElementById('sidebar-customer').classList.toggle('bg-blue-600', section === 'customer');
    document.getElementById('sidebar-customer').classList.toggle('text-white', section === 'customer');
    document.getElementById('sidebar-customer').classList.toggle('text-blue-600', section !== 'customer');

    document.getElementById('sidebar-product').classList.toggle('bg-blue-600', section === 'product');
    document.getElementById('sidebar-product').classList.toggle('text-white', section === 'product');
    document.getElementById('sidebar-product').classList.toggle('text-blue-600', section !== 'product');

    document.getElementById('sidebar-transaction').classList.toggle('bg-blue-600', section === 'transaction');
    document.getElementById('sidebar-transaction').classList.toggle('text-white', section === 'transaction');
    document.getElementById('sidebar-transaction').classList.toggle('text-blue-600', section !== 'transaction');
  }

  // Ambil tab terakhir dari localStorage, default ke 'customer'
  const lastTab = localStorage.getItem('adminTab') || 'customer';
  showSection(lastTab);
</script>

</body>
</html>
