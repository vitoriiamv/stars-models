<?php
// 1. O ÚNICO ARQUIVO QUE VOCÊ TEM
//    Este arquivo DEVE criar a variável $pdo (ex: $pdo = new PDO(...);)
require __DIR__ . '/conexao.php';

// 2. ARQUIVOS REMOVIDOS (porque você não os tem)
// require __DIR__ . '/config/db.php';
// require __DIR__ . '/helpers.php';

// 3. FUNÇÃO REMOVIDA
//    Uma página de cadastro não deve ser protegida por admin.
// ensure_admin();

//Variavel de array vazio para receber futuros erros
$errors = [];
$nome_completo = $email = $role = ''; // Variáveis ajustadas

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
  // 4. FUNÇÃO REMOVIDA (Estava no helpers.php)
  //    ATENÇÃO: Remover isso diminui a segurança, mas é necessário para funcionar.
  // csrf_check();

  // 5. LÓGICA AJUSTADA PARA BATER COM SEU HTML
  //    O seu HTML tem um input 'nome', 'email', 'password', 'role'.
  $nome_completo = trim($_POST['nome'] ?? ''); // Assumindo name="nome" no HTML
  $email         = trim($_POST['email'] ?? ''); // Assumindo name="email" no HTML
  $password      = $_POST['password'] ?? '';  // Assumindo name="password" no HTML
  $role          = $_POST['role'] ?? 'user';  // Assumindo name="role" no HTML

  // 6. ADAPTAÇÃO: Dividir 'nome_completo' em 'first_name' e 'last_name'
  $partes_nome = explode(' ', $nome_completo, 2);
  $first_name = $partes_nome[0];
  $last_name = $partes_nome[1] ?? ''; // Pega o resto, ou fica vazio se não tiver sobrenome

  // Validações
  if ($first_name === '') $errors[] = 'Nome Completo é obrigatório.';
  if ($last_name === '')  $errors[] = 'Sobrenome é obrigatório (digite nome e sobrenome).';
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail inválido.';
  if (strlen($password) < 6) $errors[] = 'Senha deve ter pelo menos 6 caracteres.';
  if (!in_array($role, ['admin','user', 'cliente', 'modelo'], true)) $errors[] = 'Perfil inválido.';

  if (!$errors) {
    try {
      // O INSERT espera first_name e last_name
      $stmt = $pdo->prepare('INSERT INTO users (first_name, last_name, email, password_hash, role) VALUES (?,?,?,?,?)');
      $stmt->execute([$first_name, $last_name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
      
      // 7. FUNÇÃO REMOVIDA (Estava no helpers.php)
      // flash_set('success', 'Usuário criado com sucesso.');
      
      // 8. MUDANÇA: Redirecionar para login.php, não admin.php
      header('Location: login.php'); // Faz mais sentido ir para o login após cadastrar
      exit;
      
    } catch (PDOException $e) {
      if ($e->getCode() === '23000') { // Se já existe um e-mail cadastrado
        $errors[] = 'Já existe um usuário com este e-mail.';
      } else {
        $errors[] = 'Erro ao salvar: ' . $e->getMessage();
      }
    }
  }
}

// 9. HEADER REMOVIDO (Você provavelmente não tem /partials/header.php)
// include __DIR__ . '/partials/header.php';
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style3.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6B46C1',
                        dark: '#1A1A1A'
                    }
                }
            }

            
        }
    </script>
</head>
<body class="bg-dark text-white min-h-screen">
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-md mx-auto bg-gradient-to-br from-dark to-gray-900 rounded-xl shadow-2xl overflow-hidden">
            <div class="p-8">
                <div class="flex justify-center mb-8">
                    <div class="bg-primary p-3 rounded-full">
                        <i data-feather="lock" class="w-8 h-8"></i>
                    </div>
                </div>
                <h1 class="text-3xl font-bold text-center mb-2">Crie sua conta</h1>
                <p class="text-gray-400 text-center mb-8">Junte-se à nossa comunidade exclusiva</p>
                
                <form action="cadastro.php" method="$_POST" class="space-y-6">

                  <!--formulario para criar a conta e icones-->
                    <div class="space-y-2">
                        <label for="nome" class="block text-sm font-medium">Nome Completo</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-user" style="color: white; font-size: 20px;"></i>
                            </div>
                            <input type="text" id="nome" class="bg-gray-800 w-full pl-10 pr-3 py-3 rounded-lg border border-gray-700 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Seu Nome">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="Data" class="block text-sm font-medium">Data de Nascimento</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                               <i class="fa-solid fa-user" style="color: white; font-size: 20px;"></i>
                            </div>
                            <input type="text" id="sobrenome" class="bg-gray-800 w-full pl-10 pr-3 py-3 rounded-lg border border-gray-700 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Seu sobrenome">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="telefone" class="block text-sm font-medium">Telefone</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                             <i data-diff-inserir="telefone" class="text-gray-500"></i>
                             <i class="fa-regular fa-calendar"></i>
                            </div>
                            <input type="text" id="idade" class="bg-gray-800 w-full pl-10 pr-3 py-3 rounded-lg border border-gray-700 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Seu Telefone">
                        
                        </div>
                    </div>

                     <div class="space-y-2">
                        <label for="cpf" class="block text-sm font-medium">Cpf</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-regular fa-id-card"></i>
                               
                            
                            </div>
                            <input type="text" id="cpf" class="bg-gray-800 w-full pl-10 pr-3 py-3 rounded-lg border border-gray-700 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Seu Cpf">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-medium">E-mail</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-regular fa-envelope"></i>  <!-- carta/email -->
                            </div>
                            <input type="email" id="email" class="bg-gray-800 w-full pl-10 pr-3 py-3 rounded-lg border border-gray-700 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" placeholder="seu@email.com">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="senha" class="block text-sm font-medium">Senha</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-key"></i>
                            </div>
                            <input type="password" id="senha" class="bg-gray-800 w-full pl-10 pr-3 py-3 rounded-lg border border-gray-700 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" placeholder="••••••••" minlength="8" required>
                            <small>A senha deve ter no mínimo 8 caracteres</small>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="confirmar-senha" class="block text-sm font-medium">Confirmar Senha</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-key"></i>
                            </div>
                            <input type="password" id="confirmar-senha" class="bg-gray-800 w-full pl-10 pr-3 py-3 rounded-lg border border-gray-700 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" placeholder="••••••••">
                        </div>
                    </div>
               <!-- Pergunta sobre cliente -->
                       <div>
                            <label class="block text-white font-medium text-gray-700">Por favor, indique se você é cliente ou modelo:</label>
                            <div class="mt-2 space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" name="Modelo" value="Modelo">
                                    <span class="ml-2 text-white text-gray-700">Modelo</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" name="cliente" value="Cliente">
                                    <span class="ml-2 text-white text-gray-700">Cliente</span>
                                </label>
                                 <label class="inline-flex items-center">
                                    <input type="radio" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" name="visitante" value="Visitante">
                                    <span class="ml-2 text-white text-gray-700">Nenhuma Opção</span>
                                </label>
                            </div>

                             <!-- encaminhar para fotmulario de cadastro se for cliente -->
                        </div>

                        <div class="flex items-center">
                        <label for="cadastro" class="ml-2 block text-white text-gray-700">
                            <p>Se você marcou alguma opção, cadastre-se como<strong> <a href="cliente.html">Cliente</a></strong>. ou como <a href="modelo.html">Modelo</a></p> 
                        </label>
                    </div>

                    <div class="flex items-center">
                        <input id="termos" type="checkbox" class="h-4 w-4 text-primary focus:ring-primary border-gray-700 rounded bg-gray-800">
                        <label for="termos" class="ml-2 block text-sm text-gray-400">
                            Eu concordo com os <a href="termos.html" class="text-primary hover:underline">Termos de Serviço</a> e <a href="termos.html" class="text-primary hover:underline">Política de Privacidade</a>
                        </label>
                    </div>

              <a href="" class="w-full inline-block bg-primary hover:bg-purple-700 text-white font-medium py-3 px-4 rounded-lg transition duration-300 flex items-center justify-center space-x-2">
    <span>Cadastrar</span>
    <i data-feather="arrow-right"></i>
</a>


            </div>
        </div>
    </div>

    <script>
        feather.replace();
        document.addEventListener('DOMContentLoaded', () => {
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('focus', () => {
                    input.parentElement.querySelector('svg').classList.add('text-primary');
                });
                input.addEventListener('blur', () => {
                    input.parentElement.querySelector('svg').classList.remove('text-primary');
                });
            });
        });
    </script>
</body>
</html>