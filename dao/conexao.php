<?php
    namespace Projeto\Palmeiras\dao;


    class Conexao{
        function conectar(){
            try{
                $conn = mysqli_connect('localhost','root','','projetopalmeiras');
            
                if($conn){
                    //echo "Conectado!";
                    return $conn;
                }
                else
                {
                    echo "Não conectado!";
                }
            }
            catch(Exception $erro)
            {
                echo "<br><br>Algo deu errado!<br><br>";

            }
        }
    }
?>