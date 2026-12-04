<?php
session_start();
 
// se o usuario não estiver com o login correto,
// voltar para tela de login
if (!isset($_SESSION["usuario_id"])){
    header("Location: login.php");
    exit;
}

// Recupera o nome do usuário da sessão (com fallback caso a chave varie)
$nomeUsuario = $_SESSION["usuario_nome"] ?? $_SESSION["nome"] ?? "Visitante";
?>
 
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - Boas Festas</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Fundo natalino com degradê e enfeites */
        body {
            background-color: #143d29;
            background-image: 
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160' viewBox='0 0 160 160'%3E%3Cg fill='none'%3E%3Cpath d='M35 15 L20 40 L28 40 L15 62 L55 62 L42 40 L50 40 Z' fill='%23236b43' opacity='0.5'/%3E%3Crect x='32' y='62' width='6' height='8' fill='%235c3a21' opacity='0.5'/%3E%3Cpolygon points='120,18 123,27 132,27 125,33 128,42 120,36 112,42 115,33 108,27 117,27' fill='%23f4c430' opacity='0.45'/%3E%3Ccircle cx='125' cy='115' r='12' fill='%23c92a2a' opacity='0.45'/%3E%3Crect x='122' y='100' width='6' height='4' fill='%23f4c430' opacity='0.5'/%3E%3Cg stroke='%23ffffff' stroke-width='2' stroke-linecap='round' opacity='0.35'%3E%3Cline x1='35' y1='105' x2='35' y2='125'/%3E%3Cline x1='25' y1='115' x2='45' y2='115'/%3E%3Cline x1='28' y1='108' x2='42' y2='122'/%3E%3Cline x1='42' y1='108' x2='28' y2='122'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"),
                radial-gradient(circle at top, #1f5c3d 0%, #0d2b1d 100%);
            overflow-x: hidden;
        }

        /* Animação de neve caindo */
        .neve {
            position: fixed;
            top: -10%;
            color: #ffffff;
            user-select: none;
            pointer-events: none;
            z-index: 1;
            animation: cair linear infinite;
        }

        @keyframes cair {
            0% { transform: translateY(0) rotate(0deg); opacity: 0.9; }
            100% { transform: translateY(115vh) rotate(360deg); opacity: 0.2; }
        }

        .container {
            position: relative;
            z-index: 2;
            border-top: 6px solid #c92a2a;
        }

        /* Estilo do cartão de Boas Festas */
        .boas-festas {
            margin: 20px 0 24px;
            padding: 16px;
            background-color: #fdf8ee;
            border-left: 4px solid #d4a017;
            border-radius: 6px;
            color: #243247;
        }

        .boas-festas h2 {
            margin: 0 0 8px;
            font-size: 18px;
            color: #9e1c1c;
        }

        .boas-festas p {
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <!-- Flocos de neve decorativos -->
    <div class="neve" style="left: 10%; font-size: 20px; animation-duration: 8s;">❄</div>
    <div class="neve" style="left: 25%; font-size: 14px; animation-duration: 11s; animation-delay: 2s;">❅</div>
    <div class="neve" style="left: 42%; font-size: 24px; animation-duration: 9s; animation-delay: 4s;">❆</div>
    <div class="neve" style="left: 60%; font-size: 16px; animation-duration: 12s; animation-delay: 1s;">❄</div>
    <div class="neve" style="left: 78%; font-size: 22px; animation-duration: 10s; animation-delay: 3s;">❅</div>
    <div class="neve" style="left: 90%; font-size: 15px; animation-duration: 7s; animation-delay: 5s;">❆</div>

    <main class="container">
        <h1>🎄 Bem-vindo(a), <?= htmlspecialchars($nomeUsuario, ENT_QUOTES, 'UTF-8') ?>!</h1>
        <p>Você está logado no sistema.</p>

        <section class="boas-festas">
            <h2>✨ Boas Festas!</h2>
            <p>
                Que seu Natal seja iluminado e o Ano-Novo traga muita paz, saúde e realizações!
            </p>
        </section>

        <form action="logout.php" method="post">
            <button>Sair</button>
        </form>
    </main>
</body>
</html>