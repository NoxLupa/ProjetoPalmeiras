<?php
    namespace Projeto\Palmeiras\cabecalho;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>    
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>
<body>
    <!--Header-->
    <?php echo basename($_SERVER['PHP_SELF'])?> <!--página que estou agora-->
    <header>
        <ul class="nav nav-underline" id="navegacao">
            <a class="navbar-brand" href="#">
                <h1>Loja Palmeiras Store</h1>
                <img src="../images/logo1.png" alt="Logotipo do time de futebol Palmeiras">
                    <a class="nav-link" href="../index.php"></a>
                </img>
                <img src="../images/logo2.png" alt="Logotipo da torcida organizada do time Palmeiras">
                    <a class="nav-link" href="../index.php"></a>
                </img>
            </a>              
            <li class="nav-item">
                <a class="nav-link" aria-current="page" href="../telas/index.php">Página Inicial</a>
            </li>                  
            <li class="nav-item">
                <a class="nav-link" href="../telas/feminino.php">Feminino</a>            
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../telas/masculino.php">Masculino</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Apoiar a torcida</a>
            </li>        
        </ul>
    </header>

    <!--Footer-->
    
</body>
</html>