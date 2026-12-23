<?php
declare(strict_types=1);

/**
 * Функциональная проверка защиты копий зеркала Риты: шифрование объектов на носителе,
 * права доступа к цели и отсутствие секретов в manifest/журнале. Проверяются настоящие
 * каталоги ревизий, полная сверка, ротация зашифрованных копий и закрытые файлы ключа/токена.
 * Запускается из Rita/tests/rita-mirror-access.test.mjs.
 */
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSetTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSampledVerify.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorJournal.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorPointRestore.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorRetention.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorAccess.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorCipher.php';

$tmp = sys_get_temp_dir() . '/mir-mirror-access-' . bin2hex(random_bytes(6));
mkdir($tmp, 0700, true);
register_shutdown_function(static function () use ($tmp): void {
    if (!is_dir($tmp)) return;
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($tmp, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $entry) {
        if ($entry->isDir() && !$entry->isLink()) rmdir($entry->getPathname()); else unlink($entry->getPathname());
    }
    rmdir($tmp);
});
putenv('MIR_RITA_MIRROR_KEY');
putenv('MIR_RITA_MIRROR_KEY_FILE');
putenv('MIR_RITA_MIRROR_TOKEN');
putenv('MIR_RITA_MIRROR_TOKEN_FILE');

$checks = 0;
$failures = 0;
function check(bool $condition, string $message): void
{
    global $checks, $failures;
    $checks++;
    if ($condition) return;
    $failures++;
    fwrite(STDERR, 'FAIL: ' . $message . "\n");
}
function fullVerify(string $root, ?string $token = null): array
{
    $options = ['mode' => 'full'];
    if ($token !== null) $options['token'] = $token;
    return (new RitaMirrorSampledVerify())->verify($root, $options);
}
function revisionCount(string $root): int
{
    $count = 0;
    $dir = $root . '/revisions/epoch-a';
    foreach (is_dir($dir) ? (scandir($dir) ?: []) : [] as $name) {
        if (preg_match('/^[1-9][0-9]{0,19}$/', $name) === 1) $count++;
    }
    return $count;
}

$keyA = random_bytes(32);
$keyB = random_bytes(32);
$keyAEnv = 'base64:' . base64_encode($keyA);

// 1. Шифрование: объект на диске не содержит открытых значений, сверка с ключом успешна.
$enc = $tmp . '/encrypted';
putenv('MIR_RITA_MIRROR_KEY=' . $keyAEnv);
$secret = ['note' => 'секретное-значение-Риты-42'];
$set = new RitaMirrorSetTarget($enc, 'test-source', 'knowledge', 'epoch-a');
$written = $set->replicate(['obj-a' => $secret], 1700000100, 'v1');
check($written['status'] === 'complete', 'зашифрованная ревизия записана');
$objectFile = $enc . '/revisions/epoch-a/1/objects/obj-a';
$stored = (string)file_get_contents($objectFile);
check(str_starts_with($stored, RitaMirrorCipher::MAGIC), 'объект хранится в конверте RMC1');
check(!str_contains($stored, 'секретное-значение-Риты-42'), 'открытое значение не видно в объекте');
$manifestBytes = (string)file_get_contents($enc . '/revisions/epoch-a/1/manifest.json');
$manifest = json_decode($manifestBytes, true);
check(($manifest['encryption']['algorithm'] ?? null) === 'aes-256-gcm', 'manifest сообщает алгоритм шифрования');
check(($manifest['objects'][0]['encryption']['algorithm'] ?? null) === 'aes-256-gcm', 'объект помечен шифрованным');
check(!str_contains($manifestBytes, 'секретное-значение-Риты-42'), 'в manifest нет открытого значения');
check(!str_contains($manifestBytes, base64_encode($keyA)) && !str_contains($manifestBytes, bin2hex($keyA)), 'в manifest нет ключа в base64 или hex');
check(!str_contains($manifestBytes, $keyA), 'в manifest нет сырого ключа');
$journalBytes = (string)file_get_contents($enc . '/journal.jsonl');
check(!str_contains($journalBytes, base64_encode($keyA)) && !str_contains($journalBytes, bin2hex($keyA)) && !str_contains($journalBytes, $keyA), 'в журнале нет ключа');

$cipherA = RitaMirrorCipher::fromEnv();
$plain = $cipherA->decrypt($stored);
check(json_decode($plain, true) === $secret, 'расшифрованный объект совпадает с исходными данными');
$plainHash = 'sha256:' . hash('sha256', $plain);
check(($manifest['objects'][0]['hash'] ?? null) === $plainHash, 'hash в manifest считается по открытым байтам');
check(($manifest['objects'][0]['encryption']['storedHash'] ?? null) === 'sha256:' . hash('sha256', $stored), 'hash шифротекста записан отдельно');
$verified = fullVerify($enc);
check($verified['result'] === 'match' && $verified['checkedObjects'] === 1, 'полная сверка с правильным ключом успешна');
$sameAgain = (new RitaMirrorSetTarget($enc, 'test-source', 'knowledge', 'epoch-a'))->replicate(['obj-a' => $secret], 1700000100, 'v1');
check($sameAgain['status'] === 'unchanged' && revisionCount($enc) === 1, 'повтор с тем же ключом не создаёт ревизию');

// 1б. Включение ключа на неизменном содержимом создаёт зашифрованную ревизию, а не «unchanged».
$enable = $tmp . '/enable';
putenv('MIR_RITA_MIRROR_KEY');
(new RitaMirrorSetTarget($enable, 'test-source', 'knowledge', 'epoch-a'))->replicate(['obj-a' => ['n' => 1]], 1700000150, 'v1');
$openState = json_decode((string)file_get_contents($enable . '/current.json'), true);
check(($openState['encryption'] ?? null) === null, 'открытая ревизия не выдаёт себя за шифрованную');
putenv('MIR_RITA_MIRROR_KEY=' . $keyAEnv);
$converted = (new RitaMirrorSetTarget($enable, 'test-source', 'knowledge', 'epoch-a'))->replicate(['obj-a' => ['n' => 1]], 1700000150, 'v1');
check($converted['status'] === 'complete' && revisionCount($enable) === 2, 'включение ключа переписывает неизменное содержимое в зашифрованную ревизию');
$encState = json_decode((string)file_get_contents($enable . '/current.json'), true);
check(($encState['encryption'] ?? null) === RitaMirrorCipher::fromEnv()->keyId(), 'current.json запоминает отпечаток ключа');
check(str_starts_with((string)file_get_contents($enable . '/revisions/epoch-a/2/objects/obj-a'), RitaMirrorCipher::MAGIC), 'новая ревизия зашифрована');
check(fullVerify($enable)['result'] === 'match', 'цель после включения ключа сверяется');
file_put_contents($enable . '/revisions/epoch-a/2/objects/obj-a', 'x', FILE_APPEND);
$tampered = fullVerify($enable);
check($tampered['result'] === 'mismatch' && $tampered['reasonCode'] === 'stored-hash-mismatch', 'порча шифротекста видна как stored-hash-mismatch');

// 2. Без ключа и с чужим ключом копия недоступна.
putenv('MIR_RITA_MIRROR_KEY');
$noKey = fullVerify($enc);
check($noKey['result'] === 'unavailable' && $noKey['reasonCode'] === 'key-required', 'без ключа зашифрованная копия недоступна');
check($noKey['nodeAvailable'] === false, 'без ключа узел не считается доступным');
putenv('MIR_RITA_MIRROR_KEY=base64:' . base64_encode($keyB));
$wrongKey = fullVerify($enc);
check($wrongKey['result'] === 'unavailable' && $wrongKey['reasonCode'] === 'key-mismatch', 'чужой ключ не читает копию');
check(!str_contains(json_encode($wrongKey, JSON_UNESCAPED_UNICODE), base64_encode($keyB)), 'в отчёте сверки нет ключа');
putenv('MIR_RITA_MIRROR_KEY=' . $keyAEnv);

// 3. Закрытый файл ключа: права 0600 работают, широкие права — отказ.
$keyFile = $tmp . '/mirror.key';
file_put_contents($keyFile, $keyAEnv . "\n");
chmod($keyFile, 0600);
putenv('MIR_RITA_MIRROR_KEY');
putenv('MIR_RITA_MIRROR_KEY_FILE=' . $keyFile);
check(fullVerify($enc)['result'] === 'match', 'ключ из закрытого файла читает копию');
chmod($keyFile, 0644);
$wideKey = fullVerify($enc);
check($wideKey['result'] === 'unavailable' && $wideKey['reasonCode'] === 'key-invalid', 'файл ключа с широкими правами отклонён');
chmod($keyFile, 0600);
putenv('MIR_RITA_MIRROR_KEY_FILE');

// 4. Права доступа: без токена чтение запрещено, с токеном — разрешено.
$token = 'correct-horse-battery-staple-42';
putenv('MIR_RITA_MIRROR_KEY=' . $keyAEnv);
$policy = RitaMirrorAccess::provision($enc, $token);
check($policy['protected'] === true, 'защита доступа включена');
$accessFile = $enc . '/access.json';
$accessBytes = (string)file_get_contents($accessFile);
check((fileperms($accessFile) & 0777) === 0600, 'файл политики доступен только владельцу');
check(!str_contains($accessBytes, $token), 'в файле политики нет открытого токена');
check(!str_contains($accessBytes, base64_encode($keyA)) && !str_contains($accessBytes, $keyA), 'в файле политики нет ключа');
check(!str_contains($manifestBytes, $token), 'в manifest нет токена');
check(!str_contains((string)file_get_contents($enc . '/journal.jsonl'), $token), 'в журнале нет токена');
check(RitaMirrorAccess::status($enc, null)['protected'] === true, 'status показывает защиту');
check(RitaMirrorAccess::status($enc, null)['authorized'] === false, 'status без токена не авторизует');
check(RitaMirrorAccess::status($enc, $token)['authorized'] === true, 'status с токеном авторизует');
$denied = fullVerify($enc, '');
check($denied['result'] === 'unavailable' && $denied['reasonCode'] === 'access-denied', 'без токена копия недоступна');
$wrongToken = fullVerify($enc, 'wrong-token-wrong-token');
check($wrongToken['result'] === 'unavailable' && $wrongToken['reasonCode'] === 'access-denied', 'чужой токен не читает копию');
$authorized = fullVerify($enc, $token);
check($authorized['result'] === 'match', 'правильный токен читает копию');

// 5. Запись новой ревизии в защищённую цель тоже требует токен.
$before = revisionCount($enc);
try {
    (new RitaMirrorSetTarget($enc, 'test-source', 'knowledge', 'epoch-a', null, ''))->replicate(['obj-a' => ['n' => 2]], 1700000200, 'v2');
    check(false, 'запись без токена должна быть запрещена');
} catch (RitaMirrorAccessDenied) {
    check(true, 'запись без токена запрещена');
} catch (Throwable $e) {
    check(false, 'запись без токена дала неверную ошибку: ' . get_class($e));
}
check(revisionCount($enc) === $before, 'запрещённая запись не создала ревизию');
(new RitaMirrorSetTarget($enc, 'test-source', 'knowledge', 'epoch-a', null, $token))->replicate(['obj-a' => ['n' => 2]], 1700000200, 'v2');
check(revisionCount($enc) === $before + 1, 'с токеном записана новая ревизия');
check(fullVerify($enc, $token)['result'] === 'match', 'новая ревизия проходит сверку с токеном');

// 6. Полный путь: зашифрованная цель с доступом, ротация и восстановление.
$rot = $tmp . '/rotate';
putenv('MIR_RITA_MIRROR_KEY=' . $keyAEnv);
$open = new RitaMirrorSetTarget($rot, 'test-source', 'knowledge', 'epoch-a');
$open->replicate(['obj-a' => ['n' => 1]], 1700100100, 'v1');
RitaMirrorAccess::provision($rot, $token);
putenv('MIR_RITA_MIRROR_TOKEN=' . $token);
$secured = new RitaMirrorSetTarget($rot, 'test-source', 'knowledge', 'epoch-a');
$secured->replicate(['obj-a' => ['n' => 2]], 1700100200, 'v2');
$secured->replicate(['obj-a' => ['n' => 3]], 1700100300, 'v3');
check(revisionCount($rot) === 3, 'подготовлены три ревизии: открытая и две зашифрованные');
check(fullVerify($rot, $token)['result'] === 'match', 'смешанная цель (открытая и шифрованные ревизии) сверяется');
$rotated = (new RitaMirrorRetention($rot))->run(['maxCount' => 1, 'maxAgeSeconds' => 0, 'minGood' => 0, 'now' => 1700110000]);
check($rotated['status'] === 'rotated' && $rotated['counts']['deleted'] === 2, 'ротация удаляет старые зашифрованные и открытую ревизии');
check(revisionCount($rot) === 1, 'осталась одна ревизия в пределах числа');
check(fullVerify($rot, $token)['result'] === 'match', 'цель после ротации цела и читается с токеном');
$journalAfter = (new RitaMirrorJournal($rot))->timeline();
check($journalAfter['count'] === 3, 'журнал сохраняет историю удалённых ревизий');
check(!str_contains(json_encode($rotated, JSON_UNESCAPED_UNICODE), $token), 'в отчёте ротации нет токена');
check(!str_contains(json_encode($rotated, JSON_UNESCAPED_UNICODE), base64_encode($keyA)), 'в отчёте ротации нет ключа');

// 7. Токен из закрытого файла и отказ при широких правах.
$tokenFile = $tmp . '/mirror.token';
file_put_contents($tokenFile, $token . "\n");
chmod($tokenFile, 0600);
putenv('MIR_RITA_MIRROR_TOKEN');
putenv('MIR_RITA_MIRROR_TOKEN_FILE=' . $tokenFile);
check(fullVerify($rot)['result'] === 'match', 'токен из закрытого файла разрешает чтение');
chmod($tokenFile, 0644);
$wideToken = fullVerify($rot);
check($wideToken['result'] === 'unavailable' && $wideToken['reasonCode'] === 'access-config-invalid', 'файл токена с широкими правами отклонён');
chmod($tokenFile, 0600);
putenv('MIR_RITA_MIRROR_TOKEN_FILE');

putenv('MIR_RITA_MIRROR_KEY');
putenv('MIR_RITA_MIRROR_KEY_FILE');
putenv('MIR_RITA_MIRROR_TOKEN');
putenv('MIR_RITA_MIRROR_TOKEN_FILE');

if ($failures > 0) {
    fwrite(STDERR, 'FAILED: ' . $failures . ' из ' . $checks . "\n");
    exit(1);
}
echo 'PASS: ' . $checks . "\n";
exit(0);
