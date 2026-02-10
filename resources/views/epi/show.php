<?php
ob_start();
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

<!-- Page Title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Solicitação #<?= $request['id'] ?></h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/epi">Solicitações</a></li>
                    <li class="breadcrumb-item active">#<?= $request['id'] ?></li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Request Info -->
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h5 class="card-title mb-0 flex-grow-1">Detalhes da Solicitação</h5>
                <span class="badge bg-<?= $statusColors[$request['status']] ?>-subtle text-<?= $statusColors[$request['status']] ?> fs-12">
                    <?= $statusLabels[$request['status']] ?>
                </span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Equipamento</th>
                                <th class="text-center">Quantidade</th>
                                <th>Categoria</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($request['items'] as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-xs me-3">
                                                <span class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                                    <i class="ri-shield-check-line"></i>
                                                </span>
                                            </div>
                                            <span class="fw-medium"><?= htmlspecialchars($item['epi_name']) ?></span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary"><?= $item['quantity'] ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($item['category'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <hr>

                <div class="mb-3">
                    <h6>Motivo da Solicitação:</h6>
                    <p class="text-muted mb-0"><?= nl2br(htmlspecialchars($request['reason'])) ?></p>
                </div>

                <?php if ($request['status'] === 'rejeitada' && $request['rejection_reason']): ?>
                    <div class="alert alert-danger mb-0">
                        <h6 class="alert-heading"><i class="ri-error-warning-line me-2"></i>Motivo da Rejeição:</h6>
                        <p class="mb-0"><?= nl2br(htmlspecialchars($request['rejection_reason'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Confirmation Info -->
        <?php if ($confirmation): ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ri-check-double-line text-success me-2"></i>
                        Confirmação de Recebimento
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Assinatura Digital:</h6>
                            <img src="<?= $confirmation['signature_image'] ?>" alt="Assinatura" class="img-fluid border rounded" style="max-height: 150px;">
                        </div>
                        <div class="col-md-6">
                            <h6>Foto de Confirmação:</h6>
                            <img src="/<?= $confirmation['selfie_image'] ?>" alt="Selfie" class="img-fluid border rounded" style="max-height: 150px;">
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="ri-time-line me-1"></i>
                            Confirmado em: <?= date('d/m/Y H:i', strtotime($confirmation['confirmed_at'])) ?>
                            <?php if ($confirmation['face_detected']): ?>
                                <span class="badge bg-success-subtle text-success ms-2">
                                    <i class="ri-user-smile-line me-1"></i>Rosto detectado
                                </span>
                            <?php endif; ?>
                        </small>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <!-- Info Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informações</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted d-block mb-1">Solicitante</label>
                    <span class="fw-medium"><?= htmlspecialchars($request['user_name']) ?></span>
                </div>
                <div class="mb-3">
                    <label class="text-muted d-block mb-1">E-mail</label>
                    <span><?= htmlspecialchars($request['user_email']) ?></span>
                </div>
                <div class="mb-3">
                    <label class="text-muted d-block mb-1">Departamento</label>
                    <span><?= htmlspecialchars($request['department'] ?? '-') ?></span>
                </div>
                <div class="mb-3">
                    <label class="text-muted d-block mb-1">Data da Solicitação</label>
                    <span><?= date('d/m/Y H:i', strtotime($request['created_at'])) ?></span>
                </div>
                <?php if ($request['approved_by']): ?>
                    <div class="mb-3">
                        <label class="text-muted d-block mb-1">Aprovado por</label>
                        <span><?= htmlspecialchars($request['approved_by_name'] ?? '-') ?></span>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted d-block mb-1">Data da Aprovação</label>
                        <span><?= date('d/m/Y H:i', strtotime($request['approved_at'])) ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Actions -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Ações</h5>
            </div>
            <div class="card-body">
                <?php if ($request['status'] === 'aprovada' && !$confirmation && $request['user_id'] === $user['id']): ?>
                    <a href="/epi/<?= $request['id'] ?>/signature" class="btn btn-success w-100 mb-2">
                        <i class="ri-pencil-line me-1"></i> Assinar e Confirmar
                    </a>
                <?php endif; ?>

                <?php if ($confirmation): ?>
                    <a href="/epi/<?= $request['id'] ?>/certificate" class="btn btn-primary w-100 mb-2" target="_blank">
                        <i class="ri-printer-line me-1"></i> Imprimir Certificado
                    </a>
                <?php endif; ?>

                <?php if (in_array($user['role'], ['admin', 'supervisor']) && $request['status'] === 'pendente'): ?>
                    <button type="button" class="btn btn-success w-100 mb-2" onclick="approveRequest(<?= $request['id'] ?>)">
                        <i class="ri-check-line me-1"></i> Aprovar
                    </button>
                    <button type="button" class="btn btn-danger w-100 mb-2" onclick="rejectRequest(<?= $request['id'] ?>)">
                        <i class="ri-close-line me-1"></i> Rejeitar
                    </button>
                <?php endif; ?>

                <a href="/epi" class="btn btn-soft-secondary w-100">
                    <i class="ri-arrow-left-line me-1"></i> Voltar
                </a>
            </div>
        </div>
    </div>
</div>

<?php if (in_array($user['role'], ['admin', 'supervisor'])): ?>
<script>
function approveRequest(id) {
    if (confirm('Deseja aprovar esta solicitação?')) {
        fetch('/epi/' + id + '/approve', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'}
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message);
            }
        });
    }
}

function rejectRequest(id) {
    const reason = prompt('Informe o motivo da rejeição:');
    if (reason) {
        fetch('/epi/' + id + '/reject', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'reason=' + encodeURIComponent(reason)
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message);
            }
        });
    }
}
</script>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
