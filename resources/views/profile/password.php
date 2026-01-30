<?php
ob_start();
?>

<!-- Page Title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Alterar Senha</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/profile">Perfil</a></li>
                    <li class="breadcrumb-item active">Senha</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-lock-line me-2"></i>Alterar Senha
                </h5>
            </div>
            <div class="card-body">
                <form action="/profile/password" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Senha Atual <span class="text-danger">*</span></label>
                        <div class="position-relative auth-pass-inputgroup">
                            <input type="password" name="current_password"
                                   class="form-control pe-5 password-input <?= isset($errors['current_password']) ? 'is-invalid' : '' ?>"
                                   placeholder="Digite sua senha atual" required>
                            <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted shadow-none password-addon" type="button">
                                <i class="ri-eye-fill align-middle"></i>
                            </button>
                            <?php if (isset($errors['current_password'])): ?>
                                <div class="invalid-feedback"><?= $errors['current_password'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nova Senha <span class="text-danger">*</span></label>
                        <div class="position-relative auth-pass-inputgroup">
                            <input type="password" name="new_password"
                                   class="form-control pe-5 password-input <?= isset($errors['new_password']) ? 'is-invalid' : '' ?>"
                                   placeholder="Digite a nova senha" required>
                            <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted shadow-none password-addon" type="button">
                                <i class="ri-eye-fill align-middle"></i>
                            </button>
                            <?php if (isset($errors['new_password'])): ?>
                                <div class="invalid-feedback"><?= $errors['new_password'] ?></div>
                            <?php endif; ?>
                        </div>
                        <small class="text-muted">Mínimo de 6 caracteres</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Confirmar Nova Senha <span class="text-danger">*</span></label>
                        <div class="position-relative auth-pass-inputgroup">
                            <input type="password" name="confirm_password"
                                   class="form-control pe-5 password-input <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                                   placeholder="Confirme a nova senha" required>
                            <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted shadow-none password-addon" type="button">
                                <i class="ri-eye-fill align-middle"></i>
                            </button>
                            <?php if (isset($errors['confirm_password'])): ?>
                                <div class="invalid-feedback"><?= $errors['confirm_password'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-lock-line me-1"></i> Alterar Senha
                        </button>
                        <a href="/profile" class="btn btn-soft-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="/assets/js/pages/password-addon.init.js"></script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
