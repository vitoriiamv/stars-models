<?php
require 'conexao.php'; // arquivo com a conexão PDO

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome_completo'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $mensagem = $_POST['mensagem'];

    $sql = "INSERT INTO contatos (nome_completo, email, telefone, mensagem) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $email, $telefone, $mensagem]);

    echo "Mensagem enviada com sucesso!";
}
?>
