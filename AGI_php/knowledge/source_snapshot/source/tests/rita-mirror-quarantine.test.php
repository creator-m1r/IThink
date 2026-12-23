<?php
declare(strict_types=1);
/**
 * Серверные правила карантина. Функциональный прогон требует запуска PHP;
 * в конвейере разрешён только `php -l`, поэтому выполнение отмечено в отчёте этапа 10.
 */
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorQuarantine.php';

function check(bool $value, string $message): void {
    if (!$value) throw new RuntimeException($message);
}

function event(string $seq, string $rev, string $text, string $epoch = 'epoch-1', string $version = 'v1'): array {
    return [
        'sourceId' => 'src-1', 'scope' => 'knowledge', 'epoch' => $epoch, 'version' => $version,
        'revisionId' => $rev, 'sequence' => $seq,
        'manifestHash' => 'sha256:' . hash('sha256', $rev . ':' . $text),
    ];
}

function stateWith(array $applied, string $epoch = 'epoch-1', string $version = 'v1', array $conflicts = []): array {
    $state = RitaMirrorQuarantine::emptyState();
    $state['chains']['src-1' . "\0" . 'knowledge'] = [
        'sourceId' => 'src-1', 'scope' => 'knowledge', 'epoch' => $epoch, 'version' => $version,
        'applied' => $applied, 'history' => [$applied], 'conflicts' => $conflicts, 'deferred' => [],
    ];
    return $state;
}

$applied = event('1', 'r1', 'alpha');
check(RitaMirrorQuarantine::decide(RitaMirrorQuarantine::emptyState(), $applied)['action'] === 'apply', 'Первая ревизия не принята');
check(RitaMirrorQuarantine::decide(stateWith($applied), event('2', 'r2', 'beta'))['action'] === 'apply', 'Следующая ревизия не принята');
check(RitaMirrorQuarantine::decide(stateWith($applied), event('1', 'r1', 'alpha'))['action'] === 'duplicate', 'Повтор не идемпотентен');
check(RitaMirrorQuarantine::decide(stateWith($applied), event('1', 'r2', 'evil'))['code'] === 'same-sequence-hash-mismatch', 'Конфликт хеша не найден');
check(RitaMirrorQuarantine::decide(stateWith($applied), event('3', 'r3', 'gamma'))['code'] === 'sequence-gap', 'Пропуск не найден');
check(RitaMirrorQuarantine::decide(stateWith($applied), event('2', 'r2', 'beta', 'epoch-2'))['code'] === 'unknown-epoch', 'Чужая эпоха не отклонена');
check(RitaMirrorQuarantine::decide(RitaMirrorQuarantine::emptyState(), event('2', 'r2', 'beta'))['code'] === 'missing-base', 'Нет проверки начальной точки');
check(RitaMirrorQuarantine::decide(stateWith($applied), event('2', 'r2', 'beta', 'epoch-1', 'v2'))['code'] === 'source-version-mismatch', 'Другая версия источника не отклонена');

$open = ['id' => 'q-1', 'status' => 'open', 'copies' => []];
$blocked = RitaMirrorQuarantine::decide(stateWith($applied, 'epoch-1', 'v1', [$open]), event('2', 'r2', 'beta'));
check($blocked['action'] === 'blocked' && $blocked['open'] === ['q-1'], 'Открытый конфликт не остановил применение');

$record = ['status' => 'open', 'copies' => [
    ['side' => 'existing', 'revisionId' => 'r1', 'sequence' => '1', 'manifestHash' => 'sha256:' . hash('sha256', 'r1:alpha')],
    ['side' => 'incoming', 'revisionId' => 'r2', 'sequence' => '1', 'manifestHash' => 'sha256:' . hash('sha256', 'r2:evil')],
]];
check(RitaMirrorQuarantine::resolveDecision($record, 'r2', '', 'Выбор владельца')['code'] === 'actor-required', 'Нет автора решения');
check(RitaMirrorQuarantine::resolveDecision($record, 'r2', 'owner-1', 'ок')['code'] === 'reason-required', 'Нет причины решения');
check(RitaMirrorQuarantine::resolveDecision($record, 'r3', 'owner-1', 'Выбор владельца')['code'] === 'unknown-choice', 'Принят чужой выбор');
check(RitaMirrorQuarantine::resolveDecision($record, 'r2', 'owner-1', 'Сверено с журналом')['applyIncoming'] === true, 'Не выбран вход');
check(RitaMirrorQuarantine::resolveDecision($record, 'r1', 'owner-1', 'Оставлена проверенная копия')['applyIncoming'] === false, 'Не выбран сохранённый');
check(RitaMirrorQuarantine::comparable($applied, event('2', 'r2', 'beta', 'epoch-2'))['comparable'] === false, 'Разные эпохи сравнимы');
check(RitaMirrorQuarantine::nextSequence('99') === '100', 'Приращение последовательности неверно');
check(RitaMirrorQuarantine::compareDecimal('9', '10') === -1, 'Сравнение последовательностей неверно');

echo "Карантин зеркала (PHP): pass\n";
