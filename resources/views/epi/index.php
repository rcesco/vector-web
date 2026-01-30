<?php
ob_start();
?>

<!-- Page Title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Minhas Solicitações</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                    <li class="breadcrumb-item active">Solicitações</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-end mb-3">
            <a href="/epi/create" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Nova Solicitação
            </a>
        </div>
    </div>
</div>

<!-- Pending Requests -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-time-line text-warning me-2"></i>
                    Pendentes
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($pending)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="ri-inbox-line fs-48"></i>
                        <p class="mt-2">Nenhuma solicitação pendente</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($pending as $request): ?>
                            <div class="col-lg-6 col-xl-4">
                                <div class="card border shadow-none">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-0">Solicitação #<?= $request['id'] ?></h6>
                                            </div>
                                            <span class="badge bg-warning-subtle text-warning">Pendente</span>
                                        </div>

                                        <div class="mb-3">
                                            <?php foreach ($request['items'] as $item): ?>
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="ri-shield-check-line text-primary me-2"></i>
                                                    <span><?= htmlspecialchars($item['epi_name']) ?></span>
                                                    <span class="badge bg-secondary ms-auto"><?= $item['quantity'] ?>x</span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <div class="d-flex align-items-center text-muted">
                                            <i class="ri-calendar-line me-1"></i>
                                            <small><?= date('d/m/Y H:i', strtotime($request['created_at'])) ?></small>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-transparent">
                                        <a href="/epi/<?= $request['id'] ?>" class="btn btn-soft-primary btn-sm w-100">
                                            Ver Detalhes
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Approved Requests -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-check-double-line text-success me-2"></i>
                    Aprovadas
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($approved)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="ri-inbox-line fs-48"></i>
                        <p class="mt-2">Nenhuma solicitação aprovada</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($approved as $request): ?>
                            <div class="col-lg-6 col-xl-4">
                                <div class="card border shadow-none">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-0">Solicitação #<?= $request['id'] ?></h6>
                                            </div>
                                            <span class="badge bg-success-subtle text-success">Aprovada</span>
                                        </div>

                                        <div class="mb-3">
                                            <?php foreach ($request['items'] as $item): ?>
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="ri-shield-check-line text-primary me-2"></i>
                                                    <span><?= htmlspecialchars($item['epi_name']) ?></span>
                                                    <span class="badge bg-secondary ms-auto"><?= $item['quantity'] ?>x</span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <div class="d-flex align-items-center text-muted">
                                            <i class="ri-calendar-line me-1"></i>
                                            <small><?= date('d/m/Y H:i', strtotime($request['created_at'])) ?></small>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-transparent">
                                        <?php if ($request['has_confirmation']): ?>
                                            <a href="/epi/<?= $request['id'] ?>" class="btn btn-soft-info btn-sm w-100">
                                                <i class="ri-check-line me-1"></i> Confirmado
                                            </a>
                                        <?php else: ?>
                                            <a href="/epi/<?= $request['id'] ?>/signature" class="btn btn-success btn-sm w-100">
                                                <i class="ri-pencil-line me-1"></i> Assinar e Confirmar
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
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
