<?php
$frase = "O gato subiu no telhado.";
$posicao = strpos($frase, "gato");

if ($posicao !== false) {
    echo "A palavra 'gato' foi encontrada na posição: " . $posicao;
} else {
    echo "A palavra 'gato' não foi encontrada.";
}

