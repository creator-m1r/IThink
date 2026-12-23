<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/knowledge/time/RitaTime.php';

/** Порт системы времени: два события или понятия → порядок на шкале лет; системы событий — по потребности need. */
final class TimePort extends RitaPort
{
    public const NAME = 'time';
    public const AREA = 'время';
    public const ABOUT = 'шкала времени: запись «когда» → промежуток лет, порядок событий по датам или причинам, системы событий через коннекторы';
    public const IN = ['a' => 'string', 'b' => 'string', 'need' => '?string'];
    public const SAMPLE = ['a' => 'obj:writing', 'b' => 'obj:printing', 'need' => 'chronology'];
    public const OUT = 'time.order';
    public const FILES = ['Rita/brain/knowledge/time/RitaTime.php', 'Rita/brain/knowledge/time/RitaEventSystems.php', 'Rita/kb/99-brain-time.sql', 'Rita/kb/world/science/history/160-chronology.sql',
        'Rita/kb/connectors/events/discoveries.json', 'Rita/contracts/time.events.json', 'Rita/tools/time.php', 'Rita/tests/rita-time.test.mjs', 'Rita/docs/77-TIME.md'];

    protected function run(array $in): mixed
    {
        $t = new RitaTime($this->ctx->mem);
        $systems = $t->need((string)($in['need'] ?? 'chronology'));
        return $t->compare((string)$in['a'], (string)$in['b']) + ['systems' => $systems];
    }
}
