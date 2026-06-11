<?php
$hoje = new DateTime();
echo "Hoje é: " . $hoje->format('d/m/Y') . "\n";

// Adiciona 10 dias
$hoje->modify('+10 days');
echo "Daqui a 10 dias será: " . $hoje->format('d/m/Y') . "\n";

// Subtrai 1 mês
$hoje->modify('-1 month');
echo "Um mês atrás era: " . $hoje->format('d/m/Y') . "\n";
