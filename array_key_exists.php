<?php
$config = [
    'usuario' => 'admin',
    'senha'   => '123'
];

if (array_key_exists('usuario', $config)) {
    echo "A chave 'usuario' existe.";
}
// Saída: A chave 'usuario' existe.

