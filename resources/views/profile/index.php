<?php
ob_start();
?>

<!-- Page Title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Meu Perfil</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                    <li class="breadcrumb-item active">Perfil</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <!-- Profile Card -->
        <div class="card">
            <div class="card-body text-center">
                <div class="position-relative d-inline-block">
                    <img src="<?= $profile['avatar'] ?? '/assets/images/users/avatar-1.jpg' ?>"
                         alt="" class="avatar-xl rounded-circle img-thumbnail">
                </div>
                <h5 class="mt-4 mb-1"><?= htmlspecialchars($profile['name']) ?></h5>
                <p class="text-muted"><?= ucfirst($profile['role'] ?? 'Funcionário') ?></p>

                <div class="hstack gap-2 justify-content-center">
                    <a href="/profile/edit" class="btn btn-soft-primary">
                        <i class="ri-edit-line me-1"></i> Editar
                    </a>
                    <a href="/profile/password" class="btn btn-soft-secondary">
                        <i class="ri-lock-line me-1"></i> Alterar Senha
                    </a>
                </div>
            </div>
        </div>

        <!-- Info Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informações</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr>
                                <th class="ps-0" scope="row">Nome:</th>
                                <td class="text-muted"><?= htmlspecialchars($profile['name']) ?></td>
                            </tr>
                            <tr>
                                <th class="ps-0" scope="row">E-mail:</th>
                                <td class="text-muted"><?= htmlspecialchars($profile['email']) ?></td>
                            </tr>
                            <tr>
                                <th class="ps-0" scope="row">Departamento:</th>
                                <td class="text-muted"><?= htmlspecialchars($profile['department'] ?? '-') ?></td>
                            </tr>
                            <tr>
                                <th class="ps-0" scope="row">Telefone:</th>
                                <td class="text-muted"><?= htmlspecialchars($profile['phone'] ?? '-') ?></td>
                            </tr>
                            <tr>
                                <th class="ps-0" scope="row">Cargo:</th>
                                <td class="text-muted"><?= ucfirst($profile['role'] ?? 'employee') ?></td>
                            </tr>
                            <tr>
                                <th class="ps-0" scope="row">Desde:</th>
                                <td class="text-muted"><?= date('d/m/Y', strtotime($profile['created_at'])) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Settings Menu -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Configurações</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <a href="/notifications" class="list-group-item list-group-item-action d-flex align-items-center">
                        <div class="avatar-xs me-3">
                            <span class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                <i class="ri-notification-3-line"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0">Notificações</h6>
                            <small class="text-muted">Gerenciar alertas e avisos</small>
                        </div>
                        <i class="ri-arrow-right-s-line fs-20 text-muted"></i>
                    </a>

                    <a href="/profile/password" class="list-group-item list-group-item-action d-flex align-items-center">
                        <div class="avatar-xs me-3">
                            <span class="avatar-title bg-warning-subtle text-warning rounded-circle">
                                <i class="ri-lock-2-line"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0">Segurança</h6>
                            <small class="text-muted">Senha e autenticação</small>
                        </div>
                        <i class="ri-arrow-right-s-line fs-20 text-muted"></i>
                    </a>

                    <a href="/profile/edit" class="list-group-item list-group-item-action d-flex align-items-center">
                        <div class="avatar-xs me-3">
                            <span class="avatar-title bg-success-subtle text-success rounded-circle">
                                <i class="ri-user-settings-line"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0">Dados Pessoais</h6>
                            <small class="text-muted">Editar informações do perfil</small>
                        </div>
                        <i class="ri-arrow-right-s-line fs-20 text-muted"></i>
                    </a>

                    <a href="/logout" class="list-group-item list-group-item-action d-flex align-items-center text-danger">
                        <div class="avatar-xs me-3">
                            <span class="avatar-title bg-danger-subtle text-danger rounded-circle">
                                <i class="ri-logout-box-line"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-danger">Sair</h6>
                            <small class="text-muted">Encerrar sessão</small>
                        </div>
                        <i class="ri-arrow-right-s-line fs-20 text-muted"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- App Info -->
        <div class="card">
            <div class="card-body text-center">
                <p class="text-muted mb-0">
                    VecView EPI System v1.0.0
                </p>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
