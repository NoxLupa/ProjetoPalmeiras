<?php
    namespace Projeto\Palmeiras\dao;
    use Projeto\Palmeiras\dao\Conexao;

    class Logar{
        public function logarUsuario(Conexao $conexao, string $email, string $senha){ 
            try{
                $conn = $conexao -> conectar();

                $sql = "select * from cliente where email = '$email' and senha = '$senha'";
                $resultado = mysqli_query($conn, $sql);
                
                if($resultado){                    
                    $dado = mysqli_fetch_Array($resultado);
                    $_SESSION['usuario'] = $dado['nome'];
                    return "<br><br>Login realizado com sucesso!";
                }
                else{
                    return "<br><br>Login inválido!";
                }
            }catch(Exception $erro){
                echo "<br><br>Algo deu errado!<br><br>$erro";
            }
        }
    }
?>