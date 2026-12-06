<?php
    namespace Projeto\Palmeiras\telas;

    session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>
<body>  
    <header>
        <?php include("../componentes/cabecalho.php")?>  
    </header>
    <main id="telaInicio">
        <figure>
            <img class="banner" src="../images/Banner1.png" alt="Banner promocional adquira uma camisa"></img>
        </figure>
        <figure id="promo">
            <img class="pImg" src="../images/sejaAvanti.png" alt="Banner promocional seja avanti"></img>
        </figure>
        <figure class="fotosIndex">
            <img class="fotos1" src="../images/image1.png" alt="Troféis do Palmeiras enfileirados"></img>
            <img class="fotos1" src="../images/image2.png" alt="Torcedores do Palmeiras muito felizes torcendo"></img>
        </figure>
        <figure class="fotosIndex">
            <img class="fotos2" src="../images/imagemMenor1.png" alt="Torcedores na arquibancada do estádio segurando a bandeira do Mancha Verde"></img>
            <img class="fotos2" src="../images/imagemMenor2.png" alt="Multidão de torcedores do clube Mancha Verde"></img>
            <img class="fotos2" src="../images/imagemMenor3.png" alt="Torcedores esperando o início do jogo na arquibancada do estádio"></img>
        </figure>
        <figure class="fotosIndex">
            <img class="fotos3" src="../images/barraImage.png" alt="Banner promocional seja avanti"></img>
        </figure>
    </main>    
    <footer>
       <?php include("../componentes/rodape.php")?>       
    </footer>
</body>
</html>