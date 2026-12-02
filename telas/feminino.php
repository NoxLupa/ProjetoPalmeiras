<?php
    namespace Projeto\Palmeiras\telas;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masculino</title>
    <link rel="stylesheet" href="estilo/estilo.css">
</head>
<body>
    <header>
        <?php include("../componentes/cabecalho.php")?>  
    </header>
    <main>
        <ul class="listaProdutos"><!--Caixa maior-->
            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/shortPremium.png" alt="Shorts Premium Manchinha"></img>                                       
                <div class="nomeProduto">Shorts Premium Manchinha</div>
                <div class="precoProduto">R$ 100,00</div>
                <button class="botaoAcao">Comprar</button>                                                               
            </li>

            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/croppedMancha.png" alt="Cropped branco escrito 'Mancha' no centro"></img>                                       
                <div class="nomeProduto">Cropped Mancha </div>
                <div class="precoProduto">R$ 80,00</div>                        
                <button class="botaoAcao">Comprar</button>                                                                 
            </li>

            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/topMancha.png" alt="top mancha verde tradicional "></img>                                       
                <div class="nomeProduto">Top Tradicional</div>
                <div class="precoProduto">R$ 90,00</div>                        
                <button class="botaoAcao">Comprar</button>                                                                    
            </li>

            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/shortTradicional.png" alt="Short Tradicional verde feminino"></img>                                       
                <div class="nomeProduto">Shorts Feminino Tradicional</div>
                <div class="precoProduto">R$ 100,00</div>                        
                <button class="botaoAcao">Comprar</button>                                                               
            </li>

            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/calçaLegging.png" alt="Calça legging verde elástica MV "></img>                                       
                <div class="nomeProduto">Calça Legging Elástico</div>
                <div class="precoProduto">R$ 130,00</div>                        
                <button class="botaoAcao">Comprar</button>                                                                  
            </li>

            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/bolsaFeminina.png" alt="Bolsa Feminina Verde"></img>
                <div class="nomeProduto">Bolsa Feminina - Verde</div>
                <div class="precoProduto">R$ 90,00</div>
                <button class="botaoAcao">Comprar</button>                                                       
            </li>
            
            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/jaquetaFeminina.png" alt="Jaqueta feminina verde"></img>                                       
                <div class="nomeProduto">Jaqueta Corta Vento Feminina</div>
                <div class="precoProduto">R$ 320,00</div>                        
                <button class="botaoAcao">Comprar</button>                                                                       
            </li>

            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/bolsaBranca.png" alt="Bolsa Feminina Branca"></img>                                       
                <div class="nomeProduto">Bolsa Feminina - Branca</div>
                <div class="precoProduto">R$ 120,00</div>                        
                <button class="botaoAcao">Comprar</button>                                                                
            </li>
             
            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/regataFeminina.png" alt="Regata Feminina Com Brasão Mancha Verde"></img>                                       
                <div class="nomeProduto">Regata Branca Mancha Verde</div>
                <div class="precoProduto">R$ 80,00</div>                        
                <button class="botaoAcao">Comprar</button>                                                                 
            </li>
            
        </ul>    
    </main>
    <footer>
        <?php include("../componentes/rodape.php")?>  
    </footer>
</body>
</html>