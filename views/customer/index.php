<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PW Coffee | Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/customer-style.css">
</head>
<body>

<?php include __DIR__ . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'sidebar.php'; ?>

<?php 
    $nama_user = isset($member['nama']) ? $member['nama'] : 'Pelanggan';
    $panggilan = explode(' ', $nama_user)[0];
?>

<?php if($is_profile_incomplete): ?>
<div class="profile-modal" id="profileModalWrapper"> <div class="profile-box">
        <h2>Lengkapi Profilmu ☕</h2>
        <p>lengkapi data dirimu untuk dapatkan promo menarik.</p>

        
        <form action="customer" method="POST"> 
            <div class="form-group">
                <label>Nomor WhatsApp</label>
                <input type="number" name="no_hp" placeholder="0812xxxx" required>
            </div>
            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" required>
            </div>
            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea name="alamat" placeholder="Nama jalan, nomor rumah, kec/kel..." required></textarea>
            </div>
            <button type="submit" name="update_profile_popup" class="btn btn-primary" style="width: 100%; margin-top: 10px; flex-direction: row; height: auto;">Simpan & Lanjut</button>
            
            <button type="button" onclick="document.getElementById('profileModalWrapper').style.display='none'" style="width: 100%; margin-top: 8px; padding: 10px; background: transparent; border: none; color: #8a8a8a; font-weight: 700; cursor: pointer; text-decoration: underline; font-size: 13px;">
                Lewati
            </button>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="wrapper">
    
<header class="main-header">
        <div class="user-info">
            <div style="display: flex; align-items: center; gap: 8px;">
                <h2>Hallo, <?= $panggilan ?>!</h2>
                <a href="reward" style="text-decoration: none;">
                    <div class="points-badge"><?= number_format($member['poin'] ?? 0) ?></div>
                </a>
                <div class="level-badge">
                    <i class="fa-solid fa-star" style="background: var(--primary); color: white; border-radius: 50%; padding: 2px; font-size: 7px;"></i> 
                    <?= $member['level'] ?? 'Silver' ?>
                </div>
            </div>
            <p style="font-size: 13px; margin-top: 4px; font-weight: 600;">Nikmati kopi dan ketenangan</p>
        </div>
        <div style="display: flex; align-items: center;">
            <div class="menu-toggle" style="cursor:pointer; font-size: 24px; color: var(--text-main);" onclick="openSidebar()">
                <i class="fa-solid fa-bars"></i>
            </div>
        </div>
    </header>

    <div class="action-row">
        <button class="btn btn-primary" onclick="location.href='menu'" style="box-shadow: 0 4px 8px rgba(0,0,0,0.15);">
            <img src="assets/img/icon/paper-cup.png" alt="Order" class="btn-icon-img">
            <span>Order</span>
        </button>
        <button class="btn btn-primary" onclick="openBarcode()" style="box-shadow: 0 4px 8px rgba(0,0,0,0.15);">
            <img src="assets/img/icon/qr-code.png" alt="Barcode" class="btn-icon-img">
            <span>Member Barcode</span>
        </button>
    </div>

    <?php if(!empty($activeOrder)): 
        // Konversi status database ke tampilan UI
        $status_db = $activeOrder['status'];
        $progress = 0;
        $teks_status = '';
        $estimasi = '';
        
        if($status_db == 'pending') {
            $progress = 25;
            $teks_status = 'Pesanan dalam antrian';
            $estimasi = 'ESTIMASI 10 MENIT';
        } elseif($status_db == 'diproses') {
            $progress = 60;
            $teks_status = 'Pesanan sedang disiapkan...';
            $estimasi = 'ESTIMASI 5 MENIT';
        } elseif($status_db == 'siap') {
            $progress = 100;
            $teks_status = 'Pesanan siap diambil!';
            $estimasi = 'SEKARANG';
        }
    ?>
    <div class="tracker-card cursor-pointer" onclick="location.href='status_pesanan'">
        <div class="tracker-header">
            <div class="tracker-status">
                <div class="tracker-dot" <?= $status_db == 'siap' ? 'style="background-color: #4ade80;"' : '' ?>></div>
                <span><?= $teks_status ?></span>
            </div>
            <div class="tracker-est">
                <p><?= str_replace('ESTIMASI ', 'ESTIMASI<br>', $estimasi) ?></p>
            </div>
        </div>
        <div class="tracker-bar-bg">
            <div class="tracker-bar-fill" style="width: <?= $progress ?>%;"></div>
        </div>
    </div>
    <?php endif; ?>

    <div class="promo-slider-container" id="promoSlider">
        <div class="promo-wrapper" id="promoWrapper">
            <div class="promo-banner">
                <h1>Beli 1 Gratis 1<br>Level <?= strtoupper($member['level'] ?? 'Bronze') ?></h1>
                <p style="margin: 10px 0 0; font-size: 13px; opacity: 0.9; font-weight: 500;">Berlaku untuk semua varian Espresso.</p>
            </div>
            <div class="promo-banner" style="background: #8d745b;">
                <h1>Promo Happy Hour<br>Diskon 30%</h1>
                <p style="margin: 10px 0 0; font-size: 13px; opacity: 0.9; font-weight: 500;">Setiap hari jam 14:00 - 17:00 WIB.</p>
            </div>
            <div class="promo-banner" style="background: #5b7d8d;">
                <h1>New Arrival!<br>Caramel Macchiato</h1>
                <p style="margin: 10px 0 0; font-size: 13px; opacity: 0.9; font-weight: 500;">Coba sensasi baru manisnya karamel pilihan.</p>
            </div>
        </div>
        <div class="slider-dots">
            <div class="dot active" onclick="goToSlide(0)"></div>
            <div class="dot" onclick="goToSlide(1)"></div>
            <div class="dot" onclick="goToSlide(2)"></div>
        </div>
    </div>

    <section>
        <div class="section-header"><h3>Promo Hari Ini</h3></div>
        <div class="horizontal-grid">
            <?php foreach($promoToday as $p): ?>
                <div class="promo-item">
                  <img src="assets/img/menu/<?= $p['gambar'] ?>" alt="<?= $p['nama_menu'] ?>" onerror="this.src='https://placehold.co/200x200?text=Menu';">
                  <p style="margin: 8px 0 0; font-size: 13px; font-weight: 700; text-align: center; color: var(--text-main);"><?= $p['nama_menu'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section>
    <div class="section-header"><h3>Voucher & Diskon</h3></div>
    <div class="voucher-section">
        
        <div class="voucher-card-left" onclick="checkBirthdayVoucher(<?= htmlspecialchars(json_encode($birthdayVoucher)) ?>, '<?= $member['tgl_lahir'] ?? '' ?>')">
            <i class="fa-solid fa-cake-candles"></i>
            <h4>Kejutan Ulang<br>Tahun</h4>
            <p>Kado Spesial Untukmu</p>
            <button class="btn-klaim">Klaim Sekarang</button>
        </div>

        <?php foreach($vouchersFromAdmin as $idx => $v): ?>
            <?php if($idx < 2): // Membatasi tampil 2 saja agar pas di kolom kanan ?>
            <div class="voucher-card-right" onclick="showVoucherDetail(<?= htmlspecialchars(json_encode($v)) ?>)">
                <h4>
                    <?= $v['tipe'] == 'persen' ? 'Diskon<br>'.$v['nilai'].'%' : 'Voucher<br>Rp'.number_format($v['nilai']/1000).'k' ?>
                </h4>
                <p>Gunakan di<br>Semua Menu</p>
            </div>
            <?php endif; ?>
        <?php endforeach; ?>
        
    </div>
</section>

    <div id="voucherModal" class="barcode-modal" style="display:none; align-items:center; justify-content:center;">
        <div class="barcode-box" style="max-width: 400px; text-align: left;">
            <h3 id="modalTitle" style="margin-bottom: 10px; color: var(--primary);">Detail Voucher</h3>
            <div id="modalBody" style="font-size: 14px; line-height: 1.6; color: #555;">
                <p id="modalDesc"></p>
                <ul style="padding-left: 20px; margin: 10px 0;">
                    <li>Potongan: <span id="modalNilai"></span></li>
                    <li>Minimal Belanja: <span id="modalMinBeli"></span></li>
                    <li style="color: #d32f2f; font-weight: bold;">Kode voucher akan muncul di profil setelah diklaim.</li>
                </ul>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button class="btn btn-outline" style="flex: 1; flex-direction: row; height: auto;" onclick="closeVoucherModal()">Batal</button>
                <button id="btnClaimAction" class="btn btn-primary" style="flex: 2; flex-direction: row; height: auto;">Klaim Sekarang</button>
            </div>
        </div>
    </div>

    <section>
        <div class="section-header"><h3>Menu Favorit Baru</h3></div>
        <div class="menu-grid">
            <?php if($favProduct): ?>
                <div class="menu-card" style="border: 2px solid #fff;" onclick="selectProduct('<?= $favProduct['nama_menu'] ?>', <?= $favProduct['id'] ?>)">
                    <div style="position: absolute; top: 10px; left: 10px; background: white; color: var(--primary); padding: 3px 8px; border-radius: 6px; font-size: 9px; font-weight: 800; z-index: 2; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">⭐ FAVORITMU</div>
                    <img src="assets/img/menu/<?= $favProduct['gambar'] ?>" alt="<?= $favProduct['nama_menu'] ?>" onerror="this.src='https://placehold.co/200x200?text=Menu';">
                    <div class="menu-card-body">
                        <h4><?= $favProduct['nama_menu'] ?></h4>
                        <p>Rp <?= number_format($favProduct['harga']) ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php foreach($newProducts as $prod): ?>
                <div class="menu-card" onclick="selectProduct('<?= $prod['nama_menu'] ?>', <?= $prod['id'] ?>)">
                    <img src="assets/img/menu/<?= $prod['gambar'] ?>" alt="<?= $prod['nama_menu'] ?>" onerror="this.src='https://placehold.co/200x200?text=Menu';">
                    <div class="menu-card-body">
                        <h4><?= $prod['nama_menu'] ?></h4>
                        <p>Rp <?= number_format($prod['harga']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<div class="barcode-modal" id="barcodeModal">
    <div class="barcode-box" style="text-align: center;">
        <h3 style="font-weight: 800; font-size: 16px; color: #4a423e; margin-bottom: 20px;">ID Member</h3>
        
        <div style="background: white; padding: 10px; border-radius: 8px; border: 1px solid #eaeaea; display: inline-block; width: 100%;">
            <img src="https://bwipjs-api.metafloor.com/?bcid=code128&text=PW-<?= $member['id'] ?>&scale=3&rotate=N" style="width: 100%; height: auto; display: block;">
        </div>
        
        <p style="font-weight: 900; font-size: 20px; margin: 18px 0 8px; color: var(--primary); letter-spacing: 2px;">
            PW-<?= $member['id'] ?>
        </p>
        
        <p style="font-size: 11px; color: #8a8a8a; font-weight: 700; margin-bottom: 20px; line-height: 1.4; max-width: 220px; margin-left: auto; margin-right: auto;">
            <i class="fa-solid fa-circle-info" style="color: var(--primary); margin-right: 4px;"></i>
            Tunjukkan barcode ini ketika memesan di kasir
        </p>
        
        <button class="btn btn-primary" style="width: 100%; flex-direction: row; height: auto;" onclick="closeBarcode()">Tutup</button>
    </div>
</div>

<script>
    // FITUR BARU: Validasi Voucher Ulang Tahun
    function checkBirthdayVoucher(data, tglLahir) {
        if (!data) {
            alert("Claim di hari ulang tahun anda.");
            return;
        }

        // Cek apakah tanggal lahir kosong atau belum diset
        if (!tglLahir || tglLahir === '0000-00-00' || tglLahir.trim() === '') {
            alert("Silakan isi data diri (Tanggal Lahir) terlebih dahulu untuk mengklaim kejutan ini.");
            const modalProfile = document.getElementById('profileModalWrapper');
            if (modalProfile) modalProfile.style.display = 'flex';
            return;
        }

        // Cek apakah hari ini adalah hari ulang tahun (mencocokkan bulan dan tanggal)
        const today = new Date();
        const birthDate = new Date(tglLahir);
        
        if (today.getMonth() !== birthDate.getMonth() || today.getDate() !== birthDate.getDate()) {
            alert("Voucher ini hanya bisa diklaim tepat saat hari ulang tahunmu!");
            return;
        }

        // Jika lolos validasi, panggil fungsi tampilkan modal
        showVoucherDetail(data, true);
    }

    // DIMODIFIKASI: Menambahkan parameter isBirthday
    function showVoucherDetail(data, isBirthday = false) {
        const modal = document.getElementById('voucherModal');
        const title = document.getElementById('modalTitle');
        const desc = document.getElementById('modalDesc');
        const nilai = document.getElementById('modalNilai');
        const minBeli = document.getElementById('modalMinBeli');
        const btnClaim = document.getElementById('btnClaimAction');

        title.innerText = data.nama_promo;
        desc.innerText = data.deskripsi || "Gunakan voucher ini untuk mendapatkan potongan harga spesial di PW Coffee.";
        nilai.innerText = data.tipe === 'persen' ? data.nilai + '%' : 'Rp ' + new Intl.NumberFormat('id-ID').format(data.nilai);
        minBeli.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.min_beli || 0);

        btnClaim.onclick = function() {
            if(confirm("Klaim voucher ini sekarang?")) {
                let url = "customer?claim_voucher=" + data.id;
                // Jika ini voucher ultah, tambahkan flag agar backend tahu
                // (Ini membantu Controller untuk mencatat batas klaim 1x setahun)
                if(isBirthday) {
                    url += "&type=birthday"; 
                }
                window.location.href = url;
            }
        };

        modal.style.display = 'flex';
    }

    function closeVoucherModal() {
        document.getElementById('voucherModal').style.display = 'none';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('voucherModal');
        if (event.target == modal) {
            closeVoucherModal();
        }
    }

    let currentSlide = 0;
    const wrapper = document.getElementById('promoWrapper');
    const dots = document.querySelectorAll('.dot');
    const totalSlides = dots.length;

    function updateSlider() {
        if(wrapper) {
            wrapper.style.transform = `translateX(-${currentSlide * 100}%)`;
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });
        }
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % totalSlides;
        updateSlider();
    }

    function goToSlide(index) {
        currentSlide = index;
        updateSlider();
        resetAutoSlide();
    }

    let autoSlide = setInterval(nextSlide, 5000);

    function resetAutoSlide() {
        clearInterval(autoSlide);
        autoSlide = setInterval(nextSlide, 5000);
    }

    let startX = 0;
    const sliderContainer = document.getElementById('promoSlider');
    if(sliderContainer) {
        sliderContainer.addEventListener('touchstart', e => { startX = e.touches[0].clientX; });
        sliderContainer.addEventListener('touchend', e => {
            let endX = e.changedTouches[0].clientX;
            if (startX - endX > 50) { currentSlide = (currentSlide + 1) % totalSlides; } 
            else if (endX - startX > 50) { currentSlide = (currentSlide - 1 + totalSlides) % totalSlides; }
            updateSlider(); resetAutoSlide();
        });
    }

    function openBarcode() { document.getElementById("barcodeModal").classList.add("active"); }
    function closeBarcode() { document.getElementById("barcodeModal").classList.remove("active"); }
    function selectProduct(name, id) { window.location.href = "menu"; }

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('status') === 'claimed') {
        alert("✅ Voucer berhasil diklaim! Cek di menu checkout saat memesan.");
        window.history.replaceState({}, document.title, window.location.pathname);
    } else if (urlParams.get('status') === 'already_claimed') {
        alert("ℹ️ Kamu sudah pernah mengklaim voucer ini sebelumnya.");
        window.history.replaceState({}, document.title, window.location.pathname);
    }

    // ---------- TAMBAHAN: Sembunyikan modal profil jika sudah dilewati dalam sesi ini ----------
    document.addEventListener('DOMContentLoaded', function() {
        // Jika ada flag di sessionStorage, sembunyikan modal
        if (sessionStorage.getItem('profile_modal_skipped') === 'true') {
            const modal = document.getElementById('profileModalWrapper');
            if (modal) {
                modal.style.display = 'none';
            }
        }

        // Tangkap tombol "Lewati" dan tambahkan event untuk menyimpan flag
        const modalWrapper = document.getElementById('profileModalWrapper');
        if (modalWrapper) {
            const buttons = modalWrapper.querySelectorAll('button');
            buttons.forEach(function(btn) {
                if (btn.textContent.trim() === 'Lewati') {
                    btn.addEventListener('click', function() {
                        sessionStorage.setItem('profile_modal_skipped', 'true');
                    });
                }
            });
        }
    });
</script>

</body>
</html>