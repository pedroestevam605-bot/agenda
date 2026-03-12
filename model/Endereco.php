<?php
     namespace Projeto\model;//Determinando o local do arquivo Pessoa

     class Endereco{
         //public - Todo mundo visualiza
         //protected - Familia Visualiza (herança)
         //privati - Apenas a classe mãe visuliza

         private int $codigo;//Tipo da variavel
         private string $logradouro;
         private float $numero;
         private string $bairro;
         private int $cep;
         private bool $complemento;  //true or false
         private string $cidade;
         private string $estado;
         private string $pais;
    

           public function __construct(int $codigo,
                                      string $logradouro, 
                                      float $numero, 
                                      string $bairro,
                                      int $cep, 
                                      string $complemento,
                                      string $cidade,
                                      string $estado,
                                      string $pais )
    {
         $this-> codigo       = $codigo;//método SET
         $this-> logradouro   = $logradouro;
         $this-> numero       = $numero;
         $this-> bairro       = $bairro;
         $this-> cep          = $cep;
         $this-> complemento  = $complemento;
         $this-> cidade       = $cidade;
         $this-> estado       = $estado;
         $this-> pais         = $pais;
    }//fim do construtor com parâmetros
     
    //Método Get e Set
    public function __get(string $dado):mixed
    {
        return $this->dado;
    }//fim do get

    public function __set(string $variavel, string $novoDado):void
    {
        $this->variavel = $novoDado;
    }//fim do set

        public function imprimir():string
    {
        return "<br>Código: ".$this->codigo.
               "<br>Logradouro: ".$this->logrado.
               "<br>Número ".$this->numero.
               "<br>Bairro ".$this->bairro.
              "<br>Cep".$this->cep.
              "<br>Complemento ".$this->complemento;
              "<br>Cidade ".$this->cidade;
              "<br>Estado ".$this->estado;
              "<br>Pais ".$this->Pais;
    }//fim do método

     }//fim da classe pessoas
?>
</body>
</html>