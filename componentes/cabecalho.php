<?php
    namespace Projeto\Palmeiras\componentes;
    session_start();

    //echo "SESSION: ".$_SESSION['usuario'];
    /*<?php echo basename($_SERVER['PHP_SELF'])?> <!--página que estou agora--> */
   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cabecalho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>    
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>
<body>
    <!--Header-->
    <header>
        <ul class="nav nav-underline" id="navegacao">
            <a class="navbar-brand" href="../telas/index.php">
                <h1 class="tituloLoja">Loja Palmeiras Store</h1>
                <img src="../images/logo1.png" alt="Logotipo do time de futebol Palmeiras"></img>                
                <img src="../images/logo2.png" alt="Logotipo da torcida organizada do time Palmeiras"></img>                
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
                <a class="nav-link" href="#">Acessórios</a>
            </li>
            <li class="nav-item" id="link-login">
                <?php if(!isset($_SESSION['usuario'])): ?>
                    <a class="nav-link" href="../telas/cadastro.php">
                        <?php 
                                echo "Entre ou cadastre-se";                            
                        ?>
                    </a>
                <?php elseif (isset($_SESSION['cpf'])): ?>                    
                    <a class="nav-link" href="../telas/minhaConta.php">
                        <?php 
                                echo "Olá, " . $_SESSION["usuario"];                            
                        ?>
                    </a>    
                <?php endif;?>        
            </li>        
            <li class="nav-item">
                <form method ="POST" id="formcab">
                    <button type="submit" class="botao-cab" name="sair">Sair
                        <?php
                            if(isset($_POST['sair'])){
                                header("Location: ../dao/logout.php");                           
                            }
                        ?>
                        </a>
                    </button>
                </form>
            </li>
        </ul>
    </header>   
</body>
</html>