<?php
    namespace Projeto\Palmeiras\telas;
    require_once('../dao/conexao.php');
    require_once('../dao/excluir.php');

    use Projeto\Palmeiras\dao\Conexao;
    use Projeto\Palmeiras\dao\Excluir;

    $conn = new Conexao();
    $del = new Excluir();
    $msg = "";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <?php include("../componentes/cabecalho.php")?>
    <form method="POST">
        <label>Digite o CPF: </label>
        <input type="text" id="cpf" name="cpf"/>
        <br><br>

        <button type="submit">Excluir
            <?php
    
        </button>
    </form>
    <?php
        if(isset($_POST['cpf']))
        {
            echo $msg;
        }
        else
        {
            echo "Coloque o CPF!";
        }
    ?>
    <br><br>
    <button><a href="../index.php">Voltar</a></button>
    
</body>
</html>