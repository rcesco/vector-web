<?php
ob_start();
?>

<!-- Page Title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Todas as Solicitações</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                    <li class="breadcrumb-item active">Todas as Solicitações</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row">
    <div class="col-xl-2 col-md-4">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-uppercase fw-medium text-muted mb-0">Total</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold mb-4"><?= $stats['total'] ?? 0 ?></h4>
                        <a href="/epi/all" class="text-decoration-underline text-muted">Ver todas</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-primary-subtle rounded fs-3">
                            <i class="ri-file-list-3-line text-primary"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-md-4">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-uppercase fw-medium text-muted mb-0">Pendentes</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold mb-4"><?= $stats['pendentes'] ?? 0 ?></h4>
                        <a href="/epi/all?status=pendente" class="text-decoration-underline text-warning">Filtrar</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-warning-subtle rounded fs-3">
                            <i class="ri-time-line text-warning"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-md-4">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-uppercase fw-medium text-muted mb-0">Aprovadas</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold mb-4"><?= $stats['aprovadas'] ?? 0 ?></h4>
                        <a href="/epi/all?status=aprovada" class="text-decoration-underline text-info">Filtrar</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-info-subtle rounded fs-3">
                            <i class="ri-check-line text-info"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-md-4">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-uppercase fw-medium text-muted mb-0">Entregues</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold mb-4"><?= $stats['entregues'] ?? 0 ?></h4>
                        <a href="/epi/all?status=entregue" class="text-decoration-underline text-success">Filtrar</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-success-subtle rounded fs-3">
                            <i class="ri-check-double-line text-success"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-md-4">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-uppercase fw-medium text-muted mb-0">Rejeitadas</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold mb-4"><?= $stats['rejeitadas'] ?? 0 ?></h4>
                        <a href="/epi/all?status=rejeitada" class="text-decoration-underline text-danger">Filtrar</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-danger-subtle rounded fs-3">
                            <i class="ri-close-line text-danger"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-md-4">
        <div class="card card-animate bg-primary">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-uppercase fw-medium text-white-50 mb-0">Fichas de EPI</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold mb-4 text-white"><?= count($users) ?></h4>
                        <span class="text-white-50">usuários</span>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-white-subtle rounded fs-3">
                            <i class="ri-printer-line text-white"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- User Cards Section -->
    <div class="col-xl-3">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="ri-printer-line me-2"></i>Imprimir Ficha de EPI</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">Selecione um usuário para imprimir a ficha completa de EPIs:</p>
                <div class="list-group">
                    <?php foreach ($users as $u): ?>
                        <a href="/epi/user/<?= $u['id'] ?>/card" class="list-group-item list-group-item-action d-flex align-items-center">
                            <div class="avatar-xs me-2">
                                <span class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                    <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0"><?= htmlspecialchars($u['name']) ?></h6>
                                <small class="text-muted"><?= htmlspecialchars($u['department'] ?? '-') ?></small>
                            </div>
                            <i class="ri-arrow-right-s-line"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="col-xl-9">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h5 class="card-title mb-0 flex-grow-1">
                    Solicitações
                    <?php if ($currentStatus): ?>
                        <span class="badge bg-secondary ms-2"><?= ucfirst($currentStatus) ?></span>
                    <?php endif; ?>
                </h5>
                <?php if ($currentStatus): ?>
                    <a href="/epi/all" class="btn btn-sm btn-soft-secondary">
                        <i class="ri-close-line me-1"></i>Limpar filtro
                    </a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (empty($requests)): ?>
                    <div class="text-center py-5">
                        <lord-icon src="https://cdn.lordicon.com/msoeawqm.json"
                            trigger="loop" colors="primary:#405189,secondary:#0ab39c"
                            style="width:75px;height:75px">
                        </lord-icon>
                        <h5 class="mt-4">Nenhuma solicitação encontrada!</h5>
                        <p class="text-muted">Não há solicitações com este filtro.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle table-nowrap">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Solicitante</th>
                                    <th>Itens</th>
                                    <th>Status</th>
                                    <th>Data</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($requests as $request): ?>
                                    <tr>
                                        <td><a href="/epi/<?= $request['id'] ?>" class="fw-medium">#<?= $request['id'] ?></a></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-xs me-2">
                                                    <span class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                                        <?= strtoupper(substr($request['user_name'], 0, 1)) ?>
                                                    </span>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0"><?= htmlspecialchars($request['user_name']) ?></h6>
                                                    <small class="text-muted"><?= htmlspecialchars($request['department'] ?? '-') ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php foreach ($request['items'] as $item): ?>
                                                <span class="badge bg-secondary-subtle text-secondary me-1">
                                                    <?= htmlspecialchars($item['epi_name']) ?> (<?= $item['quantity'] ?>x)
                                                </span>
                                            <?php endforeach; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $statusColors = [
                                                'pendente' => 'warning',
                                                'aprovada' => 'info',
                                                'rejeitada' => 'danger',
                                                'entregue' => 'success',
                                            ];
                                            $color = $statusColors[$request['status']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?= $color ?>-subtle text-<?= $color ?>">
                                                <?= ucfirst($request['status']) ?>
                                            </span>
                                        </td>
                                        <td><?= date('d/m/Y H:i', strtotime($request['created_at'])) ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="/epi/<?= $request['id'] ?>" class="btn btn-sm btn-soft-primary" title="Ver detalhes">
                                                    <i class="ri-eye-line"></i>
                                                </a>
                                                <?php if ($request['status'] === 'entregue'): ?>
                                                    <a href="/epi/<?= $request['id'] ?>/certificate" class="btn btn-sm btn-soft-success" title="Certificado">
                                                        <i class="ri-file-text-line"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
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

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
