<?php

namespace App\Services;

class CodeExecutionService
{
    private const TIMEOUT_SECONDS = 5;
    private const MEMORY_LIMIT = '32M';

    // Interdit tout accès fichier/réseau/processus depuis le code soumis :
    // seul le calcul et l'affichage (echo/print) sont autorisés.
    private const DISABLED_FUNCTIONS = 'exec,shell_exec,system,passthru,proc_open,proc_close,'
        . 'popen,pcntl_exec,curl_exec,curl_multi_exec,fsockopen,pfsockopen,stream_socket_client,'
        . 'file_get_contents,file_put_contents,fopen,fwrite,fputs,unlink,rmdir,mkdir,rename,'
        . 'copy,parse_ini_file,show_source,highlight_file,readfile,include,include_once,'
        . 'require,require_once,eval,assert,ini_set,putenv,dl,posix_kill';

    /**
     * Exécuter un extrait de code PHP dans un processus isolé, avec timeout,
     * limite mémoire et fonctions sensibles désactivées.
     *
     * @return array{output: string, error: ?string, timed_out: bool, exit_code: ?int}
     */
    public static function run(string $code): array
    {
        $scratchDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'poo_exec_' . bin2hex(random_bytes(8));
        mkdir($scratchDir, 0700, true);
        $scriptPath = $scratchDir . DIRECTORY_SEPARATOR . 'submission.php';

        // Le code soumis ne doit pas ouvrir sa propre balise <?php (déjà fournie par l'énoncé)
        $normalizedCode = preg_replace('/^\s*<\?php/', '', $code, 1) ?? $code;
        file_put_contents($scriptPath, "<?php\n" . $normalizedCode);

        $phpBinary = $_ENV['PHP_CLI_PATH'] ?? 'php';

        $command = [
            $phpBinary,
            '-d', 'display_errors=1',
            '-d', 'error_reporting=E_ALL & ~E_DEPRECATED',
            '-d', 'memory_limit=' . self::MEMORY_LIMIT,
            '-d', 'max_execution_time=' . self::TIMEOUT_SECONDS,
            '-d', 'disable_functions=' . self::DISABLED_FUNCTIONS,
            '-d', 'allow_url_fopen=0',
            '-d', 'open_basedir=' . $scratchDir,
            '-d', 'expose_php=0',
            $scriptPath,
        ];

        $descriptorSpec = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = proc_open($command, $descriptorSpec, $pipes, $scratchDir);

        if (!is_resource($process)) {
            self::cleanup($scratchDir);
            return ['output' => '', 'error' => "Impossible de démarrer l'exécution", 'timed_out' => false, 'exit_code' => null];
        }

        fclose($pipes[0]);
        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);

        $output = '';
        $errorOutput = '';
        $startedAt = microtime(true);
        $timedOut = false;

        while (true) {
            $status = proc_get_status($process);

            $output .= stream_get_contents($pipes[1]);
            $errorOutput .= stream_get_contents($pipes[2]);

            if (!$status['running']) {
                break;
            }

            if ((microtime(true) - $startedAt) > self::TIMEOUT_SECONDS) {
                $timedOut = true;
                proc_terminate($process, 9);
                break;
            }

            usleep(20000); // 20ms
        }

        $output .= stream_get_contents($pipes[1]);
        $errorOutput .= stream_get_contents($pipes[2]);

        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = $timedOut ? null : proc_close($process);
        if ($timedOut) {
            proc_close($process);
        }

        self::cleanup($scratchDir);

        return [
            'output' => $output,
            'error' => $timedOut
                ? "Temps d'exécution dépassé (" . self::TIMEOUT_SECONDS . "s max)"
                : ($errorOutput !== '' ? $errorOutput : null),
            'timed_out' => $timedOut,
            'exit_code' => $exitCode,
        ];
    }

    private static function cleanup(string $scratchDir): void
    {
        $scriptPath = $scratchDir . DIRECTORY_SEPARATOR . 'submission.php';
        if (file_exists($scriptPath)) {
            unlink($scriptPath);
        }
        if (is_dir($scratchDir)) {
            rmdir($scratchDir);
        }
    }
}
