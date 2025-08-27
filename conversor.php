<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valor = $_POST["valor"];
    $moeda = $_POST["moeda"];

    //Professor, estou me baseando na conversão do dia 27/08/2025
    $taxas = [
        "dolar" => 0.18,  // 1 real = 0.18 dólar
        "euro" => 0.16,   // 1 real = 0.16 euro
        "libra" => 0.14   // 1 real = 0.14 libra
    ];

    if (isset($taxas[$moeda])) {
        $valorConvertido = $valor * $taxas[$moeda];
        echo "<h2>Resultado da Conversão</h2>";
        echo "Valor em Reais: R$ " . number_format($valor, 2, ',', '.') . "<br>";

        switch ($moeda) {
            case 'dolar':
                echo "Convertido para Dólar: US$ " . number_format($valorConvertido, 2, ',', '.');
                break;
            case 'euro':
                echo "Convertido para Euro: € " . number_format($valorConvertido, 2, ',', '.');
                break;
            case 'libra':
                echo "Convertido para Libra: £ " . number_format($valorConvertido, 2, ',', '.');
                break;
        }
    } else {
        echo "Moeda inválida.";
    }
} else {
    echo "Método inválido.";
}
?>
