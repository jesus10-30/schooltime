<?php

use CodeIgniter\Router\RouteCollection;

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(true);
$routes->set404Override();
$routes->setAutoRoute(true);

// Home
$routes->get('/', 'Home::index');
$routes->get('home', 'Home::index');

// Login
$routes->get('login', 'Login::index'); 
$routes->post('login/postProcesar', 'Login::postProcesar'); 
$routes->get('logout', 'Login::logout'); 

// Registro
$routes->get('registro', 'Registro::index');     
$routes->post('registro/registrar', 'Registro::registrar'); 

// Profile
$routes->get('profile', 'Profile::index'); // Perfil principal
$routes->get('profile/editar-perfil', 'Profile::editarPerfil'); // Confirmar contraseña
$routes->post('profile/editar-auth', 'Profile::postEditarAuth'); // Verificar contraseña
$routes->get('profile/editar-perfil-form', 'Profile::editarPerfilForm'); // Formulario edición
$routes->post('profile/update', 'Profile::update'); 
$routes->post('profile/change-image', 'Profile::changeImage');
$routes->post('profile/delete-image', 'Profile::deleteImage');
