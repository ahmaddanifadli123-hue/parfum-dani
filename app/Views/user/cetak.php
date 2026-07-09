<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - <?= $product['nama_produk'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Pengaturan Khusus Mode Print */
        @media print {
            body { background: white !important; color: black !important; padding: 0; min-screen: auto; }
            .no-print { display: none !important; }
            .struk-card { background: white !important; color: black !important; border: none !important; shadow: none !important; box-shadow: none !important; padding: 0 !important; margin: 0 !important; width: 100% !important; max-width: 100% !important; }
            .text-slate-800, .text-slate-600, .text-slate-400, .text-blue-400 { color: black !important; }
            hr { border-color: black !important; }
        }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-100 flex items-center justify-center min-h-screen p-4">
    <div class="max-w-xs w-full">
        
        <!-- Kartu Struk Utama -->
        <div class="struk-card bg-[#1e293b] p-6 shadow-2xl rounded-2xl border border-dashed border-slate-700 text-center font-mono text-xs">
            <h2 class="text-base font-extrabold tracking-wider text-white uppercase">GUDANG PARFUM</h2>
            <p class="text-[10px] text-slate-400 mt-0.5">Bukti Transaksi Digital Resmi</p>
            
            <hr class="border-dashed border-slate-700 my-4">
            
            <div class="text-left space-y-1.5 text-slate-300">
                <div class="flex justify-between"><span class="text-slate-400">Waktu:</span> <span><?= date('Y-m-d H:i') ?></span></div>
                <div class="flex justify-between"><span class="text-slate-400">Kasir:</span> <span>System-Automation</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Pelanggan:</span> <span class="font-bold text-white"><?= session()->get('username') ?></span></div>
                <div class="w-full h-px bg-slate-800/60 my-1"></div>
                <div class="flex justify-between"><span class="text-slate-400">Item:</span> <span class="text-right">1x <?= $product['nama_produk'] ?></span></div>
            </div>
            
            <hr class="border-dashed border-slate-700 my-4">
            
            <div class="flex justify-between font-extrabold text-white text-sm tracking-wide">
                <span>TOTAL AKHIR:</span>
                <span class="text-blue-400">Rp <?= number_format($product['harga'], 0, ',', '.') ?></span>
            </div>
            
            <hr class="border-dashed border-slate-700 my-4">
            
            <p class="text-[10px] text-slate-400 italic">Terima kasih atas kepercayaan Anda membeli wewangian premium di gudang kami.</p>
        </div>

        <!-- Tombol Aksi Kontrol (Tidak Ikut Tercetak) -->
        <div class="mt-5 space-y-2 no-print">
            <button onclick="window.print()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-sans p-2.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow-lg shadow-blue-600/10 transition duration-300">
                Cetak Struk (Print)
            </button>
            <a href="/user" class="block text-center w-full bg-[#1e293b] text-slate-300 font-sans p-2.5 rounded-xl text-xs font-semibold border border-slate-700 hover:bg-slate-800 transition">
                Kembali ke Beranda
            </a>
        </div>

    </div>
</body>
</html>