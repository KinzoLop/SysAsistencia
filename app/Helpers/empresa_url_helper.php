<?php
if (!function_exists('empresa_url')) {
    function empresa_url(string $path = '')
    {
        $request = service('request');
        $scheme = $request->isSecure() ? 'https' : 'http';
        $host   = $request->getServer('HTTP_HOST');
        return $scheme . '://' . $host . '/' . ltrim($path, '/');
    }
}
