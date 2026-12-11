<?php
// numero fijo de prueba
$numero = "00092";
/* Calculamos días aleatorios, el gasto total y los años completos */
$dias_jugados = random_int(1, 100000);
$gasto = $dias_jugados * 20;
$anios = floor($dias_jugados / 365);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de la simulación</title>

    <style>
        body {
            background: #0f172a;  /* Fondo azul muy oscuro. */
            font-family: Arial, sans-serif;
            color: white; /* Color por defecto del texto. */
            text-align: center;  /* Centra el texto horizontalmente. */
            padding: 60px 20px; /* Espacio interior arriba/abajo y a los lados. */
        }

        .resultado {
            background: #1e293b; /* Fondo gris azulado un poco más claro que el body. */
            padding: 40px;  /* Espacio interior dentro de la tarjeta. */
            border-radius: 20px;  /* Esquinas redondeadas. */
            max-width: 500px;  /* Ancho máximo para que no se estire demasiado. */
            margin: auto;
            box-shadow: 0 0 20px #0005;
        }

        h1 {
            color: #4ade80;   /* Texto en verde brillante */
        }

        h2 {
            font-size: 45px; /* Tamaño grande para destacar el número. */
            letter-spacing: 8px;  /* Separación entre cada cifra. */
        }

        .dato {
            background: #334155;
            padding: 25px;
            border-radius: 12px;
            margin: 20px 0;
            font-size: 20px;
        }

        .cantidad {
            font-size: 32px;  /* Tamaño más grande que el texto de la etiqueta. */
            font-weight: bold; /* Texto en negrita. */
            margin-top: 10px;  /* Separación respecto al título de la caja. */
        }

        .subtitulo {
            color: #94a3b8;
        }
    </style>
</head>

<body>

    <div class="resultado">
        <!-- Título principal en verde -->
        <h1>¡Número encontrado!</h1>

        <p class="subtitulo">Datos ficticios de prueba</p>

        <h2><?php echo $numero; ?></h2>

        <div class="dato">
            Coste simulado
            <div class="cantidad">
                <?php echo number_format($gasto, 0, ',', '.'); ?> €    <!-- Sin decimales, coma decimal y punto de miles. -->
            </div>
        </div>

        <div class="dato">
            Años completos
            <div class="cantidad">
                <?php echo $anios; ?> años
            </div>
        </div>

    </div>

</body>
</html>