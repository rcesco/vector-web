<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

echo "=== VecView EPI System - Migration ===\n\n";

$config = require __DIR__ . '/../config/database.php';

try {
    // Conectar sem selecionar banco de dados
    $dsn = sprintf(
        '%s:host=%s;port=%s;charset=%s',
        $config['driver'],
        $config['host'],
        $config['port'],
        $config['charset']
    );

    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    echo "Conectado ao servidor MySQL...\n";

    // Executar schema
    $schema = file_get_contents(__DIR__ . '/schema.sql');

    // Dividir em statements individuais
    $statements = array_filter(
        array_map('trim', explode(';', $schema)),
        fn($s) => !empty($s) && !str_starts_with($s, '--')
    );

    foreach ($statements as $statement) {
        if (!empty(trim($statement))) {
            $pdo->exec($statement);
            echo ".";
        }
    }

    echo "\n\nSchema criado com sucesso!\n";

    // Perguntar se deseja executar seeds
    if (isset($argv[1]) && $argv[1] === '--seed') {
        echo "\nExecutando seeds...\n";

        $seeds = file_get_contents(__DIR__ . '/seeds.sql');
        $statements = array_filter(
            array_map('trim', explode(';', $seeds)),
            fn($s) => !empty($s) && !str_starts_with($s, '--')
        );

        foreach ($statements as $statement) {
            if (!empty(trim($statement))) {
                $pdo->exec($statement);
                echo ".";
            }
        }

        echo "\n\nSeeds executados com sucesso!\n";
    }

    echo "\n=== Migration concluída! ===\n";

} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage() . "\n";
    exit(1);
}
