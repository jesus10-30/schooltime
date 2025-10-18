<?php
namespace App\Controllers;
use App\Models\UserModel;

class Login extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        return view('login');
    }

    public function postProcesar()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $usuario = $this->userModel->where('Email', $email)->first();

        if (!$usuario) {
            return redirect()->back()->with('error', 'Usuario no encontrado.');
        }

        if (!password_verify($password, $usuario['Password'])) {
            return redirect()->back()->with('error', 'Contraseña incorrecta.');
        }

        // Crear sesión
        session()->set([
            'usuario_id' => $usuario['Id'],  // ¡Usar Id con mayúscula!
            'usuario_nombre' => $usuario['name'],
            'logged_in' => true,
            'role' => $usuario['Admin'] ?? 0
        ]);

        return redirect()->to('/profile')->with('success', '¡Bienvenido ' . $usuario['name'] . '!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Sesión finalizada 👋');
    }
}
