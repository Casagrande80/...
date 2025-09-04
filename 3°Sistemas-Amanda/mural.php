<?php
include "conexao.php";

// Inserir novo pedido/recado
if (isset($_POST['cadastra'])) {
    $nome  = mysqli_real_escape_string($conexao, $_POST['nome']);
    $email = mysqli_real_escape_string($conexao, $_POST['email']);
    $msg   = mysqli_real_escape_string($conexao, $_POST['msg']);

    $sql = "INSERT INTO teste (nome, email, mensagem) VALUES ('$nome', '$email', '$msg')";
    mysqli_query($conexao, $sql) or die("Erro ao inserir dados: " . mysqli_error($conexao));
    header("Location: mural.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8"/>
<title>Mural de pedidos</title>
<link rel="stylesheet" href="style.css"/>
<script src="scripts/jquery.js"></script>
<script src="scripts/jquery.validate.js"></script>
<script>
$(document).ready(function() {
    $("#mural").validate({
        rules: {
            nome: { required: true, minlength: 4 },
            email: { required: true, email: true },
            msg: { required: true, minlength: 10 }
        },
        messages: {
            nome: { required: "Digite o seu nome", minlength: "O nome deve ter no mínimo 4 caracteres" },
            email: { required: "Digite o seu e-mail", email: "Digite um e-mail válido" },
            msg: { required: "Digite sua mensagem", minlength: "A mensagem deve ter no mínimo 10 caracteres" }
        }
    });
});
</script>
</head>
<body>
<div id="main">
    <div id="geral">
        <header id="header">
            <h1>Mural de pedidos</h1>
        </header>

        <section id="formulario_mural">
            <form id="mural" method="post" novalidate>
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required/><br/>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required/><br/>

                <label for="msg">Mensagem:</label>
                <textarea id="msg" name="msg" required></textarea><br/>

                <input type="submit" value="Publicar no Mural" name="cadastra" class="btn"/>
            </form>
        </section>

        <section id="lista_recados">
        <?php
        $seleciona = mysqli_query($conexao, "SELECT * FROM teste ORDER BY id DESC");
        if (!$seleciona) {
            die("Erro na consulta: " . mysqli_error($conexao));
        }

        if (mysqli_num_rows($seleciona) <= 0) {
            echo "<p>Nenhum pedido no mural!</p>";
        } else {
            while ($res = mysqli_fetch_assoc($seleciona)) {
                echo '<ul class="teste">';
                echo '<li><strong>ID:</strong> ' . $res['id'] . '</li>';
                echo '<li><strong>Nome:</strong> ' . htmlspecialchars($res['nome']) . '</li>';
                echo '<li><strong>Email:</strong> ' . htmlspecialchars($res['email']) . '</li>';
                echo '<li><strong>Mensagem:</strong> ' . nl2br(htmlspecialchars($res['mensagem'])) . '</li>';
                echo '</ul>';
            }
        }
        ?>
        </section>

        <footer id="footer">
            <p>© <?php echo date("Y"); ?> Mural de Pedidos</p>
        </footer>
    </div>
</div>
</body>
</html>