<?php

namespace App\Controllers;

use App\Models\UserModel;

class Home extends BaseController
{
    public function index()
    {
        $session = session();
        $userModel = new UserModel();

        $usuario_nombre = null;

        if ($session->get('usuario_id')) {
            $usuario = $userModel->find($session->get('usuario_id'));
            $usuario_nombre = $usuario['name'] ?? $session->get('userName');
        }

        $data = [
            'isLoggedIn' => $session->get('logged_in') ?? false,
            'usuario_nombre' => $usuario_nombre
        ];

        return view('home', $data);
    }
}
