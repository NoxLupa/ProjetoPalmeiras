<?php
    namespace Projeto\Palmeiras\telas;
    session_start();

    //Reseta a session
    $_SESSION['codProduto']=0;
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
                <img class="imagemProduto" src="../images/bobjackAnorack.png" alt="Jaqueta Bobojaco Anorack Mancha Verde"></img>                                       
                <div class="nomeProduto">Bobojaco Anorack</div>
                <div class="precoProduto">R$ 480,00</div>
                <form method="POST" class='botao-box'>                        
                    <button type="submit" class="botaoAcao" name='id' value="1">Comprar
                        <?php                    
                            if(isset($_POST["id"]))
                            {
                                $_SESSION['codProduto'] = (int)$_POST['id'];     
                                header("Location: paginaProduto.php"); //redirecionamento do php
                                exit;//igual o break do if
                            }
                        ?>
                        
                    </button>         
                </form>                                                        
            </li>

            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/ManchaVerde.png" alt="Camisa Malha Mancha Verde"></img>                                       
                <div class="nomeProduto">Mancha Verde 1983</div>
                <div class="precoProduto">R$ 90,00</div>                        
                <form method="POST" class='botao-box'>  
                    <button type="submit" class="botaoAcao" name="id" value="3">Comprar
                        <?php                    
                            if(isset($_POST["id"]))
                            {
                                $_SESSION['codProduto'] = (int)$_POST['id']; 
                                header("Location: paginaProduto.php"); //redirecionamento do php
                                exit;//igual o break do if               
                            }
                        ?>                        
                    </button>  
                </form>                                                                   
            </li>

            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/TrioDeFerro.png" alt="Camiseta Oversize Trio De Ferro"></img>                                       
                <div class="nomeProduto">Oversize Trio de Ferro</div>
                <div class="precoProduto">R$ 90,00</div>                        
                <form method="POST" class='botao-box'>  
                    <button type="submit" class="botaoAcao" name="id" value="4">Comprar
                        <?php                    
                            if(isset($_POST["id"]))
                            {
                                $_SESSION['codProduto'] = (int)$_POST['id'];
                                header("Location: paginaProduto.php"); //redirecionamento do php
                                exit;//igual o break do if
                            }
                        ?>                                   
                    </button>                           
                </form>                                      
            </li>

            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/mangaLonga.png" alt="Camiseta Manga Longa Mancha Verde"></img>                                       
                <div class="nomeProduto">Camiseta Manga Longa MV</div>
                <div class="precoProduto">R$ 90,00</div>                        
                <form method="POST" class='botao-box'>  
                    <button type="submit" class="botaoAcao" name="id" value="5">Comprar
                        <?php                    
                            if(isset($_POST["id"]))
                            {
                                $_SESSION['codProduto'] = (int)$_POST['id'];                
                                header("Location: paginaProduto.php"); //redirecionamento do php
                                exit;//igual o break do if
                            }
                        ?>                    
                    </button>                                                                 
                </form>
            </li>

            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/regataMasculina.png" alt="Regata Masculina de Academia Mancha Verde"></img>                                       
                <div class="nomeProduto">Regata Academia - Mancha</div>
                <div class="precoProduto">R$ 90,00</div>       
                <form method="POST" class='botao-box'>                  
                    <button type="submit" class="botaoAcao" name="id" value="6">Comprar
                        <?php                    
                            if(isset($_POST["id"]))
                            {
                                $_SESSION['codProduto'] = (int)$_POST['id'];           
                                header("Location: paginaProduto.php"); //redirecionamento do php
                                exit;//igual o break do if     
                            }
                        ?>                    
                    </button>                                                                 
                </form>
            </li>

            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/bermudaM.png" alt="Bermuda estilo Basquete Mancha Verde"></img>                                       
                <div class="nomeProduto">Bermuda Ragby MV</div>
                <div class="precoProduto">R$ 150,00</div>          
                <form method="POST" class='botao-box'>               
                    <button type="submit" class="botaoAcao" name="id" value="7">Comprar
                        <?php                    
                            if(isset($_POST["id"]))
                            {
                                $_SESSION['codProduto'] = (int)$_POST['id'];           
                                header("Location: paginaProduto.php"); //redirecionamento do php
                                exit;//igual o break do if     
                            }
                        ?>                    
                    </button>                                                                 
                </form>
            </li>
            
            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/oversizedMancha.png" alt="Camiseta Mancha Oversized Mancha Verde"></img>                                       
                <div class="nomeProduto">Camisa Oversize Mancha</div>
                <div class="precoProduto">R$ 120,00</div>                        
                <form method="POST" class='botao-box'>
                    <button type="submit" class="botaoAcao" name="id" value="8">Comprar
                        <?php                    
                            if(isset($_POST["id"]))
                            {
                                $_SESSION['codProduto'] = (int)$_POST['id'];                
                                header("Location: paginaProduto.php"); //redirecionamento do php
                                exit;//igual o break do if
                            }
                        ?>                    
                    </button>                                                                 
                </form>
            </li>


            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/calçaMoletomM.png" alt="Calça Moletom Mancha Verde"></img>                                       
                <div class="nomeProduto">Calça de Moletom MV</div> 
                <div class="precoProduto">R$ 180,00</div>                        
                <form method="POST" class="botao-box">
                    <button type="submit" class="botaoAcao" name="id" value="9">Comprar
                        <?php                    
                            if(isset($_POST["id"]))
                            {
                                $_SESSION['codProduto'] = (int)$_POST['id'];           
                                header("Location: paginaProduto.php"); //redirecionamento do php
                                exit;//igual o break do if     
                            }
                        ?>                    
                    </button>                                                                 
                </form>
            </li>
             
            <li class="itemProduto"><!--Caixa menor-->                                   
                <img class="imagemProduto" src="../images/jaquetaMasculina.png" alt="Jaqueta Masculina Mancha Verde"></img>                                       
                <div class="nomeProduto">Jaqueta Mancha Verde</div>
                <div class="precoProduto">R$ 250,00</div>                        
                <form method="POST" class='botao-box'>
                    <button type="submit" class="botaoAcao" name="id" value="10">Comprar
                        <?php                    
                            if(isset($_POST["id"]))
                            {
                                $_SESSION['codProduto'] = (int)$_POST['id'];            
                                header("Location: paginaProduto.php"); //redirecionamento do php
                                exit;//igual o break do if    
                            }
                        ?>                
                    </button>                                                                 
                </form>
            </li>
            
        </ul>        
    </main>
    <footer>
        <?php include("../componentes/rodape.php")?>  
    </footer>
</body>
</html>