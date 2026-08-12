<?php

session_start();

include "conexao.php";


/*
|--------------------------------------------------------------------------
| VERIFICAR LOGIN
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["usuario_id"])) {

    header("Location: index.html");
    exit;

}


/*
|--------------------------------------------------------------------------
| PEGAR ID DO USUÁRIO
|--------------------------------------------------------------------------
*/

$id = $_SESSION["usuario_id"];


/*
|--------------------------------------------------------------------------
| BUSCAR DADOS DO USUÁRIO
|--------------------------------------------------------------------------
*/

$sql = "SELECT id, nome, email, data_cadastro, foto_perfil
        FROM usuarios
        WHERE id = ?";


$stmt = $conexao->prepare($sql);

$stmt->bind_param("i", $id);

$stmt->execute();

$resultado = $stmt->get_result();


/*
|--------------------------------------------------------------------------
| VERIFICAR USUÁRIO
|--------------------------------------------------------------------------
*/

if ($resultado->num_rows !== 1) {

    session_destroy();

    header("Location: index.html");

    exit;

}


$usuario = $resultado->fetch_assoc();


/*
|--------------------------------------------------------------------------
| DADOS DO USUÁRIO
|--------------------------------------------------------------------------
*/

$nome = $usuario["nome"];

$email = $usuario["email"];

$id_usuario = $usuario["id"];

$data_cadastro = $usuario["data_cadastro"];

$foto_perfil = $usuario["foto_perfil"];


/*
|--------------------------------------------------------------------------
| FORMATAR DATA
|--------------------------------------------------------------------------
*/

$data_formatada = date(
    "d/m/Y",
    strtotime($data_cadastro)
);


$stmt->close();

$conexao->close();

?>


<!DOCTYPE html>

<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>NEXUS | Meu Perfil</title>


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

            font-family:
                Arial,
                Helvetica,
                sans-serif;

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
           FUNDO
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

            background:
                rgba(10, 13, 27, 0.92);

            border-right:
                1px solid rgba(255,255,255,0.07);

            display: flex;

            flex-direction: column;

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

            background:
                rgba(99,102,241,0.10);

            transform:
                translateX(3px);

        }


        .menu a.ativo {

            color: white;

            background:
                linear-gradient(
                    90deg,
                    rgba(99,102,241,0.22),
                    rgba(99,102,241,0.05)
                );

            border-left:
                3px solid #6366f1;

        }


        .menu-icon {

            width: 22px;

            text-align: center;

            font-size: 17px;

        }


        /* =====================================================
           PARTE INFERIOR
        ===================================================== */

        .sidebar-bottom {

            margin-top: auto;

        }


        .usuario-mini {

            padding: 15px;

            margin-bottom: 12px;

            border-radius: 14px;

            background:
                rgba(255,255,255,0.035);

            border:
                1px solid rgba(255,255,255,0.06);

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

            background:
                rgba(248,113,113,0.08);

        }


        /* =====================================================
           CONTEÚDO
        ===================================================== */

        .conteudo {

            flex: 1;

            padding: 35px;

            max-width: 1400px;

        }


        /* =====================================================
           CABEÇALHO
        ===================================================== */

        .cabecalho {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 30px;

        }


        .cabecalho h1 {

            font-size: 27px;

            margin-bottom: 7px;

        }


        .cabecalho p {

            color: #6b7280;

            font-size: 13px;

        }


        .voltar {

            color: #818cf8;

            text-decoration: none;

            font-size: 12px;

            padding: 10px 15px;

            border-radius: 10px;

            border:
                1px solid rgba(129,140,248,0.15);

            background:
                rgba(99,102,241,0.05);

            transition: 0.25s;

        }


        .voltar:hover {

            background:
                rgba(99,102,241,0.12);

            transform:
                translateY(-2px);

        }


        /* =====================================================
           GRID
        ===================================================== */

        .perfil-grid {

            display: grid;

            grid-template-columns:
                330px 1fr;

            gap: 20px;

        }


        /* =====================================================
           CARTÃO DO PERFIL
        ===================================================== */

        .cartao-perfil {

            padding: 30px;

            border-radius: 20px;

            background:
                rgba(255,255,255,0.035);

            border:
                1px solid rgba(255,255,255,0.06);

            text-align: center;

        }


        /* =====================================================
           AVATAR
        ===================================================== */

        .avatar {

            width: 105px;

            height: 105px;

            margin: 0 auto 20px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            overflow: hidden;

            background:
                linear-gradient(
                    135deg,
                    #4f46e5,
                    #8b5cf6
                );

            border:
                4px solid rgba(255,255,255,0.08);

            box-shadow:
                0 15px 40px rgba(79,70,229,0.3);

            font-size: 38px;

        }


        /* =====================================================
           IMAGEM DO PERFIL
        ===================================================== */

        .avatar img {

            width: 100%;

            height: 100%;

            object-fit: cover;

            display: block;

        }


        .cartao-perfil h2 {

            font-size: 20px;

            margin-bottom: 7px;

        }


        .cartao-perfil .email {

            color: #6b7280;

            font-size: 12px;

            word-break: break-word;

        }


        /* =====================================================
           STATUS
        ===================================================== */

        .status-conta {

            display: inline-flex;

            align-items: center;

            gap: 7px;

            margin-top: 18px;

            padding: 7px 12px;

            border-radius: 20px;

            background:
                rgba(74,222,128,0.08);

            color: #4ade80;

            font-size: 10px;

            font-weight: bold;

        }


        .bolinha {

            width: 6px;

            height: 6px;

            border-radius: 50%;

            background: #4ade80;

            box-shadow:
                0 0 8px #4ade80;

        }


        /* =====================================================
           BOTÃO EDITAR
        ===================================================== */

        .editar {

            display: block;

            margin-top: 25px;

            padding: 12px;

            border-radius: 11px;

            background:
                linear-gradient(
                    135deg,
                    #4f46e5,
                    #7c3aed
                );

            color: white;

            text-decoration: none;

            font-size: 12px;

            font-weight: bold;

            box-shadow:
                0 8px 20px rgba(79,70,229,0.22);

            transition: 0.25s;

        }


        .editar:hover {

            transform:
                translateY(-2px);

            box-shadow:
                0 12px 25px rgba(79,70,229,0.3);

        }


        /* =====================================================
           INFORMAÇÕES
        ===================================================== */

        .informacoes {

            display: grid;

            gap: 20px;

        }


        .painel {

            padding: 25px;

            border-radius: 18px;

            background:
                rgba(255,255,255,0.035);

            border:
                1px solid rgba(255,255,255,0.06);

        }


        .painel h3 {

            font-size: 15px;

            margin-bottom: 20px;

        }


        /* =====================================================
           LINHAS
        ===================================================== */

        .informacao {

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 15px 0;

            border-bottom:
                1px solid rgba(255,255,255,0.05);

        }


        .informacao:last-child {

            border-bottom: none;

        }


        .info-esquerda {

            display: flex;

            align-items: center;

            gap: 12px;

        }


        .info-icon {

            width: 36px;

            height: 36px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 10px;

            background:
                rgba(99,102,241,0.10);

        }


        .info-label {

            color: #6b7280;

            font-size: 10px;

            margin-bottom: 4px;

        }


        .info-valor {

            font-size: 12px;

            font-weight: bold;

        }


        /* =====================================================
           SEGURANÇA
        ===================================================== */

        .seguranca-box {

            display: flex;

            align-items: center;

            gap: 15px;

            padding: 18px;

            border-radius: 13px;

            background:
                rgba(74,222,128,0.045);

            border:
                1px solid rgba(74,222,128,0.10);

        }


        .seguranca-icon {

            width: 42px;

            height: 42px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 11px;

            background:
                rgba(74,222,128,0.08);

            font-size: 19px;

        }


        .seguranca-box strong {

            display: block;

            font-size: 12px;

            margin-bottom: 4px;

        }


        .seguranca-box span {

            color: #6b7280;

            font-size: 10px;

        }


        /* =====================================================
           RESPONSIVIDADE
        ===================================================== */

        @media (max-width: 900px) {

            .perfil-grid {

                grid-template-columns: 1fr;

            }

        }


        @media (max-width: 850px) {

            .sidebar {

                width: 75px;

                padding:
                    20px 10px;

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


            .sair {

                justify-content: center;

            }


            .conteudo {

                padding: 25px;

            }

        }


        @media (max-width: 600px) {

            .conteudo {

                padding: 20px 15px;

            }


            .cabecalho {

                align-items: flex-start;

            }


            .cabecalho h1 {

                font-size: 22px;

            }


            .voltar {

                display: none;

            }

        }


    </style>

</head>


<body>


    <div class="background-grid"></div>


    <div class="layout">


        <!-- =================================================
             SIDEBAR
        ================================================== -->

        <aside class="sidebar">


            <div class="logo">

                <div class="logo-icon">
                    ◆
                </div>

                <h2>
                    NE<span>X</span>US
                </h2>

            </div>


            <div class="menu-titulo">
                PRINCIPAL
            </div>


            <nav class="menu">


                <a href="home.php">

                    <div class="menu-icon">
                        🏠
                    </div>

                    <span>
                        Início
                    </span>

                </a>


                <a
                    href="perfil.php"
                    class="ativo"
                >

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


            <div class="sidebar-bottom">


                <div class="usuario-mini">

                    <strong>

                        <?php
                        echo htmlspecialchars($nome);
                        ?>

                    </strong>

                    <span>

                        <?php
                        echo htmlspecialchars($email);
                        ?>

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


            <header class="cabecalho">

                <div>

                    <h1>
                        Meu perfil
                    </h1>

                    <p>
                        Gerencie e visualize as informações da sua conta.
                    </p>

                </div>


                <a
                    href="home.php"
                    class="voltar"
                >
                    ← Voltar ao início
                </a>

            </header>



            <div class="perfil-grid">


                <!-- =================================================
                     CARTÃO DO PERFIL
                ================================================== -->

                <section class="cartao-perfil">


                    <div class="avatar">


                        <?php if (!empty($foto_perfil)): ?>


                            <img
                                src="<?php
                                echo htmlspecialchars($foto_perfil);
                                ?>"
                                alt="Foto de perfil"
                            >


                        <?php else: ?>


                            👤


                        <?php endif; ?>


                    </div>


                    <h2>

                        <?php
                        echo htmlspecialchars($nome);
                        ?>

                    </h2>


                    <div class="email">

                        <?php
                        echo htmlspecialchars($email);
                        ?>

                    </div>


                    <div class="status-conta">

                        <div class="bolinha"></div>

                        CONTA ATIVA

                    </div>


                    <a
                        href="editar_perfil.php"
                        class="editar"
                    >
                        ✏️ Editar perfil
                    </a>


                </section>



                <!-- =================================================
                     INFORMAÇÕES
                ================================================== -->

                <section class="informacoes">


                    <div class="painel">


                        <h3>
                            📋 Informações da conta
                        </h3>


                        <!-- ID -->

                        <div class="informacao">

                            <div class="info-esquerda">

                                <div class="info-icon">
                                    🆔
                                </div>

                                <div>

                                    <div class="info-label">
                                        ID DA CONTA
                                    </div>

                                    <div class="info-valor">

                                        #

                                        <?php
                                        echo htmlspecialchars(
                                            $id_usuario
                                        );
                                        ?>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- NOME -->

                        <div class="informacao">

                            <div class="info-esquerda">

                                <div class="info-icon">
                                    👤
                                </div>

                                <div>

                                    <div class="info-label">
                                        NOME COMPLETO
                                    </div>

                                    <div class="info-valor">

                                        <?php
                                        echo htmlspecialchars($nome);
                                        ?>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- EMAIL -->

                        <div class="informacao">

                            <div class="info-esquerda">

                                <div class="info-icon">
                                    📧
                                </div>

                                <div>

                                    <div class="info-label">
                                        E-MAIL
                                    </div>

                                    <div class="info-valor">

                                        <?php
                                        echo htmlspecialchars($email);
                                        ?>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- DATA -->

                        <div class="informacao">

                            <div class="info-esquerda">

                                <div class="info-icon">
                                    📅
                                </div>

                                <div>

                                    <div class="info-label">
                                        DATA DE CADASTRO
                                    </div>

                                    <div class="info-valor">

                                        <?php
                                        echo htmlspecialchars(
                                            $data_formatada
                                        );
                                        ?>

                                    </div>

                                </div>

                            </div>

                        </div>


                    </div>



                    <!-- =================================================
                         SEGURANÇA
                    ================================================== -->

                    <div class="painel">


                        <h3>
                            🔐 Segurança da conta
                        </h3>


                        <div class="seguranca-box">


                            <div class="seguranca-icon">
                                🛡️
                            </div>


                            <div>

                                <strong>
                                    Conta protegida
                                </strong>

                                <span>
                                    Sua senha é armazenada
                                    de forma segura utilizando hash.
                                </span>

                            </div>


                        </div>


                    </div>


                </section>


            </div>


        </main>


    </div>


</body>

</html>