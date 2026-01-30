<?php
ob_start();
?>

<!-- Page Title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Solicitações Pendentes</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                    <li class="breadcrumb-item active">Pendentes</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Aguardando Aprovação</h5>
            </div>
            <div class="card-body">
                <?php if (empty($requests)): ?>
                    <div class="text-center py-5">
                        <lord-icon src="https://cdn.lordicon.com/msoeawqm.json"
                            trigger="loop" colors="primary:#405189,secondary:#0ab39c"
                            style="width:75px;height:75px">
                        </lord-icon>
                        <h5 class="mt-4">Nenhuma solicitação pendente!</h5>
                        <p class="text-muted">Todas as solicitações foram processadas.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Solicitante</th>
                                    <th>Itens</th>
                                    <th>Motivo</th>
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
                                                    <small class="text-muted"><?= htmlspecialchars($request['user_email']) ?></small>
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
                                            <span class="text-truncate d-inline-block" style="max-width: 200px;" title="<?= htmlspecialchars($request['reason'] ?? '') ?>">
                                                <?= htmlspecialchars(substr($request['reason'] ?? '-', 0, 50)) ?>...
                                            </span>
                                        </td>
                                        <td><?= date('d/m/Y H:i', strtotime($request['created_at'])) ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-success" onclick="approveRequest(<?= $request['id'] ?>)" title="Aprovar">
                                                    <i class="ri-check-line"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="rejectRequest(<?= $request['id'] ?>)" title="Rejeitar">
                                                    <i class="ri-close-line"></i>
                                                </button>
                                                <a href="/epi/<?= $request['id'] ?>" class="btn btn-sm btn-soft-primary" title="Ver detalhes">
                                                    <i class="ri-eye-line"></i>
                                                </a>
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

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
