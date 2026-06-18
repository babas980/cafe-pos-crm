<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Profile | PW Coffee</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #607255; 
            --bg: #fcf9f2;      
            --card-bg: #f2ede4; 
            --text-main: #4a423e;
        }

        *:not(i) {
            font-family: 'Nunito Sans', sans-serif !important;
        }

        body { 
            background-color: var(--bg); 
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
            margin: 0;
            overflow-x: hidden;
        }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        
        .progress-dot {
            transform: translate(-50%, -50%);
        }

        /* --- Desktop Container Alignment --- */
        .app-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px; position: sticky; top: 0; background: var(--bg); z-index: 100;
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

    <?php include __DIR__ . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'sidebar.php'; ?>

    <header class="app-header">
        <a href="customer" class="text-xl text-[var(--text-main)] w-10"><i class="fa-solid fa-arrow-left"></i></a>
        <h1 class="text-lg font-bold flex-1 text-center tracking-tight text-[#4a423e]">Profile</h1>
        <button onclick="openSidebar()" class="text-2xl text-[var(--text-main)] w-10 text-right"><i class="fa-solid fa-bars"></i></button>
    </header>

    <main class="content-container">
        
        <div class="bg-white rounded-[20px] p-4 shadow-sm border border-gray-100 mb-6 mt-1">
            <div class="flex items-center gap-3">
                <div class="relative flex-shrink-0">
                    <div class="w-14 h-14 rounded-full bg-[var(--primary)] overflow-hidden flex items-center justify-center">
                        <img src="<?= $foto_profil ?>" id="preview" class="w-full h-full object-cover <?= empty($foto_profil) ? 'hidden' : '' ?>">
                        <i id="placeholder-icon" class="fa-solid fa-user text-white text-2xl <?= !empty($foto_profil) ? 'hidden' : '' ?>"></i>
                    </div>
                    <label for="inputFoto" class="absolute inset-0 cursor-pointer rounded-full opacity-0"></label>
                    <input type="file" id="inputFoto" class="hidden" accept="image/*" onchange="uploadFoto(this)">
                </div>

                <div class="flex-1">
                    <h3 class="text-base font-extrabold text-[#4a423e] leading-tight"><?= htmlspecialchars($member['nama']) ?></h3>
                    <p class="text-[11px] text-gray-500 mt-0.5"><?= htmlspecialchars($member['email']) ?></p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2 mt-4">
                <div class="bg-[var(--primary)] rounded-xl p-2.5 text-center">
                    <p class="text-[9px] uppercase tracking-wide text-white/80 font-bold mb-1">Level</p>
                    <div class="inline-flex items-center gap-1 bg-white px-2 py-0.5 rounded-full text-[10px] font-bold text-[var(--primary)] shadow-sm">
                        <i class="fa-regular fa-star"></i> <?= $level_sekarang ?>
                    </div>
                </div>

                <div class="bg-[var(--primary)] rounded-xl p-2.5 text-center">
                    <p class="text-[9px] uppercase tracking-wide text-white/80 font-bold mb-1">Poin</p>
                    <p class="text-base font-black text-white">
                        <i class="fa-solid fa-coins text-[11px] text-yellow-300 opacity-90"></i> <?= number_format($poin_sekarang,0,',','.') ?>
                    </p>
                </div>
            </div>
        </div>

<div class="mb-6 w-full">
            <h3 class="text-[14px] font-extrabold text-[#4a423e] mb-2 pl-1">History Poin</h3>
            
            <div class="flex gap-2.5 overflow-x-auto no-scrollbar pb-2">
                <?php 
                $jumlah_histori = count($historiPoin);
                $total_card_tampil = max(5, $jumlah_histori); 
                
                for($i=0; $i<$total_card_tampil; $i++): 
                    if($i < $jumlah_histori): 
                        $p = $historiPoin[$i];
                ?>
                        <div class="flex-1 min-w-[60px] max-w-[85px] h-[75px] bg-[var(--primary)] rounded-xl flex-shrink-0 flex flex-col items-center justify-center p-1.5 text-white shadow-sm">
                            <span class="text-[8px] font-semibold opacity-80 mb-1"><?= date('d M', strtotime($p['created_at'])) ?></span>
                            <p class="text-xs font-extrabold">+<?= floor($p['poin_dapat']) ?></p>
                        </div>
                    <?php else: ?>
                        <div class="flex-1 min-w-[60px] max-w-[85px] h-[75px] bg-[var(--primary)] rounded-xl flex-shrink-0 opacity-40 shadow-sm"></div>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        </div>

<div class="relative rounded-[16px] p-3.5 mb-6 border border-[var(--primary)] border-opacity-20 shadow-sm overflow-hidden">
            
            <div class="absolute inset-0 bg-[var(--primary)] opacity-15"></div>
            
            <div class="relative z-10">
                <div class="flex justify-between items-center mb-2 px-0.5">
                    <span class="text-[11px] font-extrabold text-[var(--primary)] uppercase tracking-wider">Progress Level</span>
                    <div class="text-[10px] font-bold text-gray-600">
                        <span class="text-[#4a423e] text-[13px] font-black"><?= number_format($poin_sekarang, 0, ',', '.') ?></span> / <?= $target_poin ?>
                    </div>
                </div>
                
                <div class="w-full h-1.5 bg-white rounded-full mb-2 overflow-hidden shadow-inner border border-gray-100">
                    <div class="h-full bg-[var(--primary)] rounded-full transition-all duration-1000" style="width: <?= $persentase ?>%;"></div>
                </div>

                <p class="text-center text-[9px] text-[#4a423e] font-extrabold opacity-90">
                    <?= $kurang_poin > 0 ? "{$kurang_poin} koin lagi menuju {$level_selanjutnya} Member!" : "Selamat, Anda sudah mencapai level tertinggi!" ?>
                </p>
            </div>
            
        </div>

        <div class="flex flex-col gap-1.5"> 
            <?php
            $menu_links = [
                // PERUBAHAN: Link diarahkan ke 'edit_profile'
                ['icon' => 'fa-user-pen', 'title' => 'Edit Profile', 'link' => 'edit_profile'],
                // PERUBAHAN: Link diarahkan ke 'status_pesanan'
                ['icon' => 'fa-clock-rotate-left', 'title' => 'Riwayat Pesanan', 'link' => 'status_pesanan'],
                ['icon' => 'fa-comment-dots', 'title' => 'Masukan', 'link' => '#'],
                ['icon' => 'fa-bell', 'title' => 'Notifikasi', 'link' => '#'],
                ['icon' => 'fa-sliders', 'title' => 'Setting', 'link' => '#'],
                ['icon' => 'fa-circle-question', 'title' => 'Bantuan', 'link' => '#']
            ];
            foreach ($menu_links as $m):
            ?>
            <a href="<?= $m['link'] ?>" class="bg-white rounded-xl p-3 flex justify-between items-center shadow-sm border border-gray-100 active:scale-[0.98] transition-transform">
                <div class="flex gap-3 items-center text-gray-600">
                    <i class="fa-solid <?= $m['icon'] ?> text-[14px] w-5 text-center"></i>
                    <span class="font-bold text-[13px] text-[#4a423e]"><?= $m['title'] ?></span>
                </div>
                <i class="fa-solid fa-chevron-right text-gray-400 text-xs"></i>
            </a>
            <?php endforeach; ?>
        </div>

    </main>

    <div id="toast" class="fixed bottom-10 left-1/2 -translate-x-1/2 bg-[#4a423e] text-white px-6 py-3 rounded-full shadow-2xl transition-all duration-300 opacity-0 scale-90 z-50 pointer-events-none">
        <p class="text-xs font-bold flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-green-400"></i> <span id="toast-msg"></span>
        </p>
    </div>

    <script>
    function uploadFoto(input) {
        if (input.files && input.files[0]) {
            let formData = new FormData();
            formData.append('foto', input.files[0]);

            fetch('profile', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    const preview = document.getElementById('preview');
                    const icon = document.getElementById('placeholder-icon');
                    preview.src = "assets/img/profile/" + data.file;
                    preview.classList.remove('hidden');
                    icon.classList.add('hidden');
                    showToast('Foto profil berhasil diperbarui!');
                } else {
                    showToast('Gagal mengunggah foto');
                }
            })
            .catch(err => showToast('Terjadi kesalahan jaringan'));
        }
    }

    function showToast(msg) {
        const toast = document.getElementById('toast');
        document.getElementById('toast-msg').innerText = msg;
        toast.classList.remove('opacity-0', 'scale-90');
        toast.classList.add('opacity-100', 'scale-100');
        setTimeout(() => {
            toast.classList.add('opacity-0', 'scale-90');
            toast.classList.remove('opacity-100', 'scale-100');
        }, 2500);
    }
    </script>
</body>
</html>