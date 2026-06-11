<?php
$agora = new DateTime();

// Formato Brasileiro
echo $agora->format('d/m/Y H:i:s');
// Saída: 29/10/2025 20:14:15 (ou a hora atual)

// Formato de Banco de Dados (ISO 8601)
echo $agora->format('Y-m-d H:i:s');
// Saída: 2025-10-29 20:14:15
