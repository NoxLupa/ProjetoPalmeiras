<?php
    namespace Projeto\Palmeiras\telas;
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
        <section id="redesSociais">
            <img><h3>Palmeiras Store</h3></img>                
        </section>
        <section id="infoUtil">
            <h3>Informações úteis</h3>
            <br>
            <a href="#">Formas de Pagamento</a>
            <br>
            <a href="#">Política de privacidade</a>
            <br>
            <a href="#">Política de entrega</a>
            <br>
            <a href="#">Política de Trocas</a>
            <br>
            <a href="#">Benefício Sócio Avanti</a>            
        </section>
        <section id="faleConosco">
            <div>
                <h3>Fale Conosco</h3>
                <br>
                <a href="#">Contato</a>
                <br>
                <a href="#">Perguntas frequentes</a>
            </div>
            <div>
                <h3>Atendimento</h3>
                <br>
                <a href="#">Central de atendimento</a>
            </div>
        </section>
         <section id="sobre">
            <h3>Palmeiras</h3>
            <br>
            <a href="#">Sobre o clube</a>
            <br>
            <a href="#">Nossas lojas</a>
            <br>
            <a href="#">Ingressos</a>
        </section>
        <section id="certificado">
            <h3>Certificado</h3>
            <img></img>
        </section>
        <section id="pagamento">
            <h3>Pagamento e segurança</h3>
            <div class="formaPagamento">
                <img class="pagamento"></img>
                <img class="pagamento"></img>
                <img class="pagamento"></img>
                <img class="pagamento"></img>
                <img class="pagamento"></img>
                <img class="pagamento"></img>
                <img class="pagamento"></img>
                <img class="pagamento"></img>
                <img class="pagamento"></img>
            </div>
            <img></img>
        </section>
    </footer>
</body>
</html>