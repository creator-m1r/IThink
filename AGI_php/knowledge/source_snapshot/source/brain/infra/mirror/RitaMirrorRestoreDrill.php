<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMirrorSampledVerify.php';
require_once __DIR__ . '/RitaMirrorQuorum.php';

/**
 * Учения по восстановлению зеркала памяти Риты: копия текущей ревизии переносится в
 * отдельный изолированный каталог, сверяется там полной проверкой, а затем удаляется.
 * Живая цель при этом только читается: её файлы не перезаписываются, не «исправляются»
 * и не удаляются. Удачным учением считается только случай, когда копия совпала с
 * ожиданием, живая цель не изменилась, а тестовая копия действительно удалена.
 *
 * Это проверка переносимости и целостности, а не резервная копия: совпадение hash
 * подтверждает целостность относительно manifest, но не независимость носителя и не
 * истинность фактов. Испорченный источник даёт неудачное учение и не «лечится» —
 * обе версии остаются как есть.
 *
 *   $drill = new RitaMirrorRestoreDrill($sourceRoot, $baseDir);
 *   $report = $drill->run();   // копия, сверка, удаление; JSON без путей и payload
 */
final class RitaMirrorRestoreDrill
{
    public const SCHEMA = 'rita-mirror-restore-drill/1';
    public const DIR_PREFIX = 'rita-mirror-drill-';
    public const DEFAULT_STALE_AFTER = 3600;

    public function __construct(private string $sourceRoot, private string $baseDir)
    {
        if (trim($sourceRoot) === '') throw new InvalidArgumentException('Не указан каталог источника.');
        if (trim($baseDir) === '') throw new InvalidArgumentException('Не указан каталог для учений.');
    }

    /**
     * Источник — первая цель зеркала (`MIR_RITA_MIRROR_DIRS`/`MIR_RITA_MIRROR_DIR`),
     * каталог учений — `MIR_RITA_MIRROR_DRILL_DIR` или временный подкаталог.
     */
    public static function fromEnv(): ?self
    {
        $targets = RitaMirrorQuorum::targetsFromEnv();
        if ($targets === []) return null;
        $base = trim((string)(getenv('MIR_RITA_MIRROR_DRILL_DIR') ?: ''));
        if ($base === '') $base = sys_get_temp_dir() . '/mir-rita-drill';
        return new self($targets[0]['root'], $base);
    }

    public function sourceRoot(): string { return $this->sourceRoot; }

    /**
     * Выполнить учение. Опции: staleAfter (секунды жизни брошенной копии), now, sweep.
     *
     * @param array{staleAfter?:int,now?:int,sweep?:bool} $options
     * @return array<string,mixed>
     */
    public function run(array $options = []): array
    {
        $now = array_key_exists('now', $options) ? (int)$options['now'] : time();
        $staleAfter = max(0, (int)($options['staleAfter'] ?? self::DEFAULT_STALE_AFTER));
        $sweep = ($options['sweep'] ?? true) !== false;
        $report = [
            'schemaVersion' => self::SCHEMA,
            'status' => 'failed',
            'ok' => false,
            'reasonCode' => null,
            'stages' => ['source' => false, 'copied' => false, 'verified' => false, 'cleanup' => false, 'liveUntouched' => false],
            'source' => null,
            'restore' => null,
            'integrity' => false,
            'liveUntouched' => false,
            'cleanup' => ['removed' => false, 'code' => 'not-created'],
            'staleSwept' => 0,
            'notes' => [
                'Учение переносит копию ревизии в отдельный каталог и удаляет её.',
                'Живая цель только читается; испорченный источник не перезаписывается и не «лечится».',
                'Совпадение hash подтверждает целостность относительно manifest, а не независимость носителя.',
            ],
        ];

        // Изолированность: каталог учений не должен лежать внутри живой цели.
        if (!$this->isolated()) {
            $report['status'] = 'unsafe-target';
            $report['reasonCode'] = 'drill-inside-source';
            return $report;
        }

        if (!is_dir($this->baseDir) && !@mkdir($this->baseDir, 0700, true) && !is_dir($this->baseDir)) {
            $report['status'] = 'base-unavailable';
            $report['reasonCode'] = 'base-unavailable';
            return $report;
        }
        if ($sweep) $report['staleSwept'] = $this->sweepStale($now, $staleAfter);

        $before = $this->fingerprint();
        $verifier = new RitaMirrorSampledVerify();
        $source = $verifier->verify($this->sourceRoot, ['mode' => 'full']);
        $report['source'] = self::summary($source);
        if (!is_string($source['hash'] ?? null) || $source['hash'] === ''
            || !is_string($source['epoch'] ?? null) || !is_string($source['sequence'] ?? null)) {
            $report['status'] = 'source-unavailable';
            $report['reasonCode'] = (string)($source['reasonCode'] ?? 'no-snapshot');
            $report['liveUntouched'] = $before !== null && $this->fingerprint() === $before;
            $report['stages']['liveUntouched'] = $report['liveUntouched'];
            return $report;
        }
        $report['stages']['source'] = true;

        $drillRoot = rtrim($this->baseDir, '/') . '/' . self::DIR_PREFIX . bin2hex(random_bytes(8));
        try {
            $this->directory($drillRoot);
            $epoch = (string)$source['epoch'];
            $sequence = (string)$source['sequence'];
            $revision = $this->sourceRoot . '/revisions/' . $epoch . '/' . $sequence;
            if (!is_dir($revision)) throw new RuntimeException('Ревизия источника недоступна.');
            $this->copyTree($revision, $drillRoot . '/revisions/' . $epoch . '/' . $sequence);
            $currentBytes = @file_get_contents($this->sourceRoot . '/current.json');
            if ($currentBytes === false) throw new RuntimeException('Состояние источника недоступно.');
            $this->writeFile($drillRoot . '/current.json', $currentBytes);
            $report['stages']['copied'] = true;

            $restore = $verifier->verify($drillRoot, ['mode' => 'full']);
            $report['restore'] = self::summary($restore);
            $report['integrity'] = $restore['result'] === 'match'
                && is_string($restore['hash'] ?? null)
                && hash_equals((string)$source['hash'], (string)$restore['hash'])
                && (string)($restore['epoch'] ?? '') === $epoch
                && (string)($restore['sequence'] ?? '') === $sequence;
            $report['stages']['verified'] = $report['integrity'];
        } catch (Throwable $e) {
            $report['status'] = 'restore-failed';
            $report['reasonCode'] = self::errorCode($e);
        } finally {
            $removed = $this->remove($drillRoot) && !is_dir($drillRoot);
            $report['cleanup'] = ['removed' => $removed, 'code' => $removed ? null : 'remove-failed'];
            $report['stages']['cleanup'] = $removed;
        }

        $after = $this->fingerprint();
        $report['liveUntouched'] = $before !== null && $after !== null && hash_equals($before, $after);
        $report['stages']['liveUntouched'] = $report['liveUntouched'];

        if ($report['integrity'] && $report['liveUntouched'] && $report['cleanup']['removed']) {
            $report['status'] = 'ok';
            $report['ok'] = true;
        } elseif (!$report['liveUntouched']) {
            $report['status'] = 'source-changed';
            $report['reasonCode'] = 'live-source-changed';
        } elseif (!$report['cleanup']['removed']) {
            $report['status'] = 'cleanup-failed';
            $report['reasonCode'] = 'remove-failed';
        } elseif ($report['restore'] !== null) {
            $report['status'] = 'restore-mismatch';
            $report['reasonCode'] = (string)($report['restore']['reasonCode'] ?? 'restore-mismatch');
        } elseif ($report['status'] === 'failed') {
            $report['status'] = 'restore-failed';
            if ($report['reasonCode'] === null) $report['reasonCode'] = 'copy-failed';
        }
        return $report;
    }

    /**
     * Каталог учений не должен совпадать с источником или лежать внутри него:
     * иначе запись тестовой копии затронула бы живую цель.
     */
    private function isolated(): bool
    {
        $source = self::absolute($this->sourceRoot);
        $base = self::absolute($this->baseDir);
        if ($source === '' || $base === '') return false;
        return $base !== $source && !str_starts_with($base, rtrim($source, '/') . '/');
    }

    /**
     * Удалить брошенные копии прошлых учений, не трогая свежие и посторонние каталоги.
     * Это и есть безопасность повтора: каждый запуск начинает с нового каталога.
     */
    private function sweepStale(int $now, int $staleAfter): int
    {
        if ($staleAfter <= 0) return 0;
        $removed = 0;
        foreach (scandir($this->baseDir) ?: [] as $name) {
            if (!str_starts_with($name, self::DIR_PREFIX)) continue;
            $path = $this->baseDir . '/' . $name;
            if (!is_dir($path) || is_link($path)) continue;
            $mtime = @filemtime($path);
            if ($mtime === false || $mtime > $now - $staleAfter) continue;
            if ($this->remove($path) && !is_dir($path)) $removed++;
        }
        return $removed;
    }

    /** Отпечаток живой ревизии: состояние и все файлы ревизии в порядке имён. */
    private function fingerprint(): ?string
    {
        $currentBytes = @file_get_contents($this->sourceRoot . '/current.json');
        if ($currentBytes === false) return null;
        $current = json_decode($currentBytes, true);
        if (!is_array($current)) return null;
        $epoch = (string)($current['epoch'] ?? '');
        $sequence = (string)($current['sequence'] ?? '');
        if (!preg_match('/^[A-Za-z0-9._-]{1,128}$/', $epoch) || !preg_match('/^(0|[1-9][0-9]{0,19})$/', $sequence)) return null;
        $revision = $this->sourceRoot . '/revisions/' . $epoch . '/' . $sequence;
        if (!is_dir($revision)) return null;
        $files = [];
        $this->collect($revision, '', $files);
        sort($files, SORT_STRING);
        $ctx = hash_init('sha256');
        hash_update($ctx, $currentBytes);
        foreach ($files as $relative) {
            $bytes = @file_get_contents($revision . '/' . $relative);
            if ($bytes === false) return null;
            hash_update($ctx, $relative . "\0" . strlen($bytes) . "\0" . $bytes);
        }
        return hash_final($ctx);
    }

    /** @param list<string> $files */
    private function collect(string $root, string $prefix, array &$files): void
    {
        foreach (scandir($root) ?: [] as $name) {
            if ($name === '.' || $name === '..') continue;
            $path = $root . '/' . $name;
            if (is_link($path)) continue;
            $relative = $prefix === '' ? $name : $prefix . '/' . $name;
            if (is_dir($path)) $this->collect($path, $relative, $files);
            elseif (is_file($path)) $files[] = $relative;
        }
    }

    private function copyTree(string $source, string $target): void
    {
        $this->directory($target);
        foreach (scandir($source) ?: [] as $name) {
            if ($name === '.' || $name === '..') continue;
            $from = $source . '/' . $name;
            $to = $target . '/' . $name;
            if (is_link($from)) continue;
            if (is_dir($from)) { $this->copyTree($from, $to); continue; }
            if (!is_file($from)) continue;
            $bytes = @file_get_contents($from);
            if ($bytes === false) throw new RuntimeException('Файл источника недоступен.');
            $this->writeFile($to, $bytes);
        }
    }

    private function directory(string $path): string
    {
        if (!is_dir($path) && !@mkdir($path, 0700, true) && !is_dir($path)) throw new RuntimeException('Не удалось создать каталог учения.');
        return $path;
    }

    private function writeFile(string $file, string $bytes): void
    {
        if (@file_put_contents($file, $bytes) !== strlen($bytes)) throw new RuntimeException('Не удалось записать файл учения.');
        @chmod($file, 0600);
    }

    private function remove(string $path): bool
    {
        if (!is_dir($path) || is_link($path)) return !file_exists($path);
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $entry) {
            if ($entry->isDir() && !$entry->isLink()) @rmdir($entry->getPathname()); else @unlink($entry->getPathname());
        }
        return @rmdir($path);
    }

    /** Привести путь к абсолютному виду без символических ссылок в существующей части. */
    private static function absolute(string $path): string
    {
        if ($path === '') return '';
        if ($path[0] !== '/') $path = getcwd() . '/' . $path;
        $parts = [];
        foreach (explode('/', $path) as $part) {
            if ($part === '' || $part === '.') continue;
            if ($part === '..') { array_pop($parts); continue; }
            $parts[] = $part;
        }
        $abs = '/' . implode('/', $parts);
        $existing = $abs;
        $tail = [];
        while (!file_exists($existing) && $existing !== '/' && $existing !== '') {
            $tail[] = basename($existing);
            $existing = dirname($existing);
        }
        $real = realpath($existing);
        if ($real === false) return $abs;
        return rtrim($real . ($tail === [] ? '' : '/' . implode('/', array_reverse($tail))), '/');
    }

    private static function errorCode(Throwable $e): string
    {
        $class = get_class($e);
        $short = ($pos = strrpos($class, '\\')) === false ? $class : substr($class, $pos + 1);
        $text = preg_replace('/[^A-Za-z0-9_.:-]+/', '_', $short) ?? 'ERROR';
        return substr(trim($text, '_'), 0, 64);
    }

    /** @return array<string,mixed> */
    private static function summary(array $verification): array
    {
        return [
            'result' => (string)($verification['result'] ?? 'unavailable'),
            'reasonCode' => $verification['reasonCode'] ?? null,
            'nodeAvailable' => ($verification['nodeAvailable'] ?? false) === true,
            'epoch' => $verification['epoch'] ?? null,
            'sequence' => $verification['sequence'] ?? null,
            'hash' => $verification['hash'] ?? null,
            'mode' => $verification['mode'] ?? null,
            'totalObjects' => (int)($verification['totalObjects'] ?? 0),
            'checkedObjects' => (int)($verification['checkedObjects'] ?? 0),
        ];
    }
}
