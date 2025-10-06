<?php


define('TINYLANG_ROOT', __DIR__);

spl_autoload_register(function ($class) {
    // TinyLang\Lexer\Token → src/Lexer/Token.php

    $prefix = 'TinyLang\\';
    $baseDir = TINYLANG_ROOT . '/src/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});