<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Order | PW Coffee</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #6a7b5a;
            --bg: #fbf7ee;
            --text-main: #3b332f;
            --text-muted: #8a8a8a;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-pill: 999px;
        }

        * { 
            box-sizing: border-box; 
            font-family: 'Nunito Sans', sans-serif; 
            transition: 0.2s ease-in-out; 
        }

        body { 
            background-color: var(--bg); 
            color: var(--text-main);
            margin: 0;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .rounded-custom { border-radius: var(--radius-md); }
        .rounded-search { border-radius: var(--radius-pill); }

        /* --- Menu Header --- */
        .menu-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 20px 16px; position: sticky; top: 0; background: var(--bg); z-index: 100;
        }

        .search-box {
            background: #ededed; padding: 10px 18px;
            display: flex; align-items: center; gap: 12px;
        }

        .item-title { font-size: 14px; font-weight: 700; line-height: 1.2; }

        input[type="checkbox"] {
            accent-color: var(--primary);
            width: 18px; height: 18px; cursor: pointer;
        }

        /* --- FORMAT STRUKTUR KONTAINER --- */
        .content-container {
            padding: 0 16px;
            width: 100%;
        }

        @media (min-width: 768px) {
            .menu-header {
                max-width: 1200px;
                margin-left: auto !important;
                margin-right: auto !important;
                padding-left: 32px !important;
                padding-right: 32px !important;
            }

            .content-container {
                max-width: 1200px;
                margin-left: auto;
                margin-right: auto;
                padding-left: 32px;
                padding-right: 32px;
            }

            .content-container > .mb-4 {
                margin-bottom: 35px !important;
            }

            .bottom-bar-wrapper {
                max-width: 1200px;
                margin-left: auto;
                margin-right: auto;
                padding-left: 8px;
                padding-right: 8px;
            }
        }
    </style>
</head>
<body class="pb-40">

    <?php include __DIR__ . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'sidebar.php'; ?>

    <div class="menu-header">
        <a href="menu" class="text-xl text-[var(--text-main)]">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-lg font-bold tracking-tight">Order</h1>
        <div style="cursor:pointer; font-size: 20px;" onclick="openSidebar()"><i class="fa-solid fa-bars"></i></div>
    </div>

    <div class="content-container">
        
        <div class="mb-4 relative">
            <div class="search-box rounded-search">
                <i class="fa-solid fa-magnifying-glass text-[var(--text-muted)] text-sm"></i>
                <input type="text" id="searchCart" onkeyup="searchGlobalMenu()" placeholder="Cari menu baru untuk ditambah..." class="bg-transparent border-none outline-none w-full text-sm font-bold focus:ring-0">
            </div>
            
            <!-- Dropdown Hasil Pencarian Global -->
            <div id="searchDropdown" class="absolute top-full left-0 right-0 mt-2 bg-white rounded-xl shadow-[0_10px_25px_rgba(0,0,0,0.1)] border border-gray-100 hidden z-50 overflow-hidden max-h-72 overflow-y-auto">
                <!-- Hasil di-inject via JS -->
            </div>
        </div>

        <div class="mt-4">
            <h2 class="text-md font-bold mb-4 text-[var(--text-main)]">Keranjang</h2>

            <div class="space-y-3">
                <?php if (!empty($cartData)): ?>
                    <?php foreach ($cartData as $item): ?>
                        <div class="flex items-center gap-3 cart-row-item">
                            <input type="checkbox" 
                                   <?= $item['is_selected'] ? 'checked' : '' ?> 
                                   onclick="location.href='order?action=toggle_select&id=<?= $item['id_keranjang'] ?>'">
                            
                            <div class="cart-box flex-1 bg-[var(--primary)] text-white p-3 rounded-custom flex items-center justify-between shadow-sm <?= !$item['is_selected'] ? 'opacity-40' : '' ?> transition-transform duration-300">
                                <div class="flex items-center gap-3">
                                    <div class="bg-white/20 rounded-lg p-1 relative flex-shrink-0">
                                        <img src="assets/img/menu/<?= $item['detail']['gambar'] ?>" 
                                             onerror="this.src='https://placehold.co/150x150?text=Menu';" 
                                             class="w-12 h-12 object-contain">
                                        <?php if ($item['is_free']): ?>
                                            <span class="absolute -top-1 -left-1 bg-yellow-400 text-[8px] text-amber-900 font-black px-1 rounded-sm shadow-sm">REWARD</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex flex-col justify-center cart-item-wrapper">
                                        <h4 class="item-title cart-item-name"><?= htmlspecialchars($item['detail']['nama_menu']) ?></h4>
                                        
                                        <?php 
                                            $varian_text = '';
                                            $raw_varian = '';
                                            
                                            if (!empty($item['varian']) && $item['varian'] !== '-') {
                                                $raw_varian = $item['varian'];
                                            } elseif (!empty($item['varian_note']) && $item['varian_note'] !== '-') {
                                                $raw_varian = $item['varian_note'];
                                            } elseif (strpos($item['id_keranjang'], '_') !== false && strpos($item['id_keranjang'], 'free') === false) {
                                                $parts = explode('_', $item['id_keranjang']);
                                                array_shift($parts); 
                                                $raw_varian = implode(', ', $parts);
                                            }

                                            if ($raw_varian !== '') {
                                                $varian_text = str_replace(['_', '-'], ', ', $raw_varian);
                                                $varian_text = preg_replace('/([a-z])([A-Z])/', '$1, $2', $varian_text);
                                                $varian_text = str_replace(',', ', ', $varian_text);
                                                $varian_text = preg_replace('/(,\s*)+/', ', ', $varian_text);
                                                $varian_text = trim($varian_text, ' ,');
                                            }

                                            $item_price = $item['detail']['harga'];
                                            if (stripos($varian_text, 'Large') !== false) {
                                                $item_price += 4000;
                                            }
                                        ?>

                                        <?php if($varian_text !== ''): ?>
                                            <p class="text-[10px] text-gray-200 font-semibold leading-tight mt-0.5 mb-1.5 line-clamp-1 max-w-[140px]">
                                                <?= htmlspecialchars($varian_text) ?>
                                            </p>
                                        <?php else: ?>
                                            <div class="h-1.5"></div>
                                        <?php endif; ?>

                                        <p class="text-[12px] opacity-90 font-medium leading-none price-text">
                                            <?= $item['is_free'] ? '<span class="line-through opacity-60">Rp '.number_format($item_price,0,',','.').'</span> Free' : 'Rp '.number_format($item_price, 0, ',', '.') ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 pr-1">
                                    <a href="order?action=minus&id=<?= $item['id_keranjang'] ?>" class="text-lg font-bold hover:opacity-70">-</a>
                                    <div class="w-6 h-6 bg-white/25 rounded flex items-center justify-center text-white text-[11px] font-bold">
                                        <?= $item['qty'] ?>
                                    </div>
                                    <a href="order?action=add&id=<?= $item['id_keranjang'] ?>" class="text-lg font-bold hover:opacity-70 add-btn-link">+</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-12 opacity-40">
                        <i class="fa-solid fa-basket-shopping text-3xl mb-2"></i>
                        <p class="text-xs font-bold">Keranjang anda kosong</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-6 mb-6 text-center">
                <button onclick="location.href='menu'" class="bg-white border-2 border-[var(--primary)] text-[var(--primary)] px-5 py-2 rounded-full font-extrabold text-xs shadow-sm active:scale-95 transition-all hover:bg-[var(--primary)] hover:text-white inline-flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-plus-circle"></i> Tambah Menu Lain
                </button>
            </div>

        </div>
    </div>

    <div class="fixed bottom-0 left-0 right-0 bg-[var(--bg)] border-t border-gray-200 z-20 shadow-[0_-8px_15px_rgba(0,0,0,0.03)]">
        <div class="bottom-bar-wrapper">
            <div class="flex justify-between items-center px-6 py-2 border-b border-gray-100 bg-white/50">
                <span class="text-[10px] font-extrabold text-[var(--text-main)] uppercase tracking-wider">Voucer Terpasang</span>
                <div class="flex items-center gap-2">
                    <?php if ($voucher_aktif): ?>
                        <?php if ($total_harga >= $voucher_aktif['min_beli']): ?>
                            <span class="text-emerald-700 font-bold text-xs">
                                <?= $voucher_aktif['tipe'] == 'persen' ? 'Diskon ' . $voucher_aktif['nilai'] . '%' : 'Potongan Rp ' . number_format($voucher_aktif['nilai'], 0, ',', '.') ?>
                            </span>
                            <span class="text-[9px] bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full font-black uppercase"><?= $voucher_aktif['kode_voucher'] ?></span>
                        <?php else: ?>
                            <span class="text-amber-600 font-semibold text-[11px] italic">
                                Belanja kurang Rp <?= number_format($voucher_aktif['min_beli'] - $total_harga, 0, ',', '.') ?> lagi
                            </span>
                        <?php endif; ?>
                        <i class="fa-solid fa-ticket text-orange-500 text-xs"></i>
                    <?php else: ?>
                        <span class="text-gray-400 font-medium text-xs italic">Tidak ada voucher aktif</span>
                        <i class="fa-solid fa-ticket text-gray-300 text-xs"></i>
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex items-center justify-between px-6 py-4">
                <div class="flex items-center gap-3 cursor-pointer" onclick="location.href='order?action=toggle_all'">
                    <input type="checkbox" 
                           <?= (!empty($_SESSION['cart']) && $jumlah_dicentang == count($_SESSION['cart'])) ? 'checked' : '' ?>
                           class="pointer-events-none">
                    <span class="text-xs font-bold">Semua</span>
                </div>
                
                <div class="flex items-center gap-5">
                    <div class="text-right">
                        <p class="text-[9px] text-[var(--text-muted)] font-bold uppercase tracking-widest">Total Bayar</p>
                        <?php if ($diskon > 0): ?>
                            <p class="text-[10px] text-gray-400 line-through font-semibold leading-none mb-0.5">Rp <?= number_format($total_harga, 0, ',', '.') ?></p>
                            <p class="text-sm font-black text-emerald-700 leading-none">Rp <?= number_format($total_akhir, 0, ',', '.') ?></p>
                        <?php else: ?>
                            <p class="text-sm font-black text-[var(--text-main)]">Rp <?= number_format($total_harga, 0, ',', '.') ?></p>
                        <?php endif; ?>
                    </div>
                    <button onclick="handleOrder()" 
                            <?= $jumlah_dicentang <= 0 ? 'disabled' : '' ?>
                            class="bg-[var(--primary)] text-white px-7 py-2.5 rounded-lg font-bold text-xs shadow-md active:scale-95 disabled:bg-gray-400 disabled:shadow-none transition">
                        Order
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- FITUR BARU: MODAL VARIAN UNTUK SEARCH GLOBAL -->
    <div id="customModal" class="fixed inset-0 hidden z-[9999] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeCustomModal()"></div>
        
        <div class="relative bg-[#fbf7ee] w-full max-w-md rounded-2xl p-6 shadow-2xl max-h-[90vh] overflow-y-auto text-[#3b332f] z-10">
            <div class="flex items-center gap-4 mb-6">
                <img id="modalProductImg" src="" class="w-20 h-20 object-contain drop-shadow-md">
                <div>
                    <h3 id="modalProductName" class="text-xl font-extrabold">Nama Menu</h3>
                    <p class="text-sm font-semibold text-[#6a7b5a] mt-1"><i class="fa-solid fa-star text-yellow-400"></i> 4.9 (120+ review)</p>
                </div>
            </div>

            <form id="customizationForm">
                <input type="hidden" id="modalProductId" name="product_id">

                <div class="mb-5">
                    <label class="block font-extrabold text-sm mb-2 text-[#3b332f]">Suhu</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="suhu" value="Ice" checked class="peer hidden">
                            <div class="border border-[#6a7b5a]/30 rounded-xl py-3 text-center font-bold text-sm bg-white peer-checked:bg-[#6a7b5a] peer-checked:text-white transition-all flex items-center justify-center gap-2">
                                <i class="fa-solid fa-snowflake"></i> Ice
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="suhu" value="Hot" class="peer hidden">
                            <div class="border border-[#6a7b5a]/30 rounded-xl py-3 text-center font-bold text-sm bg-white peer-checked:bg-[#6a7b5a] peer-checked:text-white transition-all flex items-center justify-center gap-2">
                                <i class="fa-solid fa-mug-hot"></i> Hot
                            </div>
                        </label>
                    </div>
                </div>

                <div class="mb-5">
                    <label class="block font-extrabold text-sm mb-2 text-[#3b332f]">Ukuran</label>
                    <div class="space-y-2">
                        <label class="flex items-center justify-between border border-[#6a7b5a]/20 bg-white rounded-xl p-4 cursor-pointer">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="ukuran" value="Medium" checked class="accent-[#6a7b5a] w-5 h-5">
                                <span class="font-bold text-sm">Medium</span>
                            </div>
                        </label>
                        <label class="flex items-center justify-between border border-[#6a7b5a]/20 bg-white rounded-xl p-4 cursor-pointer">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="ukuran" value="Large" class="accent-[#6a7b5a] w-5 h-5">
                                <span class="font-bold text-sm">Large</span>
                            </div>
                            <span class="text-xs font-bold text-gray-500">+ Rp 4.000</span>
                        </label>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block font-extrabold text-sm mb-2 text-[#3b332f]">Level Gula</label>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="sugar" value="Less Sugar" class="peer hidden">
                            <div class="border border-[#6a7b5a]/30 rounded-xl py-2.5 text-center font-bold text-xs bg-white peer-checked:bg-[#6a7b5a] peer-checked:text-white transition-all">
                                Less Sugar
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="sugar" value="Normal" checked class="peer hidden">
                            <div class="border border-[#6a7b5a]/30 rounded-xl py-2.5 text-center font-bold text-xs bg-white peer-checked:bg-[#6a7b5a] peer-checked:text-white transition-all">
                                Normal
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="sugar" value="Extra Sugar" class="peer hidden">
                            <div class="border border-[#6a7b5a]/30 rounded-xl py-2.5 text-center font-bold text-xs bg-white peer-checked:bg-[#6a7b5a] peer-checked:text-white transition-all">
                                Extra Sugar
                            </div>
                        </label>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="closeCustomModal()" class="w-1/3 border border-[#6a7b5a] text-[#6a7b5a] font-bold py-3 rounded-xl text-sm active:scale-95">Batal</button>
                    <button type="submit" class="w-2/3 bg-[#6a7b5a] text-white font-bold py-3 rounded-xl text-sm shadow-md active:scale-95">Tambahkan</button>
                </div>
            </form>
        </div>
    </div>

    <?php 
        // Mengambil semua data menu ke dalam variabel JavaScript untuk pencarian Global
        global $pdo;
        if (!isset($pdo)) { require __DIR__ . '/../../../config/database.php'; }
        $stmtMenu = $pdo->query("SELECT id, nama_menu, harga, gambar, kategori FROM menu");
        $allMenusForSearch = $stmtMenu->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <script>
        function handleOrder() {
            location.href = 'checkout'; 
        }

        // Data semua menu dari Database 
        const menuKatalog = <?= json_encode($allMenusForSearch) ?>;

        // FITUR BARU: Pencarian Global Seluruh Menu (Bukan hanya di keranjang)
        function searchGlobalMenu() {
            let input = document.getElementById('searchCart').value.toLowerCase();
            let dropdown = document.getElementById('searchDropdown');
            dropdown.innerHTML = '';
            
            if (input.length < 1) {
                dropdown.classList.add('hidden');
                return;
            }

            let foundCount = 0;
            menuKatalog.forEach((menu) => {
                if (menu.nama_menu.toLowerCase().includes(input)) {
                    foundCount++;
                    
                    let imgSrc = 'assets/img/menu/' + menu.gambar;
                    let priceText = 'Rp ' + parseInt(menu.harga).toLocaleString('id-ID');
                    
                    // Cek jika kategori kopi/non-coffee arahkan ke modal varian, jika tidak langsung add to cart
                    let addAction = (menu.kategori === 'coffee' || menu.kategori === 'non coffee') 
                        ? `openCustomModal(${menu.id}, '${menu.nama_menu.replace(/'/g, "\\'")}', '${imgSrc}')`
                        : `addToCartAjax(${menu.id})`;

                    let div = document.createElement('div');
                    div.className = "px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 flex items-center gap-3 transition-colors";
                    div.innerHTML = `
                        <div class="bg-white rounded-lg p-1 border border-gray-200 flex-shrink-0 w-12 h-12 flex items-center justify-center">
                            <img src="${imgSrc}" class="w-10 h-10 object-contain mix-blend-multiply" onerror="this.src='https://placehold.co/150x150?text=Menu';">
                        </div>
                        <div class="flex-1">
                            <h4 class="text-sm font-extrabold text-[#3b332f] leading-tight">${menu.nama_menu}</h4>
                            <p class="text-xs font-bold text-[#6a7b5a] mt-0.5">${priceText}</p>
                        </div>
                        <button onclick="${addAction}; event.stopPropagation();" class="w-8 h-8 bg-[#6a7b5a] text-white rounded-full flex items-center justify-center font-bold shadow-md active:scale-95 transition-transform">
                            <i class="fa-solid fa-plus text-sm"></i>
                        </button>
                    `;
                    dropdown.appendChild(div);
                }
            });

            if (foundCount === 0) {
                dropdown.innerHTML = '<div class="px-4 py-4 text-center text-xs font-semibold text-gray-400">Menu tidak ditemukan.</div>';
            }

            dropdown.classList.remove('hidden');
        }

        document.addEventListener('click', function(event) {
            let searchBox = document.querySelector('.search-box');
            let dropdown = document.getElementById('searchDropdown');
            if (!searchBox.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });

        // FUNGSI UNTUK MENAMBAH MENU DARI DROPDOWN
        function openCustomModal(id, name, img) {
            document.getElementById('modalProductId').value = id;
            document.getElementById('modalProductName').innerText = name;
            document.getElementById('modalProductImg').src = img;
            document.getElementById('customizationForm').reset();
            document.getElementById('customModal').classList.remove('hidden');
        }

        function closeCustomModal() {
            document.getElementById('customModal').classList.add('hidden');
        }

        document.getElementById('customizationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('modalProductId').value;
            const suhu = document.querySelector('input[name="suhu"]:checked').value;
            const ukuran = document.querySelector('input[name="ukuran"]:checked').value;
            const sugar = document.querySelector('input[name="sugar"]:checked').value;
            const varianNote = `${suhu}, ${ukuran}, ${sugar}`;

            addToCartAjax(id, varianNote);
            closeCustomModal();
        });

        function addToCartAjax(id, varianNote = '-') {
            fetch(`cart?action=add_ajax&id=${id}&varian=${encodeURIComponent(varianNote)}`)
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    window.location.reload(); 
                }
            })
            .catch(err => console.error("Gagal menambah pesanan", err));
        }
    </script>
</body>
</html>