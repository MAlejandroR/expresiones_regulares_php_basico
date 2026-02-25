<?php
require_once 'vendor/autoload.php';

use Validar\Validar;


ini_set('display_errors', 1);
error_reporting(E_ALL);

if (isset($_POST['submit'])) {
    $patron = $_POST['patron'];
    $cadena = $_POST['cadena'];
    if (Validar::validar_expresion_regular($patron, $cadena))
        $msj = "La cadena <span style='color:green'>$cadena</span> sí cumple la expresion regular $patron";
    else
        $msj = "La cadena <span style='color:red'>$cadena</span> NO cumple la expresion regular $patron";
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<fieldset style="background:antiquewhite; width:50%; margin:10% ">
    <legend>Expresiones regularaes</legend>
    <form action="index.php" method="POST">
        <table>
            <tr>
                <td>Patrón</td>
                <td><input type="text" name="patron" value="<?=$patron??""?>"id=""></td>
            </tr>
            <tr>
                <td>Cadena</td>
                <td><input type="text" name="cadena" value="<?=$cadena??"" ?>"id=""></td>
            </tr>

        </table>
        <input type="submit" name="submit" value="Evaluar"/>
    </form>
    <?php if (isset($msj)): ?>
        <fieldset style="background:antiquewhite; width:50%; margin:10% ">
            <legend>Resultado de la valoración</legend>
            <?= $msj ?>

        </fieldset>
    <?php endif; ?>

</fieldset>

</body>
</html>
