<?php

namespace App\Controllers;

use App\Models\UserModel;

class Recuperar extends BaseController
{
    public function index()
    {
        return view('auth/recuperar_password');
    }

    public function enviarCodigo()
    {
        $email = $this->request->getPost('email');

        $userModel = new UserModel();
        $user = $userModel->where('Email', $email)->first();

        if (!$user) {
            return redirect()->back()->with('mensaje', 'No existe ningún usuario con ese correo.');
        }

        // Aquí deberías generar un token o código de recuperación, guardarlo en BD y enviar email
        // Pero para simplicidad vamos a simular el envío:

        // Simular envío exitoso
        return redirect()->back()->with('mensaje', 'Se ha enviado un enlace de recuperación a tu correo.');
    }
}
