<?php
var_dump(is_int(123));     // Saída: bool(true)
var_dump(is_int(123.45));  // Saída: bool(false)
var_dump(is_int("123"));   // Saída: bool(false) - É uma string!
