<?php
namespace App\Controllers;
use App\Models\ProductModel;

class User extends BaseController {
    protected $productModel;

    public function __construct() {
        // Inisialisasi model di constructor
        $this->productModel = new ProductModel();
    }

    public function index() {
        // PENGAMAN: Cek apakah user benar-benar sudah login dan rolenya adalah 'user'
        if (!session()->get('logged_in') || session()->get('role') !== 'user') {
            return redirect()->to('/')->with('error', 'Silahkan login terlebih dahulu sebagai user.');
        }

        // Ambil data produk
        $data['products'] = $this->productModel->findAll();

        // Pastikan nama folder dan file view menggunakan HURUF KECIL sesuai petunjuk: user/dashboard
        return view('user/dashboard', $data);
    }

    public function detail($id) {
        if (!session()->get('logged_in')) return redirect()->to('/');
        $data['product'] = $this->productModel->find($id);
        return view('user/detail', $data);
    }

    public function checkout($id) {
        if (!session()->get('logged_in')) return redirect()->to('/');
        $data['product'] = $this->productModel->find($id);
        return view('user/checkout', $data);
    }

    public function cetak($id) {
        if (!session()->get('logged_in')) return redirect()->to('/');
        $data['product'] = $this->productModel->find($id);
        
        // Mengurangi stok jika stok masih tersedia
        if ($data['product'] && $data['product']['stok'] > 0) {
            $this->productModel->update($id, ['stok' => $data['product']['stok'] - 1]);
        }
        return view('user/cetak', $data);
    }
}