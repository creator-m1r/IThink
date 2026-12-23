<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: Рабочая память разговора: что сказано, о ком, оценка человека, причины.
 * Методы класса RitaThink, вынесенные по смыслу (D-297r); свойства и конструктор — в RitaThink.php.
 */
trait RitaThinkMemory
{
    private function aboutPerson(string $session, string $text): ?array
    {
        if (mb_strlen($text) > 120) return null;
        $sit = $this->sentence->understand((new RitaPerceive())->units($text));
        if ($sit['qword'] === null) return null;
        $verbs = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'person.ask_verb' AND version = 1"), 'key_name');
        if (!in_array((string)$sit['verb'], $verbs, true)) return null;
        $me = array_filter($sit['nps'], fn($n) => ($n['concept'] ?? null) === 'ptr:speaker' && in_array((string)($n['prep'] ?? ''), ['о', 'об', 'обо', 'про'], true));
        if ($me === []) return null;
        $map = (new RitaPersonMap($this->mem, $this->world))->reflect($session);
        $say = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'person.say' AND version = 1"), 'dir', 'key_name');
        $facts = [];
        foreach ((array)($map['who'] ?? []) as $k => $v) if (isset($say['who.' . $k])) $facts[] = str_replace('{v}', (string)$v, $say['who.' . $k]);
        foreach ($this->dialogPersonFacts('person:' . $session) as $line) $facts[] = $line;
        $tasks = array_keys((array)($map['needs']['tasks'] ?? []));
        if ($tasks !== [] && isset($say['tasks'])) $facts[] = str_replace('{v}', implode(', ', array_slice($tasks, 0, 3)), $say['tasks']);
        $topics = array_column(array_slice((array)($map['topics'] ?? []), 0, 4), 'name');
        if ($topics !== [] && isset($say['topics'])) $facts[] = str_replace('{v}', implode(', ', $topics), $say['topics']);
        if (($map['times']['turns'] ?? 0) > 0 && isset($say['turns'])) $facts[] = str_replace('{v}', (string)$map['times']['turns'], $say['turns']);
        $kind = $facts === [] ? 'person_none' : 'person_know';
        $reply = (new RitaSpeak($this->word, $this->world, $this->branch, $this->mem, new RitaTrace()))->realize($kind, ['kind' => $kind, 'roles' => [], 'values' => ['facts' => implode('; ', $facts)]], []);
        $reply = preg_match('/[.!?…]$/u', $reply) ? $reply : $reply . '.';
        $turn = (int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]);
        $this->board?->conclude('person', ['facts' => $facts]);
        return ['reply' => $reply, 'act' => 'question_wh', 'competence' => 'talk.answer', 'query' => $kind, 'move' => 'answer', 'claims' => [], 'plan' => [['kind' => $kind, 'text' => $reply]],
            'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'person', 'depth' => 'normal', 'imagine' => null, 'person' => $map];
    }

    /** Смысловые леммы текста: предметы, признаки, действия, обстоятельства — без вопросительных и служебных. */
    private function contentLemmas(string $text): array
    {
        $out = [];
        foreach (preg_split('/(?<=[.!?])\s+/u', trim($text)) ?: [] as $s) foreach ($this->sentence->understand((new RitaPerceive())->units($s))['readings'] as $r)
            if (in_array($r['pos'] ?? '', ['NOUN', 'ADJ', 'VERB', 'ADV'], true) && ($r['class'] ?? '') !== 'question' && $r['lemma'] !== null && !in_array($r['lemma'], ['быть', 'потому', 'поэтому'], true)) $out[(string)$r['lemma']] = true;
        return array_keys($out);
    }

    /**
     * Память причин из разговора. Утверждение со связью причины или следствия (RitaComprehend::discourse) — объяснение
     * человека: следствие и причина запоминаются в листе разбора (вывод cause) на всё время переписки. Вопрос «почему …?»,
     * все смысловые леммы которого есть в запомненном следствии, получает ответ его же причиной — с пометкой, что это из
     * разговора.
     */
    private function causeMemory(string $session, string $text): ?array
    {
        if (mb_strlen($text) > 400 || preg_match('/\d/u', $text)) return null;
        $say = function (string $kind, array $values) use ($session): array {
            $reply = (new RitaSpeak($this->word, $this->world, $this->branch, $this->mem, new RitaTrace()))->realize($kind, ['kind' => $kind, 'roles' => [], 'values' => $values], []);
            $reply = preg_match('/[.!?…]$/u', $reply) ? $reply : $reply . '.';
            $turn = (int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]);
            return ['reply' => $reply, 'act' => $kind === 'cause_recall' ? 'question_wh' : 'statement', 'competence' => 'talk.answer', 'query' => $kind, 'move' => 'answer', 'claims' => [],
                'plan' => [['kind' => $kind, 'text' => $reply]], 'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '',
                'parts' => 1, 'input_kind' => 'cause', 'depth' => 'normal', 'imagine' => null];
        };
        $clean = fn(string $p) => trim((string)preg_replace('/^(потому что|так как|поэтому|так что|значит|ведь)\s+/iu', '', rtrim(trim($p), '.!')));
        if (!str_contains($text, '?')) {
            $d = $this->comprehension()->discourse($text);
            $told = [];
            foreach ($d['links'] ?? [] as $l) {
                if ($l['rel'] === 'cause') $told[] = ['effect' => $clean($d['parts'][$l['to']]), 'cause' => $clean($d['parts'][$l['from']])];
                elseif ($l['rel'] === 'effect') $told[] = ['effect' => $clean($d['parts'][$l['from']]), 'cause' => $clean($d['parts'][$l['to']])];
            }
            if ($told === []) return null;
            foreach ($told as $t) $this->board?->conclude('cause', $t + ['lemmas' => $this->contentLemmas($t['effect'])], $text);
            $first = $told[0];
            return $say('cause_learned', ['effect' => mb_strtolower(mb_substr($first['effect'], 0, 1)) . mb_substr($first['effect'], 1), 'cause' => mb_strtolower(mb_substr($first['cause'], 0, 1)) . mb_substr($first['cause'], 1)]);
        }
        $sit = $this->sentence->understand((new RitaPerceive())->units($text));
        if (($sit['qword'] ?? null) !== 'q:why') return null;
        $q = $this->contentLemmas($text);
        if (count($q) < 1) return null;
        $mem = RitaBoard::history($this->mem, $session, 'cause', 50);
        // Причины, сказанные в этой же реплике, ещё не в базе — берутся из листа.
        foreach ($mem as $h) {
            $eff = (array)($h['body']['lemmas'] ?? []);
            if ($eff !== [] && array_diff($q, $eff) === []) return $say('cause_recall', ['cause' => mb_strtolower(mb_substr((string)$h['body']['cause'], 0, 1)) . mb_substr((string)$h['body']['cause'], 1)]);
        }
        return null;
    }

    /** Оценка человеком: короткая реплика со словом оценки (rita_order comprehend.verdict) → wrong | right | null. */
    private function verdict(string $text): ?string
    {
        $words = preg_split('/[^\p{L}]+/u', str_replace('ё', 'е', mb_strtolower($text)), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if ($words === [] || count($words) > 5) return null;
        // Вопрос с содержанием («Верно ли, что 2 + 2 = 5?») — не отзыв о решении; одно слово с вопросом («Верно?») — отзыв.
        if (str_contains($text, '?') && count($words) > 1) return null;
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'comprehend.verdict' AND version = 1 ORDER BY n") as $r) {
            $k = preg_split('/\s+/u', (string)$r['key_name']);
            foreach ($words as $i => $w) if (array_slice($words, $i, count($k)) === $k) {
                // «не верно», «не правильно» — отрицание оценки.
                $neg = ($words[$i - 1] ?? '') === 'не';
                return $neg ? ($r['dir'] === 'right' ? 'wrong' : 'right') : (string)$r['dir'];
            }
        }
        return null;
    }

    /** Что уже рассказано о теме в этом разговоре (виды утверждений и факты). */
    private function told(string $session, ?string $topic): array
    {
        if ($topic === null) return [];
        return json_decode((string)($this->wmGet($session, 'told:' . $topic) ?? '[]'), true) ?: [];
    }

    private function topicOf(array $claims): ?string
    {
        foreach ($claims as $c) {
            $t = $c['roles']['theme'] ?? null;
            if (is_string($t) && $t !== self::SELF && !str_starts_with($t, 'person:')) return $t;
        }
        return null;
    }

    private function wmGet(string $session, string $id): ?string
    {
        $v = $this->mem->value('SELECT body FROM rita_wm WHERE session = ? AND id = ?', [$session, $id]);
        return $v === null ? null : (string)$v;
    }

    private function wmSet(string $session, string $id, string $kind, int $turn, string $body): void
    {
        $this->mem->exec('REPLACE INTO rita_wm (session, id, kind, turn, body, ring, expires) VALUES (?,?,?,?,?,?,?)',
            [$session, $id, $kind, $turn, $body, 0, 'session']);
    }
}
