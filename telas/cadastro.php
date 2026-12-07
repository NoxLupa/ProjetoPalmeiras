<?php
    namespace Projeto\Palmeiras\telas;

    require_once('../dao/cadastrar.php');
    require_once('../dao/conexao.php');

    use Projeto\Palmeiras\dao\Cadastrar;
    use Projeto\Palmeiras\dao\Conexao;

    $conn = new Conexao();
    $cadastrar = new Cadastrar();

    $mensagem = "";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
</head>
<body>
    <header>
        <?php include("../componentes/cabecalho.php")?>  
    </header>
    <main>
        <section class="centralizarForm">
            <h1><img src="../images/emocaoCadastro.png" id="img-cadastro"></img></h1>
            <h2 class="texto-cl">Cadastre-se para acompanhar nossas novidades!</h2>

            <form method = "POST" class="form">                
                <input type="text" id="nome" name="nome" placeholder="Nome: " class="label"/><br>      
                <input type="int" id="CPF" name="CPF" placeholder="CPF: " class="label"/><br>          
                <input type="text" id="telefone" name="telefone" placeholder="Telefone: " class="label"/><br>            
                <input type="text" id="endereco" name="endereco" placeholder="Endereco: " class="label"/><br>                
                <input type="text" id="email" name="email" placeholder="Email: " class="label"/><br>
                <input type="text" id="senha" name="senha" placeholder="Senha: " class="label"/><br>
                <input type="text" id="Csenha" name="Csenha" placeholder="Confirmar Senha: " class="label"/><br>

                <button class="botao-cl" name="cadastrar" type="submit">Cadastrar</button>
                <?php
                    if(isset($_POST['nome']) && isset($_POST['CPF']) && isset($_POST['telefone']) && isset($_POST['endereco']) &&
                        isset($_POST['email']) && isset($_POST['senha']) && isset($_POST['Csenha']))
                    {
                        $CPF = $_POST['CPF'];
                        $nome = $_POST['nome'];
                        $telefone = $_POST['telefone'];
                        $endereco = $_POST['endereco'];
                        $email = $_POST['email'];                        
                        $senha = $_POST['senha'];
                        $Csenha = $_POST['Csenha'];

                        if($senha == $Csenha)
                        {
                            $mensagem = $cadastrar -> cadastrarUsuario($conn, $CPF, $nome, $telefone, $endereco, $email, $senha);
                        }
                        else
                        {
                            echo "Senhas não conferem!";
                        }
                        

                    }
                    
                ?>
                <a class="texto-cl" href="login.php">Já tem login? Entrar.</a>
            </form>
            <?php
                if(isset($_POST['cadastrar'])){                
                    echo $mensagem;
                }else{
                    echo "Preencha os Campos!";
                }
            ?>
        </section class="centralizarForm">

       
    </main>
    <footer>
        <?php include("../componentes/rodape.php")?>  
    </footer>
</body>
</html>