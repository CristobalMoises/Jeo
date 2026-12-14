# Jeo
<?php
session_start();
 
// Reiniciar partida
if (isset($_GET['reiniciar'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
 
// 5 y 6. Inicializar equipos, marcador y estado del tablero
if (!isset($_SESSION['puntos'])) {
    $_SESSION['puntos'] = [1 => 0, 2 => 0];
    $_SESSION['turno'] = 1;
    $_SESSION['respondidas'] = [];
    $_SESSION['mensaje'] = "";
}
 
// 2. Cinco categorías del tema: Tablas HTML, filas, columnas y estilos CSS
$categorias = [
    "ESTRUCTURA BÁSICA",
    "FILAS Y CELDAS",
    "ATRIBUTOS DE CELDA",
    "BORDES Y ESPACIADO",
    "ESTILOS CSS TABLAS"
];
 
// 4. Valores de 100 a 500 puntos
$valores = [100, 200, 300, 400, 500];
 
// 3. Cinco preguntas por categoría
$preguntas = [
    [
        "¿Qué etiqueta HTML define el contenedor principal de una tabla?",
        "¿Qué etiqueta agrupa el contenido del encabezado de una tabla?",
        "¿Qué etiqueta agrupa el cuerpo principal de datos de una tabla?",
        "¿Qué etiqueta agrega un título o leyenda descriptiva a toda la tabla?",
        "¿Qué etiqueta define el pie de página de una tabla?"
    ],
    [
        "¿Qué etiqueta crea una nueva fila dentro de una tabla?",
        "¿Qué etiqueta define una celda de datos estándar?",
        "¿Qué etiqueta define una celda de encabezado (en negrita y centrada)?",
        "¿Cuál es la etiqueta padre directa de <td> y <th>?",
        "¿Qué atributo en <th> indica si el encabezado es de columna o fila?"
    ],
    [
        "¿Qué atributo permite que una celda abarque varias columnas?",
        "¿Qué atributo permite que una celda abarque varias filas?",
        "¿Qué etiqueta aplica estilos a columnas enteras sin usar clases en cada celda?",
        "En una tabla de 4 columnas, si una celda tiene colspan='2', ¿cuántas celdas normales caben en esa fila?",
        "¿Qué etiqueta agrupa una o más etiquetas <col>?"
    ],
    [
        "¿Qué propiedad CSS fusiona los bordes de las celdas en uno solo?",
        "¿Qué propiedad CSS define la distancia entre bordes de celdas adyacentes?",
        "¿Qué propiedad CSS controla el espacio interno entre el texto y el borde de la celda?",
        "¿Qué valor de border-collapse mantiene separados los bordes de cada celda?",
        "¿Qué propiedad CSS oculta las celdas que no tienen contenido?"
    ],
    [
        "¿Qué selector CSS permite crear filas alternas tipo 'cebra' (pares/impares)?",
        "¿Qué propiedad CSS alinea el texto verticalmente dentro de un <td>?",
        "¿Qué propiedad CSS fuerza a la tabla a respetar los anchos definidos?",
        "¿Qué pseudo-clase CSS resalta toda una fila al pasar el cursor encima?",
        "¿Qué propiedad CSS controla si el <caption> va arriba o abajo de la tabla?"
    ]
];
$opciones = [
    [
        ["<table>", "<tab>", "<grid>", "<tbl>"],
        ["<thead>", "<header>", "<th-group>", "<top>"],
        ["<tbody>", "<main>", "<tcontent>", "<body>"],
        ["<caption>", "<title>", "<label>", "<legend>"],
        ["<tfoot>", "<footer>", "<tbottom>", "<end>"]
    ],
    [
        ["<tr>", "<row>", "<trow>", "<line>"],
        ["<td>", "<tc>", "<cell>", "<data>"],
        ["<th>", "<head>", "<title>", "<td-bold>"],
        ["<tr>", "<table>", "<thead>", "<tbody>"],
        ["scope", "type", "direction", "align"]
    ],
    [
        ["colspan", "rowspan", "merge", "span-col"],
        ["rowspan", "colspan", "vspan", "height-span"],
        ["<col>", "<column>", "<colgroup>", "<cellgroup>"],
        ["2 celdas", "3 celdas", "1 celda", "4 celdas"],
        ["<colgroup>", "<colset>", "<columns>", "<group>"]
    ],
    [
        ["border-collapse: collapse;", "border-style: single;", "border-merge: true;", "border-spacing: 0;"],
        ["border-spacing", "margin", "cell-gap", "padding"],
        ["padding", "margin", "border-spacing", "text-indent"],
        ["separate", "split", "divide", "apart"],
        ["empty-cells: hide;", "cell-visibility: none;", "blank-cells: hidden;", "display: empty;"]
    ],
    [
        ["tr:nth-child(even)", "tr:alternate", "tr:zebra", "tr:every-2"],
        ["vertical-align", "align-items", "text-valign", "justify-content"],
        ["table-layout: fixed;", "table-width: strict;", "box-sizing: fixed;", "overflow-table: lock;"],
        ["tr:hover", "tr:focus", "tr:active", "tr:over"],
        ["caption-side", "caption-align", "title-position", "table-caption"]
    ]
];
 
// 8. Respuestas correctas
$respuestas = [
    ["<table>", "<thead>", "<tbody>", "<caption>", "<tfoot>"],
    ["<tr>", "<td>", "<th>", "<tr>", "scope"],
    ["colspan", "rowspan", "<col>", "2 celdas", "<colgroup>"],
    ["border-collapse: collapse;", "border-spacing", "padding", "separate", "empty-cells: hide;"],
    ["tr:nth-child(even)", "vertical-align", "table-layout: fixed;", "tr:hover", "caption-side"]
];
 
// 9. Validación automática y actualización de puntaje
if (isset($_POST["validar"])) {
    $id = (int) $_POST["id"];
    $posicion = (int) $_POST["posicion"];
    $respuestaUsuario = $_POST["respuesta_usuario"];
    $clave = $id . "_" . $posicion;
 
    if (!in_array($clave, $_SESSION['respondidas'])) {
        $_SESSION['respondidas'][] = $clave;
        $puntos = $valores[$posicion];
        $equipo = $_SESSION['turno'];
 
        if ($respuestaUsuario === $respuestas[$id][$posicion]) {
            $_SESSION['puntos'][$equipo] += $puntos;
            $_SESSION['mensaje'] = "¡Correcto! Equipo $equipo suma $puntos puntos.";
        } else {
            $_SESSION['puntos'][$equipo] -= $puntos;
            $_SESSION['mensaje'] = "Incorrecto. La respuesta era: " . htmlspecialchars($respuestas[$id][$posicion]) . ". Equipo $equipo pierde $puntos puntos.";
        }
 
        // Cambiar turno
        $_SESSION['turno'] = ($equipo === 1) ? 2 : 1;
    }
}
 
// 10. Verificar si ya se respondieron las 25 casillas o se pidió finalizar
$juegoTerminado = (count($_SESSION['respondidas']) >= 25) || isset($_GET['finalizar']);
?>
 
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jeopardy Tablas HTML y CSS</title>
<style>
        body {
            font-family: Arial, sans-serif;
            background: #101b35;
            color: white;
            text-align: center;
        }
 
        table {
            width: 95%;
            margin: 20px auto;
            border-collapse: separate;
            border-spacing: 6px;
        }
 
        th, td {
            background: #174a83;
            padding: 18px 8px;
            border-radius: 6px;
        }
 
        th {
            background: #0b7a8f;
        }
 
        td a {
            color: #ffd45a;
            text-decoration: none;
            font-size: 22px;
            font-weight: bold;
        }
 
        td a:hover {
            color: white;
        }
 
        .usada {
            background: #0c2544;
            color: #6c88ab;
            font-weight: bold;
        }
 
        button, .boton {
            background: #0b7a8f;
            color: white;
            border: none;
            padding: 10px 16px;
            margin: 5px;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
 
        button:hover, .boton:hover {
            background: #174a83;
        }
</style>
</head>
<body>
 
<h1>JEOPARDY: TABLAS HTML Y CSS</h1>
 
<!-- 5 y 6. Marcador de ambos equipos -->
<p style="font-size: 20px;">
<strong>Equipo 1:</strong> <?php echo $_SESSION['puntos'][1]; ?> pts &nbsp;&nbsp;|&nbsp;&nbsp;
<strong>Equipo 2:</strong> <?php echo $_SESSION['puntos'][2]; ?> pts
</p>
 
<?php if (!empty($_SESSION['mensaje'])): ?>
<p style="color: #ffd45a; font-weight: bold;"><?php echo $_SESSION['mensaje']; ?></p>
<?php $_SESSION['mensaje'] = ""; ?>
<?php endif; ?>
 
<?php if ($juegoTerminado): ?>
<!-- 10. Pantalla final -->
<h2>¡JUEGO TERMINADO!</h2>
<?php
    $p1 = $_SESSION['puntos'][1];
    $p2 = $_SESSION['puntos'][2];
 
    if ($p1 > $p2) {
        echo "<h3>¡El ganador es el Equipo 1 con $p1 puntos!</h3>";
    } elseif ($p2 > $p1) {
        echo "<h3>¡El ganador es el Equipo 2 con $p2 puntos!</h3>";
    } else {
        echo "<h3>¡Empate a $p1 puntos!</h3>";
    }
    ?>
<a href="index.php?reiniciar=1" class="boton">Jugar de nuevo</a>
 
<?php else: ?>
 
    <p>Turno actual: <strong style="color: #ffd45a;">Equipo <?php echo $_SESSION['turno']; ?></strong></p>
 
    <!-- 1. Tablero de 5 columnas por 5 filas -->
<table>
<tr>
<?php foreach ($categorias as $categoria) { ?>
<th><?php echo $categoria; ?></th>
<?php } ?>
</tr>
 
        <?php foreach ($valores as $pos => $valor) { ?>
<tr>
<?php foreach ($categorias as $indice => $categoria) { ?>
<?php $clave = $indice . "_" . $pos; ?>
<?php if (in_array($clave, $_SESSION['respondidas'])): ?>
<td class="usada">---</td>
<?php else: ?>
<td>
<a href="index.php?id=<?php echo $indice; ?>&puntos=<?php echo $valor; ?>">
<?php echo $valor; ?>
</a>
</td>
<?php endif; ?>
<?php } ?>
</tr>
<?php } ?>
</table>
 
    <!-- 7 y 8. Pregunta seleccionada y opciones para validar -->
<?php
    if (isset($_GET["id"]) && isset($_GET["puntos"])) {
        $id = (int) $_GET["id"];
        $puntos = (int) $_GET["puntos"];
        $posicion = array_search($puntos, $valores);
        $clave = $id . "_" . $posicion;
 
        if ($id >= 0 && $id < 5 && $posicion !== false && !in_array($clave, $_SESSION['respondidas'])) {
            $opcionesPregunta = $opciones[$id][$posicion];
            shuffle($opcionesPregunta);
 
            echo "<p>Seleccionaste <strong>" . $categorias[$id] . "</strong> por <strong>" . $puntos . " puntos</strong>.</p>";
            echo "<h2>" . htmlspecialchars($preguntas[$id][$posicion]) . "</h2>";
 
            echo '<form method="POST" action="index.php">';
            echo '<input type="hidden" name="id" value="' . $id . '">';
            echo '<input type="hidden" name="posicion" value="' . $posicion . '">';
            echo '<input type="hidden" name="respuesta_usuario" value="">';
 
            foreach ($opcionesPregunta as $opcion) {
                echo '<button type="submit" name="validar" onclick="this.form.respuesta_usuario.value=this.innerText;">' . htmlspecialchars($opcion) . '</button>';
            }
 
            echo '</form>';
        }
    }
    ?>
 
    <br>
<a href="index.php?reiniciar=1" class="boton">Reiniciar</a>
<a href="index.php?finalizar=1" class="boton">Finalizar juego</a>
 
<?php endif; ?>
 
</body>
</html>
