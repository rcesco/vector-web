<?php
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6 col-xl-5">
        <div class="card mt-4">
            <div class="card-body p-4">
                <div class="text-center mt-2">
                    <h5 class="text-primary">Criar Conta</h5>
                    <p class="text-muted">Cadastre-se para acessar o sistema de EPIs.</p>
                </div>
                <div class="p-2 mt-4">
                    <form action="/register" method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nome Completo</label>
                            <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                   id="name" name="name" placeholder="Digite seu nome completo"
                                   value="<?= htmlspecialchars($old['name'] ?? '') ?>">
                            <?php if (isset($errors['name'])): ?>
                                <div class="invalid-feedback"><?= $errors['name'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                   id="email" name="email" placeholder="Digite seu e-mail"
                                   value="<?= htmlspecialchars($old['email'] ?? '') ?>">
                            <?php if (isset($errors['email'])): ?>
                                <div class="invalid-feedback"><?= $errors['email'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="department" class="form-label">Departamento</label>
                            <input type="text" class="form-control"
                                   id="department" name="department" placeholder="Ex: Produção, TI, Logística"
                                   value="<?= htmlspecialchars($old['department'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="password">Senha</label>
                            <div class="position-relative auth-pass-inputgroup">
                                <input type="password" class="form-control pe-5 password-input <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                       placeholder="Digite sua senha" id="password" name="password">
                                <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted shadow-none password-addon" type="button">
                                    <i class="ri-eye-fill align-middle"></i>
                                </button>
                                <?php if (isset($errors['password'])): ?>
                                    <div class="invalid-feedback"><?= $errors['password'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="password_confirmation">Confirmar Senha</label>
                            <div class="position-relative auth-pass-inputgroup">
                                <input type="password" class="form-control pe-5 password-input <?= isset($errors['password_confirmation']) ? 'is-invalid' : '' ?>"
                                       placeholder="Confirme sua senha" id="password_confirmation" name="password_confirmation">
                                <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted shadow-none password-addon" type="button">
                                    <i class="ri-eye-fill align-middle"></i>
                                </button>
                                <?php if (isset($errors['password_confirmation'])): ?>
                                    <div class="invalid-feedback"><?= $errors['password_confirmation'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button class="btn btn-success w-100" type="submit">Cadastrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="mt-4 text-center">
            <p class="mb-0 text-white">Já tem uma conta?
                <a href="/login" class="fw-semibold text-primary text-decoration-underline">Entrar</a>
            </p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/auth.php';
?>
