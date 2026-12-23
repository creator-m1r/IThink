<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';

/**
 * Уверенность исследовательского контура (Rita/ai-engineer/37 §3; Ф10-L3, задача f10-3-2).
 *
 * 1. Истинность утверждения — пара (s, c) по образцу PLN: сила s — доля «за» среди независимых семейств
 *    свидетельств, уверенность c = n / (n + k), где n — число независимых по происхождению семейств. Метод и
 *    параметры (mind.epistemic) те же, что у RitaEpistemicCalib (док. 24 §5, f8-1-4): на верхнем слое он считает
 *    для разговора, здесь — для исследовательской сверки тем же способом. Слой ядра недоступен снизу (закон слоёв),
 *    поэтому расчёт повторён слово в слово и держится тестом равенства с RitaEpistemicCalib.
 * 2. Слова уверенности — данные rita_confidence_say: мера согласия × полнота свидетельств (s · c) переводится в
 *    слово речи («почти уверена» ≥ 0,9; «вероятно» 0,6–0,9; «возможно» 0,3–0,6; «есть версия» < 0,3).
 * 3. Срок годности — данные research.verify.shelf: у знания, зависящего от времени (цены, каталоги, версии),
 *    из вида утверждения и даты получения считается срок; устаревшее знание входит в уверенность отказом и
 *    произносится не увереннее порога stale_cap. Не зависящее от времени знание не стареет.
 *
 * Модуль только читает и считает; в постоянную память не пишет. Слова и числа — строки данных.
 */
final class RitaResearchConfidence
{
    public const SCHEMA = 'research-confidence/1';

    /** @var array<string,float>|null параметры mind.epistemic */
    private ?array $params = null;
    /** @var array<string,string>|null префикс источника → семейство */
    private ?array $families = null;
    /** @var list<array{code:string,min:float,say:string}>|null слова уверенности по убыванию порога */
    private ?array $says = null;
    /** @var array<string,array{ttl:int,note:string}>|null срок годности по виду утверждения */
    private ?array $shelfMap = null;
    private ?string $phraseTpl = null;

    public function __construct(private RitaMemory $mem) {}

    // ── 1. Истинность (s, c) — тот же расчёт, что у RitaEpistemicCalib::truth ───────────────────────────────────

    /**
     * Свидетельства → истинность. Свидетельство: {source?, family?, sign: ±1 | strength: 0…1, weight?: доверие 0…1}.
     * → {s, c, n, families: {family: {s, w, count}}, label}
     * @param list<array<string,mixed>> $evidence
     */
    public function truth(array $evidence): array
    {
        $fam = [];
        foreach ($evidence as $e) {
            if (!is_array($e)) continue;
            $f = (string)($e['family'] ?? '') !== '' ? (string)$e['family'] : $this->familyOf((string)($e['source'] ?? ''));
            if ($f === '') $f = 'unknown';
            $st = array_key_exists('strength', $e) ? (float)$e['strength'] : (((int)($e['sign'] ?? 1)) > 0 ? 1.0 : 0.0);
            $w = max(0.0, min(1.0, (float)($e['weight'] ?? 1.0)));
            if ($w <= 0.0) continue;
            $fam[$f]['sum'] = ($fam[$f]['sum'] ?? 0.0) + $w * max(0.0, min(1.0, $st));
            $fam[$f]['w'] = ($fam[$f]['w'] ?? 0.0) + $w;
            $fam[$f]['wmax'] = max($fam[$f]['wmax'] ?? 0.0, $w);
            $fam[$f]['count'] = ($fam[$f]['count'] ?? 0) + 1;
        }
        // Семейство даёт один голос: сила — среднее внутри него, вес голоса — наибольшее доверие к его источнику.
        $n = 0.0; $sum = 0.0; $out = [];
        ksort($fam);
        foreach ($fam as $f => $x) {
            $s = $x['sum'] / $x['w'];
            $out[$f] = ['s' => round($s, 4), 'w' => round($x['wmax'], 4), 'count' => $x['count']];
            $n += $x['wmax']; $sum += $x['wmax'] * $s;
        }
        $s = $n > 0 ? $sum / $n : 0.5;
        $c = $this->conf($n);
        return ['s' => round($s, 4), 'c' => round($c, 4), 'n' => round($n, 4), 'families' => $out,
            'label' => $this->label($s, $c)];
    }

    /** Семейство источника: первое совпадение префикса из rita_source_family, иначе дорожка источника. */
    public function familyOf(string $source): string
    {
        if ($source === '') return '';
        if ($this->families === null) {
            $this->families = [];
            foreach ($this->mem->rows('SELECT prefix, family FROM rita_source_family ORDER BY LENGTH(prefix) DESC, prefix') as $r)
                $this->families[(string)$r['prefix']] = (string)$r['family'];
        }
        foreach ($this->families as $prefix => $family) if (str_starts_with($source, $prefix)) return $family;
        $s = preg_replace('/^(verdict|probe|eval|mask):/', '', $source);
        if (str_starts_with((string)$s, 'world:')) return explode('/', (string)$s)[0];
        return explode(':', (string)$s)[0];
    }

    /** c = n / (n + k); k — строка данных mind.epistemic. */
    private function conf(float $n): float { $k = max(1e-9, $this->param('k', 1.0)); return $n / ($n + $k); }

    // ── 2. Уверенность целиком: (s, c) → score = s · c → слово из данных ────────────────────────────────────────

    /**
     * Уверенность по свидетельствам: (s, c), score = s · c, слово rita_confidence_say, число процентов и фраза.
     * $stale — знание устарело: score не выше порога stale_cap; сам расчёт (s, c) не подменяется.
     * @param list<array<string,mixed>> $evidence
     * @return array<string,mixed>
     */
    public function of(array $evidence, bool $stale = false): array
    {
        $t = $this->truth($evidence);
        $raw = round((float)$t['s'] * (float)$t['c'], 4);
        $cap = $this->default('stale_cap', 0.59);
        $score = $stale ? min($raw, $cap) : $raw;
        $say = $this->say($score);
        $pct = (int)round($score * 100);
        return ['schema' => self::SCHEMA, 's' => $t['s'], 'c' => $t['c'], 'n' => $t['n'],
            'score' => round($score, 4), 'raw' => $raw, 'pct' => $pct, 'code' => $say['code'], 'say' => $say['say'],
            'stale' => $stale, 'label' => (string)$t['label'],
            'phrase' => $this->phrase($pct, (string)$say['say']), 'families' => $t['families']];
    }

    /** Слово уверенности по score: первая строка rita_confidence_say, чей порог не выше score. */
    public function say(float $score): array
    {
        if ($this->says === null) {
            $this->says = [];
            foreach ($this->mem->rows('SELECT code, min_score, say FROM rita_confidence_say ORDER BY min_score DESC, n') as $r)
                $this->says[] = ['code' => (string)$r['code'], 'min' => (float)$r['min_score'], 'say' => (string)$r['say']];
        }
        foreach ($this->says as $row) if ($score + 1e-9 >= $row['min']) return $row;
        return ['code' => '', 'min' => 0.0, 'say' => ''];
    }

    // ── 3. Срок годности знаний, зависящих от времени ──────────────────────────────────────────────────────────

    /**
     * Срок годности утверждения по его виду и дате получения. → разбор свежести.
     * Поля: applies, status (fresh|stale|none), kind, ttl_days, obtained_at, valid_until, age_days, note.
     * @param array<string,mixed> $claim
     * @return array<string,mixed>
     */
    public function shelf(array $claim, ?string $now = null): array
    {
        $kind = strtolower(trim((string)($claim['kind'] ?? '')));
        $at = trim((string)($claim['at'] ?? ''));
        $base = ['applies' => false, 'status' => 'none', 'kind' => $kind, 'ttl_days' => 0,
            'obtained_at' => $at, 'valid_until' => '', 'age_days' => 0, 'note' => ''];
        $map = $this->shelfMap();
        if ($kind === '' || !isset($map[$kind])) return $base;
        $obtained = strtotime($at);
        if ($obtained === false) return $base;
        $ttl = (int)$map[$kind]['ttl'];
        $nowTs = $now !== null ? (strtotime($now) ?: time()) : time();
        $validTs = $obtained + $ttl * 86400;
        $status = $nowTs <= $validTs ? 'fresh' : 'stale';
        return ['applies' => true, 'status' => $status, 'kind' => $kind, 'ttl_days' => $ttl,
            'obtained_at' => gmdate('Y-m-d\TH:i:s\Z', $obtained), 'valid_until' => gmdate('Y-m-d\TH:i:s\Z', $validTs),
            'age_days' => (int)floor(($nowTs - $obtained) / 86400), 'note' => $map[$kind]['note']];
    }

    // ── 4. Словари и параметры — данные ────────────────────────────────────────────────────────────────────────

    /** @return array<string,array{ttl:int,note:string}> */
    private function shelfMap(): array
    {
        if ($this->shelfMap !== null) return $this->shelfMap;
        $m = [];
        foreach ($this->mem->rows("SELECT key_name, dir, note_ru FROM rita_order WHERE tbl = 'research.verify.shelf' AND version = 1 ORDER BY n") as $r)
            $m[(string)$r['key_name']] = ['ttl' => (int)$r['dir'], 'note' => (string)($r['note_ru'] ?? '')];
        return $this->shelfMap = $m;
    }

    /** Параметр mind.epistemic (как у RitaEpistemicCalib); запасное — значение по умолчанию. */
    private function param(string $key, float $fallback): float
    {
        if ($this->params === null) {
            $this->params = [];
            foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'mind.epistemic' AND version = 1") as $r)
                if (is_numeric($r['dir'])) $this->params[(string)$r['key_name']] = (float)$r['dir'];
        }
        return $this->params[$key] ?? $fallback;
    }

    /** Порог из research.verify.default. */
    private function default(string $key, float $fallback): float
    {
        $v = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'research.verify.default' AND version = 1 AND key_name = ?", [$key]);
        return $v === null || !is_numeric($v) ? $fallback : (float)$v;
    }

    /** Фраза уверенности из research.verify.phrase с подстановкой {pct} и {say}. */
    private function phrase(int $pct, string $say): string
    {
        if ($this->phraseTpl === null)
            $this->phraseTpl = (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'research.verify.phrase' AND version = 1 AND key_name = 'confidence'") ?? '{say}');
        return trim(str_replace(['{pct}', '{say}'], [(string)$pct, $say], $this->phraseTpl));
    }

    /** Ярлык решения по (s, c): те же пороги mind.epistemic, что у RitaEpistemicCalib (для журнала и разбора). */
    public function label(float $s, float $c): string
    {
        if ($c < 1e-9) return 'unknown';
        $strong = $this->param('strong_s', 0.8); $conf = $this->param('confident_c', 0.6);
        if ($c >= $conf) return $s >= $strong ? 'established' : ($s <= 1 - $strong ? 'refuted' : 'contested');
        return $s >= $strong ? 'plausible' : ($s <= 1 - $strong ? 'doubtful' : 'open');
    }
}
