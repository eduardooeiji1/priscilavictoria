<?php
// Recebe o webhook da PushinPay
$data = json_decode(file_get_contents('php://input'), true);

$transaction_id = $data['transaction_id'] ?? '';
$status = strtolower($data['status'] ?? '');

if ($transaction_id && $status === 'paid') {
    // Grava a transação como confirmada
    $file = 'pagamentos_confirmados.txt';
    file_put_contents($file, $transaction_id . PHP_EOL, FILE_APPEND);
    error_log("Pagamento confirmado: $transaction_id");
}

// Retorna 200 OK sempre
http_response_code(200);
echo 'OK';
