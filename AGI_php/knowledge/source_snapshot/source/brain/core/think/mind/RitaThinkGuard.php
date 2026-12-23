<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: сторожа понимания (Rita/fable-vsemogushchiy, ступень С1 и рамка С4).
 * Выбранный ход обязан объяснить сущности вопроса: ход, оставивший слово картины мира без объяснения, уступает рамке
 * смысла (канон отношения) или следующей подходящей строке think.query (А2). Пустой ответ не выпускается, «не знаю»
 * различается по причине (А3), основание хода записывается в рабочую память (А4). Слова и правила — данные
 * (Rita/kb/99-mind-fable.sql); каждый слой выключается строкой rita_order guard.
 */
trait RitaThinkGuard
{
    /** Состояние сторожей одной мысли: содержательные слова, непокрытое, рамка, соперники хода. */
    private array $mind = [];
    private ?RitaFrame $frameMod = null;
    private ?RitaWorld $frameWorld = null;

    private function frame(): RitaFrame
    {
        if ($this->frameMod === null || $this->frameWorld !== $this->world) { $this->frameMod = new RitaFrame($this->mem, $this->world); $this->frameWorld = $this->world; }
        return $this->frameMod;
    }

    private function mindError(string $kind, string $session, int $turn, string $ref, string $expected, string $got): void
    {
        RitaErrorLog::add($this->mem, $kind, "dialog:{$session}:{$turn}", $ref, $this->rawText, $expected, $got);
    }

    /** Применить рамку к разбору: «query=has_part;roles=subj:S» — ход и роли групп; «set=qword:q:why» — признак и новый выбор хода. */
    private function frameApply(array $fr, array $sit, array $facts): array
    {
        $query = null;
        foreach (explode(';', (string)$fr['do']) as $part) {
            [$k, $v] = explode('=', $part, 2) + [1 => ''];
            if ($k === 'query') $query = $v;
            elseif ($k === 'roles') {
                $roles = [];
                foreach (explode(',', $v) as $pair) { [$role, $slot] = explode(':', $pair, 2); if (is_int($fr['np'][$slot] ?? null)) $roles[$role] = $fr['np'][$slot]; }
                $sit['roles'] = $roles;
                foreach ($roles as $role => $i) {
                    $np = $sit['nps'][$i];
                    $facts[$role] = $np['concept'] ?? 'name'; $facts[$role . '_head'] = $np['head']; $facts[$role . '_kind'] = $np['kind'];
                }
            } elseif ($k === 'inf') { if ($fr['inf'] !== null) $facts['inf'] = [$fr['inf']]; }
            elseif ($k === 'set') { [$f, $val] = explode(':', $v, 2); $facts[$f] = $val; if (array_key_exists($f, $sit)) $sit[$f] = $val; }
        }
        if ($query === null) $query = $this->branch->decide('think.query', $facts)['value'];
        return [$query, $sit, $facts];
    }

    /**
     * А2. Сторож покрытия после выбора хода: → [ход, разбор, признаки]. Сначала рамка смысла, объясняющая все слова,
     * затем следующая подходящая строка think.query с меньшим числом необъяснённых сущностей.
     */
    private function guardQuery(array $q, array $sit, array $facts, string $session, int $turn): array
    {
        $fr = $this->frame();
        $this->mind = ['content' => [], 'open' => [], 'frame' => null, 'frames' => [], 'rivals' => [], 'address' => $q['address'], 'rest' => [], 'shape' => []];
        $query = $q['value'];
        if ($this->deduced !== null) return [$query, $sit, $facts];
        // Вопрос с квантором («Все птицы летают?») — проверка правила рода и поиск исключений у его видов (А5).
        if ($fr->on('holds') && ($mq = $this->mindQuant($sit)) !== null) {
            $this->mind['claims'] = $mq; $this->mind['address'] = 'rita_order:rsense.quant';
            $this->trace->step('guard', 'mind.quant@1', "{$query} → mind_quant");
            return ['mind_quant', $sit, $facts];
        }
        if (!$fr->on('cover')) return [$query, $sit, $facts];
        $content = $fr->content($sit);
        $this->mind['content'] = $content;
        [$used, $open] = $fr->open($content, $query);
        $this->mind['open'] = $open;
        $bad = RitaFrame::seriousCount($open);
        $this->trace->step('cover', 'mind.cover@1', "{$query}: + [" . implode(', ', RitaFrame::lemmas($used)) . '], − [' . implode(', ', RitaFrame::lemmas($open)) . ']');
        $frames = $fr->on('frames') ? $fr->frames($sit, $content) : [];
        $this->mind["frames"] = $frames;
        if ($bad === 0) return [$query, $sit, $facts];
        // Вся фраза вопроса — имя понятия картины мира («сыпучий материал оборудования»): слова объяснены этим именем.
        // Вопрос-определение («что такое …») называет понятие всей цепочкой слов: зависимые слова — часть имени.
        if ($query === 'define' && (($sit['such'] ?? 'no') === 'yes' || $this->phraseConcept($sit) !== null)) { $this->mind['open'] = []; return [$query, $sit, $facts]; }
        if ($frames !== []) {
            [$nq, $nsit, $nfacts] = $this->frameApply($frames[0], $sit, $facts);
            if ($nq !== $query || ($nsit['roles'] ?? null) !== ($sit['roles'] ?? null)) {
                $this->mind['frame'] = $frames[0]; $this->mind['rivals'][] = ['query' => $query, 'open' => RitaFrame::lemmas($open)];
                $this->mind['open'] = [];
                $this->trace->step('guard', 'mind.frame@1', "{$query} → {$nq}: {$frames[0]['rel']} «{$frames[0]['lemma']}»", [], $frames[0]['rule']);
                $this->mindError('misroute', $session, $turn, $q['address'], $nq, $query);
                return [$nq, $nsit, $nfacts];
            }
        }
        $best = null; $bestBad = $bad;
        $never = $this->orderList('guard.never', 'query');   // ходы, которые учат и пишут: вопрос к ним не уходит
        foreach ($this->branch->decideAll('think.query', $facts, 6) as $k) {
            if ($k['value'] === $query || in_array($k['value'], $never, true)) continue;
            [, $o] = $fr->open($content, $k['value']);
            $b = RitaFrame::seriousCount($o);
            $this->mind['rivals'][] = ['query' => $k['value'], 'open' => RitaFrame::lemmas($o)];
            if ($b < $bestBad) { $best = $k; $bestBad = $b; $bestOpen = $o; }
        }
        if ($best !== null) {
            $this->trace->step('guard', 'mind.guard@1', "{$query} → {$best['value']}, −: " . implode(', ', RitaFrame::lemmas($bestOpen)), [], $best['address']);
            $this->mindError('misroute', $session, $turn, $q['address'], $best['value'], $query);
            // Соперник пробуется первым; если он ответит незнанием, вернётся прежний ход (guardBack).
            $this->mind['back'] = ['query' => $query, 'open' => $open, 'address' => $q['address']];
            $this->mind['open'] = $bestOpen; $this->mind['address'] = $best['address'];
            $query = $best['value'];
        }
        return [$query, $sit, $facts];
    }

    /**
     * Уместно ли предложить продолжение (С5-5): не после хода из offer.never, не после незнания или догадки, не то же
     * самое второй раз за разговор; после точного вопроса — только о своей связи понятия, а не о наследованной от рода.
     */
    private function offerFits(string $session, string $query, array $claims, string $topic, string $rel): bool
    {
        if (!$this->frame()->on('speech_plan')) return true;
        $never = explode('|', (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'offer.never' AND version = 1 AND key_name = 'query'") ?? ''));
        if (in_array($query, $never, true) || str_starts_with($query, 'mind_')) return false;
        foreach ($claims as $c) if (in_array($c['status'] ?? '', ['unknown', 'hypothesis'], true) && !in_array($c['kind'] ?? '', ['corrected', 'ritual'], true)) return false;
        $offered = json_decode((string)($this->wmGet($session, 'offered') ?? '[]'), true) ?: [];
        if (in_array("{$topic}|{$rel}", $offered, true)) return false;
        $wide = explode('|', (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'offer.never' AND version = 1 AND key_name = 'wide'") ?? ''));
        $own = fn(array $r) => ($r['from'] ?? $topic) === $topic && !str_starts_with((string)($r['proof'][0] ?? ''), 'rita_derived:');
        if (!in_array($query, $wide, true) && $rel !== 'fact' && array_filter($this->world->relations($topic, $rel), $own) === []) return false;
        $offered[] = "{$topic}|{$rel}";
        $this->wmSet($session, 'offered', 'expect', 0, json_encode(array_slice($offered, -40), JSON_UNESCAPED_UNICODE));
        return true;
    }

    /**
     * С5-3. Просьба о форме ответа («в трёх предложениях», «одним словом», «объясни ребёнку»): слова просьбы
     * вынимаются из реплики, она думается как обычно, форма применяется к готовому ответу. → [текст, форма]
     */
    private function shapeStrip(string $text): array
    {
        if (mb_strlen($text) > 300 || !$this->frame()->on('speech_plan')) return [$text, []];
        $sit = $this->sentence->understand((new RitaPerceive())->units($text));
        $shape = $this->frame()->shape($sit);
        if ($shape['words'] === []) return [$text, []];
        $rest = $text;
        foreach ($shape['words'] as $i) {
            $w = (string)($sit['readings'][$i]['word'] ?? '');
            if ($w !== '') $rest = (string)preg_replace('/(?<![\p{L}\d])' . preg_quote($w, '/') . '(?![\p{L}\d])\s*/u', '', $rest, 1);
        }
        // От просьбы остался один глагол с двоеточием («Скажи: кошка — это кто?») — он вводит вопрос.
        if (preg_match('/^\s*([\p{L}]+)\s*[:,]\s*(.+)$/us', $rest, $m)) {
            $imper = array_filter($this->word->analyze(mb_strtolower($m[1])), fn($a) => $a['pos'] === 'VERB' && str_starts_with((string)(is_array($a['gram']) ? ($a['gram'][0] ?? '') : $a['gram']), 'imper')) !== [];
            if ($imper && str_contains($m[2], '?')) $rest = self::dialogCap(trim($m[2]));
        }
        $rest = trim((string)preg_replace(['/\s+([.,!?:;])/u', '/\s{2,}/u', '/,\s*([.!?])/u'], ['$1', ' ', '$1'], $rest));
        unset($shape['words']);
        return mb_strlen($rest) >= 4 ? [$rest, $shape] : [$text, []];
    }

    /** Применить форму к готовому ответу: число предложений, краткость, слушатель. Предложение продолжить в счёт не идёт. */
    private function shapeApply(array $r, array $shape): array
    {
        if ($shape === [] || trim((string)($r['reply'] ?? '')) === '' || in_array($r['move'] ?? '', ['clarify', 'ask'], true) || ($r['input_kind'] ?? '') === 'teach') return $r;
        $tail = ['offer', 'by_the_way', 'fact_of_day', 'ask_more'];
        $items = array_values(array_filter((array)($r['plan'] ?? []), fn($p) => !in_array($p['kind'] ?? '', $tail, true) && trim((string)($p['text'] ?? '')) !== ''));
        if ($items === []) return $r;
        $dot = fn(string $s) => preg_match('/[.!?…]$/u', $s) ? $s : $s . '.';
        $sents = [];
        foreach ($items as $p) foreach (preg_split('/(?<=[.!?…])\s+/u', $dot(trim((string)$p['text']))) ?: [] as $s1) if (trim($s1) !== '') $sents[] = trim($s1);
        $n = null;
        if (isset($shape['sentences'])) $n = max(1, (int)$shape['sentences']);
        elseif (in_array($shape['len'] ?? '', ['min', 'word'], true)) $n = 1;
        elseif (($shape['audience'] ?? '') === 'child') $n = 2;
        if ($n === null) return $r;
        $reply = implode(' ', array_slice($sents, 0, $n));
        // «Одним словом»: род понятия из главного утверждения — одно имя.
        if (($shape['len'] ?? '') === 'word' && !isset($shape['sentences'])) foreach ((array)($r['claims'] ?? []) as $c) {
            $g = $c['roles']['genus'] ?? null;
            if (is_string($g) && $this->world->concept($g) !== null) { $reply = self::dialogCap((new RitaSpeak($this->word, $this->world, $this->branch, $this->mem, new RitaTrace()))->phrase($g, 'nom')) . '.'; break; }
        }
        $r['reply'] = $reply; $r['shape'] = $shape;
        $r['plan'] = [['kind' => 'shaped', 'text' => $reply]];
        return $r;
    }

    /** Понятие-предмет картины мира у группы разбора. */
    private function objConcept(?array $np): ?string
    {
        $c = $np['concept'] ?? null;
        return is_string($c) && str_starts_with($c, 'obj:') && $this->world->concept($c) !== null ? $c : null;
    }

    /**
     * Контекст разговора для неполных вопросов и местоимений (А10): рамка последнего вопроса — его текст и группы с
     * понятиями и словами, как они стояли в реплике; список сущностей разговора (последние 12).
     */
    private function contextSave(string $session, int $turn, array $sit, array $claims): void
    {
        if (!$this->frame()->on('frames')) return;
        $ents = json_decode((string)($this->wmGet($session, 'entities') ?? '[]'), true) ?: [];
        $now = [];
        foreach ($sit['nps'] as $np) if (($c = $this->objConcept($np)) !== null && $c !== self::SELF) $now[] = $c;
        foreach (array_unique($now) as $c) {
            $ents = array_values(array_filter($ents, fn($e) => $e['c'] !== $c));
            array_unshift($ents, ['c' => $c, 'turn' => $turn]);
        }
        $this->wmSet($session, 'entities', 'context', $turn, json_encode(array_slice($ents, 0, 12)));
        if ($sit['qword'] === null && $sit['qmark'] !== 'yes') return;
        $groups = [];
        foreach ($sit['nps'] as $np) {
            $surface = null;
            foreach ($sit['readings'] as $r) if (mb_strtolower((string)($r['lemma'] ?? '')) === mb_strtolower((string)$np['head']) || mb_strtolower((string)$r['word']) === mb_strtolower((string)$np['head'])) { $surface = (string)$r['word']; break; }
            if ($surface !== null) $groups[] = ['w' => $surface, 'c' => $this->objConcept($np), 'prep' => $np['prep'], 'case' => $np['cases'][0] ?? 'nom', 'mods' => count((array)($np['mods'] ?? []))];
        }
        $this->wmSet($session, 'last_frame', 'context', $turn, json_encode(['text' => $this->rawText, 'groups' => $groups], JSON_UNESCAPED_UNICODE));
    }

    /**
     * А10. «А кошка?» — союз, одна группа без предлога с понятием-предметом, вопросительного слова нет: в прошлом
     * вопросе заменяется группа-предмет без предлога (ближайшая по роду к новой сущности). → новый текст или null
     */
    private function ellipsisByFrame(string $session, string $text): ?string
    {
        if (mb_strlen($text) > 60 || !str_ends_with(trim($text), '?') || !$this->frame()->on('frames')) return null;
        $lf = json_decode((string)($this->wmGet($session, 'last_frame') ?? ''), true);
        if (!is_array($lf) || ($lf['groups'] ?? []) === []) return null;
        $sit = $this->sentence->understand((new RitaPerceive())->units($text));
        if ($sit['qword'] !== null || $sit['verb'] !== null || count($sit['nps']) !== 1 || $sit['nps'][0]['prep'] !== null || $sit['readings'] === []) return null;
        // Реплика начинается союзом, а после него — только группа.
        if (($sit['readings'][0]['pos'] ?? '') !== 'CONJ' || count($sit['readings']) > 2 + count((array)$sit['nps'][0]['mods'])) return null;
        $x = $this->objConcept($sit['nps'][0]) ?? (is_string($sit['nps'][0]['concept'] ?? null) && str_starts_with((string)$sit['nps'][0]['concept'], 'lex:') ? $this->world->findByName((string)$sit['nps'][0]['head'], []) : null);
        if ($x === null) return null;
        $pick = null; $best = -1;
        foreach ($lf['groups'] as $g) {
            if ($g['prep'] !== null || $g['mods'] > 0 || !is_string($g['c']) || $g['c'] === $x) continue;
            $score = count(array_intersect($this->world->genera($g['c'], 4), $this->world->genera($x, 4)));
            if ($score > $best) { $best = $score; $pick = $g; }
        }
        if ($pick === null || $best < 1) return null;
        $head = (string)$sit['nps'][0]['head'];
        $form = $pick['case'] === 'nom' ? $head : ($this->word->inflect($head, $pick['case'] . '_sg') ?? $head);
        $first = mb_stripos((string)$lf['text'], $pick['w']) === 0;
        $new = preg_replace('/(?<![\\p{L}])' . preg_quote($pick['w'], '/') . '(?![\\p{L}])/ui', $first ? self::dialogCap($form) : $form, (string)$lf['text'], 1);
        return is_string($new) && $new !== $lf['text'] ? $new : null;
    }

    /** А10. «Они» — сущности разговора: две последние из соседних реплик; меньше двух — null (обычный путь). */
    private function theyEntities(string $session, array $sit): ?array
    {
        if (!$this->frame()->on('frames')) return null;
        $they = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'rsense.they' AND version = 1"), 'key_name');
        if (array_filter($sit['nps'], fn($n) => ($n['concept'] ?? '') === 'ptr:it' && in_array($n['head'] ?? '', $they, true)) === []) return null;
        // Свои сущности реплики сильнее местоимения.
        foreach ($sit['nps'] as $np) if ($this->objConcept($np) !== null) return null;
        $ents = json_decode((string)($this->wmGet($session, 'entities') ?? '[]'), true) ?: [];
        if (count($ents) < 2 || $ents[0]['turn'] - $ents[1]['turn'] > 3) return null;
        if (count(array_intersect($this->world->genera($ents[0]['c'], 4), $this->world->genera($ents[1]['c'], 4))) < 1) return null;
        return [$ents[1]['c'], $ents[0]['c']];
    }

    /** Соперник, выбранный сторожем по покрытию, ответил незнанием — возвращается прежний ход. → прежний ход или null */
    private function guardBack(array $claims): ?string
    {
        $back = $this->mind['back'] ?? null;
        if ($back === null || ($claims !== [] && array_filter($claims, fn($c) => ($c['status'] ?? '') !== 'unknown') !== [])) return null;
        $this->mind['back'] = null; $this->mind['open'] = $back['open']; $this->mind['address'] = $back['address'];
        $this->trace->step('guard', 'mind.guard@1', "← {$back['query']}");
        return $back['query'];
    }

    /** Список из строки данных «a|b|c». */
    private function orderList(string $tbl, string $key): array
    {
        return array_values(array_filter(explode('|', (string)($this->mem->value('SELECT dir FROM rita_order WHERE tbl = ? AND version = 1 AND key_name = ?', [$tbl, $key]) ?? ''))));
    }

    /**
     * План речи перед сборкой (С5): адресат и форма читаются из просьбы человека по данным rita_speech_cue, затем
     * RitaSpeechPlan отбирает и ранжирует утверждения по rita_speech_plan; о себе — первое лицо (speech.self).
     */
    private function speechPlan(array $claims, string $query): array
    {
        if (!$this->frame()->on('speech_plan')) return $claims;
        $plan = new RitaSpeechPlan($this->mem);
        $voice = $plan->voice($this->rawText);
        $claims = $plan->plan($claims, $voice['audience'], $voice['form'], $query);
        if ($voice['audience'] !== 'general' || $voice['form'] !== 'normal') {
            $this->trace->step('speak', 'speech.plan@1', 'audience=' . $voice['audience'] . '; form=' . $voice['form']);
        }
        // Смысловой план (f9-3-1): части «главное → обоснование → детали → оговорки → следующий шаг» и объём по
        // намерению. Явная форма ответа (одним словом, в двух предложениях) уже ужала план речи — её не трогаем.
        if ($this->frame()->on('discourse_plan')) {
            try {
                $fit = !in_array($voice['form'], ['one_word', 'two_sentences'], true);
                $disc = (new RitaDiscoursePlan($this->mem))->plan($claims, $query, $this->rawText, ['fit' => $fit]);
                if (($disc['claims'] ?? []) !== []) $claims = $disc['claims'];
                $this->trace->step('speak', 'discourse.plan@1', 'kind=' . $disc['kind'] . '; parts=' . implode(',', $disc['order']));
            } catch (Throwable $e) {
                $this->trace->step('speak', 'discourse.plan.err@1', get_class($e));
            }
        }
        foreach ($claims as &$c) if (($c['roles']['theme'] ?? null) === self::SELF) {
            $self = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'speech.self' AND version = 1 AND key_name = ?", [$c['kind']]);
            if (is_string($self) && $self !== '') $c['kind'] = $self;
        }
        return $claims;
    }

    /** А4. Поля отношения у утверждения: rel, polarity, quant — по виду утверждения (claim.rel); нет строки — rel: null. */
    private function claimsDecorate(array $claims): array
    {
        static $map = null, $gen = null;
        if ($gen !== $this->mem->tableGen('rita_order')) { $gen = $this->mem->tableGen('rita_order'); $map = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'claim.rel' AND version = 1"), 'dir', 'key_name'); }
        foreach ($claims as &$c) {
            if (array_key_exists('rel', $c)) { $c += ['polarity' => '+', 'quant' => '']; continue; }
            [$rel, $pol] = explode(',', (string)($map[$c['kind']] ?? ''), 2) + [1 => '+'];
            if ($rel === '=' || $rel === '?') $rel = (string)($c['values']['rel'] ?? '');
            $c['rel'] = $rel !== '' ? $rel : null;
            $c['polarity'] = $c['rel'] === null ? '+' : $pol;
            $c['quant'] = (string)($c['values']['quant'] ?? '');
        }
        return $claims;
    }

    /**
     * А3. Три вида «не знаю»: (1) часть вопроса не разобрана — назвать остаток; (2) связи нет, но в сути понятия есть
     * слова вопроса — привести запись с оговоркой («не дотянулась»); (3) иначе — прежнее незнание. → утверждения
     */
    private function unknownKinds(array $claims, array $sit, string $query): array
    {
        if (!$this->frame()->on('unknown3') || $claims === [] || str_starts_with($query, 'mind_')) return $claims;
        $silent = ['offer', 'ritual', 'corrected'];
        $body = array_filter($claims, fn($c) => !in_array($c['kind'], $silent, true));
        if ($body === [] || array_filter($body, fn($c) => ($c['status'] ?? '') !== 'unknown') !== []) return $claims;
        // Только общее «связи нет»: у особых ходов (счёт, уравнение, сцена) своё незнание со своей причиной.
        if (array_diff(array_column($body, 'kind'), $this->orderList('unknown.kinds', 'generic')) !== []) return $claims;
        $content = $this->mind['content'] ?? [];
        $subj = null;
        foreach ($content as $w) if ($w['serious'] && $w['concept'] !== null && in_array($w['role'], ['subj', 'owner', 'about', 'left'], true)) { $subj = $w; break; }
        if ($subj === null) return $claims;
        // Ключи поиска: глаголы и слова вопроса, кроме самого подлежащего и вопросительных.
        $keys = [];
        foreach ($content as $w) if ($w['i'] !== $subj['i'] && !in_array($w['role'], ['qword', 'ref'], true) && !in_array($w['lemma'], $this->orderList('unknown.skip', 'verbs'), true)) $keys[] = $w['lemma'];
        if ($keys !== []) {
            $word = $this->word;
            foreach ($this->mem->rows("SELECT n, note_ru FROM rita_essence WHERE concept = ? AND kind IN ('essential', 'fact') AND source NOT LIKE 'dialog:%' ORDER BY n LIMIT 20", [$subj['concept']]) as $e) {
                preg_match_all('/[\p{L}-]{3,}/u', mb_strtolower((string)$e['note_ru']), $m);
                foreach ($m[0] as $tok) {
                    $lem = array_map(fn($a) => mb_strtolower((string)$a['lemma']), $word->analyze($tok));
                    foreach ($keys as $k) {
                        $min = min(mb_strlen($k), mb_strlen($tok));
                        $pref = 0; while ($pref < $min && mb_substr($k, $pref, 1) === mb_substr($tok, $pref, 1)) $pref++;
                        if (in_array($k, $lem, true) || ($pref >= 3 && $pref >= $min - 1)) {
                            $this->trace->step('reason', 'mind.unknown@1', "prose: «{$tok}»", [], "rita_essence:{$subj['concept']}#{$e['n']}");
                            return [['kind' => 'mind_text', 'roles' => ['theme' => $subj['concept']], 'values' => ['text' => $this->mindSay('unknown.prose', ['quote' => rtrim((string)$e['note_ru'], '.')])],
                                'rel' => null, 'polarity' => '+', 'quant' => '', 'status' => 'hypothesis', 'proof' => ["rita_essence:{$subj['concept']}#{$e['n']}"]]];
                        }
                    }
                }
            }
        }
        $rest = array_values(array_filter($this->mind['open'] ?? [], fn($w) => $w['serious']));
        if ($rest !== []) {
            $this->mind['rest'] = $rest;
            $words = implode(' ', array_map(fn($w) => (string)($sit['readings'][$w['i']]['word'] ?? $w['lemma']), $rest));
            $claims[] = ['kind' => 'not_parsed', 'roles' => [], 'values' => ['text' => $this->mindSay('unknown.rest', ['rest' => $words])], 'rel' => null, 'polarity' => '+', 'quant' => '', 'status' => 'unknown', 'proof' => []];
        }
        return $claims;
    }

    /**
     * А12 (малая форма). Проверка своего ответа перед выпуском: повтор слова через число («Стало 7 стало») — дефект
     * речи: второй повтор убирается, случай пишется в журнал ошибок класса speech_defect.
     */
    private function speechCheck(array $r, string $session): array
    {
        $reply = (string)($r['reply'] ?? '');
        if ($reply === '' || !$this->frame()->on('speech_check')) return $r;
        $fixed = preg_replace('/(?<![\p{L}])(\p{L}{3,})(\s+\d+(?:[.,]\d+)?)\s+\1(?![\p{L}])/iu', '$1$2', $reply);
        if (is_string($fixed) && $fixed !== $reply) {
            RitaErrorLog::add($this->mem, 'speech_defect', "dialog:{$session}:" . (int)($r['turn'] ?? 0), 'repeat', $this->rawText, $fixed, $reply);
            $r['reply'] = $fixed;
            $r['defects'] = array_merge((array)($r['defects'] ?? []), ['repeat']);
        }
        // Обратная смысловая проверка ответа против плана (f2-4-3): разбор своего текста, сверка чисел, единиц и
        // маркеров догадки; дефект чинится откатом к прямому слоту плана. Только основной путь мышления: у разговорных
        // шаблонов план — сам ответ.
        $plan = array_values(array_filter((array)($r['plan'] ?? []), static fn($p): bool => is_array($p) && trim((string)($p['text'] ?? '')) !== ''));
        $main = $plan !== [] && ($r['input_kind'] ?? '') !== 'dialog';
        if ($main && $this->frame()->on('reverse_verify')) {
            $out = (new RitaReverseVerify($this->mem, $this->word))->verify((string)$r['reply'], $plan, ['fix' => true]);
            if (!$out['ok']) {
                $kinds = array_values(array_unique(array_column($out['defects'], 'kind')));
                $this->trace->step('speak', 'speech.reverse@1', 'reverse_verify: ' . implode(', ', $kinds));
                $r['reply'] = $out['reply'];
                $r['defects'] = array_merge((array)($r['defects'] ?? []), $kinds);
            }
        }
        // Обратная проверка собранного текста против плана (f9-3-4): 100 % утверждений плана читаются в ответе,
        // формы согласованы (rita_agree); потерянное утверждение дописывается прямым слотом, расхождение — в след.
        if ($main && $this->frame()->on('discourse_verify')) {
            $chk = (new RitaComposeVerify($this->mem, $this->word))->verify((string)$r['reply'], $plan, ['reverse' => false, 'fix' => true]);
            if (!$chk['ok']) {
                $kinds = array_values(array_unique(array_column($chk['defects'], 'kind')));
                $this->trace->step('speak', 'discourse.verify@1', 'kept=' . $chk['kept'] . '/' . $chk['total'] . '; agree=' . count($chk['agreement']));
                $r['reply'] = $chk['reply'];
                $r['defects'] = array_merge((array)($r['defects'] ?? []), $kinds);
            }
        }
        return $r;
    }

    /** Число из таблицы depth.isa. */
    private function depthIsa(string $key, int $default): int
    {
        return (int)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'depth.isa' AND version = 1 AND key_name = ?", [$key]) ?? $default);
    }

    /**
     * Виды понятия, у которых записано исключение из умения (строкой cannot или в прозе сути): → [[понятие, доказательство]].
     * Кандидаты — понятия с отрицанием в сути и подлежащие строк cannot; вид рода проверяется по is_a.
     */
    private function exceptionsOf(string $genus, array $acts): array
    {
        $cands = RitaProse::candidates($this->mem);
        foreach ($acts as $a) foreach ($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'cannot' AND obj = ? AND status IN ('kb', 'confirmed') ORDER BY subj", [$a]) as $r) $cands[] = (string)$r['subj'];
        $cands = array_values(array_unique($cands)); sort($cands);
        $out = []; $limit = $this->depthIsa('examples', 3);
        foreach (array_slice($cands, 0, $this->depthIsa('nodes', 200) * 4) as $c) {
            if ($c === $genus || $this->world->concept($c) === null) continue;
            if (RitaProse::negatives($this->mem, $this->world, $c) === [] && $this->mem->value("SELECT 1 FROM rita_relation WHERE subj = ? AND rel = 'cannot' LIMIT 1", [$c]) === null) continue;
            if (!$this->world->isa($c, $genus)) continue;
            foreach ($this->world->relations($c, 'cannot') as $r) if (in_array($r['obj'], $acts, true) && $r['from'] === $c && in_array($r['status'], ['known', 'derived'], true)) { $out[] = [$c, $r['proof']]; break; }
            if (count($out) >= $limit) break;
        }
        return $out;
    }

    /**
     * А5 (askQuant). «Все птицы летают?», «Некоторые птицы не летают?»: правило рода, его общность и исключения у видов.
     * → утверждения или null (вопрос не такого вида).
     */
    private function mindQuant(array $sit): ?array
    {
        $q = $this->frame()->quant($sit);
        if ($q === null || $sit['qmark'] !== 'yes' || $sit['qword'] !== null || !isset($sit['roles']['subj'])) return null;
        $subj = $sit['nps'][$sit['roles']['subj']]['concept'] ?? null;
        if (!is_string($subj) || $this->world->concept($subj) === null) return null;
        $verbs = array_values(array_filter($sit['verbs'], fn($v) => $this->world->actionsOfVerb((string)$v['lemma']) !== []));
        if (count($verbs) !== 1 || count($sit['nps']) > 1) return null;
        $verb = (string)$verbs[0]['lemma'];
        $acts = $this->world->actionsOfVerb($verb);
        $base = 'unknown'; $proof = [];
        foreach ($this->world->relations($subj, 'cannot') as $r) if (in_array($r['obj'], $acts, true) && in_array($r['status'], ['known', 'derived'], true)) { $base = 'no'; $proof = $r['proof']; break; }
        if ($base === 'unknown') foreach ($this->world->relations($subj, 'can') as $r) if (in_array($r['obj'], $acts, true) && in_array($r['status'], ['known', 'derived'], true)) { $base = 'yes'; $proof = $r['proof']; break; }
        $neg = ($sit['neg'] ?? 'no') === 'yes';
        $ex = $base === 'yes' ? $this->exceptionsOf($subj, $acts) : [];
        $vars = ['subj_pl' => $this->speak->phrase($subj, 'nom', 'pl'), 'verb_pl' => $this->word->inflect($verb, '3p') ?? $verb,
            'except' => self::andList(array_map(fn($e) => $this->speak->phrase($e[0], 'nom'), $ex))];
        foreach ($ex as $e) $proof = array_merge($proof, $e[1]);
        $key = null; $pol = '+'; $status = 'known'; $quant = 'typical';
        if ($base === 'unknown') { $key = 'quant.unknown'; $status = 'unknown'; }
        elseif ($q === 'all' && !$neg) {
            if ($base === 'no') { $key = 'quant.all_none'; $pol = '-'; $quant = 'all'; }
            elseif ($ex !== []) { $key = 'quant.all_no'; $pol = '-'; }
            else { $key = 'quant.all_typical'; $status = 'assumed'; }
        } elseif (in_array($q, ['some', 'typical'], true)) {
            if ($neg && $ex !== []) { $key = 'quant.some_yes'; $pol = '-'; $quant = 'some'; }
            elseif (!$neg && $base === 'yes') $key = 'quant.some_pos';
        }
        if ($key === null) return null;
        return [['kind' => 'mind_text', 'roles' => ['theme' => $subj], 'values' => ['text' => $this->mindSay($key, $vars), 'action' => $verb],
            'rel' => 'can', 'polarity' => $pol, 'quant' => $quant, 'status' => $status, 'proof' => array_values(array_unique($proof))]];
    }

    /** С1-2. Пустой ответ запрещён: «почему?» без записанной причины объясняется основанием прошлого ответа, иное — честным отказом. */
    private function emptyReply(string $session, int $turn, string $query): string
    {
        $this->mindError('empty', $session, $turn, (string)($this->mind['address'] ?? ''), 'reply', $query);
        $this->trace->step('guard', 'mind.empty@1', "{$query}: empty → refusal");
        if (str_starts_with($query, 'why') && ($b = $this->basisGet($session)) !== null) {
            $say = $this->basisAnswer('basis_why', $b, $this->speak);
            if ($say !== '') return $say;
        }
        return $this->mindSay(str_starts_with($query, 'why') ? 'empty.why' : 'empty.any');
    }

    /**
     * Арбитр по результату (А15, малая форма): основной ход ответил незнанием — пробуются следующие подходящие строки
     * think.query, объясняющие все сущности вопроса; берётся первая, что дала знание. → [ход, утверждения, выученное] или null
     */
    private function arbiterRetry(string $query, array $claims, array $sit, array $facts, string $session, string $person, int $turn, array $state): ?array
    {
        if (!$this->frame()->on('cover') || $this->deduced !== null || str_starts_with($query, 'mind_')) return null;
        if ($claims === [] || array_filter($claims, fn($c) => ($c['status'] ?? '') !== 'unknown') !== []) return null;
        $skip = [$query, 'none', 'unknown_words', 'ritual', 'ack', 'more', 'accept', 'repeat', 'scene_add', 'learn_isa'];
        foreach ($this->branch->decideAll('think.query', $facts, 8) as $k) {
            if (in_array($k['value'], $skip, true) || !$this->frame()->known($k['value'])) continue;
            [, $o] = $this->frame()->open($this->mind['content'], $k['value']);
            if ($o !== []) continue;   // соперник обязан объяснить все содержательные слова, а не только сущности
            $st = $state; unset($st['effective']);
            try { [$c2, $l2] = $this->query($k['value'], $sit, $facts, $session, $person, $turn, $st); } catch (Throwable) { continue; }
            if ($c2 === [] || array_filter($c2, fn($c) => !in_array($c['status'] ?? '', ['unknown', 'hypothesis'], true)) === []) continue;
            $this->trace->step('guard', 'mind.arbiter@1', "{$query}: unknown → {$k['value']}", [], $k['address']);
            $this->mind['rivals'][] = ['query' => $query, 'open' => []]; $this->mind['address'] = $k['address'];
            return [$k['value'], $c2, $l2, $st];
        }
        return null;
    }

    /** Основной ход не знает, а рамка смысла объясняет все слова вопроса — ответ по рамке (как fallback.param). */
    private function frameRetry(string $query, array $claims, array $sit, array $facts): ?array
    {
        if (($this->mind['frame'] ?? null) !== null || ($this->mind['frames'] ?? []) === []) return null;
        if ($claims === [] || array_filter($claims, fn($c) => ($c['status'] ?? '') !== 'unknown') !== []) return null;
        foreach ($this->mind['frames'] as $f) {
            [$nq, $nsit, $nfacts] = $this->frameApply($f, $sit, $facts);
            if ($nq === $query && ($nsit['roles'] ?? null) === ($sit['roles'] ?? null)) continue;
            return [$nq, $nsit, $nfacts, $f];
        }
        return null;
    }
}
