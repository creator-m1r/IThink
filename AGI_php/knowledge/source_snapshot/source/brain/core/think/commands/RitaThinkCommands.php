<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: Команды: сцена процесса, абстракция и плеер, продолжение сцены, чтение текста.
 * Методы класса RitaThink, вынесенные по смыслу (D-297r); свойства и конструктор — в RitaThink.php.
 */
trait RitaThinkCommands
{
    /**
     * Процесс из слоёв смысла (D-294r): префикс реплики — данные scene.cmd («что будет, если», «разбери процесс»). Сцена
     * собирается всегда; если в ней есть процесс мира — ответ его исходом, иначе — системы, действия, пространство, время.
     */
    private function processSceneCommand(string $text): ?array
    {
        $body = null;
        foreach (array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'scene.cmd' AND version = 1 ORDER BY n"), 'key_name') as $p)
            if (preg_match('/^\s*' . preg_quote((string)$p, '/') . '\s*[:,—-]?\s*(.+?)\??$/isu', $text, $m)) { $body = trim($m[1]); $cond = str_contains((string)$p, 'если'); break; }
        if ($body === null || $body === '') return null;
        // «Что будет, если спрос упадёт?» — условие о событии картины мира с последствиями: отвечает причинная сеть, а не
        // сцена падения тела (D-471r). Сцена остаётся для физики без причинных связей («если камень упадёт с крыши»).
        if (($cond ?? false) && $this->whatIf($text) !== null) return null;
        $ps = new RitaProcessScene($this->mem, $this->world, $this->word);
        $sc = $ps->build($body, null, [], $cond ?? false);
        // «Что будет, если…» без процесса в сцене — не сцена: отвечают системы и связи, а не пустой разбор (L-144).
        if (($cond ?? false) && ($sc['processes'] ?? []) === []) return null;
        // Прямой путь воображения: сцена сжимается в абстракцию долговременной памяти (D-295r).
        (new RitaProcessAbstract($this->mem, $this->world))->compress($sc, $body);
        return ['reply' => $ps->narrate($sc), 'scene' => ['id' => $sc['id'], 'env' => $sc['env'], 'processes' => $sc['processes']]];
    }

    /**
     * Процессы как система систем (D-295r, Rita/docs/60-PROCESS-ABSTRACTION.md): префикс — данные abstract.cmd.
     *   analogy — общая схема двух процессов и пары величин; dynamics — состояния и роли сущности; consequences — цепь
     *   причин; play — плеер воображения: текст → абстракция в память → обратно в 3D-сцену; memory — что в памяти.
     */
    private function abstractCommand(string $text): ?array
    {
        $kind = null; $body = '';
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'abstract.cmd' AND version = 1 ORDER BY n") as $r)
            if (preg_match('/^\s*' . preg_quote((string)$r['key_name'], '/') . '\s*[:,—-]?\s*(.*?)\s*[?.!]?$/isu', $text, $m)) { $kind = (string)$r['dir']; $body = trim($m[1]); break; }
        if ($kind === null) return null;
        $abs = new RitaProcessAbstract($this->mem, $this->world);
        $nm = fn(string $c) => $this->world->concept($c) !== null ? $this->speak->phrase($c, 'nom') : (string)preg_replace('/^[a-z]+:/', '', $c);
        $cap = fn(string $s) => mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1);
        switch ($kind) {
            case 'analogy': {
                $two = preg_split('/\s+и\s+/u', $body, 2);
                if (count($two) < 2) return ['reply' => 'Назови два процесса: «Что общего у разрыва троса и плавления льда?»'];
                [$a, $b] = [$abs->find($two[0]), $abs->find($two[1])];
                // Не процессы, а предметы («что общего у стола и стула»): отвечает обычное сравнение.
                if ($a === null || $b === null) return null;
                $an = $abs->analogy($a, $b);
                if ($an === []) return ['reply' => $cap($abs->name($a)) . ' и ' . $abs->name($b) . ' в дереве процессов не сходятся.'];
                $out = [];
                foreach ($an as $x) {
                    $s = 'Оба — ' . $x['name'] . ': ' . $x['note'];
                    if ($x['pairs'] !== []) $s .= '. Соответствие: ' . implode('; ', array_map(fn($p) => $abs->symTitle($a, $p['a']) . ' ↔ ' . $abs->symTitle($b, $p['b']), $x['pairs']));
                    $out[] = $s . '.';
                }
                return ['reply' => implode("\n", $out)];
            }
            case 'dynamics': {
                $c = $this->world->findByName(mb_strtolower(preg_replace('/^(с|со)\s+/u', '', $body)), []) ?? $this->world->anyByHead(mb_strtolower($body));
                if ($c === null) foreach (preg_split('/[^\p{L}]+/u', mb_strtolower($body), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $w) foreach (array_unique(array_merge([$w], array_column($this->word->analyze($w), 'lemma'))) as $lm) if (($c = $this->world->findByName((string)$lm, []) ?? $this->world->anyByHead((string)$lm)) !== null) break 2;
                if ($c === null) return ['reply' => 'Не знаю, о чём ты: «' . $body . '».'];
                $d = $abs->entityDynamics($c);
                $out = [];
                foreach ($d['states'] as $s) $out[] = $s['from'] . ' → ' . $s['to'] . ' (' . $abs->name($s['process']) . ': ' . $s['cond_ru'] . ($s['via'] !== $c ? ', как у рода ' . $nm($s['via']) : '') . ')';
                $by = [];
                foreach ($d['roles'] as $r) $by[$abs->name($r['process'])][] = $r['title'];
                $roles = array_map(fn($p, $ts) => $p . ' (' . implode(', ', array_unique($ts)) . ')', array_keys($by), $by);
                $und = array_map([$abs, 'name'], $d['undergoes']);
                if ($out === [] && $roles === [] && $und === []) return ['reply' => 'О динамике «' . $nm($c) . '» пока не знаю: нет состояний и процессов.'];
                return ['reply' => $cap($nm($c)) . ': ' . implode('; ', array_filter([$out !== [] ? 'состояния — ' . implode('; ', $out) : '', $roles !== [] ? 'участвует в процессах — ' . implode(', ', $roles) : '', $und !== [] ? 'претерпевает — ' . implode(', ', $und) : ''])) . '.'];
            }
            case 'consequences': {
                $p = $abs->find($body);
                if ($p === null) return ['reply' => 'Не знаю процесса «' . $body . '».'];
                $ch = $abs->consequences($p);
                $word = ['causes' => 'вызывает', 'enables' => 'делает возможным', 'prevents' => 'предотвращает'];
                if ($ch === []) return ['reply' => 'Следствий процесса «' . $abs->name($p) . '» в картине мира нет.'];
                $by = [];
                foreach ($ch as $x) $by[$abs->name($x['from']) . ' ' . $word[$x['rel']]][] = $abs->name($x['to']);
                return ['reply' => $cap(implode('; ', array_map(fn($k, $v) => $k . ': ' . implode(', ', $v), array_keys($by), $by))) . '.'];
            }
            case 'memory': {
                $rows = $abs->memory(10);
                if ($rows === []) return ['reply' => 'В долговременной памяти процессов пока нет: спроси «Что будет, если …?» или «Проиграй: …».'];
                return ['reply' => implode("\n", array_map(fn($r) => $cap($abs->name($r['process'])) . ' (' . implode(' → ', array_map([$abs, 'name'], $r['schemas'])) . '): ' . implode(', ', array_map(fn($k, $v) => $k . ' — ' . $nm((string)$v), array_keys($r['roles']), $r['roles'])) . ($r['outcome'] !== '' ? '; исход — ' . explode(':', $r['outcome'], 2)[1] : '') . '; примеров ' . $r['seen'], $rows))];
            }
            case 'play': {
                if ($body === '') return ['reply' => 'Что проиграть? «Проиграй: эвакуатор тянет застрявшую машину тросом».'];
                $ps = new RitaProcessScene($this->mem, $this->world, $this->word);
                $sc = $ps->build($body);
                $ids = $abs->compress($sc, $body);
                if ($ids === []) return ['reply' => 'Процесса мира в этом не вижу — абстракции нет.' . "\n" . $ps->narrate($sc)];
                $player = new RitaPlayer($this->mem, $this->world, $this->imagine(), $abs, new RitaRepr($this->mem, $this->world));
                $r = $player->play($ids[0]);
                return ['reply' => $player->narrate($r), 'imagine' => $r['scene']];
            }
        }
        return null;
    }

    /**
     * Вопрос о прошлой сцене этого разговора (память динамики, D-294r): «Что стало с тросом?», «Когда?», «Где машина?» —
     * ответ из фрагментов сцены (rita_pscene_part), без пересчёта. Сущность вопроса должна быть в сцене.
     */
    private function sceneFollowup(string $session, string $text): ?array
    {
        if (!str_contains($text, '?')) return null;
        $sid = $this->wmGet($session, 'pscene');
        if ($sid === null || $sid === '') return null;
        $parts = $this->mem->rows('SELECT layer, ref, data FROM rita_pscene_part WHERE scene = ? ORDER BY n', [$sid]);
        if ($parts === []) return null;
        $low = mb_strtolower($text);
        $stems = array_map(fn($w) => mb_substr($w, 0, 4), preg_split('/[^\p{L}]+/u', $low, -1, PREG_SPLIT_NO_EMPTY) ?: []);
        $hit = null;
        foreach ($parts as $p) if (in_array($p['layer'], ['entity', 'process'], true)) {
            $c = $this->world->concept((string)$p['ref']);
            $head = $c !== null ? (string)$c['head'] : (string)preg_replace('/^[a-z]+:/', '', (string)$p['ref']);
            $title = $p['layer'] === 'process' ? '' : $head;
            if ($title !== '' && in_array(mb_substr($title, 0, 4), $stems, true)) { $hit = (string)$p['ref']; break; }
            // Роль процесса по слову («трос» — word:трос).
            foreach (json_decode((string)$p['data'], true)['roles'] ?? [] as $role => $rid) {
                $rh = $this->world->concept((string)$rid) !== null ? (string)$this->world->concept((string)$rid)['head'] : (string)preg_replace('/^[a-z]+:/', '', (string)$rid);
                if (in_array(mb_substr($rh, 0, 4), $stems, true)) { $hit = (string)$rid; break 2; }
            }
        }
        if ($hit === null) return null;
        $name = $this->world->concept($hit) !== null ? (string)$this->world->concept($hit)['head'] : (string)preg_replace('/^[a-z]+:/', '', $hit);
        // Та же сущность под другим смыслом слова («машина» — механизм и автомобиль, выбранный ролью процесса).
        $same = array_merge([$hit], array_column($this->mem->rows('SELECT concept FROM rita_sense WHERE lemma = ?', [$name]), 'concept'));
        $says = [];
        foreach ($parts as $p) {
            $d = json_decode((string)$p['data'], true) ?: [];
            if ($p['layer'] === 'outcome' && ($d['kind'] ?? '') === 'state' && str_contains(mb_strtolower((string)$d['text']), mb_substr($name, 0, 4))) $says[] = 'Через ' . RitaDynamics::fmt((float)$d['t']) . ' с ' . $d['text'];
            if ($p['layer'] === 'space' && in_array((string)$p['ref'], $same, true) && isset($d['end']) && (str_starts_with($low, 'где') || str_contains($low, ' где'))) $says[] = mb_strtoupper(mb_substr($name, 0, 1)) . mb_substr($name, 1) . ' — в точке (' . implode('; ', array_map(fn($v) => RitaDynamics::fmt((float)$v), $d['end'])) . ') м' . (($d['path'] ?? []) !== [] ? ', начинала в (' . implode('; ', array_map(fn($v) => RitaDynamics::fmt((float)$v), $d['start'])) . ')' : '');
        }
        // «Где …?» — только положение.
        if (str_starts_with($low, 'где') && ($pl = array_values(array_filter($says, fn($x) => str_contains($x, 'в точке')))) !== []) {
            $moved = array_values(array_filter($pl, fn($x) => str_contains($x, 'начинала')));
            $says = [$moved[0] ?? $pl[0]];   // одна сущность под двумя смыслами — одно место, сдвинутое — последнее
        }
        if ($says === []) $says[] = 'В той сцене с «' . $name . '» ничего не менялось';
        return ['reply' => mb_strtoupper(mb_substr($says[0], 0, 1)) . mb_substr(implode('. ', $says), 1) . '.', 'scene' => ['id' => $sid]];
    }

    /**
     * Команда чтения текста (Т6): «Разбери текст: …», «Что ты поняла из текста: …» (префиксы — данные text.read_cmd).
     * Ответ — сущности текста, свойства, «кто — что делает — с чем», и чего Рита не знает. → {reply, entities} | null
     */
    private function readTextCommand(string $text): ?array
    {
        $body = null;
        foreach (array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'text.read_cmd' AND version = 1 ORDER BY n"), 'key_name') as $p)
            if (preg_match('/^\s*' . preg_quote((string)$p, '/') . '\s*[:—-]\s*(.+)$/isu', $text, $m)) { $body = trim($m[1]); break; }
        if ($body === null || $body === '') return null;
        $r = (new RitaTextEntities($this->mem, $this->world, $this->word))->read($body);
        $name = fn(?string $id, string $head) => $id !== null && $this->world->concept($id) !== null ? $this->speak->phrase($id, 'nom') : $head;
        $ents = []; $props = []; $acts = []; $unknown = []; $refName = [];
        foreach ($r['sentences'] as $s) {
            foreach ($s['entities'] ?? [] as $e) {
                if ($e['how'] === 'unknown') { $unknown[$e['head']] = true; continue; }
                if (in_array($e['how'], ['pointer', 'idiom', 'number'], true)) continue;
                $n = $e['how'] === 'name' ? $e['head'] : $name($e['id'], $e['head']);
                $ents[$e['id'] ?? $e['head']] = $n; $refName[$e['id'] ?? ''] = $n;
                foreach ($e['props'] as $p) if ($p['kind'] !== 'unknown') $props[$n][] = $p['kind'] === 'class' ? $name((string)$p['id'], (string)$p['word']) : (string)$p['word'];
            }
            foreach ($s['frames'] ?? [] as $f) {
                // Без деятеля или связка «быть» без дополнения — не событие текста.
                if ($f['subj'] === null || ($f['obj'] === [] && in_array($f['action'], ['быть', 'являться'], true))) continue;
                $who = $f['subj'] !== null ? ($refName[$f['subj']] ?? $f['subj']) : '—';
                $what = implode(', ', array_map(fn($o) => $refName[$o] ?? $o, $f['obj']));
                $acts[] = "{$who} — {$f['action']}" . ($what !== '' ? " — {$what}" : '');
            }
        }
        $parts = [];
        if ($ents !== []) $parts[] = 'Сущности: ' . implode(', ', array_slice(array_values(array_unique($ents)), 0, 12));
        if ($props !== []) $parts[] = 'Свойства: ' . implode('; ', array_slice(array_map(fn($k, $v) => $k . ' — ' . implode(', ', array_unique($v)), array_keys($props), $props), 0, 8));
        if ($acts !== []) $parts[] = 'Кто что делает: ' . implode('; ', array_slice(array_values(array_unique($acts)), 0, 6));
        if ($unknown !== []) $parts[] = 'Пока не знаю: ' . implode(', ', array_slice(array_keys($unknown), 0, 8));
        $st = $r['stats'];
        $pc = fn($a, $b) => $b ? (int)round(100 * $a / $b) : 100;
        $reply = 'Поняла так. ' . implode('. ', $parts) . '. ' . ($unknown !== [] ? 'Расскажешь, что я не знаю? ' : '') . 'Понято: сущности ' . $pc($st['known'], $st['entities']) . ' %, признаки ' . $pc($st['props_known'], $st['props']) . ' %, действия ' . $pc($st['actions_known'], $st['actions']) . ' %.';
        return ['reply' => $reply, 'entities' => $r];
    }
}
