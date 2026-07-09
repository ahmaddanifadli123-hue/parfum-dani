<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Parfum Eksklusif</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen">
    
    <!-- Navbar -->
    <nav class="bg-[#1e293b]/80 backdrop-blur-md border-b border-slate-800 px-6 py-4 flex justify-between items-center sticky top-0 z-50">
        <h1 class="text-xl font-bold bg-gradient-to-r from-blue-400 to-indigo-400 bg-clip-text text-transparent tracking-wide">
            GUDANG PARFUM
        </h1>
        <div class="flex items-center gap-6">
            <span class="text-xs text-slate-400 hidden sm:inline">Selamat datang, <b class="text-slate-200"><?= session()->get('username') ?></b></span>
            <a href="/auth/logout" class="text-xs bg-red-950/40 hover:bg-red-900/60 text-red-400 border border-red-900/50 px-3 py-1.5 rounded-lg transition font-medium">
                Logout
            </a>
        </div>
    </nav>

    <!-- Hero Section (Terinspirasi dari Gambar Referensi) -->
    <header class="relative bg-gradient-to-b from-[#1e293b] to-[#0f172a] overflow-hidden">
        <div class="max-w-6xl mx-auto px-6 py-16 md:py-24 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6 text-center md:text-left">
                <span class="text-xs font-bold tracking-widest text-blue-400 uppercase">Elegansi yang Berkelanjutan</span>
                <h2 class="text-4xl md:text-5xl font-extrabold tracking-tight leading-tight text-white">
                    SUSTAINABLE <br class="hidden md:inline">BEAUTY
                </h2>
                <p class="text-sm md:text-base text-slate-400 max-w-md mx-auto md:mx-0 leading-relaxed">
                    Wewangian mewah yang ramah lingkungan. Tidak hanya memberikan aroma memikat sepanjang hari, tetapi juga mencerminkan karakter terbaik Anda melalui esensi alam yang murni.
                </p>
                <div class="pt-2">
                    <a href="#katalog" class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-lg shadow-lg shadow-blue-600/20 transition duration-300">
                        Jelajahi Koleksi
                    </a>
                </div>
            </div>
            <!-- Sisi Kanan: Visual Estetik Mini -->
            <div class="flex justify-center relative">
    <!-- Efek Cahaya Glow Biru di Belakang Foto -->
    <div class="w-72 h-72 rounded-full bg-blue-500/20 blur-3xl absolute top-5 animate-pulse"></div>
    
    <!-- Frame Foto Estetik (Efek Miring/Rotate yang Clean) -->
    <div class="bg-[#1e293b] border border-slate-700/60 p-3 rounded-2xl shadow-2xl rotate-3 hover:rotate-0 transition duration-500 relative z-10">
        <div class="w-64 h-64 bg-[#0b0f19] rounded-xl overflow-hidden border border-slate-800 flex items-center justify-center">
            <img src="https://images.unsplash.com/photo-1523293182086-7651a899d37f?auto=format&fit=crop&w=500&q=80" 
                 alt="Premium Black Perfume Hero" 
                 class="w-full h-full object-cover opacity-85 hover:opacity-100 hover:scale-105 transition duration-700">
        </div>
    </div>
    </div>
    </header>

    <!-- Spotlight / Section Title -->
    <div class="text-center my-12" id="katalog">
        <p class="text-xs italic text-blue-400">Kami menawarkan kualitas terbaik untuk Anda</p>
        <h3 class="text-2xl font-bold tracking-wide mt-1 text-white">Featured Fragrance Spotlight</h3>
        <div class="w-12 h-1 bg-blue-500 mx-auto mt-3 rounded-full"></div>
    </div>

    <!-- Grid Produk (Katalog) -->
    <main class="max-w-6xl mx-auto px-6 pb-24">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
            <?php foreach($products as $p): ?>
            <div class="bg-[#1e293b] border border-slate-800 rounded-2xl overflow-hidden shadow-md hover:shadow-xl hover:border-slate-700 transition duration-300 flex flex-col justify-between group">
                <div>
                    <!-- Container Gambar Estetik -->
                    <div class="overflow-hidden relative bg-slate-900 aspect-square flex items-center justify-center">
                        <img src="/uploads/<?= $p['gambar'] ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-5">
                        <h4 class="font-bold text-slate-200 text-base tracking-wide group-hover:text-blue-400 transition">
                            <?= $p['nama_produk'] ?>
                        </h4>
                        <p class="text-[11px] text-slate-400 mt-1 flex justify-between">
                            <span>Sisa Stok:</span> 
                            <span class="<?= $p['stok'] < 5 ? 'text-amber-400 font-bold' : 'text-slate-300' ?>"><?= $p['stok'] ?> pcs</span>
                        </p>
                        <p class="text-blue-400 font-extrabold text-lg mt-3">
                            Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                        </p>
                    </div>
                </div>
                <div class="p-5 pt-0">
                    <a href="/user/detail/<?= $p['id'] ?>" 
                       class="block text-center w-full bg-[#0f172a] text-slate-300 border border-slate-700/80 p-2.5 rounded-xl text-xs font-semibold hover:bg-blue-600 hover:text-white hover:border-transparent transition duration-300">
                        Lihat Detail
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>