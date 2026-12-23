<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/learning/RitaJudgeLearn.php';

/**
 * Порт самообучения пробами и ошибками (Rita/docs/47-GAMES.md): алгоритм, который Рита построила сама для среды
 * (теннис, посадка, правила шахматных ходов), мера по эпохам и журнал рассуждения из памяти.
 */
final class GamesPort extends RitaPort
{
    public const NAME = 'games';
    public const AREA = 'самообучение';
    public const ABOUT = 'пробы и ошибки: Рита собирает алгоритм из блоков-условий и действий, проверяет, обобщает; мера по эпохам';
    public const IN = ['ask' => 'string', 'env' => '?string'];
    public const SAMPLE = ['ask' => 'report', 'env' => 'tennis'];
    public const OUT = 'games.result';
    public const FILES = ['Rita/brain/learning/RitaAlgoLearn.php', 'Rita/brain/learning/RitaJudgeLearn.php', 'Rita/brain/competences/games/RitaTennis.php',
        'Rita/brain/competences/games/RitaLander.php', 'Rita/brain/competences/games/RitaChess.php', 'Rita/tools/games.php', 'Rita/tools/games-view.html',
        'Rita/tests/rita-games.test.mjs', 'Rita/docs/47-GAMES.md'];

    protected function run(array $in): mixed
    {
        $env = (string)($in['env'] ?? 'tennis');
        $r = RitaAlgoLearn::report($this->ctx->mem, $env, 20);
        return ['ask' => (string)$in['ask'], 'result' => match ((string)$in['ask']) {
            'algorithm' => $r['algorithm'],
            'epochs' => $r['epochs'],
            default => ['epochs' => count($r['epochs']), 'last' => end($r['epochs']) ?: null, 'self' => $r['self_confirmed'], 'hand' => $r['hand_confirmed'],
                'algorithm' => $r['algorithm']['text'] ?? null, 'log' => array_column($r['log'], 'text')],
        }];
    }
}
