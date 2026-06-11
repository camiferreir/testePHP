<?php
var_dump(is_numeric(123));     // Saída: bool(true)
var_dump(is_numeric("123.45")); // Saída: bool(true)
var_dump(is_numeric("Olá"));   // Saída: bool(false)
