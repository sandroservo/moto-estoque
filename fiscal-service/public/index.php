<?php
header('Content-Type: application/json');

$apiKey = getenv('FISCAL_API_KEY') ?: '';
$authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

if ($apiKey && $authHeader !== "Bearer $apiKey") {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

require_once __DIR__ . '/../src/NfeController.php';

$controller = new NfeController();

try {
    if ($method === 'POST' && $uri === '/v1/nfe/emitir') {
        $body = json_decode(file_get_contents('php://input'), true);
        $result = $controller->emitir($body);
        echo json_encode($result);
    } elseif ($method === 'POST' && $uri === '/v1/nfe/cancelar') {
        $body = json_decode(file_get_contents('php://input'), true);
        $result = $controller->cancelar($body);
        echo json_encode($result);
    } elseif ($method === 'GET' && preg_match('#^/v1/nfe/([^/]+)/status$#', $uri, $m)) {
        $result = $controller->status($m[1]);
        echo json_encode($result);
    } elseif ($method === 'GET' && preg_match('#^/v1/nfe/([^/]+)/xml$#', $uri, $m)) {
        $controller->xml($m[1]);
    } elseif ($method === 'GET' && preg_match('#^/v1/nfe/([^/]+)/danfe$#', $uri, $m)) {
        $controller->danfe($m[1]);
    } elseif ($uri === '/health') {
        echo json_encode(['status' => 'ok']);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Rota não encontrada']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
