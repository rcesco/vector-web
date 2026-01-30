<?php

/**
 * VecView EPI System
 * Ponto de entrada da aplicação
 */

// Definir diretório raiz
define('ROOT_PATH', dirname(__DIR__));

// Autoload
require_once ROOT_PATH . '/vendor/autoload.php';

// Carregar variáveis de ambiente
$dotenv = Dotenv\Dotenv::createImmutable(ROOT_PATH);
$dotenv->load();

// Configurar erro reporting
if ($_ENV['APP_DEBUG'] === 'true') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Iniciar sessão
session_start();

// Carregar rotas
require_once ROOT_PATH . '/routes/web.php';

// Dispatch
use App\Core\Router;
Router::getInstance()->dispatch();
