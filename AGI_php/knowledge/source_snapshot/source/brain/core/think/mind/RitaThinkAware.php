<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: осознанность (Rita/fable-vsemogushchiy/04-AWARENESS.md, ступень С6 и карточка С1-6).
 * Основание каждого ответа записывается в рабочую память сеанса (basis, basis-1, basis-2): вопрос, ход, утверждения со
 * статусом и доказательством, непонятый остаток. Вопросы «откуда знаешь», «насколько уверена», «почему так ответила»,
 * «как вывела» и просьбы «проще», «короче», «иначе», «пример», «повтори» отвечаются из этой записи, а не цитатой
 * прошлого ответа. Вопросы о себе — из состояния системы. Слова и шаблоны — данные (rsense.basis, rsense.metaop,
 * rsense.selfq, rita_mind_say).
 */
require_once __DIR__ . '/../../conscious/RitaSelfModel.php';

trait RitaThinkAware
{
    private ?string $awarePending = null;

    /** Шаблон речи мышления с подстановкой мест {…}; нет шаблона — пустая строка. */
    private function mindSay(string $key, array $vars = [], int $n = 1): string
    {
        $say = $this->mem->value('SELECT say FROM rita_mind_say WHERE key_name = ? AND n = ?', [$key, $n]);
        if ($say === null) return '';
        $out = (string)preg_replace_callback('/\{(\w+)\}/', fn($m) => (string)($vars[$m[1]] ?? ''), (string)$say);
        return trim((string)preg_replace('/\s{2,}/u', ' ', $out));
    }

    /** Варианты правила: «лемма лемма|лемма» → первый ключ, все леммы варианта которого есть в реплике. */
    private function lemmaRule(string $tbl, array $lemmas, ?array &$hit = null): ?string
    {
        foreach ($this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$tbl]) as $r) {
            foreach (explode('|', (string)$r['dir']) as $alt) {
                $need = preg_split('/\s+/u', trim($alt)) ?: [];
                if ($need !== [] && !ctype_digit($need[0]) && array_diff($need, $lemmas) === []) { $hit = $need; return (string)$r['key_name']; }
            }
        }
        return null;
    }

    private function basisGet(string $session, int $back = 0): ?array
    {
        $b = json_decode((string)($this->wmGet($session, $back === 0 ? 'basis' : "basis-{$back}") ?? ''), true);
        return is_array($b) ? $b : null;
    }

    /** А4. Записать основание хода: последние три реплики. */
    private function basisSave(string $session, int $turn, string $text, string $query, string $move, array $claims, array $plan, string $reply): void
    {
        if (!$this->frame()->on('basis')) return;
        $silent = ['offer', 'ritual', 'corrected', 'by_the_way', 'fact_of_day', 'ask_color', 'ask_pet_name', 'ask_more'];
        $said = [];
        foreach ($plan as $p) if (!in_array($p['kind'] ?? '', $silent, true) && trim((string)($p['text'] ?? '')) !== '') $said[] = (string)$p['text'];
        $cl = []; $statuses = [];
        foreach ($claims as $c) {
            if (in_array($c['kind'] ?? '', $silent, true)) continue;
            $statuses[] = $c['status'] ?? '';
            if (count($cl) >= 6) continue;
            $roles = (array)($c['roles'] ?? []);
            $theme = is_string($roles['theme'] ?? null) ? $roles['theme'] : null;
            $cl[] = ['kind' => $c['kind'], 'rel' => $c['rel'] ?? null, 'subj' => $theme, 'polarity' => $c['polarity'] ?? '+', 'quant' => $c['quant'] ?? '',
                'status' => $c['status'] ?? '', 'proof' => array_slice(array_values(array_filter((array)($c['proof'] ?? []), 'is_string')), 0, 6)];
        }
        $asked = [];
        foreach ($this->mind['content'] ?? [] as $w) if ($w['serious'] && $w['concept'] !== null) $asked[] = $w['concept'];
        $rec = ['turn' => $turn, 'q' => mb_substr($text, 0, 300), 'query' => $query, 'address' => $this->mind['address'] ?? null, 'move' => $move,
            'frame' => isset($this->mind['frame']['rel']) ? ['rel' => $this->mind['frame']['rel'], 'subj' => $this->mind['frame']['subj']] : null,
            'open' => RitaFrame::lemmas($this->mind['rest'] ?? []), 'rivals' => array_slice($this->mind['rivals'] ?? [], 0, 4), 'asked' => array_values(array_unique($asked)),
            'claims' => $cl, 'statuses' => array_values(array_unique($statuses)), 'said' => array_slice($said, 0, 8), 'reply' => mb_substr($reply, 0, 1200), 'topic' => $this->topicOf($claims)];
        $prev = $this->basisGet($session);
        if ($prev !== null && (int)($prev['turn'] ?? 0) !== $turn) {
            if (($p1 = $this->wmGet($session, 'basis-1')) !== null) $this->wmSet($session, 'basis-2', 'basis', $turn, $p1);
            $this->wmSet($session, 'basis-1', 'basis', $turn, json_encode($prev, JSON_UNESCAPED_UNICODE));
        }
        $this->wmSet($session, 'basis', 'basis', $turn, json_encode($rec, JSON_UNESCAPED_UNICODE));
    }

    /** Источник строки доказательства словами: откуда запись и как она читается. → [where, proofWords] */
    private function proofSay(array $proof): array
    {
        $where = null; $words = [];
        $say = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'source.say' AND version = 1"), 'dir', 'key_name');
        foreach (array_slice($proof, 0, 4) as $p) {
            if (!is_string($p)) continue;
            if (preg_match('/^(rita_relation|rita_derived):([^|]+)\|([^|]+)\|(.+)$/D', $p, $m)) {
                $src = (string)($this->mem->value("SELECT source FROM {$m[1]} WHERE subj = ? AND rel = ? AND obj = ?", [$m[2], $m[3], $m[4]]) ?? '');
                $where ??= $say[explode(':', $src)[0]] ?? null;
            } elseif (preg_match('/^rita_essence:([^|#]+)/', $p, $m)) {
                $src = (string)($this->mem->value('SELECT source FROM rita_essence WHERE concept = ? ORDER BY n LIMIT 1', [$m[1]]) ?? '');
                $where ??= $say[explode(':', $src)[0]] ?? null;
            }
            $w = $this->proofWords($p);
            if ($w !== $p && !in_array($w, $words, true)) $words[] = $w;
        }
        return [$where ?? ($say['*'] ?? ''), implode(', ', $words)];
    }

    /** Предлог темы и имя понятия в предложном падеже: « о собаке», « об электричестве»; понятия нет — пусто. */
    private function aboutSay(?string $concept, RitaSpeak $speak): string
    {
        if ($concept === null || $this->world->concept($concept) === null) return '';
        $name = $speak->phrase($concept, 'loc');
        $first = mb_strtolower(mb_substr($name, 0, 1));
        $prep = '';
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'prep.about' AND version = 1 ORDER BY n") as $r) {
            if ((string)$r['dir'] === '' ? $prep === '' : mb_strpos((string)$r['dir'], $first) !== false) $prep = (string)$r['key_name'];
        }
        return $prep === '' ? '' : " {$prep} {$name}";
    }

    /** Главное утверждение записи основания: первое со статусом. */
    private static function basisMain(array $b): ?array
    {
        foreach ($b['claims'] ?? [] as $c) if (($c['status'] ?? '') !== '') return $c;
        return $b['claims'][0] ?? null;
    }

    /** А14. Ответ на вопрос об основании прошлого ответа. */
    private function basisAnswer(string $op, ?array $b, RitaSpeak $speak): string
    {
        $kind = substr($op, 6);   // source, confidence, why, how
        if ($b === null) return $this->mindSay(in_array($kind, ['source', 'confidence'], true) ? 'source.none' : 'why.none');
        if (str_starts_with((string)($b['query'] ?? ''), 'self.')) return $this->mindSay('basis.self');
        $main = self::basisMain($b);
        $status = (string)($main['status'] ?? '');
        // Вывод из одной записи — это сама запись: «стол — мебель» прочитано, а не выведено.
        if ($status === 'derived' && count((array)($main['proof'] ?? [])) <= 1) $status = 'known';
        $statuses = $b['statuses'] ?? array_column($b['claims'] ?? [], 'status');
        if ($statuses !== [] && array_filter($statuses, fn($s) => $s !== 'unknown') === []) $status = 'unknown';
        if (in_array($b['move'] ?? '', ['clarify', 'ask'], true)) $status = 'unknown';
        if ($status === '' || $status === 'self') $status = $status === 'self' ? 'hypothesis' : 'known';
        if ($status === 'candidate') $status = 'hypothesis';
        [$where, $proof] = $this->proofSay((array)($main['proof'] ?? []));
        $vars = ['q' => rtrim((string)$b['q']), 'where' => $where, 'proof' => $proof !== '' ? $proof : rtrim((string)($b['said'][0] ?? ''), '.!?'), 'reply' => (string)$b['reply'],
            'rest' => implode(' ', (array)($b['open'] ?? [])), 'about' => $this->aboutSay($b['topic'] ?? ($b['asked'][0] ?? null), $speak)];
        if ($kind === 'why') {
            // Сверка вопроса со своим ответом: названа ли в ответе хоть одна сущность вопроса.
            $themes = array_values(array_unique(array_filter(array_merge(array_column($b['claims'] ?? [], 'subj'), [$b['topic'] ?? null]))));
            $asked = (array)($b['asked'] ?? []);
            if ($asked !== [] && $themes !== [] && $status !== 'unknown' && array_intersect($asked, $themes) === []
                && array_filter($asked, fn($a) => array_filter($themes, fn($t) => $this->world->isa($a, $t) || $this->world->isa($t, $a)) !== []) === []) {
                return $this->mindSay('why.off', ['asked' => implode(', ', array_map(fn($c) => $speak->phrase($c, 'acc'), array_slice($asked, 0, 3))),
                    'got' => implode(', ', array_map(fn($c) => $speak->phrase($c, 'acc'), array_slice($themes, 0, 2)))]);
            }
            if (($b['open'] ?? []) !== [] && $status === 'unknown') return $this->mindSay('why.rest', $vars);
            return $this->mindSay('why.' . (in_array($status, ['known', 'derived', 'given', 'computed', 'unknown'], true) ? $status : 'known'), $vars);
        }
        if ($kind === 'how') {
            if ($status === 'derived') {
                $steps = [];
                foreach ((array)($main['proof'] ?? []) as $p) { $w = $this->proofWords((string)$p); if ($w !== $p && !in_array($w, $steps, true)) $steps[] = $w; }
                if ($steps !== []) return $this->mindSay('how.derived', ['steps' => implode(' → ', $steps)]);
            }
            return $this->mindSay('how.' . (in_array($status, ['computed', 'unknown'], true) ? $status : 'known'), $vars);
        }
        if ($kind === 'confidence') {
            if (array_intersect($statuses, ['hypothesis', 'candidate', 'self']) !== []
                && array_diff($statuses, ['hypothesis', 'candidate', 'self']) !== []) return $this->mindSay('conf.mixed_hypothesis', $vars);
            if ($status === 'known' && ($main['quant'] ?? '') === 'typical') return $this->mindSay('conf.typical', $vars);
            return $this->mindSay('conf.' . $status, $vars) ?: $this->mindSay('conf.known', $vars);
        }
        if (array_intersect($statuses, ['hypothesis', 'candidate', 'self']) !== []
            && array_diff($statuses, ['hypothesis', 'candidate', 'self']) !== []) return $this->mindSay('source.mixed_hypothesis', $vars);
        return $this->mindSay('source.' . $status, $vars) ?: $this->mindSay('source.known', $vars);
    }

    /** Состояние системы для ответов о себе: числа берутся из памяти, а не из готовой фразы. */
    private function selfVars(string $session): array
    {
        $n = fn(string $sql, array $a = []) => (string)(int)$this->mem->value($sql, $a);
        $zones = count(array_filter(glob(dirname(__DIR__, 3) . '/*', GLOB_ONLYDIR) ?: []));
        $queue = '0';
        try { $queue = $n("SELECT COUNT(*) FROM rita_learn WHERE status = 'new'"); } catch (Throwable) { }
        return ['zones' => (string)$zones, 'concepts' => $n('SELECT COUNT(*) FROM rita_concept'), 'relations' => $n('SELECT COUNT(*) FROM rita_relation'),
            'turns' => $n('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]),
            'unknown' => $n("SELECT COUNT(*) FROM rita_episode WHERE session = ? AND move IN ('clarify', 'ask')", [$session]),
            'misroutes' => $n("SELECT COUNT(*) FROM rita_error WHERE kind = 'misroute' AND source LIKE ?", ["dialog:{$session}:%"]), 'queue' => $queue];
    }

    /** А14. Операция над прошлым ответом: проще, короче, иначе, пример, повтори. */
    private function metaOp(string $op, ?array $b, RitaSpeak $speak): string
    {
        if ($b === null || trim((string)($b['reply'] ?? '')) === '') return $this->mindSay('op.none');
        $said = array_values(array_filter((array)($b['said'] ?? []), fn($s) => trim((string)$s) !== ''));
        $dot = fn(string $s) => preg_match('/[.!?…]$/u', $s) ? $s : $s . '.';
        $main = $dot((string)($said[0] ?? $b['reply']));
        $topic = is_string($b['topic'] ?? null) && $this->world->concept((string)$b['topic']) !== null ? (string)$b['topic'] : null;
        // Ответ о себе — короткий вариант того же шаблона.
        if (str_starts_with((string)$b['query'], 'self.') && in_array($op, ['simpler', 'shorter', 'rephrase'], true)) {
            $short = $this->mindSay($b['query'] . '.short', $this->selfVars((string)($b['session'] ?? '')));
            if ($short !== '') return $this->mindSay('op.' . $op, ['main' => $short, 'alt' => $short, 'genus' => '']);
        }
        switch ($op) {
            case 'repeat': return (string)$b['reply'];
            case 'shorter': return $this->mindSay('op.shorter', ['main' => $main]);
            case 'simpler':
                $genus = '';
                if ($topic !== null && ($g = $this->world->genus($topic)) !== null && !str_contains(mb_strtolower($main), mb_strtolower($speak->phrase($g, 'nom')))) {
                    $genus = $this->mindSay('genus.is', ['name' => self::dialogCap($speak->phrase($topic, 'nom')), 'genus' => $speak->phrase($g, 'nom')]);
                }
                return $this->mindSay('op.simpler', ['main' => $main, 'genus' => $genus], $genus !== '' ? 2 : 1);
            case 'rephrase':
                // Без проверки смыслового равенства новая суть темы не является перефразировкой ответа.
                return $this->mindSay('op.same', ['main' => $dot((string)$b['reply'])]);
            case 'example':
                if ($topic !== null) {
                    $kids = array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'is_a' AND obj = ? AND status IN ('kb', 'confirmed') ORDER BY n, subj LIMIT 3", [$topic]), 'subj');
                    $kids = array_values(array_filter($kids, fn($k) => $this->world->concept($k) !== null));
                    if ($kids !== []) return $this->mindSay('op.example', ['examples' => self::andList(array_map(fn($k) => $speak->phrase($k, 'nom'), $kids))]);
                }
                return $this->mindSay('op.example_none', ['about' => $this->aboutSay($topic, $speak)]);
        }
        return '';
    }

    private function awareOut(string $session, string $kind, string $reply, string $status, ?array $b): array
    {
        $turn = (int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]) + 1;
        $this->mem->exec('REPLACE INTO rita_episode (session, turn, input, act, query, move, reply, rev) VALUES (?,?,?,?,?,?,?,?)',
            [$session, $turn, $this->rawText, 'meta', mb_substr($kind, 0, 30), 'answer', $reply, $this->mem->revision()]);
        $claim = ['kind' => 'mind_text', 'roles' => [], 'values' => ['text' => $reply], 'rel' => null, 'polarity' => '+', 'quant' => '', 'status' => $status,
            'proof' => $b !== null ? ["rita_wm:{$session}|basis#" . (int)($b['turn'] ?? 0)] : []];
        // «А почему?» после этого ответа — о нём, а не о более раннем ответе цикла.
        $this->wmSet($session, 'last_claims', 'expect', $turn, json_encode([['kind' => 'mind_text', 'roles' => [], 'status' => $status, 'proof' => [], 'values' => []]], JSON_UNESCAPED_UNICODE));
        // Ответ о себе тоже получает запись основания: «объясни проще» после него работает над ним.
        if (str_starts_with($kind, 'self.')) {
            $this->mind = ['content' => [], 'rest' => [], 'rivals' => [], 'frame' => null, 'address' => "rita_order:rsense.selfq|{$kind}"];
            $this->basisSave($session, $turn, $this->rawText, $kind, 'answer', [$claim], [['kind' => 'mind_text', 'text' => $reply]], $reply);
        }
        return ['reply' => $reply, 'act' => 'meta', 'competence' => 'talk.answer', 'query' => $kind, 'move' => 'answer', 'claims' => [$claim],
            'plan' => [['kind' => 'mind_text', 'text' => $reply]], 'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(),
            'trace' => [], 'trace_text' => "aware: {$kind}", 'parts' => 1, 'input_kind' => 'aware', 'depth' => 'normal', 'imagine' => null];
    }

    /**
     * Шлюз осознанности до общего цикла: вопрос об основании прошлого ответа, операция над ним, вопрос о себе.
     * Вопрос об основании со своим утверждением («Откуда ты знаешь, что стол — это мебель?») сначала думается обычным
     * ходом, затем к ответу добавляется его основание (awareAfter).
     */
    private function awareGate(string $session, string $text): ?array
    {
        $this->awarePending = null;
        if (mb_strlen($text) > 200 || !$this->frame()->on('aware')) return null;
        $sit = $this->sentence->understand((new RitaPerceive())->units($text));
        $lemmas = array_values(array_filter(array_map(fn($r) => mb_strtolower((string)($r['lemma'] ?? $r['word'] ?? '')), $sit['readings'])));
        $this->rawText = $text;
        $speak = new RitaSpeak($this->word, $this->world, $this->branch, $this->mem, new RitaTrace());
        // Сущности реплики, кроме слов самого правила («другими словами» — не вопрос о слове).
        $ents = fn(array $skip) => array_filter($sit['nps'], fn($n) => !in_array($n['head'] ?? null, $skip, true) && is_string($n['concept'] ?? null)
            && preg_match('/^(obj|act|prop):/', (string)$n['concept']) && $this->world->concept((string)$n['concept']) !== null);
        $name = '';
        foreach ($sit['nps'] as $n) if (in_array($n['kind'] ?? '', ['name', 'unknown'], true)) { $name = (string)$n['head']; break; }
        $you = array_filter($sit['nps'], fn($n) => ($n['concept'] ?? '') === 'ptr:addressee') !== [];
        if (($op = $this->lemmaRule('rsense.basis', $lemmas, $hit)) !== null && ($you || $sit['qword'] !== null)) {
            if ($ents($hit) !== []) { $this->awarePending = $op; return null; }
            $b = $this->basisGet($session);
            // Прошлый ответ — из прочитанной книги или самообучения: о нём говорит свой ход (self_books, D-311r).
            foreach ((array)(self::basisMain($b ?? [])['proof'] ?? []) as $pa) if (preg_match('/^(rita_learn|rita_book|self:|book:)/', (string)$pa)) return null;
            if (in_array($b['query'] ?? '', $this->orderList('aware.skip', 'query'), true)) return null;
            return $this->awareOut($session, $op, $this->basisAnswer($op, $b, $speak), 'known', $b);
        }
        if (($key = $this->lemmaRule('rsense.selfq', $lemmas, $hit)) !== null && $ents($hit) === []) {
            // Сила и слабость — из калибровки опыта, а не из готовой фразы: числа берутся в момент ответа.
            if (in_array($key, ['self.weak', 'self.strong'], true)) {
                $model = new RitaSelfModel($this->mem);
                $summary = $model->summary();
                $say = $summary['strong'] === null ? $this->mindSay($key . '.none') : $this->mindSay($key, $model->vars());
                if ($say === '') $say = $this->mindSay($key . '.none');
                return $this->awareOut($session, $key, $say, 'known', null);
            }
            return $this->awareOut($session, $key, $this->mindSay($key, $this->selfVars($session) + ['name' => $name]), 'known', null);
        }
        $max = (int)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'rsense.metaop' AND version = 1 AND key_name = 'max'") ?? 6);
        if (count($lemmas) <= $max && $sit['qword'] === null && ($op = $this->lemmaRule('rsense.metaop', $lemmas, $hit)) !== null && $ents($hit) === []) {
            $b = $this->basisGet($session);
            $reply = $this->metaOp($op, $b === null ? null : $b + ['session' => $session], $speak);
            if ($reply !== '') return $this->awareOut($session, 'meta_' . $op, $reply, 'known', $b);
        }
        return null;
    }

    /** К ответу на вложенное утверждение — его основание: «Да, стол — это мебель. Это записано в …». */
    private function awareAfter(string $session, array $r): array
    {
        $op = $this->awarePending; $this->awarePending = null;
        if ($op === null || ($r['claims'] ?? []) === []) return $r;
        $speak = new RitaSpeak($this->word, $this->world, $this->branch, $this->mem, new RitaTrace());
        $add = $this->basisAnswer($op, $this->basisGet($session), $speak);
        if ($add === '') return $r;
        $first = preg_split('/(?<=[.!?…])\s+/u', trim((string)$r['reply']))[0] ?? '';
        $r['reply'] = trim($first . ' ' . $add);
        $r['plan'] = array_merge(array_slice((array)$r['plan'], 0, 1), [['kind' => 'mind_text', 'text' => $add]]);
        $r['query'] = $op;
        return $r;
    }
}
