<?php
session_start();
?>

<h2>Lista de Tarefas</h2>

<?php

if(isset($_SESSION['tarefas'])){

    foreach($_SESSION['tarefas'] as $tarefa){

        echo "Descrição: " . $tarefa['descricao'] . "<br>";
        echo "Prioridade: " . $tarefa['prioridade'] . "<br>";
        echo "Prazo: " . $tarefa['prazo'] . "<br>";
        echo "Lembrete: " . $tarefa['lembrete'] . "<br>";
        echo "<hr>";
    }

}else{
    echo "Nenhuma tarefa cadastrada.";
}

?>

<button><a href="index.php">Voltar</a></button>