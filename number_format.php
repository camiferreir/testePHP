<?php
$preco = 1250.75;

// Formato brasileiro (2 casas, vírgula decimal, ponto milhar)
echo number_format($preco, 2, ',', '.');
// Saída: 1.250,75

// Formato simples (sem casas decimais)
echo number_format($preco);
// Saída: 1,251 (arredonda)
