<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once __DIR__ . '/RitaClaimGraph.php';
require_once __DIR__ . '/RitaSourceGateway.php';
require_once __DIR__ . '/RitaSourceReader.php';

/**
 * Извлечение утверждений из страниц источника (Rita/ai-engineer/37 §2, Ф10-L2 f10-2-3). Читающий контур получает
 * страницу, декодеры смысла и базы знаний (RitaGist/RitaKnow) дают события и утверждения по предложениям, а этот
 * модуль превращает их в атомарные утверждения графа RitaClaimGraph: предмет, предикат, объект, знак, отрицание —
 * вместе с цитатой, источником и временем. Числа берутся с единицами и приводятся к единицам СИ по данным
 * rita_si_unit/rita_unit_alias; сама мера (как сказано) остаётся в цитате.
 *
 * Модуль лежит в слое knowledge и не зовёт декодеры сам: он принимает уже разобранное чтение (sentences, facts,
 * statements) от того, кто стоит выше по слоям, — так слой знания не тянется вверх за языком. Словарь предела и
 * коды — строки данных research.decode.*; в PHP только порядок разбора и сведения.
 */
final class RitaClaimDecoder
{
    public function __construct(
        private RitaMemory $mem,
        private ?RitaClaimGraph $claims = null,
        private ?RitaSourceReader $reader = null,
        private ?RitaSourceGateway $gateway = null,
    ) {
        $this->claims ??= new RitaClaimGraph($mem);
        $this->reader ??= new RitaSourceReader($mem);
        $this->gateway ??= new RitaSourceGateway($mem);
    }

    /** Строки-данные одного словаря: значение → подпись, в порядке n. */
    private function order(string $tbl): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$tbl]) as $r)
            $out[(string)$r['key_name']] = (string)$r['dir'];
        return $out;
    }

    /** Одно значение словаря или запасное ASCII-значение (данные — не код). */
    private function word(string $tbl, string $key, string $fallback): string
    {
        $v = trim((string)($this->mem->value('SELECT dir FROM rita_order WHERE tbl = ? AND version = 1 AND key_name = ?', [$tbl, $key]) ?? ''));
        return $v === '' ? $fallback : $v;
    }

    /**
     * Разобрать страницы в утверждения графа. Вход:
     *   gap_id, documents[] (source_id, locator, title, text|content, retrieved_at, published_at, trusted,
     *     origin_kind, license_status, quarantine_status, integrity_hash), decoded{source_id: {sentences, facts,
     *     statements}}, subject?, sign?, actor?. → claim-extract/1.
     */
    public function extract(array $in): array
    {
        $gapId = (string)($in['gap_id'] ?? '');
        $actor = (string)($in['actor'] ?? 'rita');
        $subjectDefault = trim((string)($in['subject'] ?? ''));
        $limits = $this->order('research.decode.limit');
        $maxMeasures = max(1, (int)($limits['max_measures'] ?? 8));
        $maxClaims = max(1, (int)($limits['max_claims'] ?? 200));
        $decoded = (array)($in['decoded'] ?? []);
        $signDefault = $this->sign((string)($in['sign'] ?? ''));
        $runId = self::id('rdec');
        $at = self::now();

        $documentsOut = [];
        $claimsOut = [];
        $refused = [];
        $quarantined = [];
        $measuresTotal = 0;
        $claimsTotal = 0;

        foreach ((array)($in['documents'] ?? []) as $doc) {
            if (!is_array($doc)) continue;
            $sourceId = trim((string)($doc['source_id'] ?? ''));
            $locator = trim((string)($doc['locator'] ?? ''));
            $text = trim((string)($doc['text'] ?? ''));
            if ($text === '' && isset($doc['content'])) $text = (string)$this->gateway->normalize((string)$doc['content'])['text'];
            if ($sourceId === '' || $locator === '' || $text === '') {
                $refused[] = ['source_id' => $sourceId, 'locator' => $locator, 'reason' => 'empty-document'];
                continue;
            }
            if (($doc['quarantine_status'] ?? 'clean') !== 'clean') $quarantined[] = $sourceId;

            $title = (string)($doc['title'] ?? '');
            $evidenceId = $this->claims->addEvidence([
                'package_id' => $runId, 'source_id' => $sourceId, 'locator' => $locator,
                'kind' => (string)($doc['source_kind'] ?? $doc['kind'] ?? ''), 'title' => $title,
                'author' => (string)($doc['author'] ?? ''), 'published_at' => (string)($doc['published_at'] ?? ''),
                'retrieved_at' => (string)($doc['retrieved_at'] ?? $at),
                'origin_kind' => (string)($doc['origin_kind'] ?? 'secondary'), 'trusted' => !empty($doc['trusted']),
                'license_status' => (string)($doc['license_status'] ?? 'unknown'),
                'quarantine_status' => (string)($doc['quarantine_status'] ?? 'clean'),
                'integrity_hash' => (string)($doc['integrity_hash'] ?? hash('sha256', $text))]);

            $dec = (array)($decoded[$sourceId] ?? []);
            $sentences = $this->sentences($dec, $text);
            $usedSentences = [];
            $docClaims = [];
            $docMeasures = 0;

            foreach ($this->statementClaims($dec, $sentences) as $built) {
                if ($claimsTotal >= $maxClaims) break;
                $k = (int)$built['k'];
                $sentence = (string)$built['sentence'];
                $usedSentences[$k] = true;
                $found = $this->measureList($sentence, $maxMeasures);
                $docMeasures += count($found);
                $primary = $found[0] ?? null;
                $claim = ['subject' => $built['subject'] !== '' ? $built['subject'] : ($subjectDefault !== '' ? $subjectDefault : 'src:' . $sourceId),
                    'predicate' => $built['predicate'], 'value' => $primary === null ? '' : (string)$primary['value_si'],
                    'unit' => $primary === null ? '' : (string)$primary['unit_si'],
                    'object' => $built['object'], 'kind' => $built['kind'],
                    'sign' => $signDefault];
                $created = $this->assertClaim($gapId, $claim, $evidenceId, $signDefault, $text, $sentence, $locator,
                    $sourceId, $at, $actor, $runId);
                $docClaims[] = $created['id'];
                $claimsOut[] = $created + ['source_id' => $sourceId, 'locator' => $locator, 'sentence' => $sentence,
                    'raw_value' => $primary === null ? '' : (string)$primary['raw_value'],
                    'raw_unit' => $primary === null ? '' : (string)$primary['raw_unit']];
                $claimsTotal++;
                foreach (array_slice($found, 1) as $extra) {
                    if ($claimsTotal >= $maxClaims) break;
                    $mClaim = ['subject' => $claim['subject'], 'predicate' => (string)$built['measure_predicate'],
                        'value' => (string)$extra['value_si'], 'unit' => (string)$extra['unit_si'], 'object' => '',
                        'kind' => (string)$built['measure_kind'], 'sign' => $signDefault];
                    $mCreated = $this->assertClaim($gapId, $mClaim, $evidenceId, $signDefault, $text, $sentence, $locator,
                        $sourceId, $at, $actor, $runId);
                    $docClaims[] = $mCreated['id'];
                    $claimsOut[] = $mCreated + ['source_id' => $sourceId, 'locator' => $locator, 'sentence' => $sentence,
                        'raw_value' => (string)$extra['raw_value'], 'raw_unit' => (string)$extra['raw_unit']];
                    $claimsTotal++;
                }
            }

            // Определение «X — Y» о самом предмете (L-291m): декодер смысла не знает нового слова («фуллерен»), и без
            // этого правила вступление статьи не давало ни одного утверждения. Голова предложения — искомый предмет или
            // заголовок страницы (скобки «(англ. …)» отбрасываются); разделители, предикат и вид — данные.
            if ($claimsTotal < $maxClaims && ($def = $this->definition($this->split($text), [], [$subjectDefault, $title])) !== null) {
                $usedSentences[$def['k']] = true;
                $claim = ['subject' => $subjectDefault !== '' && $def['by'] === 'subject' ? $subjectDefault : $def['head'],
                    'predicate' => $this->word('research.decode.define', 'predicate', 'is'), 'value' => '', 'unit' => '',
                    'object' => $def['object'], 'kind' => $this->word('research.decode.kind', 'definition', 'definition'),
                    'sign' => $signDefault];
                $created = $this->assertClaim($gapId, $claim, $evidenceId, $signDefault, $text, $def['sentence'], $locator,
                    $sourceId, $at, $actor, $runId);
                $docClaims[] = $created['id'];
                $claimsOut[] = $created + ['source_id' => $sourceId, 'locator' => $locator, 'sentence' => $def['sentence'],
                    'raw_value' => '', 'raw_unit' => ''];
                $claimsTotal++;
            }

            // Числа без разобранного утверждения — тоже утверждение: мера предложения со своим предметом.
            $measurePredicate = $this->word('research.decode.measure', 'predicate', 'has_measure');
            $measureKind = $this->word('research.decode.kind', 'measure', 'measure');
            foreach ($sentences as $k => $sentence) {
                if (isset($usedSentences[$k])) continue;
                foreach ($this->measureList($sentence, $maxMeasures) as $m) {
                    if ($claimsTotal >= $maxClaims) break 2;
                    $docMeasures++;
                    $claim = ['subject' => $subjectDefault !== '' ? $subjectDefault : 'src:' . $sourceId,
                        'predicate' => $measurePredicate, 'value' => (string)$m['value_si'], 'unit' => (string)$m['unit_si'],
                        'object' => '', 'kind' => $measureKind, 'sign' => $signDefault];
                    $created = $this->assertClaim($gapId, $claim, $evidenceId, $signDefault, $text, (string)$sentence, $locator,
                        $sourceId, $at, $actor, $runId);
                    $docClaims[] = $created['id'];
                    $claimsOut[] = $created + ['source_id' => $sourceId, 'locator' => $locator, 'sentence' => (string)$sentence,
                        'raw_value' => (string)$m['raw_value'], 'raw_unit' => (string)$m['raw_unit']];
                    $claimsTotal++;
                }
            }

            $measuresTotal += $docMeasures;
            $documentsOut[] = ['source_id' => $sourceId, 'locator' => $locator, 'title' => $title,
                'sentences' => count($sentences), 'statements' => count((array)($dec['statements'] ?? [])),
                'measures' => $docMeasures, 'claims' => $docClaims,
                'quarantine_status' => (string)($doc['quarantine_status'] ?? 'clean')];
        }

        return ['schema' => 'claim-extract/1', 'id' => $runId, 'gap_id' => $gapId, 'at' => $at,
            'documents' => $documentsOut, 'claims' => $claimsOut,
            'found' => count($claimsOut), 'measures' => $measuresTotal,
            'quarantined' => array_values(array_unique($quarantined)), 'refused' => $refused,
            'budget' => ['claims' => $claimsTotal, 'max_claims' => $maxClaims, 'measures' => $measuresTotal]];
    }

    /** Разобранные утверждения по предложениям: {k, sentence, subject, predicate, object, kind, neg}. */
    private function statementClaims(array $dec, array $sentences): array
    {
        $factByN = [];
        foreach ((array)($dec['facts'] ?? []) as $f) if (is_array($f)) $factByN[(int)($f['n'] ?? -1)] = $f;
        $negPrefix = $this->word('research.decode.neg', 'prefix', 'neg:');
        $kindDefault = $this->word('research.decode.kind', 'claim', 'claim');
        $measurePredicate = $this->word('research.decode.measure', 'predicate', 'has_measure');
        $measureKind = $this->word('research.decode.kind', 'measure', 'measure');
        $out = [];
        foreach ((array)($dec['statements'] ?? []) as $st) {
            if (!is_array($st)) continue;
            $n = (int)($st['n'] ?? -1);
            $fact = $factByN[$n] ?? [];
            $k = (int)($fact['k'] ?? $st['k'] ?? -1);
            $sentence = (string)($sentences[$k] ?? $st['text'] ?? '');
            if ($sentence === '') continue;
            $act = trim((string)($st['act'] ?? $fact['act'] ?? ''));
            if ($act === '') continue;
            $neg = (int)($st['neg'] ?? $fact['neg'] ?? 0) === 1;
            $subject = $this->code(trim((string)($st['subj'] ?? '')));
            if ($subject === '' && isset($fact['agent'])) $subject = $this->code(trim((string)$fact['agent']));
            $object = $this->code(trim((string)($st['obj'] ?? '')));
            if ($object === '' && isset($fact['patient'][0])) $object = $this->code(trim((string)$fact['patient'][0]));
            $kind = trim((string)($st['kind'] ?? ''));
            $out[] = ['k' => $k, 'sentence' => $sentence, 'subject' => $subject,
                'predicate' => $neg ? $negPrefix . $act : $act, 'object' => $object,
                'kind' => $kind === '' ? $kindDefault : $kind,
                'measure_predicate' => $measurePredicate, 'measure_kind' => $measureKind];
        }
        return $out;
    }

    /**
     * Первое неиспользованное предложение-определение «голова — определение», где голова — один из предметов.
     * → {k, sentence, head, object} или null. Разделители — rita_order research.decode.define/separators (через |).
     */
    private function definition(array $sentences, array $used, array $heads): ?array
    {
        $want = [];
        foreach ($heads as $i => $h) { $h = self::flat((string)$h); if (mb_strlen($h) >= 3 && !isset($want[$h])) $want[$h] = $i === 0 ? 'subject' : 'title'; }
        if ($want === []) return null;
        $seps = array_values(array_filter(explode('|', $this->word('research.decode.define', 'separators', ' — | – | - '))));
        $maxLen = max(40, (int)$this->word('research.decode.define', 'max_len', '400'));
        foreach ($sentences as $k => $sentence) {
            if (isset($used[$k])) continue;
            $sentence = (string)$sentence;
            foreach ($seps as $sep) {
                $at = mb_strpos($sentence, $sep);
                if ($at === false || $at === 0) continue;
                $head = trim((string)preg_replace('/\s*\([^)]*\)/u', '', mb_substr($sentence, 0, $at)));
                $object = trim(rtrim(trim(mb_substr($sentence, $at + mb_strlen($sep))), '.'));
                if ($object === '' || mb_strlen($object) > $maxLen) continue;
                $flat = self::flat($head);
                foreach ($want as $w => $by) {
                    if ($flat === $w || str_starts_with($flat, $w) || str_starts_with($w, $flat) && mb_strlen($flat) >= 4)
                        return ['k' => (int)$k, 'sentence' => $sentence, 'head' => $head, 'object' => $object, 'by' => $by];
                }
            }
        }
        return null;
    }

    /** Сравнимая форма слова: строчные, без ударений, ё → е. */
    private static function flat(string $s): string
    {
        return str_replace("\u{451}", "\u{435}", mb_strtolower(trim(str_replace(["\u{301}", "\u{300}"], '', $s))));
    }

    /** Предложения источника: из разбора декодера, иначе структурно из текста (номер → текст). */
    private function sentences(array $dec, string $text): array
    {
        $out = [];
        foreach ((array)($dec['sentences'] ?? []) as $k => $s) {
            if (is_array($s)) $s = (string)($s['text'] ?? '');
            $s = trim((string)$s);
            if ($s !== '') $out[(int)$k] = $s;
        }
        if ($out !== []) return $out;
        return $this->split($text);
    }

    /** Структурное разбиение текста на предложения (номер → текст) с учётом инициалов и сокращений. */
    private function split(string $text): array
    {
        $out = [];
        // Инициал («Д. И. Менделеева») и сокращение («т. е.», «лат.») не кончают предложение: такие куски склеиваются
        // со следующим (L-291m). Сокращения — данные research.decode.define/abbrev.
        $abbrev = array_flip(array_filter(explode('|', mb_strtolower($this->word('research.decode.define', 'abbrev', '')))));
        $n = 0;
        $carry = '';
        foreach (preg_split('/(?<=[.!?])\s+/u', $text) ?: [] as $s) {
            $s = trim($carry === '' ? (string)$s : $carry . ' ' . (string)$s);
            $carry = '';
            if ($s === '') continue;
            $last = mb_strtolower((string)(preg_match('/(\p{L}+)\.$/u', $s, $m) ? $m[1] : ''));
            if ($last !== '' && (mb_strlen($last) === 1 || isset($abbrev[$last]))) { $carry = $s; continue; }
            $out[$n++] = $s;
        }
        if ($carry !== '') $out[$n] = $carry;
        return $out;
    }

    /** Записать утверждение в граф со свидетельством и цитатой. → {id, status, moved}. */
    private function assertClaim(string $gapId, array $claim, string $evidenceId, string $sign, string $text,
        string $sentence, string $locator, string $sourceId, string $at, string $actor, string $runId): array
    {
        $quote = $this->quote($text, $sentence);
        $created = $this->claims->fromSource($gapId, $claim, [
            'id' => $evidenceId, 'package_id' => $runId, 'source_id' => $sourceId, 'locator' => $locator,
            'quote' => $quote, 'retrieved_at' => $at], $sign, $actor);
        $view = $this->claims->view((string)($created['claim_id'] ?? ''));
        return ['id' => (string)($created['claim_id'] ?? ''), 'status' => (string)($view['status'] ?? ''),
            'verdict' => (string)($view['verdict'] ?? ''), 'moved' => (bool)($created['moved'] ?? false)];
    }

    /** Точная цитата предложения в нормализованном тексте; иначе — само предложение. */
    private function quote(string $text, string $sentence): string
    {
        $sentence = trim($sentence);
        if ($sentence === '') return '';
        $hit = $this->reader->locate(['text' => $text, 'quote' => $sentence, 'normalized' => true]);
        return !empty($hit['found']) ? $sentence : '';
    }

    /* ───────── Меры и единицы СИ ───────── */

    /** Числа с единицами в предложении: как сказано и в единицах СИ. → list<{at, raw_value, raw_unit, value, value_si, unit_si, factor}>. */
    public function measureList(string $text, int $limit = 8): array
    {
        $pattern = $this->unitPattern();
        if ($pattern === '') return [];
        $re = '/(?<![\p{L}\p{N}_])(\d+(?:[.,]\d+)?)\s*(' . $pattern . ')(?![\p{L}\p{N}_])/u';
        if (!preg_match_all($re, $text, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) return [];
        $out = [];
        foreach ($m as $x) {
            if (count($out) >= max(1, $limit)) break;
            $rawValue = (string)$x[1][0];
            $rawUnit = (string)$x[2][0];
            $u = $this->unit($rawUnit);
            $value = (float)str_replace(',', '.', $rawValue);
            $out[] = ['at' => (int)$x[1][1], 'raw_value' => $rawValue, 'raw_unit' => $rawUnit, 'value' => $value,
                'value_si' => $u === null ? $value : self::num($value * (float)$u['factor']),
                'unit_si' => $u === null ? '' : (string)$u['base'], 'factor' => $u['factor'] ?? null];
        }
        return $out;
    }

    /** Запись единицы → {base, factor, name}; null — не разобрана. Алиас и множитель — строки данных. */
    public function unit(string $form): ?array
    {
        $form = trim($form);
        if ($form === '') return null;
        [$si, $alias] = $this->unitTables();
        $name = (string)($alias[$form] ?? $form);
        $fallback = $alias[$form] ?? null;
        $row = $si[$name] ?? null;
        if ($row === null && $fallback === null && isset($alias[mb_strtolower($form, 'UTF-8')])) {
            $name = (string)$alias[mb_strtolower($form, 'UTF-8')];
            $row = $si[$name] ?? null;
        }
        if ($row === null) return null;
        $den = max(1, (int)$row[2]);
        return ['form' => $form, 'name' => $name, 'base' => (string)$row[0], 'factor' => (int)$row[1] / $den];
    }

    /** Формы единиц: строка-образец для поиска (длинные первыми). */
    private function unitPattern(): string
    {
        [$si, $alias] = $this->unitTables();
        $forms = array_unique(array_merge(array_keys($si), array_keys($alias)));
        usort($forms, static fn(string $a, string $b): int => mb_strlen($b, 'UTF-8') <=> mb_strlen($a, 'UTF-8'));
        $parts = [];
        foreach ($forms as $f) if ($f !== '') $parts[] = preg_quote($f, '/');
        return implode('|', $parts);
    }

    /** Таблицы единиц СИ и алиасов: form → [base, num, den]; form → same. Кэш привязан к поколению данных. */
    private function unitTables(): array
    {
        $gen = $this->mem->tableGen('rita_si_unit') . ':' . $this->mem->tableGen('rita_unit_alias');
        if ($this->units !== null && $this->unitGen === $gen) return $this->units;
        $si = [];
        foreach ($this->mem->rows('SELECT form, base, num, den FROM rita_si_unit') as $r)
            $si[(string)$r['form']] = [(string)$r['base'], (int)$r['num'], (int)$r['den']];
        $alias = [];
        foreach ($this->mem->rows('SELECT form, same FROM rita_unit_alias') as $r)
            $alias[(string)$r['form']] = (string)$r['same'];
        $this->unitGen = $gen;
        return $this->units = [$si, $alias];
    }

    private ?array $units = null;
    private string $unitGen = '';

    /* ───────── Служебное ───────── */

    /** Знак свидетельства из данных или запасной research.claim.sign/support. */
    private function sign(string $sign): string
    {
        $sign = strtolower(trim($sign));
        $signs = array_keys($this->order('research.claim.sign'));
        if ($signs === []) $signs = ['support', 'refute', 'context'];
        return in_array($sign, $signs, true) ? $sign : $signs[0];
    }

    /** Код сущности как есть; пустое остаётся пустым. */
    private function code(string $c): string
    {
        return trim($c);
    }

    /** Число без хвостовых нулей: 12000, 16.5, 0.001. */
    private static function num(float $f): string
    {
        if (abs($f - round($f)) < 1e-9) return (string)(int)round($f);
        $s = rtrim(rtrim(number_format($f, 6, '.', ''), '0'), '.');
        return $s === '' || $s === '-' ? '0' : $s;
    }

    private static function id(string $prefix): string
    {
        return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4));
    }

    private static function now(): string
    {
        return gmdate('Y-m-d\TH:i:s\Z');
    }
}
