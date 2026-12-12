<?php

namespace App\Controllers;

class Auth extends BaseController
{
    // Daftar user (sama seperti contoh Login.php / Proses_Login.php)
    private array $users = [
        'hanismatul'   => 'hanis@matul',
        'hilmyatul'   => 'nafilah',
        'aqilamikayla' => 'sharadella',
    ];

    public function login()
    {
        if (session()->get('login')) {
            return redirect()->to('/');
        }

        return view('auth/login', ['title' => 'Login']);
    }

    public function proses()
    {
        $username = (string) $this->request->getPost('username');
        $password = (string) $this->request->getPost('password');

        if (! array_key_exists($username, $this->users)) {
            return redirect()->back()->withInput()->with('error', 'Username tidak terdaftar');
        }

        if ($this->users[$username] !== $password) {
            return redirect()->back()->withInput()->with('error', 'Password yang dimasukkan salah');
        }

        session()->set(['login' => true, 'username' => $username]);

        return redirect()->to('/');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
