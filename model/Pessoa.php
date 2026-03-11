<?php
     namespace Projeto\model;//Determinando o local do arquivo Pessoa

     class Pessoa{
         //public - Todo mundo visualiza
         //protected - Familia Visualiza (herança)
         //privati - Apenas a classe mãe visuliza

         private int $codigo;//Tipo da variavel
         private string $nome;
         private float $cpf;
         private string $telefone;
         private string $endereco;
         private boolean $status;//true or false

         //Primeiro método de qulquer classe
           public function __contruct(){
               $this->codigo   = 0;///Instanciando
               $this->nome     = '';
               $this->cpf      = 0;
               $this->telefone = "";
               $this->endereco = "";
               $this->status   =true;
           }//fim do método construtor

           public function __contruct(int $codigo,
                                      string $nome, 
                                      float $cpf, 
                                      string $endereco, 
                                      boolean $status)
     {
         $this-> codigo    = $codigo;
         $this->nome       = $nome;
        $this->cpf         = $cpf;
        $this->telefone    = $telefone;
        $this->endereco    = $endereco
        $this->status      = $status;
     }//fim do construtor com parâmetros
     
    //Método Get e Set
    public function __get(string $dado):mixed
    {
        return $this->dado;
    }//fim do get

         public function __set(string $variavel, string $novoDado):void
    {
        $this->veriavel = $novoDado;
    }//fim do set

        public function imprimir():string
    {
        return "<br>Código: ",$this->codigo.
               "<br>Nome: ".$this->nome.
               "<br>Cpf: ".$this->cpf.
               "<br>Telefone: ".$this->telefone.
              "<br>Endereco: ".$this->endereco.
              "<br>Status: ".$this->status;
    }//fim do método

     }//fim da classe pessoas
?>