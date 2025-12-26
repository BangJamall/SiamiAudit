<?php

namespace App\Controllers;

use App\Models\loginModel;

class Home extends BaseController
{
    public function login(): string
    {
        return view('login/index');
    }
    public function loginreal()
    {
        return view('login/loginreal');
    }

    public function proseslogin()
    {
        $loginmodel = new loginModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $loginmodel->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {

            $loginmodel->update($username, ['login_at' => date('Y-m-d H:i:s')]);

            session()->set([
                'username' => $user['username'],
                'logged_in' => true
            ]);

            return redirect()->to('/pages/dashboard');
        } else {
            return redirect()->to(base_url('loginreal'))->with('error', 'Username atau Password salah.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/loginreal');
    }
}
