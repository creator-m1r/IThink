<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: живой разговор (D-349r, опыт E-53). Что собеседник сказал о себе, просьба поставить
 * задачу или задать вопрос, вывод без вопроса, столица страны, честная самооценка и отказ. Слова и образцы —
 * таблица rita_chat_rule, здесь — только порядок.
 */
trait RitaThinkDialog
{
    /** @return list<array{key_name: string, pattern: string, say: string}> */
    private function dialogRules(string $kind): array
    {
        return $this->mem->rows('SELECT key_name, pattern, say FROM rita_chat_rule WHERE kind = ? ORDER BY n', [$kind]);
    }

    private static function dialogHit(string $pattern, string $text, ?array &$m = null): bool
    {
        return $pattern !== '' && preg_match('~' . $pattern . '~iu', $text, $m) === 1;
    }

    private static function dialogCap(string $s): string
    {
        return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1);
    }

    private function dialogOut(string $session, string $kind, string $reply, string $act = 'request'): array
    {
        $turn = (int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]) + 1;
        // Реплика в журнале разговора: Рита помнит и то, что ответила этим входом.
        $this->mem->exec('REPLACE INTO rita_episode (session, turn, input, act, query, move, reply, rev) VALUES (?,?,?,?,?,?,?,?)', [$session, $turn, $this->dialogSaid, $act, mb_substr($kind, 0, 30), 'answer', $reply, $this->mem->revision()]);
        $this->board?->conclude('dialog', ['kind' => $kind]);
        return ['reply' => $reply, 'act' => $act, 'competence' => 'talk.answer', 'query' => $kind, 'move' => 'answer', 'claims' => [], 'plan' => [['kind' => $kind, 'text' => $reply]],
            'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'dialog', 'depth' => 'normal', 'imagine' => null];
    }

    /** Вводные и хвосты формы: «Хорошо, тогда задача: …», «… Просто число.» — про то, как отвечать, а не о чём. */
    private function dialogCore(string $text): string
    {
        if (mb_strlen($text) > 400) return $text;
        $t = trim($text);
        foreach ($this->dialogRules('format_tail') as $r) if (self::dialogHit($r['pattern'], $t, $m)) { $t = rtrim(mb_substr($t, 0, mb_strlen($t) - mb_strlen($m[0]))); $this->dialogBrief = true; }
        foreach ($this->dialogRules('lead') as $r) for ($i = 0; $i < 5 && self::dialogHit('^(?:' . $r['pattern'] . ')', $t, $m) && mb_strlen($t) - mb_strlen($m[0]) >= 8; $i++) $t = self::dialogCap(mb_substr($t, mb_strlen($m[0])));
        foreach ($this->mem->rows("SELECT pattern, say FROM rita_chat_rule WHERE kind = 'rewrite'") as $r) $t = (string)preg_replace('~' . $r['pattern'] . '~iu', (string)$r['say'], $t);
        return $t === '' ? $text : $t;
    }

    private function dialogGate(string $session, string $text): ?array
    {
        if (mb_strlen($text) > 400) return null;
        $this->dialogSaid = $text;
        return $this->dialogPerson($session, $text) ?? $this->dialogHistory($session, $text) ?? $this->dialogDefine($session, $text) ?? $this->dialogRule($session, $text) ?? $this->dialogAdvice($session, $text) ?? $this->dialogTalk($session) ?? $this->dialogChoice($session, $text) ?? $this->dialogAck($session, $text) ?? $this->dialogFacts($session, $text) ?? $this->dialogNote($session, $text) ?? $this->dialogSteps($session, $text) ?? $this->dialogConclusion($session, $text) ?? $this->dialogPose($session, $text)
            ?? $this->dialogFixed($session, $text, 'cannot') ?? $this->dialogFixed($session, $text, 'comfort') ?? $this->dialogFixed($session, $text, 'suggest') ?? $this->dialogFixed($session, $text, 'opinion') ?? $this->dialogFixed($session, $text, 'image_word') ?? $this->dialogFixed($session, $text, 'author')
            ?? $this->dialogFixed($session, $text, 'self_eval') ?? $this->dialogFixed($session, $text, 'self_machine') ?? $this->dialogFixed($session, $text, 'self_intro') ?? $this->dialogFixed($session, $text, 'how_are') ?? $this->dialogCapital($session, $text) ?? $this->dialogWeekday($session, $text) ?? $this->dialogHas($session, $text);
    }

    /** Строки «тебе сорок лет», уже собранные при запоминании. @return list<string> */
    private function dialogPersonFacts(string $person): array
    {
        $out = [];
        foreach ($this->mem->rows("SELECT v FROM rita_personal WHERE person = ? AND k IN ('age', 'city', 'job') ORDER BY turn", [$person]) as $r) $out[] = (string)$r['v'];
        return $out;
    }

    /** «Мне сорок лет, живу в Казани» — запомнить; «Сколько мне лет?» — ответить из сказанного. */
    private function dialogPerson(string $session, string $text): ?array
    {
        $person = 'person:' . $session;
        $known = array_column($this->mem->rows('SELECT k, v FROM rita_personal WHERE person = ?', [$person]), 'v', 'k');
        $tell = $this->dialogRules('person_tell');
        $nameSay = '';
        foreach ($tell as $r) if ($r['key_name'] === 'name') $nameSay = $r['say'];
        $parts = []; $asked = false;
        foreach ($this->dialogRules('person_ask') as $r) {
            if (!self::dialogHit($r['pattern'], $text)) continue;
            $asked = true;
            $v = $known[$r['key_name']] ?? null;
            $parts[] = $v === null ? $r['say'] : ($r['key_name'] === 'name' ? str_replace('{v}', (string)$v, $nameSay) : (string)$v);
        }
        // Ничего из спрошенного не сказано и спросили только имя — отвечает прежний путь знакомства.
        if ($asked && count($parts) === 1 && !isset($known['name']) && self::dialogHit((string)$this->dialogRules('person_ask')[0]['pattern'], $text)) return null;
        if ($asked) return $this->dialogOut($session, 'person_recall', self::dialogCap(implode('; ', $parts)) . '.', 'question_wh');
        if (str_contains($text, '?') || (new RitaConsent($this->mem))->level($session) === 'none') return null;
        $told = []; $name = null; $seen = [];
        $turn = (int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]);
        foreach ($tell as $r) {
            if (!self::dialogHit($r['pattern'], $text, $m)) continue;
            if ($r['key_name'] === 'name') { $name = self::dialogCap($m[1]); continue; }
            if (isset($seen[$r['key_name']])) continue;
            $seen[$r['key_name']] = true;
            $line = str_replace('{v}', $m[1], $r['say']);
            $this->mem->exec('REPLACE INTO rita_personal (person, k, v, turn) VALUES (?,?,?,?)', [$person, $r['key_name'], $line, $turn]);
            $told[] = $line;
        }
        if ($told === []) return null;   // Одно имя — прежний путь: знакомство.
        $say = array_column($this->dialogRules('person_told'), 'say', 'key_name');
        $lead = '';
        if ($name !== null) {
            $this->mem->exec('REPLACE INTO rita_personal (person, k, v, turn) VALUES (?,?,?,?)', [$person, 'name', $name, $turn]);
            $lead = str_replace('{v}', $name, (string)$say['greet']) . ' ';
        }
        return $this->dialogOut($session, 'person_told', $lead . str_replace('{v}', implode('; ', $told), (string)$say['told']), 'statement');
    }

    /** Условия и «Значит…» или «Какой вывод?»: вопроса нет, вывод ищется сам. */
    private function dialogConclusion(string $session, string $text): ?array
    {
        $body = $text; $open = false;
        foreach ($this->dialogRules('deduce_lead') as $r) if (self::dialogHit($r['pattern'], $body, $m)) {
            $body = (string)preg_replace('/,\s+/u', '. ', mb_substr($body, mb_strlen($m[0])));
            $open = !str_contains($body, '?');
            if (!$open) return $this->thinkReply($session, self::dialogCap($body));
        }
        foreach ($this->dialogRules('deduce_open') as $r) if (self::dialogHit($r['pattern'], $body, $m)) {
            $body = mb_substr($body, 0, mb_strlen($body) - mb_strlen($m[0]));
            $open = true;
        }
        if (!$open || trim($body) === '') return null;
        $d = new RitaDeduce($this->mem, $this->word, fn() => new RitaWorld($this->mem, new RitaTrace()));
        $c = $d->conclude(self::dialogCap($body));
        if ($c === null) return $this->dialogOut($session, 'deduce_none', (string)$this->dialogRules('deduce_none')[0]['say']);
        return $this->dialogOut($session, 'deduce_open', str_replace(['{v}', '{p}'], [$c['conclusion'], $c['premises']], (string)$this->dialogRules('deduce_say')[0]['say']));
    }

    /** «Поставь мне задачу», «задай мне вопрос»: задача с проверкой ответа (рабочая память quiz) и настоящий пробел знаний. */
    private function dialogPose(string $session, string $text): ?array
    {
        $teach = json_decode((string)($this->wmGet($session, 'teach') ?? ''), true);
        if (is_array($teach) && ($teach['mode'] ?? null) === 'quiz') return null;
        foreach ($this->dialogRules('pose_skip') as $r) if (self::dialogHit($r['pattern'], $text)) return null;
        foreach ($this->dialogRules('pose_task') as $r) if (self::dialogHit($r['pattern'], $text)) {
            $items = $this->dialogRules('pose_item');
            $k = (int)($this->wmGet($session, 'pose_n') ?? 0);
            $this->wmSet($session, 'pose_n', 'quiz', 0, (string)($k + 1));
            $it = $items[$k % count($items)];
            $this->wmSet($session, 'quiz', 'quiz', 0, (string)json_encode(['value' => (float)$it['key_name'], 'answer' => $it['key_name']]));
            return $this->dialogOut($session, 'pose_task', str_replace('{v}', (string)$it['say'], (string)$r['say']));
        }
        foreach ($this->dialogRules('pose_question') as $r) if (self::dialogHit($r['pattern'], $text)) {
            foreach ($this->mem->rows("SELECT lemma FROM rita_learn WHERE status IN ('new', 'useful', 'review') AND kind IN ('concept', 'word') AND lemma IS NOT NULL ORDER BY seen DESC LIMIT 10") as $w) {
                $lemma = (string)$w['lemma'];
                if (array_filter($this->word->analyze($lemma), fn($x) => ($x['kind'] ?? '') === 'name') !== []) continue;
                if ($lemma !== '' && $this->world->findByName($lemma, []) === null) return $this->dialogOut($session, 'pose_question', str_replace('{v}', $lemma, (string)$r['say']));
            }
            return $this->dialogOut($session, 'pose_question', (string)$this->dialogRules('pose_question_none')[0]['say']);
        }
        return null;
    }

    private function dialogFixed(string $session, string $text, string $kind): ?array
    {
        foreach ($this->dialogRules($kind) as $r) if (self::dialogHit($r['pattern'], $text)) {
            // Готовое «не знаю» (виды — данные research.seek.gate_seek: автор книги) — сначала поиск и модель (L-306m).
            if (($found = $this->seekGateText($kind, $text)) !== null) {
                $out = $this->dialogOut($session, 'seek_found', $found, 'question_wh');
                $out['seek'] = $this->lastSeek();
                return $out;
            }
            return $this->dialogOut($session, $kind, (string)$r['say']);
        }
        return null;
    }

    /** «Какая столица Австралии?»: город, который есть столица и часть этой страны. */
    private function dialogCapital(string $session, string $text): ?array
    {
        if (!str_contains($text, '?')) return null;
        foreach ($this->dialogRules('capital') as $r) {
            if (!self::dialogHit($r['pattern'], $text, $m)) continue;
            $word = self::dialogCap($m[1]);
            foreach ($this->word->analyze(mb_strtolower($m[1])) as $a) {
                $countries = $this->mem->rows("SELECT c.id FROM rita_concept c JOIN rita_relation r ON r.subj = c.id AND r.rel = 'is_a' AND r.obj = 'obj:country' WHERE c.head = ?", [(string)$a['lemma']]);
                foreach ($countries as $c) {
                    $city = $this->mem->value("SELECT k.head FROM rita_relation p JOIN rita_relation i ON i.subj = p.subj AND i.rel = 'is_a' AND i.obj = 'obj:capital' JOIN rita_concept k ON k.id = p.subj WHERE p.rel = 'part_of' AND p.obj = ?", [(string)$c['id']]);
                    if (is_string($city)) return $this->dialogOut($session, 'capital', str_replace(['{v}', '{c}'], [$word, self::dialogCap($city)], (string)$r['say']), 'question_wh');
                    return $this->dialogOut($session, 'capital_none', str_replace('{v}', $word, (string)$this->dialogRules('capital_none')[0]['say']), 'question_wh');
                }
            }
        }
        return null;
    }

    /**
     * Новое слово со слов человека: «Слово «флоп» означает …». Определение живёт в рабочей памяти разговора, а не
     * в картине мира: незнакомец не учит ядро (L-116). Спросили — повторить, просят применить — сказать честно.
     */
    private function dialogDefine(string $session, string $text): ?array
    {
        $words = json_decode((string)($this->wmGet($session, 'told_words') ?? ''), true) ?: [];
        foreach ($this->dialogRules('define') as $r) if (self::dialogHit($r['pattern'], $text, $m)) {
            $w = mb_strtolower($m[1]); $d = trim($m[2]);
            $words[$w] = $d;
            $this->wmSet($session, 'told_words', 'told', 0, (string)json_encode($words, JSON_UNESCAPED_UNICODE));
            return $this->dialogOut($session, 'define_told', str_replace(['{v}', '{d}'], [$w, $d], (string)$r['say']), 'statement');
        }
        if ($words === []) return null;
        foreach (['define_ask', 'define_use'] as $kind) foreach ($this->dialogRules($kind) as $r) if (self::dialogHit($r['pattern'], $text, $m)) {
            foreach (array_slice($m, 1) as $w) {
                $w = mb_strtolower((string)$w);
                if (isset($words[$w])) return $this->dialogOut($session, $kind, str_replace(['{v}', '{d}'], [$w, (string)$words[$w]], (string)$r['say']), 'question_wh');
            }
        }
        return null;
    }

    /** Речь после сборки: «какая Рита» — вопрос о ней самой, понятый как сцена; обрывок «картины мира о»; служебный адрес. */
    private function dialogClean(array $r, string $session = '', string $text = ''): array
    {
        $said = $text;   // $text ниже — текст пункта плана
        $r = $this->dialogDenied($this->dialogFits($r, $text, $session));
        foreach ($this->dialogRules('clean_tail') as $c) $r['reply'] = trim((string)preg_replace('~' . $c['pattern'] . '~u', '', (string)($r['reply'] ?? '')));
        if ($this->dialogBrief && preg_match('/^.+?[.!?](?=\s|$)/us', (string)$r['reply'], $b)) $r['reply'] = $b[0];
        // Дробь в ответе — и в десятичном виде; число ответа — опора для «из этого числа…».
        if (preg_match('~=\s*(-?\d+)/(\d+)\.?\s*$~u', (string)($r['reply'] ?? ''), $f) && (int)$f[2] > 1)
            $r['reply'] = rtrim((string)$r['reply'], '. ') . ' ' . $this->dialogRules('frac_about')[0]['say'] . ' ' . $this->comprehension()->numberText((int)$f[1] / (int)$f[2]) . '.';
        if ($session !== '' && preg_match('~=\s*(-?\d+(?:[.,]\d+)?)\b~u', (string)($r['reply'] ?? ''), $n) && str_contains((string)($r['query'] ?? ''), 'math'))
            $this->wmSet($session, 'last_num', 'math', 0, str_replace(',', '.', $n[1]));
        $say = (string)($this->dialogRules('misread')[0]['say'] ?? '');
        $self = (string)($this->dialogRules('misread')[0]['pattern'] ?? '');
        foreach ($r['plan'] ?? [] as $item) {
            $text = (string)($item['text'] ?? '');
            if ($text === '') continue;
            if (in_array($item['kind'], ['scene_unknown_prop', 'no_relation'], true) && self::dialogHit($self, $text)) $r['reply'] = str_replace($text, rtrim($say, '.'), (string)$r['reply']);
            if ($item['kind'] === 'why_known' && (preg_match('/\s\p{L}$/u', $text) || self::dialogHit($self, $text))) $r['reply'] = trim(str_replace([$text . '.', $text], '', (string)$r['reply']));
        }
        // Предложение рассказать подробнее — только после ответа, а не после «не знаю».
        foreach ($r['plan'] ?? [] as $item) if (($item['kind'] ?? '') === 'offer' && array_intersect(array_column($r['plan'], 'kind'), ['scene_unknown_prop', 'not_understood', 'no_relation']) !== [])
            $r['reply'] = trim(str_replace([(string)$item['text'] . '?', (string)$item['text']], '', (string)$r['reply']));
        if ($session !== '' && $this->dialogLive) {
            // Связность и отсутствие повторов — последним шагом, над готовым ответом (спецификация 71, ступень 2).
            $r = $this->dialogFocus($r, $said);
            $d = new RitaDiscourse($this->mem, $this->word);
            $prev = (string)$this->mem->value('SELECT reply FROM rita_episode WHERE session = ? ORDER BY turn DESC LIMIT 1 OFFSET 1', [$session]);
            $speech = new RitaSpeechPlan($this->mem);
            $smooth = $speech->smooth((string)($r['reply'] ?? ''), $speech->voice($said)['form']);
            $r['reply'] = $d->vary($d->vary($smooth, $prev, 'honest'), $prev, 'not_understood');
        }
        foreach ($this->dialogRules('leak') as $l) $r['reply'] = (string)preg_replace('~' . $l['pattern'] . '~u', (string)$l['say'], (string)($r['reply'] ?? ''));
        return $r;
    }

    /** Сказанное собеседником о своём: «мой любимый цвет — зелёный, а кодовое слово — лосось». Память — как и о нём (rita_personal). */
    private function dialogFacts(string $session, string $text): ?array
    {
        $person = 'person:' . $session;
        $key = fn(string $s): string => 'fact:' . implode(' ', array_map(fn($w) => mb_substr($w, 0, 5), preg_split('/\s+/u', trim(mb_strtolower($s))) ?: []));
        $known = [];
        foreach ($this->mem->rows("SELECT k, v FROM rita_personal WHERE person = ? AND k LIKE 'fact:%' ORDER BY turn", [$person]) as $r) $known[(string)$r['k']] = (string)$r['v'];
        $told = [];
        $tell = $this->dialogRules('fact_tell');
        // «А кодовое слово — лосось» — только рядом с «мой…»: иначе «дельфины — млекопитающие» стало бы фактом о человеке.
        $mine = self::dialogHit((string)$tell[0]['pattern'], $text);
        if ($mine && (new RitaConsent($this->mem))->level($session) !== 'none') foreach ($tell as $r) {
            if (preg_match_all('~' . $r['pattern'] . '~iu', $text, $ms, PREG_SET_ORDER) === false) continue;
            foreach ($ms as $m) {
                $k = trim(mb_strtolower($m[1])); $line = $k . ' — ' . $m[2];
                $this->mem->exec('REPLACE INTO rita_personal (person, k, v, turn) VALUES (?,?,?,?)', [$person, mb_substr($key($k), 0, 40), $line, (int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session])]);
                if (!in_array($line, $told, true)) $told[] = $line;
                $known[mb_substr($key($k), 0, 40)] = $line;
            }
        }
        foreach ($this->dialogRules('fact_all') as $r) if ($known !== [] && self::dialogHit($r['pattern'], $text)) return $this->dialogOut($session, 'fact_all', str_replace('{v}', implode('; ', $known), (string)$r['say']), 'question_wh');
        if ($told !== []) return $this->dialogOut($session, 'fact_told', str_replace('{v}', implode('; ', $told), (string)($this->dialogRules('person_told')[0]['say'])), 'statement');
        foreach ($this->dialogRules('fact_ask') as $r) if (self::dialogHit($r['pattern'], $text, $m) && isset($known[mb_substr($key($m[1]), 0, 40)])) return $this->dialogOut($session, 'fact_recall', self::dialogCap($known[mb_substr($key($m[1]), 0, 40)]) . '.', 'question_wh');
        return null;
    }

    /** Условие-рассказ: число меняется шаг за шагом (RitaMathSeq); «из этого числа» — с прошлого результата. */
    private function dialogSteps(string $session, string $text): ?array
    {
        if (!preg_match('/[\d\p{L}]/u', $text)) return null;
        $last = $this->wmGet($session, 'last_num');
        $r = $this->comprehension()->steps($text, $last !== null && $last !== '' ? (float)$last : null);
        if ($r === null) return null;
        $this->wmSet($session, 'last_num', 'math', 0, (string)$r['value']);
        $say = $r['say'] !== '' ? $r['say'] : (string)$this->dialogRules('math_say')[0]['say'];
        $reply = str_replace(['{s}', '{v}', '{p}'], [$say, $r['text'], implode('; ', $r['steps'])], (string)$this->dialogRules('math_tail')[0]['say']);
        return $this->dialogOut($session, 'math_steps', $reply, 'question_wh');
    }

    /** «Ближе всех к Солнцу Меркурий. Запомни.» — сказанное остаётся в журнале разговора, в картину мира не идёт (L-116). */
    private function dialogNote(string $session, string $text): ?array
    {
        foreach ($this->dialogRules('note_tell') as $r) if (self::dialogHit($r['pattern'], trim($text), $m)) {
            $this->dialogSaid = trim($m[1]);
            $this->toldStore($session, trim($m[1]));   // сказанное сразу становится знанием сеанса (fable-vsemogushchiy, А7)
            return $this->dialogOut($session, 'note_told', str_replace('{v}', trim($m[1]), (string)$r['say']), 'statement');
        }
        return null;
    }

    /** Ответа в картине мира нет: ищем в разговоре утверждение с теми же основами слов (не меньше двух). */
    private function dialogRecall(string $session, string $text): ?string
    {
        if ($session === '') return null;
        $stems = function (string $s): array {
            $out = [];
            foreach (preg_split('/[^\p{L}]+/u', mb_strtolower($s), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $w) if (mb_strlen($w) >= 4) $out[mb_substr($w, 0, 4)] = true;
            return $out;
        };
        $q = $stems($text); $best = null; $score = 1;
        foreach ($this->mem->rows('SELECT input FROM rita_episode WHERE session = ? AND turn <= ? ORDER BY turn DESC LIMIT 60', [$session, $this->dialogHistoryTurn ?? 0]) as $e) {
            $s = (string)$e['input'];
            if (str_contains($s, '?')) continue;
            $n = count(array_intersect_key($q, $stems($s)));
            if ($n > $score) { $score = $n; $best = $s; }
        }
        return $best === null ? null : str_replace('{v}', $best, (string)$this->dialogRules('note_said')[0]['say']);
    }

    /** Сказанное в этой реплике — в разговорную память. */
    private function dialogRemember(string $session): void
    {
        if ($this->replySense === null) return;
        $tg = new RitaTalkGraph($this->mem);
        $g = json_decode((string)($this->wmGet($session, 'talk_graph') ?? ''), true) ?: ['facts' => []];
        $changed = false;
        foreach ($this->replySense['acts'] as $a) {
            if ($a['kind'] === 'tell' && $a['cond']) { $g = $tg->addRule($a['text'], (string)$this->dialogRules('rule_parse')[0]['pattern'], $g); $changed = true; continue; }
            if ($a['kind'] !== 'tell') { if ($a['topic'] !== null && $a['kind'] === 'ask' && !in_array(mb_strtolower((string)$a['topic']), array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'rsense.pronoun' AND version = 1"), 'key_name'), true)) { $g['last'] = mb_strtolower((string)$a['topic']); $changed = true; } continue; }
            $g = $tg->tell($a, $this->sentence->understand((new RitaPerceive())->units($a['text'])), $g);
            $changed = true;
        }
        if ($changed) $this->wmSet($session, 'talk_graph', 'talk', 0, (string)json_encode($g, JSON_UNESCAPED_UNICODE));
        $this->talkGraph = $g;
    }

    /** Правило человека: запомнить в живом разговоре и применить к новому случаю. */
    private function dialogRule(string $session, string $text): ?array
    {
        if (!$this->dialogLive || $this->talkGraph === null) return null;
        $a = $this->dialogMain();
        if ($a === null) return null;
        $rules = $this->talkGraph['rules'] ?? [];
        if ($a['kind'] === 'tell' && $a['cond'] && $rules !== [] && count($this->replySense['acts']) === 1) {
            $r = $rules[count($rules) - 1];
            return $this->dialogOut($session, 'rule_told', str_replace(['{i}', '{t}'], [$this->dialogTheir($r['if']), $this->dialogTheir($r['then'])], (string)$this->dialogRules('rule_told')[0]['say']), 'statement');
        }
        if ($rules === [] || $a['cond']) return null;
        $words = json_decode((string)($this->wmGet($session, 'told_words') ?? ''), true) ?: [];
        $hit = (new RitaTalkGraph($this->mem))->apply($text, $this->talkGraph, $words) ?? $this->dialogRuleByKind($text, $rules);
        if ($hit === null) return null;
        $kind = isset($hit['full']) && !$hit['full'] ? 'rule_kind' : ($hit['via'] !== null ? 'rule_via' : 'rule_use');
        // {V} — то же, что {v}, с заглавной: в начале фразы шаблона.
        $say = str_replace(['{V}', '{v}', '{i}', '{t}'], [self::dialogCap((string)$hit['via']), (string)$hit['via'], $this->dialogTheir((string)$hit['rule']['if']), $this->dialogTheir((string)$hit['rule']['then'])], (string)$this->dialogRules($kind)[0]['say']);
        return $this->dialogOut($session, $kind, $say, 'question_wh');
    }

    /**
     * Правило из разговора на новом случае (П-82, E-78): понятие вопроса — вид понятия из условия правила по картине мира
     * («если металл нагреть…» → медь — металл). → ['rule', 'via' => «медь — металл»] или null.
     */
    private function dialogRuleByKind(string $text, array $rules): ?array
    {
        $concepts = function (string $s): array {
            $out = [];
            foreach ($this->sentence->understand((new RitaPerceive())->units($s))['nps'] ?? [] as $n) {
                $c = $n['concept'] ?? null;
                // Слово без значения в словаре — понятие картины мира того же имени, как при связывании в цикле.
                if (is_string($c) && str_starts_with($c, 'lex:')) $c = $this->world->findByName((string)($n['head'] ?? ''), []);
                if (is_string($c) && preg_match('/^obj:/', $c)) $out[$c] = (string)($n['head'] ?? '');
            }
            return $out;
        };
        $asked = $concepts($text);
        if ($asked === []) return null;
        foreach (array_reverse($rules) as $r) {
            $need = $concepts((string)$r['if']);
            foreach ($asked as $q => $head) {
                $met = array_values(array_filter(array_keys($need), fn($c) => $c !== $q && $this->world->isa($q, $c)));
                if ($met === []) continue;
                // Самый частный из названных родов: «материал металл» → алюминий — металл.
                usort($met, fn($a, $b) => $this->world->isa($a, $b) ? -1 : ($this->world->isa($b, $a) ? 1 : 0));
                $via = $this->speak->phrase($q, 'nom') . ' — ' . $this->speak->phrase($met[0], 'nom');
                // Условие правила целиком — роды, и все выполнены: правило применяется; иначе (признак, действие, род не
                // подтверждён) — ответ сохраняет условие, не обобщая сверх сказанного.
                $rest = array_diff(RitaTalkGraph::stems((string)$r['if']), array_map(fn($w) => mb_substr(mb_strtolower($w), 0, 4), array_values($need)));
                $full = count($met) === count($need) && $rest === [];
                // Применённое правило говорит о понятии вопроса: местоимение-подлежащее — в его роде («волк… он ест мясо»,
                // а не «оно» от слова «животное», П-151).
                if ($full && ($g = $this->genderOfConcept($q)) !== null) {
                    $pron = array_column($this->dialogRules('pronoun'), 'say', 'key_name');
                    $all = array_map('mb_strtolower', $pron);
                    $first = mb_strtolower((string)strtok((string)$r['then'], ' '));
                    if (in_array($first, $all, true) && isset($pron[$g])) $r['then'] = mb_strtolower($pron[$g]) . mb_substr((string)$r['then'], mb_strlen($first));
                }
                return ['rule' => $r, 'via' => $via, 'full' => $full];
            }
        }
        return null;
    }

    /** Совет: просьба о нём + ситуация из реплики или недавно сказанного → действие с причиной (правила rita_chat_rule). */
    private function dialogAdvice(string $session, string $text): ?array
    {
        if (!$this->dialogLive || !self::dialogHit((string)$this->dialogRules('advice_ask')[0]['pattern'], $text)) return null;
        $recent = implode(' ', array_map(fn($f) => (string)$f['clause'], array_slice($this->talkGraph['facts'] ?? [], -3)));
        foreach ($this->dialogRules('advice') as $r) if (self::dialogHit($r['pattern'], $text . ' ' . $recent)) return $this->dialogOut($session, 'advice', (string)$r['say'], 'question_wh');
        return $this->dialogOut($session, 'advice_ask', (string)$this->dialogRules('advice_more')[0]['say'], 'question_wh');
    }

    /** Вопрос о сказанном: да или нет по глаголу, иначе ближайшее сказанное о теме. */
    private function dialogTalk(string $session): ?array
    {
        $a = $this->dialogMain();
        $g = $this->talkGraph;
        if ($a === null || $g === null || $a['kind'] !== 'ask' || in_array($a['form'], ['def', 'number'], true)) return null;
        // Условия с вопросом в одной реплике и условия в сеансе — дело вывода, а не разговорной памяти.
        if (count($this->replySense['acts']) > 1 || (new RitaDeduce($this->mem, $this->word, fn() => new RitaWorld($this->mem, new RitaTrace())))->context($session) !== []) return null;
        $tg = new RitaTalkGraph($this->mem);
        $sit = $this->sentence->understand((new RitaPerceive())->units((string)$a['text']));
        $axis = $tg->askedAxis($sit);
        // «Какого цвета был мой кот?»: тема — не слово свойства, а предмет; ищем сказанное о нём и признак этой оси.
        $subject = null;
        foreach ($sit['nps'] as $n) { $h = mb_strtolower((string)($n['head'] ?? '')); if ($tg->about($h, $g) !== []) { $subject = $h; break; } }
        $facts = $tg->about($subject ?? $tg->topic($a, $g), $g);
        if ($facts === []) return null;
        if ($axis !== null) foreach ($facts as $f) {
            $p = $tg->propOf($this->word, (string)$f['clause'], $axis);
            if ($p !== null) return $this->dialogOut($session, 'talk_prop', str_replace('{v}', self::dialogCap($p), (string)$this->dialogRules('talk_prop')[0]['say']), 'question_wh');
        }
        $say = fn(string $k, string $v) => str_replace('{v}', $v, (string)$this->dialogRules($k)[0]['say']);
        // Глаголы умения не различают вопросы: сравниваются смысловые («летать», а не «уметь»).
        $can = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'rsense.can_verb' AND version = 1"), 'key_name');
        if ($a['form'] === 'yesno') foreach ($facts as $f) if (array_intersect(array_diff((array)($f['verbs'] ?? []), $can), array_diff((array)$a['verbs'], $can)) !== [])
            return $this->dialogOut($session, 'talk_yesno', $say($f['neg'] ? 'talk_no' : 'talk_yes', $this->dialogTheir($f['clause'])), 'question_yesno');
        // О чужом мире спрашивает мир; о своём («мой кот», «помнишь») и по ссылке — разговорная память.
        if (!self::dialogHit((string)$this->dialogRules('talk_mine')[0]['pattern'], (string)$a['text']) && !$a['ref']) return null;
        if (in_array((string)$a['verb'], array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'rsense.can_verb' AND version = 1"), 'key_name'), true)) return null;
        $n = $tg->nearest($a, $g);
        return $n === null ? null : $this->dialogOut($session, 'talk_said', $say('talk_said', $this->dialogTheir($n['clause'])), 'question_wh');
    }

    /** Чужие слова своими устами: «мой кот» → «твой кот», первая буква — по месту в предложении. */
    private function dialogTheir(string $clause): string
    {
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'rsense.swap' AND version = 1") as $r)
            $clause = (string)preg_replace('/(?<!\p{L})' . preg_quote((string)$r['key_name'], '/') . '(?!\p{L})/iu', (string)$r['dir'], $clause);
        return mb_strtolower(mb_substr($clause, 0, 1)) . mb_substr($clause, 1);
    }

    /** Выбор из двух названных: «Какая гора выше: Эльбрус или Казбек?» — по величинам rita_measure; ответ собран из чисел. */
    private function dialogChoice(string $session, string $text): ?array
    {
        $a = $this->dialogMain();
        if ($a === null || $a['kind'] !== 'ask' || !in_array($a['form'], ['choice', 'compare'], true)) return null;
        if (!self::dialogHit((string)$this->dialogRules('choice_pair')[0]['pattern'], (string)$a['text'], $m)) return null;
        $more = null; $low = mb_strtolower((string)$a['text']);
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'rsense.more' AND version = 1 ORDER BY n") as $r)
            if (preg_match('/(?<!\p{L})' . preg_quote((string)$r['key_name'], '/') . '(?!\p{L})/u', $low)) { $more = $r; break; }
        if ($more === null) return null;
        [$param, $dir] = explode('|', (string)$more['dir']);
        $x = preg_split('/\s+/u', trim($m[1])) ?: []; $y = preg_split('/\s+/u', trim($m[2])) ?: [];
        // Одна мера у обоих: «килограмм ваты или килограмм железа».
        if (count($x) === 2 && count($y) === 2 && mb_strtolower($x[0]) === mb_strtolower($y[0]))
            return $this->dialogOut($session, 'choice_same', str_replace('{u}', mb_strtolower($x[0]), (string)$this->dialogRules('choice_same')[0]['say']), 'question_wh');
        $find = function (string $name) use ($param): ?array {
            // Подпись величины — с большой буквы у имени: LIKE базы не складывает регистр кириллицы.
            $stem = mb_substr($name, 0, max(4, mb_strlen($name) - 2));
            return $this->mem->rows('SELECT title_ru, num, den, unit FROM rita_measure WHERE title_ru LIKE ? AND title_ru LIKE ? LIMIT 1', ['%' . $stem . '%', '%' . mb_substr($param, 0, 5) . '%'])[0] ?? null;
        };
        $u = $find((string)end($x)); $v = $find((string)end($y));
        // Известно одно из двух: сказать, что знаю, и чего нет, а не рассказывать про одно как про ответ.
        if (($u === null) !== ($v === null)) {
            $k = $u ?? $v;
            return $this->dialogOut($session, 'choice_half', str_replace(['{t}', '{x}', '{o}'], [self::dialogCap((string)$k['title_ru']), $this->comprehension()->numberText((float)$k['num'] / max(1, (float)$k['den'])) . ' ' . $k['unit'], (string)($u === null ? $x : $y)[count($u === null ? $x : $y) - 1]], (string)$this->dialogRules('choice_half')[0]['say']), 'question_wh');
        }
        if ($u === null || $v === null || (string)$u['unit'] !== (string)$v['unit']) return null;
        $nu = (float)$u['num'] / max(1, (float)$u['den']); $nv = (float)$v['num'] / max(1, (float)$v['den']);
        $first = ($nu >= $nv) === ((int)$dir > 0);
        $say = str_replace(['{m}', '{a}', '{x}', '{y}'], [self::dialogCap((string)$more['key_name']), self::dialogCap((string)($first ? $x : $y)[count($first ? $x : $y) - 1]),
            $this->comprehension()->numberText($first ? $nu : $nv) . ' ' . $u['unit'], $this->comprehension()->numberText($first ? $nv : $nu) . ' ' . $v['unit']], (string)$this->dialogRules('choice_win')[0]['say']);
        return $this->dialogOut($session, 'choice_win', $say, 'question_wh');
    }

    /** Рассказ о своём или отрицание: подтвердить понятое, а не искать в мире случайный факт о слове из реплики. */
    private function dialogAck(string $session, string $text): ?array
    {
        $a = $this->dialogMain();
        if ($a === null || $a['kind'] !== 'tell' || count($this->replySense['acts']) !== 1) return null;
        if (!self::dialogHit((string)$this->dialogRules('talk_mine')[0]['pattern'], $text)) return null;
        $last = end($this->talkGraph['facts']);
        if (!is_array($last) || $a['text'] === '' ) return null;
        return $this->dialogOut($session, 'talk_ack', str_replace('{v}', $this->dialogTheir((string)$last['clause']), (string)$this->dialogRules('talk_ack')[0]['say']), 'statement');
    }

    /** «Страус не летает. Что он умеет?»: сказанное «не» вычёркивает умение из перечня картины мира. */
    private function dialogDenied(array $r): array
    {
        $a = $this->dialogMain(); $g = $this->talkGraph;
        if ($a === null || $g === null || $a['kind'] !== 'ask') return $r;
        $tg = new RitaTalkGraph($this->mem);
        foreach ($tg->about($tg->topic($a, $g), $g) as $f) {
            if (!$f['neg'] || $f['verb'] === null) continue;
            $v = preg_quote((string)$f['verb'], '/');
            $reply = (string)$r['reply'];
            $reply = (string)preg_replace('/(?<=\p{L}),\s*' . $v . '(?!\p{L})/u', '', $reply);
            $reply = (string)preg_replace('/(?<!\p{L})' . $v . ',\s*/u', '', $reply);
            $reply = (string)preg_replace('/\s+' . $this->dialogRules('list_and')[0]['key_name'] . '\s+' . $v . '(?!\p{L})/u', '', $reply);
            $r['reply'] = $reply;
        }
        return $r;
    }

    /** Вопрос о самом разговоре: что спросил, что ответила, почему не то. Источник — журнал разговора rita_episode. */
    private function dialogHistory(string $session, string $text): ?array
    {
        if ($this->verdict($text) !== null && ($this->wmGet($session, 'last_solution') ?? '') !== '') return null;
        $last = $this->mem->rows('SELECT input, reply FROM rita_episode WHERE session = ? ORDER BY turn DESC LIMIT 1', [$session])[0] ?? null;
        if ($last === null) return null;
        $first = (string)$this->mem->value('SELECT input FROM rita_episode WHERE session = ? ORDER BY turn LIMIT 1', [$session]);
        // Цитата — то, что человек видел: журнал хранит ответ до чистки служебных хвостов.
        $short = function (string $s): string {
            foreach ($this->dialogRules('clean_tail') as $c) $s = trim((string)preg_replace('~' . $c['pattern'] . '~u', '', $s));
            return mb_strlen($s) > 140 ? mb_substr($s, 0, 140) . '…' : $s;
        };
        // Два раза подряд о разговоре — не цитировать себя снова: сказать, что застряла (L-143).
        $lastReal = (string)($this->mem->value("SELECT reply FROM rita_episode WHERE session = ? AND query NOT LIKE 'hist_%' ORDER BY turn DESC LIMIT 1", [$session]) ?? $last['reply']);
        if (($this->dialogMain()['kind'] ?? '') === 'meta' && (string)$this->mem->value('SELECT query FROM rita_episode WHERE session = ? ORDER BY turn DESC LIMIT 1', [$session]) === 'hist_meta')
            return $this->dialogOut($session, 'hist_stuck', (string)$this->dialogRules('hist_stuck')[0]['say'], 'question_wh');
        foreach (['hist_first' => $first, 'hist_reply' => (string)$last['reply'], 'hist_said' => (string)$last['input'], 'hist_meta' => $lastReal] as $kind => $v)
            foreach ($this->dialogRules($kind) as $r) if (($kind === 'hist_meta' ? ($this->dialogMain()['kind'] ?? '') === 'meta' : self::dialogHit($r['pattern'], $text))) return $this->dialogOut($session, $kind, str_replace('{v}', $short($v), (string)$r['say']), 'question_wh');
        return null;
    }

    /** «Если сегодня среда, какой день будет завтра?»: счёт по кругу дней недели. */
    private function dialogWeekday(string $session, string $text): ?array
    {
        $days = array_column($this->dialogRules('weekday'), 'key_name');
        foreach ($this->dialogRules('weekday_ask') as $r) {
            if (!self::dialogHit($r['pattern'], $text, $m)) continue;
            $at = array_search(mb_strtolower($m[1]), $days, true);
            if ($at === false) return null;
            foreach (array_reverse($this->dialogRules('weekday_shift')) as $s) if (self::dialogHit($s['pattern'], $text, $n))
                return $this->dialogOut($session, 'weekday', str_replace('{v}', $days[($at + (int)($s['key_name'] === 'n' ? $n[1] : $s['key_name'])) % 7], (string)$r['say']), 'question_wh');
        }
        return null;
    }

    /** «Есть ли у кошки хвост?»: часть понятия и его родов, а не глагол «есть» (питаться). */
    private function dialogHas(string $session, string $text): ?array
    {
        foreach ($this->dialogRules('has_ask') as $r) {
            if (!self::dialogHit($r['pattern'], $text, $m)) continue;
            $w = array_values(array_filter(array_slice($m, 1), 'strlen'));
            if (count($w) < 2) continue;
            foreach ($this->word->analyze(mb_strtolower($w[0])) as $a) {
                $c = $this->world->findByName((string)$a['lemma'], []);
                if ($c === null) continue;
                foreach ($this->world->relations($c, 'has_part', true) as $rel) {
                    $head = (string)($this->world->concept((string)$rel['obj'])['head'] ?? '');
                    foreach ($this->word->analyze(mb_strtolower($w[1])) as $b) if ((string)$b['lemma'] === $head)
                        return $this->dialogOut($session, 'has_yes', str_replace(['{a}', '{b}'], [mb_strtolower($w[0]), mb_strtolower($w[1])], (string)$r['say']), 'question_yesno');
                }
                return $this->dialogOut($session, 'has_unknown', $this->dialogRecall($session, $text) ?? (string)$this->dialogRules('honest')[0]['say'], 'question_yesno');
            }
        }
        return null;
    }

    /** Главное намерение текущей реплики. */
    private function dialogMain(): ?array
    {
        $s = $this->replySense;
        return $s === null ? null : ($s['acts'][$s['main']] ?? null);
    }

    /** Определение, догадка и незнание сцены — ответ только на вопрос о значении; иначе один честный ответ. */
    private function dialogFits(array $r, string $text, string $session = ''): array
    {
        // Вид вопроса из смыслового разбора решает, годится ли определение: на «сколько», «почему», «что тяжелее» — нет.
        $main = $this->dialogMain();
        if ($main === null || $main['kind'] !== 'ask') return $r;
        $strict = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'rsense.strict' AND version = 1"), 'key_name');
        if (!in_array($main['form'], $strict, true)) return $r;
        $off = ['guess', 'define_genus', 'essence', 'can', 'offer', 'scene_unknown_prop', 'scene_unknown_at', 'not_understood', 'not_parsed'];
        $plan = array_column((array)($r['plan'] ?? []), 'kind');
        if ($plan === [] || array_diff($plan, $off) !== []) return $r;
        $r['reply'] = $this->dialogRecall($session, $text) ?? (string)$this->dialogRules('honest')[0]['say'];
        $r['plan'] = [['kind' => 'not_understood', 'text' => $r['reply']]];
        return $r;
    }

    /**
     * Старые обработчики под разбором (живой разговор): ответ собирается по главному намерению. Прощание — только когда
     * человек прощается, а не при слове «пока» внутри фразы; побочные реплики и «не знаю почему» не перебивают настоящий ответ;
     * разобранный по шагам вопрос без плана не отдаётся эхом.
     */
    private function dialogFocus(array $r, string $text): array
    {
        $s = $this->replySense;
        if ($s === null) return $r;
        $kinds = array_column((array)($r['plan'] ?? []), 'kind');
        $drop = [];
        $greets = array_filter($s['acts'], fn($a) => $a['kind'] === 'react') !== [] || self::dialogHit((string)$this->dialogRules('ritual_start')[0]['pattern'], trim($text));
        foreach ((array)($r['plan'] ?? []) as $item) {
            $k = (string)$item['kind'];
            $others = array_diff($kinds, [$k, 'ritual', 'offer', 'word_known', 'why_unknown', 'not_understood']) !== [];
            if ($k === 'ritual' && !$greets) $drop[] = $item;
            if (in_array($k, ['word_known', 'why_unknown'], true) && $others) $drop[] = $item;
            if ($k === 'word_known' && !$others) { $r['reply'] = (string)$this->dialogRules('honest')[0]['say']; return $r; }
        }
        foreach ($drop as $item) $r['reply'] = trim(str_replace([(string)$item['text'] . '.', (string)$item['text'] . '!', (string)$item['text']], '', (string)$r['reply']));
        if (str_contains((string)($r['query'] ?? ''), 'plan') && self::dialogHit((string)$this->dialogRules('plan_echo')[0]['pattern'], (string)$r['reply'])) $r['reply'] = (string)$this->dialogRules('honest')[0]['say'];
        $r['reply'] = trim((string)preg_replace('/\s{2,}/u', ' ', (string)$r['reply']));
        return $r;
    }

    /** Реплика не рассказ: просьба или обращение к Рите — «интересно, не знала» к ней не подходит. */
    private function dialogNotTold(string $text): bool
    {
        $s = (new RitaReplySense($this->mem, $this->sentence))->read($text);
        $a = $s['acts'][$s['main']] ?? null;
        return $a !== null && ($a['kind'] !== 'tell' || $a['you']);
    }

    /** Что утверждение может сказать рядом с вопросом: приветствие, «запомнила», поправка опечатки, сочувствие. */
    private static function dialogAside(string $kind): bool
    {
        return preg_match('/^(ritual|learned|understood|derived|corrected|known_lead|name_|support|math|compute)/', $kind) === 1;
    }

    /** Части реплики: отговорка и живая реакция уступают настоящему ответу другой части. */
    private static function dropFiller(array $texts, array $plan): array
    {
        // Догадка «Похоже, ты спрашиваешь о…» уходит вместе со своим определением; настоящее определение остаётся.
        $filler = ['not_understood', 'learned_ok', 'ack'];
        $keep = []; $guessed = false;
        foreach ($plan as $i => $p) {
            if ($p['kind'] === 'guess') { $guessed = true; continue; }
            if ($guessed && in_array($p['kind'], ['define_genus', 'essence', 'offer'], true)) continue;
            $guessed = false;
            if (!in_array($p['kind'], $filler, true)) $keep[] = $i;
        }
        if ($keep === [] || count($keep) === count($plan)) return [$texts, $plan];
        return [array_values(array_intersect_key($texts, array_flip($keep))), array_values(array_intersect_key($plan, array_flip($keep)))];
    }
}
