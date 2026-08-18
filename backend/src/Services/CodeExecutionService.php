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
     * Marge accordée au conteneur sandbox au-delà de son propre timeout : il
     * doit avoir le temps de tuer le processus et de répondre avant que le
     * backend n'abandonne de son côté.
     */
    private const REMOTE_TIMEOUT_SECONDS = self::TIMEOUT_SECONDS + 10;

    /**
     * Exécuter un extrait de code PHP soumis par un apprenant.
     *
     * Deux modes, choisis par la présence de SANDBOX_URL :
     *
     *  - **Production** (SANDBOX_URL renseignée) : le code part vers le
     *    conteneur `sandbox`, isolé sur un réseau Docker `internal` — donc sans
     *    aucun accès sortant — avec ses propres quotas CPU/mémoire/PID, un
     *    système de fichiers en lecture seule et un utilisateur non-root. Un
     *    échappement du bac à sable PHP n'y trouve ni la base de données, ni les
     *    secrets applicatifs, ni Internet.
     *  - **Développement** (SANDBOX_URL absente) : exécution locale par
     *    proc_open, comme avant. C'est ce qui permet à scripts/start-dev.ps1 de
     *    continuer à fonctionner sur WAMP sans Docker.
     *
     * Le durcissement PHP (disable_functions, open_basedir, limites) s'applique
     * dans les deux cas : c'est la même méthode runLocally() qui s'exécute, ici
     * ou dans le conteneur sandbox.
     *
     * @return array{output: string, error: ?string, timed_out: bool, exit_code: ?int}
     */
    public static function run(string $code): array
    {
        $sandboxUrl = trim((string) ($_ENV['SANDBOX_URL'] ?? ''));

        if ($sandboxUrl !== '') {
            return self::runRemotely($sandboxUrl, $code);
        }

        return self::runLocally($code);
    }

    /**
     * Déléguer l'exécution au conteneur sandbox.
     *
     * @return array{output: string, error: ?string, timed_out: bool, exit_code: ?int}
     */
    private static function runRemotely(string $sandboxUrl, string $code): array
    {
        if (!function_exists('curl_init')) {
            error_log('CodeExecutionService: SANDBOX_URL est défini mais ext-curl est absent.');
            return self::failure("Le service d'exécution est indisponible");
        }

        $payload = json_encode(['code' => $code], JSON_UNESCAPED_UNICODE);

        $curl = curl_init($sandboxUrl);
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => self::REMOTE_TIMEOUT_SECONDS,
            // Le sandbox est un service interne joint par son nom Docker : ni
            // redirection ni protocole autre que HTTP ne sont attendus.
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP,
        ]);

        $body = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $curlError = curl_error($curl);
        curl_close($curl);

        if ($body === false || $status !== 200) {
            error_log("CodeExecutionService: sandbox injoignable (HTTP $status) $curlError");
            return self::failure("Le service d'exécution est momentanément indisponible");
        }

        $decoded = json_decode((string) $body, true);

        // Le sandbox répond toujours avec ces quatre clés ; une réponse d'une
        // autre forme signale un runner défaillant, pas un code fautif — ne pas
        // la présenter à l'apprenant comme le résultat de sa soumission.
        if (!is_array($decoded) || !array_key_exists('output', $decoded)) {
            error_log('CodeExecutionService: réponse inattendue du sandbox : ' . substr((string) $body, 0, 500));
            return self::failure("Réponse inattendue du service d'exécution");
        }

        return [
            'output' => (string) ($decoded['output'] ?? ''),
            'error' => isset($decoded['error']) ? (string) $decoded['error'] : null,
            'timed_out' => (bool) ($decoded['timed_out'] ?? false),
            'exit_code' => isset($decoded['exit_code']) ? (int) $decoded['exit_code'] : null,
        ];
    }

    /**
     * @return array{output: string, error: ?string, timed_out: bool, exit_code: ?int}
     */
    private static function failure(string $message): array
    {
        return ['output' => '', 'error' => $message, 'timed_out' => false, 'exit_code' => null];
    }

    /**
     * Exécuter un extrait de code PHP dans un processus isolé, avec timeout,
     * limite mémoire et fonctions sensibles désactivées.
     *
     * Publique parce que c'est le point d'entrée du runner du conteneur sandbox
     * (docker/sandbox/runner.php), qui appelle cette méthode directement : lui
     * laisser passer par run() le ferait boucler sur lui-même si SANDBOX_URL
     * venait à être définie dans son environnement.
     *
     * @return array{output: string, error: ?string, timed_out: bool, exit_code: ?int}
     */
    public static function runLocally(string $code): array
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
