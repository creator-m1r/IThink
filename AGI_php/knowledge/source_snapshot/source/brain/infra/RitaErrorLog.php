<?php
declare(strict_types=1);

/**
 * Журнал ошибок разговора (Rita/fable-vsemogushchiy/04-AWARENESS.md, раздел 6): сторож заметил неверный ход, пустой
 * ответ, дефект речи — строка rita_error с классом, адресом правила и репликой. Модули пишут сюда, а не в таблицу
 * напрямую; ошибки разбираются потом группами по классу (kind).
 */
final class RitaErrorLog
{
    public static function add(RitaMemory $mem, string $kind, string $source, string $ref, string $input, string $expected, string $got, string $trace = ''): void
    {
        try {
            $mem->exec('INSERT INTO rita_error (at, kind, source, ref, input, expected, got, trace, status) VALUES (?,?,?,?,?,?,?,?,?)',
                [date('Y-m-d H:i:s'), mb_substr($kind, 0, 20), mb_substr($source, 0, 80), mb_substr($ref, 0, 200), mb_substr($input, 0, 2000), mb_substr($expected, 0, 2000), mb_substr($got, 0, 2000), mb_substr($trace, 0, 4000), 'new']);
        } catch (Throwable) { /* журнал не должен ронять ответ */ }
    }
}
