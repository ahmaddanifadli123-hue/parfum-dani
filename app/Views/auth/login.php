<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gudang Parfum</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b0f19] text-slate-100 flex items-center justify-center min-h-screen px-4">
    <div class="bg-[#111827] p-8 rounded-2xl shadow-xl border border-slate-800 max-w-sm w-full">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold tracking-tight bg-gradient-to-r from-blue-400 to-indigo-400 bg-clip-text text-transparent">
                Gudang Parfum
            </h2>
            <p class="text-xs text-slate-400 mt-2"></p>
        </div>
        
        <?php if(session()->getFlashdata('error')): ?>
            <div class="bg-red-950/50 border border-red-800 text-red-400 p-3 rounded-xl text-xs mb-4 text-center">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="/auth/login" method="POST" class="space-y-5">
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Username</label>
                <input type="text" name="username" required 
                       class="w-full p-3 bg-[#1f2937] border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Password</label>
                <input type="password" name="password" required 
                       class="w-full p-3 bg-[#1f2937] border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 transition">
            </div>
            <button type="submit" 
                    class="w-full bg-blue-600 text-white p-3 rounded-xl text-sm font-semibold hover:bg-blue-700 shadow-lg shadow-blue-600/20 transition duration-300">
                Masuk / Daftar
            </button>
        </form>
    </div>
</body>
</html>