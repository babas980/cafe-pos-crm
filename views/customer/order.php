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
        
        <div class="mb-4">
            <div class="search-box rounded-search">
                <i class="fa-solid fa-magnifying-glass text-[var(--text-muted)] text-sm"></i>
                <input type="text" placeholder="Cari pesanan..." class="bg-transparent border-none outline-none w-full text-sm font-bold focus:ring-0">
            </div>
        </div>

        <div class="mt-4">
            <h2 class="text-md font-bold mb-4 text-[var(--text-main)]">Keranjang</h2>

            <div class="space-y-3">
                <?php if (!empty($cartData)): ?>
                    <?php foreach ($cartData as $item): ?>
                        <div class="flex items-center gap-3">
                            <input type="checkbox" 
                                   <?= $item['is_selected'] ? 'checked' : '' ?> 
                                   onclick="location.href='order?action=toggle_select&id=<?= $item['id_keranjang'] ?>'">
                            
                            <div class="flex-1 bg-[var(--primary)] text-white p-3 rounded-custom flex items-center justify-between shadow-sm <?= !$item['is_selected'] ? 'opacity-40' : '' ?>">
                                <div class="flex items-center gap-3">
                                    <div class="bg-white/20 rounded-lg p-1 relative flex-shrink-0">
                                        <img src="assets/img/menu/<?= $item['detail']['gambar'] ?>" 
                                             onerror="this.src='https://placehold.co/150x150?text=Menu';" 
                                             class="w-12 h-12 object-contain">
                                        <?php if ($item['is_free']): ?>
                                            <span class="absolute -top-1 -left-1 bg-yellow-400 text-[8px] text-amber-900 font-black px-1 rounded-sm shadow-sm">REWARD</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex flex-col justify-center">
                                        <h4 class="item-title"><?= htmlspecialchars($item['detail']['nama_menu']) ?></h4>
                                        
                                        <?php 
                                            $varian_text = '';
                                            $raw_varian = '';
                                            
                                            // 1. Ambil teks varian dari sumber manapun yang tersedia
                                            if (!empty($item['varian']) && $item['varian'] !== '-') {
                                                $raw_varian = $item['varian'];
                                            } elseif (!empty($item['varian_note']) && $item['varian_note'] !== '-') {
                                                $raw_varian = $item['varian_note'];
                                            } elseif (strpos($item['id_keranjang'], '_') !== false && strpos($item['id_keranjang'], 'free') === false) {
                                                $parts = explode('_', $item['id_keranjang']);
                                                array_shift($parts); // Hapus angka ID
                                                $raw_varian = implode(', ', $parts);
                                            }

                                            if ($raw_varian !== '') {
                                                // 2. Ubah underscore (_) atau strip (-) bawaan menjadi koma
                                                $varian_text = str_replace(['_', '-'], ', ', $raw_varian);
                                                
                                                // 3. JIKA TEKS MENYATU (misal: "IceMediumNormal")
                                                // Deteksi huruf kecil bertemu kapital, lalu sisipkan koma dan spasi di tengahnya
                                                $varian_text = preg_replace('/([a-z])([A-Z])/', '$1, $2', $varian_text);
                                                
                                                // 4. JIKA KOMA TIDAK ADA SPASINYA (misal: "Ice,Medium,Normal")
                                                // Ubah koma rapet menjadi koma berspasi
                                                $varian_text = str_replace(',', ', ', $varian_text);
                                                
                                                // 5. Bersihkan koma ganda atau spasi berlebih
                                                $varian_text = preg_replace('/(,\s*)+/', ', ', $varian_text);
                                                $varian_text = trim($varian_text, ' ,');
                                            }

                                            // 6. Logika Penambahan Harga Jika Large (+4000)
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

                                        <p class="text-[12px] opacity-90 font-medium leading-none">
                                            <?= $item['is_free'] ? '<span class="line-through opacity-60">Rp '.number_format($item_price,0,',','.').'</span> Free' : 'Rp '.number_format($item_price, 0, ',', '.') ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 pr-1">
                                    <a href="order?action=minus&id=<?= $item['id_keranjang'] ?>" class="text-lg font-bold hover:opacity-70">-</a>
                                    <div class="w-6 h-6 bg-white/25 rounded flex items-center justify-center text-white text-[11px] font-bold">
                                        <?= $item['qty'] ?>
                                    </div>
                                    <a href="order?action=add&id=<?= $item['id_keranjang'] ?>" class="text-lg font-bold hover:opacity-70">+</a>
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

    <script>
        function handleOrder() {
            location.href = 'checkout'; 
        }
    </script>
</body>
</html>