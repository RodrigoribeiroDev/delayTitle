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

        echo "<pre>";
        echo "<b>N DOCUMENTO</b> " . $numedoc;
        echo "<br>";
        echo "<b>CODIGO FORNECEDOR - NOME FORNECEDOR</b> " . $nomefor . $codifor;
        echo "<br>";
        echo "Valor " . $valorve;
        echo "</pre>";

        if($dataven < date('Y-m-d') && $datapag == "\N"){
            echo " Pagamento em atraso! ";
            echo $dataven;
        }else{
            echo "Pagamento OK!";
        }
        
    }


}
?>
 