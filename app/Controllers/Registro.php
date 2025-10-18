<?php
namespace App\Controllers;
use App\Models\UserModel;

class Registro extends BaseController
{
    public function index()
    {
        return view('registro');
    }

    public function registrar()
    {
        helper(['form']);
        $validation = \Config\Services::validation();

        $rules = [
            'name'     => 'required|min_length[3]',
            'email'    => 'required|valid_email|is_unique[users.Email]',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $validation->getErrors());
        }

        $userModel = new UserModel();

        $userModel->insert([
            'name'     => $this->request->getPost('name'),
            'Email'    => $this->request->getPost('email'),
            'Password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'imagen'   => 'default.png'
        ]);

        // Iniciar sesión automáticamente
        session()->set([
            'usuario_id' => $userModel->getInsertID(),
            'usuario_nombre' => $this->request->getPost('name'),
            'logged_in' => true,
            'role' => 0
        ]);

        return redirect()->to('/profile')->with('success', '¡Bienvenido ' . $this->request->getPost('name') . '!');
    }
}
