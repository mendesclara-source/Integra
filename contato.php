<?php
// Recebe o formulário de contato, grava no MySQL e envia e-mail ao Scrum Master.

function voltar(string $status): void
{
    // Envio pelo JavaScript (fetch): responde JSON, sem recarregar a página
    if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => $status]);
        exit;
    }
    header('Location: index.html?contato=' . $status . '#contato', true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    voltar('erro');
}

// Campo escondido: só robôs preenchem
if (!empty($_POST['website'])) {
    voltar('ok');
}

$configFile = __DIR__ . '/config.php';
if (!is_file($configFile)) {
    error_log('contato.php: config.php não encontrado');
    voltar('erro');
}
$config = require $configFile;

// Remove quebras de linha para evitar injeção de cabeçalhos
$limpar = fn(string $v): string => trim(str_replace(["\r", "\n"], ' ', $v));

$nome     = $limpar((string) ($_POST['nome'] ?? ''));
$email    = $limpar((string) ($_POST['email'] ?? ''));
$assunto  = $limpar((string) ($_POST['assunto'] ?? ''));
$conteudo = trim((string) ($_POST['conteudo'] ?? ''));

if (
    $nome === '' || mb_strlen($nome) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150 ||
    $assunto === '' || mb_strlen($assunto) > 150 ||
    $conteudo === '' || mb_strlen($conteudo) > 5000
) {
    voltar('invalido');
}

// 1) Grava no banco
$pdo = null;
$id = null;
try {
    $pdo = new PDO(
        "mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4",
        $config['db_user'],
        $config['db_pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $stmt = $pdo->prepare(
        'INSERT INTO mensagens (nome, email, assunto, conteudo, ip) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([$nome, $email, $assunto, $conteudo, $_SERVER['REMOTE_ADDR'] ?? null]);
    $id = $pdo->lastInsertId();
} catch (PDOException $e) {
    error_log('contato.php: erro no banco: ' . $e->getMessage());
}

// 2) Envia o e-mail
$corpo = "Nova mensagem pelo site da Integra+\n\n"
    . "Nome: {$nome}\n"
    . "E-mail: {$email}\n"
    . "Assunto: {$assunto}\n\n"
    . "Mensagem:\n{$conteudo}\n";

$headers = implode("\r\n", [
    'From: Integra+ <' . $config['mail_from'] . '>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
]);

$titulo = '=?UTF-8?B?' . base64_encode('[Site Integra+] ' . $assunto) . '?=';
$enviado = mail($config['mail_to'], $titulo, $corpo, $headers);

if (!$enviado) {
    error_log('contato.php: mail() falhou');
}

if ($pdo && $id) {
    try {
        $pdo->prepare('UPDATE mensagens SET email_enviado = ? WHERE id = ?')
            ->execute([$enviado ? 1 : 0, $id]);
    } catch (PDOException $e) {
        error_log('contato.php: erro ao atualizar envio: ' . $e->getMessage());
    }
}

// Sucesso se a mensagem chegou por pelo menos um dos caminhos
voltar(($enviado || $id) ? 'ok' : 'erro');
