<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/infra/RitaMemory.php';
require_once __DIR__ . '/evaluate/RitaEpistemicCalib.php';
require_once __DIR__ . '/evaluate/RitaSelfCalibration.php';
require_once __DIR__ . '/evaluate/RitaVerifyClaim.php';
require_once __DIR__ . '/choose/RitaDecisionAuthority.php';

/**
 * Общий судья слоя решений и оценки (D-486m): одно место, где результат шага или задачи оценивается всеми применимыми
 * методами и принимается решение, как с ним поступить.
 *
 *   Оценщики — данные plan.judge.evaluators (порядок и включение), их веса — plan.judge.weights:
 *     library (метод библиотеки, проверенный) · model (предложение модели) · range (диапазон метода) · dims (размерность:
 *     проверена / исправлена / отклонена) · research (найденное: (s, c) графа утверждений) · world (утверждения модели
 *     против картины мира — RitaVerifyClaim) · experience (надёжность класса задач по опыту — RitaSelfCalibration) ·
 *     assumption (каждое допущение — свидетельство-контекст, снижает уверенность).
 *   Уверенность — двумерная (s, c) по независимым семействам свидетельств (RitaEpistemicCalib), «уверена на N %».
 *   Решение — полномочия A0…A4 и ожидаемая потеря (RitaDecisionAuthority::choose): безопасность (данные safety_*),
 *     допущения о заданном человеком (touches_external), обратимость и норма по виду задачи; действие — act / ask /
 *     lab / block, слова действия — данные.
 * Судья только читает: картину мира и память не меняет. Слова и нормы — данные Rita/kb/99-decision-judge.sql.
 */
final class RitaJudge
{
    private ?array $cfg = null;

    public function __construct(private RitaMemory $mem, private ?RitaVerifyClaim $verify = null) {}

    /**
     * Оценить и решить. Вход: kind, domain, path, error_cost; method? {source: library|model, check_ok, dims_ok,
     * repaired, rejected, assumptions[]}; research? {s, c}; model_text?; questions[].
     * → {s, c, pct, label, checks: list<{id, sign, note}>, refuted, level, action, note, risk}
     */
    public function judge(array $in): array
    {
        $w = $this->map('weights');
        $on = $this->list('evaluators');
        $entries = []; $checks = []; $refuted = false;
        $add = function (string $id, float $strength, float $weight, string $note = '') use (&$entries, &$checks, &$refuted): void {
            $entries[] = ['family' => $id, 'strength' => $strength, 'weight' => max(0.0, min(1.0, $weight))];
            $sign = $strength >= 0.75 ? 'support' : ($strength <= 0.25 ? 'refute' : 'context');
            if ($sign === 'refute') $refuted = true;
            $checks[] = ['id' => $id, 'sign' => $sign, 'note' => $note];
        };
        $m = is_array($in['method'] ?? null) ? $in['method'] : null;
        if ($m !== null && in_array('library', $on, true) && ($m['source'] ?? '') === 'library') $add('library', 1.0, (float)($w['library'] ?? 0.85));
        if ($m !== null && in_array('model', $on, true) && ($m['source'] ?? '') === 'model') $add('model', 0.5, (float)($w['model'] ?? 0.45));
        if ($m !== null && in_array('range', $on, true) && array_key_exists('check_ok', $m))
            $add('range', !empty($m['check_ok']) ? 1.0 : 0.0, (float)($w['range'] ?? 0.4));
        if ($m !== null && in_array('dims', $on, true)) {
            if (!empty($m['rejected'])) $add('dims', 0.0, (float)($w['dims'] ?? 0.6));
            elseif (!empty($m['repaired'])) $add('dims', 1.0, (float)($w['dims_repaired'] ?? 0.35), 'repaired');
            elseif (!empty($m['dims_ok'])) $add('dims', 1.0, (float)($w['dims'] ?? 0.6));
        }
        if (in_array('research', $on, true) && is_array($in['research'] ?? null))
            $add('research', (float)($in['research']['s'] ?? 0.5), (float)($in['research']['c'] ?? 0.0));
        if (in_array('world', $on, true) && $this->verify !== null && trim((string)($in['model_text'] ?? '')) !== '') {
            foreach ($this->sentences((string)$in['model_text']) as $sent) {
                try { $v = $this->verify->verify($sent); } catch (Throwable) { $v = null; }
                if (!is_array($v) || ($v['verdict'] ?? '') === 'none') continue;
                $agree = ($v['verdict'] ?? '') === 'agree';
                $add('world', $agree ? 1.0 : 0.0, (float)($w[$agree ? 'world_agree' : 'world_object'] ?? 0.7), mb_substr($sent, 0, 120));
            }
        }
        if (in_array('experience', $on, true) && ($kind = (string)($in['kind'] ?? '')) !== '') {
            $cal = new RitaSelfCalibration($this->mem);
            try { $st = $cal->stats('task:' . $kind); $rel = $cal->reliability('task:' . $kind); } catch (Throwable) { $st = []; $rel = null; }
            if ($rel !== null && (int)($st['n'] ?? $st['total'] ?? 0) > 0) $add('experience', (float)$rel, (float)($w['experience'] ?? 0.3));
        }
        if (in_array('assumption', $on, true)) foreach ((array)($m['assumptions'] ?? []) as $a) $add('assumption', 0.5, (float)($w['assumption'] ?? 0.25), (string)$a);
        $t = (new RitaEpistemicCalib($this->mem))->truth($entries);
        $s = (float)$t['s']; $c = (float)$t['c'];
        $d = $this->decide($in, $s, $c);
        return ['s' => $s, 'c' => $c, 'pct' => (int)round(100 * $s * $c), 'label' => (string)($t['label'] ?? ''), 'checks' => $checks,
            'refuted' => $refuted, 'level' => $d['level'], 'action' => $d['action'], 'note' => $d['note'], 'risk' => $d['risk']];
    }

    /** Решение по полномочиям: что делать с результатом при этой уверенности и цене ошибки. */
    private function decide(array $in, float $s, float $c): array
    {
        $kind = (string)($in['kind'] ?? '');
        $text = mb_strtolower((string)($in['text'] ?? ''));
        $safety = false;
        foreach ($this->list('safety_domains') as $dom) if ($dom !== '' && str_starts_with((string)($in['domain'] ?? ''), $dom)) $safety = true;
        foreach ($this->list('safety_words') as $wd) if ($wd !== '' && mb_strpos($text, $wd) !== false) $safety = true;
        $assumed = count((array)($in['method']['assumptions'] ?? []));
        $loss = $this->map('loss');
        $p = max(0.0, min(1.0, $s * $c));
        $d = ['safety' => $safety, 'touches_external' => $assumed > 0 && in_array($kind, $this->list('external_kinds'), true),
            'reversibility' => (string)($this->map('reversibility')[$kind] ?? 'high'),
            'norm' => is_array($in['method'] ?? null) ? 'strict_law' : 'tradeoff',
            'uncertainty' => (string)($this->map('uncertainty')[$kind] ?? ''),
            'outcomes' => [['p' => $p, 'loss' => 0], ['p' => 1 - $p, 'loss' => (float)($loss[(string)($in['error_cost'] ?? 'medium')] ?? 3)]]];
        if ($d['uncertainty'] === '') unset($d['uncertainty']);
        try { $ch = (new RitaDecisionAuthority($this->mem))->choose($d); }
        catch (Throwable) { $ch = ['level' => 'A3', 'action' => 'act', 'note' => '', 'risk' => 0.0]; }
        return ['level' => (string)($ch['level'] ?? 'A3'), 'action' => (string)($ch['action'] ?? 'act'), 'note' => (string)($ch['note'] ?? ''), 'risk' => (float)($ch['risk'] ?? 0.0)];
    }

    /** Предложения текста модели для сверки с картиной мира (без формул и вопросов). */
    private function sentences(string $text): array
    {
        $text = (string)preg_replace('/\$[^$]*\$/u', ' ', $text);
        $out = [];
        foreach (preg_split('/(?<=[.!?])\s+/u', $text) ?: [] as $p) {
            $p = trim($p);
            if (mb_strlen($p) < 8 || mb_strlen($p) > 200 || str_contains($p, '?') || preg_match('/[=√∛]/u', $p)) continue;
            $out[] = $p;
            if (count($out) >= (int)($this->map('limits')['world_sentences'] ?? 6)) break;
        }
        return $out;
    }

    /** Слово данных plan.judge. */
    public function word(string $key, string $fallback = ''): string
    {
        if ($this->cfg === null) {
            $this->cfg = [];
            try { foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'plan.judge' AND version = 1") as $r) $this->cfg[(string)$r['key_name']] = (string)$r['dir']; }
            catch (Throwable) {}
        }
        return $this->cfg[$key] ?? $fallback;
    }

    private function list(string $key): array { return array_values(array_filter(array_map('trim', explode('|', $this->word($key))), static fn($x) => $x !== '')); }

    private function map(string $key): array
    {
        $out = [];
        foreach ($this->list($key) as $pair) { $i = strpos($pair, '='); if ($i !== false) $out[trim(substr($pair, 0, $i))] = trim(substr($pair, $i + 1)); }
        return $out;
    }
}
