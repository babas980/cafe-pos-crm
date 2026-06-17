<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:opsz,wght@6..12,400;6..12,600;6..12,700&display=swap" rel="stylesheet">
    <title>Login Member | PW Coffee</title>
    <style>
        body {
            font-family: 'Nunito Sans', sans-serif;
            background-color: #3d2e2c; 
            background-image: url('https://www.transparenttextures.com/patterns/coffee-beans.png'); 
            background-size: auto;
            height: 100vh; /* Mengunci tinggi layar */
            width: 100vw;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden; /* Mencegah scroll */
        }

        @media (max-width: 768px) {
            body {
                background-image: url('assets/img/bg_login.png'); 
                background-size: cover; 
                background-position: center; 
                background-repeat: no-repeat;
                background-attachment: fixed;
            }
        }
        
        .login-card { 
            background-color: #FCFBF4; 
            border-radius: 16px; 
            width: 90%; 
            max-width: 320px; 
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3); 
        }

        .input-group input { 
            background-color: #E8E9E3; 
            border-radius: 8px; 
            transition: all 0.2s; 
        }
        
        .input-group input:focus { 
            background-color: #ffffff; 
            box-shadow: 0 0 0 2px #5E6D55;
            outline: none; 
        }

        .btn-login { 
            background-color: #5E6D55; 
            border-radius: 9999px; 
            transition: all 0.2s ease; 
        }
        
        .btn-login:hover { background-color: #4A5743; }
        .btn-login:active { transform: scale(0.98); }
        
        .custom-checkbox {
            appearance: none;
            background-color: #D1D5DB;
            margin: 0;
            font: inherit;
            color: currentColor;
            width: 1.15em;
            height: 1.15em;
            border-radius: 0.25em;
            display: grid;
            place-content: center;
            cursor: pointer;
        }
        .custom-checkbox::before {
            content: "";
            width: 0.65em;
            height: 0.65em;
            transform: scale(0);
            transition: 120ms transform ease-in-out;
            box-shadow: inset 1em 1em white;
            background-color: white;
            transform-origin: center;
            clip-path: polygon(14% 44%, 0 65%, 50% 100%, 100% 16%, 80% 0%, 43% 62%);
        }
        .custom-checkbox:checked { background-color: #5E6D55; }
        .custom-checkbox:checked::before { transform: scale(1); }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <h2 class="text-xl font-bold text-[#3B332F]">Login</h2>
        </div>

        <?php if(isset($error)): ?>
            <div class="bg-red-50 text-red-600 p-2 rounded-lg mb-4 text-xs text-center border border-red-100 font-semibold">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-3">
            <div class="input-group">
                <label class="block text-[#3B332F] text-xs font-semibold mb-0.5">Email</label>
                <input type="email" name="email" class="w-full p-2.5 text-sm text-[#3B332F] font-medium border-none" required>
            </div>
            
            <div class="input-group">
                <label class="block text-[#3B332F] text-xs font-semibold mb-0.5">Password</label>
                <input type="password" name="password" class="w-full p-2.5 text-sm text-[#3B332F] border-none" required>
            </div>
            
            <div class="flex items-center justify-between mt-1">
                <label class="flex items-center text-[11px] text-[#8D847D] font-semibold cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="custom-checkbox mr-2"> 
                    Remember me
                </label>
                <a href="#" class="text-[11px] text-[#8D847D] font-semibold hover:text-[#5E6D55] transition-colors">Lupa?</a>
            </div>
            
            <div class="pt-2">
                <button type="submit" name="login" class="btn-login w-full text-white py-2.5 font-bold text-sm">Login</button>
            </div>
        </form>

        <div class="mt-4 text-center">
            <a href="register" class="text-xs text-[#8D847D] font-semibold hover:text-[#5E6D55] transition-colors">Belum Punya Akun?</a>
        </div>
    </div>
</body>
</html>