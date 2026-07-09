<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail - <?= $product['nama_produk'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-[#1e293b] p-6 rounded-2xl shadow-2xl border border-slate-800 max-w-2xl w-full grid grid-cols-1 md:grid-cols-2 gap-8 relative overflow-hidden">
        <!-- Efek Glow Background Halus -->
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-blue-500/10 blur-3xl rounded-full pointer-events-none"></div>

        <!-- Bagian Gambar -->
        <div class="overflow-hidden rounded-xl bg-slate-900 aspect-square flex items-center justify-center border border-slate-800">
            <img src="/uploads/<?= $product['gambar'] ?>" class="w-full h-full object-cover">
        </div>

        <!-- Bagian Informasi -->
        <div class="flex flex-col justify-between relative z-10">
            <div>
                <a href="/user" class="inline-flex items-center text-xs text-blue-400 font-semibold tracking-wider hover:text-blue-300 transition gap-1">
                    ← Kembali ke Katalog
                </a>
                <h2 class="text-2xl font-extrabold text-white mt-4 tracking-wide"><?= $product['nama_produk'] ?></h2>
                <p class="text-xl font-extrabold text-blue-400 mt-2">Rp <?= number_format($product['harga'], 0, ',', '.') ?></p>
                
                <div class="w-8 h-0.5 bg-slate-700 my-4"></div>
                
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-widest">Deskripsi Aroma</p>
                <p class="text-sm text-slate-300 mt-1 leading-relaxed max-h-36 overflow-y-auto pr-1">
                    <?= $product['deskripsi'] ? $product['deskripsi'] : 'Tidak ada deskripsi untuk produk ini.' ?>
                </p>
            </div>

            <div class="mt-8 border-t border-slate-800 pt-4">
                <div class="flex justify-between items-center mb-3">
                    <span class="text-xs text-slate-400">Ketersediaan Stok:</span>
                    <span class="text-xs font-bold <?= $product['stok'] < 5 ? 'text-amber-400' : 'text-slate-200' ?>">
                        <?= $product['stok'] ?> item
                    </span>
                </div>
                
                <?php if($product['stok'] > 0): ?>
                    <a href="/user/checkout/<?= $product['id'] ?>" class="block text-center w-full bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-xl text-xs font-bold uppercase tracking-wider shadow-lg shadow-blue-600/10 transition duration-300">
                        Pesan Sekarang
                    </a>
                <?php else: ?>
                    <button disabled class="w-full bg-slate-800 text-slate-500 p-3 rounded-xl text-xs font-bold uppercase tracking-wider cursor-not-allowed border border-slate-700/50">
                        Stok Habis
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>