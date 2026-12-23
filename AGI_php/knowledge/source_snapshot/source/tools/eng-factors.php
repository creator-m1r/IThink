<?php
declare(strict_types=1);

/** Read verified shaft and joint factors from the SQL knowledge base. */
$dbPath = $argv[1] ?? '';
$mode = $argv[2] ?? '';
if ($dbPath === '' || $mode === '') {
    fwrite(STDERR, "Usage: php Rita/tools/eng-factors.php <sqlite> factor|allowable|friction ...\n");
    exit(2);
}
$db = new PDO('sqlite:' . $dbPath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$interpolate = static function (array $rows, float $x): array {
    if ($rows === []) return ['ok' => false, 'error' => 'factor.missing'];
    usort($rows, static fn (array $a, array $b): int => (float)$a['x'] <=> (float)$b['x']);
    if ($x < (float)$rows[0]['x'] || $x > (float)$rows[count($rows) - 1]['x']) return ['ok' => false, 'error' => 'factor.range'];
    foreach ($rows as $row) if (abs((float)$row['x'] - $x) <= 1e-12) return ['ok' => true, 'value' => (float)$row['value'], 'x' => $x];
    for ($i = 1; $i < count($rows); $i++) {
        $left = $rows[$i - 1]; $right = $rows[$i];
        if ($x <= (float)$right['x']) {
            $ratio = ($x - (float)$left['x']) / ((float)$right['x'] - (float)$left['x']);
            return ['ok' => true, 'value' => (float)$left['value'] + $ratio * ((float)$right['value'] - (float)$left['value']), 'x' => $x];
        }
    }
    return ['ok' => false, 'error' => 'factor.range'];
};

$out = match ($mode) {
    'factor' => (static function () use ($db, $argv, $interpolate): array {
        $kind = (string)($argv[3] ?? ''); $feature = (string)($argv[4] ?? ''); $x = (float)($argv[5] ?? NAN);
        if ($kind === '' || $feature === '' || !is_finite($x) || $x < 0.0) return ['ok' => false, 'error' => 'factor.input'];
        $q = $db->prepare('SELECT x, value FROM rita_eng_factor_curve WHERE factor_kind = ? AND feature = ? AND verified = 1 ORDER BY x');
        $q->execute([$kind, $feature]);
        $result = $interpolate($q->fetchAll(PDO::FETCH_ASSOC), $x);
        return $result + ['factor_kind' => $kind, 'feature' => $feature];
    })(),
    'allowable' => (static function () use ($db, $argv): array {
        $material = (string)($argv[3] ?? ''); $load = (string)($argv[4] ?? ''); $temp = (float)($argv[5] ?? NAN);
        if ($material === '' || $load === '' || !is_finite($temp)) return ['ok' => false, 'error' => 'allowable.input'];
        $q = $db->prepare('SELECT * FROM rita_eng_allowable WHERE material_id = ? AND load_kind = ? AND temp_min_c <= ? AND temp_max_c >= ? AND verified = 1 ORDER BY safety_factor LIMIT 1');
        $q->execute([$material, $load, $temp, $temp]);
        $row = $q->fetch(PDO::FETCH_ASSOC);
        return $row === false ? ['ok' => false, 'error' => 'allowable.missing'] : ['ok' => true, 'allowable_mpa' => (float)$row['allowable_mpa'], 'safety_factor' => (float)$row['safety_factor'], 'source' => $row['source']];
    })(),
    'friction' => (static function () use ($db, $argv): array {
        $kind = (string)($argv[3] ?? ''); $surface = (string)($argv[4] ?? ''); $condition = (string)($argv[5] ?? '');
        if ($kind === '' || $surface === '' || $condition === '') return ['ok' => false, 'error' => 'friction.input'];
        $q = $db->prepare('SELECT mu_min, mu_typ, mu_max, source FROM rita_eng_friction WHERE joint_kind = ? AND surface = ? AND condition = ? AND verified = 1 LIMIT 1');
        $q->execute([$kind, $surface, $condition]);
        $row = $q->fetch(PDO::FETCH_ASSOC);
        return $row === false ? ['ok' => false, 'error' => 'friction.missing'] : ['ok' => true, 'mu_min' => (float)$row['mu_min'], 'mu_typ' => (float)$row['mu_typ'], 'mu_max' => (float)$row['mu_max'], 'source' => $row['source']];
    })(),
    default => ['ok' => false, 'error' => 'mode'],
};
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . "\n";
