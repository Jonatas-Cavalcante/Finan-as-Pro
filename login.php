<?php
session_start();

// Ativa a exibição de erros na tela para sabermos se o banco falhar
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$erro = '';

// Se o usuário já estiver logado, joga ele direto para dentro do painel
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

// Verifica se o arquivo de conexão existe antes de tentar carregar
if (!file_exists('conexao.php')) {
    die("Erro Crítico: O arquivo 'conexao.php' não foi encontrado na pasta!");
}

require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_input = trim($_POST['login_input'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if (!empty($login_input) && !empty($senha)) {
        try {
            // Permite logar tanto digitando o e-mail quanto o nome de usuário
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :input OR username = :input");
            $stmt->execute(['input' => $login_input]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_username'] = $usuario['username'];
                header("Location: index.php");
                exit;
            } else {
                $erro = "Usuário/E-mail ou senha inválidos.";
            }
        } catch (PDOException $e) {
            $erro = "Erro no banco de dados: " . $e->getMessage();
        }
    } else {
        $erro = "Por favor, preencha todos os campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Finanças Pro</title>
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        body { 
            background-color: #0f172a; 
            color: #f8fafc; 
            display: flex; 
            height: 100vh; 
            align-items: center; 
            justify-content: center; 
        }
        .box-login { 
            background-color: #1e293b; 
            padding: 40px; 
            border-radius: 12px; 
            width: 100%; 
            max-width: 400px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.4); 
            border: 1px solid #334155; 
        }
        h2 { 
            text-align: center; 
            margin-bottom: 24px; 
            color: #38bdf8; 
            font-size: 24px;
        }
        .campo { 
            margin-bottom: 20px; 
        }
        label { 
            display: block; 
            font-size: 14px; 
            margin-bottom: 8px; 
            color: #94a3b8; 
            font-weight: 600;
        }
        input { 
            width: 100%; 
            padding: 12px; 
            background-color: #0f172a; 
            border: 1px solid #334155; 
            border-radius: 6px; 
            color: #fff; 
            outline: none; 
            font-size: 14px;
            transition: border-color 0.2s;
        }
        input:focus { 
            border-color: #38bdf8; 
        }
        button { 
            width: 100%; 
            padding: 12px; 
            background-color: #38bdf8; 
            border: none; 
            color: #0f172a; 
            font-weight: bold; 
            border-radius: 6px; 
            cursor: pointer; 
            transition: 0.2s; 
            font-size: 15px; 
            margin-top: 5px;
        }
        button:hover { 
            background-color: #0ea5e9; 
        }
        .erro { 
            background-color: rgba(248, 113, 113, 0.1);
            color: #f87171; 
            border: 1px solid rgba(248, 113, 113, 0.2);
            padding: 10px;
            border-radius: 6px;
            text-align: center; 
            margin-bottom: 20px; 
            font-size: 14px; 
        }
        .divisor {
            text-align: center;
            margin: 20px 0;
            color: #475569;
            font-size: 13px;
            position: relative;
        }
        .btn-cadastro {
            display: block;
            text-align: center;
            width: 100%;
            padding: 11px;
            background-color: transparent;
            border: 1px solid #334155;
            color: #38bdf8;
            text-decoration: none;
            font-weight: bold;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.2s;
        }
        .btn-cadastro:hover {
            background-color: rgba(56, 189, 248, 0.1);
            border-color: #38bdf8;
        }
    </style>
</head>
<body>

    <div class="box-login">
        <h2>💰 Finanças Pro</h2>
        
        <?php if(!empty($erro)): ?>
            <div class="erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="campo">
                <label>E-mail ou Nome de Usuário</label>
                <input type="text" name="login_input" required placeholder="Ex: jonatas_dev ou seu@email.com">
            </div>
            <div class="campo">
                <label>Senha</label>
                <input type="password" name="senha" required placeholder="******">
            </div>
            <button type="submit">Entrar no Sistema</button>
        </form>

        <div class="divisor">ou</div>

        <!-- Botão de cadastro solicitado -->
        <a href="cadastro.php" class="btn-cadastro">Criar Nova Conta</a>
    </div>

</body>
</html>