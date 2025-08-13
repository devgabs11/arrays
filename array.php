  <?php
  echo "<h1>  ARRAYS</h1 >";
  echo "UM ARRAY É NA VERDADE, UM MAPA ORDENADO.<br>OU SEJA É UM TIPO QUE RELACIONA VALORES A CHAVES.<br>PORTANTO, É UMA LISTA DE VALORES QUE SERÃO ARMAZENADOS NA MEMÓRIA ";
  echo "<hr>";
  echo "<h2>criando o array</h2> "; 
  $arr = ["primeiro","segundo","terceiro"];
   print_r($arr);
   echo "<hr>";
  echo "<h2>outra maneira de criar o array</h2> "; 
  $arr = array ("primeiro","segundo","terceiro");
   print_r($arr);
   echo "<hr>";
   echo "<h2>utilizando o índoce do array</h2> "; 
   $arr = array ("primeiro","segundo","terceiro");
    echo $arr [2];
    echo "<hr>";
   echo "<h2> array assosiativo </h2> "; 
   $arr = array ("nome"=>"Alberto","sobrenome"=>"robeto","idade"=>"105");
   echo "nome: ".$arr["nome"]."<br>";
    echo "sobrenome;  ".$arr["sobrenome"]."<br>";
    echo "idade; ".$arr["idade"];
  $arr = array(
     
  array("primeiro", "segundo"),
  array("terceiro","quarto" )


  );
  print_r($arr);
  echo"br>";
  print_r($arr[0]);
echo"<br>";
echo $arr[1][1];
echo "<hr>";
echo"<h2>contando os elementos de um array</h2>";
$numeros = [1,2,300,7000,23,56,89,21,54,34,345];
 echo count($numeros);

 echo "<hr>";
 echo "<h2>Adicionando dinamicamente elementos em um array</h2>";
 $arr = array();
 $arr[] = "azul";
 $arr[] = "vermelho";
 $arr[] = "amarelo";
 print_r($arr);


 echo "<hr>";
 echo "<h2>Adicionando no inicio do array</h2>";
 $frutas = array("maçã","melão","melancia");
 array_unshift($frutas,"abacaxi");
 print_r($frutas);

 
 echo "<hr>";
 echo "<h2>Adicionando no final do array</h2>";
 $frutas = array("maçã","melão","melancia");
 array_push($frutas,"abacaxi");
 print_r($frutas);
 


 echo "<hr>";
 echo "<h2>removendo o primeiro elemento do array</h2>";
 $frutas = array("maçã","melão","melancia");
 array_shift($frutas);
 print_r($frutas);  
 

 
 echo "<hr>";
 echo "<h2>procurando um elemento do array</h2>";
 $frutas = array("maçã","melão","melancia","uva","goiaba","amora");
 $proc ="melancia";
 $index = array_search($proc, $frutas);
 if ($index !== false){
echo"o elemento $proc esta na posição $index";
 }else{
    echo "elemento não encontrado";
 }
  ?>