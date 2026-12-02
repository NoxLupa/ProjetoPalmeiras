<?php
    namespace Projeto\Palmeiras\telas;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <header>
        <?php include("../componentes/cabecalho.php")?>  
    </header>
    
    <h1>A EMOÇÃO ENTRA EM CAMPO</h1>
    <h2>Cadastre-se para acompanhar nossas novidades</h2>

    <form method = "POST">
        <label>CPF: </label>
        <input type="int" id="CPF" name="CPF"/><br>

        <label>Nome: </label>
        <input type="text" id="nome" nome="nome"/><br>

        <label>Telefone: </label>
        <input type="text" id="telefone" name="telefone"/><br>

        <label>Endereço: </label>
        <input type="text" id="endereco" name="endereco"/><br>

        <label>Email: </label>
        <input type="text" id="email" name="email"/><br>

        <label>Senha: </label>
        <input type="text" id="senha" name="senha"/><br>

        <button type="submit">Entrar></button>
    </form>

    $mensagem = $cadastrar->cadastrarUsuário($CPF,$nome.$telefone,$endereco,$email,$senha);
    
    <?php
        if(isset($_POST['nome'])){
            echo $mensagem;
        }else{
            echo "Preencha os Campos!";
        }
    ?>
    <footer>
        <?php include("../componentes/rodape.php")?>  
    </footer>
</body>
</html>