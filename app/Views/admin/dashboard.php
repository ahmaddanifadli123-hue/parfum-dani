<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen">
    
    <!-- Navbar -->
    <nav class="bg-[#1e293b] border-b border-slate-800 px-6 py-4 flex justify-between items-center">
        <h1 class="text-lg font-bold text-blue-400 tracking-wider">GUDANG PARFUM <span class="text-xs bg-blue-950 text-blue-400 border border-blue-900 px-2 py-0.5 rounded ml-2">ADMIN</span></h1>
        <a href="/auth/logout" class="text-xs text-red-400 hover:underline">Logout Ke Situs</a>
    </nav>

    <!-- Konten Utama -->
    <div class="max-w-7xl mx-auto p-6 grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Kolom Form CRUD -->
        <div class="bg-[#1e293b] p-6 rounded-2xl shadow-xl border border-slate-800/80 h-fit">
            <h3 class="text-base font-bold text-white mb-4 tracking-wide border-b border-slate-800 pb-2" id="form-title">Tambah Produk Baru</h3>
            <form action="/admin/save" method="POST" enctype="multipart/form-data" id="form-produk" class="space-y-4">
                <div>
                    <label class="text-xs font-semibold text-slate-400">Nama Produk</label>
                    <input type="text" name="nama_produk" id="nama_produk" required class="w-full mt-1 p-2.5 bg-[#0f172a] border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-400">Deskripsi Ringkas</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3" class="w-full mt-1 p-2.5 bg-[#0f172a] border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-blue-500"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold text-slate-400">Harga (Rp)</label>
                        <input type="number" name="harga" id="harga" required class="w-full mt-1 p-2.5 bg-[#0f172a] border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-400">Stok</label>
                        <input type="number" name="stok" id="stok" required class="w-full mt-1 p-2.5 bg-[#0f172a] border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-blue-500">
                    </div>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-400 block mb-1">Foto File Gambar</label>
                    <input type="file" name="gambar" class="w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-950 file:text-blue-400 hover:file:bg-blue-900 transition">
                </div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white p-2.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow-md transition duration-300">
                    Simpan Data
                </button>
            </form>
        </div>

        <!-- Kolom Tabel List Data -->
        <div class="lg:col-span-2 bg-[#1e293b] p-6 rounded-2xl shadow-xl border border-slate-800/80 overflow-x-auto">
            <h3 class="text-base font-bold text-white mb-4 tracking-wide border-b border-slate-800 pb-2">Manajemen Inventaris Gudang</h3>
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400 font-semibold uppercase tracking-wider">
                        <th class="pb-3 w-20">Gambar</th>
                        <th class="pb-3">Nama Produk</th>
                        <th class="pb-3">Harga</th>
                        <th class="pb-3">Stok</th>
                        <th class="pb-3 text-right">Aksi Kelola</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/50">
                    <?php foreach($products as $p): ?>
                    <tr class="hover:bg-[#0f172a]/40 transition">
                        <td class="py-3.5">
                            <img src="/uploads/<?= $p['gambar'] ?>" class="w-12 h-12 object-cover rounded-xl border border-slate-700">
                        </td>
                        <td class="py-3.5 font-bold text-slate-200 text-sm"><?= $p['nama_produk'] ?></td>
                        <td class="py-3.5 text-blue-400 font-semibold">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                        <td class="py-3.5 text-slate-300"><?= $p['stok'] ?> unit</td>
                        <td class="py-3.5 text-right space-x-3 font-semibold">
                            <button onclick="editData(<?= htmlspecialchars(json_encode($p)) ?>)" class="text-blue-400 hover:text-blue-300 transition">Edit</button>
                            <a href="/admin/delete/<?= $p['id'] ?>" onclick="return confirm('Hapus produk ini?')" class="text-red-400 hover:text-red-300 transition">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function editData(data) {
            document.getElementById('form-produk').action = '/admin/update/' + data.id;
            document.getElementById('nama_produk').value = data.nama_produk;
            document.getElementById('deskripsi').value = data.deskripsi;
            document.getElementById('harga').value = data.harga;
            document.getElementById('stok').value = data.stok;
            document.getElementById('form-title').innerText = 'Edit Produk: ' + data.nama_produk;
        }
    </script>
</body>
</html>