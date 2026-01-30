<?php
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6 col-xl-5">
        <div class="card mt-4">
            <div class="card-body p-4">
                <div class="text-center mt-2">
                    <h5 class="text-primary">Bem-vindo de volta!</h5>
                    <p class="text-muted">Entre para acessar o sistema de EPIs.</p>
                </div>
                <div class="p-2 mt-4">
                    <form action="/login" method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" class="form-control <?= isset($_SESSION['errors']['email']) ? 'is-invalid' : '' ?>"
                                   id="email" name="email" placeholder="Digite seu e-mail"
                                   value="<?= htmlspecialchars($old['email'] ?? '') ?>">
                            <?php if (isset($_SESSION['errors']['email'])): ?>
                                <div class="invalid-feedback"><?= $_SESSION['errors']['email'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="password">Senha</label>
                            <div class="position-relative auth-pass-inputgroup mb-3">
                                <input type="password" class="form-control pe-5 password-input <?= isset($_SESSION['errors']['password']) ? 'is-invalid' : '' ?>"
                                       placeholder="Digite sua senha" id="password" name="password">
                                <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted shadow-none password-addon" type="button">
                                    <i class="ri-eye-fill align-middle"></i>
                                </button>
                                <?php if (isset($_SESSION['errors']['password'])): ?>
                                    <div class="invalid-feedback"><?= $_SESSION['errors']['password'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="auth-remember-check">
                            <label class="form-check-label" for="auth-remember-check">Lembrar-me</label>
                        </div>

                        <div class="mt-4">
                            <button class="btn btn-success w-100" type="submit">Entrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="mt-4 text-center">
            <p class="mb-0 text-white">Não tem uma conta?
                <a href="/register" class="fw-semibold text-primary text-decoration-underline">Cadastre-se</a>
            </p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/auth.php';
?>
