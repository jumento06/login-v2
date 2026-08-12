<?php

session_start();

/*
|--------------------------------------------------------------------------
| VERIFICAR SE O USUÁRIO ESTÁ LOGADO
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["usuario_id"])) {

    header("Location: index.html");
    exit;

}


/*
|--------------------------------------------------------------------------
| DADOS DO USUÁRIO
|--------------------------------------------------------------------------
*/

$nome = $_SESSION["usuario_nome"] ?? "Usuário";
$email = $_SESSION["usuario_email"] ?? "";

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NEXUS | Início</title>


    <style>

        /* =====================================================
           CONFIGURAÇÕES GERAIS
        ===================================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {

            font-family: Arial, Helvetica, sans-serif;

            min-height: 100vh;

            background:
                radial-gradient(
                    circle at 15% 20%,
                    rgba(99, 102, 241, 0.16),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 85% 80%,
                    rgba(139, 92, 246, 0.12),
                    transparent 30%
                ),
                #080b18;

            color: white;

            overflow-x: hidden;

        }


        /* =====================================================
           GRID DO FUNDO
        ===================================================== */

        .background-grid {

            position: fixed;

            inset: 0;

            background-image:
                linear-gradient(
                    rgba(255,255,255,0.018) 1px,
                    transparent 1px
                ),
                linear-gradient(
                    90deg,
                    rgba(255,255,255,0.018) 1px,
                    transparent 1px
                );

            background-size: 50px 50px;

            pointer-events: none;

            z-index: 0;

        }


        /* =====================================================
           LAYOUT
        ===================================================== */

        .layout {

            position: relative;

            z-index: 1;

            display: flex;

            min-height: 100vh;

        }


        /* =====================================================
           SIDEBAR
        ===================================================== */

        .sidebar {

            width: 255px;

            min-height: 100vh;

            padding: 25px 18px;

            background: rgba(10, 13, 27, 0.92);

            border-right: 1px solid rgba(255,255,255,0.07);

            display: flex;

            flex-direction: column;

            transition: 0.3s;

        }


        /* =====================================================
           LOGO
        ===================================================== */

        .logo {

            display: flex;

            align-items: center;

            gap: 11px;

            padding: 8px 10px;

            margin-bottom: 40px;

        }


        .logo-icon {

            width: 42px;

            height: 42px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 12px;

            background:
                linear-gradient(
                    135deg,
                    #6366f1,
                    #8b5cf6
                );

            box-shadow:
                0 8px 25px rgba(99,102,241,0.3);

            font-size: 19px;

        }


        .logo h2 {

            font-size: 21px;

            letter-spacing: 2px;

        }


        .logo span {

            color: #818cf8;

        }


        /* =====================================================
           MENU
        ===================================================== */

        .menu-titulo {

            color: #4b5563;

            font-size: 10px;

            font-weight: bold;

            letter-spacing: 1.5px;

            padding: 0 12px;

            margin-bottom: 10px;

        }


        .menu {

            display: flex;

            flex-direction: column;

            gap: 5px;

        }


        .menu a {

            display: flex;

            align-items: center;

            gap: 13px;

            padding: 13px 14px;

            border-radius: 11px;

            color: #8b92a5;

            text-decoration: none;

            font-size: 13px;

            transition: 0.25s;

        }


        .menu a:hover {

            color: white;

            background: rgba(99,102,241,0.10);

            transform: translateX(3px);

        }


        .menu a.ativo {

            color: white;

            background:
                linear-gradient(
                    90deg,
                    rgba(99,102,241,0.22),
                    rgba(99,102,241,0.05)
                );

            border-left: 3px solid #6366f1;

        }


        .menu-icon {

            width: 22px;

            text-align: center;

            font-size: 17px;

        }


        /* =====================================================
           PARTE INFERIOR DO MENU
        ===================================================== */

        .sidebar-bottom {

            margin-top: auto;

        }


        .usuario-mini {

            padding: 15px;

            margin-bottom: 12px;

            border-radius: 14px;

            background: rgba(255,255,255,0.035);

            border: 1px solid rgba(255,255,255,0.06);

        }


        .usuario-mini strong {

            display: block;

            font-size: 12px;

            margin-bottom: 4px;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;

        }


        .usuario-mini span {

            display: block;

            color: #6b7280;

            font-size: 10px;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;

        }


        .sair {

            display: flex;

            align-items: center;

            gap: 12px;

            width: 100%;

            padding: 12px 14px;

            border-radius: 11px;

            color: #f87171;

            text-decoration: none;

            font-size: 13px;

            transition: 0.25s;

        }


        .sair:hover {

            background: rgba(248,113,113,0.08);

        }


        /* =====================================================
           CONTEÚDO PRINCIPAL
        ===================================================== */

        .conteudo {

            flex: 1;

            padding: 35px;

            max-width: 1500px;

        }


        /* =====================================================
           TOPO
        ===================================================== */

        .topo {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 30px;

        }


        .topo h1 {

            font-size: 27px;

            margin-bottom: 7px;

        }


        .topo h1 span {

            background:
                linear-gradient(
                    90deg,
                    #818cf8,
                    #a78bfa
                );

            -webkit-background-clip: text;

            -webkit-text-fill-color: transparent;

        }


        .topo p {

            color: #6b7280;

            font-size: 13px;

        }


        .data {

            padding: 10px 15px;

            border-radius: 10px;

            background: rgba(255,255,255,0.035);

            border: 1px solid rgba(255,255,255,0.06);

            color: #9ca3af;

            font-size: 12px;

        }


        /* =====================================================
           BANNER
        ===================================================== */

        .banner {

            position: relative;

            overflow: hidden;

            padding: 30px;

            margin-bottom: 25px;

            border-radius: 20px;

            background:
                linear-gradient(
                    120deg,
                    rgba(79,70,229,0.28),
                    rgba(124,58,237,0.12)
                );

            border: 1px solid rgba(129,140,248,0.15);

        }


        .banner::after {

            content: "◆";

            position: absolute;

            right: 45px;

            top: 15px;

            font-size: 130px;

            color: rgba(129,140,248,0.05);

            transform: rotate(20deg);

        }


        .banner h2 {

            font-size: 22px;

            margin-bottom: 10px;

        }


        .banner p {

            color: #a1a8bb;

            font-size: 13px;

            line-height: 1.6;

            max-width: 600px;

        }


        /* =====================================================
           CARDS
        ===================================================== */

        .cards {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 15px;

            margin-bottom: 25px;

        }


        .card {

            padding: 20px;

            border-radius: 16px;

            background: rgba(255,255,255,0.035);

            border: 1px solid rgba(255,255,255,0.06);

            transition: 0.3s;

        }


        .card:hover {

            transform: translateY(-4px);

            border-color:
                rgba(129,140,248,0.2);

            background:
                rgba(99,102,241,0.055);

        }


        .card-top {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 18px;

        }


        .card-icon {

            width: 37px;

            height: 37px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 10px;

            background:
                rgba(99,102,241,0.12);

            font-size: 17px;

        }


        .status {

            color: #4ade80;

            font-size: 9px;

            font-weight: bold;

        }


        .card h3 {

            font-size: 13px;

            color: #9ca3af;

            margin-bottom: 7px;

        }


        .card strong {

            font-size: 20px;

        }


        /* =====================================================
           GRID INFERIOR
        ===================================================== */

        .inferior {

            display: grid;

            grid-template-columns: 1.4fr 1fr;

            gap: 20px;

        }


        .painel {

            padding: 23px;

            border-radius: 17px;

            background: rgba(255,255,255,0.035);

            border: 1px solid rgba(255,255,255,0.06);

        }


        .painel-titulo {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 20px;

        }


        .painel-titulo h3 {

            font-size: 15px;

        }


        .painel-titulo a {

            color: #818cf8;

            text-decoration: none;

            font-size: 11px;

        }


        .painel-titulo a:hover {

            color: #a5b4fc;

        }


        /* =====================================================
           NOTIFICAÇÕES
        ===================================================== */

        .notificacao {

            display: flex;

            align-items: center;

            gap: 13px;

            padding: 13px 0;

            border-bottom: 1px solid rgba(255,255,255,0.05);

        }


        .notificacao:last-child {

            border-bottom: none;

        }


        .notificacao-icon {

            width: 34px;

            height: 34px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 9px;

            background: rgba(99,102,241,0.1);

        }


        .notificacao strong {

            display: block;

            font-size: 12px;

            margin-bottom: 4px;

        }


        .notificacao span {

            color: #626a7e;

            font-size: 10px;

        }


        /* =====================================================
           ACESSOS RÁPIDOS
        ===================================================== */

        .atalhos {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 10px;

        }


        .atalho {

            padding: 17px;

            border-radius: 12px;

            background: rgba(255,255,255,0.025);

            border: 1px solid rgba(255,255,255,0.05);

            color: #d1d5db;

            text-decoration: none;

            transition: 0.25s;

        }


        .atalho:hover {

            background: rgba(99,102,241,0.09);

            border-color:
                rgba(129,140,248,0.2);

            transform: translateY(-2px);

        }


        .atalho-icon {

            font-size: 18px;

            margin-bottom: 9px;

        }


        .atalho strong {

            display: block;

            font-size: 11px;

            margin-bottom: 4px;

        }


        .atalho span {

            color: #626a7e;

            font-size: 9px;

        }


        /* =====================================================
           RESPONSIVIDADE
        ===================================================== */

        @media (max-width: 1100px) {

            .cards {

                grid-template-columns:
                    repeat(2, 1fr);

            }

        }


        @media (max-width: 850px) {

            .sidebar {

                width: 75px;

                padding: 20px 10px;

            }


            .logo {

                justify-content: center;

            }


            .logo h2,

            .menu-titulo,

            .menu a span,

            .usuario-mini,

            .sair span {

                display: none;

            }


            .menu a {

                justify-content: center;

                padding: 14px;

            }


            .menu-icon {

                font-size: 19px;

            }


            .sair {

                justify-content: center;

            }


            .conteudo {

                padding: 25px;

            }


            .inferior {

                grid-template-columns: 1fr;

            }

        }


        @media (max-width: 600px) {

            .conteudo {

                padding: 20px 15px;

            }


            .topo {

                align-items: flex-start;

            }


            .topo h1 {

                font-size: 22px;

            }


            .data {

                display: none;

            }


            .cards {

                grid-template-columns: 1fr 1fr;

                gap: 10px;

            }


            .banner {

                padding: 22px;

            }


            .banner h2 {

                font-size: 18px;

            }

        }


        @media (max-width: 430px) {

            .sidebar {

                width: 60px;

            }


            .cards {

                grid-template-columns: 1fr;

            }

        }

    </style>

</head>


<body>


    <!-- Fundo -->

    <div class="background-grid"></div>


    <!-- Layout -->

    <div class="layout">


        <!-- =================================================
             SIDEBAR
        ================================================== -->

        <aside class="sidebar">


            <!-- LOGO -->

            <div class="logo">

                <div class="logo-icon">
                    ◆
                </div>

                <h2>
                    NE<span>X</span>US
                </h2>

            </div>


            <!-- MENU -->

            <div class="menu-titulo">
                PRINCIPAL
            </div>


            <nav class="menu">


                <a
                    href="home.php"
                    class="ativo"
                >

                    <div class="menu-icon">
                        🏠
                    </div>

                    <span>
                        Início
                    </span>

                </a>


                <a href="perfil.php">

                    <div class="menu-icon">
                        👤
                    </div>

                    <span>
                        Meu perfil
                    </span>

                </a>


                <a href="notificacoes.php">

                    <div class="menu-icon">
                        🔔
                    </div>

                    <span>
                        Notificações
                    </span>

                </a>


                <a href="seguranca.php">

                    <div class="menu-icon">
                        🔐
                    </div>

                    <span>
                        Segurança
                    </span>

                </a>


                <a href="configuracoes.php">

                    <div class="menu-icon">
                        ⚙️
                    </div>

                    <span>
                        Configurações
                    </span>

                </a>


            </nav>


            <!-- PARTE INFERIOR -->

            <div class="sidebar-bottom">


                <div class="usuario-mini">

                    <strong>
                        <?php echo htmlspecialchars($nome); ?>
                    </strong>

                    <span>
                        <?php echo htmlspecialchars($email); ?>
                    </span>

                </div>


                <a
                    href="logout.php"
                    class="sair"
                >

                    <div class="menu-icon">
                        🚪
                    </div>

                    <span>
                        Sair da conta
                    </span>

                </a>

            </div>


        </aside>



        <!-- =================================================
             CONTEÚDO
        ================================================== -->

        <main class="conteudo">


            <!-- TOPO -->

            <header class="topo">

                <div>

                    <h1>
                        Olá,
                        <span>
                            <?php echo htmlspecialchars($nome); ?>
                        </span>
                        👋
                    </h1>

                    <p>
                        Aqui está o resumo da sua conta.
                    </p>

                </div>


                <div class="data">

                    📅
                    <span id="dataAtual">
                        Carregando...
                    </span>

                </div>

            </header>



            <!-- =================================================
                 BANNER
            ================================================== -->

            <section class="banner">

                <h2>
                    Bem-vindo à NEXUS
                </h2>

                <p>

                    Sua central pessoal está pronta.
                    Gerencie seu perfil, acompanhe suas
                    informações e mantenha sua conta
                    organizada em um único lugar.

                </p>

            </section>



            <!-- =================================================
                 CARDS
            ================================================== -->

            <section class="cards">


                <!-- CONTA -->

                <div class="card">

                    <div class="card-top">

                        <div class="card-icon">
                            👤
                        </div>

                        <div class="status">
                            ● ATIVA
                        </div>

                    </div>

                    <h3>
                        Status da conta
                    </h3>

                    <strong>
                        Ativa
                    </strong>

                </div>


                <!-- SEGURANÇA -->

                <div class="card">

                    <div class="card-top">

                        <div class="card-icon">
                            🔐
                        </div>

                        <div class="status">
                            ● SEGURO
                        </div>

                    </div>

                    <h3>
                        Segurança
                    </h3>

                    <strong>
                        Protegida
                    </strong>

                </div>


                <!-- PERFIL -->

                <div class="card">

                    <div class="card-top">

                        <div class="card-icon">
                            ✦
                        </div>

                    </div>

                    <h3>
                        Seu perfil
                    </h3>

                    <strong>
                        <?php echo htmlspecialchars($nome); ?>
                    </strong>

                </div>


                <!-- SESSÃO -->

                <div class="card">

                    <div class="card-top">

                        <div class="card-icon">
                            ⚡
                        </div>

                        <div class="status">
                            ● ONLINE
                        </div>

                    </div>

                    <h3>
                        Sessão
                    </h3>

                    <strong>
                        Ativa
                    </strong>

                </div>


            </section>



            <!-- =================================================
                 PARTE INFERIOR
            ================================================== -->

            <section class="inferior">


                <!-- NOTIFICAÇÕES -->

                <div class="painel">


                    <div class="painel-titulo">

                        <h3>
                            🔔 Atividade recente
                        </h3>

                        <a href="notificacoes.php">
                            Ver todas
                        </a>

                    </div>


                    <div class="notificacao">

                        <div class="notificacao-icon">
                            👋
                        </div>

                        <div>

                            <strong>
                                Bem-vindo à NEXUS!
                            </strong>

                            <span>
                                Sua conta está pronta para uso.
                            </span>

                        </div>

                    </div>


                    <div class="notificacao">

                        <div class="notificacao-icon">
                            🔐
                        </div>

                        <div>

                            <strong>
                                Conta protegida
                            </strong>

                            <span>
                                Seus dados estão protegidos.
                            </span>

                        </div>

                    </div>


                    <div class="notificacao">

                        <div class="notificacao-icon">
                            ✨
                        </div>

                        <div>

                            <strong>
                                Explore seu painel
                            </strong>

                            <span>
                                Conheça todas as funções da NEXUS.
                            </span>

                        </div>

                    </div>


                </div>



                <!-- ACESSOS RÁPIDOS -->

                <div class="painel">


                    <div class="painel-titulo">

                        <h3>
                            ⚡ Acessos rápidos
                        </h3>

                    </div>


                    <div class="atalhos">


                        <a
                            href="perfil.php"
                            class="atalho"
                        >

                            <div class="atalho-icon">
                                👤
                            </div>

                            <strong>
                                Meu perfil
                            </strong>

                            <span>
                                Ver seus dados
                            </span>

                        </a>


                        <a
                            href="configuracoes.php"
                            class="atalho"
                        >

                            <div class="atalho-icon">
                                ⚙️
                            </div>

                            <strong>
                                Configurações
                            </strong>

                            <span>
                                Personalizar conta
                            </span>

                        </a>


                        <a
                            href="seguranca.php"
                            class="atalho"
                        >

                            <div class="atalho-icon">
                                🔐
                            </div>

                            <strong>
                                Segurança
                            </strong>

                            <span>
                                Proteger conta
                            </span>

                        </a>


                        <a
                            href="notificacoes.php"
                            class="atalho"
                        >

                            <div class="atalho-icon">
                                🔔
                            </div>

                            <strong>
                                Notificações
                            </strong>

                            <span>
                                Ver atividades
                            </span>

                        </a>


                    </div>

                </div>


            </section>


        </main>

    </div>



    <!-- =====================================================
         JAVASCRIPT
    ====================================================== -->

    <script>


        /* =====================================================
           DATA E HORA
        ===================================================== */

        function atualizarData() {

            const agora = new Date();


            const opcoes = {

                weekday: "long",

                day: "numeric",

                month: "long"

            };


            let data = agora.toLocaleDateString(
                "pt-BR",
                opcoes
            );


            data =
                data.charAt(0).toUpperCase()
                + data.slice(1);


            document.getElementById("dataAtual")
                .innerHTML = data;

        }


        atualizarData();


        setInterval(
            atualizarData,
            60000
        );


    </script>


</body>

</html>