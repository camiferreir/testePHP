<?php
$data_nascimento = new DateTime('1990-05-15');
$hoje = new DateTime();

$intervalo = $hoje->diff($data_nascimento);

// O $intervalo é um objeto DateInterval
echo "Você tem " . $intervalo->y . " anos.";
// Saída: Você tem 35 anos.

// Você também pode ver a diferença total em dias
echo "Diferença total de dias: " . $intervalo->days;
