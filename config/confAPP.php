<?php

/** @author Jesús Temprano Gallego
 *  @since 16/12/2025
 */

require_once 'core/231018libreriaValidacion.php';

require_once 'model/DBPDO.php';
require_once 'model/Usuario.php';
require_once 'model/UsuarioPDO.php';
require_once 'model/AppError.php';
require_once 'model/REST.php';
require_once 'model/ImagenNasa.php';
require_once 'model/Departamento.php';
require_once 'model/DepartamentoPDO.php';
require_once 'model/JuegoSteam.php';
require_once 'model/Calculadora.php';

define('NASA_KEY', getenv('NASA_API_KEY') ?: '779UxkhQlroYxeSVtJe5YN16lYt0EYrLi6Y8Chhf'); // Clave de API de NASA

const preguntaSeguridad = "pimentel";

$controlador = [
    "inicioPublico" => "controller/cInicioPublico.php",
    "login" => "controller/cLogin.php",
    "inicioPrivado" => "controller/cInicioPrivado.php",
    "detalle" => "controller/cDetalle.php",
    "registro" => "controller/cRegistro.php",
    "wip" => "controller/cWIP.php",
    "error" => "controller/cError.php",
    "rest" => "controller/cREST.php",
    "mtoDep" => "controller/cMtoDepartamentos.php",
    "cuenta" => "controller/cMiCuenta.php",
    "detalleNasa" => "controller/cImagenNasa.php",
    "modificarDpto" => "controller/cConsultarModificarDepartamento.php",
    "verDpto" => "controller/cConsultarModificarDepartamento.php",
    "eliminarDpto" => "controller/cEliminarDepartamento.php",
    "crearDpto" => "controller/cCrearDepartamento.php",
    "mtoUsuarios" => "controller/cMtoUsuarios.php",
    "verUsuario" => "controller/cConsultarUsuario.php",
    "eliminarUsuario" => "controller/cEliminarUsuario.php",
];

$vista = [
    "layout" => "view/layout.php",
    "inicioPublico" => "view/vInicioPublico.php",
    "login" => "view/vLogin.php",
    "inicioPrivado" => "view/vInicioPrivado.php",
    "detalle" => "view/vDetalle.php",
    "registro" => "view/vRegistro.php",
    "wip" => "view/vWIP.php",
    "error" => "view/vError.php",
    "rest" => "view/vREST.php",
    "mtoDep" => "view/vMtoDepartamentos.php",
    "cuenta" => "view/vMiCuenta.php",
    "detalleNasa" => "view/vImagenNasa.php",
    "modificarDpto" => "view/vConsultarModificarDepartamento.php",
    "verDpto" => "view/vConsultarModificarDepartamento.php",
    "eliminarDpto" => "view/vEliminarDepartamento.php",
    "crearDpto" => "view/vCrearDepartamento.php",
    "mtoUsuarios" => "view/vMtoUsuarios.php",
    "verUsuario" => "view/vConsultarUsuario.php",
    "eliminarUsuario" => "view/vEliminarUsuario.php",
];