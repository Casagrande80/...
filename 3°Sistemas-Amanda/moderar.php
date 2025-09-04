<?php
include "conexao.php";

// Atualizar recado
if (isset($_POST['atualiza'])) {
    $idatualiza = intval($_POST['id']);
    $nome       = mysqli_real_escape_string($conexao, $_POST['nome']);
    $email      = mysqli_real_escape_string($conexao, $_POST['email']);
    $msg        = mysqli_real_escape_string($conexao, $_POST['msg']);

    $sql = "UPDATE teste SET nome='$nome', email='$email', mensagem='$msg' WHERE id=$idatualiza";
    mysqli_query($conexao, $sql) or die("Erro ao atualizar: " . mysqli_error($conexao));
    header("Location: moderar.php");
    exit;
}

// Excluir recado
if (isset($_GET['acao']) && $_GET['acao'] == 'excluir') {
    $id = intval($_GET['id']);
    mysqli_query($conexao, "DELETE FROM teste WHERE id=$id") or die("Erro ao deletar: " . mysqli_error($conexao));
    header("Location: moderar.php");
    exit;
}

// Editar recado
$editar_id = (isset($_GET['acao']) && $_GET['acao'] == 'editar') ? intval($_GET['id']) : 0;
$recado_editar = null;
if ($editar_id) {
    $res = mysqli_query($conexao, "SELECT * FROM teste WHERE id=$editar_id");
    $recado_editar = mysqli_fetch_assoc($res);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8"/>
<title>Moderar pedidos</title>
<link rel="stylesheet" href="style.css"/>
</head>
<body>
<div id="main">
    <div id="geral">
        <header id="header">
            <h1>Mural de pedidos - Moderação</h1>
        </header>

        <?php if ($recado_editar): ?>
        <section id="formulario_mural">
            <form method="post" novalidate>
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($recado_editar['nome']); ?>" required/><br/>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($recado_editar['email']); ?>" required/><br/>

                <label for="msg">Mensagem:</label>
                <textarea id="msg" name="msg" required><?php echo htmlspecialchars($recado_editar['mensagem']); ?></textarea><br/>

                <input type="hidden" name="id" value="<?php echo $recado_editar['id']; ?>"/>
                <input type="submit" name="atualiza" value="Modificar teste" class="btn"/>
            </form>
        </section>
        <?php endif; ?>

        <section id="lista_teste">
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
                echo '<li><strong>ID:</strong> ' . $res['id'] . ' | 
                      <a href="moderar.php?acao=excluir&id=' . $res['id'] . '" onclick="return confirm(\'Tem certeza que deseja remover este recado?\');" class="link-excluir">Remover</a> | 
                      <a href="moderar.php?acao=editar&id=' . $res['id'] . '" class="link-editar">Modificar</a></li>';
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