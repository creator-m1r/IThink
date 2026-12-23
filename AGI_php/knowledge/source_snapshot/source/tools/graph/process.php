<?php
declare(strict_types=1);
/** Ограниченный дочерний процесс без shell: параллельное чтение обоих каналов. */
function gpRun(array $argv, string $input = '', float $timeout = 60, int $limit = 1048576): array
{
    if ($argv === [] || $timeout <= 0 || $timeout > 300 || $limit < 1) {
        throw new InvalidArgumentException('invalid_process_limits');
    }
    $started = hrtime(true);
    $process = proc_open($argv, [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']], $pipes);
    if (!is_resource($process)) return [127, '', 'spawn_failed'];
    foreach ($pipes as $pipe) stream_set_blocking($pipe, false);
    $out = $err = '';
    $position = 0;
    $exit = null;
    $terminated = null;
    $failure = null;
    while (true) {
        $status = proc_get_status($process);
        if (!$status['running'] && $exit === null) $exit = $status['exitcode'];
        $elapsed = (hrtime(true) - $started) / 1e9;
        if ($failure === null && ($elapsed >= $timeout || strlen($out) > $limit || strlen($err) > $limit)) {
            $failure = $elapsed >= $timeout ? 124 : 125;
            $terminated = hrtime(true);
            proc_terminate($process);
        }
        if ($terminated !== null && (hrtime(true) - $terminated) > 500000000 && $status['running']) {
            proc_terminate($process, 9);
        }
        $read = [];
        foreach ([1, 2] as $i) if (is_resource($pipes[$i]) && !feof($pipes[$i])) $read[] = $pipes[$i];
        $write = is_resource($pipes[0]) && $position < strlen($input) && $status['running'] ? [$pipes[0]] : [];
        if (is_resource($pipes[0]) && ($position >= strlen($input) || !$status['running'])) fclose($pipes[0]);
        if (!$status['running'] && $read === []) break;
        // Не зависать на унаследованных pipe после завершения прямого ребёнка.
        if (!$status['running'] && $elapsed >= $timeout + 1) break;
        if ($read === [] && $write === []) {
            if (!$status['running']) break;
            usleep(10000);
            continue;
        }
        $except = [];
        if (@stream_select($read, $write, $except, 0, 50000) === false) continue;
        foreach ($read as $pipe) {
            $chunk = (string)fread($pipe, 8192);
            if ($pipe === $pipes[1]) $out .= substr($chunk, 0, max(0, $limit + 1 - strlen($out)));
            else $err .= substr($chunk, 0, max(0, $limit + 1 - strlen($err)));
        }
        if ($write !== []) {
            $written = @fwrite($pipes[0], substr($input, $position, 8192));
            if ($written === false) fclose($pipes[0]); else $position += $written;
        }
    }
    foreach ($pipes as $pipe) if (is_resource($pipe)) fclose($pipe);
    $closed = proc_close($process);
    return [$failure ?? ($exit !== null && $exit >= 0 ? $exit : $closed),
        substr($out, 0, $limit), ($failure === 124 ? 'timeout: ' : ($failure === 125 ? 'output_limit: ' : '')) . substr($err, 0, $limit)];
}
