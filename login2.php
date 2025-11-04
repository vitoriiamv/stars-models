
<?php
// login.php
require 'conexao.php'; // Inclui a conexão 

$email = $_POST['email'];
$senha = $_POST['senha'];

// Consulta no banco usando a conexão $pdo
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($senha, $user['password_hash'])) {
    echo "Login realizado com sucesso!";
} else {
    echo "Email ou senha incorretos!";
}
?>

