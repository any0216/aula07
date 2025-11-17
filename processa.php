<?php
include "includes/util.php";

$nome = limpar($_POST['nome']);

/*if (!$nome) {
    echo "Nome inválido";
    exit;
}
*/

echo "Nome tratado: $nome";