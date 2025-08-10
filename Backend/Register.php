<?php
include './db/connect.php';
// Dados do formulário
$nome  = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

// Validação mínima
if (!$nome || !$email || !$senha) {
    die("Por favor, preencha todos os campos.");
}

// Hash da senha (importantíssimo para segurança)
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);


try {
    // Preparar INSERT (evita SQL Injection)
    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)");

    // Executar
    $stmt->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':senha' => $senhaHash
    ]);

    echo "Usuário cadastrado com sucesso!";
} catch (PDOException $e) {
    echo "Erro ao cadastrar: " . $e->getMessage();
}
