<?php
    namespace Projeto\Palmeiras\dao;
    use Projeto\Palmeiras\dao\Conexao;

    class Consultar{

        public function consultarUsuario(Conexao $conexao, int $cpf){            
            try{
                $conn = $conexao -> conectar();
                $sql = "select * from cliente where CPF = '$cpf'";
                $resultado = mysqli_query($conn, $sql);
                $dado = mysqli_fetch_Array($resultado);
                return $dado; //Retorna a matriz toda, não precisa formatar
            }catch(Exception $erro){

                 echo "<br><br>Algo deu errado!<br><br>$erro";
            }
        }
        
        public function consultarProduto(Conexao $conexao, int $codigo){
            try{
                $conn = $conexao -> conectar();
                $sql = "select * from produto where codigoProduto = '$codigo'";
                $resultado = mysqli_query($conn, $sql);
                $dado = mysqli_fetch_Array($resultado);
                return $dado; //Retorna a matriz toda, não precisa formatar
            }catch(Exception $erro){

                 echo "<br><br>Algo deu errado!<br><br>$erro";
            }
        }
    }