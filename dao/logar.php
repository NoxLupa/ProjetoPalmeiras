<?php
    namespace Projeto\Palmeiras\dao;
    use Projeto\Palmeiras\dao\Conexao;

    class Logar{
        public function logarUsuario(Conexao $conexao, string $email, string $senha){ 
            try{
                $conn = $conexao -> conectar();

                $sql = "select * from cliente where email = '$email'";                
                $resultado = mysqli_query($conn, $sql);
                $dado = mysqli_fetch_Array($resultado);
                
                if(!empty($dado)){
                    if($senha == $dado['senha']){ //se não achar email                                                    
                        return $dado;
                    }
                }
            }catch(Exception $erro){
                echo "<br><br>Algo deu errado!<br><br>$erro";
            }
        }
    }
?>