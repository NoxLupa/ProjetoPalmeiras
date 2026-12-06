<?php
    namespace Projeto\Palmeiras\telas;
    require_once('../dao/logar.php');
    require_once('../dao/conexao.php');

    use Projeto\Palmeiras\dao\Logar;
    use Projeto\Palmeiras\dao\Conexao;

    $conn = new Conexao();
    $logar = new Logar();
    $msg = "";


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
    <main>
        
        <section class="centralizarForm">
            <h1><img src="../images/emocaoCadastro.png" id="img-cadastro"></img></h1>
            <h2 class="texto-cl">Faça login para ficar por dentro das nossas novidades!</h2>

            <form method = "POST" class="form">                                          
                <input type="text" id="email" name="email" placeholder="Email:" class="label"/><br>
                <input type="text" id="senha" name="senha" placeholder="Senha:" class="label"/><br>
                <button class="botao-cl" type="submit">Login
                    <?php
                        if(isset($_POST['email'])){
                            $email = $_POST['email'];
                            $senha = $_POST['senha'];

                            $msg = $logar -> logarUsuario($conn, $email, $senha);
                            //$_SESSION['usuario'] = $msg['nome'];    
                            //echo "<br>".$msg['nome'];
                     }
                    ?>
                    <a href="index.php"></a>
                </button>
                <a class="texto-cl" href="#">Esqueceu a senha?</a>
            </form>
        <section class="centralizarForm">
    </main>
    <footer>
        <?php include("../componentes/rodape.php")?>  
    </footer>
</body>
</html>