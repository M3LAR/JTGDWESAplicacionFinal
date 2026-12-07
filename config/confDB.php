<?php

/** @author Jesús Temprano Gallego
 *  @since 16/12/2025
 */

/*  Configuración de conexión.
    En local sin variables de entorno se mantienen los valores históricos.
    En Docker/homelab se inyectan DB_HOST, DB_NAME, DB_USER y DB_PASSWORD.
*/

define('DBHost', getenv('DB_HOST') ?: '10.199.11.252');
define('DBName', getenv('DB_NAME') ?: 'DBJTGDWESAplicacionFinal');
define('DBUser', getenv('DB_USER') ?: 'userJTGDWESAplicacionFinal');
define('DBPass', getenv('DB_PASSWORD') ?: 'paso');
define('DSN', 'mysql:host=' . DBHost . ';dbname=' . DBName . ';charset=utf8mb4');

const ResultadosPorPagina = 5;
