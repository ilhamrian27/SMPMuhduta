<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller; // Pastikan Anda menggunakan Controller dari CodeIgniter

class UserController extends Controller
{
    protected $userModel;
    protected $session; // Tambahkan deklarasi untuk sesi

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session(); // Inisialisasi sesi
    }

    public function index()
    {
        $data['users'] = $this->userModel->findAll();
        return view('users/index', $data);
    }

    public function login()
    {
        return view('users/login');
    }

    public function authenticate()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Mengambil user berdasarkan email
        $user = $this->userModel->where('email', $email)->first();

        // Verifikasi password
        if ($user && password_verify($password, $user['password'])) {
            // Set session data
            $this->session->set([
                'id'    => $user['id'],
                'name'  => $user['name'],
                'level' => $user['level'],
                'isLoggedIn' => true,
            ]);
            return redirect()->to('admin/home')->with('message', 'Login successful.');
        }

        // Jika login gagal
        return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
    }

    public function logout()
    {
        $this->session->destroy(); // Menghancurkan sesi
        return redirect()->to('home')->with('message', 'You have logged out successfully.');
    }

    // Metode untuk mengelola pengguna
    public function create()
    {
        return view('users/create');
    }

    public function store()
    {
        $validation = \Config\Services::validation();

        // Validasi input
        if (!$this->validate([
            'name'     => 'required|max_length[255]',
            'level'    => 'required|max_length[255]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Menyimpan data pengguna baru
        $this->userModel->save([
            'name'              => $this->request->getPost('name'),
            'level'             => $this->request->getPost('level'),
            'email'             => $this->request->getPost('email'),
            'password'          => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/users')->with('message', 'User created successfully.');
    }

    public function edit($id)
    {
        $data['user'] = $this->userModel->find($id);
        return view('users/edit', $data);
    }

    public function update($id)
    {
        $validation = \Config\Services::validation();

        if (!$this->validate([
            'name'     => 'required|max_length[255]',
            'level'    => 'required|max_length[255]',
            'email'    => 'required|valid_email',
            'password' => 'permit_empty|min_length[6]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Menyiapkan data untuk diperbarui
        $data = [
            'name'  => $this->request->getPost('name'),
            'level' => $this->request->getPost('level'),
            'email' => $this->request->getPost('email'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Jika password diubah
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_BCRYPT);
        }

        $this->userModel->update($id, $data);

        return redirect()->to('/users')->with('message', 'User updated successfully.');
    }

    public function delete($id)
    {
        $this->userModel->delete($id);
        return redirect()->to('/users')->with('message', 'User deleted successfully.');
    }
}
