<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha de EPI - <?= htmlspecialchars($targetUser['name']) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            background: #fff;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .header h2 {
            font-size: 16px;
            font-weight: normal;
            color: #666;
        }

        .user-info {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .user-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .user-info-item {
            display: flex;
        }

        .user-info-item label {
            font-weight: bold;
            min-width: 100px;
        }

        .section-title {
            background: #333;
            color: #fff;
            padding: 8px 15px;
            font-size: 14px;
            margin: 20px 0 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f0f0f0;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background: #fafafa;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-pendente { background: #fff3cd; color: #856404; }
        .status-aprovada { background: #cce5ff; color: #004085; }
        .status-rejeitada { background: #f8d7da; color: #721c24; }
        .status-entregue { background: #d4edda; color: #155724; }

        .signature-box {
            display: inline-block;
            width: 150px;
            text-align: center;
            margin-top: 10px;
        }

        .signature-box img {
            max-width: 100%;
            max-height: 60px;
            border: 1px solid #ddd;
        }

        .signature-box p {
            border-top: 1px solid #333;
            margin-top: 5px;
            padding-top: 5px;
            font-size: 10px;
        }

        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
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
        }

        .back-button:hover {
            background: #5a6268;
        }

        @media print {
            .print-button, .back-button {
                display: none;
            }

            body {
                font-size: 10px;
            }

            .container {
                padding: 0;
            }
        }

        .summary-table {
            margin-top: 20px;
        }

        .summary-table th {
            background: #405189;
            color: #fff;
        }

        .no-records {
            text-align: center;
            padding: 30px;
            color: #666;
        }
    </style>
</head>
<body>
    <a href="/epi/all" class="back-button">Voltar</a>
    <button onclick="window.print()" class="print-button">Imprimir</button>

    <div class="container">
        <div class="header">
            <h1>FICHA DE CONTROLE DE EPI</h1>
            <h2>VecView - Sistema de Gerenciamento de EPI</h2>
        </div>

        <div class="user-info">
            <div class="user-info-grid">
                <div class="user-info-item">
                    <label>Nome:</label>
                    <span><?= htmlspecialchars($targetUser['name']) ?></span>
                </div>
                <div class="user-info-item">
                    <label>E-mail:</label>
                    <span><?= htmlspecialchars($targetUser['email']) ?></span>
                </div>
                <div class="user-info-item">
                    <label>Departamento:</label>
                    <span><?= htmlspecialchars($targetUser['department'] ?? '-') ?></span>
                </div>
                <div class="user-info-item">
                    <label>Telefone:</label>
                    <span><?= htmlspecialchars($targetUser['phone'] ?? '-') ?></span>
                </div>
                <div class="user-info-item">
                    <label>Cargo:</label>
                    <span><?= ucfirst($targetUser['role']) ?></span>
                </div>
                <div class="user-info-item">
                    <label>Data de Emissão:</label>
                    <span><?= date('d/m/Y H:i') ?></span>
                </div>
            </div>
        </div>

        <div class="section-title">HISTÓRICO DE SOLICITAÇÕES E ENTREGAS</div>

        <?php if (empty($requests)): ?>
            <div class="no-records">
                <p>Nenhuma solicitação de EPI encontrada para este usuário.</p>
            </div>
        <?php else: ?>
            <?php foreach ($requests as $request): ?>
                <table>
                    <thead>
                        <tr>
                            <th colspan="4">
                                Solicitação #<?= $request['id'] ?> -
                                <?= date('d/m/Y', strtotime($request['created_at'])) ?>
                                <span class="status-badge status-<?= $request['status'] ?>">
                                    <?= ucfirst($request['status']) ?>
                                </span>
                            </th>
                        </tr>
                        <tr>
                            <th style="width: 40%;">Item</th>
                            <th style="width: 15%;">Qtd. Solicitada</th>
                            <th style="width: 15%;">Qtd. Entregue</th>
                            <th style="width: 30%;">Observações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($request['items'] as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['epi_name']) ?></td>
                                <td><?= $item['quantity'] ?></td>
                                <td><?= $item['delivered_quantity'] ?? $item['quantity'] ?></td>
                                <td>-</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2">
                                <strong>Motivo:</strong> <?= htmlspecialchars($request['reason'] ?? '-') ?>
                            </td>
                            <td colspan="2">
                                <?php if ($request['status'] === 'entregue' && $request['confirmed_at']): ?>
                                    <strong>Confirmado em:</strong> <?= date('d/m/Y H:i', strtotime($request['confirmed_at'])) ?>
                                <?php elseif ($request['approved_by_name']): ?>
                                    <strong>Aprovado por:</strong> <?= htmlspecialchars($request['approved_by_name']) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php if ($request['signature_image']): ?>
                            <tr>
                                <td colspan="4" style="text-align: center;">
                                    <div class="signature-box">
                                        <img src="<?= $request['signature_image'] ?>" alt="Assinatura">
                                        <p>Assinatura do Funcionário</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tfoot>
                </table>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- Summary -->
        <?php if (!empty($requests)): ?>
            <?php
            $totalItems = 0;
            $itemsSummary = [];
            foreach ($requests as $request) {
                if ($request['status'] === 'entregue') {
                    foreach ($request['items'] as $item) {
                        $name = $item['epi_name'];
                        if (!isset($itemsSummary[$name])) {
                            $itemsSummary[$name] = 0;
                        }
                        $itemsSummary[$name] += $item['quantity'];
                        $totalItems += $item['quantity'];
                    }
                }
            }
            ?>
            <?php if (!empty($itemsSummary)): ?>
                <div class="section-title">RESUMO DE EPIs ENTREGUES</div>
                <table class="summary-table">
                    <thead>
                        <tr>
                            <th>EPI</th>
                            <th>Quantidade Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($itemsSummary as $name => $qty): ?>
                            <tr>
                                <td><?= htmlspecialchars($name) ?></td>
                                <td><?= $qty ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>TOTAL DE ITENS</th>
                            <th><?= $totalItems ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php endif; ?>
        <?php endif; ?>

        <div class="footer">
            <p>Documento gerado pelo VecView EPI System em <?= date('d/m/Y \à\s H:i:s') ?></p>
            <p>Este documento comprova o recebimento dos Equipamentos de Proteção Individual listados acima.</p>
        </div>
    </div>
</body>
</html>
