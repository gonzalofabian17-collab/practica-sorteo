<?php

// Define una función llamada "comprobarsorteo" que recibe el número introducido por el usuario ($entrada).
function comprobarsorteo($entrada)
{
    // Genera un número entero aleatorio entre 0 y 99999 y "%05d" le añade ceros a la izquierda para que siempre tenga 5 cifras (ej: "00425").
    $numero_aleatorio = sprintf("%05d", random_int(0, 99999));

    // Compara el valor introducido con el número aleatorio generado.
    if ($entrada == $numero_aleatorio) {
        // Devuelve true si coinciden.
        return true;
    } else {
        // Devuelve false si no coinciden.
        return false;
    }
}

// Crea una variable vacía para guardar el mensaje que se mostrará al final.
$mensaje = "";

// Comprueba si llegó el parámetro "numero" por GET y si no está vacío.
if (isset($_GET["numero"]) && $_GET["numero"] !== "")
{
    // Elimina espacios en blanco al principio y al final del texto recibido.
    $numero = trim($_GET["numero"]);

    // Convierte caracteres especiales en entidades HTML seguras para evitar inyección de código (XSS).
    $numero = htmlspecialchars($numero);

    // Llama a la función comprobarsorteo pasándole el número ya limpio.
    if (comprobarsorteo($numero)) {
        // Prepara el mensaje si la función devolvió true.
        $mensaje = "Tu número " . $numero . " coincide.";
    } else {
        // Prepara el mensaje si la función devolvió false.
        $mensaje = "Tu número " . $numero . " no coincide.";
    }
}
else
{
    // Si no se envió ningún número o quedó vacío, guarda este aviso.
    $mensaje = "No ha introducido ningún número";
}

// Imprime el mensaje final dentro de una etiqueta de párrafo HTML.
print("<p>" . $mensaje . "</p>");

?>