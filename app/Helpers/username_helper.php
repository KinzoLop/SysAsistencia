<?php

if (!function_exists('generarUsername')) {
    function nuevoNickname(string $nombres, string $apellidos): string
    {
        $nombres = trim($nombres);
        $apellidos = trim($apellidos);

        // Primera letra del primer nombre
        $primeraLetra = mb_substr($nombres, 0, 1, 'UTF-8');

        // Apellidos
        $apellidosArray = preg_split('/\s+/', $apellidos);
        $primerApellido = $apellidosArray[0] ?? '';
        // $segundaInicial = mb_substr($apellidosArray[1] ?? '', 0, 1, 'UTF-8');

        // Unir
        // $username = $primeraLetra . $primerApellido . $segundaInicial;
        $username = $primeraLetra . $primerApellido;

        // Normalizar
        $username = mb_strtolower($username, 'UTF-8');
        $username = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $username);
        $username = preg_replace('/[^a-z0-9]/', '', $username);

        return $username;
    }
}
