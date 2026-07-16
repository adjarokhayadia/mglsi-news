<?php

/**
 * Autoload minimal : quand PHP rencontre une classe non chargée (ex: ArticleRepository),
 * il cherche automatiquement le fichier correspondant dans src/.
 * Ça évite d'écrire require 'src/Repository/ArticleRepository.php' partout.
 */
spl_autoload_register(function (string $className) {
    $paths = [
        __DIR__ . '/' . $className . '.php',
        __DIR__ . '/Repository/' . $className . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require $path;
            return;
        }
    }
});
