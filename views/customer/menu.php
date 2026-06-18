<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Daftar Menu | PW Coffee</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #6a7b5a; 
            --bg: #fbf7ee;      
            --card-top-bg: #b0bd9d;    
            --card-bottom-bg: #637355; 
            --text-main: #3b332f;
            --text-muted: #8a8a8a;
            --radius-sm: 12px; 
            --radius-pill: 999px; 
        }

        * { 
            box-sizing: border-box; 
            font-family: 'Nunito Sans', sans-serif; 
            transition: 0.2s ease-in-out; 
        }
        
        body { 
            margin: 0; 
            background: var(--bg); 
            color: var(--text-main);
            overflow-x: hidden;
            padding-bottom: 80px; 
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* --- Menu Header --- */
        .menu-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 20px 16px; position: sticky; top: 0; background: var(--bg); z-index: 100;
        }
        .header-title { font-weight: 700; font-size: 18px; color: var(--text-main); } 
        .back-btn { font-size: 20px; color: var(--text-main); text-decoration: none; }

        /* --- Search --- */
        .search-container { padding: 0 16px; margin-bottom: 20px; }
        .search-box {
            background: #e8e9e3; border-radius: var(--radius-pill);
            padding: 10px 18px; display: flex; align-items: center; gap: 12px;
        }
        .search-box input { border: none; background: transparent; width: 100%; outline: none; font-size: 14px; font-weight: 600;}
        .search-box input::placeholder { color: #a3a3a3; font-weight: 500;}

        /* --- Categories --- */
        .categories { display: flex; gap: 8px; padding: 0 16px 20px; overflow-x: auto; scrollbar-width: none; }
        .categories::-webkit-scrollbar { display: none; }
        .cat-btn {
            padding: 6px 18px; border: 1.5px solid var(--text-main);
            border-radius: var(--radius-pill); background: transparent; white-space: nowrap;
            cursor: pointer; text-decoration: none; color: var(--text-main);
            font-size: 13px; font-weight: 700;
        }
        .cat-btn.active { background: white; border-color: transparent; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }

        /* --- Menu Grid & Card Baru --- */
        .menu-grid {
            display: grid; 
            grid-template-columns: repeat(2, 1fr);
            gap: 12px; 
            padding: 0 16px;
        }

        /* --- Pengaturan khusus untuk layar besar (Laptop/Desktop) --- */
        @media (min-width: 768px) {
            .menu-header { max-width: 1200px; margin-left: auto !important; margin-right: auto !important; padding-left: 32px !important; padding-right: 32px !important; }
            .search-container { max-width: 1200px; margin: 0 auto; padding-left: 32px; padding-right: 32px; margin-bottom: 35px; }
            .categories { max-width: 1200px; margin: 0 auto; padding-left: 32px; padding-right: 32px; padding-bottom: 30px; }
            .menu-grid { grid-template-columns: repeat(5, 1fr); max-width: 1200px; margin: 0 auto; padding-left: 32px; padding-right: 32px; gap: 20px; }
        }

        .menu-card {
            border-radius: var(--radius-sm); 
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            overflow: hidden; 
        }

        .menu-card-top { background: var(--card-top-bg); position: relative; padding: 15px 10px 8px 10px; }
        .rating-star { position: absolute; top: 8px; right: 8px; font-size: 11px; color: #fbd341; font-weight: 800; display: flex; align-items: center; gap: 3px; }
        .menu-card img { width: 100%; height: 95px; object-fit: contain; filter: drop-shadow(0 5px 5px rgba(0,0,0,0.15)); }

        .menu-card-bottom { background: var(--card-bottom-bg); padding: 10px 12px; color: white; }
        .menu-card h4 { margin: 0 0 2px 0; font-size: 14px; font-weight: 700; line-height: 1.2; letter-spacing: 0.5px; }
        .menu-card .price { font-size: 12px; font-weight: 500; opacity: 0.9; margin-bottom: 10px; display: block; }

        .add-cart-btn {
            background: white; color: var(--card-bottom-bg); 
            border: none; padding: 4px; border-radius: 6px; font-weight: 800; 
            font-size: 18px; line-height: 1; cursor: pointer; width: 100%; height: 28px;
        }

        /* --- PERUBAHAN: Floating Cart menjadi model Kapsul (Pill) dengan Teks --- */
        .cart-float {
            position: fixed; bottom: 25px; right: 25px;
            background: var(--primary); 
            padding: 12px 24px; 
            border: 3px solid #FFFFFF; border-radius: 999px; 
            display: flex; align-items: center; justify-content: center; gap: 8px;
            color: white; box-shadow: 0 6px 20px rgba(106, 123, 90, 0.4); text-decoration: none; z-index: 999;
            font-weight: 800; font-size: 16px;
        }
        .cart-count {
            position: absolute; top: -6px; right: -6px; background: #e74c3c; color: white; font-size: 10px;
            width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
            border: 2px solid white; font-weight: bold; z-index: 2;
        }
    </style>
</head>
<body>

<?php include __DIR__ . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'sidebar.php'; ?>

<div class="menu-header">
    <a href="customer" class="back-btn"><i class="fa-solid fa-arrow-left"></i></a>
    <span class="header-title">Daftar menu</span>
    <div style="cursor:pointer; font-size: 20px;" onclick="openSidebar()"><i class="fa-solid fa-bars"></i></div>
</div>

<div class="search-container">
    <div class="search-box">
        <i class="fa-solid fa-magnifying-glass" style="color: var(--text-muted); font-size: 14px;"></i>
        <input type="text" id="searchInput" placeholder="Cari menu..." onkeyup="filterMenu()">
    </div>
</div>

<div class="categories">
    <a href="menu?category=All" class="cat-btn <?= $activeCategory == 'All' ? 'active' : '' ?>">All</a>
    <?php foreach($categories as $cat): ?>
        <a href="menu?category=<?= urlencode($cat['kategori']) ?>" 
           class="cat-btn <?= $activeCategory == $cat['kategori'] ? 'active' : '' ?>">
            <?= ucfirst($cat['kategori']) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="menu-grid" id="menuGrid">
    <?php foreach($menus as $m): 
        
        // Cek total qty produk ini di keranjang (mengecek meskipun ada variannya)
        $qty_in_cart = 0;
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $key => $item) {
                $base_id = explode('_', $key)[0];
                if ($base_id == $m['id']) {
                    $qty_in_cart += is_array($item) ? (int)($item['qty'] ?? 1) : (int)$item;
                }
            }
        }
    ?>
    <div class="menu-card" data-name="<?= strtolower($m['nama_menu']) ?>">
        
        <div class="menu-card-top">
            <div class="rating-star"><i class="fa-solid fa-star"></i> 5</div>
            <img src="assets/img/menu/<?= $m['gambar'] ?>" id="img-prod-<?= $m['id'] ?>" onerror="this.src='https://placehold.co/200x200?text=Menu';" onclick="openDetailModal(<?= $m['id'] ?>, '<?= htmlspecialchars($m['deskripsi'] ?? 'Deskripsi belum tersedia.', ENT_QUOTES) ?>', '<?= number_format($m['harga'], 0, ',', '.') ?>')" style="cursor: pointer;">
        </div>
        
        <div class="menu-card-bottom">
            <h4 id="name-prod-<?= $m['id'] ?>"><?= $m['nama_menu'] ?></h4>
            <span class="price">Rp <?= number_format($m['harga'], 0, ',', '.') ?></span>
            
            <div id="btn-container-<?= $m['id'] ?>">
                <?php if($qty_in_cart > 0): ?>
                    <div style="background: rgba(255,255,255,0.1); border: 1.5px solid white; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; width: 100%; height: 28px; padding: 0 4px;">
                        <button onclick="minFromCartAjax(<?= $m['id'] ?>)" style="background: transparent; color: white; border: none; font-weight: 900; font-size: 18px; width: 26px; height: 100%; cursor: pointer; display: flex; align-items: center; justify-content: center; padding-bottom: 2px;">-</button>
                        
                        <span style="color: white; font-weight: 900; font-size: 13px;"><?= $qty_in_cart ?></span>
                        
                        <button onclick="checkProductCategory(<?= $m['id'] ?>, '<?= $m['kategori'] ?>')" style="background: transparent; color: white; border: none; font-weight: 900; font-size: 16px; width: 26px; height: 100%; cursor: pointer; display: flex; align-items: center; justify-content: center;">+</button>
                    </div>
                <?php else: ?>
                    <button class="add-cart-btn" onclick="checkProductCategory(<?= $m['id'] ?>, '<?= $m['kategori'] ?>')">+</button>
                <?php endif; ?>
            </div>
        </div>

    </div>
    <?php endforeach; ?>
</div>

<a href="order" class="cart-float">
    <i class="fa-solid fa-cart-shopping" style="font-size: 16px;"></i>
    <span>Bayar</span>
    <span class="cart-count" id="cartCountBadge"><?= $cart_count ?? 0 ?></span>
</a>

<div id="detailModal" class="fixed inset-0 hidden z-[9999] flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeDetailModal()"></div>
    
    <div class="relative bg-[#fbf7ee] w-[90%] max-w-[320px] rounded-3xl p-6 shadow-2xl text-[#3b332f] z-10 text-center border border-white/50">
        <button onclick="closeDetailModal()" class="absolute top-4 right-5 text-gray-400 hover:text-[#6a7b5a] transition">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>
        <img id="detailModalImg" src="" class="w-40 h-40 object-contain mx-auto drop-shadow-xl mb-4">
        
        <h3 id="detailModalName" class="text-xl font-black text-[#4a423e] mb-1 leading-tight">Nama Menu</h3>
        
        <div class="flex items-center justify-center gap-1.5 mb-3">
            <div class="text-[#fbd341] text-sm flex gap-0.5">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
            </div>
            <span class="text-[12px] font-bold text-gray-500 ml-1">4.9 (120+ Review)</span>
        </div>
        
        <p id="detailModalDesc" class="text-[13px] font-semibold text-[#8a8a8a] mb-5 px-1 leading-relaxed">
            Deskripsi produk di sini
        </p>
        
        <div class="bg-white rounded-xl py-2.5 px-4 shadow-sm border border-gray-100 flex justify-between items-center">
            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Harga</span>
            <div class="text-lg font-black text-[#6a7b5a]">Rp <span id="detailModalPrice">0</span></div>
        </div>
    </div>
</div>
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

<script>
function openDetailModal(id, desc, price) {
    const namaMenu = document.getElementById('name-prod-' + id).innerText;
    const srcGambar = document.getElementById('img-prod-' + id).src;

    document.getElementById('detailModalName').innerText = namaMenu;
    document.getElementById('detailModalImg').src = srcGambar;
    document.getElementById('detailModalDesc').innerText = desc || 'Deskripsi belum tersedia untuk menu ini.';
    document.getElementById('detailModalPrice').innerText = price;

    document.getElementById('detailModal').classList.remove('hidden');
}

function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

function filterMenu() {
    let input = document.getElementById('searchInput').value.toLowerCase();
    let cards = document.getElementsByClassName('menu-card');
    for (let i = 0; i < cards.length; i++) {
        let name = cards[i].getAttribute('data-name');
        cards[i].style.display = name.includes(input) ? "flex" : "none";
    }
}

function checkProductCategory(id, kategori) {
    if (kategori === 'coffee' || kategori === 'non coffee') {
        openCustomModal(id);
    } else {
        addToCartAjax(id);
    }
}

function openCustomModal(id) {
    const namaMenu = document.getElementById('name-prod-' + id).innerText;
    const srcGambar = document.getElementById('img-prod-' + id).src;

    document.getElementById('modalProductId').value = id;
    document.getElementById('modalProductName').innerText = namaMenu;
    document.getElementById('modalProductImg').src = srcGambar;

    document.getElementById('customizationForm').reset();

    const modal = document.getElementById('customModal');
    modal.classList.remove('hidden');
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
    .catch(err => console.error("Gagal menambah keranjang", err));
}

function minFromCartAjax(id) {
    fetch(`cart?action=min_ajax&id=${id}`)
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            window.location.reload();
        }
    })
    .catch(err => console.error("Gagal mengurangi keranjang", err));
}
</script>
</body>
</html>