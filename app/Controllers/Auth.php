<?php
namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController {
    public function index() {
        if (session()->get('logged_in')) {
            return redirect()->to(session()->get('role') == 'admin' ? '/admin' : '/user');
        }
        return view('auth/login');
    }

    public function login() {
        $userModel = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        if ($user) {
            // Cek password (karena 'admin' polos, kita cek string langsung)
            if ($password === $user['password']) {
                $this->setSession($user);
                return redirect()->to($user['role'] == 'admin' ? '/admin' : '/user');
            }
        } else {
            // Jika username tidak ditemukan dan bukan admin, otomatis Daftarkan sebagai User Baru
            if ($username != 'admin') {
                $newData = [
                    'username' => $username,
                    'password' => $password, // Simple string sesuai request
                    'role' => 'user'
                ];
                $userModel->insert($newData);
                $insertedUser = $userModel->where('username', $username)->first();
                $this->setSession($insertedUser);
                return redirect()->to('/user');
            }
        }
        return redirect()->back()->with('error', 'Username atau Password salah!');
    }

    private function setSession($user) {
        session()->set([
            'id' => $user['id'],
            'username' => $user['username'],
            'role' => $user['role'],
            'logged_in' => true
        ]);
    }

    public function logout() {
        session()->destroy();
        return redirect()->to('/');
    }
}