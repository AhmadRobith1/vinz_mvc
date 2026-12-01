<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="robots" content="noindex,nofollow">
    <title>Login Admin - Vinz Mini Soccer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* 16px mencegah iOS memperbesar layar otomatis saat input difokuskan */
        input { font-size: 16px; }
        body { padding-top: env(safe-area-inset-top); padding-bottom: env(safe-area-inset-bottom); }
    </style>
</head>
<body class="bg-slate-900 min-h-[100dvh] flex items-center justify-center p-4 font-sans">
    <div class="bg-white rounded-3xl w-full max-w-sm sm:max-w-md p-6 sm:p-8 shadow-2xl">
        <div class="text-center mb-6">
            <div class="w-14 h-14 rounded-2xl bg-emerald-500 text-white flex items-center justify-center mx-auto mb-3 shadow-md">
                <i class="fa-solid fa-shield-halved text-2xl"></i>
            </div>
            <h1 class="text-xl font-extrabold text-slate-900">Vinz Admin Login</h1>
            <p class="text-xs text-slate-500 mt-1">Masuk untuk mengelola arena & jadwal pesanan</p>
        </div>

        <?php if (!empty($loginError)): ?>
            <div class="mb-4 p-3 rounded-xl bg-red-50 text-red-600 text-xs font-semibold text-center" role="alert">
                <?= htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?url=admin" class="space-y-4 text-xs" autocomplete="off">
            <input type="hidden" name="admin_login" value="1">
            <div>
                <label for="username" class="block font-bold text-slate-700 mb-1 uppercase">Username</label>
                <input type="text" id="username" name="username" required autofocus autocapitalize="none" autocorrect="off"
                       class="w-full p-3 border rounded-xl outline-none focus:border-emerald-500 font-medium">
            </div>
            <div>
                <label for="password" class="block font-bold text-slate-700 mb-1 uppercase">Password</label>
                <input type="password" id="password" name="password" required placeholder="••••••••"
                       class="w-full p-3 border rounded-xl outline-none focus:border-emerald-500 font-medium">
            </div>
            <button type="submit" class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md transition text-sm">
                Masuk Dashboard
            </button>
        </form>

        <a href="index.php?url=home" class="block text-center mt-5 text-xs font-semibold text-slate-500 hover:text-emerald-600">
            <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke halaman booking
        </a>
    </div>
</body>
</html>
