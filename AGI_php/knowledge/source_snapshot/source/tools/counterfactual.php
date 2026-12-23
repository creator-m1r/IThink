<?php
declare(strict_types=1);

/**
 * Мысленный опыт над процессом (Rita/docs/82-CONSCIOUS-V2.md, D-426m).
 *
 *   php Rita/tools/counterfactual.php sweep --scene=scene.json --envs=exec:earth_surface,exec:moon_surface
 *   php Rita/tools/counterfactual.php scan  --scene=scene.json --key=object.k_drag --lo=0 --hi=2 --steps=5
 *
 * scene.json — сцена RitaDynamics: {process, roles, set, dt, t_end, env}.
 * Результат — JSON: прогоны по средам, расхождения, порог изменения исхода. Ничего не пишет в картину мира.
 */
require_once dirname(__DIR__) . '/brain/core/think/RitaThink.php';

$args = array_slice($argv, 1);
$command = array_shift($args) ?? '';
$opt = ['scene' => '', 'envs' => '', 'key' => '', 'lo' => '0', 'hi' => '1', 'steps' => '5'];
foreach ($args as $a) {
    if (str_starts_with($a, '--scene=')) $opt['scene'] = substr($a, 8);
    elseif (str_starts_with($a, '--envs=')) $opt['envs'] = substr($a, 7);
    elseif (str_starts_with($a, '--key=')) $opt['key'] = substr($a, 6);
    elseif (str_starts_with($a, '--lo=')) $opt['lo'] = substr($a, 5);
    elseif (str_starts_with($a, '--hi=')) $opt['hi'] = substr($a, 5);
    elseif (str_starts_with($a, '--steps=')) $opt['steps'] = substr($a, 8);
    else { fwrite(STDERR, "Неизвестный аргумент: {$a}\n"); exit(2); }
}

try {
    if (!in_array($command, ['sweep', 'scan'], true)) throw new InvalidArgumentException('Команда: sweep или scan.');
    if ($opt['scene'] === '' || !is_file($opt['scene'])) throw new InvalidArgumentException('Нужен существующий --scene=файл.json.');
    $scene = json_decode((string)file_get_contents($opt['scene']), true, 64, JSON_THROW_ON_ERROR);
    if (!is_array($scene) || !isset($scene['process'])) throw new InvalidArgumentException('Сцена: объект с полем process.');
    $mem = RitaMemory::open(null);
    $mem->deploy();
    $cf = new RitaCounterfactual($mem, new RitaWorld($mem, new RitaTrace()));
    if ($command === 'sweep') {
        $envs = array_values(array_filter(array_map('trim', explode(',', $opt['envs']))));
        if ($envs === []) $envs = [(string)($scene['env'] ?? 'exec:earth_surface')];
        $out = $cf->sweep($scene, $envs);
    } else {
        if ($opt['key'] === '') throw new InvalidArgumentException('Для scan нужен --key=роль.величина.');
        $out = $cf->thresholdScan($scene, $opt['key'], (float)$opt['lo'], (float)$opt['hi'], (int)$opt['steps']);
    }
    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), "\n";
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
