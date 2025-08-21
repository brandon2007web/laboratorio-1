<?php
if(($_POST['envio'])){

    $num1 = (int)$_POST['numero1'];
    $num2 = (int)$_POST['numero2'];

    
    $suma = $num1 + $num2;
    echo "La suma es: $suma <br>";

    
    $resta = $num1 - $num2;
    echo "La resta es: $resta <br>";

    
    $multiplicacion = $num1 * $num2;
    echo "La multiplicación es: $multiplicacion <br>";

   
    if($num2 != 0){
        $division = $num1 / $num2;
        echo "La división es: $division <br>";
    } else {
        echo "No se puede dividir entre 0 <br>";
    }
}
?>
