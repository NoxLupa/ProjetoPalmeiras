<?php
    namespace Projeto\Palmeiras\telas;

    require_once('../dao/consultar.php');
    require_once('../dao/conexao.php');
    require_once('../dao/atualizar.php');
    require_once('../dao/excluir.php');

    use Projeto\Palmeiras\dao\Consultar;
    use Projeto\Palmeiras\dao\Conexao;
    use Projeto\Palmeiras\dao\Atualizar;
    use Projeto\Palmeiras\dao\Excluir;

    $conn = new Conexao();
    $consulta = new Consultar();
    $atualizar = new Atualizar();
    $del = new Excluir();

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Conta</title>
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>
<body>
    <header>
        <?php include("../componentes/cabecalho.php")?>  
    </header>
    <main>
        <?php
            if(isset($_SESSION['cpf']))
            {
                $cpf = $_SESSION['cpf'];
                $msg = $consulta -> consultarUsuario($conn, $_SESSION['cpf']);        
            }
        ?>
        <section class="centralizarForm">
            <h1 class="texto-cl">Sua Conta</h1>
            <form method = "POST" class="form">        
                <label class="texto-cl">Nome:</label>
                <input type="text" id="nome" name="nome" placeholder=<?=$msg[1]?> class="label"/><br>      
                <label class="texto-cl">CPF:</label>
                <input type="int" id="CPF" name="CPF" placeholder=<?=$msg[0]?> class="label"/><br>          
                <label class="texto-cl">Telefone:</label>
                <input type="text" id="telefone" name="telefone" placeholder=<?=$msg[2]?> class="label"/><br>            
                <label class="texto-cl">Endereco:</label>
                <input type="text" id="endereco" name="endereco" placeholder=<?=$msg[3]?> class="label"/><br>                
                <label class="texto-cl">Email:</label>
                <input type="text" id="email" name="email" placeholder=<?=$msg[4]?> class="label"/><br>
                <label class="texto-cl">Senha:</label>
                <input type="text" id="senha" name="senha" placeholder=<?=$msg[5]?> class="label"/><br>                

                <button class="botao-conta" name="atualizar">
                    <?php
                        if(isset($_POST['atualizar'])){
                            header("Location: atualizarConta.php");
                        }
                    ?>
                      <a href='atualizarConta.php' class='btnText'> Atualizar</a>
                </button>
                <button id="btn-exlcuir" class="botao-conta" name="excluir">Excluir
                    <?php
                    if(isset($_POST['excluir']))                
                    {                        
                        $msg = $del -> excluirUsuario($conn, $_SESSION['cpf']);
                        header("Location: ../dao/logout.php");                        
                        exit;//igual o break do if      
                    }
                    ?>
                </button>
            </form>
        </section class="centralizarForm">
        <?php?>
            
    </main>
    <footer>
        <?php include("../componentes/rodape.php")?>  
    </footer>
</body>
</html>