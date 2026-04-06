<?php
header('Content-Type: application/json');

// === CRC16-CCITT ===
function crc16_ccitt($data) {
    $crc = 0xFFFF; $poly = 0x1021;
    for ($i = 0; $i < strlen($data); $i++) {
        $crc ^= ord($data[$i]) << 8;
        for ($j = 0; $j < 8; $j++) {
            $crc = ($crc & 0x8000) ? (($crc << 1) ^ $poly) : ($crc << 1);
            $crc &= 0xFFFF;
        }
    }
    return strtoupper(sprintf('%04X', $crc));
}

// === TRATAMENTO DO VALOR (Aceita 10 ou 10,50) ===
$valor_bruto = trim($_POST['valor'] ?? $_GET['valor'] ?? '0');
$valor_bruto = str_replace(',', '.', $valor_bruto);
$valor = floatval($valor_bruto);

$nome = mb_substr(addslashes($_POST['nome'] ?? 'Loja Gafanhoto'), 0, 25, 'UTF-8');
$cidade = mb_substr(addslashes($_POST['cidade'] ?? 'BRASIL'), 0, 15, 'UTF-8');

if ($valor <= 0) {
    http_response_code(400);
    echo json_encode(['erro' => 'Valor inválido ou zero']);
    exit;
}

// === GERAR CPF VÁLIDO ===
function gerar_cpf() {
    do {
        $cpf = str_pad(rand(0, 999999999), 9, '0', STR_PAD_LEFT);
        $s1 = array_sum(array_map(fn($i) => $cpf[$i] * (10-$i), range(0,8)));
        $d1 = ($s1 * 10 % 11) % 10;
        $s2 = array_sum(array_map(fn($i) => $cpf[$i] * (11-$i), range(0,8))) + $d1 * 2;
        $d2 = ($s2 * 10 % 11) % 10;
        $cpf .= $d1 . $d2;
    } while (preg_match('/(\d)\1{10}/', $cpf));
    return $cpf;
}

// === MONTAR PAYLOAD PIX ===
$cpf = gerar_cpf();
$payload = '000201';
$payload .= '26' . str_pad(strlen($k = 'BR.GOV.BCB.PIX0111CPF' . $cpf), 2, '0', STR_PAD_LEFT) . $k;
$payload .= '520400005303986';
$payload .= '54' . str_pad(strlen($v = number_format($valor, 2, '.', '')), 2, '0', STR_PAD_LEFT) . $v;
$payload .= '5802BR59' . str_pad(strlen($nome), 2, '0', STR_PAD_LEFT) . $nome;
$payload .= '60' . str_pad(strlen($cidade), 2, '0', STR_PAD_LEFT) . $cidade;
$payload .= '62070503***6304';
$payload = substr_replace($payload, crc16_ccitt($payload), -4);

echo json_encode([
    'success' => true,
    'cpf' => $cpf,
    'cpf_formatado' => preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $cpf),
    'valor' => number_format($valor, 2, ',', '.'),
    'pix_copia_cola' => $payload
]);
?>