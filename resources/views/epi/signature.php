<?php
ob_start();
$extraCss = '<link href="/assets/css/signature-pad.css" rel="stylesheet">';
?>

<!-- Page Title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Confirmar Recebimento</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/epi">Solicitações</a></li>
                    <li class="breadcrumb-item active">Confirmar</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Request Summary -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Itens da Solicitação #<?= $request['id'] ?></h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Equipamento</th>
                                <th class="text-center">Quantidade</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($request['items'] as $item): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['epi_name']) ?></td>
                                    <td class="text-center"><span class="badge bg-secondary"><?= $item['quantity'] ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Signature -->
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h5 class="card-title mb-0 flex-grow-1">
                    <i class="ri-edit-line me-2"></i>Assinatura Digital
                </h5>
                <button type="button" class="btn btn-soft-secondary btn-sm" id="clearSignature">
                    <i class="ri-refresh-line me-1"></i> Limpar
                </button>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-3">
                    <i class="ri-information-line me-2"></i>
                    Assine no campo abaixo para confirmar o recebimento dos EPIs.
                </div>
                <div id="signature-pad-container" style="border: 2px dashed #e9ebec; border-radius: 8px; background: #f8f9fa;">
                    <canvas id="signature-pad" style="width: 100%; height: 200px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Photo -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-camera-line me-2"></i>Foto de Confirmação
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-3">
                    <i class="ri-information-line me-2"></i>
                    Tire uma foto para confirmar sua identidade.
                </div>

                <div id="camera-container" class="text-center">
                    <video id="video" autoplay playsinline style="max-width: 100%; border-radius: 8px; display: none;"></video>
                    <canvas id="canvas" style="display: none;"></canvas>
                    <img id="photo-preview" src="" alt="" style="max-width: 100%; border-radius: 8px; display: none;">

                    <div id="camera-placeholder" class="py-5 bg-light rounded">
                        <i class="ri-camera-line fs-48 text-muted"></i>
                        <p class="text-muted mb-3">Câmera não iniciada</p>
                        <button type="button" class="btn btn-primary" id="startCamera">
                            <i class="ri-camera-line me-1"></i> Iniciar Câmera
                        </button>
                    </div>

                    <div id="camera-controls" style="display: none;" class="mt-3">
                        <div id="face-status" class="mb-3">
                            <span class="badge bg-secondary">Aguardando...</span>
                        </div>
                        <button type="button" class="btn btn-success" id="capturePhoto">
                            <i class="ri-camera-line me-1"></i> Capturar Foto
                        </button>
                        <button type="button" class="btn btn-soft-secondary" id="retakePhoto" style="display: none;">
                            <i class="ri-refresh-line me-1"></i> Nova Foto
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="card">
            <div class="card-body">
                <button type="button" class="btn btn-success btn-lg w-100" id="confirmReceipt" disabled>
                    <i class="ri-check-double-line me-1"></i> Confirmar Recebimento
                </button>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Instruções</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-start mb-3">
                    <div class="avatar-xs flex-shrink-0 me-3">
                        <span class="avatar-title bg-primary-subtle text-primary rounded-circle">1</span>
                    </div>
                    <div>
                        <h6 class="mb-1">Assine digitalmente</h6>
                        <p class="text-muted mb-0 small">Use o mouse ou toque para assinar</p>
                    </div>
                </div>
                <div class="d-flex align-items-start mb-3">
                    <div class="avatar-xs flex-shrink-0 me-3">
                        <span class="avatar-title bg-primary-subtle text-primary rounded-circle">2</span>
                    </div>
                    <div>
                        <h6 class="mb-1">Tire uma foto</h6>
                        <p class="text-muted mb-0 small">Para confirmar sua identidade</p>
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <div class="avatar-xs flex-shrink-0 me-3">
                        <span class="avatar-title bg-primary-subtle text-primary rounded-circle">3</span>
                    </div>
                    <div>
                        <h6 class="mb-1">Confirme o recebimento</h6>
                        <p class="text-muted mb-0 small">Clique no botão para finalizar</p>
                    </div>
                </div>
            </div>
        </div>

        <a href="/epi" class="btn btn-soft-secondary w-100">
            <i class="ri-arrow-left-line me-1"></i> Cancelar
        </a>
    </div>
</div>

<script src="/assets/libs/signature_pad/signature_pad.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Signature Pad
    const canvas = document.getElementById('signature-pad');
    const signaturePad = new SignaturePad(canvas, {
        backgroundColor: 'rgb(248, 249, 250)',
        penColor: 'rgb(0, 0, 0)'
    });

    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = 200 * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
        signaturePad.clear();
    }
    window.addEventListener("resize", resizeCanvas);
    resizeCanvas();

    document.getElementById('clearSignature').addEventListener('click', function() {
        signaturePad.clear();
        updateSubmitButton();
    });

    // Camera
    let stream = null;
    let photoTaken = false;
    let photoData = null;
    const video = document.getElementById('video');
    const canvasPhoto = document.getElementById('canvas');
    const photoPreview = document.getElementById('photo-preview');
    const startCameraBtn = document.getElementById('startCamera');
    const captureBtn = document.getElementById('capturePhoto');
    const retakeBtn = document.getElementById('retakePhoto');
    const cameraPlaceholder = document.getElementById('camera-placeholder');
    const cameraControls = document.getElementById('camera-controls');

    startCameraBtn.addEventListener('click', async function() {
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'user', width: 640, height: 480 }
            });
            video.srcObject = stream;
            video.style.display = 'block';
            cameraPlaceholder.style.display = 'none';
            cameraControls.style.display = 'block';
            document.getElementById('face-status').innerHTML = '<span class="badge bg-success">Câmera ativa</span>';
        } catch (err) {
            alert('Não foi possível acessar a câmera: ' + err.message);
        }
    });

    captureBtn.addEventListener('click', function() {
        canvasPhoto.width = video.videoWidth;
        canvasPhoto.height = video.videoHeight;
        canvasPhoto.getContext('2d').drawImage(video, 0, 0);
        photoData = canvasPhoto.toDataURL('image/jpeg', 0.7);

        photoPreview.src = photoData;
        photoPreview.style.display = 'block';
        video.style.display = 'none';
        captureBtn.style.display = 'none';
        retakeBtn.style.display = 'inline-block';
        photoTaken = true;

        if (stream) {
            stream.getTracks().forEach(track => track.stop());
        }

        updateSubmitButton();
    });

    retakeBtn.addEventListener('click', async function() {
        photoTaken = false;
        photoData = null;
        photoPreview.style.display = 'none';
        captureBtn.style.display = 'inline-block';
        retakeBtn.style.display = 'none';

        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'user', width: 640, height: 480 }
            });
            video.srcObject = stream;
            video.style.display = 'block';
        } catch (err) {
            alert('Não foi possível acessar a câmera: ' + err.message);
        }

        updateSubmitButton();
    });

    // Update submit button
    function updateSubmitButton() {
        const btn = document.getElementById('confirmReceipt');
        btn.disabled = signaturePad.isEmpty() || !photoTaken;
    }

    signaturePad.addEventListener('endStroke', updateSubmitButton);

    // Submit
    document.getElementById('confirmReceipt').addEventListener('click', function() {
        if (signaturePad.isEmpty()) {
            alert('Por favor, assine antes de confirmar.');
            return;
        }

        if (!photoTaken) {
            alert('Por favor, tire uma foto antes de confirmar.');
            return;
        }

        const signatureData = signaturePad.toDataURL();

        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Enviando...';

        fetch('/epi/<?= $request['id'] ?>/confirm', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'signature=' + encodeURIComponent(signatureData) +
                  '&selfie=' + encodeURIComponent(photoData) +
                  '&face_detected=true'
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                alert('Recebimento confirmado com sucesso!');
                window.location.href = '/epi/<?= $request['id'] ?>';
            } else {
                alert(data.message || 'Erro ao confirmar');
                this.disabled = false;
                this.innerHTML = '<i class="ri-check-double-line me-1"></i> Confirmar Recebimento';
            }
        })
        .catch(err => {
            alert('Erro ao enviar confirmação');
            this.disabled = false;
            this.innerHTML = '<i class="ri-check-double-line me-1"></i> Confirmar Recebimento';
        });
    });
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
