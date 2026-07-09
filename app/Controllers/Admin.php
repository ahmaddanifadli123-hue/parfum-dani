<?php
namespace App\Controllers;
use App\Models\ProductModel;

class Admin extends BaseController {
    protected $productModel;
    
    public function __construct() {
        $this->productModel = new ProductModel();
    }

    public function index() {
        if (session()->get('role') !== 'admin') return redirect()->to('/');
        $data['products'] = $this->productModel->findAll();
        return view('admin/dashboard', $data);
    }

    public function save() {
        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = 'default.jpg';
        
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/', $namaGambar);
        }

        $this->productModel->save([
            'nama_produk' => $this->request->getPost('nama_produk'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'gambar'      => $namaGambar
        ]);
        return redirect()->to('/admin');
    }

    public function update($id) {
        $product = $this->productModel->find($id);
        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = $product['gambar'];

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/', $namaGambar);
            if ($product['gambar'] != 'default.jpg' && file_exists('uploads/' . $product['gambar'])) {
                unlink('uploads/' . $product['gambar']);
            }
        }

        $this->productModel->update($id, [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'gambar'      => $namaGambar
        ]);
        return redirect()->to('/admin');
    }

    public function delete($id) {
        $product = $this->productModel->find($id);
        if ($product['gambar'] != 'default.jpg' && file_exists('uploads/' . $product['gambar'])) {
            unlink('uploads/' . $product['gambar']);
        }
        $this->productModel->delete($id);
        return redirect()->to('/admin');
    }
}