<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selesaikan Pembayaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-[#1e293b] p-6 rounded-2xl shadow-2xl border border-slate-800 max-w-sm w-full text-center relative overflow-hidden">
        <!-- Ikon Sukses Minimalis -->
        <div class="w-12 h-12 bg-blue-950 text-blue-400 flex items-center justify-center rounded-full mx-auto mb-4 border border-blue-900/50">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
        </div>

        <h3 class="text-lg font-bold text-white tracking-wide">Konfirmasi Transaksi</h3>
        <p class="text-xs text-slate-400 mt-1">Langkah terakhir untuk mengamankan parfum pilihan Anda.</p>
        
        <!-- Detail Card Internal -->
        <div class="bg-[#0f172a]/60 border border-slate-800 p-4 rounded-xl my-5 text-left text-xs space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-slate-400">Nama Produk:</span>
                <span class="font-bold text-slate-200"><?= $product['nama_produk'] ?></span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-slate-400">Metode Pembayaran:</span>
                <span class="font-medium text-blue-400 bg-blue-950/40 border border-blue-900/30 px-2 py-0.5 rounded text-[10px]">Tunai / QRIS</span>
            </div>
            <div class="w-full h-px bg-slate-800 my-2"></div>
            <div class="flex justify-between items-center text-sm pt-1">
                <span class="text-slate-300 font-medium">Total Tagihan:</span>
                <span class="font-extrabold text-blue-400 text-base">Rp <?= number_format($product['harga'], 0, ',', '.') ?></span>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="space-y-2">
            <a href="/user/cetak/<?= $product['id'] ?>" class="block w-full bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-xl text-xs font-bold uppercase tracking-wider shadow-lg shadow-blue-600/10 transition duration-300">
                Bayar & Ambil Struk
            </a>
            <a href="/user/detail/<?= $product['id'] ?>" class="block w-full bg-transparent text-slate-400 hover:text-slate-300 py-2 rounded-xl text-xs font-medium transition">
                Batalkan Pesanan
            </a>
        </div>
    </div>
</body>
</html>