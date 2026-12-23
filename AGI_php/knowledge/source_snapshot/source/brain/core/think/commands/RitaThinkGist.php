<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../ports/RitaPorts.php';

/**
 * Часть цикла мышления (RitaThink): разговор о произведении через базу смысла (D-295r) и нейросетевой слой-советчик
 * (D-297r). Вынесено из RitaThink, чтобы ядро делилось по стадиям, а не росло одним файлом (L-84).
 */
trait RitaThinkGist
{
    /** Порты модулей: нейросетевой слой ядро зовёт только через порт neural (D-299r). */
    private ?RitaPorts $ports = null;
    /** Гипотеза слоя, принятая в этой реплике, — ответ говорит «предполагаю». */
    private ?array $assumed = null;

    /**
     * Советчик через порт: лучшая гипотеза, которую подтвердило ядро (поле accepted), или null. Слой выключен строкой
     * rita_order neural.on или RITA_NEURAL=off — пусто, ядро отвечает как без него.
     */
    private function advise(string $purpose, array $request): ?array
    {
        $this->ports ??= new RitaPorts($this->mem, $this->word, $this->world);
        return $this->ports->port('neural')->call(['purpose' => $purpose, 'request' => $request])['accepted'][0] ?? null;
    }

    /**
     * Разговор о произведении из базы смысла (RitaGist, D-295r). Свободная речь: сначала ссылки памяти — название
     * произведения в реплике, указание («она», «там») или главная сущность произведения разговора, текст после двоеточия;
     * затем намерение кодом (RitaIntentCode: реплика → код через картину мира → ближайший каркас gist). Книга из кратких
     * содержаний или прочитанного сначала кодируется в смысл; ответ — декодированием кодов.
     */
    private function gistTalk(string $session, string $text): ?array
    {
        $ord = fn(string $t) => array_column($this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$t]), 'dir', 'key_name');
        $gist = new RitaGist($this->mem, $this->world, new RitaTextEntities($this->mem, $this->world, $this->word), new RitaProcessAbstract($this->mem, $this->world),
            fn(string $c, string $k, string $n = 'sg', array $mods = []) => $this->speak->phrase($c, $k, $n, $mods), $this->word);
        $head = $text; $src = null;
        if (($p = mb_strpos($text, ':')) !== false && mb_strlen(trim(mb_substr($text, $p + 1))) > 200) { $head = mb_substr($text, 0, $p); $src = trim(mb_substr($text, $p + 1)); }
        // Оболочка, опечатки, разговорные формы («слушай, а можешь перескжи…») — общий слой понимания (RitaComprehend).
        if ($src === null && mb_strlen($head) < 300) { try { $head = (string)($this->comprehend()->intent($head)['fixed'] ?? $head); } catch (Throwable) { } }
        $ic = new RitaIntentCode($this->mem, $this->world, $this->word);
        // Ответ на уточнение «Ты хочешь X или Y?» — выбор и обучение весов каркасов.
        $pend = json_decode((string)($this->wmGet($session, 'gist_ask') ?: ''), true);
        if (is_array($pend) && ($pend['options'] ?? []) !== []) {
            $this->wmSet($session, 'gist_ask', 'ask', 0, '');
            $names = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'intent.name' AND version = 1"), 'dir', 'key_name');
            $low = mb_strtolower($head); $chosen = null;
            foreach ($pend['options'] as $i => $o) {
                $nm = mb_strtolower((string)($names[$o] ?? $o));
                $stems = array_filter(preg_split('/[^\p{L}]+/u', $nm) ?: [], fn($x) => mb_strlen($x) >= 4);
                foreach ($stems as $st) if (str_contains($low, mb_substr($st, 0, 5))) { $chosen = $o; break 2; }
                if (preg_match('/^(перв|1)/u', $low) && $i === 0 || preg_match('/^(втор|2)/u', $low) && $i === 1) { $chosen = $o; break; }
            }
            if ($chosen === null) { $r = $ic->match('gist', $ic->encode($head, ['ref:ctx'])); foreach ($r as $x) if (in_array($x['intent'], $pend['options'], true)) { $chosen = $x['intent']; break; } }
            if ($chosen !== null && ($pend['work'] ?? '') !== '') {
                $rej = array_values(array_diff($pend['options'], [$chosen]))[0] ?? null;
                $ic->learn('gist', (array)$pend['code'], $chosen, $rej);
                $gist0 = new RitaGist($this->mem, $this->world, new RitaTextEntities($this->mem, $this->world, $this->word), new RitaProcessAbstract($this->mem, $this->world),
                    fn(string $c, string $k, string $n = 'sg', array $mods = []) => $this->speak->phrase($c, $k, $n, $mods), $this->word);
                return ['reply' => $gist0->answer((string)$pend['work'], $chosen, (int)($pend['size'] ?? 5)), 'work' => (string)$pend['work']];
            }
        }
        $lem = [];
        foreach (preg_split('/[^\p{L}-]+/u', mb_strtolower($head), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $w) { $lem[$w] = true; foreach ($this->word->analyze($w) as $a) $lem[(string)$a['lemma']] = true; }
        $kinds = $ord('gist.work');
        $kind = null; foreach ($lem as $l => $_) if (isset($kinds[$l])) { $kind = $kinds[$l]; break; }
        $pron = array_intersect_key($ord('gist.pron'), $lem) !== [];
        // Ссылки памяти.
        $refs = []; $work = null; $title = null; $found = null;
        $utter = ' ' . $gist->norm($head) . ' ';
        if ($src !== null) $refs[] = 'ref:text';
        else {
            $cands = [];
            foreach ($this->mem->rows('SELECT work, title FROM rita_gist_work') as $r) $cands[] = ['gist', (string)$r['work'], (string)$r['title']];
            foreach ($this->mem->rows("SELECT id, title FROM rita_book WHERE plot IS NOT NULL AND plot <> ''") as $r) $cands[] = ['book', (string)$r['id'], (string)$r['title']];
            foreach ($this->mem->rows('SELECT id, title FROM rita_reading WHERE title IS NOT NULL') as $r) $cands[] = ['reading', (string)$r['id'], (string)$r['title']];
            usort($cands, fn($a, $b) => mb_strlen($b[2]) <=> mb_strlen($a[2]));
            foreach ($cands as $c) { $nt = $gist->norm($c[2]); if (mb_strlen($nt) >= 3 && str_contains($utter, ' ' . $nt . ' ')) { $found = $c; $refs[] = 'ref:title'; break; } }
            $last = $this->wmGet($session, 'gist_work') ?: null;
            if ($found === null && $last !== null) {
                if ($pron || $kind !== null) $refs[] = 'ref:ctx';
                foreach ($this->mem->rows("SELECT ref FROM rita_gist_ent WHERE work = ? AND role IN ('hero', 'main')", [$last]) as $e) {
                    $h = $this->world->concept((string)$e['ref']) !== null ? (string)$this->world->concept((string)$e['ref'])['head'] : (string)preg_replace('/^[a-z]+:/', '', (string)$e['ref']);
                    if (isset($lem[mb_strtolower($h)])) { $refs[] = 'ref:ent'; break; }
                }
            }
            if ($refs === [] && $kind !== null) $refs[] = 'ref:kind';   // назван вид произведения, но не какое
        }
        if ($refs === []) return null;
        // Несколько просьб в одной реплике («перескажи коротко и скажи, кто герой») — по частям, каждая своим кодом.
        $segs = [$head];
        foreach (array_keys($ord('gist.and')) as $sep) { $nx = []; foreach ($segs as $sg) array_push($nx, ...explode($sep, $sg)); $segs = $nx; }
        $segs = array_values(array_filter(array_map('trim', $segs), fn($x) => mb_strlen($x) >= 3));
        $wants = [];
        foreach ($segs as $sg) { $uu = $ic->understand('gist', $sg, $refs); if ($uu['intent'] !== null && !in_array($uu['intent'], array_column($wants, 'intent'), true)) $wants[] = $uu; }
        $u = $ic->understand('gist', $head, $refs);
        // Ни один каркас не набрал порога — спросить советчика; принимается только гипотеза, которую проверило ядро.
        if ($u['intent'] === null && $wants === [] && ($h = $this->advise('intent', ['domain' => 'gist', 'code' => $u['code']])) !== null) {
            $u['intent'] = $h['value'];
            $this->assumed = $h;
        }
        if ($u['intent'] === null && $wants === []) return null;
        if ($u['intent'] === null) $u = $wants[0];
        // Вопрос со словом «история», «книга» — ещё не просьба о произведении: спрашиваем только на просьбу.
        if ($refs === ['ref:kind'] && $this->dialogLive && ($this->dialogMain()['kind'] ?? '') !== 'request') return null;
        // Намерение, при котором вид без названия — вопрос о мире (данные gist.kind_world, E-81): «Почему книга переводится…?»
        if ($refs === ['ref:kind'] && isset($ord('gist.kind_world')[(string)$u['intent']])) return null;
        if ($refs === ['ref:kind']) return ['reply' => 'Какое произведение? Назови его или дай текст после двоеточия — запомню суть и расскажу.'];
        if ($src !== null) {
            $title = trim((string)preg_replace('/\s+/u', ' ', $head)) ?: mb_substr($src, 0, 60);
            $work = 'text:' . substr(md5($src), 0, 12);
            RitaKnow::after($this->mem, $this->world, $gist, $gist->read($src, $work, $title, $kind ?? 'text'), $title, $kind ?? 'text', fn() => $this->knowInfer());
        } elseif ($found !== null) {
            [$from, $id, $title] = $found;
            $work = $from === 'gist' ? $id : $from . ':' . $id;
            if ($gist->work($work) === null) {
                $body = $from === 'book' ? (string)$this->mem->value('SELECT plot FROM rita_book WHERE id = ?', [$id])
                    : implode(' ', array_column($this->mem->rows('SELECT text FROM rita_reading_sentence WHERE book = ? ORDER BY n', [$id]), 'text'));
                RitaKnow::after($this->mem, $this->world, $gist, $gist->read($body, $work, $title, 'book'), $title, 'book', fn() => $this->knowInfer());
            }
        } else $work = (string)$this->wmGet($session, 'gist_work');
        $size = 5;
        foreach ($ord('gist.size') as $k => $v) if (isset($lem[$k])) $size = (int)$v;
        foreach (array_keys($ord('gist.unit')) as $un) if (preg_match('/(\d+)\s+' . preg_quote((string)$un, '/') . '/iu', $head, $m)) $size = max(1, min(20, (int)$m[1]));
        // Глаголы вопроса (кроме глаголов каркаса намерения) — ось «действие» внимания по фактам.
        $frameActs = array_column($this->mem->rows("SELECT val FROM rita_intent_frame WHERE domain = 'gist' AND axis = 'act'"), 'val');
        $verbs = array_values(array_unique(array_filter(array_map(fn($a) => substr($a, 5), array_filter($u['code']['act'], fn($a) => str_starts_with($a, 'verb:') && !in_array($a, $frameActs, true))))));
        $w = $gist->work($work);
        $name = $title ?? (string)($w['title'] ?? '');
        // Неоднозначность — вопрос, а не тихий выбор: два каркаса почти равны и это одна просьба.
        $rk = $u['ranked'];
        if (count($wants) < 2 && count($rk) >= 2 && $rk[1]['score'] >= 1.0 && $rk[0]['score'] - $rk[1]['score'] < 0.25) {
            $names = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'intent.name' AND version = 1"), 'dir', 'key_name');
            $this->wmSet($session, 'gist_ask', 'ask', 0, json_encode(['options' => [$rk[0]['intent'], $rk[1]['intent']], 'code' => $u['code'], 'work' => $work, 'size' => $size], JSON_UNESCAPED_UNICODE));
            return ['reply' => 'Уточни: ' . ($names[$rk[0]['intent']] ?? $rk[0]['intent']) . ' или ' . ($names[$rk[1]['intent']] ?? $rk[1]['intent']) . '?', 'work' => $work];
        }
        $gist->assumed = false;
        $parts = [];
        foreach (count($wants) >= 2 ? array_slice($wants, 0, 3) : [$u] as $uu) {
            $r1 = $gist->answer($work, (string)$uu['intent'], $size, $verbs);
            if ($uu['intent'] === 'tell' && $name !== '' && !str_starts_with($work, 'text:')) $r1 = '«' . $name . '». ' . $r1;
            $parts[] = $r1;
        }
        $reply = implode("\n", array_filter($parts));
        // Допущение проговаривается: часть ролей выведена по смыслу, в тексте не названа.
        if ($gist->assumed) $reply .= "\nДопущение: кто действовал — в части событий я восстановила по смыслу, в тексте это не названо.";
        return ['reply' => $reply !== '' ? $reply : 'Суть этого я не уловила.', 'work' => $work, 'intent' => $u];
    }
}
