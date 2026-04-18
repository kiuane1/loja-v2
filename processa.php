<?php
/**
 * MAISON D'OR - PROCESSA CHECKOUT
 * Recebe dados do formulário via POST e exibe confirmação.
 * VERSÃO SIMPLIFICADA: apenas valida e mostra mensagem.
 */

// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recebe e limpa dados do formulário (previne XSS)
    // htmlspecialchars() converte caracteres especiais para HTML seguro
    $nome = htmlspecialchars($_POST['nome']);
    $email = htmlspecialchars($_POST['email']);
    $pagamento = htmlspecialchars($_POST['pagamento']);
    
    // Validação mínima: campos obrigatórios preenchidos?
    if (empty($nome) || empty($email)) {
        // Se faltar dado, volta para checkout com erro
        echo "<script>alert('Preencha todos os campos'); window.history.back();</script>";
        exit;
    }
    
    // SE TUDO OK: exibe confirmação simples
    // Em produção: salvar no banco, processar pagamento, enviar e-mail
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Pedido Confirmado</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <style>
        /* Estilo mínimo para página de confirmação */
        .ok { text-align:center; padding:100px 20px; }
        .ok h2 { color:#2e7d32; margin-bottom:20px; }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="index.html" class="logo">Maison d'Or</a>
        </nav>
    </header>
    
    <div class="ok">
        <h2>✓ Pedido Confirmado!</h2>
        <p>Obrigado, <?php echo $nome; ?>!</p>
        <p>Confirmação enviada para: <?php echo $email; ?></p>
        <p style="margin-top:30px">
            <a href="index.html" class="btn">Voltar à Loja</a>
        </p>
    </div>
</body>
</html>
<?php
} else {
    // Se acessar direto sem enviar form, redireciona
    header("Location: checkout.html");
}
?>