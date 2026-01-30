<?php
ob_start();
?>

<!-- Page Title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Dashboard</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="/">VecView</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Welcome Card -->
<div class="row">
    <div class="col-12">
        <div class="card bg-primary">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <img src="<?= $user['avatar'] ?? '/assets/images/users/avatar-1.jpg' ?>" alt="" class="avatar-lg rounded-circle">
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h4 class="text-white mb-1">Olá, <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?>!</h4>
                        <p class="text-white-75 mb-0">Bem-vindo ao sistema de gerenciamento de EPIs.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total de Solicitações</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><?= $stats['total'] ?? 0 ?></h4>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-primary-subtle rounded fs-3">
                            <i class="bx bx-file text-primary"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Pendentes</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><?= $stats['pendentes'] ?? 0 ?></h4>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-warning-subtle rounded fs-3">
                            <i class="bx bx-time text-warning"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Aprovadas</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><?= $stats['aprovadas'] ?? 0 ?></h4>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-success-subtle rounded fs-3">
                            <i class="bx bx-check-circle text-success"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Entregues</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><?= $stats['entregues'] ?? 0 ?></h4>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-info-subtle rounded fs-3">
                            <i class="bx bx-package text-info"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Ações Rápidas</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <a href="/epi/create" class="btn btn-primary w-100 py-3">
                            <i class="ri-add-circle-line fs-24 d-block mb-1"></i>
                            Solicitar EPI
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="/epi" class="btn btn-secondary w-100 py-3">
                            <i class="ri-file-list-3-line fs-24 d-block mb-1"></i>
                            Minhas Solicitações
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Minhas Solicitações Recentes</h5>
            </div>
            <div class="card-body">
                <?php if (empty($myRequests)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="ri-inbox-line fs-48"></i>
                        <p class="mt-2">Nenhuma solicitação encontrada</p>
                        <a href="/epi/create" class="btn btn-primary btn-sm">Criar primeira solicitação</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <tbody>
                                <?php foreach ($myRequests as $request): ?>
                                    <tr>
                                        <td>
                                            <a href="/epi/<?= $request['id'] ?>" class="fw-medium">#<?= $request['id'] ?></a>
                                        </td>
                                        <td><?= $request['items_count'] ?> item(s)</td>
                                        <td>
                                            <?php
                                            $statusColors = [
                                                'pendente' => 'warning',
                                                'aprovada' => 'success',
                                                'rejeitada' => 'danger',
                                                'entregue' => 'info',
                                            ];
                                            $statusLabels = [
                                                'pendente' => 'Pendente',
                                                'aprovada' => 'Aprovada',
                                                'rejeitada' => 'Rejeitada',
                                                'entregue' => 'Entregue',
                                            ];
                                            ?>
                                            <span class="badge bg-<?= $statusColors[$request['status']] ?>-subtle text-<?= $statusColors[$request['status']] ?>">
                                                <?= $statusLabels[$request['status']] ?>
                                            </span>
                                        </td>
                                        <td class="text-muted"><?= date('d/m/Y', strtotime($request['created_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($pendingRequests)): ?>
<!-- Admin: Pending Requests -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h5 class="card-title mb-0 flex-grow-1">Solicitações Aguardando Aprovação</h5>
                <a href="/epi/pending" class="btn btn-soft-primary btn-sm">Ver todas</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Solicitante</th>
                                <th>Itens</th>
                                <th>Data</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($pendingRequests, 0, 5) as $request): ?>
                                <tr>
                                    <td><a href="/epi/<?= $request['id'] ?>">#<?= $request['id'] ?></a></td>
                                    <td><?= htmlspecialchars($request['user_name']) ?></td>
                                    <td><?= $request['items_count'] ?> item(s)</td>
                                    <td><?= date('d/m/Y H:i', strtotime($request['created_at'])) ?></td>
                                    <td>
                                        <a href="/epi/<?= $request['id'] ?>" class="btn btn-soft-primary btn-sm">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
