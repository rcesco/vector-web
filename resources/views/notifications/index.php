<?php
ob_start();
?>

<!-- Page Title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Notificações</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                    <li class="breadcrumb-item active">Notificações</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h5 class="card-title mb-0 flex-grow-1">Todas as Notificações</h5>
                <?php if (!empty($notifications)): ?>
                    <button type="button" class="btn btn-soft-primary btn-sm" onclick="markAllAsRead()">
                        <i class="ri-check-double-line me-1"></i> Marcar todas como lidas
                    </button>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (empty($notifications)): ?>
                    <div class="text-center py-5">
                        <lord-icon src="https://cdn.lordicon.com/psnhyobz.json"
                            trigger="loop" colors="primary:#405189,secondary:#0ab39c"
                            style="width:96px;height:96px">
                        </lord-icon>
                        <h5 class="mt-4">Nenhuma notificação</h5>
                        <p class="text-muted">Você não possui notificações no momento.</p>
                    </div>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach ($notifications as $notif): ?>
                            <a href="<?= $notif['link'] ?? '#' ?>"
                               class="list-group-item list-group-item-action <?= $notif['is_read'] ? '' : 'bg-light' ?>"
                               data-notification-id="<?= $notif['id'] ?>">
                                <div class="d-flex align-items-start">
                                    <div class="avatar-xs flex-shrink-0 me-3">
                                        <span class="avatar-title bg-<?= $notif['type'] ?>-subtle text-<?= $notif['type'] ?> rounded-circle fs-16">
                                            <?php
                                            $icons = [
                                                'success' => 'bx-check',
                                                'danger' => 'bx-x',
                                                'warning' => 'bx-error',
                                                'info' => 'bx-info-circle',
                                            ];
                                            ?>
                                            <i class="bx <?= $icons[$notif['type']] ?? 'bx-bell' ?>"></i>
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between">
                                            <h6 class="mb-1 <?= $notif['is_read'] ? '' : 'fw-bold' ?>">
                                                <?= htmlspecialchars($notif['title']) ?>
                                            </h6>
                                            <?php if (!$notif['is_read']): ?>
                                                <span class="badge bg-primary rounded-pill">Nova</span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="text-muted mb-1"><?= htmlspecialchars($notif['message']) ?></p>
                                        <small class="text-muted">
                                            <i class="ri-time-line me-1"></i>
                                            <?= date('d/m/Y H:i', strtotime($notif['created_at'])) ?>
                                        </small>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function markAllAsRead() {
    fetch('/notifications/read-all', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'}
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

document.querySelectorAll('[data-notification-id]').forEach(el => {
    el.addEventListener('click', function() {
        const id = this.dataset.notificationId;
        fetch('/notifications/' + id + '/read', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'}
        });
    });
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
