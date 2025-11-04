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

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: {
                            900: '#0a0a0a',
                            800: '#1a1a1a'
                        },
                        violet: {
                            600: '#7c3aed',
                            700: '#6d28d9'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
        .glow-effect {
            box-shadow: 0 0 20px rgba(124, 58, 237, 0.5);
        }
        .input-focus:focus {
            box-shadow: 0 0 0 2px rgba(124, 58, 237, 0.5);
        }
    </style>
</head>
<body class="bg-dark-900 text-white min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-dark-800 rounded-xl p-8 glow-effect">
        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <i data-feather="lock" class="w-12 h-12 text-violet-600"></i>
            </div>
            <h1 class="text-3xl font-bold mb-2">Bem-vindo!</h1>
            <h2>Stars Models</h2>
            <p class="text-gray-400">Entre para acessar sua conta</p>
        </div>

        <!-- 🔹 Formulário com action para o PHP -->
        <form class="space-y-6" action="login.php" method="POST">
            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-feather="mail" class="text-gray-500"></i>
                    </div>
                    <input type="email" id="email" name="email" required
                           class="input-focus pl-10 w-full bg-dark-900 border border-gray-700 rounded-lg py-3 px-4 focus:outline-none transition duration-200"
                           placeholder="voce@exemplo.com">
                </div>
            </div>

            <div>
                <label for="senha" class="block text-sm font-medium mb-1">Senha</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-feather="key" class="text-gray-500"></i>
                    </div>
                    <input type="password" id="senha" name="senha" required
                           class="input-focus pl-10 w-full bg-dark-900 border border-gray-700 rounded-lg py-3 px-4 focus:outline-none transition duration-200"
                           placeholder="••••••••">
                    <button type="button" id="toggleSenha" class="absolute right-3 top-3 text-gray-500 hover:text-white">
                        <i data-feather="eye"></i>
                    </button>
                </div>

                <div class="flex justify-end mt-2">
                    <a href="esqueceuasenha.html" class="text-sm text-violet-500 hover:text-violet-400">Esqueceu a senha?</a>
                </div>
            </div>

            <div class="flex items-center">
                <input id="lembre-me" type="checkbox"
                       class="h-4 w-4 text-violet-600 focus:ring-violet-500 border-gray-700 rounded bg-dark-900">
                <label for="lembre-me" class="ml-2 block text-sm text-gray-300">Lembrar-me</label>
            </div>

            <!-- 🔹 Botão que envia o formulário -->
            <button type="submit"
                    class="w-full bg-violet-600 hover:bg-violet-700 text-white font-medium py-3 px-4 rounded-lg transition duration-300 flex items-center justify-center space-x-2">
                <span>Entrar</span>
                <i data-feather="arrow-right"></i>
            </button>

            <!-- 🔹 Link corrigido para cadastro -->
            <div class="text-center text-sm text-gray-400">
                Não tem uma conta?
                <a href="cadastro.php" class="text-violet-500 hover:text-violet-400">Cadastrar</a>
            </div>
        </form>

        <div class="mt-8 pt-6 border-t border-gray-800">
            <p class="text-xs text-gray-500 text-center">ou continue com</p>
            <div class="flex justify-center space-x-4 mt-4">
                <button class="p-2 rounded-full bg-dark-900 hover:bg-gray-700 transition duration-200">
                    <i data-feather="github" class="w-5 h-5"></i>
                </button>
                <button class="p-2 rounded-full bg-dark-900 hover:bg-gray-700 transition duration-200">
                    <i data-feather="twitter" class="w-5 h-5 text-blue-400"></i>
                </button>
                <button class="p-2 rounded-full bg-dark-900 hover:bg-gray-700 transition duration-200">
                    <i data-feather="google" class="w-5 h-5 text-red-500"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
        feather.replace();

        const toggleSenha = document.getElementById('toggleSenha');
        const inputSenha = document.getElementById('senha');
        let mostrando = false;

        toggleSenha.addEventListener('click', function () {
            mostrando = !mostrando;
            inputSenha.type = mostrando ? 'text' : 'password';
            toggleSenha.innerHTML = mostrando 
                ? '<i data-feather="eye-off"></i>'
                : '<i data-feather="eye"></i>';
            feather.replace();
        });

        // Validação simples com animação
        document.querySelector('form').addEventListener('submit', function(e) {
            const inputs = document.querySelectorAll('input[required]');
            let valido = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.classList.add('animate-pulse');
                    setTimeout(() => input.classList.remove('animate-pulse'), 1000);
                    valido = false;
                }
            });

            if (!valido) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
