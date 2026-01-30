<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\EpiRequest;
use App\Models\EpiRequestItem;
use App\Models\EpiType;
use App\Models\EpiConfirmation;
use App\Models\Notification;
use App\Models\User;

class EpiController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $user = $this->user();

        $pending = EpiRequest::getUserPendingRequests($user['id']);
        $approved = EpiRequest::getUserApprovedRequests($user['id']);

        // Buscar itens para cada solicitação
        foreach ($pending as &$request) {
            $request['items'] = EpiRequestItem::getByRequest($request['id']);
        }
        foreach ($approved as &$request) {
            $request['items'] = EpiRequestItem::getByRequest($request['id']);
            $request['has_confirmation'] = EpiConfirmation::hasConfirmation($request['id']);
        }

        $this->view('epi.index', [
            'title' => 'Minhas Solicitações',
            'user' => $user,
            'pending' => $pending,
            'approved' => $approved,
            'flash' => $this->getFlash(),
            'unreadCount' => Notification::countUnread($user['id']),
        ]);
    }

    public function create(): void
    {
        $this->requireAuth();

        $user = $this->user();
        $epiTypes = EpiType::getActive();

        $this->view('epi.create', [
            'title' => 'Nova Solicitação de EPI',
            'user' => $user,
            'epiTypes' => $epiTypes,
            'old' => $_SESSION['old'] ?? [],
            'errors' => $_SESSION['errors'] ?? [],
            'flash' => $this->getFlash(),
            'unreadCount' => Notification::countUnread($user['id']),
        ]);

        $this->clearOld();
        unset($_SESSION['errors']);
    }

    public function store(): void
    {
        $this->requireAuth();

        $user = $this->user();

        $reason = trim($this->input('reason', ''));
        $epiNames = $_POST['epi_name'] ?? [];
        $quantities = $_POST['quantity'] ?? [];
        $epiTypeIds = $_POST['epi_type_id'] ?? [];

        $errors = [];

        if (empty($reason)) {
            $errors['reason'] = 'O motivo é obrigatório';
        }

        if (empty($epiNames) || !is_array($epiNames)) {
            $errors['items'] = 'Adicione pelo menos um item';
        } else {
            foreach ($epiNames as $i => $name) {
                if (empty(trim($name))) {
                    $errors["epi_name_{$i}"] = 'Nome do EPI é obrigatório';
                }
                if (empty($quantities[$i]) || !is_numeric($quantities[$i]) || $quantities[$i] < 1) {
                    $errors["quantity_{$i}"] = 'Quantidade inválida';
                }
            }
        }

        if (!empty($errors)) {
            $this->setOld($_POST);
            $_SESSION['errors'] = $errors;
            $this->flash('danger', 'Por favor, corrija os erros abaixo.');
            $this->redirect('/epi/create');
            return;
        }

        // Criar solicitação
        $requestId = EpiRequest::create([
            'user_id' => $user['id'],
            'reason' => $reason,
            'status' => 'pendente',
        ]);

        // Criar itens
        $items = [];
        foreach ($epiNames as $i => $name) {
            $items[] = [
                'epi_name' => trim($name),
                'quantity' => (int) $quantities[$i],
                'epi_type_id' => !empty($epiTypeIds[$i]) ? (int) $epiTypeIds[$i] : null,
            ];
        }
        EpiRequestItem::createMany($requestId, $items);

        // Notificar
        Notification::notify(
            $user['id'],
            'Solicitação Criada',
            "Sua solicitação de EPI #{$requestId} foi criada e está em análise.",
            'info',
            "/epi/{$requestId}"
        );

        $this->flash('success', 'Solicitação criada com sucesso!');
        $this->redirect('/epi');
    }

    public function show(string $id): void
    {
        $this->requireAuth();

        $user = $this->user();
        $request = EpiRequest::getWithDetails((int) $id);

        if (!$request) {
            $this->flash('danger', 'Solicitação não encontrada.');
            $this->redirect('/epi');
            return;
        }

        // Verificar permissão
        if ($request['user_id'] !== $user['id'] && !in_array($user['role'], ['admin', 'supervisor'])) {
            $this->flash('danger', 'Você não tem permissão para ver esta solicitação.');
            $this->redirect('/epi');
            return;
        }

        $confirmation = EpiConfirmation::getByRequest((int) $id);

        $this->view('epi.show', [
            'title' => "Solicitação #{$id}",
            'user' => $user,
            'request' => $request,
            'confirmation' => $confirmation,
            'flash' => $this->getFlash(),
            'unreadCount' => Notification::countUnread($user['id']),
        ]);
    }

    public function signature(string $id): void
    {
        $this->requireAuth();

        $user = $this->user();
        $request = EpiRequest::getWithDetails((int) $id);

        if (!$request) {
            $this->flash('danger', 'Solicitação não encontrada.');
            $this->redirect('/epi');
            return;
        }

        if ($request['user_id'] !== $user['id']) {
            $this->flash('danger', 'Você não tem permissão para confirmar esta solicitação.');
            $this->redirect('/epi');
            return;
        }

        if ($request['status'] !== 'aprovada') {
            $this->flash('danger', 'Esta solicitação ainda não foi aprovada.');
            $this->redirect('/epi');
            return;
        }

        if (EpiConfirmation::hasConfirmation((int) $id)) {
            $this->flash('info', 'Esta solicitação já foi confirmada.');
            $this->redirect("/epi/{$id}");
            return;
        }

        $this->view('epi.signature', [
            'title' => 'Confirmar Recebimento',
            'user' => $user,
            'request' => $request,
            'flash' => $this->getFlash(),
            'unreadCount' => Notification::countUnread($user['id']),
        ]);
    }

    public function confirm(string $id): void
    {
        $this->requireAuth();

        $user = $this->user();
        $request = EpiRequest::find((int) $id);

        if (!$request || $request['user_id'] !== $user['id'] || $request['status'] !== 'aprovada') {
            $this->json(['success' => false, 'message' => 'Solicitação inválida'], 400);
            return;
        }

        if (EpiConfirmation::hasConfirmation((int) $id)) {
            $this->json(['success' => false, 'message' => 'Já confirmado'], 400);
            return;
        }

        $signature = $this->input('signature');
        $selfie = $this->input('selfie');
        $faceDetected = $this->input('face_detected') === 'true';

        if (empty($signature) || empty($selfie)) {
            $this->json(['success' => false, 'message' => 'Assinatura e foto são obrigatórias'], 400);
            return;
        }

        // Salvar foto
        $selfieData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $selfie));
        $selfiePath = 'uploads/selfies/' . uniqid('selfie_') . '.jpg';
        $fullPath = __DIR__ . '/../../public/' . $selfiePath;

        if (!is_dir(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }

        file_put_contents($fullPath, $selfieData);

        // Criar confirmação
        EpiConfirmation::createConfirmation([
            'request_id' => (int) $id,
            'user_id' => $user['id'],
            'signature_image' => $signature,
            'selfie_image' => $selfiePath,
            'face_detected' => $faceDetected,
        ]);

        // Atualizar status
        EpiRequest::markAsDelivered((int) $id);

        // Notificar
        Notification::notify(
            $user['id'],
            'Recebimento Confirmado',
            "Você confirmou o recebimento dos EPIs da solicitação #{$id}.",
            'success',
            "/epi/{$id}"
        );

        $this->json(['success' => true, 'message' => 'Confirmação realizada com sucesso!']);
    }

    // Admin/Supervisor methods
    public function pending(): void
    {
        $this->requireAuth();

        $user = $this->user();

        if (!in_array($user['role'], ['admin', 'supervisor'])) {
            $this->flash('danger', 'Acesso não autorizado.');
            $this->redirect('/');
            return;
        }

        $requests = EpiRequest::getPending();

        foreach ($requests as &$request) {
            $request['items'] = EpiRequestItem::getByRequest($request['id']);
        }

        $this->view('epi.pending', [
            'title' => 'Solicitações Pendentes',
            'user' => $user,
            'requests' => $requests,
            'flash' => $this->getFlash(),
            'unreadCount' => Notification::countUnread($user['id']),
        ]);
    }

    public function approve(string $id): void
    {
        $this->requireAuth();

        $user = $this->user();

        if (!in_array($user['role'], ['admin', 'supervisor'])) {
            $this->json(['success' => false, 'message' => 'Não autorizado'], 403);
            return;
        }

        $request = EpiRequest::find((int) $id);

        if (!$request || $request['status'] !== 'pendente') {
            $this->json(['success' => false, 'message' => 'Solicitação inválida'], 400);
            return;
        }

        EpiRequest::approve((int) $id, $user['id']);

        Notification::notify(
            $request['user_id'],
            'Solicitação Aprovada',
            "Sua solicitação de EPI #{$id} foi aprovada. Retire os equipamentos no almoxarifado.",
            'success',
            "/epi/{$id}"
        );

        $this->json(['success' => true, 'message' => 'Solicitação aprovada com sucesso!']);
    }

    public function reject(string $id): void
    {
        $this->requireAuth();

        $user = $this->user();

        if (!in_array($user['role'], ['admin', 'supervisor'])) {
            $this->json(['success' => false, 'message' => 'Não autorizado'], 403);
            return;
        }

        $request = EpiRequest::find((int) $id);
        $reason = $this->input('reason', 'Motivo não informado');

        if (!$request || $request['status'] !== 'pendente') {
            $this->json(['success' => false, 'message' => 'Solicitação inválida'], 400);
            return;
        }

        EpiRequest::reject((int) $id, $user['id'], $reason);

        Notification::notify(
            $request['user_id'],
            'Solicitação Rejeitada',
            "Sua solicitação de EPI #{$id} foi rejeitada. Motivo: {$reason}",
            'danger',
            "/epi/{$id}"
        );

        $this->json(['success' => true, 'message' => 'Solicitação rejeitada.']);
    }

    public function all(): void
    {
        $this->requireAuth();

        $user = $this->user();

        if (!in_array($user['role'], ['admin', 'supervisor'])) {
            $this->flash('danger', 'Acesso não autorizado.');
            $this->redirect('/');
            return;
        }

        $status = $_GET['status'] ?? null;
        $requests = EpiRequest::getAll($status);

        foreach ($requests as &$request) {
            $request['items'] = EpiRequestItem::getByRequest($request['id']);
        }

        $stats = EpiRequest::getStats();
        $users = User::getActiveUsers();

        $this->view('epi.all', [
            'title' => 'Todas as Solicitações',
            'user' => $user,
            'requests' => $requests,
            'stats' => $stats,
            'users' => $users,
            'currentStatus' => $status,
            'flash' => $this->getFlash(),
            'unreadCount' => Notification::countUnread($user['id']),
        ]);
    }

    public function userCard(string $userId): void
    {
        $this->requireAuth();

        $currentUser = $this->user();

        if (!in_array($currentUser['role'], ['admin', 'supervisor'])) {
            $this->flash('danger', 'Acesso não autorizado.');
            $this->redirect('/');
            return;
        }

        $targetUser = User::find((int) $userId);

        if (!$targetUser) {
            $this->flash('danger', 'Usuário não encontrado.');
            $this->redirect('/epi/all');
            return;
        }

        $requests = EpiRequest::getByUserWithConfirmations((int) $userId);

        $this->view('epi.user-card', [
            'title' => 'Ficha de EPI - ' . $targetUser['name'],
            'user' => $currentUser,
            'targetUser' => $targetUser,
            'requests' => $requests,
            'flash' => $this->getFlash(),
            'unreadCount' => Notification::countUnread($currentUser['id']),
        ]);
    }

    public function certificate(string $id): void
    {
        $this->requireAuth();

        $user = $this->user();
        $request = EpiRequest::getWithDetails((int) $id);

        if (!$request) {
            $this->flash('danger', 'Solicitação não encontrada.');
            $this->redirect('/epi');
            return;
        }

        if ($request['user_id'] !== $user['id'] && !in_array($user['role'], ['admin', 'supervisor'])) {
            $this->flash('danger', 'Você não tem permissão para ver este certificado.');
            $this->redirect('/epi');
            return;
        }

        $confirmation = EpiConfirmation::getByRequest((int) $id);

        if (!$confirmation) {
            $this->flash('danger', 'Esta solicitação ainda não foi confirmada.');
            $this->redirect("/epi/{$id}");
            return;
        }

        $targetUser = User::find($request['user_id']);

        $this->view('epi.certificate', [
            'title' => 'Certificado de Entrega #' . $id,
            'user' => $user,
            'request' => $request,
            'confirmation' => $confirmation,
            'targetUser' => $targetUser,
            'flash' => $this->getFlash(),
            'unreadCount' => Notification::countUnread($user['id']),
        ]);
    }
}
