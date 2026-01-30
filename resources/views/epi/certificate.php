<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificado de Entrega #<?= $request['id'] ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            background: #fff;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
        }

        .certificate {
            border: 3px solid #405189;
            padding: 40px;
            position: relative;
        }

        .certificate::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            bottom: 10px;
            border: 1px solid #405189;
            pointer-events: none;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #405189;
            margin-bottom: 5px;
        }

        .subtitle {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .title {
            text-align: center;
            margin: 30px 0;
        }

        .title h1 {
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #405189;
            border-bottom: 2px solid #405189;
            display: inline-block;
            padding-bottom: 10px;
        }

        .content {
            text-align: justify;
            margin: 30px 0;
        }

        .content p {
            margin-bottom: 15px;
        }

        .highlight {
            font-weight: bold;
            color: #405189;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .items-table th,
        .items-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .items-table th {
            background: #405189;
            color: #fff;
        }

        .items-table tr:nth-child(even) {
            background: #f9f9f9;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin: 20px 0;
            background: #f5f5f5;
            padding: 20px;
            border-radius: 5px;
        }

        .info-item label {
            font-weight: bold;
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            color: #666;
        }

        .info-item span {
            font-size: 14px;
        }

        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            padding-top: 20px;
        }

        .signature-box {
            text-align: center;
            width: 45%;
        }

        .signature-box img {
            max-width: 200px;
            max-height: 80px;
            display: block;
            margin: 0 auto 10px;
        }

        .signature-box .line {
            border-top: 1px solid #333;
            padding-top: 10px;
            margin-top: 10px;
        }

        .signature-box .name {
            font-weight: bold;
        }

        .signature-box .role {
            font-size: 12px;
            color: #666;
        }

        .selfie-box {
            text-align: center;
            margin: 20px 0;
        }

        .selfie-box img {
            max-width: 150px;
            max-height: 150px;
            border: 2px solid #ddd;
            border-radius: 5px;
        }

        .selfie-box p {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }

        .footer .code {
            font-family: monospace;
            background: #f0f0f0;
            padding: 5px 10px;
            border-radius: 3px;
            display: inline-block;
            margin-top: 10px;
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #405189;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        .print-button:hover {
            background: #324175;
        }

        .back-button {
            position: fixed;
            top: 20px;
            right: 120px;
            background: #6c757d;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            font-family: Arial, sans-serif;
        }

        .back-button:hover {
            background: #5a6268;
        }

        @media print {
            .print-button, .back-button {
                display: none;
            }

            body {
                font-size: 12px;
            }

            .container {
                padding: 0;
            }

            .certificate {
                border-width: 2px;
                padding: 30px;
            }
        }

        .verification-section {
            background: #e8f4e8;
            border: 1px solid #28a745;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }

        .verification-section .icon {
            font-size: 24px;
            color: #28a745;
        }

        .verification-section p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <a href="/epi/<?= $request['id'] ?>" class="back-button">Voltar</a>
    <button onclick="window.print()" class="print-button">Imprimir</button>

    <div class="container">
        <div class="certificate">
            <div class="header">
                <div class="logo">VecView</div>
                <div class="subtitle">Sistema de Gerenciamento de EPI</div>
            </div>

            <div class="title">
                <h1>Certificado de Entrega de EPI</h1>
            </div>

            <div class="content">
                <p>
                    Certificamos que o(a) colaborador(a) <span class="highlight"><?= htmlspecialchars($targetUser['name']) ?></span>,
                    lotado(a) no departamento de <span class="highlight"><?= htmlspecialchars($targetUser['department'] ?? 'N/A') ?></span>,
                    recebeu os Equipamentos de Proteção Individual (EPIs) descritos abaixo, conforme solicitação
                    <span class="highlight">#<?= $request['id'] ?></span>, comprometendo-se a utilizá-los corretamente
                    durante o exercício de suas atividades laborais.
                </p>
            </div>

            <table class="items-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Equipamento de Proteção Individual</th>
                        <th>Quantidade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($request['items'] as $item): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($item['epi_name']) ?></td>
                            <td><?= $item['quantity'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="info-grid">
                <div class="info-item">
                    <label>Data da Solicitação</label>
                    <span><?= date('d/m/Y', strtotime($request['created_at'])) ?></span>
                </div>
                <div class="info-item">
                    <label>Data da Aprovação</label>
                    <span><?= $request['approved_at'] ? date('d/m/Y', strtotime($request['approved_at'])) : '-' ?></span>
                </div>
                <div class="info-item">
                    <label>Data da Confirmação</label>
                    <span><?= date('d/m/Y H:i', strtotime($confirmation['confirmed_at'])) ?></span>
                </div>
                <div class="info-item">
                    <label>Aprovado por</label>
                    <span><?= htmlspecialchars($request['approved_by_name'] ?? '-') ?></span>
                </div>
                <div class="info-item">
                    <label>Motivo da Solicitação</label>
                    <span><?= htmlspecialchars($request['reason'] ?? '-') ?></span>
                </div>
                <div class="info-item">
                    <label>E-mail do Funcionário</label>
                    <span><?= htmlspecialchars($targetUser['email']) ?></span>
                </div>
            </div>

            <?php if ($confirmation['face_detected']): ?>
                <div class="verification-section">
                    <div class="icon">&#10003;</div>
                    <p><strong>Verificação Facial Confirmada</strong></p>
                    <p>A identidade do funcionário foi verificada através de reconhecimento facial.</p>
                </div>
            <?php endif; ?>

            <div class="signatures">
                <div class="signature-box">
                    <?php if ($confirmation['signature_image']): ?>
                        <img src="<?= $confirmation['signature_image'] ?>" alt="Assinatura">
                    <?php endif; ?>
                    <div class="line">
                        <div class="name"><?= htmlspecialchars($targetUser['name']) ?></div>
                        <div class="role">Funcionário - Recebedor</div>
                    </div>
                </div>
                <div class="signature-box">
                    <?php if ($confirmation['selfie_image']): ?>
                        <img src="/<?= $confirmation['selfie_image'] ?>" alt="Foto de Confirmação" style="max-height: 100px;">
                    <?php endif; ?>
                    <div class="line">
                        <div class="name">Foto de Confirmação</div>
                        <div class="role">Registro Visual</div>
                    </div>
                </div>
            </div>

            <div class="footer">
                <p>Este documento foi gerado eletronicamente e possui validade legal conforme Art. 10 da MP 2.200-2/2001.</p>
                <div class="code">
                    Código de Verificação: EPI-<?= $request['id'] ?>-<?= date('Ymd', strtotime($confirmation['confirmed_at'])) ?>-<?= strtoupper(substr(md5($request['id'] . $confirmation['confirmed_at']), 0, 8)) ?>
                </div>
                <p style="margin-top: 10px;">
                    Emitido em <?= date('d/m/Y \à\s H:i:s') ?> | VecView EPI System
                </p>
            </div>
        </div>
    </div>
</body>
</html>
