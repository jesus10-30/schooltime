<?php

namespace App\Controllers;
use App\Models\UserModel;

class Profile extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url', 'session']);
    }

    // Perfil principal
    public function index()
    {
        $usuario = $this->userModel->find(session()->get('usuario_id'));
        return view('profile', ['usuario' => $usuario]);
    }

    // Confirmar contraseña antes de editar
    public function editarPerfil()
    {
        $usuario = $this->userModel->find(session()->get('usuario_id'));
        return view('editar_auth', ['usuario' => $usuario]);
    }

    // POST: Validar contraseña
    public function postEditarAuth()
    {
        $usuario = $this->userModel->find(session()->get('usuario_id'));
        $password = $this->request->getPost('password');

        if (!$usuario || !password_verify($password, $usuario['Password'])) {
            return redirect()->back()->with('error', 'Contraseña incorrecta.');
        }

        return redirect()->to('profile/editar-perfil-form');
    }

    // Formulario para editar perfil
    public function editarPerfilForm()
    {
        $usuario = $this->userModel->find(session()->get('usuario_id'));
        return view('editar_perfil', ['usuario' => $usuario]);
    }

    // Actualizar datos del usuario
    public function update()
    {
        $usuario_id = session()->get('usuario_id');
        $data = [
            'name' => $this->request->getPost('name'),
            'Email' => $this->request->getPost('Email'),
        ];

        $newPassword = $this->request->getPost('password');
        if (!empty($newPassword)) {
            $data['Password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $this->userModel->update($usuario_id, $data);

        return redirect()->to('profile')->with('success', 'Perfil actualizado correctamente.');
    }

    // Cambiar imagen
    public function changeImage()
    {
        $usuario_id = session()->get('usuario_id');
        $file = $this->request->getFile('imagen');

        if ($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . '../public/uploads/profile_images/', $newName);

            // Actualizar usuario
            $usuario = $this->userModel->find($usuario_id);
            if ($usuario['imagen'] && $usuario['imagen'] != 'default.png') {
                @unlink(WRITEPATH . "../public/uploads/profile_images/" . $usuario['imagen']);
            }

            $this->userModel->update($usuario_id, ['imagen' => $newName]);
            return redirect()->back()->with('success', 'Imagen actualizada correctamente.');
        }

        return redirect()->back()->with('error', 'Error al subir la imagen.');
    }

    // Eliminar imagen
    public function deleteImage()
    {
        $usuario_id = session()->get('usuario_id');
        $usuario = $this->userModel->find($usuario_id);

        if ($usuario['imagen'] && $usuario['imagen'] != 'default.png') {
            @unlink(WRITEPATH . "../public/uploads/profile_images/" . $usuario['imagen']);
            $this->userModel->update($usuario_id, ['imagen' => 'default.png']);
        }

        return redirect()->back()->with('success', 'Imagen eliminada correctamente.');
    }
}
