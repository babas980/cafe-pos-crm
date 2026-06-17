<div class="sidebar" id="sidebar">
    <div style="text-align: center; margin-bottom: 20px;">
        <div style="width: 70px; height: 70px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; font-size: 28px; font-weight: bold;">
            <?= strtoupper(substr($member['nama'], 0, 1)) ?>
        </div>
        <h4 style="margin: 15px 0 5px;"><?= htmlspecialchars($member['nama']) ?></h4>
        <p style="margin: 0; font-size: 13px; color: var(--text-muted);"><?= htmlspecialchars($member['email']) ?></p>
        <hr>
    </div>

    <ul class="sidebar-nav">
        <li><a href="customer">Home <i class="fa-solid fa-house"></i></a></li>
        <li><a href="menu">Menu <i class="fa-solid fa-list"></i></a></li>
        <li><a href="order">Order <i class="fa-solid fa-mug-hot"></i></a></li>
        <li><a href="reward">Reward <i class="fa-solid fa-star"></i></a></li>
        <li><a href="profile">Profile <i class="fa-solid fa-user"></i></a></li>
    </ul>

    <button onclick="location.href='logout'" class="sidebar-logout">
        Logout
    </button>
</div><style>
    /* CSS Khusus Sidebar */
    .sidebar {
        position: fixed;
        top: 0;
        right: -320px;
        width: 300px;
        height: 100%;

        /* 1. Berikan warna putih solid sebagai dasar */
        background-color: #ffffff; 

        /* 2. Tambahkan gambar di atas warna putih tersebut 
           PENTING: Sesuaikan path gambar ini dari folder public (misal: assets/img/bg_login.png) */
        background-image: url('assets/img/bg_login.png');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        
        z-index: 1001;
        padding: 50px 20px;
        box-shadow: -10px 0 30px rgba(0,0,0,0.05);
        transition: 0.3s ease-in-out;
        display: flex;
        flex-direction: column;
    }
    .sidebar.active { right: 0; }
    
    .sidebar-nav { list-style: none; padding: 0; margin-top: 40px; flex-grow: 1; }
    .sidebar-nav li { margin-bottom: 10px; }
    .sidebar-nav li a { 
        display: flex; 
        flex-direction: row; 
        justify-content: flex-end; 
        align-items: center;
        gap: 10px; 
        padding: 9px 10px; 
        text-decoration: none; 
        color: var(--text-main, #3f3f3f); 
        font-weight: 700; 
        border-radius: 12px; 
        transition: 0.2s;
    }
    .sidebar-nav li a:hover { 
        background: #e6e8e3; 
        color: var(--primary, #6a7b5a); 
    }

    .sidebar-logout {
        margin-top: auto;      
        width: 100%;
        padding: 14px;
        background: var(--primary, #6a7b5a);   
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        text-align: center;
        transition: 0.2s;
    }
    .sidebar-logout:hover {
        background: #4a5743;   
    }

    /* CSS Overlay (Latar Hitam Transparan saat sidebar terbuka) */
    .overlay {
        position: fixed; inset: 0; background: rgba(0,0,0,0.3); display: none; z-index: 1000;
    }
    .overlay.active { display: block; }
</style>

<div class="sidebar" id="sidebar">
    <div style="text-align: center; margin-bottom: 20px;">
        <div style="width: 70px; height: 70px; background: var(--primary, #6a7b5a); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; font-size: 28px; font-weight: bold;">
            <?= strtoupper(substr($member['nama'] ?? 'U', 0, 1)) ?>
        </div>
        <h4 style="margin: 15px 0 5px;"><?= htmlspecialchars($member['nama'] ?? 'User') ?></h4>
        <p style="margin: 0; font-size: 13px; color: var(--text-muted, #8a8a8a);"><?= htmlspecialchars($member['email'] ?? 'user@email.com') ?></p>
        <hr style="margin-top: 15px; border: 0; border-top: 1px solid #eaeaea;">
    </div>

    <ul class="sidebar-nav">
        <li><a href="customer">Home <i class="fa-solid fa-house"></i></a></li>
        <li><a href="menu">Menu <i class="fa-solid fa-list"></i></a></li>
        <li><a href="order">Order <i class="fa-solid fa-mug-hot"></i></a></li>
        <li><a href="reward">Reward <i class="fa-solid fa-star"></i></a></li>
        <li><a href="profile">Profile <i class="fa-solid fa-user"></i></a></li>
    </ul>

    <button onclick="location.href='logout'" class="sidebar-logout">
        Logout
    </button>
</div>

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<script>
    function openSidebar() { 
        document.getElementById("sidebar").classList.add("active"); 
        document.getElementById("overlay").classList.add("active"); 
    }
    function closeSidebar() { 
        document.getElementById("sidebar").classList.remove("active"); 
        document.getElementById("overlay").classList.remove("active"); 
    }
</script>

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>