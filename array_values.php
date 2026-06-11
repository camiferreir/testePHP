<?php
$capitais = [
    'Brasil'  => 'Brasília',
    'Portugal' => 'Lisboa'
];
$cidades = array_values($capitais);
// $cidades é: ["Brasília", "Lisboa"]
print_r($cidades);
