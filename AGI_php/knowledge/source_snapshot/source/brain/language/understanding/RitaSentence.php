<?php
declare(strict_types=1);

/**
 * Предложение (уровни 2–5, 05-SENTENCE): конструкции слов → именные группы → роли → ситуация и её признаки.
 *
 * Алгоритм детерминированный и без статистики:
 *   1) каждое слово разбирается RitaWord; из разборов остаются леммы со значением (rita_sense), предлог ограничивает
 *      падежи по управлению rita_govern;
 *   2) прилагательные, числа и указательные слова копятся и присоединяются к ближайшему главному слову — так
 *      получаются именные группы с падежом и предлогом;
 *   3) роль группы — по управлению предлога (у + род. → owner, из + род. → source …), без предлога — по падежу;
 *   4) тире или «это» между группами — связка «A есть B»;
 *   5) признаки ситуации — плоский набор полей для таблиц ветвлений sentence.act, think.query, decide.move.
 */
require_once __DIR__ . '/RitaSyntax.php';
require_once __DIR__ . '/RitaBoard.php';

final class RitaSentence
{
    /** Смысловой класс слова без значения в графе — по части речи (04-WORD, раздел «Смысловой класс»). */
    // Местоимение, известное языку, — указатель и без своего смысла в картине мира («мы», «весь», «тот»): иначе самые
    // частые слова языка читались бы как незнакомые (мера понимания книг, D-259r).
    private const POS_CLASS = ['NOUN' => 'object', 'ADJ' => 'property', 'VERB' => 'action', 'ADV' => 'manner',
        'PREP' => 'relation', 'CONJ' => 'relation', 'PART' => 'attitude', 'INTJ' => 'attitude', 'PRON' => 'pointer',
        // Числительное словом, которое не стало числом восприятия («первые шаги», «тысячи школ»), — признак существительного.
        'NUM' => 'property'];

    /** @var callable(string): bool есть ли у леммы смысл: значение слова или контейнер графа */
    private $meaningful;

    public function __construct(private RitaWord $word, private RitaMemory $mem, private RitaTrace $trace, ?callable $meaningful = null)
    {
        $this->meaningful = $meaningful ?? fn(string $lemma): bool => $word->senses($lemma) !== [];
    }

    /**
     * Размеры: «1200 на 800», «1200×800×750 мм», «2 на 1,5 м» → одна единица dims (мм точными дробями);
     * «высотой 750», «шириной 60 см» → dimn с названием размера (значение слова qty:height …). Единицы — rita_unit.
     */
    private function dims(array $units): array
    {
        $unit = [];
        foreach ($this->mem->rows('SELECT form, factor FROM rita_unit') as $r) $unit[RitaWord::norm((string)$r['form'])] = RitaPerceive::fraction((string)$r['factor']);
        $isSep = fn($u) => ($u['t'] === 'word' && in_array($u['low'], ['на', 'х', 'x'], true)) || ($u['t'] === 'op' && $u['text'] === '×');
        $factor = function (int $i) use ($units, $unit): ?array { $u = $units[$i] ?? null; return $u !== null && $u['t'] === 'word' ? ($unit[$u['low']] ?? null) : null; };
        $mul = fn(array $v, array $f) => RitaArith::op('*', $v, $f);
        $out = []; $n = count($units);
        for ($i = 0; $i < $n; $i++) {
            $u = $units[$i];
            if ($u['t'] === 'word' && ($units[$i + 1]['t'] ?? '') === 'num') {
                foreach ($this->word->analyze($u['low']) as $a) foreach ($this->word->senses($a['lemma']) as $s) {
                    if (str_starts_with((string)$s['concept'], 'qty:')) {
                        $f = $factor($i + 2);
                        $out[] = ['t' => 'dimn', 'name' => substr((string)$s['concept'], 4), 'val' => $mul($units[$i + 1]['num'], $f ?? [1, 1]), 'text' => $u['text']];
                        $i += $f !== null ? 2 : 1;
                        continue 3;
                    }
                }
            }
            if ($u['t'] === 'num') {
                $vals = [$u['num']]; $j = $i;
                while (isset($units[$j + 2]) && $isSep($units[$j + 1]) && $units[$j + 2]['t'] === 'num') { $vals[] = $units[$j + 2]['num']; $j += 2; }
                $f = $factor($j + 1);
                if (count($vals) >= 2 || $f !== null) {
                    $out[] = ['t' => 'dims', 'vals' => array_map(fn($v) => $mul($v, $f ?? [1, 1]), $vals), 'text' => ''];
                    $i = $f !== null ? $j + 1 : $j;
                    continue;
                }
            }
            $out[] = $u;
        }
        return $out;
    }

    /** @param list<array<string, mixed>> $units */
    /** Лист разбора реплики: разбор тех же единиц берётся из него, а не делается заново (RitaBoard). */
    public ?RitaBoard $board = null;

    public function understand(array $units): array
    {
        if ($this->board === null) return $this->parse($units);
        $key = RitaBoard::unitsKey($units);
        if ($this->board->has('sit', $key)) {
            $sit = $this->board->get('sit', $key, fn() => null);
            $this->trace->step('sentence', 'sentence.parse@1', sprintf('%d слов, %d групп, связка %s (из листа разбора)', $sit['words'], count($sit['nps']), $sit['copula']));
            return $sit;
        }
        return $this->board->get('sit', $key, fn() => $this->parse($units), implode(' ', array_map(fn($u) => (string)($u['text'] ?? ''), $units)));
    }

    private function parse(array $units): array
    {
        $units = $this->dims($units);
        $pendingDims = null;
        $sit = ['words' => 0, 'qmark' => 'no', 'qword' => null, 'qprep' => null, 'ritual' => [], 'verb' => null, 'verb_gram' => null,
            'verbs' => [], 'neg' => 'no', 'copula' => 'no', 'such' => 'no', 'nps' => [], 'unknown' => [], 'names' => [], 'nums' => [],
            'expr' => null, 'readings' => [], 'corrections' => [], 'mood' => []];
        $mods = []; $det = []; $num = null; $prep = null; $afterCopula = false; $first = true; $fracNext = false;

        $prevWord = -9;
        foreach ($units as $k => $u) {
            if ($u['t'] === 'punct') { if ($u['text'] === '?') $sit['qmark'] = 'yes'; if ($u['text'] === ',') $sit['tree_in'][] = ['word' => ',', 'lemma' => null, 'pos' => 'PUNCT', 'gram' => [], 'class' => '', 'r' => null]; continue; }
            if ($u['t'] === 'dash') { $sit['dashes'][] = count($sit['tree_in'] ?? []); if ($sit['nps'] !== [] || $sit['qword'] !== null) { $sit['copula'] = 'yes'; $afterCopula = true; } continue; }
            if ($u['t'] === 'num') {
                $num = $u['num']; $sit['nums'][] = $u['num'];
                // Дробь «3/4» — одно число: число, знак деления и число подряд.
                $tl = count($sit['tree_in'] ?? []) - 1;
                if ($fracNext && $tl >= 0 && ($sit['tree_in'][$tl]['pos'] ?? '') === 'NUM') { $sit['tree_in'][$tl]['word'] .= '/' . $u['text']; $fracNext = false; continue; }
                $sit['tree_in'][] = ['word' => (string)$u['text'], 'lemma' => null, 'pos' => 'NUM', 'gram' => [], 'class' => 'quantity', 'r' => null];
                continue;
            }
            $fracNext = $u['t'] === 'op' && ($u['text'] ?? '') === '/' && ($units[$k + 1]['t'] ?? '') === 'num';
            if ($u['t'] === 'dims' || $u['t'] === 'dimn') {
                $sit['tree_in'][] = ['word' => trim((string)($u['text'] ?? '')) ?: 'размер', 'lemma' => null, 'pos' => 'NUM', 'gram' => [], 'class' => 'quantity', 'r' => null];
                // Размер относится к последней названной группе, а если её ещё нет — к следующей («1200 на 800 стол»).
                $sit['has_dims'] = 'yes';
                $last = $sit['nps'] === [] ? null : count($sit['nps']) - 1;
                if ($last === null) { $pendingDims[] = $u; continue; }
                self::addDims($sit['nps'][$last], $u);
                continue;
            }
            if ($u['t'] !== 'word') continue;
            $sit['words']++;
            $isFirst = $first; $first = false;

            $r = $this->reading($u['low'], $prep);
            // Согласование выбирает лемму (Т6, D-291r): существительное не согласуется с прилагательным перед ним, а омоним
            // большого словаря согласуется — берётся он: «немецкого математика» — математик, а не математика.
            if ($r !== null && ($r['pos'] ?? '') === 'NOUN' && ($prev = end($sit['readings'])) && in_array($prev['pos'] ?? '', ['ADJ', 'PRON'], true) && $prevWord === $k - 1) $r = $this->agreeHomonym($u['low'], $r, (array)$prev['gram'], $prep);
            // Родительный при существительном (Т6, L-61): сразу после существительного без предлога слово, у которого есть
            // прочтение в родительном другой леммы со смыслом, — это прочтение: «температура плавления железа» — железо,
            // а не «железа» (орган), даже если лемма «железа» уже подтянута в словарь.
            elseif ($r !== null && ($r['pos'] ?? '') === 'NOUN' && $prep === null && !in_array('gen', (array)$r['cases'], true) && ($prev = end($sit['readings'])) && ($prev['pos'] ?? '') === 'NOUN' && $prevWord === $k - 1 && $mods === []) $r = $this->genitiveReading($u['low'], $r);
            // Глагол, а не существительное (Т6): сказуемого ещё нет, перед словом — подлежащее в именительном, у слова есть
            // личная форма глагола, согласная с подлежащим, а дальше в предложении нет другого глагола — «Птолемей правил
            // Египтом» (править), но «свойства стали зависят» (сталь).
            elseif ($r !== null && ($r['pos'] ?? '') === 'NOUN' && $prep === null && $sit['verb'] === null && ($subj = $this->subjectGram($sit)) !== null && !$this->verbAhead($units, $k)) $r = $this->verbHomonym($u['low'], $r, $subj);
            // Субстантивированное прилагательное перед согласованным существительным (E-98, L-163): «среднее значение» —
            // признак «средний», а не существительное «среднее». Разбор не зависит от того, подтянута ли лемма
            // большого словаря раньше в процессе.
            if ($r !== null && ($r['pos'] ?? '') === 'NOUN' && $prep === null) $r = $this->adjBeforeNoun($u['low'], $r, $units, $k);
            // Причастие вне словаря без существительного после — само существительное («управляющий руководит»): как
            // незнакомое слово (догадка о существительном, учёба), а не признак без главного слова.
            if ($r !== null && ($r['pos'] ?? '') === 'ADJ' && ($as = $this->word->analyze($u['low'])) !== [] && array_filter($as, fn($a) => ($a['status'] ?? '') !== 'participle') === []) {
                $next = null;
                foreach (array_slice($units, $k + 1) as $nu) { if ($nu['t'] === 'word') { $next = $nu; break; } if ($nu['t'] !== 'word') break; }
                $nounNext = $next !== null && array_filter($this->word->analyze($next['low']), fn($a) => in_array($a['pos'], ['NOUN', 'ADJ'], true)) !== [];
                if (!$nounNext) $r = null;
            }
            $lexOnly = $r !== null && str_starts_with((string)$r['concept'], 'lex:') && $r['class'] === 'object' && ($r['kind'] ?? '') !== 'name'
                && !($this->meaningful)($r['lemma'])
                // Знакомое слово правится, только если все его прочтения — существительные без смысла в картине мира
                // («коша» → «кошка»): прилагательные («первый») и формы осмысленных слов («лет» — от «лето») — не трогать.
                && mb_strlen($u['low']) > 3   // короткие слова («лет», «дом») — не опечатки
                && array_filter($this->word->analyze($u['low']), fn($a) => $a['pos'] !== 'NOUN' || ($this->meaningful)($a['lemma'])) === [];
            // Слово есть в словаре, но без смысла в картине мира («свои», «игры») — не опечатка: правится только то, чего в словаре нет.
            // Настоящее слово, которое подходит предлогу по управлению («в саду», «на мосту»), — не опечатка: «саду» не «стаду».
            if ($lexOnly && $prep !== null && $r !== null && array_intersect((array)$r['cases'], $this->governCases($prep)) !== []) $lexOnly = false;
            // Существительное из словаря в родительном сразу после существительного — дополнение к имени («договор аренды»,
            // «закон сохранения»), а не опечатка: «аренды» не «арендны» (L-93, E-30).
            if ($lexOnly && $prep === null && $r !== null && in_array('gen', (array)$r['cases'], true) && $prevWord === $k - 1
                && ($pv = end($sit['readings'])) && ($pv['pos'] ?? '') === 'NOUN') $lexOnly = false;
            // Существительное из словаря сразу после числа — счётный предмет («3 пачки по 6 яиц», «пять коробок»), а не
            // опечатка: числительное управляет его падежом, как предлог (L-338m; «пачки» правилось в осмысленное «прачки»).
            // Словарное слово в своей начальной форме («север», «коса») — настоящее слово, а не опечатка: «север» правился
            // в осмысленное «сервер» (D-623m). Форма другого слова («коша» — от «кош») по-прежнему правится («кошка»).
            if ($lexOnly && array_filter($this->word->analyze($u['low']), fn($a) => RitaWord::norm((string)($a['lemma'] ?? '')) === RitaWord::norm($u['low']) && str_starts_with((string)($a['gram'] ?? ''), 'nom')) !== []) $lexOnly = false;
            if ($lexOnly && $prep === null && $r !== null && $k > 0 && array_intersect((array)$r['cases'], ['nom', 'acc', 'gen']) !== []
                && ((($units[$k - 1]['t'] ?? '') === 'num')
                    || (($units[$k - 1]['t'] ?? '') === 'word' && array_filter($this->word->analyze((string)$units[$k - 1]['low']), fn($a) => ($a['pos'] ?? '') === 'NUMR') !== []))) $lexOnly = false;
            if ((($r === null && $this->word->analyze($u['low']) === []) || $lexOnly) && !($u['cap'] && !$isFirst)) {
                // Незнакомое слово или слово без смысла в памяти — возможно, опечатка или ошибка распознавания голоса:
                // ищем слово на одну правку, предпочитая осмысленное. Понимание по общему смыслу, а не по буквам.
                // Настоящее слово правим только пропущенной или переставленной буквой («коша» → «кошка»), иначе «лампа» стала бы «лапой».
                // Незнакомое слово с большой буквы в начале — скорее имя («Барсик»): гласную и произвольную букву не правим.
                $fix = $this->word->correct($u['low'], $this->meaningful, $lexOnly ? ['swap', 'missing'] : ($u['cap'] ? ['swap', 'missing'] : null));
                // У настоящего слова буква, дописанная в конце, — окончание другого слова, а не опечатка: «мёд» — не «меди».
                if ($fix !== null && $lexOnly && str_starts_with($fix[0], RitaWord::norm($u['low']))) $fix = null;
                // И буква, дописанная в начало, — другое слово, а не опечатка: «мазками» — не «смазками» (первую букву не пропускают).
                if ($fix !== null && $lexOnly && mb_substr($fix[0], 1) === RitaWord::norm($u['low'])) $fix = null;
                // Настоящее словарное существительное не правится в другую часть речи («реторта» — не краткое «ретортна»).
                if ($fix !== null && $lexOnly && array_filter($this->word->analyze($fix[0]), fn($a) => ($a['pos'] ?? '') === 'NOUN') === []) $fix = null;
                if ($fix !== null && ($r = $this->reading($fix[0], $prep)) !== null) {
                    // «него», «нему», «ним» после предлога — та же форма местоимения с приставочным н-: читается молча.
                    $nForm = $prep !== null && mb_substr(RitaWord::norm($u['low']), 0, 1) === 'н' && mb_substr(RitaWord::norm($u['low']), 1) === $fix[0];
                    if (!$nForm) $sit['corrections'][] = ['from' => $u['text'], 'to' => $fix[0], 'kind' => $fix[1]];
                    $this->trace->read('rita_order:word.correct@1');
                    $u['low'] = $fix[0];
                }
            }
            // Местный падеж, узнанный по предлогу («в лесу»): форму стоит запомнить для речи.
            if ($r !== null && $prep !== null && ($r['pos'] ?? '') === 'NOUN' && in_array('prep', (array)$r['cases'], true) && !in_array('prep', array_map(fn($g) => explode('_', (string)$g)[0], (array)$r['grams']), true)) {
                $sit['loc_forms'][(string)$r['lemma']] = $u['low'];
                $locGram = 'loc_sg';   // местный падеж виден согласованию: «в густом лесу»
            } else $locGram = null;
            $prevWord = $k;
            $sit['readings'][] = ['word' => $u['text'], 'lemma' => $r['lemma'] ?? null, 'pos' => $r['pos'] ?? null,
                'gram' => $r['grams'] ?? [], 'concept' => $r['concept'] ?? null, 'class' => $r['class'] ?? null];
            $sit['tree_in'][] = end($sit['readings']) + ['r' => count($sit['readings']) - 1, 'cap' => $u['cap'] && !$isFirst]
                + ($locGram !== null ? ['loc' => $locGram] : []);

            // С заглавной в начале предложения — имя, только если у слова нет обычного значения («Кит — это рыба?»).
            $commonToo = $isFirst && array_filter($this->word->analyze($u['low']), fn($a) => ($a['kind'] ?? 'common') !== 'name') !== [];
            if ($r !== null && ($r['kind'] ?? '') === 'name' && $u['cap'] && !$commonToo) {
                // Имя из большого словаря (Сергей, Москва): имя собеседника или место, а не понятие графа.
                $sit['names'][] = $u['text'];
                if ($mods !== [] && $sit['nps'] !== []) $mods = $this->clauseMods($sit, $mods, ['lemma' => $u['low'], 'grams' => []]);
                $this->np($sit, null, $u['text'], ['nom'], $prep, $mods, $num, $afterCopula, 'name');
                $mods = []; $num = null; $prep = null; $det = [];
                continue;
            }
            if ($r === null) {
                // Незнакомое слово. С большой буквы не в начале — имя; иначе — незнакомое понятие (спросить, выучить).
                if ($u['cap'] && !$isFirst) { $sit['names'][] = $u['text']; if ($mods !== [] && $sit['nps'] !== []) $mods = $this->clauseMods($sit, $mods, ['lemma' => $u['low'], 'grams' => []]); $this->np($sit, null, $u['text'], ['nom'], $prep, $mods, $num, $afterCopula, 'name'); }
                else {
                    // Падеж незнакомого слова — по предлогу или по согласованному прилагательному («густыми мазками» — тв. мн.).
                    $cases = $prep !== null ? $this->governCases($prep) : [];
                    if ($cases === [] && $mods !== []) $cases = array_values(array_unique(array_map(fn($g) => explode('_', (string)$g)[0], (array)(end($mods)['grams'] ?? []))));
                    $sit['unknown'][] = $u['low'];
                    $this->np($sit, null, $u['low'], $cases ?: ['nom', 'acc'], $prep, $mods, $num, $afterCopula, 'unknown', $det);
                    $li = count($sit['nps']) - 1;
                    if ($sit['nps'][$li]['head'] === $u['low']) $sit['nps'][$li]['grams'] = $mods !== [] ? (array)(end($mods)['grams'] ?? []) : [];
                }
                $mods = []; $num = null; $prep = null; $det = [];
                continue;
            }
            // Местоимение-определитель без своего смысла перед существительным («всего деревьев», «тот случай») — признак
            // этого существительного, как прилагательное, а не отдельный предмет.
            if (($r['class'] ?? '') === 'pointer' && str_starts_with((string)$r['concept'], 'lex:')) {
                foreach (array_slice($units, $k + 1) as $nu) {
                    if ($nu['t'] !== 'word') break;
                    if (array_filter($this->word->analyze($nu['low']), fn($a) => $a['pos'] === 'NOUN') !== []) $r['class'] = 'property';
                    break;
                }
            }
            $class = $r['class'];
            if ($class === 'relation' && $r['pos'] === 'PREP') { $prep = $r['lemma']; continue; }
            if ($class === 'relation') { $sit['conj'][] = $r['concept']; continue; }   // союз: «а», «и», «чтобы»
            if ($class === 'ritual') { $sit['ritual'][] = $r['concept']; continue; }
            if ($class === 'question') {
                $sit['qword'] ??= $r['concept'];
                if ($prep !== null) { $sit['qprep'] = $prep; $prep = null; }
                continue;
            }
            if ($class === 'mood') { $sit['mood'][] = $r['concept']; if ($r['pos'] !== 'VERB') continue; }
            if ($class === 'attitude') { if ($r['concept'] === 'att:not') $sit['neg'] = 'yes'; continue; }
            if ($r['concept'] === 'ptr:such') { $sit['such'] = 'yes'; continue; }
            if ($r['concept'] === 'ptr:this' && ($r['pos'] === 'PART' || ($sit['nps'] !== [] && !$afterCopula && $r['pos'] !== 'NOUN'))) {
                if ($sit['nps'] !== [] || $sit['qword'] !== null) { $sit['copula'] = 'yes'; $afterCopula = true; }
                continue;
            }
            if ($r['pos'] === 'VERB') {
                $sit['verbs'][] = ['lemma' => $r['lemma'], 'concept' => $r['concept'], 'grams' => $r['grams']];
                if ($sit['verb'] === null && !in_array('inf', $r['grams'], true)) { $sit['verb'] = $r['lemma']; $sit['verb_gram'] = $r['grams'][0]; }
                continue;
            }
            if (in_array($r['pos'], ['ADJ', 'NUM'], true) || ($r['pos'] === 'PRON' && $class === 'property')) {
                if ($r['pos'] === 'NUM' && $r['value'] !== null) $num = [$r['value'], 1];
                // Указание и количество («каждый», «другой», «который», «весь») — не свойство сущности, а определитель группы
                // (word.determiner, Т6, D-291r): в имени понятия не участвует — «каждый знак» — знак.
                elseif (($role = $this->determiner((string)$r['lemma'])) !== null) $det[] = ['lemma' => $r['lemma'], 'role' => $role];
                else $mods[] = ['lemma' => $r['lemma'], 'concept' => $r['concept'], 'grams' => $r['grams']];
                continue;
            }
            if (in_array($class, ['manner', 'quantity'], true) && $r['pos'] === 'ADV') { $sit['manner'][] = $r['concept']; continue; }
            // Главное слово именной группы: существительное, личное местоимение, указание.
            // Причастный оборот (Т6): причастие, не согласное с этим существительным («династию, правившую Египтом»), —
            // признак прежней группы, с которой согласуется (оборот: причастие и его зависимое), а не этой.
            if ($mods !== [] && $sit['nps'] !== []) $mods = $this->clauseMods($sit, $mods, $r);
            $this->np($sit, $r, $r['lemma'], $r['cases'], $prep, $mods, $num, $afterCopula, 'word', $det);
            $mods = []; $num = null; $prep = null; $det = [];
        }
        foreach ($pendingDims ?? [] as $d) if ($sit['nps'] !== []) self::addDims($sit['nps'][0], $d);
        if ($mods !== [] && $sit['nps'] !== []) {
            // Прилагательные после главного слова: «стол большой?» — признак последней группы.
            $sit['nps'][count($sit['nps']) - 1]['pred_mods'] = $mods;
        }
        $this->roles($sit);
        // Правила восприятия (RitaSyntax, rita_syntax_rule): у каждого слова — главное слово и вид связи.
        $sit['tree'] = $this->syntax()->tree($sit['tree_in'] ?? [], $sit['dashes'] ?? [], $sit['names']);
        $this->trace->step('sentence', 'sentence.parse@1', sprintf('%d слов, %d групп, связка %s', $sit['words'], count($sit['nps']), $sit['copula']));
        return $sit;
    }

    private ?RitaSyntax $syntax = null;

    public function syntax(): RitaSyntax { return $this->syntax ??= new RitaSyntax($this->mem, $this->word); }

    private static function addDims(array &$np, array $d): void
    {
        if ($d['t'] === 'dims') $np['dims']['list'] = $d['vals'];
        else $np['dims']['named'][$d['name']] = $d['val'];
    }

    /** Лучшее чтение слова: лемма со значением; при предлоге — падежи по управлению. */
    private ?array $determiners = null;

    /** Роль определителя (word.determiner: relative | quantifier | identity | degree) или null. */
    private function determiner(string $lemma): ?string
    {
        if ($this->determiners === null) {
            $this->determiners = [];
            try { foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'word.determiner' AND version = 1") as $x) $this->determiners[(string)$x['key_name']] = (string)$x['dir']; }
            catch (Throwable) {}
        }
        return $this->determiners[$lemma] ?? null;
    }

    private function clauseMods(array &$sit, array $mods, array $r): array
    {
        $g = null;
        foreach ($this->word->analyze((string)$r['lemma']) as $a) if (!empty($a['gender'])) { $g = (string)$a['gender']; break; }
        $keep = [];
        foreach ($mods as $m) {
            $isPart = array_filter($this->word->analyze((string)$m['lemma']), fn($a) => ($a['status'] ?? '') === 'participle' || preg_match('/(вш|ющ|ущ|ащ|ящ|енн|ённ|анн|янн|ем|им)(ий|ый)$/u', (string)$a['lemma'])) !== [];
            if (!$isPart || self::agrees((array)$m['grams'], (array)$r['grams'], $g)) { $keep[] = $m; continue; }
            $last = count($sit['nps']) - 1;
            $lg = null;
            foreach ($this->word->analyze((string)$sit['nps'][$last]['head']) as $a) if (!empty($a['gender'])) { $lg = (string)$a['gender']; break; }
            $lastGrams = array_map(fn($c) => $c . '_' . (str_contains(implode(' ', (array)($sit['nps'][$last]['grams'] ?? [])), '_pl') ? 'pl' : 'sg'), (array)$sit['nps'][$last]['cases']);
            if (self::agrees((array)$m['grams'], $lastGrams, $lg)) $sit['nps'][$last]['clause'][] = ['lemma' => $m['lemma'], 'object' => $r['lemma']];
            else $keep[] = $m;
        }
        return $keep;
    }

    /** Граммема и род подлежащего — последнего чтения-существительного в именительном без предлога. → [число, род] | null */
    private function subjectGram(array $sit): ?array
    {
        $np = end($sit['nps']);
        if (!$np || $np['prep'] !== null || !in_array('nom', (array)$np['cases'], true) || !in_array($np['pos'] ?? 'NOUN', ['NOUN', 'PROPN'], true)) return null;
        foreach (array_reverse($sit['readings']) as $rd) {
            if (!in_array($rd['pos'] ?? '', ['NOUN', 'PROPN', null], true)) continue;
            $num = null;
            foreach ((array)$rd['gram'] as $g) if (str_starts_with((string)$g, 'nom_')) { $num = explode('_', (string)$g)[1] ?? null; break; }
            $gender = null;
            foreach ($this->word->analyze(mb_strtolower((string)$rd['word'])) as $a) if ($a['lemma'] === $rd['lemma'] && !empty($a['gender'])) { $gender = (string)$a['gender']; break; }
            return [$num ?? 'sg', $gender];
        }
        return null;
    }

    /** Дальше в предложении есть слово, которое бывает только глаголом в личной форме. */
    private function verbAhead(array $units, int $k): bool
    {
        foreach (array_slice($units, $k + 1) as $u) {
            if ($u['t'] === 'punct' && in_array($u['text'], ['.', '!', '?', ';'], true)) break;
            if ($u['t'] !== 'word') continue;
            $as = $this->word->analyze($u['low']);
            if ($as !== [] && array_filter($as, fn($a) => ($a['pos'] ?? '') !== 'VERB' || !self::finite((string)$a['gram'])) === []) return true;
        }
        return false;
    }

    private static function finite(string $g): bool { return (bool)preg_match('/^(past_(m|f|n|pl)|[123][sp])$/', $g); }

    private function verbHomonym(string $low, array $r, array $subj): array
    {
        [$num, $gender] = $subj;
        $as = array_merge(array_filter($this->word->analyze($low), fn($a) => ($a['pos'] ?? '') === 'VERB'), $this->word->lexHomonyms($low, 'VERB'));
        foreach ($as as $a) {
            $g = (string)$a['gram'];
            if (!self::finite($g)) continue;
            $ok = $num === 'pl' ? in_array($g, ['past_pl', '3p'], true) : ($g === '3s' || ($g === 'past_' . ($gender ?? 'm')) || ($gender === null && str_starts_with($g, 'past_') && $g !== 'past_pl'));
            if (!$ok) continue;
            $lemma = (string)$a['lemma'];
            $this->word->lemma($lemma);
            $senses = $this->word->senses($lemma);
            $this->trace->read('rita_lex:' . $lemma);
            return ['lemma' => $lemma, 'pos' => 'VERB', 'grams' => [$g], 'cases' => [], 'concept' => $senses[0]['concept'] ?? 'lex:' . $lemma,
                'class' => $senses[0]['class'] ?? 'action', 'fit' => 1, 'value' => null, 'kind' => 'common'];
        }
        return $r;
    }

    private function genitiveReading(string $low, array $r): array
    {
        $by = [];
        foreach ($this->word->analyze($low) as $a) if (($a['pos'] ?? '') === 'NOUN' && $a['lemma'] !== $r['lemma'] && str_starts_with((string)$a['gram'], 'gen_')) $by[$a['lemma']][] = (string)$a['gram'];
        foreach ($by as $lemma => $grams) {
            if (!($this->meaningful)((string)$lemma)) continue;
            $senses = $this->word->senses((string)$lemma);
            return ['lemma' => (string)$lemma, 'pos' => 'NOUN', 'grams' => array_values(array_unique($grams)), 'cases' => ['gen'], 'concept' => $senses[0]['concept'] ?? 'lex:' . $lemma,
                'class' => $senses[0]['class'] ?? 'object', 'fit' => 1, 'value' => null, 'kind' => 'common'];
        }
        return $r;
    }

    /** Согласуются ли граммемы прилагательного («gen_sg_m») с формой существительного («gen_sg», род). */
    private static function agrees(array $adj, array $noun, ?string $gender): bool
    {
        foreach ($adj as $ag) {
            $p = explode('_', (string)$ag);
            foreach ($noun as $ng) {
                $q = explode('_', (string)$ng);
                if (($p[0] ?? '') !== ($q[0] ?? '') || ($p[1] ?? '') !== ($q[1] ?? '')) continue;
                if (($p[1] ?? '') === 'pl' || !isset($p[2]) || $gender === null || $gender === '' || $p[2] === $gender) return true;
            }
        }
        return false;
    }

    /** Прилагательное, согласованное со следующим словом-существительным, вместо существительного той же формы. */
    private function adjBeforeNoun(string $low, array $r, array $units, int $k): array
    {
        $adj = array_values(array_filter($this->word->analyze($low), fn($a) => $a['pos'] === 'ADJ' && ($a['status'] ?? '') !== 'participle'));
        if ($adj === []) return $r;
        $next = null;
        foreach (array_slice($units, $k + 1) as $nu) { if ($nu['t'] === 'word') $next = $nu; break; }
        if ($next === null) return $r;
        $nouns = array_values(array_filter($this->word->analyze($next['low']), fn($a) => $a['pos'] === 'NOUN'));
        if ($nouns === [] || array_filter($this->word->analyze($next['low']), fn($a) => $a['pos'] === 'VERB') !== []) return $r;
        $grams = array_values(array_unique(array_column($adj, 'gram')));
        foreach ($nouns as $n) {
            if (!self::agrees($grams, [(string)$n['gram']], (string)($n['gender'] ?? ''))) continue;
            $lemma = (string)$adj[0]['lemma'];
            $senses = $this->word->senses($lemma);
            $cases = array_values(array_unique(array_map(fn($x) => explode('_', (string)$x)[0], $grams)));
            return ['lemma' => $lemma, 'pos' => 'ADJ', 'grams' => $grams, 'cases' => $cases, 'concept' => $senses[0]['concept'] ?? 'lex:' . $lemma,
                'class' => $senses[0]['class'] ?? 'property', 'fit' => 1, 'value' => null, 'kind' => 'common'];
        }
        return $r;
    }

    private function agreeHomonym(string $low, array $r, array $adjGrams, ?string $prep): array
    {
        if ($adjGrams === []) return $r;
        $g = null;
        foreach ($this->word->analyze($low) as $a) if ($a['lemma'] === $r['lemma'] && !empty($a['gender'])) { $g = (string)$a['gender']; break; }
        if (self::agrees($adjGrams, (array)$r['grams'], $g)) return $r;
        $by = [];
        foreach ($this->word->lexHomonyms($low) as $a) $by[$a['lemma']][] = $a;
        foreach ($by as $lemma => $as) {
            $grams = array_values(array_unique(array_column($as, 'gram')));
            if (!self::agrees($adjGrams, $grams, (string)($as[0]['gender'] ?? ''))) continue;
            $this->word->lemma((string)$lemma);   // лемма большого словаря подтягивается — дальше её формы разбираются
            $cases = array_values(array_unique(array_map(fn($x) => explode('_', (string)$x)[0], $grams)));
            $senses = $this->word->senses((string)$lemma);
            $this->trace->read('rita_lex:' . $lemma);
            return ['lemma' => (string)$lemma, 'pos' => 'NOUN', 'grams' => $grams, 'cases' => $cases, 'concept' => $senses[0]['concept'] ?? 'lex:' . $lemma,
                'class' => $senses[0]['class'] ?? 'object', 'fit' => 1, 'value' => null, 'kind' => $as[0]['kind'] ?? 'common'];
        }
        return $r;
    }

    private function reading(string $low, ?string $prep): ?array
    {
        $byLemma = [];
        foreach ($this->word->analyze($low) as $a) $byLemma[$a['lemma']][] = $a;
        // Форма определителя («котором» — который) не уступает редкому слову большого словаря («котор»).
        foreach (array_keys($byLemma) as $l) if ($this->determiner((string)$l) !== null) { $byLemma = [$l => $byLemma[$l]]; break; }
        $allowed = $prep !== null ? $this->governCases($prep) : null;
        $best = null;
        foreach ($byLemma as $lemma => $as) {
            $senses = $this->word->senses((string)$lemma);
            if ($senses === []) continue;
            $grams = array_values(array_unique(array_map(fn($a) => $a['gram'], $as)));
            $cases = array_values(array_unique(array_filter(array_map(fn($g) => explode('_', $g)[0], $grams),
                fn($c) => in_array($c, ['nom', 'gen', 'dat', 'acc', 'ins', 'prep'], true))));
            $cases = self::locative($cases, $allowed, $low);
            $caseFit = $allowed === null || array_intersect($cases, $allowed) !== [];
            // Повелительное наклонение уступает любому другому прочтению: «мой брат» — местоимение, а не «мой» от «мыть».
            $fit = ($caseFit ? 2 : 0) + ($grams !== [] && array_filter($grams, fn($g) => !str_starts_with((string)$g, 'imper')) === [] ? 0 : 1);
            $cand = ['lemma' => (string)$lemma, 'pos' => $as[0]['pos'], 'grams' => $grams, 'kind' => $as[0]['kind'] ?? 'common',
                'cases' => $allowed !== null && $caseFit ? array_values(array_intersect($cases, $allowed)) : $cases,
                'concept' => $senses[0]['concept'], 'class' => $senses[0]['class'], 'fit' => $fit,
                'value' => str_starts_with((string)$senses[0]['concept'], 'num:') ? (int)substr((string)$senses[0]['concept'], 4) : null];
            if ($best === null || $cand['fit'] > $best['fit'] || ($cand['fit'] === $best['fit'] && (string)$lemma === $low && $best['lemma'] !== $low)) $best = $cand;
        }
        if ($best) { $this->trace->read("rita_sense:{$best['lemma']}#1"); return $best; }
        // Слово есть в словаре, но его смысла в графе ещё нет: класс — по части речи, понятие — lex:<лемма>.
        // При нескольких леммах первой берётся та, для которой в картине мира есть понятие («день», а не «деть»).
        // Повелительное наклонение и здесь уступает: «бондарь» — существительное, а не «бондарить».
        $notImper = fn(array $as) => array_filter($as, fn($a) => !str_starts_with((string)$a['gram'], 'imper')) !== [] ? 1 : 0;
        // При равенстве — словарная форма: «ворона» — лемма «ворона», а не род. п. «ворона» (птица-ворон).
        uksort($byLemma, fn($x, $y) => [(int)($this->meaningful)((string)$y), $notImper($byLemma[$y]), (int)((string)$y === $low)] <=> [(int)($this->meaningful)((string)$x), $notImper($byLemma[$x]), (int)((string)$x === $low)]);
        foreach ($byLemma as $lemma => $as) {
            $pos = (string)$as[0]['pos'];
            $class = self::POS_CLASS[$pos] ?? null;
            if ($class === null) continue;
            $grams = array_values(array_unique(array_map(fn($a) => $a['gram'], $as)));
            $cases = array_values(array_unique(array_filter(array_map(fn($g) => explode('_', $g)[0], $grams),
                fn($c) => in_array($c, ['nom', 'gen', 'dat', 'acc', 'ins', 'prep'], true))));
            $cases = self::locative($cases, $allowed, $low);
            if ($allowed !== null && array_intersect($cases, $allowed) !== []) $cases = array_values(array_intersect($cases, $allowed));
            $this->trace->read('rita_lex:' . $lemma);
            return ['lemma' => (string)$lemma, 'pos' => $pos, 'grams' => $grams, 'cases' => $cases, 'concept' => 'lex:' . $lemma,
                'class' => $class, 'fit' => 1, 'value' => null, 'kind' => $as[0]['kind'] ?? 'common'];
        }
        return null;
    }

    /**
     * Второй предложный (местный) падеж: «в лесу», «в саду», «на мосту» — словарь знает форму на -у/-ю как дательный;
     * после предлога места она — предложный.
     */
    private static function locative(array $cases, ?array $allowed, string $low): array
    {
        if ($allowed === null || !in_array('prep', $allowed, true) || in_array('prep', $cases, true) || !in_array('dat', $cases, true) || !preg_match('/[уую]$/u', $low)) return $cases;
        $cases[] = 'prep';
        return $cases;
    }

    private function governCases(string $prep): array
    {
        return array_map(fn($r) => $r['gram'], $this->mem->rows('SELECT gram FROM rita_govern WHERE head = ? ORDER BY ord', [$prep]));
    }

    private function np(array &$sit, ?array $r, string $head, array $cases, ?string $prep, array $mods, ?array $num, bool $right, string $kind, array $det = []): void
    {
        // «на одной ножке»: предложная группа сразу после группы — её признак, а не отдельный участник.
        $np = ['head' => $head, 'concept' => $r['concept'] ?? null, 'class' => $r['class'] ?? 'object', 'pos' => $r['pos'] ?? 'NOUN',
            'cases' => $cases, 'prep' => $prep, 'mods' => $mods, 'num' => $num, 'side' => $right ? 'right' : 'left', 'kind' => $kind, 'attrs' => []]
            + ($det !== [] ? ['det' => $det] : []);
        $last = $sit['nps'] === [] ? null : count($sit['nps']) - 1;
        if ($prep !== null && in_array($prep, ['на', 'с', 'без'], true) && $last !== null && $sit['nps'][$last]['prep'] === null && $sit['verb'] === null) {
            $sit['nps'][$last]['attrs'][] = $np;
            return;
        }
        $sit['nps'][] = $np;
    }

    /** Роли групп: предлог → по rita_govern; без предлога — подлежащее (им.), дополнение (вин.), левая и правая части связки. */
    private function roles(array &$sit): void
    {
        $sit['roles'] = [];
        foreach ($sit['nps'] as $i => $np) {
            $role = null;
            if ($np['prep'] !== null) {
                foreach ($this->mem->rows('SELECT gram, role FROM rita_govern WHERE head = ? ORDER BY ord', [$np['prep']]) as $g) {
                    if (in_array($g['gram'], $np['cases'], true)) { $role = $g['role']; break; }
                }
                $role ??= 'about';
            } elseif ($np['kind'] === 'name') $role = 'name';
            elseif ($sit['copula'] === 'yes') $role = $np['side'] === 'right' ? 'right' : (isset($sit['roles']['left']) ? 'left2' : 'left');
            elseif (in_array('nom', $np['cases'], true) && !isset($sit['roles']['subj'])) {
                $role = in_array('acc', $np['cases'], true) && $sit['verb'] === 'звать' ? 'obj' : 'subj';
            } elseif (in_array('acc', $np['cases'], true)) $role = 'obj';
            elseif (in_array('gen', $np['cases'], true)) $role = 'gen';
            elseif (in_array('dat', $np['cases'], true)) $role = 'dat';
            else $role = 'other';
            if (isset($sit['roles'][$role])) $role .= '_' . $i;
            $sit['roles'][$role] = $i;
            $sit['nps'][$i]['role'] = $role;
        }
        // Слово, требующее дательного («нужно», «надо»), а дательного по порядку падежей нет: «Что нужно авиации?» (форма
        // совпадает с родительным), «городскому такси» (несклоняемое) — дательный у первой группы, где он возможен (П-156, E-82).
        if (!isset($sit['roles']['dat'])) {
            $heads = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'case.dat_head' AND version = 1"), 'key_name');
            $lemmas = array_column($sit['readings'] ?? [], 'lemma');
            if (array_intersect($heads, $lemmas) !== []) foreach ($sit['nps'] as $i => $np) {
                if ($np['prep'] !== null || !in_array('dat', (array)$np['cases'], true)) continue;
                // Есть другая группа в именительном — она подлежащее, а эта зависит от неё: «Для чего нужно правило
                // безопасности?» — не «правилу безопасности».
                foreach ($sit['nps'] as $j => $o) if ($j !== $i && $o['prep'] === null && in_array('nom', (array)$o['cases'], true)) break 2;
                unset($sit['roles'][(string)($np['role'] ?? '')]);
                $sit['roles']['dat'] = $i; $sit['nps'][$i]['role'] = 'dat';
                break;
            }
        }
    }
}
