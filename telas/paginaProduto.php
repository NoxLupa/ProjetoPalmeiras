<?php
    namespace Projeto\Palmeiras\telas;
    session_start();
    require_once('../dao/conexao.php');
    require_once('../dao/consultar.php');

    use Projeto\Palmeiras\dao\Conexao;
    use Projeto\Palmeiras\dao\Consultar;

    $conn = new Conexao();
    $consulta = new Consultar();
   
    //pega o id da página anterior
    $idProduto = $_SESSION['codProduto'];
    
    //descarrega o id para não duplicar a página depois    
  
    //Puxa a matriz com os dados
    $produto =  $consulta -> consultarProduto($conn, $_SESSION['codProduto']);
    $preco = number_format($produto['preco'], 2, ',', '.');

    //Debug
    //echo "SESSION:".$_SESSION['codProduto'];   
    /* echo "<br>".$produto['codigoProduto'];
    echo "<br>".$produto['nome'];
    echo "<br>".$produto['preco'];
    echo "<br>".$produto['srcImg']; */

    

    
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$produto['nome']?></title>
    <link rel="stylesheet" href="estilo/estilo.css">
</head>
<body>
    <header>
        <?php include("../componentes/cabecalho.php")?>  
    </header>
    <main>
        <div id="box1">
            <figure id="imagem-produto-box">
                <img id="imagem-produto" src="../images/<?=$produto['srcImg']?>"></img> <!--PRECISA DO = PARA FUNCIONAR, ele é um atalho para o comando echo-->
            </figure>

            <section id="info-produto">
                    <h1 id="titulo-produto"><?=$produto['nome']?></h1>
                    <section id="tamanho-produto">                
                        <span class="texto-destaque">Escolha Tamanho:</span>
                        <input type="button" class="tamanho-botao" value="PP" />
                        <input type="button" class="tamanho-botao" value="P" />
                        <input type="button" class="tamanho-botao" value="M" />
                        <input type="button" class="tamanho-botao" value="G" />
                        <input type="button" class="tamanho-botao" value="GG" />
                        <!--Fazer um php com switch case depois-->
                    </section>
                    <section id="preco-produto">
                        <!--supostamente é um variavel-->
                        <p><span class="texto-destaque">R$ <?= $preco?></span> / cada </p>  <!--number_format(valor, quantidadeCasasDecimais, separadorDeDecimal, separadorDeMilhar)-->
                    </section>
                    <button class="botaoAcao">Comprar</button>
            </section>
        </div>
        <div id="box2">
            <section id="resumo-pedido-box">
                <p id="resumo-titulo">Resumo do Pedido</p>

                <hr id="linha"></hr>

                <section id="subtotal-resumo">
                    <p class="texto-cinza">Subtotal</p>
                    <p class="texto-cinza">R$ <?= $preco?></p><!--supostamente é um variavel-->
                </section>

                <hr id="linha"></hr>

                <section id="total-resumo">
                    <p class="texto-cinza">Total</p>
                    <p class="texto-cinza">R$ <?= $preco?></p><!--supostamente é um variavel-->
                </section>
            </section>

            <section id="botoes-box">
                <input type="button" class="botao" id="continuar" value="Continuar" />
                <input type="button" class="botao" id="escolher" value="Escolher mais produtos" />
            </section>
        </div>
    </main>
    <?php
        if(isset($_SESSION['codProduto'])){
            unset($_SESSION['codProduto']);
        }

    ?>
    <footer>
        <?php include("../componentes/rodape.php")?>  
    </footer>
</body>
</html>