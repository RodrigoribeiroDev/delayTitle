<?php
$caminho = __DIR__ . "/contas_a_pagar.csv";

$dados = [];

if (($handle = fopen($caminho, "r")) !== FALSE) {

    
    $header = fgetcsv($handle, 1000, ";");

    while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
   
    $dados[] = [
            'dataven' => $data[3],
            'datapag' => $data[9],
            'numedoc' => $data[0],
            'codifor' => $data[1],
            'nomefor' => $data[13],
            'valorve' => $data[10],

        ];

    }

    fclose($handle);

    echo "<pre>";


    foreach ($dados as $dado) {
       
        $dataven = $dado['dataven'];
        $datapag = $dado['datapag'];
        $numedoc = $dado['numedoc'];
        $codifor = $dado['codifor'];
        $nomefor = $dado['nomefor'];
        $valorve = $dado['valorve'];

        //baseado dataven
        //titulos a vencer

        $dataAtual = new DateTime();

        $dataven = new DateTime($dado["dataven"]);
        $calculo = $dataven->diff($dataAtual);

        $intervalo = $calculo->days;

        
        $datacompare = $dataven->format("Y-m-d");
        $dataAtualFormat = $dataAtual->format("Y-m-d");


        if($datacompare > $dataAtualFormat){
            echo "<pre>";
            echo "Data a vencer! ";
            echo "<br>";
            echo "Dias restantes para o vencimento {$intervalo}.";
            echo "<pre>";
            echo "<b>N DOCUMENTO</b> " . $numedoc;
            echo "<br>";
            echo "<b>CODIGO FORNECEDOR - NOME FORNECEDOR</b> " . $nomefor . $codifor;
            echo "<br>";
            echo "Datas a vencer: " . $dataven->format('d-m-Y');
            echo "</pre>";
        }else{
            echo "<pre>";
            echo "Data vencida! ";
            echo "<pre>";
            echo $dataven->format('d-m-Y');
        }
  
    }   
}
?>
 