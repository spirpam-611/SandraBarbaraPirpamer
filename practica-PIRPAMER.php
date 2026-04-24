<?php
/**
 * Script de utilidades para gestión de usuarios y cálculos.
 * @author Sandra Barbara Pirpamer
 * @version 1.0.0
 * @since 1.0.0
 * @package Aplicacion
 */

/**
 * Realiza la suma de dos números enteros.
 * @param int $a Primer sumando.
 * @param int $b Segundo sumando.
 * @return int Resultado de la suma.
 * @throws Exception Si alguno de los números es negativo.
 * @internal Esta función utiliza el operador aritmético estándar de PHP.
 */
function sumar(int $a, int $b): int {
    if ($a < 0 || $b < 0) {
        throw new Exception("No se permiten números negativos.");
    }
    //Modificación: cambiamos el orden de los sumandos
    return $b + $a;
}

/**
 * Valida las credenciales de acceso de un usuario.
 * @param string $usuario Nombre de usuario.
 * @param string $password Contraseña de acceso.
 * @return bool True si las credenciales son correctas, false en caso contrario.
 * //Modificación: eliminamos el elemento internal
 */
function validarAcceso(string $usuario, string $password): bool {
    if ($usuario === "admin" && $password === "1234") {
        return true;
    }
    return false;
}

/**
 * Saluda al usuario con un mensaje personalizado.
 * @param string $nombre Nombre del usuario.
 * @return string Mensaje de bienvenida.
 * @deprecated Esta función será eliminada en la versión 2.0.0.
 * @internal El mensaje está formateado en UTF-8.
 */
function saludar(string $nombre): string {
    //Modificación: cambiamos el saludo de hola a bienvenido/a
    return "Bienvenido/a, " . $nombre;
}

