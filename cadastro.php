<?php
require_once 'conexao.php';
$msg = '';
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirma_senha = $_POST['confirma_senha'] ?? '';

    if (!empty($nome) && !empty($username) && !empty($email) && !empty($cpf) && !empty($senha)) {
        if ($senha !== $confirma_senha) {
            $msg = "As senhas não conferem.";
        } elseif (strlen($senha) < 6) {
            $msg = "A senha deve ter no mínimo 6 caracteres.";
        } else {
            try {
                // Verifica duplicidade
                $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :e OR cpf = :c OR username = :u");
                $stmt->execute(['e' => $email, 'c' => $cpf, 'u' => $username]);
                
                if ($stmt->rowCount() > 0) {
                    $msg = "Usuário, E-mail ou CPF já cadastrado.";
                } else {
                    // Hash seguro de senha
                    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
                    
                    $sql = "INSERT INTO usuarios (nome, username, email, cpf, senha) VALUES (:n, :u, :e, :c, :s)";
                    $insert = $pdo->prepare($sql);
                    $insert->execute([
                        'n' => $nome,
                        'u' => $username,
                        'e' => $email,
                        'c' => $cpf,
                        's' => $senhaHash
                    ]);
                    $msg = "Cadastro realizado com sucesso! Redirecionando...";
                    $sucesso = true;
                    header("Refresh: 2; url=login.php");
                }
            } catch (PDOException $e) {
                $msg = "Erro ao cadastrar: " . $e->getMessage();
            }
        }
    } else {
        $msg = "Preencha todos os campos obrigatórios.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Finanças Pro</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #0f172a; color: #f8fafc; display: flex; min-height: 100vh; align-items: center; justify-content: center; padding: 20px; }
        .box-cadastro { background-color: #1e293b; padding: 35px; border-radius: 12px; width: 100%; max-width: 450px; box-shadow: 0 10px 25px rgba(0,0,0,0.4); border: 1px solid #334155; }
        h2 { text-align: center; margin-bottom: 20px; color: #38bdf8; }
        .campo { margin-bottom: 15px; }
        .linha-dupla { display: flex; gap: 15px; }
        .linha-dupla .campo { flex: 1; }
        label { display: block; font-size: 13px; margin-bottom: 6px; color: #94a3b8; font-weight: 600; }
        input { width: 100%; padding: 10px 12px; background-color: #0f172a; border: 1px solid #334155; border-radius: 6px; color: #fff; outline: none; font-size: 14px; }
        input:focus { border-color: #38bdf8; }
        button { width: 100%; padding: 12px; background-color: #10b981; border: none; color: #fff; font-weight: bold; border-radius: 6px; cursor: pointer; transition: 0.2s; font-size: 15px; margin-top: 10px; }
        button:hover { background-color: #059669; }
        .msg { padding: 10px; text-align: center; margin-bottom: 15px; font-size: 14px; border-radius: 6px; }
        .erro { background-color: rgba(248, 113, 113, 0.1); color: #f87171; border: 1px solid rgba(248, 113, 113, 0.2); }
        .sucesso { background-color: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2); }
        .link-login { display: block; text-align: center; margin-top: 15px; color: #38bdf8; text-decoration: none; font-size: 14px; }
        .link-login:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="box-cadastro">
        <h2>Criar Conta Financeira</h2>
        
        <?php if(!empty($msg)): ?>
            <div class="msg <?= $sucesso ? 'sucesso' : 'erro' ?>"><?= $msg ?></div>
        <?php endif; ?>

        <form action="cadastro.php" method="POST">
            <div class="campo">
                <label>Nome Completo</label>
                <input type="text" name="nome" required placeholder="Ex: Jônatas Cavalcante">
            </div>

            <div class="linha-dupla">
                <div class="campo">
                    <label>Nome de Usuário (Username)</label>
                    <input type="text" name="username" required placeholder="Ex: jonatas_dev">
                </div>
                <div class="campo">
                    <label>CPF</label>
                    <input type="text" name="cpf" id="cpf" required placeholder="000.000.000-00" maxlength="14">
                </div>
            </div>

            <div class="campo">
                <label>E-mail</label>
                <input type="email" name="email" required placeholder="Ex: suporte@email.com">
            </div>

            <div class="linha-dupla">
                <div class="campo">
                    <label>Senha</label>
                    <input type="password" name="senha" required placeholder="Mínimo 6 dígitos">
                </div>
                <div class="campo">
                    <label>Confirme a Senha</label>
                    <input type="password" name="confirma_senha" required placeholder="Repita a senha">
                </div>
            </div>

            <button type="submit">Finalizar Cadastro</button>
            <a href="login.php" class="link-login">Já tem uma conta? Faça login</a>
        </form>
    </div>

    <script>
        // Máscara simples de CPF em JS nativo
        document.getElementById('cpf').addEventListener('input', function (e) {
            var value = e.target.value.replace(/\D/g, '');
            value = value.replace(/^(\D{3})(\D)/, '$1.$2');
            value = value.replace(/^(\D{3})\.(\D{3})(\D)/, '$1.$2.$3');
            value = value.replace(/(\D{3})\.(\D{3})\.(\D{3})(\D)/, '$1.$2.$3-$4');
            e.target.value = value;
        });
    </script>
</body>
</html>