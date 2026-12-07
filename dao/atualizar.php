<?php
 namespace Projeto\Palmeiras\dao;
 use Projeto\Palmeiras\dao\Conexao;

    class Atualizar{
        function atualizarUsuario(Conexao $conexao,
                                        int $CPF,
                                        string $campo,
                                        string $novoDado){
        
            try
            {
                $conn = $conexao->conectar();
                $sql = "update cliente set $campo = '$novoDado' where CPF = '$CPF'";
                $result = mysqli_query($conn, $sql);
                if($result){
                    return "<br><br>Atualizado com Sucesso!"; 
                }
                return "<br><br>Atualização Falhou.";
            }catch(Exception $erro){
                echo "<br><br>Algo deu errado<br>$erro";
            }
        }//fim do atualizarUsuario
    }//Fim da classe Atualizar
?>