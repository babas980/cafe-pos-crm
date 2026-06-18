<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Checkout | PW Coffee</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://unpkg.com/html5-qrcode"></script>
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

        /* Container Desktop Alignment */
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
            .bottom-bar-wrapper {
                max-width: 1200px;
                margin: 0 auto;
                padding-left: 10px;
                padding-right: 10px;
            }
        }

        #modalBarcode { display: none; }
        #modalBarcode.active { display: flex; }
        #reader { width: 100% !important; border: none !important; border-radius: 12px; overflow: hidden; }
        
        /* Animasi Dropdown Custom */
        .custom-dropdown-list { display: none; }
        .custom-dropdown-list.show { display: block; animation: fadeIn 0.2s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="pb-24">

    <?php include __DIR__ . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'sidebar.php'; ?>

    <header class="app-header flex items-center justify-between p-5 sticky top-0 bg-[var(--bg)] z-40">
        <a href="order" class="text-xl text-[var(--text-main)] w-10"><i class="fa-solid fa-arrow-left"></i></a>
        <h1 class="text-xl font-extrabold flex-1 text-center text-[#4a423e]">Checkout</h1>
        <button onclick="openSidebar()" class="text-2xl text-[var(--text-main)] w-10 text-right"><i class="fa-solid fa-bars"></i></button>
    </header>

    <main class="content-container space-y-4">
        
        <div class="bg-white rounded-2xl p-4 flex items-center justify-between shadow-sm border border-gray-100">
            <div class="flex items-center gap-4 flex-1">
                <i class="fa-solid fa-chair text-gray-400 text-lg w-5"></i>
                <input type="number" id="nomor_meja" placeholder="Nomor Meja" class="font-bold text-[#4a423e] text-md outline-none w-full bg-transparent">
            </div>
            <button onclick="toggleScanner()" class="text-gray-500 hover:text-black active:scale-90 transition">
                <i class="fa-solid fa-expand text-xl"></i>
            </button>
        </div>
        
        <div id="scanner_container" class="hidden bg-white p-2 rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div id="reader"></div>
            <button onclick="toggleScanner()" class="w-full mt-2 text-[11px] font-bold text-red-500 uppercase py-2">Batal Scan</button>
        </div>

        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
            <h3 class="font-bold text-[#4a423e] mb-3">Voucer</h3>
            
            <div class="relative w-full mb-3">
                <?php 
                $initialDropdownText = "Tidak pakai voucer";
                if ($voucher_aktif) {
                    foreach($myVouchers as $v) {
                        if($v['id'] == $voucher_aktif['id']) {
                            $display = ($v['tipe'] == 'persen') ? $v['nilai'] . '%' : 'Rp ' . number_format($v['nilai'], 0, ',', '.');
                            $initialDropdownText = $v['nama_promo'] . ' (Potongan ' . $display . ')';
                        }
                    }
                }
                ?>
                <div id="customSelectBtn" onclick="toggleDropdown(event)" class="w-full bg-gray-50 border border-gray-200 text-[#4a423e] py-3 px-4 rounded-xl font-bold text-[13px] flex justify-between items-center cursor-pointer transition shadow-inner">
                    <span id="customSelectText" class="truncate pr-2"><?= $initialDropdownText ?></span>
                    <i class="fa-solid fa-chevron-down text-gray-400 text-xs"></i>
                </div>

                <ul id="customSelectList" class="custom-dropdown-list absolute z-50 w-full bg-white border border-gray-100 rounded-xl shadow-xl mt-2 max-h-48 overflow-y-auto">
                    <li onclick="selectCustomVoucher('', '', 'Pilih Voucer...', 'Tidak pakai voucer')" class="px-4 py-3 hover:bg-gray-50 cursor-pointer text-[13px] font-bold text-gray-500 border-b border-gray-50 transition">
                        <i class="fa-solid fa-circle-xmark mr-2 text-gray-400"></i> Tidak pakai voucer
                    </li>
                    <?php foreach($myVouchers as $v): 
                        $display_nilai = ($v['tipe'] == 'persen') ? $v['nilai'] . '%' : 'Rp ' . number_format($v['nilai'], 0, ',', '.');
                        $dropdown_text = $v['nama_promo'] . ' (Potongan ' . $display_nilai . ')';
                    ?>
                        <li onclick="selectCustomVoucher('<?= $v['id'] ?>', '<?= $v['kode_voucher'] ?>', '<?= $display_nilai ?>', '<?= $dropdown_text ?>')" class="px-4 py-3 hover:bg-[var(--bg)] cursor-pointer text-[13px] font-bold text-[#4a423e] border-b border-gray-50 transition">
                            <i class="fa-solid fa-ticket text-[var(--primary)] mr-2"></i> <?= $dropdown_text ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="bg-[var(--primary)] rounded-xl p-3 flex justify-between items-center">
                <?php if ($voucher_aktif && $total_harga >= $voucher_aktif['min_beli']): ?>
                    <p id="selected_voucher_text" class="text-yellow-300 font-extrabold text-sm">
                        <?= ($voucher_aktif['tipe'] == 'persen') ? $voucher_aktif['nilai'] . '%' : 'Rp ' . number_format($voucher_aktif['nilai'], 0, ',', '.') ?>
                    </p>
                    <span class="text-[10px] bg-white/20 text-white px-2 py-0.5 rounded uppercase font-bold tracking-wider">Terpasang</span>
                <?php elseif ($voucher_aktif): ?>
                     <p id="selected_voucher_text" class="text-yellow-300 font-extrabold text-sm">Belum memenuhi syarat</p>
                <?php else: ?>
                    <p id="selected_voucher_text" class="text-white font-extrabold text-sm opacity-80">Tidak pakai voucer</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
            <h3 class="font-bold text-[#4a423e] mb-3">Metode Pembayaran</h3>
            
            <div class="relative w-full">
                <input type="hidden" id="input_metode_bayar" value="qris">
                
                <div id="payMethodBtn" onclick="togglePayMethod(event)" class="w-full bg-gray-50 border border-gray-200 text-[#4a423e] py-3 px-4 rounded-xl font-bold text-[13px] flex justify-between items-center cursor-pointer transition shadow-inner">
                    <div class="flex items-center gap-3" id="payMethodDisplay">
                        <div class="w-6 flex justify-center items-center" id="payMethodIcon">
                            <img src="assets/img/icon/qr.png" alt="QRIS" class="h-4 object-contain">
                        </div>
                        <span id="payMethodText" class="truncate">QRIS</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-gray-400 text-xs"></i>
                </div>

                <ul id="payMethodList" class="custom-dropdown-list absolute z-40 w-full bg-white border border-gray-100 rounded-xl shadow-xl mt-2 overflow-hidden overflow-y-auto max-h-72">
                    
                    <li onclick="selectPayMethod('qris', 'QRIS')" class="px-4 py-3 hover:bg-gray-50 cursor-pointer text-[13px] font-bold text-[#4a423e] border-b border-gray-100 transition flex items-center gap-3">
                        <div class="w-6 flex justify-center"><img src="assets/img/icon/qr.png" alt="QRIS" class="h-4 object-contain"></div> QRIS
                    </li>

                    <li>
                        <div onclick="toggleSubMenu('ewalletSub', event)" class="px-4 py-3 hover:bg-gray-50 cursor-pointer text-[13px] font-bold text-[#4a423e] border-b border-gray-100 transition flex justify-between items-center">
                            <div class="flex items-center gap-3">
                                <div class="w-6 flex justify-center"><i class="fa-solid fa-wallet text-purple-500 text-[15px]"></i></div> E-Wallet
                            </div>
                            <i id="ewalletSubIcon" class="fa-solid fa-chevron-right text-gray-400 text-[10px] transition-transform duration-200"></i>
                        </div>
                        <ul id="ewalletSub" class="hidden bg-gray-50/80 border-b border-gray-100 shadow-inner">
                            <li onclick="selectPayMethod('dana', 'DANA')" class="pl-12 pr-4 py-2.5 hover:bg-gray-100 cursor-pointer text-[13px] font-bold text-[#4a423e] border-b border-gray-100 transition flex items-center gap-3">
                                <div class="w-6 flex justify-center"><i class="fa-solid fa-wallet text-blue-500"></i></div> DANA
                            </li>
                            <li onclick="selectPayMethod('ovo', 'OVO')" class="pl-12 pr-4 py-2.5 hover:bg-gray-100 cursor-pointer text-[13px] font-bold text-[#4a423e] border-b border-gray-100 transition flex items-center gap-3">
                                <div class="w-6 flex justify-center"><img src="assets/img/icon/ovo.png" alt="OVO" class="h-3 object-contain opacity-80"></div> OVO
                            </li>
                            <li onclick="selectPayMethod('gopay', 'Gopay')" class="pl-12 pr-4 py-2.5 hover:bg-gray-100 cursor-pointer text-[13px] font-bold text-[#4a423e] transition flex items-center gap-3">
                                <div class="w-6 flex justify-center"><img src="assets/img/icon/gopay.png" alt="Gopay" class="h-3 object-contain opacity-80"></div> Gopay
                            </li>
                        </ul>
                    </li>

                    <li>
                        <div onclick="toggleSubMenu('bankSub', event)" class="px-4 py-3 hover:bg-gray-50 cursor-pointer text-[13px] font-bold text-[#4a423e] border-b border-gray-100 transition flex justify-between items-center">
                            <div class="flex items-center gap-3">
                                <div class="w-6 flex justify-center"><i class="fa-solid fa-building-columns text-blue-600 text-[15px]"></i></div> Transfer Bank
                            </div>
                            <i id="bankSubIcon" class="fa-solid fa-chevron-right text-gray-400 text-[10px] transition-transform duration-200"></i>
                        </div>
                        <ul id="bankSub" class="hidden bg-gray-50/80 border-b border-gray-100 shadow-inner">
                            <li onclick="selectPayMethod('bank_bca', 'Transfer BCA')" class="pl-12 pr-4 py-2.5 hover:bg-gray-100 cursor-pointer text-[13px] font-bold text-[#4a423e] border-b border-gray-100 transition flex items-center gap-3">
                                <div class="w-6 flex justify-center"><i class="fa-solid fa-building-columns text-blue-600 text-[13px]"></i></div> BCA
                            </li>
                            <li onclick="selectPayMethod('bank_mandiri', 'Transfer Mandiri')" class="pl-12 pr-4 py-2.5 hover:bg-gray-100 cursor-pointer text-[13px] font-bold text-[#4a423e] border-b border-gray-100 transition flex items-center gap-3">
                                <div class="w-6 flex justify-center"><i class="fa-solid fa-building-columns text-blue-800 text-[13px]"></i></div> Mandiri
                            </li>
                            <li onclick="selectPayMethod('bank_bni', 'Transfer BNI')" class="pl-12 pr-4 py-2.5 hover:bg-gray-100 cursor-pointer text-[13px] font-bold text-[#4a423e] border-b border-gray-100 transition flex items-center gap-3">
                                <div class="w-6 flex justify-center"><i class="fa-solid fa-building-columns text-orange-600 text-[13px]"></i></div> BNI
                            </li>
                            <li onclick="selectPayMethod('bank_bri', 'Transfer BRI')" class="pl-12 pr-4 py-2.5 hover:bg-gray-100 cursor-pointer text-[13px] font-bold text-[#4a423e] border-b border-gray-100 transition flex items-center gap-3">
                                <div class="w-6 flex justify-center"><i class="fa-solid fa-building-columns text-blue-500 text-[13px]"></i></div> BRI
                            </li>
                            <!-- TAMBAHAN BANK BPD -->
                            <li onclick="selectPayMethod('bank_bpd', 'Transfer BPD')" class="pl-12 pr-4 py-2.5 hover:bg-gray-100 cursor-pointer text-[13px] font-bold text-[#4a423e] border-b border-gray-100 transition flex items-center gap-3">
                                <div class="w-6 flex justify-center"><i class="fa-solid fa-building-columns text-green-600 text-[13px]"></i></div> BPD
                            </li>
                        </ul>
                    </li>

                    <li onclick="selectPayMethod('cash', 'Bayar Tunai di Kasir')" class="px-4 py-3 hover:bg-gray-50 cursor-pointer text-[13px] font-bold text-[#4a423e] transition flex items-center gap-3">
                        <div class="w-6 flex justify-center"><i class="fa-solid fa-money-bill-wave text-emerald-600 text-[15px]"></i></div> Bayar Tunai di Kasir
                    </li>
                </ul>
            </div>
        </div>

        <?php 
            $target_promo = 70000; 
            $kurang_promo = $target_promo - $total_harga; 
        ?>
        <div class="bg-[var(--primary)] rounded-2xl p-5 shadow-sm text-white flex flex-col justify-between relative overflow-hidden">
            <i class="fa-solid fa-bread-slice absolute -right-4 -bottom-4 text-[80px] opacity-10"></i>
            
            <div class="flex items-start gap-3 mb-4 z-10">
                <div class="bg-white/20 p-2 rounded-lg"><i class="fa-solid fa-gift text-lg"></i></div>
                <p class="text-sm font-semibold leading-snug">
                    <?php if($kurang_promo > 0): ?>
                        Tambah pesanan <span class="underline font-bold">Rp <?= number_format($kurang_promo, 0, ',', '.') ?></span> dan dapat gratis roti atau 10 poin tambahan
                    <?php else: ?>
                        <span class="font-bold text-yellow-300">Selamat!</span> Anda berhak mendapat gratis roti atau 10 poin tambahan.
                    <?php endif; ?>
                </p>
            </div>
            <button onclick="window.location.href='menu'" class="w-full bg-white text-[var(--primary)] py-2.5 rounded-xl font-extrabold text-sm shadow-md active:scale-95 transition z-10 flex justify-center items-center gap-2">
                <i class="fa-solid fa-circle-plus"></i> Tambah Pesanan
            </button>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 text-[13px]">
            <h3 class="font-bold text-[#4a423e] mb-4 text-[15px]">Rincian Pembayaran</h3>
            <div class="space-y-2.5">
                <div class="flex justify-between text-gray-500 font-semibold">
                    <span>Subtotal</span>
                    <span class="text-gray-800" id="display_total_harga">Rp <?= number_format($total_harga, 0, ',', '.') ?></span>
                </div>
                <div class="flex justify-between font-semibold">
                    <span class="text-[var(--primary)]">Diskon</span>
                    <span class="text-[var(--primary)] font-bold" id="display_diskon">- Rp <?= number_format($diskon, 0, ',', '.') ?></span>
                </div>
                <div class="flex justify-between text-gray-500 font-semibold">
                    <span>PPN (PB1 5%)</span>
                    <span class="text-gray-800" id="display_pb1">Rp <?= number_format($pb1, 0, ',', '.') ?></span>
                </div>
            </div>
            
            <div class="mt-6 pt-4 border-t border-gray-100 flex justify-between items-center">
                <span class="font-bold text-gray-500 text-sm">Total Pembayaran</span>
                <span class="font-black text-[#4a423e] text-lg" id="display_total_final">Rp <?= number_format($total_final, 0, ',', '.') ?></span>
            </div>
        </div>
    </main>

    <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 py-3 px-5 z-30 shadow-[0_-4px_20px_rgba(0,0,0,0.04)]">
        <div class="bottom-bar-wrapper flex justify-between items-center">
            <div class="flex flex-col">
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Total Bayar</span>
                <span class="font-black text-[#4a423e] text-md leading-none" id="bottom_total_final">Rp <?= number_format($total_final, 0, ',', '.') ?></span>
            </div>
            <button onclick="prosesBayar()" class="bg-[var(--primary)] text-white px-7 py-2.5 rounded-xl font-extrabold text-sm shadow-md active:scale-95 transition-all flex items-center gap-2">
                Bayar Pesanan
            </button>
        </div>
    </div>

    <div id="modalBarcode" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[9999] justify-center items-center p-4">
        <div class="bg-white w-full max-w-sm rounded-2xl p-6 text-center shadow-2xl relative" onclick="event.stopPropagation()">
            <h2 id="modalTitle" class="text-xl font-extrabold text-[#4a423e] mb-2">Pembayaran</h2>
            <p class="text-xs text-gray-500 mb-5 font-semibold" id="modalSubtitle">Scan kode di bawah ini untuk menyelesaikan pesanan Anda</p>
            
            <div id="qrContainer" class="bg-gray-50 p-4 rounded-xl inline-block mb-4 border border-gray-100 w-full flex flex-col justify-center items-center min-h-[200px]">
                <img id="barcodeImg" src="" alt="Barcode" class="max-w-[200px] h-auto mx-auto object-contain bg-white p-2 rounded-lg mix-blend-multiply">
                
                <button id="btnDownloadQR" onclick="downloadQRCode()" class="mt-4 bg-gray-200 text-[#4a423e] hover:bg-gray-300 font-bold py-2 px-4 rounded-lg text-xs transition hidden">
                    <i class="fa-solid fa-download mr-1"></i> Unduh QR Code
                </button>
            </div>
            
            <div id="vaContainer" class="bg-gray-50 p-5 rounded-xl mb-4 border border-gray-100 w-full hidden">
                <p class="text-xs text-gray-500 font-bold mb-1 uppercase tracking-wider" id="vaBankName">Nomor Virtual Account</p>
                <div class="flex items-center justify-center gap-3 bg-white py-2 rounded-lg border border-gray-200 mt-2">
                    <p class="text-2xl font-black text-[#4a423e] tracking-widest" id="vaNumber">0</p>
                    <button onclick="copyVA()" class="text-[var(--primary)] hover:opacity-70 active:scale-90 transition p-2">
                        <i class="fa-regular fa-copy text-lg"></i>
                    </button>
                </div>
            </div>
            
            <div class="mb-6">
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Total Tagihan</p>
                <p class="text-2xl font-black text-[var(--primary)]" id="modal_total_final">Rp <?= number_format($total_final, 0, ',', '.') ?></p>
            </div>
            
            <button id="btnSelesai" onclick="simpanDanSelesai()" class="w-full bg-[var(--primary)] text-white py-3.5 rounded-xl font-extrabold shadow-md active:scale-95 transition">
                Konfirmasi Selesai
            </button>
            <button onclick="document.getElementById('modalBarcode').classList.remove('active')" class="w-full mt-3 text-gray-500 font-bold text-sm py-2 hover:text-[#4a423e]">
                Batal
            </button>
        </div>
    </div>

    <script>
        let payload = {};
        let html5QrCode;
        let currentTotalFinal = <?= $total_final ?>;
        let selectedVoucherCode = "<?= $kode_voucer_aktif ?>";

        function toggleDropdown(event) {
            if(event) event.stopPropagation();
            document.getElementById('customSelectList').classList.toggle('show');
            document.getElementById('payMethodList').classList.remove('show'); 
        }

        function togglePayMethod(event) {
            if(event) event.stopPropagation();
            document.getElementById('payMethodList').classList.toggle('show');
            document.getElementById('customSelectList').classList.remove('show'); 
        }

        // FUNGSI BARU: Toggle Sub Menu E-Wallet & Bank
        function toggleSubMenu(subId, event) {
            event.stopPropagation(); // Mencegah dropdown utama tertutup
            const subList = document.getElementById(subId);
            const icon = document.getElementById(subId + 'Icon');
            
            if(subList.classList.contains('hidden')) {
                subList.classList.remove('hidden');
                icon.classList.add('rotate-90');
            } else {
                subList.classList.add('hidden');
                icon.classList.remove('rotate-90');
            }
        }

        document.addEventListener('click', function(event) {
            const btnVoucher = document.getElementById('customSelectBtn');
            const listVoucher = document.getElementById('customSelectList');
            if (!btnVoucher.contains(event.target) && !listVoucher.contains(event.target)) {
                listVoucher.classList.remove('show');
            }

            const btnPay = document.getElementById('payMethodBtn');
            const listPay = document.getElementById('payMethodList');
            if (!btnPay.contains(event.target) && !listPay.contains(event.target)) {
                listPay.classList.remove('show');
            }
        });

        function selectCustomVoucher(promoId, code, displayNilai, dropdownText) {
            document.getElementById('customSelectText').innerText = dropdownText;
            document.getElementById('customSelectList').classList.remove('show');
            
            selectedVoucherCode = code;
            document.getElementById('selected_voucher_text').innerText = promoId ? displayNilai : "Tidak pakai voucer";

            fetch(`checkout?ajax_check=1`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'promo_id=' + encodeURIComponent(promoId)
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('display_diskon').innerText = '- Rp ' + data.diskon.toLocaleString('id-ID');
                document.getElementById('display_pb1').innerText = 'Rp ' + data.pb1.toLocaleString('id-ID');
                document.getElementById('display_total_final').innerText = 'Rp ' + data.total_final.toLocaleString('id-ID');
                
                if(document.getElementById('bottom_total_final')) {
                    document.getElementById('bottom_total_final').innerText = 'Rp ' + data.total_final.toLocaleString('id-ID');
                }
                document.getElementById('modal_total_final').innerText = 'Rp ' + data.total_final.toLocaleString('id-ID');
                currentTotalFinal = data.total_final;
            });
        }

        function selectPayMethod(value, text) {
            document.getElementById('input_metode_bayar').value = value;
            document.getElementById('payMethodText').innerText = text;
            
            let iconHtml = '';
            if(value === 'qris') iconHtml = '<img src="assets/img/icon/qr.png" alt="QRIS" class="h-4 object-contain">';
            else if(value === 'ovo') iconHtml = '<img src="assets/img/icon/ovo.png" alt="OVO" class="h-4 object-contain opacity-80">';
            else if(value === 'gopay') iconHtml = '<img src="assets/img/icon/gopay.png" alt="Gopay" class="h-4 object-contain opacity-80">';
            else if(value === 'dana') iconHtml = '<i class="fa-solid fa-wallet text-blue-500 text-[15px]"></i>';
            else if(value.startsWith('bank_')) {
                let color = "text-blue-600";
                if(value === 'bank_mandiri') color = "text-blue-800";
                if(value === 'bank_bni') color = "text-orange-600";
                if(value === 'bank_bri') color = "text-blue-500";
                if(value === 'bank_bpd') color = "text-green-600";   // TAMBAHAN WARNA UNTUK BPD
                iconHtml = `<i class="fa-solid fa-building-columns ${color} text-[15px]"></i>`;
            }
            else if(value === 'cash') iconHtml = '<i class="fa-solid fa-money-bill-wave text-emerald-600 text-[15px]"></i>';
            
            document.getElementById('payMethodIcon').innerHTML = iconHtml;
            document.getElementById('payMethodList').classList.remove('show');
        }

        function toggleScanner() {
            const container = document.getElementById('scanner_container');
            if (container.classList.contains('hidden')) {
                container.classList.remove('hidden');
                html5QrCode = new Html5Qrcode("reader");
                html5QrCode.start({ facingMode: "environment" }, { fps: 10, qrbox: 250 }, (decodedText) => {
                    const extractNumber = decodedText.match(/\d+/);
                    document.getElementById('nomor_meja').value = extractNumber ? extractNumber[0] : decodedText;
                    toggleScanner();
                }).catch(err => { alert("Izin kamera diperlukan."); toggleScanner(); });
            } else {
                container.classList.add('hidden');
                if (html5QrCode) html5QrCode.stop();
            }
        }

        function prosesBayar() {
            const meja = document.getElementById('nomor_meja').value;
            const metode = document.getElementById('input_metode_bayar').value; 
            const nama = '<?= htmlspecialchars($nama_akun) ?>'; 
            
            if (!meja) { 
                alert("Tolong masukkan Nomor Meja terlebih dahulu."); 
                document.getElementById('nomor_meja').focus();
                return; 
            }

            payload = { nama_pemesan: nama, nomor_meja: meja, metode: metode, voucher: selectedVoucherCode, total: currentTotalFinal };

            const qrContainer = document.getElementById('qrContainer');
            const vaContainer = document.getElementById('vaContainer');
            const barcodeImg = document.getElementById('barcodeImg');
            const subtitle = document.getElementById('modalSubtitle');
            const btnDownloadQR = document.getElementById('btnDownloadQR');
            
            if (metode === 'qris' || metode === 'ovo' || metode === 'gopay' || metode === 'dana') {
                qrContainer.classList.remove('hidden');
                vaContainer.classList.add('hidden');
                btnDownloadQR.classList.remove('hidden');
                
                document.getElementById('modalTitle').innerText = `Pembayaran via ${metode.toUpperCase()}`;
                subtitle.innerText = "Scan kode di bawah ini atau unduh untuk dibayar via e-wallet Anda";
                barcodeImg.style.width = "200px";
                barcodeImg.src = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=QRIS-PWCOFFEE-MEJA-" + meja + "-" + currentTotalFinal;
                
            } else if (metode.startsWith('bank_')) {
                qrContainer.classList.add('hidden');
                vaContainer.classList.remove('hidden');
                btnDownloadQR.classList.add('hidden');
                
                let bankName = metode.split('_')[1].toUpperCase();
                document.getElementById('modalTitle').innerText = `Transfer Bank ${bankName}`;
                subtitle.innerText = `Silakan transfer ke nomor Virtual Account ${bankName} berikut`;
                document.getElementById('vaBankName').innerText = `Virtual Account ${bankName}`;
                
                let noHp = "<?= $member['no_hp'] ?? '08123456789' ?>".replace(/\D/g,'').substring(0, 10);
                document.getElementById('vaNumber').innerText = "8077" + noHp;
                
            } else {
                qrContainer.classList.remove('hidden');
                vaContainer.classList.add('hidden');
                btnDownloadQR.classList.add('hidden');
                
                document.getElementById('modalTitle').innerText = "Bayar Tunai";
                subtitle.innerText = "Tunjukkan barcode ini kepada kasir untuk membayar tunai";
                barcodeImg.style.width = "100%";
                barcodeImg.src = "https://bwipjs-api.metafloor.com/?bcid=code128&text=BILL-PW-" + meja + "&scale=3&rotate=N";
            }
            
            document.getElementById('modalBarcode').classList.add('active');
        }

        async function downloadQRCode() {
            const imgSrc = document.getElementById('barcodeImg').src;
            try {
                const response = await fetch(imgSrc);
                const blob = await response.blob();
                const url = window.URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = "QRIS_PWCoffee.png";
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                window.URL.revokeObjectURL(url);
            } catch (err) {
                const link = document.createElement('a');
                link.href = imgSrc;
                link.target = "_blank";
                link.download = "QRIS_PWCoffee.png";
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        }

        function copyVA() {
            const va = document.getElementById('vaNumber').innerText;
            navigator.clipboard.writeText(va).then(() => {
                alert("Nomor Virtual Account berhasil disalin!");
            }).catch(() => {
                alert("Gagal menyalin, silakan salin manual.");
            });
        }

        function simpanDanSelesai() {
            const btn = document.getElementById('btnSelesai');
            btn.innerText = "Memproses...";
            btn.disabled = true;

            const params = new URLSearchParams();
            for (const key in payload) params.append(key, payload[key]);

            fetch('checkout?action=simpan', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: params
            })
            .then(res => res.text())
            .then(result => {
                if (result.trim().includes("success")) {
                    alert('Pesanan berhasil dibuat!');
                    window.location.href = 'customer'; 
                } else {
                    alert("Error: " + result);
                    btn.innerText = "Konfirmasi Selesai";
                    btn.disabled = false;
                }
            })
            .catch(err => {
                alert("Terjadi kesalahan sistem.");
                btn.innerText = "Konfirmasi Selesai";
                btn.disabled = false;
            });
        }
    </script>
</body>
</html>