<?php
    namespace Projeto\Palmeiras\telas;

    require_once('../dao/conexao.php');
    require_once('../dao/atualizar.php');

    use Projeto\Palmeiras\dao\Conexao;
    use Projeto\Palmeiras\dao\Atualizar;

    $conn = new Conexao();
    $atualizar = new Atualizar();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Minha Conta</title>
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>
<body>
    <header>
        <?php include("../componentes/cabecalho.php")?>  
    </header>
    <main>
        <section class="centralizarForm">
            <h1 class="texto-cl">Sua Conta</h1>
            <form method = "POST" class="form">                
                <label>Escolha uma das opções abaixo: </label>
                <select id="campo" name="campo" class="label">
                    <option value="nome">Nome</option>
                    <option value="email">Email</option>
                    <option value="telefone">Telefone</option>                    
                    <option value="endereco">Endereço</option>
                    <option value="senha">Senha</option>
                </select>

                <label>Novo Dado: </label>
                <input type="text" id="novoDado" name="novoDado" class="label"/>
            
                <button class="botao-conta" name="atualizar" type="submit">Atualizar
                    <?php
                        if(isset($_POST['atualizar']))
                        {
                            $campo = $_POST['campo'];
                            $novoDado = $_POST['novoDado'];
                            $msg = $atualizar -> atualizarUsuario($conn, $_SESSION['cpf'], $campo, $novoDado);
                        }
                    ?>
                </button>
                <button class="botao-conta" name="voltar" type="submit">Voltar
                    <?php
                        if(isset($_POST['voltar'])){
                             header("Location: minhaConta.php");
                        }
                    ?>
                </button>
            </form>
            <?php
                if(isset($_POST['atualizar'])){                
                    echo $msg;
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