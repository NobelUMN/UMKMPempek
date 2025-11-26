<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pempek Mak Nobel</title>
  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    :root {
      --color-one: #187BCD;
      --color-two: #F0A428;
      --color-three: #FFFFFF;
      --color-four: #252525;
      --color-five: #D5D5D5;
    }
    body {
        font-family: 'Poppins', sans-serif;
    }
    html {
        scrollbar-width: none; /* Firefox */
        -ms-overflow-style: none; /* IE dan Edge */
    }
    html::-webkit-scrollbar {
        display: none; /* Chrome, Safari, Opera */
    }
    .main-color {
        color: var(--color-one) !important;
        background-color: var(--color-one) !important;
    }
    .secondary-color {
        color: var(--color-two) !important;
        background-color: var(--color-two) !important;
    }
    .text-color {
        color: var(--color-three) !important;
    }
    .bg-color {
        background-color: var(--color-four) !important;
    }
    .bg-color-light {
        background-color: var(--color-five) !important;
    }
  </style>
</head>
<body class="relative min-h-screen bg-[#f7fafc]">
    <!-- Button Belanja Atas Kanan -->
    <a href="#" class="absolute top-8 right-24 z-20 flex items-center justify-center w-30 h-30 rounded-full" id="cartButton">
        <!-- Icon Paper Bag SVG -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 32 32" stroke-width="2" stroke="var(--color-three)" class="w-[38px] h-[38px]">
            <rect x="7" y="10" width="18" height="15" rx="2" fill="none" stroke="var(--color-three)" stroke-width="2"/>
            <rect x="7" y="10" width="18" height="15" rx="2" fill="none" stroke="var(--color-three)" stroke-width="2"/>
            <path d="M11 10V8a5 5 0 0 1 10 0v2" stroke="var(--color-three)" stroke-width="2" stroke-linecap="round"/>
        </svg>
        <!-- Cart Count Badge -->
        <span id="cartCountBadge" class="absolute -top-2 -right-2 bg-[var(--color-two)] text-white text-xs font-bold rounded-full px-2 py-0.5 shadow transition-all" style="display:none;">0</span>
    </a>

    {{-- MAIN SECTION --}}
    <section class="relative min-h-[450px] flex items-center justify-center overflow-hidden">
        <!-- Background image -->
        <div class="absolute inset-0">
            <img src="{{ asset('foto/MainBG.jpg') }}" alt="Background" class="w-full h-full object-cover object-center scale-100" style="filter: brightness(0.85); image-rendering: auto;" />
            <!-- Blob Gradient Effects -->
            <div class="absolute top-1/2 left-1/2 w-[1570px] h-[1570px] main-color opacity-95 blur-[95px] rounded-full rotate-50 -translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-[300px] -left-[300px] w-[950px] h-[1200px] secondary-color opacity-90 blur-[80px] rounded-full rotate-12"></div>
            <div class="absolute top-[300px] -right-[300px] w-[950px] h-[1200px] secondary-color opacity-90 blur-[80px] rounded-full rotate-12"></div>
        </div>
        <!-- Main content -->
        <div class="relative bottom-4 z-10 text-center text-white py-20 cursor-default hover:cursor-default">
            <p class="text-3xl font-light">Selamat datang di</p>
            <h1 class="text-5xl font-bold mt-2">Pempek Mak Nobel</h1>
        </div>
    </section>

    <!-- PRODUK SECTION -->
    <section class="relative z-10 w-full max-w-7xl mx-auto px-4 mt-0 mb-12">
        <!-- Spacer agar produk section turun ke bawah -->
        <div class="h-10"></div>
        <!-- Search Bar -->
        <div class="flex items-center bg-[#f4f4f4] rounded-full px-4 py-2 mb-8 w-full max-w-xl shadow-none ml-0">
            <div class="relative flex items-center">
                <button id="dropdownButton" type="button" class="flex items-center font-semibold text-[15px] text-gray-700 bg-transparent px-2 py-1 focus:outline-none">
                    <span id="selectedCategory">Semua</span>
                    <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div id="dropdownMenu" class="absolute -left-4 top-8 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-10 hidden">
                    <ul>
                        <li><button type="button" class="w-full text-left px-4 py-2 hover:bg-gray-100 text-gray-700" onclick="selectCategory('Semua')">Semua</button></li>
                        <li><button type="button" class="w-full text-left px-4 py-2 hover:bg-gray-100 text-gray-700" onclick="selectCategory('Pempek')">Pempek</button></li>
                        <li><button type="button" class="w-full text-left px-4 py-2 hover:bg-gray-100 text-gray-700" onclick="selectCategory('Menu lain')">Menu lain</button></li>
                        <li><button type="button" class="w-full text-left px-4 py-2 hover:bg-gray-100 text-gray-700" onclick="selectCategory('Frozen Food')">Frozen Food</button></li>
                    </ul>
                </div>
            </div>
            <div class="h-6 w-px bg-gray-300 mx-2"></div>
            <input type="text" id="searchInput" placeholder="Cari..." class="flex-1 bg-transparent outline-none text-gray-700 text-[15px] px-2 py-1 border-none shadow-none focus:ring-0 cursor-default hover:cursor-default" />
            <svg class="w-5 h-5 text-gray-400 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-2-2"/>
            </svg>
            <script>
                const dropdownButton = document.getElementById('dropdownButton');
                const dropdownMenu = document.getElementById('dropdownMenu');
                const selectedCategory = document.getElementById('selectedCategory');

                dropdownButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    dropdownMenu.classList.toggle('hidden');
                });

               function selectCategory(category) {
                selectedCategory.textContent = category;
                dropdownMenu.classList.add('hidden');

                const productItems = document.querySelectorAll('.product-item');
                productItems.forEach(item => {
                    const itemCategory = item.dataset.category;
                    if (category === 'Semua' || itemCategory === category.toLowerCase()) {
                        item.classList.remove('hidden');
                    } else {
                        item.classList.add('hidden');
                    }
                });

                // Reset pencarian
                document.getElementById('searchInput').value = '';
            }

            </script>
        </div>
        <!-- Produk Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 md:gap-8 px-2 md:px-0">
            @foreach($stok as $product)
            <div class="product-item bg-white rounded-xl shadow flex flex-col items-center py-8 px-4 min-h-[370px] mb-2"
                data-name="{{ strtolower($product->nama_produk) }}"
                data-category="{{ strtolower($product->kategori) }}">
                <div class="w-40 h-36 bg-gray-200 rounded-lg mb-4 overflow-hidden flex items-center justify-center">
                    @if($product->foto)
                        <img src="data:image/jpeg;base64,{{ base64_encode($product->foto) }}" alt="{{ $product->nama_produk }}" class="object-cover w-full h-full">
                    @else
                        <span class="text-gray-400">No Image</span>
                    @endif
                </div>
                <div class="text-[17px] font-semibold text-[var(--color-one)] mb-1 text-center cursor-default hover:cursor-default">{{ $product->nama_produk }}</div>
                <div class="text-gray-600 text-sm mb-3 cursor-default hover:cursor-default">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
                <button onclick="addToCart({{ $product->id }}, '{{ $product->nama_produk }}', {{ $product->harga }}, '{{ $product->foto ? 'data:image/jpeg;base64,'.base64_encode($product->foto) : '' }}')" class="px-4 py-2 rounded-full font-regular text-sm main-color hover:opacity-90 transition mt-auto" style="color: #fff !important; border: none;">Add to cart</button>
            </div>
            @endforeach
            </div>
            <script> //search fitur
                const searchInput = document.getElementById('searchInput');
                const productItems = document.querySelectorAll('.product-item');

                searchInput.addEventListener("input", function () {
                    const keyword = this.value.toLowerCase();

                    productItems.forEach(item => {
                        const name = item.dataset.name;
                        if (name.includes(keyword)) {
                            item.classList.remove("hidden");
                        } else {
                            item.classList.add("hidden");
                        }

                    });
                });
            </script>

    </section>

    <!-- KONTAK SECTION -->
    <section class="relative min-h-[750px] flex items-center justify-center overflow-hidden mb-0">
        <!-- Background image -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('foto/Tekwan.jpg') }}" alt="Kontak" class="w-full h-full object-cover object-center" style="filter: brightness(0.5);" />
        </div>
        <!-- Konten -->
        <div class="relative z-10 flex flex-col items-center justify-center text-center w-full">
            <p class="text-white text-base md:text-lg mb-1 cursor-default hover:cursor-default">Untuk pemesanan silahkan hubungi kami</p>
            <h2 class="text-white text-3xl md:text-4xl font-bold mb-6 cursor-default hover:cursor-default">Kontak kami</h2>
            <a href="https://wa.me/6285255264868?text=Halo%2C%20saya%20mau%20pesan%20Pempek%20Mak%20Nobel" target="_blank" class="bg-[var(--color-one)] text-white px-8 py-3 rounded-lg font-regular text-lg shadow hover:opacity-90 transition">
                Chat Me
            </a>
        </div>
    </section>

    <!-- MODAL CART -->
    <div id="cartModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 hidden">
        <div class="bg-white rounded-xl shadow-lg w-[95vw] max-w-md p-6 relative">
            <div class="flex items-center justify-between mb-2">
                <span class="text-2xl font-bold text-gray-700">Cart</span>
            </div>
            <hr class="mb-4">
            <!-- Cart Items -->
            <div id="cartItems" class="space-y-4 max-h-56 overflow-y-auto mb-4"></div>
            <hr class="mb-4">
            <!-- Form -->
            <form id="orderForm">
                <label class="block font-semibold text-gray-700 mb-1">Nama</label>
                <input type="text" name="nama" class="w-full border rounded px-3 py-1 mb-3" placeholder="Nama" required>
                <label class="block font-semibold text-gray-700 mb-1">No telp</label>
                <input type="number" name="no_telp" class="w-full border rounded px-3 py-1 mb-3" placeholder="No telp" required id="inputNoTelp" maxlength="15" autocomplete="off">
                <label class="block font-semibold text-gray-700 mb-1">Alamat</label>
                <input type="text" name="alamat" class="w-full border rounded px-3 py-1 mb-3" placeholder="Alamat" required>
            </form>
            <hr class="mb-4">
            <!-- Total & Button -->
            <div class="flex justify-between items-center mb-3">
                <span class="font-semibold text-gray-700">Total</span>
                <span id="cartTotal" class="font-semibold text-gray-700">Rp 0</span>
            </div>
            <button id="orderBtn" type="button" class="w-full bg-[var(--color-one)] text-white py-2 rounded mb-2 font-semibold">Silahkan Order</button>
            <button id="closeCartBtn" type="button" class="w-full bg-gray-100 text-gray-400 py-2 rounded font-semibold cursor-pointer">Masih ingin belanja</button>
        </div>
    </div>

    <script>
        let cart = [];

        function updateCartCount() {
            const badge = document.getElementById('cartCountBadge');
            const count = cart.reduce((sum, item) => sum + item.qty, 0);
            if (count > 0) {
                badge.textContent = count;
                badge.style.display = 'inline-block';
            } else {
                badge.style.display = 'none';
            }
        }


        function addToCart(id, name, price, foto = '') {
            const idx = cart.findIndex(item => item.id === id);
            if (idx > -1) {
                cart[idx].qty += 1;
            } else {
                cart.push({ id, name, price, qty: 1, foto });
            }

            updateCartCount();
            // Tampilkan alert sementara
            const tempAlert = document.createElement('div');
            tempAlert.textContent = name + " ditambahkan ke cart!";
            tempAlert.style.position = 'fixed';
            tempAlert.style.top = '30px';
            tempAlert.style.right = '30px';
            tempAlert.style.background = '#187BCD';
            tempAlert.style.color = '#fff';
            tempAlert.style.padding = '12px 24px';
            tempAlert.style.borderRadius = '8px';
            tempAlert.style.zIndex = 9999;
            tempAlert.style.boxShadow = '0 2px 8px rgba(0,0,0,0.15)';
            tempAlert.style.opacity = '1';
            tempAlert.style.transition = 'opacity 0.5s';
            document.body.appendChild(tempAlert);
            setTimeout(() => {
                tempAlert.style.opacity = '0';
                setTimeout(() => {
                    tempAlert.remove();
                }, 500);
            }, 1000);
        }

        function renderCart() {
            const cartItems = document.getElementById('cartItems');
            const cartTotal = document.getElementById('cartTotal');
            if (cart.length === 0) {
                cartItems.innerHTML = '<div class="text-gray-400 text-center py-8">Cart kosong</div>';
                cartTotal.textContent = 'Rp 0';
                return;
            }
            let html = '';
            let total = 0;
            cart.forEach((item, i) => {
                total += item.price * item.qty;
                html += `
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-gray-200 rounded-lg mr-3 overflow-hidden flex items-center justify-center">
                            ${item.foto ? `<img src="${item.foto}" alt="${item.name}" class="object-cover w-full h-full">` : `<span class="text-gray-400 text-xs">No Image</span>`}
                        </div>
                        <div class="flex-1">
                            <div class="font-medium text-gray-700 leading-tight">${item.name}</div>
                            <div class="flex items-center mt-2">
                                <button onclick="updateQty(${item.id}, -1)" class="border px-2 rounded text-gray-500"${item.qty === 1 ? ' disabled' : ''}>-</button>
                                <span class="mx-2 text-gray-700">${item.qty}</span>
                                <button onclick="updateQty(${item.id}, 1)" class="border px-2 rounded text-gray-500">+</button>
                            </div>
                        </div>
                        <div class="text-gray-700 w-20 text-right">Rp ${item.price.toLocaleString('id-ID')}</div>
                        <button onclick="removeFromCart(${item.id})" class="ml-2 text-gray-400 hover:text-red-500"><svg width="20" height="20" fill="none" stroke="currentColor"><path d="M6 6l8 8M6 14L14 6" stroke-width="2" stroke-linecap="round"/></svg></button>
                    </div>
                `;
            });
            cartItems.innerHTML = html;
            cartTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
            updateCartCount();
        }

        function updateQty(id, delta) {
            const idx = cart.findIndex(item => item.id === id);
            if (idx > -1) {
                cart[idx].qty += delta;
                if (cart[idx].qty < 1) cart[idx].qty = 1;
                renderCart();
            }
        }

        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            renderCart();
        }

        // Buka modal saat paper bag diklik
        document.querySelector('.absolute.top-8.right-24').addEventListener('click', function(e) {
            e.preventDefault();
            renderCart();
            document.getElementById('cartModal').classList.remove('hidden');
        });

        // Tutup modal hanya dengan tombol "Masih ingin belanja"
        document.getElementById('closeCartBtn').addEventListener('click', function() {
            document.getElementById('cartModal').classList.add('hidden');
        });

        document.getElementById('orderBtn').addEventListener('click', function() {
    const form = document.getElementById('orderForm');
    const formData = new FormData(form);

    // Tambahkan data cart ke formData
    formData.append('cart', JSON.stringify(cart));

    fetch('{{ route('order.store') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            // Data customer dari form
            const nama = form.elements['nama'].value;
            const no_telp = form.elements['no_telp'].value;
            const alamat = form.elements['alamat'].value;

            // Data order dari cart
            let pesan = `Halo, saya ingin melakukan pembayaran untuk order:\n\n`;
            cart.forEach(item => {
                pesan += `- ${item.name} x${item.qty} (Rp${item.price.toLocaleString('id-ID')})\n`;
            });
            pesan += `\nTotal: Rp${cart.reduce((sum, item) => sum + item.price * item.qty, 0).toLocaleString('id-ID')}`;
            pesan += `\n\nNama: ${nama}\nNo Telp: ${no_telp}\nAlamat: ${alamat}`;

            // Tampilkan pop up custom langsung tanpa alert/confirm
            const nomorWA = '6281292955848';
            const urlWA = `https://wa.me/${nomorWA}?text=${encodeURIComponent(pesan)}`;
            showOrderSuccessPopup(pesan, urlWA);

            form.reset();
            cart = [];
            renderCart();
            document.getElementById('cartModal').classList.add('hidden');
        } else {
            alert('Gagal order!\n' + (data.message ?? ''));
        }
    })
    .catch(() => alert('Terjadi kesalahan.'));
});

function showOrderSuccessPopup(pesan, urlWA) {
    // Hapus pop up jika sudah ada
    const existing = document.getElementById('orderSuccessPopup');
    if (existing) existing.remove();

    // Buat elemen pop up
    const popup = document.createElement('div');
    popup.id = 'orderSuccessPopup';
    popup.innerHTML = `
        <div style="
            position: fixed; z-index: 9999; left: 0; top: 0; width: 100vw; height: 100vh;
            background: rgba(0,0,0,0.35); display: flex; align-items: center; justify-content: center;">
            <div style="
                background: #fff; border-radius: 18px; box-shadow: 0 8px 32px rgba(24,123,205,0.15);
                padding: 32px 28px; max-width: 90vw; width: 350px; text-align: center; position: relative;">
                <div style="font-size: 2.5rem; color: #22c55e; margin-bottom: 10px;">&#10003;</div>
                <div style="font-size: 1.2rem; font-weight: bold; color: #187BCD;">Order Berhasil!</div>
                <div style="color: #444; margin: 12px 0 20px 0;">Klik tombol di bawah untuk melanjutkan pembayaran lewat WhatsApp.</div>
                <a href="${urlWA}" target="_blank"
                    style="display:inline-block; background:#25D366; color:#fff; font-weight:600; padding:12px 28px; border-radius:8px; text-decoration:none; font-size:1rem; margin-bottom:10px;">
                    Lanjut ke WhatsApp
                </a>
                <br>
                <button onclick="document.getElementById('orderSuccessPopup').remove()" style="
                    margin-top: 8px; background: #eee; color: #187BCD; border: none; padding: 8px 18px; border-radius: 6px; font-weight: 500; cursor: pointer;">
                    Tutup
                </button>
            </div>
        </div>
    `;
    document.body.appendChild(popup);
}
    </script>

    <!-- INFORMATION & FOOTER SECTION -->
    <footer class="w-full bg-[var(--color-one)]">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center md:items-start justify-between px-4 py-4">
            <!-- Copyright -->
            <div class="text-white text-sm mb-4 md:mb-0 mt-3">
                <a href="/login" class="inline-flex items-center cursor-default hover:cursor-default">
                    <span class="mr-1">©</span>2025 Pempek Mak Nobel. All rights reserved.
                </a>
            </div>
            <!-- Kontak Info -->
            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <div class="font-bold text-white text-base cursor-default hover:cursor-default">Kontak</div>
                    <div class="text-white text-xs cursor-default hover:cursor-default">Pempek mak Nobel dapat di order melalui:</div>
                </div>
                <!-- WhatsApp Icon -->
                <div>
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 32 32">
                        <circle cx="16" cy="16" r="13" stroke="white" stroke-width="2"/>
                        <path d="M22.2 19.6c-.3-.2-1.7-.8-2-1s-.5-.2-.7.1-.8 1-1 1.2-.4.2-.7.1a8.1 8.1 0 0 1-2.4-1.5 9.2 9.2 0 0 1-1.7-2.1c-.2-.3 0-.5.1-.7l.7-.8c.1-.2.1-.4 0-.6s-.7-1.7-1-2.3c-.2-.5-.5-.5-.7-.5h-.6c-.2 0-.5.1-.7.3a3.1 3.1 0 0 0-.9 2.2c0 1.2.5 2.3 1.5 3.4a11.7 11.7 0 0 0 4.2 3c1.2.5 2.2.7 3 .7.7 0 1.2-.2 1.5-.4.2-.2.3-.5.3-.7v-.6c0-.2-.1-.5-.3-.7z" stroke="white" stroke-width="1.5" fill="none"/>
                    </svg>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
