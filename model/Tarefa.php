<?php 
class Tarefa{
    private $descricao;
    private $prioridade;
    private $prazo;
    private $lembrete;

    public function __construct($descricao, $prioridade, $prazo, $lembrete){
        $this->descricao = $descricao;
        $this->prioridade = $prioridade;
        $this->prazo = $prazo;
        $this->lembrete = $lembrete;
    }

    public function getDescricao(){
        return $this->descricao;
    }

    public function getPrioridade(){
        return $this->prioridade;
    }

    public function getPrazo(){
        return $this->prazo;
    }

    public function getLembrete(){
        return $this->lembrete;
    }

    
}

?>