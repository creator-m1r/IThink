<?php
declare(strict_types=1);

/**
 * Часть цикла мышления (RitaThink): разговор по базе знаний из прочитанного (П-315, D-394p; Rita/docs/78-KNOWLEDGE-SORT.md).
 * Вопрос, в котором названа сущность базы знаний (лицо, идея, место из прочитанного), отвечается из разложенного знания:
 * кто это (карточка), как пришёл к открытию (путь), что гласит идея, кто автор, годы и место, что раньше.
 *
 * Шлюз берёт вопрос, только если названа сущность базы и подошло правило вопроса; иначе реплику решают прежние ходы.
 * Ступень early — до слоя смысла текста (карточка, путь, суть: их он не умеет), late — после него (годы, место,
 * открытие: запасной ответ, когда текст уже не предмет разговора). Правила вопросов — rita_know_ask, слова речи —
 * rita_mind_say know.*, числа — rita_order know.talk. Слой выключается признаком guard:know_talk.
 */
trait RitaThinkKnow
{
    private ?array $knowT = null;

    /** После раскладки прочитанного: сверка источников и вывод нового (RitaKnowInfer, D-395p). */
    private function knowInfer(): void
    {
        try { (new RitaKnowInfer($this->mem))->run(); } catch (Throwable) { }
    }

    /** Имена сущностей базы и правила вопросов — один раз на поколение данных. */
    private function knowRules(): array
    {
        $gen = $this->mem->tableGen('rita_know_name') . '/' . $this->mem->tableGen('rita_order') . '/' . $this->mem->tableGen('rita_know_entity');
        if (($this->knowT['gen'] ?? null) === $gen) return $this->knowT;
        $t = ['gen' => $gen, 'names' => [], 'ask' => [], 'ptr' => [], 'talk' => [], 'on' => false];
        try {
            foreach ($this->mem->rows("SELECT tbl, key_name, dir FROM rita_order WHERE version = 1 AND tbl IN ('know.ptr', 'know.talk', 'guard') AND (tbl <> 'guard' OR key_name = 'know_talk')") as $r) {
                if ($r['tbl'] === 'guard') $t['on'] = $r['dir'] === 'on'; else $t[substr((string)$r['tbl'], 5)][(string)$r['key_name']] = (string)$r['dir'];
            }
            if ($t['on']) {
                foreach ($this->mem->rows("SELECT n.name, n.entity, e.kind FROM rita_know_name n JOIN rita_know_entity e ON e.id = n.entity WHERE e.scope = 'named' AND n.part IN ('name', 'part', 'form') ORDER BY LENGTH(n.name) DESC, n.entity") as $r)
                    $t['names'][] = ['words' => explode(' ', (string)$r['name']), 'entity' => (string)$r['entity'], 'kind' => (string)$r['kind']];
                foreach ($this->mem->rows('SELECT * FROM rita_know_ask ORDER BY n') as $r)
                    $t['ask'][] = ['id' => (string)$r['id'], 'stage' => (string)$r['stage'], 'about' => (string)$r['about'], 'answer' => (string)$r['answer'], 'cue' => array_map(fn($g) => explode('|', $g), explode(';', (string)$r['cue']))];
            }
        } catch (Throwable) { $t['on'] = false; }   // база развёрнута до появления слоя
        return $this->knowT = $t;
    }

    /** Слово вопроса называет слово имени: общая основа не короче имени без двух букв, окончание вопроса короткое. */
    private function knowSame(string $w, string $name, array $talk): bool
    {
        $lw = mb_strlen($w); $ln = mb_strlen($name); $c = 0;
        while ($c < $lw && $c < $ln && mb_substr($w, $c, 1) === mb_substr($name, $c, 1)) $c++;
        return $c >= max((int)($talk['stem_min'] ?? 3), $ln - 2) && $lw - $c <= (int)($talk['tail_max'] ?? 3);
    }

    /** Сущности базы, названные в вопросе: длинное имя раньше; слово вопроса отдаётся одному имени. → [{entity, kind}] */
    private function knowNamed(array $words, array $t): array
    {
        $found = []; $used = [];
        $norm = array_map(fn($w) => str_replace(mb_chr(0x451), mb_chr(0x435), $w), $words);
        foreach ($t['names'] as $n) {
            $at = [];
            foreach ($n['words'] as $nw) {
                $hit = null;
                foreach ($norm as $i => $w) if (!isset($used[$i]) && !in_array($i, $at, true) && $this->knowSame($w, $nw, $t['talk'])) { $hit = $i; break; }
                if ($hit === null) { $at = null; break; }
                $at[] = $hit;
            }
            if ($at === null) continue;
            foreach ($at as $i) $used[$i] = true;
            if (!isset($found[$n['entity']])) $found[$n['entity']] = ['entity' => $n['entity'], 'kind' => $n['kind']];
        }
        return array_values($found);
    }

    /** Сущности нет в тексте, который сейчас предмет разговора (или такого текста нет). */
    private function knowForeign(string $session, string $entity): bool
    {
        $st = json_decode((string)($this->wmGet($session, 'text_work') ?: ''), true);
        $work = is_array($st) ? (string)($st['work'] ?? '') : '';
        if ($work === '') return false;
        return $this->mem->value('SELECT 1 FROM rita_know_event WHERE source = ? AND (agent = ? OR id IN (SELECT event FROM rita_know_role WHERE entity = ?)) LIMIT 1', [$work, $entity, $entity]) === null
            && $this->mem->value('SELECT 1 FROM rita_know_prop WHERE source = ? AND entity = ? LIMIT 1', [$work, $entity]) === null;
    }

    /** → {reply, intent, entity} или null — реплика не о сущности базы знаний. */
    private function knowGate(string $session, string $text, int $turn, string $stage): ?array
    {
        $t = $this->knowRules();
        if (!$t['on'] || $t['names'] === [] || mb_strlen($text) > 300) return null;   // пустая база — слой не работает
        // Обращение с текстом («Прочитай текст: …») — чтение, а не вопрос: его берёт слой смысла текста.
        if (($p0 = mb_strpos($text, ':')) !== false && $this->textHas($this->textLemmas(mb_substr($text, 0, $p0))[1], $this->textRules()['cue'])) return null;
        [$words, $lem] = $this->textLemmas($text);
        $named = $this->knowNamed($words, $t);
        // Указание («он», «её») — сущность прошлого ответа, пока она предмет разговора.
        if ($named === [] && array_intersect_key($t['ptr'], $lem) !== []) {
            $st = json_decode((string)($this->wmGet($session, 'know_ent') ?: ''), true);
            if (is_array($st) && $turn - (int)($st['turn'] ?? 0) <= (int)($t['talk']['ttl'] ?? 8) && ($e = $this->mem->row('SELECT id, kind FROM rita_know_entity WHERE id = ?', [(string)($st['entity'] ?? '')])) !== null)
                $named = [['entity' => (string)$e['id'], 'kind' => (string)$e['kind']]];
        }
        $base = new RitaKnowBase($this->mem, $this->timeSystem(), fn(string $c, string $k, string $n = 'sg', array $mods = []) => $this->speak->phrase($c, $k, $n, $mods));
        foreach ($t['ask'] as $r) {
            // Свойство, о котором источники расходятся, отвечает база знаний, а не слой одного текста: названы оба значения.
            $disputed = $stage === 'early' && $r['stage'] === 'late' && $named !== [] && $this->mem->value('SELECT 1 FROM rita_know_conflict WHERE subject = ? AND attr = ?', [$named[0]['entity'], $r['answer']]) !== null;
            // Названная сущность — не из текста, о котором сейчас идёт разговор: слой этого текста о ней не знает, отвечает база.
            $foreign = $stage === 'early' && $r['stage'] === 'late' && $named !== [] && $this->knowForeign($session, $named[0]['entity']);
            if ($r['stage'] !== $stage && !$disputed && !$foreign) continue;
            foreach ($r['cue'] as $group) if (array_intersect_key(array_flip($group), $lem) === []) continue 2;
            // Вопрос о прочитанном целиком («О ком ты читала?») — без названной сущности; не обращение с текстом.
            if ($r['about'] === 'none') {
                if ($named !== []) continue;
                $reply = match ($r['answer']) { 'people' => $base->tellPeople(), 'ideas' => $base->tellIdeas(), default => '' };
                if ($reply === '') continue;
                return ['reply' => $reply, 'intent' => $r['answer'], 'entity' => '', 'rule' => $r['id']];
            }
            // О ком вопрос: первая названная сущность нужного вида; идея важнее лица, когда правило — об идее.
            $of = array_values(array_filter($named, fn($x) => $r['about'] === 'any' || ($r['about'] === 'two' && $x['kind'] === 'person') || $x['kind'] === $r['about']));
            if ($of === [] || ($r['about'] === 'two' && count($of) < 2)) continue;
            $id = $of[0]['entity'];
            $reply = match ($r['answer']) {
                'card' => $base->tellCard($id), 'path' => $base->tellPath($id), 'states' => trim($base->tellStates($id) . ' ' . $base->tellLaw($id)), 'formula' => $base->tellLaw($id, true), 'world' => $base->tellLaw($id, true), 'who' => $base->tellWho($id), 'found' => $base->tellFound($id),
                'born', 'born_in', 'died' => ($p = $base->tellProp($id, $r['answer'])) !== '' ? $base->say('of', ['name' => $base->label($id), 'text' => mb_strtolower(mb_substr($p, 0, 1)) . mb_substr($p, 1)]) : '',
                'before' => $base->tellBefore($id, $of[1]['entity']),
                'together' => $base->tellTogether($id, $of[1]['entity'], (new RitaKnowInfer($this->mem))->together($id, $of[1]['entity'])),
                'lived' => $base->tellLived($id), 'century' => $base->tellCentury($id), 'field' => $base->tellField($id),
                default => '',
            };
            if ($reply === '') continue;
            $this->wmSet($session, 'know_ent', 'know', $turn, json_encode(['entity' => $id, 'turn' => $turn]));
            return ['reply' => $reply, 'intent' => $r['answer'], 'entity' => $id, 'rule' => $r['id']];
        }
        return null;
    }
}
