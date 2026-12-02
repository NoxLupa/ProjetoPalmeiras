<?php
    namespace Projeto\Palmeiras\dao;


    class Conexão{
        function conectar(){
            try{
                $conn = mysqli_connect('localhost','root','','palmeirasSQL');
            
                if($conn){
                    echo "Conectado!";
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