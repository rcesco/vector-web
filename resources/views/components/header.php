<header id="page-topbar">
    <div class="layout-width">
        <div class="navbar-header">
            <div class="d-flex">
                <!-- LOGO -->
                <div class="navbar-brand-box horizontal-logo">
                    <a href="/" class="logo logo-dark">
                        <span class="logo-sm">
                            <i class="ri-shield-check-line fs-24 text-primary"></i>
                        </span>
                        <span class="logo-lg">
                            <span class="fw-bold text-primary">VecView</span>
                        </span>
                    </a>

                    <a href="/" class="logo logo-light">
                        <span class="logo-sm">
                            <i class="ri-shield-check-line fs-24"></i>
                        </span>
                        <span class="logo-lg">
                            <span class="fw-bold text-white">VecView</span>
                        </span>
                    </a>
                </div>

                <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger shadow-none" id="topnav-hamburger-icon">
                    <span class="hamburger-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>
            </div>

            <div class="d-flex align-items-center">
                <!-- Notifications -->
                <div class="dropdown topbar-head-dropdown ms-1 header-item" id="notificationDropdown">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle shadow-none" id="page-header-notifications-dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false">
                        <i class='bx bx-bell fs-22'></i>
                        <?php if (isset($unreadCount) && $unreadCount > 0): ?>
                            <span class="position-absolute topbar-badge fs-10 translate-middle badge rounded-pill bg-danger">
                                <?= $unreadCount > 9 ? '9+' : $unreadCount ?>
                            </span>
                        <?php endif; ?>
                    </button>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-notifications-dropdown">

                        <div class="dropdown-head bg-primary bg-pattern rounded-top">
                            <div class="p-3">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h6 class="m-0 fs-16 fw-semibold text-white">Notificações</h6>
                                    </div>
                                    <div class="col-auto dropdown-tabs">
                                        <span class="badge bg-light-subtle text-body fs-13" id="notification-count">
                                            <?= $unreadCount ?? 0 ?> novas
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-content position-relative" id="notificationItemsTab">
                            <div class="tab-pane fade show active py-2 ps-2" id="all-noti-tab" role="tabpanel">
                                <div data-simplebar style="max-height: 300px;" class="pe-2" id="notification-list">
                                    <?php if (empty($notifications ?? [])): ?>
                                        <div class="text-center text-muted py-4">
                                            <i class="ri-notification-off-line fs-48"></i>
                                            <p class="mt-2">Nenhuma notificação</p>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($notifications as $notif): ?>
                                            <div class="text-reset notification-item d-block dropdown-item position-relative <?= $notif['is_read'] ? '' : 'unread-message' ?>">
                                                <div class="d-flex">
                                                    <div class="avatar-xs me-3 flex-shrink-0">
                                                        <span class="avatar-title bg-<?= $notif['type'] ?>-subtle text-<?= $notif['type'] ?> rounded-circle fs-16">
                                                            <i class="bx <?= $notif['type'] === 'success' ? 'bx-check' : ($notif['type'] === 'danger' ? 'bx-x' : 'bx-info-circle') ?>"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <a href="<?= $notif['link'] ?? '#' ?>" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold"><?= htmlspecialchars($notif['title']) ?></h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1"><?= htmlspecialchars($notif['message']) ?></p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> <?= date('d/m/Y H:i', strtotime($notif['created_at'])) ?></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="notification-actions" id="notification-actions">
                            <div class="d-flex text-muted justify-content-center">
                                <a href="/notifications" class="btn btn-link btn-sm">Ver todas</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Dropdown -->
                <div class="dropdown ms-sm-3 header-item topbar-user">
                    <button type="button" class="btn shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="d-flex align-items-center">
                            <img class="rounded-circle header-profile-user" src="<?= $user['avatar'] ?? '/assets/images/users/avatar-1.jpg' ?>" alt="Avatar">
                            <span class="text-start ms-xl-2">
                                <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text"><?= htmlspecialchars($user['name'] ?? 'Usuário') ?></span>
                                <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text"><?= ucfirst($user['role'] ?? 'employee') ?></span>
                            </span>
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <h6 class="dropdown-header">Bem-vindo, <?= htmlspecialchars(explode(' ', $user['name'] ?? 'Usuário')[0]) ?>!</h6>
                        <a class="dropdown-item" href="/profile">
                            <i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i>
                            <span class="align-middle">Meu Perfil</span>
                        </a>
                        <a class="dropdown-item" href="/notifications">
                            <i class="mdi mdi-bell text-muted fs-16 align-middle me-1"></i>
                            <span class="align-middle">Notificações</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="/profile/password">
                            <i class="mdi mdi-lock text-muted fs-16 align-middle me-1"></i>
                            <span class="align-middle">Alterar Senha</span>
                        </a>
                        <a class="dropdown-item text-danger" href="/logout">
                            <i class="mdi mdi-logout text-danger fs-16 align-middle me-1"></i>
                            <span class="align-middle">Sair</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
