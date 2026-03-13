<?php
    namespace projeto\model;//determinando o local do arquivo pessoa
 
    class Pessoa{
        //public - todos visualizam mexer
        //private - so a classe mae pode visualizar
        //protected - so quem faz parte da familia consegue visualizar esse dado
       
        private string $nome; // tipo de variavel
        private string $email;
        private string $senha;
 
        //primeiro grande metodo de qualquer classe
 
        public function __construct(string $nome,
                                    string $email,
                                    int $senha)
        {
            $this->nome     = $nome;
            $this->email    = $email;
            $this->senha    = $senha;  
        }//fim do construtor com parâmetros
        //Metodo get e set
        public function __get(string $dado):mixed
        {
            return $this->dado;
        }// fim do get
 
        public function __set(string $variavel, string $novoDado):void
        {
            $this-> variavel = $novoDado;
        }//fim do set
 
        // Visualizar dados
        public function imprimir():string
        {
            return "<br>Nome: ".$this->nome.
                   "<br>Email: ".$this->email.
                   "<br>Senha: ".$this->senha;      
        }// fim do metodo
 
  }// fim da classe pessoa
?>