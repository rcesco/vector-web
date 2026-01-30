<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="/" class="logo logo-dark">
            <span class="logo-sm">
                <i class="ri-shield-check-line fs-24 text-primary"></i>
            </span>
            <span class="logo-lg">
                <span class="fw-bold fs-20 text-primary">VecView</span>
            </span>
        </a>
        <a href="/" class="logo logo-light">
            <span class="logo-sm">
                <i class="ri-shield-check-line fs-24"></i>
            </span>
            <span class="logo-lg">
                <span class="fw-bold fs-20 text-white">VecView</span>
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span>Menu</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="/">
                        <i class="ri-dashboard-2-line"></i> <span>Dashboard</span>
                    </a>
                </li>

                <li class="menu-title"><span>Solicitações</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="/epi">
                        <i class="ri-file-list-3-line"></i> <span>Minhas Solicitações</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="/epi/create">
                        <i class="ri-add-circle-line"></i> <span>Nova Solicitação</span>
                    </a>
                </li>

                <?php if (isset($user) && in_array($user['role'], ['admin', 'supervisor'])): ?>
                    <li class="menu-title"><span>Administração</span></li>

                    <li class="nav-item">
                        <a class="nav-link menu-link" href="/epi/pending">
                            <i class="ri-time-line"></i> <span>Pendentes</span>
                            <?php
                            $pendingCount = \App\Models\EpiRequest::countByStatus('pendente');
                            if ($pendingCount > 0):
                            ?>
                                <span class="badge bg-danger ms-auto"><?= $pendingCount ?></span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link" href="/epi/all">
                            <i class="ri-file-list-2-line"></i> <span>Todas Solicitações</span>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="menu-title"><span>Conta</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="/profile">
                        <i class="ri-user-line"></i> <span>Meu Perfil</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="/notifications">
                        <i class="ri-notification-3-line"></i> <span>Notificações</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link text-danger" href="/logout">
                        <i class="ri-logout-box-line"></i> <span>Sair</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="sidebar-background"></div>
</div>
<div class="vertical-overlay"></div>
