<?php
session_start();
// Se o usuário não estiver com o login correto,
// volta para a tela de login
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}
$usuario = $_SESSION['nome'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>🎄 Feliz Natal | Área do Usuário</title>
</head>
<body class="natal-vermelho">

    <div class="neve-fundo" aria-hidden="true"></div>

    <main class="cartao-vermelho-natal">
        <!-- Cabeçalho vermelho decorado -->
        <div class="cabecalho-vermelho">
            <div class="enfeites-pendurados">
                <span>🎄</span>
                <span>🔔</span>
                <span>⭐</span>
                <span>🎅</span>
                <span>⭐</span>
                <span>🔔</span>
                <span>🎄</span>
            </div>

            <div class="barra-superior">
                <span class="selo-natal">❄️ Boas Festas 2026</span>
                <form action="logout.php" method="post">
                    <button type="submit" class="btn-sair-vermelho">Sair</button>
                </form>
            </div>

            <div class="titulo-area">
                <h1>Feliz Natal, <span><?php echo htmlspecialchars($usuario); ?></span>!</h1>
                <p>✨ Que a magia do Natal ilumine o seu caminho ✨</p>
            </div>
        </div>

        <!-- Foto do Papai Noel no Trenó -->
        <div class="foto-destaque-vermelha">
            <div class="laco-foto">🎀</div>
            <img src="imagem/papai-noel.webp" alt="Papai Noel sorrindo em seu trenó dourado e vermelho puxado por duas renas com enfeites de Natal ao fundo">
        </div>

        <!-- Mensagem de Boas Festas -->
        <article class="mensagem-vermelha">
            <p>
                Neste clima especial de fim de ano, desejamos a você e à sua família um Natal repleto de paz, 
                união e muita alegria. Que o Ano-Novo chegue trazendo saúde, prosperidade, novas conquistas 
                e muitos motivos para comemorar! 🎁🌟
            </p>
        </article>

        <footer class="rodape-vermelho">
            <span>🦌 🛷 🎁 Boas Festas e um Próspero Ano-Novo! 🎁 🛷 🦌</span>
        </footer>
    </main>

</body>
</html>
