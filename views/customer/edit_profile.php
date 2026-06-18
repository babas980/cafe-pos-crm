<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Edit Profil | PW Coffee</title>
    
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
            margin: 0;
            overflow-x: hidden;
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
        }

        /* Form Input Focus Transition */
        .input-field { transition: all 0.3s ease; }
        .input-field:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(96, 114, 85, 0.1); outline: none; background-color: white; }
    </style>
</head>
<body class="pb-24">

    <?php include __DIR__ . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'sidebar.php'; ?>

    <!-- HEADER -->
    <header class="app-header flex items-center justify-between p-5 sticky top-0 bg-[var(--bg)] z-40">
        <!-- Tombol kembali diarahkan ke halaman profil atau customer -->
        <a href="customer" class="text-xl text-[var(--text-main)] w-10 hover:opacity-70 active:scale-90 transition"><i class="fa-solid fa-arrow-left"></i></a>
        <h1 class="text-xl font-extrabold flex-1 text-center text-[#4a423e]">Edit Profil</h1>
        <div class="w-10"></div> <!-- Spacer agar judul tepat di tengah -->
    </header>

    <main class="content-container mt-2">
        
        <!-- BAGIAN FOTO PROFIL (Estetika) -->
        <div class="flex flex-col items-center justify-center mb-8 mt-4">
            <div class="relative">
                <div class="w-24 h-24 bg-white rounded-full border-4 border-white shadow-lg overflow-hidden flex items-center justify-center text-4xl text-gray-300">
                    <!-- Jika ada foto profil bisa ditaruh di img ini, jika tidak tampilkan ikon -->
                    <i class="fa-solid fa-user"></i>
                </div>
                <button class="absolute bottom-0 right-0 bg-[var(--primary)] text-white w-8 h-8 rounded-full border-2 border-white flex items-center justify-center shadow-md active:scale-90 transition">
                    <i class="fa-solid fa-camera text-xs"></i>
                </button>
            </div>
            <p class="text-xs font-bold text-gray-400 mt-3">Ubah Foto Profil</p>
        </div>

        <!-- FORM EDIT DATA -->
        <!-- Action arahkan ke controller yang memproses update data -->
        <form action="update_profile" method="POST" class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
            
            <!-- Input Nama -->
            <div class="mb-5">
                <label class="block text-sm font-extrabold text-[#3b332f] mb-2">Nama Lengkap</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fa-regular fa-id-badge text-gray-400"></i>
                    </div>
                    <input type="text" name="nama" value="<?= htmlspecialchars($member['nama'] ?? '') ?>" required 
                           class="input-field w-full bg-gray-50 border border-gray-200 text-[#4a423e] py-3.5 pl-11 pr-4 rounded-xl font-bold text-[14px]">
                </div>
            </div>

            <!-- Input No WhatsApp -->
            <div class="mb-5">
                <label class="block text-sm font-extrabold text-[#3b332f] mb-2">Nomor WhatsApp</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fa-brands fa-whatsapp text-gray-400 text-lg"></i>
                    </div>
                    <input type="number" name="no_hp" value="<?= htmlspecialchars($member['no_hp'] ?? '') ?>" placeholder="Contoh: 08123456789" required 
                           class="input-field w-full bg-gray-50 border border-gray-200 text-[#4a423e] py-3.5 pl-11 pr-4 rounded-xl font-bold text-[14px]">
                </div>
            </div>

            <!-- Input Tanggal Lahir -->
            <div class="mb-5">
                <label class="block text-sm font-extrabold text-[#3b332f] mb-2">Tanggal Lahir</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fa-regular fa-calendar text-gray-400"></i>
                    </div>
                    <input type="date" name="tgl_lahir" value="<?= htmlspecialchars($member['tgl_lahir'] ?? '') ?>" required 
                           class="input-field w-full bg-gray-50 border border-gray-200 text-[#4a423e] py-3.5 pl-11 pr-4 rounded-xl font-bold text-[14px]">
                </div>
                <p class="text-[11px] text-gray-400 font-semibold mt-1.5"><i class="fa-solid fa-circle-info text-[var(--primary)]"></i> Pastikan benar untuk mendapatkan kado ulang tahun!</p>
            </div>

            <!-- Input Alamat -->
            <div class="mb-2">
                <label class="block text-sm font-extrabold text-[#3b332f] mb-2">Alamat Lengkap</label>
                <div class="relative">
                    <div class="absolute top-4 left-0 pl-4 flex items-start pointer-events-none">
                        <i class="fa-solid fa-location-dot text-gray-400"></i>
                    </div>
                    <textarea name="alamat" rows="3" placeholder="Nama jalan, nomor rumah, kec/kel..." required 
                              class="input-field w-full bg-gray-50 border border-gray-200 text-[#4a423e] py-3.5 pl-11 pr-4 rounded-xl font-bold text-[14px] resize-none"><?= htmlspecialchars($member['alamat'] ?? '') ?></textarea>
                </div>
            </div>

        </form>

        <!-- TOMBOL SIMPAN -->
        <!-- Tombol dibuat di luar form agar bisa menggunakan JS jika perlu, atau ganti type="submit" dan masukkan ke dalam form -->
        <button type="button" onclick="document.querySelector('form').submit()" class="w-full bg-[var(--primary)] text-white py-4 rounded-xl font-extrabold text-[15px] shadow-[0_8px_20px_rgba(96,114,85,0.3)] active:scale-95 transition-all flex justify-center items-center gap-2 mb-6">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
        </button>

    </main>

</body>
</html>