<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: Что это такое и как сказать: определение, место, связи, перечни, события.
 * Методы класса RitaThink, вынесенные по смыслу (D-297r); свойства и конструктор — в RitaThink.php.
 */
trait RitaThinkDescribe
{
    private function structureFallback(string $topic): array
    {
        $one = fn(string $kind, array $roles = [], array $values = [], string $status = 'known', array $proof = []) =>
            ['kind' => $kind, 'roles' => $roles, 'values' => $values, 'status' => $status, 'proof' => $proof];
        $d = (new RitaDecompose($this->mem, $this->world, $this->trace))->run($topic, 1);
        $st = $d['steps'][0] ?? null;
        // Материал известен только родом — честно: «Материал спинки я точно не знаю: его выбирают, когда делают».
        if ($st !== null && $st['rel'] === 'made_of_any') return [$one('decomp_any', ['theme' => $topic, 'wholes' => [$topic]], [], 'derived')];
        if ($st !== null) {
            return [$one('decomp_step', ['theme' => $topic, 'wholes' => [$topic], 'items' => $st['items']], ['qty' => array_map(fn($q) => $q ?? 1, $st['qty'])], 'derived',
                array_map(fn($i) => "rita_relation:{$topic}|{$st['rel']}|{$i}", $st['items']))];
        }
        $needs = array_column($this->world->relations($topic, 'needs'), 'obj');
        if ($needs !== []) return [$one('holds_on', ['theme' => $topic, 'items' => $needs], [], 'known', array_map(fn($o) => "rita_relation:{$topic}|needs|{$o}", $needs))];
        $roots = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'decompose.material_roots' AND version = 1"), 'key_name');
        $material = array_filter($roots, fn($r) => $this->world->isa($topic, (string)$r)) !== [];
        $g = $this->world->genus($topic);
        if (!$material && $g !== null) return [$one('not_a_thing', ['theme' => $topic, 'genus' => $g], [], 'derived', ["rita_relation:{$topic}|is_a|{$g}"])];
        return [$one('no_relation', ['theme' => $topic], ['rel' => 'has_part'], 'unknown')];
    }

    /**
     * Понятия нет в графе. Слово есть в словаре (lex:<лемма>) — «знаю слово, но не знаю, что это»; слова нет — «не знаю
     * слова». И то и другое — с предложением научить.
     */
    private function notKnown(?string $topic, ?array $np): array
    {
        $word = is_string($topic) && str_starts_with($topic, 'lex:') ? substr($topic, 4) : (string)($np['head'] ?? '?');
        // Местоимение или «?» — не слово, о котором спрашивать («не знаю, что такое „я“»).
        if (in_array(mb_strtolower($word), ['я', 'меня', 'мне'], true)) return ['kind' => 'sys_text', 'roles' => [], 'values' => ['text' => 'Ты — мой собеседник. Расскажи о себе — я запомню'], 'status' => 'known', 'proof' => []];
        if (in_array(mb_strtolower($word), ['ты', 'он', 'она', 'оно', 'мы', 'вы', 'они', 'тебя', 'тебе', '?', ''], true)) return ['kind' => 'not_understood', 'roles' => [], 'values' => [], 'status' => 'unknown', 'proof' => []];
        $kind = is_string($topic) && str_starts_with($topic, 'lex:') ? 'word_known' : (($np['kind'] ?? '') === 'name' ? 'unknown_name' : 'unknown_word');
        // Голого понятия нет, но есть его виды («геометрическая точка», «точка перегиба») — слово понято как общее имя
        // видов (контейнер имени, Т6, D-291r): назвать виды и спросить, о каком речь, а не «не знаю, что это».
        if ($kind !== 'unknown_name' && ($np['mods'] ?? []) === [] && ($kinds = $this->world->kindsByHead(mb_strtolower($word))) !== []) {
            // Одинаковые имена из разных областей («контрольная точка» в пищевой безопасности и в гидравлике) — одно имя.
            $names = array_values(array_unique(array_map(fn($k) => $this->speak->phrase($k, 'nom'), $kinds)));
            $more = count($names) > 5 ? ' и другие' : '';
            $names = array_slice($names, 0, 5);
            $text = count($kinds) === 1
                ? "Знаю {$names[0]}: " . (string)($this->mem->value('SELECT note_ru FROM rita_essence WHERE concept = ? ORDER BY n LIMIT 1', [$kinds[0]]) ?? '') 
                : '«' . mb_strtoupper(mb_substr($word, 0, 1)) . mb_substr($word, 1) . '» — общее имя. Знаю такие: ' . ($more !== '' ? implode(', ', $names) : self::andList($names)) . $more . '. О какой речь?';
            return ['kind' => 'sys_text', 'roles' => [], 'values' => ['text' => rtrim(rtrim($text), ':. ')], 'status' => 'derived', 'proof' => array_map(fn($k) => "rita_concept:{$k}", array_slice($kinds, 0, 5))];
        }
        return ['kind' => $kind, 'roles' => [], 'values' => ['word' => $word], 'status' => 'unknown', 'proof' => []];
    }

    /**
     * Что значит признак или действие (Т6, D-291r): «древний» — ось «возраст», больше обычного; «греческий» — по связи
     * с Грецией; «брошенный» — по действию «бросить»; «вычислить» — действие или процесс картины мира; «таять» — что
     * с чем бывает (события); «являться» — глагол связи. → утверждение sys_text | null
     */
    private function wordMeaning(array $sit): ?array
    {
        $skip = ['значить', 'быть', 'это', 'такой', 'что', 'означать', 'называть'];
        $x = null;
        foreach (array_reverse((array)($sit['readings'] ?? [])) as $r) if (in_array($r['pos'] ?? '', ['ADJ', 'VERB'], true) && !in_array($r['lemma'], $skip, true)) { $x = $r; break; }
        if ($x === null || !is_string($x['lemma'] ?? null)) return null;
        $lemma = (string)$x['lemma'];
        $cap = '«' . mb_strtoupper(mb_substr($lemma, 0, 1)) . mb_substr($lemma, 1) . '»';
        $name = function (string $id, string $case = 'nom'): string {
            if (str_starts_with($id, 'lex:')) { $l = substr($id, 4); $f = $this->word->inflect($l, $case . '_sg') ?? $l; $an = $this->word->analyze($l); return array_filter($an, fn($a) => ($a['kind'] ?? '') === 'name') !== [] ? mb_strtoupper(mb_substr($f, 0, 1)) . mb_substr($f, 1) : $f; }
            if (str_starts_with($id, 'axis:')) return (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'adj.axis_name' AND version = 1 AND key_name = ?", [$id]) ?? substr($id, 5));
            return $this->world->concept($id) !== null ? $this->speak->phrase($id, $case) : $id;
        };
        $text = null; $proof = [];
        if (($x['pos'] ?? '') === 'ADJ') {
            $m = (new RitaAdjective($this->mem, $this->world, $this->word))->meaning($lemma);
            // Слово знакомо, а сущности нет — честно «знаю слово», а не «не поняла».
            if ($m === null) return ['kind' => 'word_known', 'roles' => [], 'values' => ['word' => $lemma], 'status' => 'unknown', 'proof' => []];
            $text = match ($m['kind']) {
                'axis' => "{$cap} — признак: " . $name((string)$m['id']) . ', ' . ['-1' => 'меньше обычного', '0' => 'его значение', '1' => 'больше обычного'][(string)($m['pole'] ?? 0)],
                'relational' => "{$cap} — признак по связи: относящийся к " . $name((string)$m['id'], 'dat'),
                'action' => "{$cap} — признак по действию «" . (string)$m['via'] . '»',
                'number' => "{$cap} — порядковое число: " . (string)$m['via'] . ' по счёту',
                'prop' => "{$cap} — свойство: " . $name((string)$m['id']),
                default => null,
            };
            $proof = ['rita_adj_axis:' . $lemma];
        } else {
            $m = $this->world->verbMeaning($lemma);
            if ($m === null) return ['kind' => 'word_known', 'roles' => [], 'values' => ['word' => $lemma], 'status' => 'unknown', 'proof' => []];
            $ess = function (string $id): string { $e = (string)($this->mem->value('SELECT note_ru FROM rita_essence WHERE concept = ? ORDER BY n LIMIT 1', [$id]) ?? ''); return $e === '' ? '' : mb_strtoupper(mb_substr($e, 0, 1)) . mb_substr($e, 1); };
            $text = match ($m['kind']) {
                'action' => "{$cap} — действие: " . (string)($this->world->concept((string)$m['id'])['head'] ?? $m['id']) . (($e = $ess((string)$m['id'])) !== '' ? ". {$e}" : ''),
                'process' => "{$cap} — действие; его ход и итог — " . $name((string)$m['id']) . (($e = $ess((string)$m['id'])) !== '' ? ". {$e}" : ''),
                'event' => (function () use ($cap, $m, $name) {
                    $v = substr((string)$m['id'], 5);
                    $subs = array_column($this->mem->rows('SELECT DISTINCT subj FROM rita_event WHERE verb = ? LIMIT 4', [$v]), 'subj');
                    return "{$cap} — то, что происходит в мире" . ($subs !== [] ? ': например, ' . ($this->word->inflect($v, '3s') ?? $v) . ' ' . self::andList(array_map(fn($s) => $name((string)$s), $subs)) : '');
                })(),
                'relation' => !empty($m['link']) ? "{$cap} — глагол-связка: при нём говорят, каков предмет или чем он является" : "{$cap} — глагол связи: так говорят, что одно " . (string)($this->mem->value('SELECT title_ru FROM rita_rel_type WHERE id = ?', [substr((string)$m['id'], 4)]) ?? 'связано с') . ' другого',
                'aux' => "{$cap} — вспомогательный глагол: он стоит при другом действии и говорит о его начале, возможности или виде",
                default => null,
            };
        }
        if ($text === null) return null;
        return ['kind' => 'sys_text', 'roles' => [], 'values' => ['text' => rtrim($text, '. ')], 'status' => 'derived', 'proof' => $proof];
    }

    /** Понятие из слова словаря без контейнера: lex:<лемма> → new:<лемма> с той же леммой (её формы уже известны). */
    private function graphConcept(array $np, string $src, array &$learned): ?string
    {
        $c = $np['concept'] ?? null;
        // Группа целиком может называть известный контейнер: «небесное тело», «думающая машина».
        $named = $this->world->findByName((string)($np['head'] ?? ''), array_map(fn($m) => $m['lemma'], $np['mods'] ?? []));
        if ($named !== null) return $named;
        if (is_string($c) && !str_starts_with($c, 'lex:') && $this->world->concept($c) === null) $c = 'lex:' . ($np['head'] ?? '');
        if (!is_string($c) || !str_starts_with($c, 'lex:')) return $c;
        $lemma = substr($c, 4);
        $row = $this->word->lemma($lemma);
        $class = match ($row['pos'] ?? '') { 'ADJ' => 'property', 'VERB' => 'action', default => 'object' };
        $id = 'new:' . $lemma;
        if ($this->world->concept($id) === null) {
            $this->world->newConcept($id, $class, $lemma, '', $row['gender'] ?? null, 'given', $src);
            $this->word->learnSense($lemma, $id, $class, 'given', $src);
            $learned[] = "rita_concept:{$id}";
        }
        return $id;
    }

    /** Форма перечисления должна выражать неопределённость, в том числе при продолжении диалога. */
    private function relationSpeechKind(string $rel, string $status, string $topic): string
    {
        if ($topic === self::SELF) return $rel;
        if (in_array($status, ['hypothesis', 'assumed', 'unknown'], true)) {
            if ($rel === 'can') return 'can_uncertain';
            if ($rel === 'has_part') return 'has_part_uncertain';
            if (in_array($rel, ['made_of', 'made_from', 'used_for'], true)) return $rel . '_uncertain';
        }
        return $status === 'given' && in_array($rel, ['can', 'made_of', 'made_from', 'used_for'], true) ? $rel . '_given' : $rel;
    }

    /**
     * Перечень связи без смешения уверенности: подтверждённые и сказанные значения — отдельным предложением,
     * гипотезы и допущения — отдельным, с оговоркой. Уверенная часть не прячется за «возможно».
     * @param list<array<string, mixed>> $rows строки RitaWorld::relations
     * @return list<array<string, mixed>> утверждения
     */
    private function relationListClaims(string $topic, string $rel, array $rows): array
    {
        $groups = ['known' => [], 'uncertain' => []];
        foreach ($rows as $r) {
            $status = RitaWorld::norm($r['status'] === 'self' ? 'hypothesis' : (string)$r['status']);
            $groups[in_array($status, ['known', 'derived', 'given'], true) ? 'known' : 'uncertain'][] = $r;
        }
        $out = [];
        foreach ($groups as $which => $items) {
            if ($items === []) continue;
            $status = array_reduce($items, fn($s, $r) => RitaWorld::worst($s, RitaWorld::norm($r['status'] === 'self' ? 'hypothesis' : (string)$r['status'])), $which === 'known' ? 'known' : 'hypothesis');
            $kind = $this->relationSpeechKind($rel, $status, $topic);
            $values = ['qty' => array_column($items, 'qty', 'obj')];
            if ($rel === 'needs') $values['need'] = $this->needWord(array_column($items, 'obj'));   // «нужна музыка», «нужны машины»
            $out[] = ['kind' => $kind, 'roles' => ['theme' => $topic, 'items' => array_column($items, 'obj')],
                'values' => $values, 'status' => $status,
                'proof' => array_values(array_unique(array_merge(...array_column($items, 'proof'))))];
        }
        return $out;
    }

    /** Утверждения о теме по одному виду связи: части, материал, назначение, умения, факт, соседи по роду. */
    private function relClaims(string $topic, string $rel, array $told): array
    {
        if ($rel === 'fact') {
            foreach ($this->world->facts($topic) as $e) {
                $id = 'fact:' . $e['n'];
                if (in_array($id, $told, true)) continue;
                return [['kind' => 'fact', 'roles' => ['theme' => $topic], 'values' => ['note' => $e['note_ru'], 'fact' => $id], 'status' => 'known', 'proof' => ["rita_essence:{$topic}#{$e['n']}"]]];
            }
            return [];
        }
        if ($rel === 'siblings') {
            if (in_array('siblings', $told, true)) return [];
            $sib = $this->world->siblings($topic, 4);
            $g = $this->world->genus($topic);
            return $sib === [] || $g === null ? [] : [['kind' => 'siblings', 'roles' => ['theme' => $topic, 'genus' => $g, 'items' => $sib], 'values' => [], 'status' => 'known', 'proof' => []]];
        }
        if (in_array($rel, $told, true)) return [];
        $rels = $this->world->relations($topic, $rel);
        if ($rels === []) return [];
        return $this->relationListClaims($topic, $rel, $rels);
    }

    /** Что ещё не рассказано о теме — первое по порядку таблицы предложений (порядок — данные rita_rel_type.ord). */
    private function nextOffer(string $topic, array $told, array $skip = []): ?string
    {
        if ($topic === self::SELF) return null;
        foreach (array_diff(['has_part', 'made_of', 'made_from', 'used_for', 'can', 'fact'], $skip) as $rel) {
            if ($rel === 'can' && $this->noCan($topic)) continue;   // наука и понятие не «умеют» — и предлагать нечего
            if ($this->relClaims($topic, $rel, $told) !== []) return $rel;
        }
        return null;
    }

    /** Понятие из родов, которые не «умеют» (данные no_can_genus: понятие, правило, наука; E-53, E-85). */
    private function noCan(string $topic): bool
    {
        foreach (array_column($this->dialogRules('no_can_genus'), 'key_name') as $g) if ($this->world->isa($topic, (string)$g)) return true;
        return false;
    }

    /** «1200 × 800 × 750»; принятые по умолчанию измерения не называются здесь — о них отдельная реплика. */
    private static function dimsText(array $dims, array $assumed): string
    {
        $keys = ['length', 'width', 'height'];
        $out = [];
        foreach ($dims as $i => $v) if (!in_array($keys[$i], $assumed, true)) $out[] = rtrim(rtrim(number_format($v, 1, ',', ''), '0'), ',');
        return implode(' × ', $out);
    }

    /** Род понятия: свой у контейнера или у его главного слова. */
    private function genderOfConcept(string $concept): ?string
    {
        $c = $this->world->concept($concept);
        if ($c === null) return null;
        return $c['gender'] ?? ($this->word->lemma((string)$c['head'])['gender'] ?? null);
    }

    /** Слой совместного назначения: «по назначению они работают вместе: …, чтобы …». */
    private function togetherClaims(string $a, string $b): array
    {
        $out = [];
        foreach (array_slice((new RitaSystem($this->mem, $this->world, $this->trace))->together($a, $b), 0, 2) as $t) {
            $out[] = ['kind' => 'together', 'roles' => [], 'values' => ['frame' => $t['frame'], 'acts' => self::orList($t['acts'])], 'status' => 'known', 'proof' => ["rita_together:{$t['scene']}"]];
        }
        return $out;
    }

    private function sayAs(array $ent): string
    {
        $c = $this->world->concept((string)$ent['concept']);
        return $c !== null && $c['head'] !== $ent['head'] && $this->word->lemma((string)$ent['head']) !== null ? 'lex:' . $ent['head'] : (string)$ent['concept'];
    }

    /** Что такое X: род с признаками, затем существенное, затем умения и части — по порядку типов связей. */
    private function describe(string $topic, string $depth): array
    {
        $out = [];
        $genus = $this->world->relations($topic, 'is_a')[0] ?? null;
        $propRows = $this->world->relations($topic, 'has_prop');
        $props = array_map(fn($r) => $r['obj'], $propRows);
        $c = $this->world->concept($topic);
        if ($genus !== null) {
            $status = $genus['status'] === 'self' ? 'hypothesis' : $genus['status'];
            $proof = $genus['proof'];
            foreach ($propRows as $p) {
                $status = RitaWorld::worst($status, $p['status'] === 'self' ? 'hypothesis' : $p['status']);
                $proof = [...$proof, ...$p['proof']];
            }
            $kind = $topic === self::SELF ? 'define_self' : (in_array($status, ['hypothesis', 'assumed', 'unknown'], true) ? 'define_uncertain' : 'define_genus');
            // Род называет среду, которой у явления нет («природное» у короткого замыкания), — вид по сущности (RitaAspect).
            $shown = ($this->aspect ??= new RitaAspect($this->mem, $this->world))->shownGenus($topic, (string)$genus['obj']);
            if ($shown !== $genus['obj']) $proof[] = "rita_aspect_genus:{$genus['obj']}|{$shown}";
            $out[] = ['kind' => $kind,
                'roles' => ['theme' => $topic, 'genus' => $shown, 'props' => $props],
                'values' => ['name' => (string)($c['head'] ?? '')], 'status' => $status, 'proof' => array_values(array_unique($proof))];
        }
        foreach ($this->world->essence($topic) as $e) {
            if ($e['kind'] === 'essential' && $topic !== self::SELF) { $out[] = ['kind' => 'essence', 'roles' => ['theme' => $topic], 'values' => ['note' => $e['note_ru']], 'status' => 'known', 'proof' => []]; break; }
        }
        foreach (['can', 'has_part', 'used_for'] as $rel) {
            if ($depth === 'define' && $rel !== 'can' && $topic !== self::SELF && $out !== []) continue;
            // Понятие, наука и правило не «умеют» (no_can_genus, E-53): «электрохимия умеет наблюдать» в определении не звучит.
            if ($rel === 'can' && $this->noCan($topic)) continue;
            $rels = $this->world->relations($topic, $rel);
            if ($rels === []) continue;
            foreach ($this->relationListClaims($topic, $rel, $rels) as $c) $out[] = $c;
            if ($depth === 'define') break;
        }
        if ($depth === 'full' && $topic !== self::SELF) {
            // Объёмное представление: место в картине мира, роли (питомец живёт с хозяевами в доме), события частей.
            $pc = $this->placeClaim($topic, $this->world->place($topic), 0);
            if ($genus !== null && $pc['kind'] === 'world_place') array_splice($out, 1, 0, [['kind' => 'world_place_pn'] + $pc]);
            if (($rc = $this->roleClaim($topic)) !== null) $out[] = $rc;
            $byPart = [];
            foreach ($this->world->eventsOf($topic) as $e) if ($e['part'] !== null && $this->world->causes($e['id']) !== []) $byPart[$e['part']][] = $e['id'];
            foreach (array_slice($byPart, 0, 1, true) as $part => $evs) {
                $v = ['a' => $this->ev($evs[0], $topic, 'pres', ['owner' => $topic]), 'acause' => $this->ev($this->world->causes($evs[0])[0], $topic)];
                if (isset($evs[1])) $v += ['b' => $this->ev($evs[1], $topic, 'pres', ['nosubj' => true]), 'bcause' => $this->ev($this->world->causes($evs[1])[0], $topic)];
                $out[] = ['kind' => 'part_events', 'roles' => ['theme' => $topic, 'part' => $part], 'values' => $v, 'status' => 'known', 'proof' => []];
            }
            if ($byPart === []) {
                // Своё событие понятия: что из него следует («после дождя появляются лужи…») или отчего оно бывает.
                foreach ($this->world->eventsOf($topic, false) as $e) {
                    if ($this->world->subjOf($e['id']) !== $topic) continue;
                    $effs = array_slice($this->world->effects($e['id']), 0, 3);
                    if ($effs !== []) { $out[] = $this->effectsClaim($e['id'], $topic); break; }
                    if ($this->world->causes($e['id']) !== []) { $out[] = $this->whenceClaim($e['id'], $topic); break; }
                }
            }
            foreach (['made_of', 'made_from', 'fact', 'siblings'] as $rel) foreach ($this->relClaims($topic, $rel, []) as $c) $out[] = $c;
        }
        if ($out === []) $out[] = ['kind' => 'no_relation', 'roles' => ['theme' => $topic], 'values' => ['rel' => 'is_a'], 'status' => 'unknown', 'proof' => []];
        return $out;
    }

    /** Событие для речи: участник, тема разговора (подставляется вместо рода), время и порядок слов. */
    private function ev(string $id, ?string $theme, string $tense = 'pres', array $extra = []): array
    {
        return ['ev' => $id, 'theme' => $theme, 'tense' => $tense] + $extra;
    }

    /**
     * Роли понятия одним предложением, жизнь — по первой роли, у которой она записана: «ещё кошка — питомец,
     * млекопитающее и домашнее животное: питомцы живут с хозяевами в доме».
     */
    private function roleClaim(string $topic): ?array
    {
        $roles = $this->world->roles($topic);
        if ($roles === []) return null;
        $life = null; $with = null; $place = null;
        foreach ($roles as $role) {
            $with = $this->world->relations($role, 'lives_with')[0]['obj'] ?? null;
            $place = $this->world->relations($role, 'lives_in')[0]['obj'] ?? null;
            if ($with !== null || $place !== null) { $life = $role; break; }
        }
        return ['kind' => 'role_life', 'roles' => array_filter(['theme' => $topic, 'items' => $roles, 'role' => $life, 'with' => $with, 'place' => $place]),
            'values' => [], 'status' => 'known', 'proof' => array_map(fn($r) => "rita_relation:{$topic}|is_a|{$r}", $roles)];
    }

    /** Что следует из события: «Когда идёт дождь, появляются лужи, мокнут животные и растут растения». */
    private function effectsClaim(string $ev, string $theme): array
    {
        $effs = array_slice($this->world->effects($ev), 0, 3);
        return ['kind' => 'effects', 'roles' => ['theme' => $theme], 'values' => ['cause' => $this->ev($ev, $theme),
            'effects' => array_map(fn($x) => $this->ev($x, null, 'pres', ['inv' => true]), $effs)],
            'status' => 'known', 'proof' => array_map(fn($x) => "rita_causal:{$ev}|{$x}", $effs)];
    }

    /** Откуда бывает событие: оно и его причины; причина с тем же участником — без повтора («яблоки падают, когда созревают»). */
    private function whenceClaim(string $ev, ?string $theme): array
    {
        $subj = $this->world->subjOf($ev);
        // Участник, уже названный (в самом событии или в предыдущей причине), второй раз не повторяется.
        $causes = [];
        $prev = $subj;
        // Причины работы — не происхождение: «велосипед едет, когда колесо появляется» — неверно. События появления в
        // причинах говорятся, только если и само следствие — появление («город появляется, когда возникает земледелие»).
        $origin = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'lineage.verbs' AND version = 1"), 'key_name');
        $isOrigin = fn(string $e) => in_array(explode('/', (string)($this->world->event($e)['verb'] ?? ''))[0], $origin, true);
        $list = $this->world->causes($ev);
        if (!$isOrigin($ev)) $list = array_values(array_filter($list, fn($c) => !$isOrigin($c))) ?: $list;
        // Частный случай — не причина: «деталь ломается, когда вал ломается» — вал и есть деталь. То же действие у вида
        // участника (участник причины — вид участника следствия) — пример, а не ответ на «почему» (D-470r).
        $verb0 = fn(string $e) => explode('/', (string)($this->world->event($e)['verb'] ?? ''))[0];
        $list = array_values(array_filter($list, fn($c) => !($verb0($c) !== '' && $verb0($c) === $verb0($ev) && ($cs = $this->world->subjOf($c)) !== null
            && $cs !== $subj && $subj !== null && isset($this->world->ancestors((string)$cs)[$subj])))) ?: $list;
        foreach ($list as $k => $c) {
            $cs = $this->world->subjOf($c);
            $causes[] = $this->ev($c, $theme, 'pres', $cs === $subj || ($k > 0 && $cs === $prev) ? ['nosubj' => true] : []);
            $prev = $cs;
        }
        return ['kind' => 'whence', 'roles' => ['theme' => $theme], 'values' => ['effect' => $this->ev($ev, $theme), 'causes' => $causes],
            'status' => 'known', 'proof' => array_map(fn($c) => "rita_causal:{$c}|{$ev}", $list)];
    }

    /** Место в картине мира: ближайшие роды (не больше $max) и первая сфера; корень — мир. */
    private function placeClaim(string $topic, array $pl, int $max): array
    {
        $sphere = $pl['spheres'][0] ?? null;
        $kind = $sphere === null ? 'world_root' : ($sphere === 'obj:world' ? 'world_top' : ($max > 0 && $pl['genera'] !== [] ? 'world_path' : 'world_place'));
        return ['kind' => $kind, 'roles' => ['theme' => $topic, 'items' => array_slice($pl['genera'], 0, $max), 'sphere' => $sphere, 'root' => 'obj:world'],
            'values' => [], 'status' => 'known', 'proof' => []];
    }

    private static function exprText(array $sit): string
    {
        return (string)($sit['expr_text'] ?? '');
    }

    /** Признаки утверждения для таблицы speak.construction. */
    private static function flat(array $c): array
    {
        return ['kind' => $c['kind'], 'status' => $c['status'], 'act' => $c['act'], 'move' => $c['move'], 'times' => $c['times'],
            'ritual' => $c['values']['ritual'] ?? 'none', 'items' => count((array)($c['roles']['items'] ?? [])),
            'props' => count((array)($c['roles']['props'] ?? [])), 'theme' => $c['roles']['theme'] ?? 'none',
            'genus' => $c['roles']['genus'] ?? 'none', 'rel' => $c['values']['rel'] ?? 'none',
            'count' => (int)(($c['values']['count'] ?? [1])[0] ?? 1), 'ack' => (int)($c['values']['ack'] ?? 0),
            'cmp' => $c['values']['cmp'] ?? 'none', 'daypart' => $c['daypart'] ?? 'unknown', 'lang' => $c['values']['lang_flag'] ?? 'none'];
    }
}
