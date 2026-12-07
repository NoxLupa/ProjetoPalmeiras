<?php
    namespace Projeto\Palmeiras\dao;
    use Projeto\Palmeiras\dao\Conexao;

    class Excluir{
        function excluirUsuario(Conexao $conexao, int $cpf){
            try{

            $conn = $conexao -> conectar();
            $sql = "delete from cliente where CPF = '$cpf'";
            $result = mysqli_query($conn, $sql);
            if($result)
            {
                return "Excluído com sucesso!";
            }            
            return "Exclusão falhou!";
            }catch(Exception $erro)
            {
                return "<br><br>Algo deu errado!<br><br>$erro";
            }
        }//fim do excluir veterinario
    }//fim da classe exluir
?>