<?php
declare(strict_types=1);

namespace Infokub\Common;

/**
 * save_log() est une fonction globale historique, non namespacée : aucun
 * package Composer ne doit l'appeler directement (dépendance implicite à
 * une fonction qui peut ne pas exister selon le contexte d'exécution).
 *
 * Logger centralise ce pont : c'est le seul endroit qui connaît save_log().
 * Le jour où elle est remplacée par un vrai système de logs, seul ce
 * fichier change.
 */
final class Logger
{
    public static function log(string $message, string $channel = 'default'): void
    {
        if (function_exists('save_log')) {
            save_log($message, $channel);
        }
    }
}
