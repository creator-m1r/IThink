<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: Масштаб и смысл слова: слой собеседника, та же величина, контекст значения.
 * Методы класса RitaThink, вынесенные по смыслу (D-297r); свойства и конструктор — в RitaThink.php.
 */
trait RitaThinkScale
{
    /**
     * Ответ в слое контекста: в слое мельче или крупнее мира человека («посмотри под микроскопом», слой атомов) к ответу о
     * предмете добавляется знание его контейнера именно в этом слое: «В слое «атомы и молекулы»: водород, кислород».
     */
    private function inScale(string $session, array $r): array
    {
        $ctx = $this->scaleOf($session);
        if ($ctx === RitaScale::DEFAULT || in_array($r['query'] ?? '', ['scale_set', 'math', 'math_confirmed'], true) || ($r['reply'] ?? '') === '') return $r;
        $topic = null;
        foreach ((array)($r['claims'] ?? []) as $c) foreach ((array)($c['roles'] ?? []) as $v) if (is_string($v) && str_starts_with($v, 'obj:')) { $topic = $v; break 2; }
        if ($topic === null) return $r;
        $view = $this->scale()->view($topic, $ctx);
        $names = array_values(array_unique(array_map(fn($x) => $x['name'] . ($x['qty'] !== null && $x['qty'] !== '' && $x['qty'] !== '1' ? ' (' . $x['qty'] . ')' : ''), array_filter($view['here'], fn($x) => $x['scale'] === $ctx && $x['rel'] !== 'lacks'))));
        $item = $names === []
            ? ['kind' => 'scale_empty', 'values' => ['title' => $this->scale()->title($ctx)]]
            : ['kind' => 'scale_facts', 'values' => ['title' => $this->scale()->title($ctx), 'facts' => implode(', ', array_slice($names, 0, 8))]];
        $text = (new RitaSpeak($this->word, $this->world, $this->branch, $this->mem, new RitaTrace()))->realize($item['kind'], ['kind' => $item['kind'], 'roles' => [], 'values' => $item['values']], []);
        $this->board?->conclude('scale', ['scale' => $ctx, 'topic' => $topic, 'facts' => $names]);
        $text = preg_match('/[.!?…]$/u', $text) ? $text : $text . '.';
        // Знание слоя — до предложения продолжить разговор («Рассказать, из чего он состоит?»), а не после него.
        $last = end($r['plan']) ?: null;
        $reply = rtrim((string)$r['reply']);
        if ($last !== null && in_array($last['kind'] ?? '', ['offer', 'ask_more', 'by_the_way', 'ask_color', 'ask_pet_name'], true) && ($at = mb_strrpos($reply, (string)$last['text'])) !== false) {
            $r['reply'] = rtrim(mb_substr($reply, 0, $at)) . ' ' . $text . ' ' . mb_substr($reply, $at);
            array_splice($r['plan'], count($r['plan']) - 1, 0, [['kind' => $item['kind'], 'text' => $text]]);
        } else {
            $r['reply'] = $reply . ' ' . $text;
            $r['plan'][] = ['kind' => $item['kind'], 'text' => $text];
        }
        $r['scale'] = $ctx;
        return $r;
    }

    public function scale(): RitaScale { return $this->scaleMod ??= new RitaScale($this->mem, $this->world, $this->word); }

    /** Слой масштаба собеседника: из рабочей памяти, по умолчанию — мир человека. */
    public function scaleOf(string $session): string { return $this->wmGet($session, 'scale') ?? RitaScale::DEFAULT; }

    /**
     * Смена слоя масштаба по словам реплики (без чисел: «увеличь на 20 %» — не масштаб). Новый слой — в рабочую память.
     * → { scale, title, tool, only: реплика только о слое } или null
     */
    private function scaleShift(string $session, string $text): ?array
    {
        if (preg_match('/\d/u', $text) || mb_strlen($text) > 200) return null;
        $sit = $this->sentence->understand((new RitaPerceive())->units($text));
        // Просьба сменить масштаб — конструкция, а не упоминание: прибор или слой с предлогом («под микроскопом», «в
        // телескоп»), слой при «уровне», «масштабе» («на уровне атомов»), глагол «приблизь», «отдали». «Какая наука
        // изучает атомы?» и «для чего нужен микроскоп?» — о предмете, слой не меняют.
        $frame = ['масштаб', 'уровень', 'слой'];
        $lemmas = [];
        foreach ($sit['readings'] as $rd) if (($rd['pos'] ?? '') !== 'NOUN') $lemmas[] = (string)($rd['lemma'] ?? mb_strtolower((string)$rd['word']));
        foreach ($sit['nps'] as $i => $n) {
            $afterFrame = $i > 0 && in_array((string)$sit['nps'][$i - 1]['head'], $frame, true);
            if (($n['prep'] ?? null) !== null || $afterFrame) $lemmas[] = (string)$n['head'];
            foreach ($n['attrs'] ?? [] as $a) if (($a['prep'] ?? null) !== null) $lemmas[] = (string)$a['head'];
        }
        $cur = $this->scaleOf($session);
        $new = $this->scale()->shift($lemmas, $cur);
        if ($new === null || $new === $cur) return null;
        $this->wmSet($session, 'scale', 'scale', 0, $new);
        // Только о слое: все существительные — слова масштаба («посмотри под микроскопом», «давай в масштабе космоса»).
        $words = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'scale.word' AND version = 1"), 'key_name');
        $other = array_filter($sit['nps'], fn($n) => !in_array((string)$n['head'], [...$words, 'масштаб', 'уровень', 'слой'], true) && ($n['kind'] ?? '') === 'word' && !str_starts_with((string)($n['concept'] ?? ''), 'ptr:'));
        return ['scale' => $new, 'title' => $this->scale()->title($new), 'tool' => $this->scale()->tool($new), 'only' => $other === [] && $sit['qword'] === null];
    }

    /** Та же величина: «сила тока» и понятие «сила» + «ток:gen_sg»; «сила трения» и «сила» без уточнения — разные. */
    private function sameQuantity(string $name, string $concept): bool
    {
        $c = $this->world->concept($concept);
        if ($c === null) return false;
        $name = mb_strtolower($name); $head = mb_strtolower((string)$c['head']);
        $tail = mb_strtolower(explode(':', (string)$c['tail'])[0]);
        if ($tail === '') return $name === $head;
        return str_starts_with($name, $head) && str_contains($name, $tail);
    }

    /**
     * Контекст выбора значений (D-157): область знаний — главное. Область разговора выбирается голосованием ветвей
     * дерева областей у однозначных понятий реплики, темы разговора и контекста прошлой части или реплики (rita_wm
     * sense_ctx); значения из других ветвей при известной области исключаются (RitaWorld::senseScores).
     */
    private function senseContext(string $session, array $sit, ?string $focus): array
    {
        $lemmas = array_values(array_filter(array_column($sit['readings'], 'lemma'), 'is_string'));
        $concepts = [];
        foreach ($sit['nps'] as $n) {
            if (!is_string($n['head'] ?? null)) continue;
            $all = $this->world->findAllByName((string)$n['head'], array_values(array_filter(array_map(fn($m) => $m['lemma'] ?? null, $n['mods'] ?? []))));
            if (count($all) === 1) $concepts[] = $all[0];
        }
        $prev = json_decode((string)($this->wmGet($session, 'sense_ctx') ?? ''), true) ?: [];
        $old = array_values(array_filter((array)($prev['concepts'] ?? []), 'is_string'));
        if (is_string($focus) && $this->world->concept($focus) !== null) $old[] = $focus;
        // Голосование: понятия этой реплики — по два голоса, прошлый контекст и тема — по одному.
        $votes = [];
        foreach ([[$concepts, 2], [$old, 1]] as [$list, $weight]) foreach (array_unique($list) as $c)
            foreach ($this->mem->rows('SELECT domain FROM rita_domain_member WHERE concept = ?', [$c]) as $r) $votes[$r['domain']] = ($votes[$r['domain']] ?? 0) + $weight;
        $domain = null;
        if ($votes !== []) {
            arsort($votes);
            $domain = (string)array_key_first($votes);
            // Самая узкая из равных по голосам (D-672m): «литература» голосует и за «культуру», и за «культура/литература» —
            // область реплики — литература, иначе любое понятие культуры (музыкальный ключ) получало полные очки области.
            $paths = [];
            foreach ($this->mem->rows('SELECT id, path FROM rita_domain') as $r) $paths[(string)$r['id']] = (string)$r['path'];
            foreach ($votes as $d => $v) {
                $pd = $paths[$d] ?? ''; $pw = $paths[$domain] ?? '';
                if ($v === $votes[$domain] && $pd !== '' && $pw !== '' && $pd !== $pw && str_starts_with($pd . '/', $pw . '/')) { $domain = (string)$d; $pw = $pd; }
            }
        }
        if ($domain === null && isset($prev['domain'])) $domain = (string)$prev['domain'];
        $lemmas = array_values(array_unique(array_merge($lemmas, array_slice((array)($prev['lemmas'] ?? []), 0, 40))));
        // Голова зависимости (сущностная модель, этап 16): главное слово → зависимые существительные («растяжение металла»,
        // «растяжение в мышце») — смысл многозначного главного выбирается и по ним (RitaWorld::senseScores).
        $deps = [];
        $tw = (array)($sit['tree']['words'] ?? []);
        foreach ($tw as $x) if (($x['link'] ?? '') === 'nmod' && ($x['pos'] ?? '') === 'NOUN' && is_int($x['head'] ?? null) && isset($tw[$x['head']]) && ($tw[$x['head']]['pos'] ?? '') === 'NOUN'
            && is_string($tw[$x['head']]['lemma'] ?? null) && is_string($x['lemma'] ?? null)) $deps[(string)$tw[$x['head']]['lemma']][] = (string)$x['lemma'];
        return ['lemmas' => $lemmas, 'concepts' => array_values(array_unique(array_merge($concepts, $old))), 'domain' => $domain, 'deps' => $deps];
    }
}
