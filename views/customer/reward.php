<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Reward | PW Coffee</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #607255; /* Hijau sage gelap sesuai mockup */
            --bg: #fcf9f2;      /* Cream sesuai mockup */
            --text-main: #4a423e;
            --text-muted: #8a8a8a;
        }

        body { 
            background-color: var(--bg); 
            color: var(--text-main);
            font-family: 'Nunito Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
            margin: 0;
            overflow-x: hidden;
        }

        /* --- Header Alignment (Sama seperti Menu & Checkout) --- */
        .app-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 20px 16px; position: sticky; top: 0; background: var(--bg); z-index: 100;
        }

        /* --- Desktop Container Alignment --- */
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
<body class="pb-20">

    <?php include __DIR__ . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'sidebar.php'; ?>

    <header class="app-header">
        <a href="customer" class="text-xl text-[var(--text-main)] w-10"><i class="fa-solid fa-arrow-left"></i></a>
        <h1 class="text-lg font-bold flex-1 text-center tracking-tight text-[#4a423e]">Reward</h1>
        <button onclick="openSidebar()" class="text-2xl text-[var(--text-main)] w-10 text-right"><i class="fa-solid fa-bars"></i></button>
    </header>

    <main class="content-container">
        

      <div class="bg-[var(--primary)] text-white rounded-xl flex items-stretch justify-between p-4 shadow-md mb-1">

          <!-- Poin -->
          <div class="flex-1 flex flex-col justify-center text-center border-r border-white/30">
              <p class="text-sm font-bold mb-1">Poin Anda</p>
              <p class="text-2xl font-black text-[#facc15] leading-none mb-1">
                  <?= number_format($poin_saya, 0, ',', '.') ?>
              </p>
              <p class="text-[10px] font-medium opacity-90">+0 Hari ini</p>
          </div>

          <!-- Level -->
          <div class="flex-1 flex flex-col justify-center text-center">
              <p class="text-sm font-bold mb-1">Level Anda</p>

              <div class="inline-flex items-center gap-1.5 bg-white text-gray-500 px-3 py-1 rounded-full text-[11px] font-bold shadow-sm mx-auto">
                  <i class="fa-regular fa-star text-[10px]"></i>
                  <?= $level_saya ?>
              </div>

              <!-- spacer agar tinggi sama -->
              <p class="text-[10px] opacity-0 mt-1">placeholder</p>
          </div>

      </div>

        <p class="text-sm font-semibold text-[#4a423e] mb-5 pl-1">Tukarkan poinmu dengan hadiah</p>


        <h3 class="text-lg font-extrabold text-[#4a423e] mb-3 pl-1">Redeem</h3>
        
        <div class="space-y-3">
            <?php foreach($menus as $row): ?>
            <div class="bg-[var(--primary)] rounded-xl p-3 flex items-center gap-4 shadow-sm">
                <div class="bg-[#d1d5db] rounded-lg p-1.5 w-16 h-16 flex-shrink-0 flex items-center justify-center">
                    <img src="assets/img/menu/<?= $row['gambar'] ?>" 
                         class="w-full h-full object-contain mix-blend-multiply"
                         onerror="this.src='https://placehold.co/150x150?text=Menu';">
                </div>

                <div class="flex-1 text-white">
                    <h4 class="font-bold text-sm tracking-wide"><?= $row['nama_menu'] ?></h4>
                    <p class="text-xs font-semibold opacity-90 mt-0.5"><?= $biaya_poin ?> Poin</p>
                </div>

                <?php if($poin_saya >= $biaya_poin): ?>
                    <button onclick="tukarPoin(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nama_menu']) ?>')" 
                            class="bg-white text-[var(--primary)] px-4 py-1.5 rounded-lg text-xs font-bold active:scale-95 transition-transform shadow-sm">
                        Redeem
                    </button>
                <?php else: ?>
                    <button class="bg-white/50 text-white/80 px-4 py-1.5 rounded-lg text-xs font-bold cursor-not-allowed">
                        Redeem
                    </button>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-10 bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-md font-extrabold text-[#4a423e] mb-4 flex items-center gap-2">
                <i class="fa-solid fa-circle-question text-[var(--primary)]"></i> Cara Menukar Poin
            </h3>
            <ol class="list-decimal pl-5 text-sm text-[#4a423e] space-y-3 font-semibold opacity-90">
                <li>Pilih hadiah favorit Anda pada katalog <b>Redeem</b> di atas.</li>
                <li>Pastikan <b>Poin Anda</b> mencukupi untuk menukar hadiah tersebut.</li>
                <li>Klik tombol <span class="bg-white text-[var(--primary)] px-2 py-1 rounded shadow-sm text-[10px] font-bold border border-gray-200 uppercase">Redeem</span> pada item pilihan Anda.</li>
                <li>Item akan otomatis ditambahkan ke <b>Keranjang Pesanan</b> Anda dengan harga <b>Rp 0</b> (Gratis).</li>
                <li>Lanjutkan ke menu <b>Order</b> dan selesaikan pesanan untuk mengambil hadiah Anda di kasir.</li>
            </ol>
        </div>

    </main>

    <script>
    function tukarPoin(id, nama) {
        if(confirm(`Tukarkan <?= $biaya_poin ?> poin Anda dengan ${nama}?`)) {
            fetch('reward?action=tukar&id=' + id)
            .then(res => res.text())
            .then(data => {
                if(data.trim() === 'success') {
                    alert('Berhasil! ' + nama + ' telah ditambahkan ke keranjang secara gratis.');
                    window.location.href = 'order'; 
                } else {
                    alert(data);
                }
            })
            .catch(err => alert('Koneksi bermasalah. Silakan coba lagi.'));
        }
    }
    </script>
</body>
</html>