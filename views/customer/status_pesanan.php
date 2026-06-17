<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Status Pesanan | PW Coffee</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root { 
            --primary: #607255; 
            --bg: #fcf9f2;      
            --text-main: #3b332f;
        }
        
        *:not(i) {
            font-family: 'Nunito Sans', sans-serif !important;
        }

        body { 
            background-color: var(--bg); 
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
        }

        .app-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 20px 16px; position: sticky; top: 0; background: var(--bg); z-index: 100;
        }
        .content-container { padding: 0 16px; width: 100%; }
        
        @media (min-width: 768px) {
            .app-header {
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
        }
    </style>
</head>
<body class="pb-10">

    <header class="app-header">
        <a href="customer" class="text-xl text-[var(--text-main)] w-10"><i class="fa-solid fa-arrow-left"></i></a>
        <h1 class="text-[17px] font-extrabold flex-1 text-center text-[#4a423e]">Status Pesanan</h1>
        <div class="w-10"></div> 
    </header>

    <main class="content-container">

        <?php if(empty($activeOrders)): ?>
            <div class="text-center mt-20 opacity-50">
                <i class="fa-solid fa-mug-hot text-5xl mb-4 text-gray-400"></i>
                <p class="font-bold text-gray-500">Belum ada pesanan aktif.</p>
            </div>
        <?php else: ?>

            <?php foreach($activeOrders as $order): 
                $status_db = $order['status'];
                $estimasi = '10 Menit';
                
                // Menentukan state timeline
                $step1_active = true;
                $step2_active = ($status_db == 'diproses' || $status_db == 'siap');
                $step3_active = ($status_db == 'siap');

                $teks_status_utama = 'Pesanan dalam Antrian';
                if($status_db == 'diproses') $teks_status_utama = 'Barista sedang<br>menyiapkan...';
                if($status_db == 'siap') $teks_status_utama = 'Pesanan Anda<br>Siap Diambil!';
            ?>

            <div class="mb-10">
                <div class="bg-white rounded-[20px] p-6 shadow-sm border border-gray-100 mb-6 text-center relative overflow-hidden">
                    <div class="flex justify-between items-center relative mb-8 px-2 max-w-[280px] mx-auto z-10">
                        <div class="absolute top-1/2 left-6 right-6 h-[2px] bg-gray-200 -z-10 -translate-y-1/2"></div>
                        <div class="absolute top-1/2 left-6 h-[2px] bg-[var(--primary)] -z-10 -translate-y-1/2 transition-all duration-700" 
                             style="width: <?= $status_db == 'pending' ? '0%' : ($status_db == 'diproses' ? '50%' : '100%') ?>;"></div>

                        <div class="flex flex-col items-center gap-2 bg-white">
                            <div class="w-9 h-9 rounded-full bg-[var(--primary)] text-white flex items-center justify-center shadow-sm">
                                <i class="fa-solid fa-check text-sm"></i>
                            </div>
                            <span class="text-[10px] <?= $step1_active && !$step2_active ? 'font-bold text-[#4a423e]' : 'font-semibold text-gray-400' ?> absolute -bottom-5">Memesan</span>
                        </div>

                        <div class="flex flex-col items-center gap-2 bg-white px-2">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center transition-all duration-500 <?= $step2_active ? 'bg-[var(--primary)] text-white shadow-sm' : 'border-2 border-gray-200 text-gray-300 bg-white' ?>">
                                <?= $step2_active && !$step3_active ? '<i class="fa-solid fa-mug-hot text-sm"></i>' : ($step3_active ? '<i class="fa-solid fa-check text-sm"></i>' : '<i class="fa-solid fa-mug-hot text-sm"></i>') ?>
                            </div>
                            <span class="text-[10px] <?= $step2_active && !$step3_active ? 'font-bold text-[#4a423e]' : 'font-semibold text-gray-400' ?> absolute -bottom-5">Mempersiapkan</span>
                        </div>

                        <div class="flex flex-col items-center gap-2 bg-white pl-2">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center transition-all duration-500 <?= $step3_active ? 'bg-[var(--primary)] text-white shadow-sm' : 'border-2 border-gray-200 text-gray-300 bg-white' ?>">
                                <i class="fa-solid fa-basket-shopping text-sm"></i>
                            </div>
                            <span class="text-[10px] <?= $step3_active ? 'font-bold text-[#4a423e]' : 'font-semibold text-gray-400' ?> absolute -bottom-5">Ready</span>
                        </div>
                    </div>

                    <h2 class="text-xl font-extrabold text-[#4a423e] mb-2 leading-tight mt-6">
                        <?= $teks_status_utama ?>
                    </h2>
                    
                    <?php if($status_db != 'siap'): ?>
                    <p class="text-[13px] text-gray-500 font-semibold">
                        Estimasi pesanan selesai dalam <span class="text-[#4a423e] font-black"><?= $estimasi ?></span>
                    </p>
                    <?php else: ?>
                    <p class="text-[13px] text-[var(--primary)] font-bold">
                        Silakan ambil pesanan di Meja <?= htmlspecialchars($order['nomor_meja']) ?>.
                    </p>
                    <?php endif; ?>
                </div>

                <h3 class="text-[15px] font-extrabold text-[#4a423e] mb-3 ml-1">Detail Pesanan</h3>
                
                <div class="bg-white rounded-[20px] p-5 shadow-sm border border-gray-100 mb-5">
                    <div class="space-y-4 mb-4">
                        <?php foreach($order['items'] as $item): ?>
                        <div class="flex items-start justify-between">
                            <div class="flex gap-3">
                                <div class="w-10 h-10 rounded-xl bg-[#eef2ea] text-[var(--primary)] flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-mug-saucer text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="text-[13px] font-bold text-[#4a423e] leading-tight mb-0.5"><?= $item['qty'] ?>x <?= htmlspecialchars($item['nama_menu']) ?></h4>
                                    <p class="text-[11px] text-gray-400 font-semibold">
                                        <?= !empty($item['varian_note']) ? htmlspecialchars($item['varian_note']) : '-' ?>
                                    </p>
                                </div>
                            </div>
                            <span class="text-[13px] font-black text-[#4a423e]">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <hr class="border-gray-100 my-4">

                    <div class="space-y-2.5">
                        <div class="flex justify-between items-center text-[12px]">
                            <span class="text-gray-500 font-semibold">Order ID</span>
                            <span class="text-[#4a423e] font-bold">#PW-<?= str_pad($order['id'], 6, "0", STR_PAD_LEFT) ?></span>
                        </div>
                        <div class="flex justify-between items-center text-[12px]">
                            <span class="text-gray-500 font-semibold">Metode Pembayaran</span>
                            <span class="text-[#4a423e] font-bold flex items-center gap-1.5 uppercase">
                                <?= htmlspecialchars($order['metode']) ?> 
                                <i class="fa-regular fa-credit-card text-gray-400"></i>
                            </span>
                        </div>
                        <div class="flex justify-between items-center text-[12px] pt-2 mt-2 border-t border-gray-50">
                            <span class="text-gray-500 font-bold">Total Pembayaran</span>
                            <span class="text-[var(--primary)] font-black text-sm">Rp <?= number_format($order['total'], 0, ',', '.') ?></span>
                        </div>
                    </div>
                </div>

                <?php if($order['poin_didapat'] > 0): ?>
                <div class="bg-[#d2dcce] rounded-[20px] p-4 flex items-center justify-between shadow-sm border border-[#c1ccbd]">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-full bg-[var(--primary)] text-white flex items-center justify-center flex-shrink-0 shadow-inner">
                            <i class="fa-solid fa-star text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-[13px] font-extrabold text-[#3a4433] leading-tight mb-0.5">+<?= $order['poin_didapat'] ?> Poin Loyalty</h4>
                            <p class="text-[10px] text-[#4d5c44] font-bold leading-snug">
                                Poin telah berhasil ditambahkan ke akun Anda
                            </p>
                        </div>
                    </div>
                    <i class="fa-solid fa-check-circle text-[#607255] text-lg pr-1 opacity-80"></i>
                </div>
                <?php endif; ?>

            </div>
            <hr class="border-2 border-gray-100 my-8 rounded-full">
            <?php endforeach; ?>

        <?php endif; ?>

    </main>

</body>
</html>