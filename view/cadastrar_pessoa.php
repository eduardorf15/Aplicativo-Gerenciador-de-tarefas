<?php
    namespace projeto\view;
    require_once("../model/Pessoa.php");//Chamando o arquivo
    use Projeto\model\Pessoa;//Chamando a classe que está no arquivo pessoa.php
    //Instanciar uma variável da classe pessoa
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 
    <title>Pagina de Cadastro</title>
</head>
<body>
    <h2>Cadastar</h2>
    <br>
    <form method="POST">
        <label>Nome: </label>
        <br>
        <input type="text" name="nome" id="nome"/>
        <br><br>
        <label>Email: </label>
        <br>
        <input type="text" name="email" id="email"/>
        <br><br>
        <label>Digite uma Senha: </label>
        <input type="number" name="senha" id="senha"/>
        <br><br>
        <button type="submit">Cadastrar</button>
        <br><br>
 
        <?php
                session_start();
 
                try{
                   
                    $nome       = $_POST['nome'];
                    $email      = $_POST['email'];
                    $senha      = $_POST['senha'];
               
                   
                   
                    $pessoa = new pessoa ($nome, $email, $senha);
 
                    $_SESSION['pessoa'] = $pessoa;
                   
                }catch(Except $erro){
                    echo "Algo deu errado!!! <br><br> $erro";
                }
            ?>
        </button>
        <?php
            echo $pessoa->imprimir();
        ?>
 
    </form>
    <button><a href="index.php">Voltar</a></button>
</body>
</html>