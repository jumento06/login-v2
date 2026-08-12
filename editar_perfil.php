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
| ID DO USUÁRIO
|--------------------------------------------------------------------------
*/

$id = $_SESSION["usuario_id"];


/*
|--------------------------------------------------------------------------
| BUSCAR DADOS ATUAIS
|--------------------------------------------------------------------------
*/

$sql = "SELECT id, nome, email, foto_perfil
        FROM usuarios
        WHERE id = ?";


$stmt = $conexao->prepare($sql);

$stmt->bind_param("i", $id);

$stmt->execute();

$resultado = $stmt->get_result();


if ($resultado->num_rows !== 1) {

    session_destroy();

    header("Location: index.html");

    exit;

}


$usuario = $resultado->fetch_assoc();

$stmt->close();


$nome = $usuario["nome"];

$email = $usuario["email"];

$foto_atual = $usuario["foto_perfil"];


/*
|--------------------------------------------------------------------------
| PROCESSAR FORMULÁRIO
|--------------------------------------------------------------------------
*/

$mensagem = "";

$tipo_mensagem = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {


    /*
    |--------------------------------------------------------------------------
    | RECEBER DADOS
    |--------------------------------------------------------------------------
    */

    $novo_nome = trim($_POST["nome"]);

    $novo_email = trim($_POST["email"]);


    /*
    |--------------------------------------------------------------------------
    | VALIDAR NOME
    |--------------------------------------------------------------------------
    */

    if (empty($novo_nome)) {

        $mensagem = "Digite seu nome.";

        $tipo_mensagem = "erro";

    }


    /*
    |--------------------------------------------------------------------------
    | VALIDAR E-MAIL
    |--------------------------------------------------------------------------
    */

    elseif (!filter_var($novo_email, FILTER_VALIDATE_EMAIL)) {

        $mensagem = "Digite um e-mail válido.";

        $tipo_mensagem = "erro";

    }


    else {


        /*
        |--------------------------------------------------------------------------
        | VERIFICAR E-MAIL DUPLICADO
        |--------------------------------------------------------------------------
        */

        $sql = "SELECT id
                FROM usuarios
                WHERE email = ?
                AND id != ?";


        $stmt = $conexao->prepare($sql);

        $stmt->bind_param(
            "si",
            $novo_email,
            $id
        );

        $stmt->execute();

        $resultado_email = $stmt->get_result();


        if ($resultado_email->num_rows > 0) {

            $mensagem = "Este e-mail já está sendo usado por outra conta.";

            $tipo_mensagem = "erro";

            $stmt->close();

        }


        else {

            $stmt->close();


            /*
            |--------------------------------------------------------------------------
            | FOTO
            |--------------------------------------------------------------------------
            */

            $novo_caminho_foto = $foto_atual;


            if (
                isset($_FILES["foto"]) &&
                $_FILES["foto"]["error"] !== UPLOAD_ERR_NO_FILE
            ) {


                /*
                |--------------------------------------------------------------------------
                | VERIFICAR ERRO DO UPLOAD
                |--------------------------------------------------------------------------
                */

                if ($_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {

                    $mensagem = "Erro ao enviar a imagem.";

                    $tipo_mensagem = "erro";

                }


                /*
                |--------------------------------------------------------------------------
                | TAMANHO
                |--------------------------------------------------------------------------
                */

                elseif ($_FILES["foto"]["size"] > 5 * 1024 * 1024) {

                    $mensagem = "A imagem deve ter no máximo 5 MB.";

                    $tipo_mensagem = "erro";

                }


                else {


                    /*
                    |--------------------------------------------------------------------------
                    | VERIFICAR MIME
                    |--------------------------------------------------------------------------
                    */

                    $tipos_permitidos = [
                        "image/jpeg" => "jpg",
                        "image/png"  => "png",
                        "image/webp" => "webp"
                    ];


                    $finfo = finfo_open(FILEINFO_MIME_TYPE);

                    $tipo_mime = finfo_file(
                        $finfo,
                        $_FILES["foto"]["tmp_name"]
                    );

                    finfo_close($finfo);


                    if (!array_key_exists($tipo_mime, $tipos_permitidos)) {

                        $mensagem = "Formato de imagem não permitido.";

                        $tipo_mensagem = "erro";

                    }


                    else {


                        /*
                        |--------------------------------------------------------------------------
                        | PASTA UPLOADS
                        |--------------------------------------------------------------------------
                        */

                        $pasta_uploads = __DIR__ . "/uploads/";


                        if (!is_dir($pasta_uploads)) {

                            mkdir(
                                $pasta_uploads,
                                0755,
                                true
                            );

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | GERAR NOME ÚNICO
                        |--------------------------------------------------------------------------
                        */

                        $extensao = $tipos_permitidos[$tipo_mime];

                        $nome_arquivo =
                            "perfil_" .
                            $id .
                            "_" .
                            time() .
                            "." .
                            $extensao;


                        $caminho_fisico =
                            $pasta_uploads .
                            $nome_arquivo;


                        $caminho_banco =
                            "uploads/" .
                            $nome_arquivo;


                        /*
                        |--------------------------------------------------------------------------
                        | MOVER IMAGEM
                        |--------------------------------------------------------------------------
                        */

                        if (
                            move_uploaded_file(
                                $_FILES["foto"]["tmp_name"],
                                $caminho_fisico
                            )
                        ) {

                            $novo_caminho_foto = $caminho_banco;


                            /*
                            |--------------------------------------------------------------------------
                            | APAGAR FOTO ANTIGA
                            |--------------------------------------------------------------------------
                            */

                            if (
                                !empty($foto_atual) &&
                                strpos($foto_atual, "uploads/") === 0
                            ) {

                                $foto_antiga =
                                    __DIR__ .
                                    "/" .
                                    $foto_atual;


                                if (
                                    file_exists($foto_antiga)
                                ) {

                                    unlink($foto_antiga);

                                }

                            }

                        }


                        else {

                            $mensagem =
                                "Não foi possível salvar a imagem.";

                            $tipo_mensagem = "erro";

                        }

                    }

                }

            }


            /*
            |--------------------------------------------------------------------------
            | ATUALIZAR BANCO
            |--------------------------------------------------------------------------
            */

            if ($tipo_mensagem !== "erro") {


                $sql = "UPDATE usuarios
                        SET nome = ?,
                            email = ?,
                            foto_perfil = ?
                        WHERE id = ?";


                $stmt = $conexao->prepare($sql);


                $stmt->bind_param(
                    "sssi",
                    $novo_nome,
                    $novo_email,
                    $novo_caminho_foto,
                    $id
                );


                if ($stmt->execute()) {


                    /*
                    |--------------------------------------------------------------------------
                    | ATUALIZAR SESSÃO
                    |--------------------------------------------------------------------------
                    */

                    $_SESSION["usuario_nome"] =
                        $novo_nome;

                    $_SESSION["usuario_email"] =
                        $novo_email;


                    /*
                    |--------------------------------------------------------------------------
                    | REDIRECIONAR
                    |--------------------------------------------------------------------------
                    */

                    header(
                        "Location: perfil.php?alteracao=sucesso"
                    );

                    exit;

                }


                else {

                    $mensagem =
                        "Erro ao atualizar seus dados.";

                    $tipo_mensagem = "erro";

                }


                $stmt->close();

            }

        }

    }

}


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

    <title>NEXUS | Editar Perfil</title>


    <style>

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
                    rgba(99,102,241,0.18),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 85% 80%,
                    rgba(139,92,246,0.13),
                    transparent 30%
                ),
                #080b18;

            color: white;

        }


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

        }


        .container {

            position: relative;

            z-index: 1;

            width: 100%;

            max-width: 850px;

            margin: auto;

            padding: 40px 20px;

        }


        .topo {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 25px;

        }


        .topo h1 {

            font-size: 27px;

        }


        .topo p {

            color: #6b7280;

            font-size: 13px;

            margin-top: 6px;

        }


        .voltar {

            text-decoration: none;

            color: #818cf8;

            padding: 10px 15px;

            border-radius: 10px;

            border:
                1px solid rgba(129,140,248,0.15);

            background:
                rgba(99,102,241,0.05);

            font-size: 12px;

            transition: 0.25s;

        }


        .voltar:hover {

            background:
                rgba(99,102,241,0.12);

        }


        .card {

            background:
                rgba(255,255,255,0.035);

            border:
                1px solid rgba(255,255,255,0.07);

            border-radius: 20px;

            padding: 30px;

            box-shadow:
                0 20px 60px rgba(0,0,0,0.25);

        }


        .perfil-topo {

            display: flex;

            align-items: center;

            gap: 25px;

            padding-bottom: 25px;

            margin-bottom: 25px;

            border-bottom:
                1px solid rgba(255,255,255,0.06);

        }


        .foto-area {

            text-align: center;

        }


        .foto-preview {

            width: 110px;

            height: 110px;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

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

            margin-bottom: 12px;

        }


        .foto-preview img {

            width: 100%;

            height: 100%;

            object-fit: cover;

        }


        .foto-label {

            display: inline-block;

            cursor: pointer;

            color: #a5b4fc;

            font-size: 11px;

        }


        #foto {

            display: none;

        }


        .usuario-info h2 {

            font-size: 20px;

            margin-bottom: 7px;

        }


        .usuario-info p {

            color: #6b7280;

            font-size: 12px;

        }


        .campo {

            margin-bottom: 20px;

        }


        .campo label {

            display: block;

            font-size: 11px;

            font-weight: bold;

            color: #a5b4fc;

            margin-bottom: 8px;

        }


        .campo input {

            width: 100%;

            padding: 14px;

            border-radius: 10px;

            border:
                1px solid rgba(255,255,255,0.08);

            background:
                rgba(0,0,0,0.2);

            color: white;

            outline: none;

            font-size: 13px;

            transition: 0.25s;

        }


        .campo input:focus {

            border-color: #6366f1;

            box-shadow:
                0 0 0 3px rgba(99,102,241,0.10);

        }


        .aviso {

            color: #6b7280;

            font-size: 10px;

            margin-top: 6px;

        }


        .mensagem {

            padding: 13px;

            border-radius: 10px;

            margin-bottom: 20px;

            font-size: 12px;

            text-align: center;

        }


        .mensagem.erro {

            background:
                rgba(248,113,113,0.08);

            border:
                1px solid rgba(248,113,113,0.15);

            color: #f87171;

        }


        .botoes {

            display: flex;

            gap: 12px;

            margin-top: 25px;

        }


        .botao {

            flex: 1;

            padding: 14px;

            border: none;

            border-radius: 11px;

            cursor: pointer;

            text-align: center;

            text-decoration: none;

            font-weight: bold;

            font-size: 12px;

            transition: 0.25s;

        }


        .salvar {

            color: white;

            background:
                linear-gradient(
                    135deg,
                    #4f46e5,
                    #7c3aed
                );

            box-shadow:
                0 8px 20px rgba(79,70,229,0.22);

        }


        .salvar:hover {

            transform: translateY(-2px);

        }


        .cancelar {

            color: #9ca3af;

            background:
                rgba(255,255,255,0.05);

            border:
                1px solid rgba(255,255,255,0.07);

        }


        .cancelar:hover {

            background:
                rgba(255,255,255,0.08);

        }


        @media (max-width: 600px) {

            .container {

                padding: 25px 15px;

            }


            .topo {

                align-items: flex-start;

            }


            .topo h1 {

                font-size: 22px;

            }


            .voltar {

                display: none;

            }


            .perfil-topo {

                flex-direction: column;

                text-align: center;

            }


            .botoes {

                flex-direction: column;

            }

        }

    </style>

</head>


<body>


<div class="background-grid"></div>


<div class="container">


    <div class="topo">

        <div>

            <h1>
                Editar perfil
            </h1>

            <p>
                Atualize as informações da sua conta.
            </p>

        </div>


        <a
            href="perfil.php"
            class="voltar"
        >
            ← Voltar
        </a>

    </div>



    <div class="card">


        <?php if (!empty($mensagem)): ?>

            <div class="mensagem <?php echo $tipo_mensagem; ?>">

                <?php
                echo htmlspecialchars($mensagem);
                ?>

            </div>

        <?php endif; ?>



        <form
            action="editar_perfil.php"
            method="POST"
            enctype="multipart/form-data"
        >


            <div class="perfil-topo">


                <div class="foto-area">


                    <div class="foto-preview" id="preview">

                        <?php if (!empty($foto_atual)): ?>

                            <img
                                src="<?php
                                echo htmlspecialchars($foto_atual);
                                ?>"
                                alt="Foto de perfil"
                            >

                        <?php else: ?>

                            👤

                        <?php endif; ?>

                    </div>


                    <label
                        for="foto"
                        class="foto-label"
                    >
                        📷 Alterar foto
                    </label>


                    <input
                        type="file"
                        id="foto"
                        name="foto"
                        accept="image/jpeg,image/png,image/webp"
                    >

                </div>



                <div class="usuario-info">

                    <h2>

                        <?php
                        echo htmlspecialchars($nome);
                        ?>

                    </h2>

                    <p>

                        <?php
                        echo htmlspecialchars($email);
                        ?>

                    </p>

                </div>


            </div>



            <div class="campo">

                <label for="nome">
                    NOME
                </label>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    value="<?php
                    echo htmlspecialchars($nome);
                    ?>"
                    required
                    maxlength="100"
                >

            </div>



            <div class="campo">

                <label for="email">
                    E-MAIL
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php
                    echo htmlspecialchars($email);
                    ?>"
                    required
                    maxlength="150"
                >

                <div class="aviso">
                    O e-mail será usado para entrar na sua conta.
                </div>

            </div>



            <div class="campo">

                <label>
                    FOTO DE PERFIL
                </label>

                <div class="aviso">
                    JPG, PNG ou WEBP. Tamanho máximo: 5 MB.
                </div>

            </div>



            <div class="botoes">


                <a
                    href="perfil.php"
                    class="botao cancelar"
                >
                    Cancelar
                </a>


                <button
                    type="submit"
                    class="botao salvar"
                >
                    💾 Salvar alterações
                </button>


            </div>


        </form>


    </div>


</div>



<script>

/*
|--------------------------------------------------------------------------
| PREVISUALIZAÇÃO DA FOTO
|--------------------------------------------------------------------------
*/

const inputFoto =
    document.getElementById("foto");

const preview =
    document.getElementById("preview");


inputFoto.addEventListener(
    "change",
    function () {

        const arquivo = this.files[0];


        if (!arquivo) {

            return;

        }


        const leitor =
            new FileReader();


        leitor.onload =
            function (evento) {

                preview.innerHTML =
                    `
                    <img
                        src="${evento.target.result}"
                        alt="Pré-visualização"
                    >
                    `;

            };


        leitor.readAsDataURL(arquivo);

    }
);

</script>


</body>

</html>