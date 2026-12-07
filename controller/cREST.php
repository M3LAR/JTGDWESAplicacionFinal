<?php

/**
 * @author Jesús Temprano Gallego
 * @since 16/01/2026
 */

// Si no hay un usuario logueado, redirigimos al login
if (! isset($_SESSION["usuarioDAWJTGDAplicacionFinal"])) {
    $_SESSION["paginaAnterior"][] = $_SESSION["paginaEnCurso"];
    $_SESSION["paginaEnCurso"] = "login";

    // Redirigimos
    header("Location: index.php");
    exit;
}

// Si se ha pulsado el boton detalleNasa
if (isset($_REQUEST['detalleNasa'])) {
    $_SESSION["paginaAnterior"][] = $_SESSION["paginaEnCurso"];
    $_SESSION["paginaEnCurso"] = "detalleNasa";

    // Redirigimos
    header("Location: index.php");
    exit;
}

// Si se ha enviado una fecha, obtenemos la foto de la NASA para esa fecha
if (isset($_REQUEST['fecha'])) {
    // Validamos la fecha el minimo siendo la fecha que la NASA empezo a publicar imagenes, eL maximo la fecha actual
    if (empty(validacionFormularios::validarFecha($_REQUEST['fecha'], date('Y-m-d'), "1995-06-16", 1))) {
        $fotoNasa = REST::getFotoDiaNasa($_REQUEST['fecha']);
        $_SESSION["REST"]["nasa"] = $fotoNasa;
    }
}
// Si no se ha enviado una fecha, obtenemos la foto de hoy
else if (empty($_SESSION["REST"]["nasa"]) || $_SESSION["REST"]["nasa"]->getFecha() === null || $_SESSION["REST"]["nasa"]->getError()["code"] !== null) {
    $fotoNasa = REST::getFotoDiaNasa(date('Y-m-d'));

    if ($fotoNasa->getError()["code"] !== null) {
        $fotoNasa = REST::getFotoDiaNasa(date('Y-m-d', strtotime('-1 day')));
    }

    $_SESSION["REST"]["nasa"] = $fotoNasa;
}

// Si se ha enviado un nombre de juego por GET o POST, obtenemos la info
$nombreJuego = $_REQUEST['juego'] ?? ""; // campo 'juego' enviado desde un formulario o URL
if (!empty($nombreJuego) && empty(validacionFormularios::comprobarAlfaNumerico($nombreJuego))) {
    $juegoSteam = REST::getJuegoSteam($nombreJuego);
    $_SESSION["REST"]["juego"] = $juegoSteam;
} else if (empty($_SESSION["REST"]["juego"])) {
    $juegoSteam = REST::getJuegoSteam();
    $_SESSION["REST"]["juego"] = $juegoSteam;
}

// Si se ha enviado una operación de calculadora
if (isset($_REQUEST['num1'], $_REQUEST['num2'], $_REQUEST['operacion'])) {
    $num1 = (float) $_REQUEST['num1'];
    $num2 = (float) $_REQUEST['num2'];
    $operacion = $_REQUEST['operacion'];

    $calc = REST::getCalculadora($num1, $num2, $operacion);
    $_SESSION["REST"]["calculadora"] = $calc;
} else if (empty($_SESSION["REST"]["calculadora"])) {
    $_SESSION["REST"]["calculadora"] = new Calculadora(0, 0, 'suma', 0);
}

// Inicializamos el array de datos de la vista
$avREST = [
    "nasa" => $_SESSION["REST"]["nasa"],
    "juego" => $_SESSION["REST"]["juego"],
    "calculadora" => $_SESSION["REST"]["calculadora"],
];

$titulo = "REST";

require_once $vista['layout'];