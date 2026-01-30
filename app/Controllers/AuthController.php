<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if ($this->isAuthenticated()) {
            $this->redirect('/');
        }

        $this->view('auth.login', [
            'title' => 'Login',
            'flash' => $this->getFlash(),
            'old' => $_SESSION['old'] ?? [],
        ]);
        $this->clearOld();
    }

    public function login(): void
    {
        $email = trim($this->input('email', ''));
        $password = $this->input('password', '');

        $errors = [];

        if (empty($email)) {
            $errors['email'] = 'O e-mail é obrigatório';
        }

        if (empty($password)) {
            $errors['password'] = 'A senha é obrigatória';
        }

        if (!empty($errors)) {
            $this->setOld(['email' => $email]);
            $_SESSION['errors'] = $errors;
            $this->flash('danger', 'Por favor, corrija os erros abaixo.');
            $this->redirect('/login');
            return;
        }

        $user = User::authenticate($email, $password);

        if ($user) {
            $_SESSION['user'] = $user;
            $this->flash('success', 'Bem-vindo, ' . $user['name'] . '!');
            $this->redirect('/');
        } else {
            $this->setOld(['email' => $email]);
            $this->flash('danger', 'E-mail ou senha incorretos.');
            $this->redirect('/login');
        }
    }

    public function logout(): void
    {
        session_destroy();
        session_start();
        $this->flash('success', 'Você foi desconectado com sucesso.');
        $this->redirect('/login');
    }

    public function showRegister(): void
    {
        if ($this->isAuthenticated()) {
            $this->redirect('/');
        }

        $this->view('auth.register', [
            'title' => 'Cadastro',
            'flash' => $this->getFlash(),
            'old' => $_SESSION['old'] ?? [],
            'errors' => $_SESSION['errors'] ?? [],
        ]);
        $this->clearOld();
        unset($_SESSION['errors']);
    }

    public function register(): void
    {
        $data = [
            'name' => trim($this->input('name', '')),
            'email' => trim($this->input('email', '')),
            'password' => $this->input('password', ''),
            'password_confirmation' => $this->input('password_confirmation', ''),
            'department' => trim($this->input('department', '')),
        ];

        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'O nome é obrigatório';
        }

        if (empty($data['email'])) {
            $errors['email'] = 'O e-mail é obrigatório';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'E-mail inválido';
        } elseif (User::findByEmail($data['email'])) {
            $errors['email'] = 'Este e-mail já está em uso';
        }

        if (empty($data['password'])) {
            $errors['password'] = 'A senha é obrigatória';
        } elseif (strlen($data['password']) < 6) {
            $errors['password'] = 'A senha deve ter pelo menos 6 caracteres';
        }

        if ($data['password'] !== $data['password_confirmation']) {
            $errors['password_confirmation'] = 'As senhas não conferem';
        }

        if (!empty($errors)) {
            $this->setOld($data);
            $_SESSION['errors'] = $errors;
            $this->flash('danger', 'Por favor, corrija os erros abaixo.');
            $this->redirect('/register');
            return;
        }

        unset($data['password_confirmation']);

        User::createUser($data);

        $this->flash('success', 'Conta criada com sucesso! Faça login para continuar.');
        $this->redirect('/login');
    }
}
