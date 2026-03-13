<?php 
    session_start();
    require_once("../model/Tarefa.php");
    
    $descricao = $_POST['descricao'];
    $prioridade = $_POST['prioridade'];
    $prazo = $_POST['prazo'];
    $lembrete = $_POST['lembrete'];
    
    $tarefa = [
        "descricao" => $descricao,
        "prioridade" => $prioridade,
        "prazo" => $prazo,
        "lembrete" => $lembrete
    ];
    
    $_SESSION['tarefas'][] = $tarefa;
    
    header("Location: ../view/listarTarefas.php");
    exit;
    
    require_once("../model/Tarefa.php");

    $descricao = $_POST['descricao'];
    $prioridade = $_POST['prioridade'];
    $prazo = $_POST['prazo'];
    $lembrete = $_POST['lembrete'];

    $tarefa = new Tarefa($descricao, $prioridade, $prazo, $lembrete);

    echo"<h2>Tarefa Registrada com sucesso!</h2>";

    echo "Descrição: ".$tarefa->getDescricao()."<br>";
    echo "Prioridade: ".$tarefa->getPrioridade()."<br>";
    echo "Prazo: ".$tarefa->getPrazo()."<br>";
    echo "Lembrete: ".$tarefa->getLembrete()."<br>";
?>