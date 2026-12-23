<?php
declare(strict_types=1);

/**
 * Намерение кодом (Rita/docs/60-PROCESS-ABSTRACTION.md, раздел 8, D-295r). Слово владельца: леммы — слой предсортировки;
 * дальше реплика проходит через картину мира и память кодов, становится кодом и сравнивается с каркасами намерений базы —
 * к чему ближе, то и намерение; коды запросов сохраняются и потом сортируются, пополняя базу знаний.
 *
 *   1. предсортировка — слова и их леммы (RitaWord::analyze), обороты вопроса до разбора на слова (intent.q: «о чём»);
 *   2. картина мира — глагол → действие (RitaWorld::verbMeaning: act:*, иначе verb:лемма); имя → понятие и его роды
 *      (роман → литература; книга → издание); незнакомое имя — word:лемма; вопросительное слово → искомая роль q:*;
 *   3. память кодов — ссылки ref:* даёт вызывающий (название произведения, указание на произведение разговора, герой);
 *   4. сравнение — вес совпавших осей каждого каркаса (rita_intent_frame); ось need = 1 обязательна; ref:* — любая ссылка;
 *   5. журнал — код (без слов), намерение, вес и второй по весу каркас (rita_intent_log): спорные и несовпавшие коды —
 *      материал для новых каркасов.
 */
final class RitaIntentCode
{
    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaWord $word) {}

    /** Реплика → код {act, obj, q, ref, lemmas}; $refs — ссылки памяти разговора (ref:title, ref:ctx…). */
    public function encode(string $text, array $refs = []): array
    {
        $low = ' ' . mb_strtolower(trim((string)preg_replace('/[^\p{L}\s-]+/u', ' ', $text))) . ' ';
        $code = ['act' => [], 'obj' => [], 'q' => [], 'ref' => array_values(array_unique($refs)), 'lemmas' => []];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'intent.q' AND version = 1 ORDER BY LENGTH(key_name) DESC") as $r)
            if (str_contains($low, ' ' . $r['key_name'] . ' ')) { $code['q'][] = (string)$r['dir']; $low = str_replace(' ' . $r['key_name'] . ' ', ' ', $low); }
        foreach (preg_split('/\s+/u', trim($low), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $w) {
            $an = $this->word->analyze($w);
            // Слова нет в словаре — опечатка: исправление на одну правку к слову со смыслом («перескжи» → «перескажи»).
            if ($an === [] && ($fx = $this->word->correct($w, fn($l) => $this->word->analyze((string)$l) !== [])) !== null) { $w = (string)$fx[0]; $an = $this->word->analyze($w); $code['fixed'][] = $w; }
            $verb = null; $noun = null;
            foreach ($an as $a) { if (($a['pos'] ?? '') === 'VERB') $verb ??= (string)$a['lemma']; if (($a['pos'] ?? '') === 'NOUN') $noun ??= (string)$a['lemma']; }
            $code['lemmas'][] = $verb ?? $noun ?? ((string)($an[0]['lemma'] ?? $w));
            if ($verb !== null) {
                $m = $this->world->verbMeaning($verb);
                $code['act'][] = 'verb:' . $verb;
                if ($m !== null && $m['kind'] === 'action') { $code['act'][] = (string)$m['id']; array_push($code['act'], ...array_slice($this->world->genera((string)$m['id']), 0, 3)); }
            }
            if ($noun !== null) {
                $c = $this->world->findByName($noun, []) ?? $this->world->anyByHead($noun);
                $code['obj'][] = 'word:' . $noun;
                if ($c !== null) { $code['obj'][] = $c; array_push($code['obj'], ...array_slice($this->world->genera($c), 0, 4)); }
            }
        }
        foreach (['act', 'obj', 'q'] as $ax) $code[$ax] = array_values(array_unique($code[$ax]));
        return $code;
    }

    /** Код → намерения по весу: [{intent, score}], первым — лучшее; каркас без обязательной оси выбывает. */
    public function match(string $domain, array $code): array
    {
        $frames = [];
        foreach ($this->mem->rows('SELECT intent, axis, val, w, need FROM rita_intent_frame WHERE domain = ? ORDER BY intent', [$domain]) as $r) $frames[(string)$r['intent']][] = $r;
        // Выученная поправка: к весу оси каркаса — сумма поправок; новые оси, которых в каркасе нет, — тоже (выучены из примеров).
        $learned = [];
        try { foreach ($this->mem->rows('SELECT intent, axis, val, dw FROM rita_intent_learn WHERE domain = ?', [$domain]) as $r) $learned[$r['intent']][$r['axis'] . '|' . $r['val']] = (float)$r['dw']; } catch (Throwable) { }
        foreach ($learned as $in => $ws) {
            if (!isset($frames[$in])) continue;
            foreach ($frames[$in] as &$r) { $k = $r['axis'] . '|' . $r['val']; if (isset($ws[$k])) { $r['w'] = (float)$r['w'] + $ws[$k]; unset($ws[$k]); } }
            unset($r);
            foreach ($ws as $k => $dw) { [$ax, $v] = explode('|', $k, 2); $frames[$in][] = ['intent' => $in, 'axis' => $ax, 'val' => $v, 'w' => $dw, 'need' => 0]; }
        }
        $out = [];
        foreach ($frames as $intent => $rows) {
            $score = 0.0; $ok = true; $needAxes = [];
            foreach ($rows as $r) {
                $have = $code[$r['axis']] ?? [];
                $hit = $r['val'] === 'ref:*' ? $have !== [] : in_array($r['val'], $have, true);
                if ((int)$r['need'] === 1) $needAxes[$r['axis']] = ($needAxes[$r['axis']] ?? false) || $hit;
                if ($hit) $score += (float)$r['w'];
            }
            foreach ($needAxes as $hit) if (!$hit) $ok = false;
            if ($ok && $score > 0) $out[] = ['intent' => $intent, 'score' => round($score, 3)];
        }
        usort($out, fn($a, $b) => $b['score'] <=> $a['score']);
        return $out;
    }

    /**
     * Обучение по ответу на уточнение: оси кода реплики, совпавшие с выбранным намерением, получают +lr, с отвергнутым —
     * −lr (правило перцептрона). Обязательные оси и ref:* не учатся — ссылка не признак намерения.
     */
    public function learn(string $domain, array $code, string $chosen, ?string $rejected = null, float $lr = 0.2): void
    {
        foreach (['act', 'obj', 'q'] as $ax) foreach ($code[$ax] ?? [] as $v) foreach ([[$chosen, $lr], [$rejected, -$lr]] as [$in, $d]) {
            if ($in === null || $in === '') continue;
            $old = $this->mem->row('SELECT dw, seen FROM rita_intent_learn WHERE domain = ? AND intent = ? AND axis = ? AND val = ?', [$domain, $in, $ax, $v]);
            $this->mem->exec('REPLACE INTO rita_intent_learn (domain, intent, axis, val, dw, seen) VALUES (?, ?, ?, ?, ?, ?)', [$domain, $in, $ax, (string)$v, round((float)($old['dw'] ?? 0) + $d, 4), (int)($old['seen'] ?? 0) + 1]);
        }
    }

    /** Понимание: код, сравнение, порог; запись в журнал кодов. → {intent: ?string, score, code, ranked} */
    public function understand(string $domain, string $text, array $refs = [], float $min = 1.0): array
    {
        $code = $this->encode($text, $refs);
        $ranked = $this->match($domain, $code);
        $best = ($ranked[0]['score'] ?? 0) >= $min ? $ranked[0]['intent'] : null;
        $key = $code; unset($key['lemmas']);
        $id = substr(md5($domain . json_encode($key, JSON_UNESCAPED_UNICODE)), 0, 16);
        try {
            $old = (int)($this->mem->value('SELECT seen FROM rita_intent_log WHERE id = ?', [$id]) ?? 0);
            $this->mem->exec('REPLACE INTO rita_intent_log (id, domain, code, seen, intent, score, second, at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [$id, $domain, json_encode($key, JSON_UNESCAPED_UNICODE), $old + 1, $best ?? '', (float)($ranked[0]['score'] ?? 0), (string)($ranked[1]['intent'] ?? ''), date('c')]);
        } catch (Throwable) { }
        return ['intent' => $best, 'score' => (float)($ranked[0]['score'] ?? 0), 'code' => $code, 'ranked' => $ranked];
    }
}
