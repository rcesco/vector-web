<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Notification;

class ProfileController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $user = $this->user();
        $fullUser = User::find($user['id']);
        unset($fullUser['password']);

        $this->view('profile.index', [
            'title' => 'Meu Perfil',
            'user' => $user,
            'profile' => $fullUser,
            'flash' => $this->getFlash(),
            'unreadCount' => Notification::countUnread($user['id']),
        ]);
    }

    public function edit(): void
    {
        $this->requireAuth();

        $user = $this->user();
        $fullUser = User::find($user['id']);
        unset($fullUser['password']);

        $this->view('profile.edit', [
            'title' => 'Editar Perfil',
            'user' => $user,
            'profile' => $fullUser,
            'old' => $_SESSION['old'] ?? $fullUser,
            'errors' => $_SESSION['errors'] ?? [],
            'flash' => $this->getFlash(),
            'unreadCount' => Notification::countUnread($user['id']),
        ]);

        $this->clearOld();
        unset($_SESSION['errors']);
    }

    public function update(): void
    {
        $this->requireAuth();

        $user = $this->user();

        $data = [
            'name' => trim($this->input('name', '')),
            'email' => trim($this->input('email', '')),
            'department' => trim($this->input('department', '')),
            'phone' => trim($this->input('phone', '')),
        ];

        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'O nome é obrigatório';
        }

        if (empty($data['email'])) {
            $errors['email'] = 'O e-mail é obrigatório';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'E-mail inválido';
        } else {
            $existingUser = User::findByEmail($data['email']);
            if ($existingUser && $existingUser['id'] !== $user['id']) {
                $errors['email'] = 'Este e-mail já está em uso';
            }
        }

        if (!empty($errors)) {
            $this->setOld($data);
            $_SESSION['errors'] = $errors;
            $this->flash('danger', 'Por favor, corrija os erros abaixo.');
            $this->redirect('/profile/edit');
            return;
        }

        User::update($user['id'], $data);

        // Atualizar sessão
        $_SESSION['user']['name'] = $data['name'];
        $_SESSION['user']['email'] = $data['email'];

        $this->flash('success', 'Perfil atualizado com sucesso!');
        $this->redirect('/profile');
    }

    public function password(): void
    {
        $this->requireAuth();

        $user = $this->user();

        $this->view('profile.password', [
            'title' => 'Alterar Senha',
            'user' => $user,
            'errors' => $_SESSION['errors'] ?? [],
            'flash' => $this->getFlash(),
            'unreadCount' => Notification::countUnread($user['id']),
        ]);

        unset($_SESSION['errors']);
    }

    public function updatePassword(): void
    {
        $this->requireAuth();

        $user = $this->user();
        $fullUser = User::find($user['id']);

        $currentPassword = $this->input('current_password', '');
        $newPassword = $this->input('new_password', '');
        $confirmPassword = $this->input('confirm_password', '');

        $errors = [];

        if (empty($currentPassword)) {
            $errors['current_password'] = 'A senha atual é obrigatória';
        } elseif (!password_verify($currentPassword, $fullUser['password'])) {
            $errors['current_password'] = 'Senha atual incorreta';
        }

        if (empty($newPassword)) {
            $errors['new_password'] = 'A nova senha é obrigatória';
        } elseif (strlen($newPassword) < 6) {
            $errors['new_password'] = 'A nova senha deve ter pelo menos 6 caracteres';
        }

        if ($newPassword !== $confirmPassword) {
            $errors['confirm_password'] = 'As senhas não conferem';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $this->flash('danger', 'Por favor, corrija os erros abaixo.');
            $this->redirect('/profile/password');
            return;
        }

        User::updatePassword($user['id'], $newPassword);

        $this->flash('success', 'Senha alterada com sucesso!');
        $this->redirect('/profile');
    }
}
