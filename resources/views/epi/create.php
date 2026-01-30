<?php
ob_start();
?>

<!-- Page Title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Nova Solicitação de EPI</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/epi">Solicitações</a></li>
                    <li class="breadcrumb-item active">Nova</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informações da Solicitação</h5>
            </div>
            <div class="card-body">
                <form action="/epi/store" method="POST" id="epiForm">
                    <!-- Items -->
                    <div id="epi-items">
                        <div class="epi-item mb-3" data-index="0">
                            <div class="card border">
                                <div class="card-header bg-light d-flex align-items-center">
                                    <span class="badge bg-primary me-2">Item 1</span>
                                    <span class="flex-grow-1">Equipamento de Proteção</span>
                                    <button type="button" class="btn btn-sm btn-soft-danger remove-item d-none">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-8">
                                            <label class="form-label">Nome do EPI <span class="text-danger">*</span></label>
                                            <select name="epi_type_id[]" class="form-select epi-select" onchange="updateEpiName(this)">
                                                <option value="">Selecione ou digite abaixo</option>
                                                <?php foreach ($epiTypes as $type): ?>
                                                    <option value="<?= $type['id'] ?>" data-name="<?= htmlspecialchars($type['name']) ?>">
                                                        <?= htmlspecialchars($type['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <input type="text" name="epi_name[]" class="form-control mt-2 epi-name"
                                                   placeholder="Ou digite o nome do EPI" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Quantidade <span class="text-danger">*</span></label>
                                            <input type="number" name="quantity[]" class="form-control"
                                                   min="1" value="1" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <button type="button" class="btn btn-soft-primary" id="add-item">
                            <i class="ri-add-line me-1"></i> Adicionar Item
                        </button>
                    </div>

                    <!-- Reason -->
                    <div class="mb-4">
                        <label class="form-label">Motivo da Solicitação <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control" rows="4"
                                  placeholder="Descreva o motivo da solicitação de EPIs..." required><?= htmlspecialchars($old['reason'] ?? '') ?></textarea>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-send-plane-line me-1"></i> Enviar Solicitação
                        </button>
                        <a href="/epi" class="btn btn-light">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Instruções</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-3">
                    <i class="ri-information-line me-2"></i>
                    Preencha todos os campos obrigatórios marcados com <span class="text-danger">*</span>
                </div>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="ri-check-line text-success me-2"></i>
                        Selecione o EPI da lista ou digite o nome
                    </li>
                    <li class="mb-2">
                        <i class="ri-check-line text-success me-2"></i>
                        Informe a quantidade necessária
                    </li>
                    <li class="mb-2">
                        <i class="ri-check-line text-success me-2"></i>
                        Adicione múltiplos itens se necessário
                    </li>
                    <li class="mb-2">
                        <i class="ri-check-line text-success me-2"></i>
                        Descreva o motivo da solicitação
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
let itemIndex = 0;

function updateEpiName(select) {
    const option = select.options[select.selectedIndex];
    const nameInput = select.closest('.card-body').querySelector('.epi-name');
    if (option.dataset.name) {
        nameInput.value = option.dataset.name;
    }
}

function updateItemNumbers() {
    document.querySelectorAll('.epi-item').forEach((item, index) => {
        item.querySelector('.badge').textContent = 'Item ' + (index + 1);
        const removeBtn = item.querySelector('.remove-item');
        if (document.querySelectorAll('.epi-item').length > 1) {
            removeBtn.classList.remove('d-none');
        } else {
            removeBtn.classList.add('d-none');
        }
    });
}

document.getElementById('add-item').addEventListener('click', function() {
    itemIndex++;
    const template = document.querySelector('.epi-item').cloneNode(true);
    template.dataset.index = itemIndex;

    // Clear values
    template.querySelectorAll('input').forEach(input => {
        if (input.type === 'number') {
            input.value = 1;
        } else {
            input.value = '';
        }
    });
    template.querySelector('select').selectedIndex = 0;

    document.getElementById('epi-items').appendChild(template);
    updateItemNumbers();
});

document.getElementById('epi-items').addEventListener('click', function(e) {
    if (e.target.closest('.remove-item')) {
        const items = document.querySelectorAll('.epi-item');
        if (items.length > 1) {
            e.target.closest('.epi-item').remove();
            updateItemNumbers();
        }
    }
});

updateItemNumbers();
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
