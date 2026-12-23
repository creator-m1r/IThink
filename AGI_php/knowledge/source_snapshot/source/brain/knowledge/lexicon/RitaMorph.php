<?php
declare(strict_types=1);

/**
 * Морфологический анализатор Риты: словоформа → лемма и грамматические признаки.
 *
 * Работает по снимку базы знаний (RitaEngine::snapshot()) и повторяет устройство словаря Зализняка: у каждой леммы
 * есть парадигма, у парадигмы — окончания по формам (gram). Обратный индекс «словоформа → разбор» строится лениво
 * при первом разборе: основа леммы (rita_lemma.stem, а если пусто — лемма без окончания nom_sg, у глаголов — без
 * окончания inf) склеивается с каждым окончанием парадигмы. Разбор детерминированный: никакой статистики.
 *
 * Ограничения: чередования основ (друг/друзья, писать/пишу) и омонимия словоформ (ключ — родник и ключ — инструмент)
 * таблицами пока не описаны; analyze() возвращает все совпадения в alternatives. Незнакомая форма — пустой разбор.
 *
 * Словообразовательный разбор (derive) идёт по таблицам rita_deriv, rita_affix, rita_root и rita_wf_model:
 * прямая связь «производное ← производящее» важнее догадки по аффиксам.
 */
final class RitaMorph
{
    /** @var array<string, list<array{lemma: string, pos: string, paradigm: string, gram: string, ending: string, explicit: bool, base: int, seq: int}>>|null */
    private ?array $index = null;

    /**
     * @param array $snapshot снимок RitaEngine::snapshot() — используется tables.lemma, tables.paradigm, tables.ending
     */
    public function __construct(private array $snapshot) {}

    /**
     * Разбор словоформы: { word, lemma, pos, paradigm, gram, grammemes, alternatives }.
     * Незнакомая форма — lemma: null, pos/paradigm/gram: null, grammemes: [], alternatives: [].
     */
    public function analyze(string $word): array
    {
        $original = trim($word);
        $form = self::normalize($original);
        $empty = ['word' => $original, 'lemma' => null, 'pos' => null, 'paradigm' => null, 'gram' => null,
            'grammemes' => [], 'alternatives' => []];
        if ($form === '') return $empty;

        $matches = $this->index()[$form] ?? [];
        if ($matches === []) return $empty;

        usort($matches, static function (array $a, array $b) use ($form): int {
            $ra = self::rank($a, $form);
            $rb = self::rank($b, $form);
            return $rb <=> $ra ?: $a['seq'] <=> $b['seq'];
        });

        $alternatives = [];
        foreach ($matches as $m) {
            $alternatives[] = [
                'lemma' => $m['lemma'], 'pos' => $m['pos'], 'paradigm' => $m['paradigm'],
                'gram' => $m['gram'], 'grammemes' => self::grammemes($m['gram']),
            ];
        }
        $best = $alternatives[0];
        return ['word' => $original, 'lemma' => $best['lemma'], 'pos' => $best['pos'],
            'paradigm' => $best['paradigm'], 'gram' => $best['gram'], 'grammemes' => $best['grammemes'],
            'alternatives' => $alternatives];
    }

    /**
     * Лемма и часть речи словоформы — тонкая обёртка над analyze(): тот же разбор, но явно названное обратное
     * направление. Незнакомая форма — lemma/pos: null (как у analyze).
     */
    public function lemmatize(string $word): array
    {
        return $this->analyze($word);
    }

    /**
     * Словоизменение: лемма + граммема → словоформа { form, gram }. Основа берётся из rita_lemma.stem, а если она
     * пуста — снимается начальное окончание (nom_sg, у глаголов inf). Null — леммы нет в словаре или у её парадигмы
     * нет такой граммемы. Чередования основ и супплетивные формы не описываются: форма строится склейкой одной основы.
     */
    public function inflect(string $lemma, string $gram): ?array
    {
        $lemma = trim($lemma);
        $gram = trim($gram);
        if ($lemma === '' || $gram === '') return null;

        $tables = $this->tables();
        $row = $this->lemmaRow($lemma, $tables);
        if ($row === null) return null;

        $paradigm = (string)($row['paradigm'] ?? '');
        $endings = $this->paradigmEndings($paradigm, $tables);
        if (!array_key_exists($gram, $endings)) return null;

        $pos = (string)($row['pos'] ?? '');
        $stem = $this->stemForGram($row, $endings, $pos, $paradigm, $gram);

        return ['form' => self::join($stem, $endings[$gram]), 'gram' => $gram];
    }

    /**
     * Согласование: слово подстраивается под фактическую структуру — lemmatize(word) → inflect(lemma, gram).
     * Возвращает { word, lemma, form, gram } или null, если слово не разобрано либо формы с такой граммемой нет.
     */
    public function agree(string $word, string $gram): ?array
    {
        $analyzed = $this->lemmatize($word);
        $lemma = $analyzed['lemma'] ?? null;
        if (!is_string($lemma) || $lemma === '') return null;
        $form = $this->inflect($lemma, $gram);
        if ($form === null) return null;
        return ['word' => $analyzed['word'], 'lemma' => $lemma, 'form' => $form['form'], 'gram' => $form['gram']];
    }

    /**
     * Словообразовательный разбор: производное слово → производящая основа, аффикс и способ словообразования.
     * Сначала слово лемматизируется и ищется прямая связь в rita_deriv (первая — основная, остальные — в
     * derivations). Если связи нет, от слова отрезается приставка или суффикс из rita_affix так, чтобы остаток был
     * известной леммой или её основой; способ берётся из rita_wf_model. Корень — самый длинный из rita_root,
     * которым начинается производящая основа. Незнакомое слово — base/affix/model: null, derivations: [].
     *
     * @return array{word: string, base: ?string, affix: ?string, model: ?string, root?: string, derivations: list<array{base: string, affix: string, model: string}>}
     */
    public function derive(string $word): array
    {
        $original = trim($word);
        $key = self::normalize($original);
        $empty = ['word' => $original, 'base' => null, 'affix' => null, 'model' => null, 'derivations' => []];
        if ($key === '') return $empty;

        $tables = $this->tables();
        $lemma = $this->lemmatize($original)['lemma'] ?? null;
        $lemmaKey = is_string($lemma) && $lemma !== '' ? self::normalize($lemma) : $key;

        $direct = [];
        foreach (($tables['deriv'] ?? []) as $row) {
            if (!is_array($row)) continue;
            if (self::normalize((string)($row['derived'] ?? '')) === $lemmaKey) $direct[] = $row;
        }
        if ($direct !== []) {
            $primary = $direct[0];
            $base = (string)($primary['base'] ?? '');
            $out = ['word' => $original, 'base' => $base, 'affix' => (string)($primary['affix'] ?? ''),
                'model' => (string)($primary['model'] ?? ''), 'derivations' => []];
            foreach (array_slice($direct, 1) as $row) {
                $out['derivations'][] = ['base' => (string)($row['base'] ?? ''),
                    'affix' => (string)($row['affix'] ?? ''), 'model' => (string)($row['model'] ?? '')];
            }
            $root = $this->rootOf($base, $tables);
            if ($root !== null) $out['root'] = $root;
            return $out;
        }

        $parsed = $this->parseByAffixes($lemmaKey, $tables);
        if ($parsed === null) return $empty;

        $out = ['word' => $original, 'base' => $parsed['base'], 'affix' => $parsed['affix'],
            'model' => $parsed['model'], 'derivations' => []];
        $root = $this->rootOf($parsed['base'], $tables);
        if ($root !== null) $out['root'] = $root;
        return $out;
    }

    /**
     * Семантический разбор предложения: словоформы → понятия → роли → конструкция → команда и слоты.
     *
     * Конвейер детерминированный, без статистики и без токенов модели:
     *   1) токены и леммы — слова разбираются analyze(), числа и размеры (200×150×12, Ø10) становятся значениями;
     *   2) понятия — слово сопоставляется rita_lexeme (exact → prefix → stem, как в ядре JavaScript), слова-шум
     *      (стоп-формы) пропускаются;
     *   3) роли — понятие → роль по rita_role_hint (сначала своя строка понятия, затем правило категории cmd:/part:/…);
     *   4) конструкция — rita_pattern: побуждение по умолчанию (imper_create), вопрос — question_spec / question_how;
     *   5) команда — роль action даёт команду по понятию cmd:<команда>; числа с подсказкой (rita_cue_slot) ложатся в
     *      её слот, числа без подсказки — по порядку слотов из rita_frame (роли param/value и rita_slot.ord).
     *
     * @return array{construction: string, command: array{cmd: ?string, args: array<string, mixed>}, rcl: string, roles: list<array<string, mixed>>}
     */
    public function parse(string $text): array
    {
        $tables = $this->tables();
        $tokens = $this->tokenizeText($text, $tables);
        $lexemes = $this->lexemeIndex($tables);
        $hints = $this->roleHints($tables);
        $construction = $this->pickConstruction($text, $tables);

        foreach ($tokens as $i => $t) {
            $tokens[$i]['concepts'] = [];
            if ($t['kind'] !== 'word') continue;
            $found = $this->lexemeLookup($t['form'], $lexemes);
            foreach ($found as $k => $e) $found[$k]['role'] = $this->roleOf($e['concept'], $hints);
            $tokens[$i]['concepts'] = $found;
        }

        $commands = [];
        foreach (($tables['command'] ?? []) as $row) {
            if (is_array($row)) $commands[(string)($row['name'] ?? '')] = true;
        }
        $frames = [];
        foreach (($tables['frame'] ?? []) as $row) {
            if (!is_array($row)) continue;
            $frames[(string)($row['command'] ?? '')][(string)($row['role'] ?? '')][(string)($row['slot'] ?? '')] = (float)($row['w'] ?? 1);
        }

        $command = null;
        foreach ($tokens as $t) {
            foreach ($t['concepts'] as $c) {
                if (!str_starts_with($c['concept'], 'cmd:')) continue;
                $name = substr($c['concept'], 4);
                if (isset($commands[$name]) || isset($frames[$name])) { $command = $name; break 2; }
            }
        }

        $numericSlots = $this->numericSlots($command, $tables);
        $args = [];
        $numberInfo = [];
        $resolutions = [];

        foreach ($tokens as $i => $t) {
            if ($t['kind'] !== 'number') continue;
            $cue = $this->precedingCue($tokens, $i) ?? $this->followingCountCue($tokens, $i);
            $slot = $cue !== null && $command !== null ? $this->resolveCueSlot($cue, $command, $tables) : null;
            if ($slot !== null) {
                $role = $this->roleOf($cue, $hints) ?? 'value';
                $numberInfo[$i] = ['slot' => $slot, 'role' => $role];
                $resolutions[] = ['i' => $i, 'value' => $t['value'], 'slot' => $slot];
                $args[$slot] = $t['value'];
            } else {
                $numberInfo[$i] = ['slot' => null, 'role' => 'value'];
                $resolutions[] = ['i' => $i, 'value' => $t['value'], 'slot' => null];
            }
        }

        // Числа без подсказки — по порядку слотов: размер-вектор забирает сразу три (две) координаты.
        $slotPos = 0;
        $used = array_fill_keys(array_keys($args), true);
        $n = count($resolutions);
        for ($k = 0; $k < $n;) {
            if ($resolutions[$k]['slot'] !== null) { $used[$resolutions[$k]['slot']] = true; $k++; continue; }
            $group = [];
            while ($k < $n && $resolutions[$k]['slot'] === null) $group[] = $resolutions[$k++];
            $g = 0;
            while ($g < count($group)) {
                while ($slotPos < count($numericSlots) && isset($used[$numericSlots[$slotPos]['slot']])) $slotPos++;
                if ($slotPos >= count($numericSlots)) break;
                $s = $numericSlots[$slotPos];
                $take = match ($s['type']) { 'vec3' => 3, 'vec2' => 2, default => 1 };
                $vals = [];
                for ($q = 0; $q < $take && $g < count($group); $q++, $g++) {
                    $vals[] = $group[$g]['value'];
                    $numberInfo[$group[$g]['i']]['slot'] = $s['slot'];
                }
                $args[$s['slot']] = $take > 1 ? $vals : $vals[0];
                $used[$s['slot']] = true;
                $slotPos++;
            }
        }

        $roles = [];
        foreach ($tokens as $i => $t) {
            if ($t['kind'] === 'number') {
                $info = $numberInfo[$i] ?? ['slot' => null, 'role' => 'value'];
                $roles[] = ['token' => $t['form'], 'value' => $t['value'], 'role' => $info['role'],
                    'slot' => $info['slot'], 'i' => $i];
                continue;
            }
            $analyzed = $this->analyze($t['form']);
            foreach ($t['concepts'] as $c) {
                if (($c['role'] ?? null) === null) continue;
                $roles[] = ['token' => $t['form'], 'lemma' => $analyzed['lemma'], 'pos' => $analyzed['pos'],
                    'concept' => $c['concept'], 'role' => $c['role'], 'i' => $i];
            }
        }
        $roles = $this->orderRoles($roles, $construction, $tables);
        foreach ($roles as $k => $r) unset($roles[$k]['i']);

        return ['construction' => $construction, 'command' => ['cmd' => $command, 'args' => $args],
            'rcl' => $this->formatRcl($command, $args), 'roles' => array_values($roles)];
    }

    /**
     * Токены фразы: слова (kind word), числа (kind number). Знаки препинания пропускаются. Числа словами читаются по
     * rita_numword, единицы длины по rita_unit домножают предыдущее число. Размеры вида 200×150×12 распадаются на
     * числа и знак x (его роль в команде не участвует), Ø остаётся словом-подсказкой cue:diam.
     *
     * @return list<array{kind: string, form: string, value?: int|float}>
     */
    private function tokenizeText(string $text, array $tables): array
    {
        $norm = $this->normalizeText($text);
        $units = [];
        foreach (($tables['unit'] ?? []) as $row) {
            if (!is_array($row)) continue;
            $form = self::normalize((string)($row['form'] ?? ''));
            if ($form !== '') $units[$form] = (float)($row['factor'] ?? 1);
        }
        $numwords = [];
        foreach (($tables['numword'] ?? []) as $row) {
            if (!is_array($row)) continue;
            $form = self::normalize((string)($row['form'] ?? ''));
            if ($form !== '') $numwords[$form] = (float)($row['value'] ?? 0);
        }

        preg_match_all('/(\d+(?:\.\d+)?)|([a-zа-яёø]+(?:-[a-zа-яёø]+)*)|([^\s])/u', $norm, $m, PREG_SET_ORDER);
        $tokens = [];
        foreach ($m as $x) {
            $num = (string)($x[1] ?? '');
            $word = (string)($x[2] ?? '');
            if ($num !== '') {
                $tokens[] = ['kind' => 'number', 'form' => $num,
                    'value' => str_contains($num, '.') ? (float)$num : (int)$num];
                continue;
            }
            if ($word === '') continue;
            if (isset($numwords[$word])) {
                $tokens[] = ['kind' => 'number', 'form' => $word, 'value' => $numwords[$word] + 0];
                continue;
            }
            $last = count($tokens) - 1;
            if (isset($units[$word]) && $last >= 0 && $tokens[$last]['kind'] === 'number') {
                $tokens[$last]['value'] = $tokens[$last]['value'] * $units[$word];
                continue;
            }
            $tokens[] = ['kind' => 'word', 'form' => $word];
        }
        return $tokens;
    }

    /** Нормализация фразы: строчные буквы, ё → е, знаки размеров → x, Ø → ø, десятичная запятая → точка. */
    private function normalizeText(string $text): string
    {
        $t = str_replace('ё', 'е', mb_strtolower(trim($text)));
        $t = str_replace(['×', '✕', '✖'], 'x', $t);
        $t = str_replace(['⌀', '∅'], 'ø', $t);
        $t = (string)preg_replace('/(\d)\s*\*\s*(?=\d)/u', '$1x', $t);
        $t = (string)preg_replace('/(\d)\s*х\s*(?=[\dø])/u', '$1x', $t);
        return (string)preg_replace_callback('/(^|[^\d.,])(\d+),(\d+)(?![\d,])/u', static function (array $mm): string {
            $a = $mm[2];
            $b = $mm[3];
            return (mb_strlen($b) === 1 || (mb_strlen($b) === 2 && mb_strlen($a) === 1))
                ? $mm[1] . $a . '.' . $b : $mm[0];
        }, $t);
    }

    /**
     * Словарь снимка в указателях для разбора: exact — слово целиком, stems — основа (stem), prefixes — начало слова.
     * Многословные понятия пока не индексируются (см. отчёт: вложенные и длинные фразы).
     *
     * @return array{exact: array<string, list<array>>, stems: array<string, list<array>>, prefixes: list<array>}
     */
    private function lexemeIndex(array $tables): array
    {
        $exact = [];
        $stems = [];
        $prefixes = [];
        $rows = [];
        foreach (($tables['lexeme'] ?? []) as $row) if (is_array($row)) $rows[] = $row;
        foreach (($this->snapshot['lexemes'] ?? []) as $row) if (is_array($row)) $rows[] = $row;

        foreach ($rows as $row) {
            $form = self::normalize((string)($row['form'] ?? ''));
            $concept = (string)($row['concept'] ?? '');
            if ($form === '' || $concept === '' || str_contains($form, ' ')) continue;
            $entry = ['form' => $form, 'concept' => $concept, 'w' => (float)($row['w'] ?? 1),
                'mode' => (string)($row['mode'] ?? 'stem'), 'lang' => (string)($row['lang'] ?? 'ru')];
            if ($entry['mode'] === 'exact') $exact[$form][] = $entry;
            elseif ($entry['mode'] === 'prefix') $prefixes[] = $entry;
            else $stems[self::stemWord($form)][] = $entry;
        }
        usort($prefixes, static fn(array $a, array $b): int => mb_strlen($b['form']) <=> mb_strlen($a['form']));
        return ['exact' => $exact, 'stems' => $stems, 'prefixes' => $prefixes];
    }

    /**
     * Все понятия слова: exact → основа → начало слова (как в ядре), лучшее на понятие по весу. Если среди точных
     * совпадений есть шум, слово — стоп-форма и понятий не даёт.
     *
     * @return list<array{form: string, concept: string, w: float, mode: string, lang: string}>
     */
    private function lexemeLookup(string $word, array $index): array
    {
        $norm = self::normalize($word);
        $st = self::stemWord($norm);
        $found = [];
        foreach (($index['exact'][$norm] ?? []) as $e) $found[] = $e;
        foreach (($index['stems'][$st] ?? []) as $e) $found[] = $e;
        foreach ($index['prefixes'] as $e) {
            if (str_starts_with($st, $e['form']) || str_starts_with($norm, $e['form'])) $found[] = $e;
        }
        if ($found === []) return [];

        $noise = false;
        foreach ($found as $e) if ($e['concept'] === 'noise') $noise = true;
        if ($noise) return [];

        $best = [];
        foreach ($found as $e) {
            $c = $e['concept'];
            if (!isset($best[$c]) || $best[$c]['w'] < $e['w']) $best[$c] = $e;
        }
        return array_values($best);
    }

    /** @return array<string, array{role: string, w: float}> подсказки понятие → роль */
    private function roleHints(array $tables): array
    {
        $out = [];
        foreach (($tables['role_hint'] ?? []) as $row) {
            if (!is_array($row)) continue;
            $c = (string)($row['concept'] ?? '');
            $role = (string)($row['role'] ?? '');
            if ($c === '' || $role === '') continue;
            $w = (float)($row['w'] ?? 1);
            if (!isset($out[$c]) || $out[$c]['w'] < $w) $out[$c] = ['role' => $role, 'w' => $w];
        }
        return $out;
    }

    /** Роль понятия: своя строка rita_role_hint, затем правило категории (cmd: / part: / cue: …). */
    private function roleOf(string $concept, array $hints): ?string
    {
        if (isset($hints[$concept])) return $hints[$concept]['role'];
        $colon = strpos($concept, ':');
        if ($colon === false) return null;
        return $hints[substr($concept, 0, $colon + 1)]['role'] ?? null;
    }

    /** Конструкция предложения по rita_pattern: побуждение, вопрос о параметре или о способе. */
    private function pickConstruction(string $text, array $tables): string
    {
        $have = [];
        foreach (($tables['pattern'] ?? []) as $row) if (is_array($row)) $have[(string)($row['id'] ?? '')] = true;
        $norm = $this->normalizeText($text);
        if (preg_match('/(?<![\p{L}])как(?![\p{L}])/u', $norm) && isset($have['question_how'])) return 'question_how';
        if ((str_contains($norm, '?') || preg_match('/(?<![\p{L}])(сколько|какой|какая|какие|каком|какую)(?![\p{L}])/u', $norm))
            && isset($have['question_spec'])) return 'question_spec';
        return 'imper_create';
    }

    /** Подсказка перед числом: «диаметром 10», «Ø10». Иначе null. */
    private function precedingCue(array $tokens, int $i): ?string
    {
        for ($j = $i - 1; $j >= 0; $j--) {
            if ($tokens[$j]['kind'] === 'number') return null;
            $concepts = $tokens[$j]['concepts'] ?? [];
            if ($concepts === []) continue;
            foreach ($concepts as $c) {
                foreach (['cue:', 'cnt:', 'lay:'] as $prefix) {
                    if (str_starts_with($c['concept'], $prefix)) return $c['concept'];
                }
            }
            return null;
        }
        return null;
    }

    /** Счётное слово после числа: «4 штуки» → cnt:count. */
    private function followingCountCue(array $tokens, int $i): ?string
    {
        for ($j = $i + 1; $j < count($tokens); $j++) {
            if ($tokens[$j]['kind'] === 'number') return null;
            $concepts = $tokens[$j]['concepts'] ?? [];
            if ($concepts === []) continue;
            foreach ($concepts as $c) {
                if (str_starts_with($c['concept'], 'cnt:') || $c['concept'] === 'cue:count') return $c['concept'];
            }
            return null;
        }
        return null;
    }

    /** Подсказка + команда → слот по rita_cue_slot ('*' — для любой команды; своя команда сильнее). */
    private function resolveCueSlot(string $cue, string $command, array $tables): ?string
    {
        $best = null;
        $bestScore = -INF;
        foreach (($tables['cue_slot'] ?? []) as $row) {
            if (!is_array($row) || (string)($row['cue'] ?? '') !== $cue) continue;
            $c = (string)($row['command'] ?? '');
            if ($c !== '*' && $c !== $command) continue;
            $score = (float)($row['w'] ?? 1) + ($c === $command ? 10.0 : 0.0);
            if ($score > $bestScore) { $bestScore = $score; $best = (string)($row['slot'] ?? ''); }
        }
        return $best === '' ? null : $best;
    }

    /**
     * Слоты для чисел без подсказки: роли param/value из rita_frame, порядок — rita_slot.ord. Если фрейм ничего не
     * даёт — все числовые слоты команды.
     *
     * @return list<array{slot: string, type: string, ord: int}>
     */
    private function numericSlots(?string $command, array $tables): array
    {
        if ($command === null || $command === '') return [];
        $slots = [];
        foreach (($tables['slot'] ?? []) as $row) {
            if (!is_array($row) || (string)($row['command'] ?? '') !== $command) continue;
            $slots[(string)($row['slot'] ?? '')] = $row;
        }
        $frame = [];
        foreach (($tables['frame'] ?? []) as $row) {
            if (!is_array($row) || (string)($row['command'] ?? '') !== $command) continue;
            if (!in_array((string)($row['role'] ?? ''), ['param', 'value'], true)) continue;
            $frame[(string)($row['slot'] ?? '')] = true;
        }
        $numeric = static fn(string $type): bool => in_array($type, ['len', 'int', 'vec2', 'vec3', 'angle'], true);
        $out = [];
        foreach ([true, false] as $onlyFrame) {
            $out = [];
            foreach ($slots as $name => $row) {
                $type = (string)($row['type'] ?? '');
                if (!$numeric($type)) continue;
                if ($onlyFrame && $frame !== [] && !isset($frame[$name])) continue;
                $out[] = ['slot' => $name, 'type' => $type, 'ord' => (int)($row['ord'] ?? 0)];
            }
            if ($out !== []) break;
        }
        usort($out, static fn(array $a, array $b): int => $a['ord'] <=> $b['ord'] ?: strcmp($a['slot'], $b['slot']));
        return $out;
    }

    /** Роли по порядку конструкции (seq из rita_pattern), внутри роли — порядок слов. */
    private function orderRoles(array $roles, string $construction, array $tables): array
    {
        $seq = [];
        foreach (($tables['pattern'] ?? []) as $row) {
            if (!is_array($row) || (string)($row['id'] ?? '') !== $construction) continue;
            $seq = array_values(array_filter(array_map('trim', explode(',', (string)($row['seq'] ?? '')))));
            break;
        }
        $order = array_flip($seq);
        $fallback = ($order['param'] ?? 2) + 0.5;
        $rank = static fn(string $role): float => (float)($order[$role] ?? $fallback);
        usort($roles, static fn(array $a, array $b): int => $rank($a['role']) <=> $rank($b['role']) ?: $a['i'] <=> $b['i']);
        return $roles;
    }

    /** Запись RCL: «команда параметр=значение …» в порядке появления слотов. */
    private function formatRcl(?string $command, array $args): string
    {
        if ($command === null || $command === '') return '';
        $parts = [$command];
        foreach ($args as $slot => $value) {
            if ($value === null || $value === false) continue;
            if ($value === true) { $parts[] = $slot; continue; }
            $parts[] = $slot . '=' . (is_array($value)
                ? implode(',', array_map([self::class, 'formatNumber'], $value))
                : self::formatNumber($value));
        }
        return implode(' ', $parts);
    }

    /** Число без лишних нулей: 12 → 12, 2.5 → 2.5. */
    private static function formatNumber(mixed $value): string
    {
        if (is_int($value)) return (string)$value;
        $s = rtrim(rtrim(number_format((float)$value, 4, '.', ''), '0'), '.');
        return $s === '' || $s === '-' ? '0' : $s;
    }

    /**
     * Основа слова так же, как в ядре JavaScript (rita-text.mjs): окончания русского и английского языка
     * отрезаются, основа не короче трёх букв.
     */
    private static function stemWord(string $word): string
    {
        $w = self::normalize($word);
        if (mb_strlen($w) <= 3 || preg_match('/\d/u', $w)) return $w;
        if (!preg_match('/[а-я]/u', $w)) return self::stemEnglish($w);
        $endings = ['иями', 'ями', 'ами', 'иях', 'ией', 'ием', 'ого', 'его', 'ому', 'ему', 'ыми', 'ими', 'ите', 'ить',
            'ать', 'ять', 'еть', 'ться', 'тся', 'ях', 'ах', 'ия', 'ие', 'ий', 'ию', 'ии', 'ый', 'ой', 'ей', 'ая', 'яя',
            'ое', 'ее', 'ые', 'ую', 'юю', 'ом', 'ем', 'ам', 'ям', 'ов', 'ев', 'ью', 'ья', 'ье', 'ьи', 'им', 'ым', 'ся',
            'сь', 'а', 'я', 'о', 'е', 'ы', 'и', 'у', 'ю', 'ь', 'й'];
        usort($endings, static fn(string $a, string $b): int => mb_strlen($b) <=> mb_strlen($a));
        foreach ($endings as $e) {
            if (str_ends_with($w, $e) && mb_strlen($w) - mb_strlen($e) >= 3) {
                return mb_substr($w, 0, mb_strlen($w) - mb_strlen($e));
            }
        }
        return $w;
    }

    /** Английская основа: holes → hole, boxes → box, drilling → drill. */
    private static function stemEnglish(string $w): string
    {
        $len = strlen($w);
        if (str_ends_with($w, 'ies') && $len > 4) return substr($w, 0, -3) . 'y';
        if (preg_match('/(s|x|z|ch|sh)es$/', $w)) return substr($w, 0, -2);
        if (str_ends_with($w, 's') && !str_ends_with($w, 'ss') && $len > 3) return substr($w, 0, -1);
        if (str_ends_with($w, 'ing') && $len > 5) return substr($w, 0, -3);
        if (str_ends_with($w, 'ed') && $len > 4) return substr($w, 0, -2);
        return $w;
    }

    /** Таблицы снимка (tables.* либо сам снимок — как в index()). */
    private function tables(): array
    {
        return is_array($this->snapshot['tables'] ?? null) ? $this->snapshot['tables'] : $this->snapshot;
    }

    /**
     * Догадка по аффиксам: отрезать приставку или суффикс так, чтобы остаток был известной леммой (для суффикса
     * допускается и основа леммы: точение → точ- → точить). Длинный аффикс проверяется раньше короткого.
     *
     * @return array{base: string, affix: string, model: string}|null
     */
    private function parseByAffixes(string $key, array $tables): ?array
    {
        $lemmas = $this->lemmaForms($tables);
        $prefixes = [];
        $suffixes = [];
        foreach (($tables['affix'] ?? []) as $row) {
            if (!is_array($row)) continue;
            $surface = self::affixSurface((string)($row['affix'] ?? ''));
            if ($surface === '') continue;
            if ((string)($row['kind'] ?? '') === 'prefix') $prefixes[] = [$surface, $row];
            elseif ((string)($row['kind'] ?? '') === 'suffix') $suffixes[] = [$surface, $row];
        }
        $longestFirst = static fn(array $a, array $b): int => mb_strlen($b[0]) <=> mb_strlen($a[0]);
        usort($prefixes, $longestFirst);
        usort($suffixes, $longestFirst);

        foreach ($prefixes as [$surface, $row]) {
            if (!str_starts_with($key, $surface)) continue;
            $rest = mb_substr($key, mb_strlen($surface));
            $base = $lemmas['byKey'][$rest] ?? null;
            if ($base === null) continue;
            return ['base' => $base, 'affix' => (string)$row['affix'], 'model' => self::affixModel($row, 'prefixal')];
        }

        foreach ($suffixes as [$surface, $row]) {
            if (!str_ends_with($key, $surface)) continue;
            $rest = mb_substr($key, 0, mb_strlen($key) - mb_strlen($surface));
            if ($rest === '') continue;
            $base = $lemmas['byKey'][$rest] ?? $lemmas['byStem'][$rest] ?? null;
            if ($base === null) continue;
            return ['base' => $base, 'affix' => (string)$row['affix'], 'model' => self::affixModel($row, 'suffixal')];
        }

        return null;
    }

    /**
     * Леммы и их основы для догадки по аффиксам: byKey — слово целиком, byStem — основа (rita_lemma.stem либо
     * лемма без начального окончания, как в index()).
     *
     * @return array{byKey: array<string, string>, byStem: array<string, string>}
     */
    private function lemmaForms(array $tables): array
    {
        $endings = [];
        foreach (($tables['ending'] ?? []) as $row) {
            if (!is_array($row)) continue;
            $paradigm = (string)($row['paradigm'] ?? '');
            if ($paradigm === '') continue;
            $endings[$paradigm][] = ['gram' => (string)($row['gram'] ?? ''), 'ending' => (string)($row['ending'] ?? '')];
        }

        $byKey = [];
        $byStem = [];
        foreach (($tables['lemma'] ?? []) as $row) {
            if (!is_array($row)) continue;
            $lemma = (string)($row['lemma'] ?? '');
            if ($lemma === '') continue;
            $key = self::normalize($lemma);
            $byKey[$key] ??= $lemma;

            $paradigm = (string)($row['paradigm'] ?? '');
            $stem = $this->stemForGram($row, $endings[$paradigm] ?? [], (string)($row['pos'] ?? ''), $paradigm);
            $stemKey = self::normalize($stem);
            if ($stemKey !== '' && $stemKey !== $key) $byStem[$stemKey] ??= $lemma;
        }
        return ['byKey' => $byKey, 'byStem' => $byStem];
    }

    /** Аффикс без дефисов-меток: «рас-» → рас, «-ин-» → ин. */
    private static function affixSurface(string $affix): string
    {
        return (string)preg_replace('/^-+|-+$/u', '', trim($affix));
    }

    /** Способ словообразования из rita_affix; если пусто — модель по роду аффикса. */
    private static function affixModel(array $row, string $fallback): string
    {
        $model = trim((string)($row['model'] ?? ''));
        return $model !== '' ? $model : $fallback;
    }

    /** Самый длинный корень, которым начинается основа: сверлить → сверл-, толстый → толст-. */
    private function rootOf(string $base, array $tables): ?string
    {
        $base = self::normalize($base);
        if ($base === '') return null;
        $best = null;
        $bestLen = 0;
        foreach (($tables['root'] ?? []) as $row) {
            if (!is_array($row)) continue;
            $root = (string)($row['root'] ?? '');
            $bare = self::normalize(rtrim($root, '-'));
            if ($bare === '' || !str_starts_with($base, $bare)) continue;
            $len = mb_strlen($bare);
            if ($len > $bestLen) {
                $best = $root;
                $bestLen = $len;
            }
        }
        return $best;
    }

    /** Основа + окончание с орфографическим правилом: после шипящих пишется и, а не ы (большой → большие). */
    private static function join(string $stem, string $ending): string
    {
        if ($ending !== '' && mb_substr($ending, 0, 1) === 'ы' && preg_match('/[шжчщ]$/u', $stem)) {
            $ending = 'и' . mb_substr($ending, 1);
        }
        return $stem . $ending;
    }

    /** Первая лемма словаря, совпадающая с запросом без учёта регистра и е/ё. */
    private function lemmaRow(string $lemma, array $tables): ?array
    {
        $key = self::normalize($lemma);
        foreach (($tables['lemma'] ?? []) as $row) {
            if (!is_array($row)) continue;
            if (self::normalize((string)($row['lemma'] ?? '')) === $key) return $row;
        }
        return null;
    }

    /** @return array<string, string> граммема → окончание для парадигмы */
    private function paradigmEndings(string $paradigm, array $tables): array
    {
        $out = [];
        if ($paradigm === '') return $out;
        foreach (($tables['ending'] ?? []) as $row) {
            if (!is_array($row)) continue;
            if ((string)($row['paradigm'] ?? '') !== $paradigm) continue;
            $gram = (string)($row['gram'] ?? '');
            if ($gram === '') continue;
            $out[$gram] = (string)($row['ending'] ?? '');
        }
        return $out;
    }

    /** Основа для формы: отдельная stem_past поддерживает чередование основы прошедшего времени. */
    private function stemForGram(array $row, array $endings, string $pos, string $paradigm, ?string $gram = null): string
    {
        $stem = ($gram !== null && str_starts_with($gram, 'past_'))
            ? trim((string)($row['stem_past'] ?? ''))
            : '';
        if ($stem === '') $stem = trim((string)($row['stem'] ?? ''));
        if ($stem !== '') return $stem;
        $prefer = $pos === 'VERB' || str_starts_with($paradigm, 'verb') ? 'inf' : 'nom_sg';
        $anchor = $endings[$prefer] ?? $endings[$prefer === 'inf' ? 'nom_sg' : 'inf'] ?? null;
        if (!is_string($anchor)) $anchor = $this->anchorEnding($endings, $pos, $paradigm);
        return $this->stripEnding((string)($row['lemma'] ?? ''), $anchor);
    }

    /** Порядок разборов: точная лемма (именительный/инфинитив/несклоняемое), начальная форма, заданная основа, длина основы. */
    private static function rank(array $m, string $form): array
    {
        $citation = in_array($m['gram'], ['nom_sg', 'nom_sg_m', 'inf'], true) ? 1 : 0;
        return [$m['lemma'] === $form ? 1 : 0, $citation, $m['explicit'] ? 1 : 0, $m['base']];
    }

    /** Обратный индекс: словоформа → все разборы. Строится один раз на экземпляр. */
    private function index(): array
    {
        if ($this->index !== null) return $this->index;

        $tables = is_array($this->snapshot['tables'] ?? null) ? $this->snapshot['tables'] : $this->snapshot;
        $endings = [];
        foreach (($tables['ending'] ?? []) as $row) {
            if (!is_array($row)) continue;
            $paradigm = (string)($row['paradigm'] ?? '');
            $gram = (string)($row['gram'] ?? '');
            if ($paradigm === '' || $gram === '') continue;
            $endings[$paradigm][] = ['gram' => $gram, 'ending' => (string)($row['ending'] ?? '')];
        }

        $index = [];
        $seq = 0;
        foreach (($tables['lemma'] ?? []) as $row) {
            if (!is_array($row)) continue;
            $lemma = (string)($row['lemma'] ?? '');
            $paradigm = (string)($row['paradigm'] ?? '');
            if ($lemma === '' || $paradigm === '' || !isset($endings[$paradigm])) continue;
            $pos = (string)($row['pos'] ?? '');

            $stem = trim((string)($row['stem'] ?? ''));
            $explicit = $stem !== '';
            if (!$explicit) {
                $anchor = $this->anchorEnding($endings[$paradigm], $pos, $paradigm);
                $stem = $this->stripEnding($lemma, $anchor);
            }

            foreach ($endings[$paradigm] as $e) {
                $formStem = $this->stemForGram($row, $endings[$paradigm], $pos, $paradigm, $e['gram']);
                $form = self::normalize($formStem . $e['ending']);
                if ($form === '') continue;
                $index[$form][] = ['lemma' => $lemma, 'pos' => $pos, 'paradigm' => $paradigm,
                    'gram' => $e['gram'], 'ending' => $e['ending'], 'explicit' => $explicit,
                    'base' => mb_strlen($formStem), 'seq' => $seq++];
            }
        }
        return $this->index = $index;
    }

    /** Окончание, которое снимается с леммы при пустой основе: у глаголов inf, у остальных nom_sg. */
    private function anchorEnding(array $endings, string $pos, string $paradigm): ?string
    {
        $prefer = $pos === 'VERB' || str_starts_with($paradigm, 'verb') ? 'inf' : 'nom_sg';
        foreach ([$prefer, $prefer === 'inf' ? 'nom_sg' : 'inf'] as $gram) {
            foreach ($endings as $e) if ($e['gram'] === $gram) return $e['ending'];
        }
        return null;
    }

    /** Снять окончание с конца леммы (если оно там действительно есть). */
    private function stripEnding(string $lemma, ?string $ending): string
    {
        if ($ending === null || $ending === '') return $lemma;
        return str_ends_with($lemma, $ending) ? mb_substr($lemma, 0, mb_strlen($lemma) - mb_strlen($ending)) : $lemma;
    }

    /** Общая запись для сравнения: строчные буквы, е и ё не различаются (как в ядре JavaScript). */
    private static function normalize(string $word): string
    {
        return str_replace('ё', 'е', mb_strtolower(trim($word)));
    }

    /** Грамматические признаки формы: падеж/число/род/лицо/время/наклонение. */
    private static function grammemes(string $gram): array
    {
        $out = [];
        foreach ($gram === '' ? [] : explode('_', $gram) as $token) {
            if (preg_match('/^([123])([sp])$/', $token, $m)) {
                $out['person'] = $m[1];
                $out['number'] = $m[2] === 's' ? 'sg' : 'pl';
                continue;
            }
            switch ($token) {
                case 'nom': case 'gen': case 'dat': case 'acc': case 'ins': case 'prep':
                    $out['case'] = $token; break;
                case 'sg': case 'pl':
                    $out['number'] = $token; break;
                case 'm': case 'f': case 'n':
                    $out['gender'] = $token; break;
                case '1': case '2': case '3':
                    $out['person'] = $token; break;
                case 'past':
                    $out['tense'] = 'past'; break;
                case 'inf':
                    $out['form'] = 'infinitive'; break;
                case 'imper':
                    $out['mood'] = 'imperative'; break;
            }
        }
        return $out;
    }
}
