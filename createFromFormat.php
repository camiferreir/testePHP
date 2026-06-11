<?php
$data_string = '20/03/2026';
$formato = 'd/m/Y'; // Informa ao PHP como a string está formatada

$data_obj = DateTime::createFromFormat($formato, $data_string);

echo "O ano é: " . $data_obj->format('Y');
// Saída: O ano é: 2026
