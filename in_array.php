<?php
$permissoes = ['ler', 'escrever', 'executar'];

if (in_array('escrever', $permissoes)) {
    echo "O usuário pode escrever.";
}
// Saída: O usuário pode escrever.


