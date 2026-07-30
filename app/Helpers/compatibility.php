<?php

if (!function_exists('esc')) {
    function esc($value, $context = 'html') {
        if (is_array($value)) {
            return array_map(function($val) use ($context) {
                return esc($val, $context);
            }, $value);
        }
        return is_string($value) ? e($value) : $value;
    }
}

if (!function_exists('is_cli')) {
    function is_cli() {
        return app()->runningInConsole();
    }
}

if (!function_exists('base_url')) {
    function base_url($path = '') {
        $path = str_replace('index.php/', '', $path);
        return url($path);
    }
}
