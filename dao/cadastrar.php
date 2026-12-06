<?php
    namespace Projeto\Palmeiras\dao;
    use Projeto\Palmeiras\dao\Conexao;


    class Cadastrar{
        public function cadastrarUsuario(Conexao $conexao, int $CPF,
                                                            string $nome,
                                                            string $telefone,
                                                            string $endereco,
                                                            string $email,
                                                            string $senha)
        {
            try
            {
                $conn = $conexao -> conectar(); //Conectando com o Sql
                $sql="Insert into cliente(CPF, nome, telefone, endereco, email, senha)
                values('$CPF','$nome','$telefone','$endereco','$email','$senha')";

                $result = mysqli_query($conn,$sql);
                if($result){
                    return "<br><br>Cadastro Concluído!";
                }
                else{
                    return "<br><br>Não Cadastrado";
                }
            }catch(Exception $erro)
            {
                echo "<br><br>Algo deu errado!<br><br>$erro";
            }            
        }
    }
?>