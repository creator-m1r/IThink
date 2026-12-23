<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../../knowledge/lexicon/RitaWord.php';
require_once __DIR__ . '/../../infra/RitaTrace.php';
require_once __DIR__ . '/../../knowledge/rules/RitaBranch.php';
require_once __DIR__ . '/../../knowledge/world/RitaWorld.php';
require_once __DIR__ . '/../../perception/RitaPerceive.php';
require_once __DIR__ . '/RitaSentence.php';
require_once __DIR__ . '/RitaExtract.php';
require_once __DIR__ . '/RitaNormalize.php';
require_once __DIR__ . '/../../core/RitaCore.php';
require_once __DIR__ . '/RitaConnect.php';
require_once __DIR__ . '/../../ports/RitaPorts.php';
require_once __DIR__ . '/../../competences/math/RitaMathMind.php';
require_once __DIR__ . '/../../competences/math/RitaMathAlgo.php';

/**
 * Понимание как конструкция (Rita/docs/39-COMPREHEND.md): реплика человека → намерение → конструкция (сущности, роли,
 * величины, связи) → алгоритм над сущностями-переменными → решение с объяснением → память конструкции.
 *
 *   intent      оболочка просьбы («слушай, а можешь…», «мне нужно узнать…», «реши, пожалуйста,») отделяется от сути по
 *               устройству частей: часть без чисел и без предметов — оболочка, её глагол — намерение; опечатки
 *               исправляются разбором (RitaSentence → RitaWord::correct), суть передаётся решателям исправленной;
 *   construct   каждое слово получает назначение (сущность, действие, признак, величина, отношение, связка, вопрос,
 *               указание, отрицание, оболочка) и понятие картины мира; числа — величину (понятие, единица СИ) или счёт
 *               предмета; связи — рамками RitaExtract; подпись конструкции — устройство без чисел и имён;
 *   solve       решатели — алгоритмы над одной и той же конструкцией: рамки задач (RitaMathAlgo), сеть законов
 *               (RitaProblem), счёт предметов и выражения (RitaMathMind), отношения картины мира (род и вид, целое и
 *               часть, сравнение, доля). Побеждает решение, которое объяснило больше чисел условия и опирается на более
 *               определённое правило; выбранный алгоритм конструкции запоминается (rita_construct) и при тех же связях
 *               с другими числами идёт первым;
 *   explain     как понято (намерение, сущности, величины, искомое) и как решено (алгоритм, шаги).
 *
 * В коде — только порядок и правила разбора; слова, понятия, законы, единицы — в памяти.
 */
final class RitaComprehend
{
    /** Назначение слова по части речи и смысловому классу. */
    public const FN = ['entity', 'action', 'attribute', 'quantity', 'unit', 'relation', 'link', 'ask', 'reference', 'polarity', 'manner', 'mood', 'act', 'name', 'unknown'];
    /** Определённость алгоритма: чем выше, тем уже правило и надёжнее ответ при равном числе объяснённых чисел. */
    // verified — решатели с независимой проверкой ответа (физика, геометрия, анализ, дискретная; D-244l).
    private const RANK = ['memory' => 9, 'verified' => 7, 'algo' => 6, 'equation' => 6, 'rule' => 5, 'problem' => 4, 'mind' => 2];
    private const VERIFIED = ['physics', 'geometry', 'derivative', 'integral', 'limit', 'study', 'probability', 'statistics', 'combinatorics', 'progression'];

    private ?RitaProblem $problem = null;
    private ?RitaMathAlgo $algo = null;
    private ?array $units = null;
    private ?RitaNormalize $normalizer = null;

    public function __construct(private RitaMemory $mem, private RitaWord $word, private RitaWorld $world, private RitaSentence $parser, private RitaTrace $trace) {}

    /** Нормализатор ввода (опечатки, латиница, разговорные формы, слитно-раздельно) — строится один раз на модуль. */
    private function normalizer(): RitaNormalize
    {
        return $this->normalizer ??= new RitaNormalize($this->mem, $this->word);
    }

    public static function make(RitaMemory $mem, RitaWord $word, ?RitaWorld $world = null): self
    {
        $t = new RitaTrace();
        $w = $world ?? new RitaWorld($mem, $t);
        $parser = new RitaSentence($word, $mem, $t, fn(string $l): bool => $word->senses($l) !== [] || $w->findByName($l, []) !== null || $w->hasHead($l));
        return new self($mem, $word, $w, $parser, $t);
    }

    // ── 1. Намерение ──────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * → { text, core, wrapper: [слова], intent: ?лемма, kind: solve|ask|learn|command|talk, corrections: [{from,to}], question: bool }
     */
    public function intent(string $text): array
    {
        $raw = trim($text);
        $corrections = [];
        // Нормализация ввода (RitaNormalize, f9-1-3): опечатки по клавиатуре и звучанию, латиница вместо кириллицы,
        // разговорные формы, слитно-раздельно. Обычная реплика проходит без правок и без цены; каждая правка честно
        // идёт в corrections (fixed_from), ответ не делает вид, что человек написал правильно.
        $norm = $this->normalizer()->text($raw);
        $text = (string)$norm['fixed'];
        if ($norm['changed']) foreach ($norm['fixed_from'] as $f) $corrections[] = ['from' => $f['from'], 'to' => $f['to'], 'kind' => $f['kind']];
        $fixed = $this->ellipsis($this->bounded($this->corrected($this->colloquial($text, $corrections), $corrections)));
        // Части по запятым, двоеточиям и тире: ведущие части-оболочки отделяются, пока за ними есть суть.
        $parts = preg_split('/(?<=[,:;])\s+/u', $fixed) ?: [$fixed];
        $wrapper = []; $intent = null; $k = 0;
        while ($k < count($parts) - 1) {
            $p = $parts[$k];
            $colon = str_ends_with(rtrim($p), ':');
            $info = $this->clause(rtrim($p, ' ,:;'));
            if (!$colon && !$info['wrapper']) break;
            if ($info['nums'] > 0 || $info['ask']) break;
            $wrapper = [...$wrapper, ...$info['words']];
            // Намерение — последний глагол оболочки: «Слушай, а можешь посчитать» — посчитать; «помоги… решить» — решить.
            $intent = $info['verb'] ?? $intent;
            $k++;
        }
        $core = trim(implode(' ', array_slice($parts, $k)));
        if ($core === '') { $core = $fixed; $wrapper = []; }
        $nums = count(array_filter($this->tokens($core), fn($t) => $t['t'] === 'num'));
        $question = str_contains($core, '?') || preg_match('/^(сколько|чему|какой|какая|какое|каков|какова|кто|что|где|когда|почему|зачем|как|чем|сравни|найди|найдите|вычисли|посчитай|реши)/iu', $core) === 1;
        $first = $this->clause($core);
        $intent ??= $first['verb'];
        $imper = $first['imper'] || $intent !== null;
        $kind = $nums > 0 && ($question || $imper || str_contains($core, '=')) ? 'solve' : ($question ? 'ask' : ($imper ? 'command' : (count($first['words']) >= 3 ? 'learn' : 'talk')));
        $this->board()->conclude('intent', ['kind' => $kind, 'verb' => $intent, 'wrapper' => implode(' ', $wrapper), 'core' => $core, 'corrections' => $corrections], $raw);
        $this->trace->step('comprehend', 'comprehend.intent@1', "{$kind}" . ($intent !== null ? " ({$intent})" : '') . ($wrapper !== [] ? '; оболочка: ' . implode(' ', $wrapper) : ''));
        return ['text' => $raw, 'fixed' => $fixed, 'core' => $core, 'wrapper' => $wrapper, 'intent' => $intent, 'kind' => $kind, 'corrections' => $corrections, 'question' => $question];
    }

    /**
     * Многоуровневое понимание сообщения: части (предложения и обороты RitaInput) → намерение каждой по её устройству
     * (таблица ветвлений comprehend.part: ритуал, задача, условие, вопрос, просьба, повествование) → смысловые части:
     * условия задачи собираются с её вопросом в одну задачу, просьба без чисел перед условием («Реши задачу:») — её
     * оболочка; остальное — отдельные намерения со своим ответом.
     * → list<{text, kind, parts: list<string>}>
     */
    public function segments(array $parts): array
    {
        $branch = new RitaBranch($this->mem, $this->trace);
        $kinds = [];
        foreach ($parts as $p) {
            $f = $this->partFacts((string)$p);
            try { $kinds[] = (string)$branch->decide('comprehend.part', $f)['value']; } catch (Throwable) { $kinds[] = 'statement'; }
        }
        $out = []; $buf = []; $lead = null;
        $flush = function () use (&$out, &$buf, &$lead) {
            if ($lead !== null) { $out[] = ['text' => $lead, 'kind' => 'command', 'parts' => [$lead]]; $lead = null; }
            foreach ($buf as $b) $out[] = ['text' => $b, 'kind' => 'statement', 'parts' => [$b]];
            $buf = [];
        };
        foreach ($parts as $i => $p) {
            $k = $kinds[$i];
            // Просьба с числами без вопроса, за которой идёт вопрос («Реши задачу: машина ехала 2 часа… Какое расстояние?») —
            // условие этого вопроса, а не отдельная задача.
            if ($k === 'task' && isset($parts[$i + 1]) && $this->partFacts((string)$p)['question'] === 'no' && in_array($kinds[$i + 1], ['question', 'task'], true)
                && $this->partFacts((string)$parts[$i + 1])['question'] === 'yes') $k = 'condition';
            if ($k === 'condition') {
                // Условие задачи ждёт свой вопрос; повествование между ними («она отдала 2 яблока Пете») — тоже условие.
                if ($lead === null && $buf === [] && $out !== [] && end($out)['kind'] === 'command' && count(end($out)['parts']) === 1) $lead = array_pop($out)['text'];
                $buf[] = (string)$p;
                continue;
            }
            // Условие и повеление без чисел («Катеты 3 и 4. Найди гипотенузу») — одна задача (D-242l).
            $imper = in_array($k, ['command', 'task'], true) && preg_match('/^\s*(найди|найдите|вычисли|вычислите|определи|определите|составь|составьте|докажи|реши|решите)\b/iu', (string)$p) === 1;
            if ($imper && $buf === []) {
                // Предыдущая часть с числами («Даны векторы a(1; 2) и b(3; −1).») — её условие.
                // Задача без вопроса и повеления («Даны векторы …») — тоже условие.
                $pf = $out !== [] ? $this->partFacts(end($out)['text']) : null;
                if ($pf !== null && $lead === null && $pf['nums'] > 0 && (end($out)['kind'] !== 'task' || ($pf['question'] === 'no' && $pf['imper'] === 'no' && count(end($out)['parts']) === 1))) $buf[] = array_pop($out)['text'];
                else $imper = false;
            }
            if ($k === 'task' || $imper || ($buf !== [] && in_array($k, ['question'], true) && $this->asksQuantity((string)$p))) {
                $chunk = [...($lead !== null ? [$lead] : []), ...$buf, (string)$p];
                if ($lead === null && $buf === [] && $out !== [] && end($out)['kind'] === 'command' && $this->partFacts(end($out)['text'])['nums'] === 0) { $prev = array_pop($out); array_unshift($chunk, $prev['text']); }
                $out[] = ['text' => implode(' ', $chunk), 'kind' => 'task', 'parts' => $chunk];
                $buf = []; $lead = null;
                continue;
            }
            if ($buf !== [] && $k === 'statement') { $buf[] = (string)$p; continue; }
            $flush();
            $out[] = ['text' => (string)$p, 'kind' => $k, 'parts' => [(string)$p]];
        }
        $flush();
        $this->board()->conclude('segments', array_map(fn($sg) => ['kind' => $sg['kind'], 'text' => $sg['text']], $out));
        $this->trace->step('comprehend', 'comprehend.segments@1', implode(' + ', array_map(fn($s) => $s['kind'], $out)));
        return $out;
    }

    /** Вопрос о количестве или величине: «Сколько…?», «Какое расстояние…?», «Чему равно…?». */
    private function asksQuantity(string $text): bool
    {
        // Вопрос о времени суток — тоже вопрос о величине: «Когда он приехал?» после условия о выезде и пути.
        // Модуль времени — за портом math (language → ports, как и прочие решатели).
        if ($this->ports()->port('math')->call(['op' => 'clock.asks', 'text' => $text]) === true) return true;
        $sit = $this->sit($text);
        if (in_array($sit['qword'], ['q:howmany'], true)) return true;
        try { return $this->problems()->model('1 ' . $text) !== null || RitaMathMind::looks('1 ' . $text); } catch (Throwable) { return false; }
    }

    /** Признаки части для таблицы comprehend.part. */
    private array $factsMemo = [];

    public function partFacts(string $text): array
    {
        if (isset($this->factsMemo[$text])) return $this->factsMemo[$text];
        return $this->factsMemo[$text] = $this->partFactsOf($text);
    }

    private function partFactsOf(string $text): array
    {
        $sit = $this->sit($text);
        $toks = $this->tokens($text);
        $nums = count(array_filter($toks, fn($t) => $t['t'] === 'num'));
        $entities = 0;
        foreach ($sit['nps'] as $n) if (($n['kind'] ?? '') !== 'name' && !str_starts_with((string)($n['concept'] ?? ''), 'ptr:') && !str_starts_with((string)($n['concept'] ?? ''), 'rit:')) $entities++;
        $imper = false;
        foreach ($sit['readings'] as $r) if (($r['pos'] ?? '') === 'VERB' && array_filter((array)($r['gram'] ?? []), fn($g) => str_starts_with((string)$g, 'imper')) !== []) $imper = true;
        $f = $this->connect()->formula($text);
        return ['nums' => $nums, 'question' => $sit['qmark'] === 'yes' || $sit['qword'] !== null ? 'yes' : 'no', 'imper' => $imper ? 'yes' : 'no',
            'ritual' => $sit['ritual'], 'entities' => $entities, 'formula' => $f !== null && ($f['eq'] || count($f['concepts']) >= 3) ? 'yes' : 'no', 'words' => $sit['words']];
    }

    /** Разговорные формы (rita_order word.colloquial): «скока» → «сколько», «щас» → «сейчас», «чё» → «что». */
    private function colloquial(string $text, array &$out): string
    {
        static $map = null;
        try { $map ??= array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'word.colloquial' AND version = 1"), 'dir', 'key_name'); } catch (Throwable) { $map = []; }
        return (string)preg_replace_callback('/\p{L}+/u', function ($m) use ($map, &$out) {
            $low = mb_strtolower($m[0]);
            if (!isset($map[$low])) return $m[0];
            $to = (string)$map[$low];
            $out[] = ['from' => $m[0], 'to' => $to];
            return mb_substr($m[0], 0, 1) !== mb_substr($low, 0, 1) ? mb_strtoupper(mb_substr($to, 0, 1)) . mb_substr($to, 1) : $to;
        }, $text);
    }

    /**
     * Эллипсис и имена: число без существительного после глагола («она отдала 3», «он съел 4») — того же предмета, что
     * последнее сосчитанное («7 яблок» → «3 яблока»); слово, которое словарь знает только как имя собственное («пети»), —
     * с заглавной буквы.
     */
    private function ellipsis(string $text): string
    {
        $parts = preg_split('/(\s+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];
        $lastNoun = null;
        for ($i = 0; $i < count($parts); $i += 2) {
            $tok = $parts[$i];
            $core = trim($tok, ' ,.?!:;');
            if ($core === '') continue;
            $an = $this->word->analyze(mb_strtolower($core));
            if ($an !== [] && array_filter($an, fn($a) => ($a['kind'] ?? 'common') !== 'name') === [] && mb_substr($core, 0, 1) === mb_strtolower(mb_substr($core, 0, 1)))
                $parts[$i] = str_replace($core, mb_strtoupper(mb_substr($core, 0, 1)) . mb_substr($core, 1), $tok);
            if (!preg_match('/^\d+$/u', $core)) continue;
            $next = isset($parts[$i + 2]) ? trim($parts[$i + 2], ' ,.?!:;') : '';
            $nextNoun = null;
            foreach ($next !== '' ? $this->word->analyze(mb_strtolower($next)) : [] as $a) if (($a['pos'] ?? '') === 'NOUN' && ($a['kind'] ?? 'common') !== 'name') { $nextNoun = (string)$a['lemma']; break; }
            if ($nextNoun !== null) { $lastNoun = $nextNoun; continue; }
            if ($lastNoun === null) continue;
            // Число без предмета после глагола: подставить предмет в счётной форме нового числа.
            $prev = trim($parts[$i - 2] ?? '', ' ,.?!:;');
            $verb = $prev !== '' && array_filter($this->word->analyze(mb_strtolower($prev)), fn($a) => ($a['pos'] ?? '') === 'VERB') !== [];
            if (!$verb) continue;
            $n = (int)$core;
            $g = $n % 10 === 1 && $n % 100 !== 11 ? 'acc_sg' : ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 12 || $n % 100 > 14) ? 'gen_sg' : 'gen_pl');
            $form = $this->word->inflect($lastNoun, $g);
            if ($form !== null && $form !== '') $parts[$i] = preg_replace('/\d+/u', $core . ' ' . $form, $tok, 1) ?? $tok;
        }
        return implode('', $parts);
    }

    /**
     * Граница вопроса в сплошном тексте без знаков: «у маши было 7 яблок она отдала 3 сколько осталось» — вопросительное
     * слово (смысловой класс question) после числа или слова без знака перед ним начинает новое предложение-вопрос.
     */
    private function bounded(string $text): string
    {
        if (preg_match('/[.!?]\s+\S/u', $text)) return $text;
        $words = preg_split('/(\s+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];
        // Подлежащее-местоимение с глаголом посреди сплошного текста («было 10 конфет он съел 4») — новое предложение.
        for ($i = 2; $i + 2 < count($words); $i += 2) {
            $w = mb_strtolower($words[$i]); $prev = $words[$i - 2];
            if (preg_match('/[,.:;!?—-]$/u', $prev)) continue;
            $pron = array_filter($this->word->analyze($w), fn($a) => ($a['pos'] ?? '') === 'PRON' && str_starts_with((string)$a['gram'], 'nom')) !== [];
            $verb = array_filter($this->word->analyze(mb_strtolower(trim($words[$i + 2], ' ,.?!'))), fn($a) => ($a['pos'] ?? '') === 'VERB' && !in_array($a['gram'], ['inf'], true)) !== [];
            if ($pron && $verb && preg_match('/\d/u', implode('', array_slice($words, 0, $i)))) {
                $words[$i - 2] = rtrim($prev) . '.';
                $words[$i] = mb_strtoupper(mb_substr($words[$i], 0, 1)) . mb_substr($words[$i], 1);
            }
        }
        for ($i = 2; $i < count($words); $i += 2) {
            $w = mb_strtolower(trim($words[$i], ' ,.?!'));
            $prev = $words[$i - 2] ?? '';
            if ($w === '' || preg_match('/[,.:;!?—-]$/u', $prev)) continue;
            $q = false;
            foreach ($this->word->analyze($w) as $a) foreach ($this->word->senses((string)$a['lemma']) as $sn) if (($sn['class'] ?? '') === 'question') { $q = true; break 2; }
            if (!$q || !preg_match('/\d/u', implode('', array_slice($words, 0, $i)))) continue;
            $words[$i - 2] = rtrim($prev) . '.';
            $words[$i] = mb_strtoupper(mb_substr($words[$i], 0, 1)) . mb_substr($words[$i], 1);
            return implode('', $words);
        }
        return $text;
    }

    /**
     * Опечатка в числе по контексту действия: слово рядом с действием или числом («пят плюс три», «семь умножить на дват»),
     * которое само не число, — ближайшее слово-число на одну правку. Смысл места решает, каким словом должно быть слово.
     */
    private function numberContext(string $text, array &$out): string
    {
        $cs = $this->connect()->concepts($text);
        $isNum = fn(?array $c) => $c !== null && (str_starts_with($c['concept'], 'num:') || str_starts_with($c['concept'], 'var:'));
        $isOp = fn(?array $c) => $c !== null && str_starts_with($c['concept'], 'op:') && !in_array($c['concept'], ['op:lp', 'op:rp'], true);
        foreach ($cs as $i => $c) {
            if (!str_starts_with($c['concept'], 'word:') || mb_strlen($c['src']) < 3) continue;
            $prev = $cs[$i - 1] ?? null; $next = $cs[$i + 1] ?? null;
            if (!($isOp($prev) && ($next === null || !str_starts_with($next['concept'], 'word:'))) && !($isOp($next) && ($prev === null || !$isNum($prev)))) continue;
            $fix = $this->word->correct($c['src'], fn(string $l): bool => array_filter($this->tokens($l), fn($t) => $t['t'] === 'num') !== []);
            if ($fix === null) continue;
            $text = (string)preg_replace('/(?<!\p{L})' . preg_quote($c['src'], '/') . '(?!\p{L})/u', $fix[0], $text, 1);
            $out[] = ['from' => $c['src'], 'to' => $fix[0]];
        }
        return $text;
    }

    /** Текст с исправленными опечатками: каждое предложение разбирается, правки разбора переносятся в текст. */
    private function corrected(string $text, array &$out): string
    {
        $text = $this->numberContext($text, $out);
        $fixed = $text;
        foreach (preg_split('/(?<=[.!?])\s+/u', $text) ?: [] as $s) {
            $sit = $this->sit($s);
            foreach ($sit['corrections'] ?? [] as $c) {
                $from = (string)$c['from']; $to = (string)$c['to'];
                if (mb_strtolower($from) === $to) continue;
                // «него», «нему», «ним» — форма местоимения после предлога с приставочным н-, а не опечатка.
                if (mb_substr(mb_strtolower($from), 0, 1) === 'н' && mb_substr(mb_strtolower($from), 1) === $to) continue;
                // Заглавная буква сохраняется: «Скока» → «Сколько».
                $rep = mb_substr($from, 0, 1) !== mb_strtolower(mb_substr($from, 0, 1)) ? mb_strtoupper(mb_substr($to, 0, 1)) . mb_substr($to, 1) : $to;
                $fixed = (string)preg_replace('/(?<!\p{L})' . preg_quote($from, '/') . '(?!\p{L})/u', $rep, $fixed, 1);
                $out[] = ['from' => $from, 'to' => $to];
            }
        }
        return $fixed;
    }

    /**
     * Устройство части: есть ли в ней числа и предметы; глагол-намерение (повелительное или инфинитив). Оболочка — часть
     * без чисел и без существительных-предметов: только глаголы, местоимения, частицы, союзы, слова отношения.
     */
    private function clause(string $text): array
    {
        $units = (new RitaPerceive())->units($text);
        $sit = $this->parser->understand($units);
        $nums = count(array_filter($this->tokens($text), fn($t) => in_array($t['t'], ['num', 'var', 'eq'], true)));
        $words = array_values(array_map(fn($r) => (string)$r['word'], $sit['readings']));
        $nouns = 0; $verb = null; $imper = false;
        foreach ($sit['readings'] as $r) {
            $pos = (string)($r['pos'] ?? '');
            $grams = (array)($r['gram'] ?? []);
            if ($pos === 'NOUN' && !str_starts_with((string)($r['concept'] ?? ''), 'ptr:')) $nouns++;
            if ($pos === '' && ($r['lemma'] ?? null) === null) $nouns++;   // незнакомое слово — возможно, суть
            if ($pos === 'VERB') {
                $isImper = array_filter($grams, fn($g) => str_starts_with((string)$g, 'imper')) !== [];
                $isInf = in_array('inf', $grams, true);
                if ($isImper) $imper = true;
                // Инфинитив при модальном («можешь посчитать», «нужно решить») — суть просьбы; повелительное — если его нет.
                if ($isInf) $verb = (string)$r['lemma'];
                elseif ($isImper && $verb === null) $verb = (string)$r['lemma'];
            }
        }
        return ['ask' => $sit['qword'] !== null, 'nums' => $nums, 'nouns' => $nouns, 'verb' => $verb, 'imper' => $imper, 'words' => $words, 'wrapper' => $nums === 0 && $nouns === 0 && $words !== []];
    }

    // ── 2. Конструкция ────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Конструкция текста: предложения с назначением каждого слова, сущности, величины, связи, подпись.
     * → { schema: rita-construct/1, sentences: [...], entities: [...], quantities: [...], relations: [...],
     *     coverage: {words, explained, known, ratio, unexplained: [...]}, signature, template }
     */
    public function construct(string $text): array
    {
        return $this->board()->get('construct', RitaBoard::textKey($text), fn() => $this->build($text), $text);
    }

    private function build(string $text): array
    {
        $sentences = []; $entities = []; $relations = []; $all = 0; $explained = 0; $known = 0; $unexplained = []; $loose = [];
        $extract = new RitaExtract($this->mem);
        $prevSubject = null;
        foreach (preg_split('/(?<=[.!?])\s+/u', trim($text)) ?: [] as $si => $s) {
            if (trim($s) === '') continue;
            $sit = $this->sit($s);
            $words = $this->words($sit);
            // Связи слов по правилам восприятия: главное слово и вид связи у каждого; несвязанное — в меру понимания.
            $tree = $sit['tree'] ?? ['words' => [], 'loose' => [], 'root' => null];
            $byR = [];
            foreach ($tree['words'] as $tw) if ($tw['r'] !== null) $byR[(int)$tw['r']] = $tw;
            foreach ($words as $k => &$w) {
                $tw = $byR[$k] ?? null;
                $w['link'] = $tw['link'] ?? null;
                $w['head'] = $tw !== null && $tw['head'] !== null ? $tree['words'][$tw['head']]['word'] : null;
            }
            unset($w);
            foreach ($tree['loose'] as $k) $loose[] = $tree['words'][$k]['word'] ?? '?';
            foreach ($words as $w) {
                $all++;
                if ($w['fn'] !== 'unknown') $explained++; else $unexplained[] = $w['word'];
                if ($w['known']) $known++;
            }
            $frames = [];
            foreach ($extract->frames($sit) as $f) {
                $subj = $f['theme']['concept'] ?? $f['theme']['head'] ?? null;
                $obj = $f['obj']['concept'] ?? $f['obj']['head'] ?? $f['act'] ?? null;
                if ($subj === null) continue;
                $frames[] = ['subj' => (string)$subj, 'rel' => (string)$f['rel'], 'obj' => $obj !== null ? (string)$obj : null, 'qty' => $f['qty'], 'how' => (string)$f['how'], 'personal' => $f['personal']];
            }
            // Указание на прежнее («она», «он», «они») — на подлежащее предыдущего предложения.
            foreach ($words as &$w) if ($w['fn'] === 'reference' && $prevSubject !== null) $w['refers'] = $prevSubject;
            unset($w);
            $relations = [...$relations, ...$frames];
            $subject = null;
            foreach ($sit['nps'] as $n) {
                $id = (string)($n['concept'] ?? $n['head']);
                if (($n['role'] ?? '') === 'subj' || ($n['role'] ?? '') === 'left') $subject ??= $id;
                $entities[$id] ??= ['id' => $id, 'head' => (string)$n['head'], 'known' => is_string($n['concept'] ?? null) && $this->world->concept((string)$n['concept']) !== null, 'roles' => [], 'mentions' => 0, 'qty' => []];
                $entities[$id]['mentions']++;
                $entities[$id]['roles'][] = (string)($n['role'] ?? 'other');
                if (is_array($n['num'] ?? null)) $entities[$id]['qty'][] = RitaArith::text($n['num']);
            }
            if ($subject !== null) $prevSubject = $subject;
            $sentences[] = ['text' => $s, 'act' => $sit['qmark'] === 'yes' || $sit['qword'] !== null ? 'question' : 'statement', 'action' => $sit['verb'],
                'polarity' => $sit['neg'] === 'yes' ? 'neg' : 'pos', 'ask' => $sit['qword'], 'words' => $words, 'relations' => $frames,
                'tree' => RitaSyntax::text($tree),
                'shape' => implode(' ', array_map(fn($w) => $w['fn'] === 'entity' ? 'E:' . ($w['role'] ?? '?') : ($w['fn'] === 'action' ? 'A' : ($w['fn'] === 'quantity' ? 'N' : ($w['fn'] === 'ask' ? '?' . ($w['concept'] ?? '') : $w['fn'][0]))), $words))];
        }
        $quantities = $this->quantities($text);
        $discourse = $this->discourse($text);
        $sig = implode(' | ', array_map(fn($s) => $s['shape'], $sentences));
        $template = $this->template($text);
        $res = ['schema' => 'rita-construct/1', 'sentences' => $sentences, 'entities' => array_values($entities), 'quantities' => $quantities, 'relations' => $relations, 'discourse' => $discourse,
            'coverage' => ['words' => $all, 'explained' => $explained, 'known' => $known, 'ratio' => $all > 0 ? round($explained / $all, 3) : 1.0, 'unexplained' => $unexplained,
                'loose' => $loose, 'linked' => $all > 0 ? round(($all - count($loose)) / $all, 3) : 1.0],
            'signature' => substr(sha1($sig), 0, 16), 'shape' => $sig, 'template' => $template];
        $this->board()->conclude('construct', ['signature' => $res['signature'], 'shape' => $sig, 'entities' => array_map(fn($e) => $e['id'], array_values($entities)),
            'relations' => array_map(fn($r) => [$r['subj'], $r['rel'], $r['obj']], $relations), 'quantities' => array_map(fn($q) => [$q['value'], $q['means'] ?? $q['counts']], $quantities),
            'linked' => $res['coverage']['linked'], 'loose' => $loose], $text);
        $this->trace->step('comprehend', 'comprehend.construct@1', sprintf('%d предложений, %d сущностей, %d величин, %d связей; понято слов %d из %d', count($sentences), count($entities), count($quantities), count($relations), $explained, $all));
        return $res;
    }

    /**
     * Связность текста: части (предложения и обороты между запятыми, точкой с запятой) и отношения между ними по союзу
     * или связке в начале части (rita_conj: причина, следствие, противопоставление, условие, уступка, время, цель,
     * соединение, пояснение). → list<{from, to, rel, conj}> — индексы частей и сами части в parts
     */
    public function discourse(string $text): array
    {
        try { $conj = $this->mem->rows('SELECT form, rel, side FROM rita_conj ORDER BY LENGTH(form) DESC'); } catch (Throwable) { return []; }
        if ($conj === []) return [];
        $parts = array_values(array_filter(array_map('trim', preg_split('/(?<=[.!?;])\s+|,\s+(?=(?:' . implode('|', array_map(fn($c) => preg_quote((string)$c['form'], '/'), $conj)) . ')(?!\p{L}))/iu', trim($text)) ?: []), fn($p) => $p !== ''));
        $out = [];
        foreach ($parts as $i => $p) {
            $low = mb_strtolower($p);
            foreach ($conj as $c) {
                $f = (string)$c['form'];
                if (!preg_match('/^' . preg_quote($f, '/') . '(?!\p{L})/u', $low)) continue;
                if ($c['side'] === 'next' && isset($parts[$i + 1])) $out[] = ['from' => $i, 'to' => $i + 1, 'rel' => (string)$c['rel'], 'conj' => $f];
                elseif ($c['side'] === 'prev' && $i > 0) {
                    // К главной мысли: предыдущая часть, сама зависимая (причина, цель, пояснение), отсылает к своей главной.
                    $to = $i - 1;
                    foreach ($out as $l) if ($l['from'] === $to && in_array($l['rel'], ['cause', 'purpose', 'elaboration'], true)) { $to = $l['to']; break; }
                    $out[] = ['from' => $i, 'to' => $to, 'rel' => (string)$c['rel'], 'conj' => $f];
                }
                break;
            }
        }
        return ['parts' => $parts, 'links' => $out];
    }

    /** Назначение каждого слова предложения: по чтению RitaSentence и группам. */
    private function words(array $sit): array
    {
        $out = [];
        $roleOf = [];
        foreach ($sit['nps'] as $n) { $roleOf[mb_strtolower((string)$n['head'])] ??= (string)($n['role'] ?? 'other'); foreach ($n['attrs'] ?? [] as $a) $roleOf[mb_strtolower((string)$a['head'])] ??= 'attr'; }
        $units = $this->units();
        foreach ($sit['readings'] as $r) {
            $lemma = $r['lemma'] ?? null; $pos = (string)($r['pos'] ?? ''); $class = (string)($r['class'] ?? ''); $concept = $r['concept'] ?? null;
            $low = mb_strtolower((string)$r['word']);
            $fn = 'unknown';
            if (isset($units[$low]) || ($lemma !== null && isset($units[(string)$lemma]))) $fn = 'unit';
            elseif ($lemma === null) $fn = in_array((string)$r['word'], $sit['names'], true) ? 'name' : 'unknown';
            elseif ($class === 'question') $fn = 'ask';
            elseif ($class === 'ritual') $fn = 'act';
            elseif ($class === 'mood') $fn = 'mood';
            elseif ($concept === 'att:not' || $lemma === 'нет') $fn = 'polarity';
            elseif ($pos === 'PREP') $fn = 'relation';
            elseif ($pos === 'CONJ' || $class === 'relation') $fn = 'link';
            elseif ($pos === 'VERB') $fn = 'action';
            elseif ($pos === 'NUM' || $class === 'quantity') $fn = 'quantity';
            elseif ($pos === 'ADJ' || $class === 'property') $fn = 'attribute';
            elseif (is_string($concept) && str_starts_with($concept, 'ptr:')) $fn = 'reference';
            elseif ($pos === 'PRON') $fn = 'reference';
            elseif ($pos === 'ADV') $fn = 'manner';
            elseif (in_array($pos, ['PART', 'INTJ'], true)) $fn = 'act';
            elseif ($pos === 'NOUN') $fn = 'entity';
            elseif ($class !== '') $fn = 'attribute';
            $isKnown = is_string($concept) && !str_starts_with($concept, 'lex:') && ($this->world->concept($concept) !== null || str_contains($concept, ':'));
            $out[] = ['word' => (string)$r['word'], 'lemma' => $lemma, 'pos' => $pos ?: null, 'fn' => $fn, 'concept' => $concept, 'known' => $isKnown,
                'role' => $fn === 'entity' ? ($roleOf[mb_strtolower((string)$lemma)] ?? $roleOf[$low] ?? null) : null];
        }
        return $out;
    }

    /** Формы единиц измерения картины мира (rita_si_unit) — слово-единица, а не сущность. */
    private function units(): array
    {
        if ($this->units !== null) return $this->units;
        $this->units = [];
        foreach ($this->mem->rows('SELECT form FROM rita_si_unit') as $r) $this->units[mb_strtolower((string)$r['form'])] = true;
        return $this->units;
    }

    /** Числа условия с тем, что они значат: величина задачи (понятие, единица) или счёт предмета. */
    public function quantities(string $text): array
    {
        $out = [];
        $toks = $this->tokens($text);
        $model = null;
        $model = $this->model($text);
        $given = [];
        foreach ($model['given'] ?? [] as $g) $given[] = $g;
        foreach ($toks as $i => $t) {
            if ($t['t'] !== 'num') continue;
            $v = $t['v'];
            $q = ['value' => RitaArith::text($v), 'src' => (string)$t['src'], 'means' => null, 'unit' => null, 'counts' => null];
            foreach ($given as $g) if (str_starts_with((string)$g['src'], (string)$t['src']) && abs($v[0] / $v[1] - self::num((string)$g['src'])) < 1e-9) {
                $q['means'] = $g['concept'] === 'obj:amount' ? null : (string)$g['concept'];
                $q['unit'] = (string)$g['form'];
                if ($g['concept'] === 'obj:amount') $q['counts'] = $g['noun'] ?? null;
                break;
            }
            if ($q['means'] === null && $q['counts'] === null) {
                $next = $toks[$i + 1] ?? null;
                if ($next !== null && $next['t'] === 'word') foreach ($this->word->analyze((string)$next['low']) as $a) if ($a['pos'] === 'NOUN') { $q['counts'] = (string)$a['lemma']; break; }
            }
            $out[] = $q;
        }
        return $out;
    }

    private static function num(string $src): float
    {
        if (preg_match('/-?\d+(?:[.,]\d+)?/u', $src, $m)) return (float)str_replace(',', '.', $m[0]);
        $t = RitaMathMind::tokens($src);
        foreach ($t as $x) if ($x['t'] === 'num') return $x['v'][0] / $x['v'][1];
        return NAN;
    }

    /** Шаблон конструкции: числа — переменные #1…, имена — @имя; так конструкция запоминается без частностей. */
    private function template(string $text): string
    {
        $k = 0;
        $t = (string)preg_replace_callback('/\d+(?:[.,]\d+)?(?:\/\d+)?/u', function () use (&$k) { $k++; return '#' . $k; }, $text);
        $first = true;
        return (string)preg_replace_callback('/(?<=[\s«"(])\p{Lu}\p{Ll}+/u', fn($m) => $this->word->analyze(mb_strtolower($m[0])) !== [] && array_filter($this->word->analyze(mb_strtolower($m[0])), fn($a) => ($a['kind'] ?? '') !== 'name') !== [] ? $m[0] : '@имя', $t);
    }

    public function problems(): RitaProblem { return $this->problem ??= (new RitaProblem($this->mem))->useWord($this->word); }

    /** Лист разбора реплики: все разборы текста — из него (RitaBoard); без листа — свой на время жизни модуля. */
    private ?RitaBoard $board = null;

    public function useBoard(RitaBoard $board, ?RitaSentence $parser = null): void
    {
        $this->board = $board;
        if ($parser !== null) $this->parser = $parser;
        $this->parser->board = $board;
        $this->factsMemo = [];
    }

    public function board(): RitaBoard
    {
        if ($this->board === null) { $this->board = new RitaBoard($this->mem); $this->parser->board ??= $this->board; }
        return $this->board;
    }

    /** Разбор предложения из листа. */
    private function sit(string $text): array
    {
        $units = (new RitaPerceive())->units($text);
        $b = $this->board();
        $this->parser->board ??= $b;
        return $this->parser->understand($units);
    }

    /** Числа, действия и слова текста (RitaMathMind::tokens) — из листа. */
    private function tokens(string $text): array
    {
        return $this->board()->get('tokens', RitaBoard::textKey($text), fn() => RitaMathMind::tokens($text));
    }

    /** Модель задачи о величинах (RitaProblem::model) — из листа. */
    private function model(string $text): ?array
    {
        return $this->board()->get('model', RitaBoard::textKey($text), function () use ($text) { try { return $this->problems()->model($text); } catch (Throwable) { return null; } });
    }

    private ?RitaPorts $ports = null;

    /** Порты соседних модулей: общие память, морфологическое ядро и картина мира. */
    public function ports(): RitaPorts { return $this->ports ??= new RitaPorts($this->mem, $this->word, $this->world); }

    private ?RitaConnect $connect = null;
    public function connect(): RitaConnect { return $this->connect ??= new RitaConnect($this->mem); }

    private static function cap(string $s): string { return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1); }

    // ── 3. Решение ────────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Решить задачу человека: суть просьбы → все алгоритмы над её конструкцией → лучшее решение с объяснением.
     * → null (не задача) или { ok, kind, value, answer, steps, missing, solver, used, numbers, understood: [...], construct }
     */
    /** Условие-рассказ шаг за шагом (RitaMathSeq); $last — прошлый результат для «из этого числа». */
    public function steps(string $text, ?float $last = null): ?array
    {
        return RitaMathAlgo::steps($this->mem, $text, $last);
    }

    public function numberText(float $v): string { return RitaMathAlgo::numberText($v); }

    public function solve(string $text): ?array
    {
        // Формальная математика (RitaFormal, D-369r): точный аппарат с доказательством важнее подбора решателей;
        // сырой текст, потому что исправление слов портит формулу и термины. Не её вид — null, дальше обычный путь.
        // Ответ формального аппарата о другой величине, чем спрошена («шар объёмом … какая выталкивающая сила?» → объём
        // шара) — не ответ на вопрос: дальше обычный путь с самопроверкой (L-314m).
        if (($formal = $this->formal($text, false)) !== null && !$this->offAsked($text, (string)($formal['answer'] ?? ''))) return $formal;
        $found = $this->solveAll($text);
        // Запасной проход: виды, которые прежние решатели считают с подробным ходом, но не всегда понимают запись.
        return $found !== null && $found['ok'] ? $found : ($this->formal($text, true) ?? $found);
    }

    /** Ответ называет другую величину, чем спрошена (по величинам физики; не узнано — не мешает). */
    private function offAsked(string $text, string $answer): bool
    {
        require_once __DIR__ . '/../../competences/physics/RitaPhysics.php';
        $ph = new RitaPhysics($this->mem);
        $asked = $ph->asked($text);
        $named = $asked === null ? null : $ph->named($answer);
        return $asked !== null && $named !== null && $named !== $asked;
    }

    private function formal(string $text, bool $late): ?array
    {
        $f = $this->ports()->port('solver.formal')->call(['text' => $text, 'late' => $late]);
        if ($f === null) return null;
        $this->trace->step('comprehend', 'comprehend.solve@1', $f['algo'] . ': ' . $f['answer']);
        return $f + ['solver' => 'algo:' . $f['algo'], 'used' => 0, 'numbers' => 0, 'understood' => [], 'intent' => $this->intent($text), 'signature' => '', 'issues' => [], 'tried' => []];
    }

    /** Подбор решателей над конструкцией реплики. */
    private function solveAll(string $text): ?array
    {
        $in = $this->intent($text);
        $core = $in['core'];
        $texts = array_values(array_unique([$core, $in['fixed']]));
        $nums = array_values(array_filter($this->tokens($core), fn($t) => $t['t'] === 'num'));
        // Коннекторы представлений: речь на любом языке → символьная формула («x в квадрате минус 9 равно нулю» → x^2 - 9 = 0).
        $f = $this->board()->get('formula', RitaBoard::textKey($core), fn() => $this->connect()->formula($core));
        $sym = null;
        // Только речь: формула, записанная знаками («x + y = 5»), решается как написана — коннекторы её не переписывают.
        if ($f !== null && !$f['spoken']) $f = null;
        if ($f !== null && $f['eq'] && $f['var']) $sym = $f['sym'];
        elseif ($f !== null && !$f['eq'] && !$f['var'] && ($nums === [] || count($nums) === count(array_filter($f['concepts'], fn($c) => str_starts_with($c, 'num:'))))) $sym = 'сколько будет ' . $f['sym'];
        // Цепочка задач: «реши …, а потом найди … со стороной x» — ответ первой становится условием второй.
        if (($chain = $this->chain($core, $in)) !== null) return $chain;
        // Ни числа, ни формулы, ни вопроса о количестве — не задача: решатели не зовутся.
        // Формула знаками без цифр («|x| > x», «x = y^2») — тоже задача.
        // Вопрос о величине без чисел, на который физика отвечает постоянными («какой выигрыш даёт подвижный блок?», E-208m).
        $physConst = false;
        if ($nums === [] && $f === null && RitaMathMind::asks($core)) {
            require_once __DIR__ . '/../../competences/physics/RitaPhysics.php';
            $physConst = (bool)((new RitaPhysics($this->mem))->solve($core)['ok'] ?? false);
        }
        if (!$physConst && $nums === [] && $f === null && !preg_match('/^\s*сколько\s/iu', $core) && !preg_match('/[a-zA-Z|)]\s*(=|<|>|≤|≥)|(=|<|>|≤|≥)\s*[a-zA-Z|(]/u', $core)
            && !(preg_match('/(?<!\p{L})(производн|интеграл|первообразн|предел|lim|возраста|убыва|экстремум)/iu', $core) && preg_match('/[a-zA-Z]/', $core))) return null;
        $cands = [];
        $remembered = $this->recall($core);
        foreach ($texts as $tx) $cands = [...$cands, ...$this->candidates($tx)];
        if ($sym !== null && $sym !== $core) foreach ($this->candidates($sym) as $c) { $c['solver'] = $c['solver'] === 'mind' ? 'equation' : $c['solver']; $c['how'][] = 'читаю как формулу: ' . $f['glyph']; if ($nums === []) $c['used'] = count(array_filter($f['concepts'], fn($x) => str_starts_with($x, 'num:'))); $cands[] = $c; }
        foreach ($this->rules($core, $nums, $in['fixed']) as $c) $cands[] = $c;
        $cands = array_values(array_filter($cands, fn($c) => $c['result'] !== null));
        // Понимание по общему смыслу: ни одно решение не вышло — слова без смысла (нет разбора или только словарная
        // заготовка служебного слова) убираются, суть пробуется ещё раз («скоко будет 15 процентов от 300»).
        // Честный отказ решателя уравнений, неравенств, систем (формула узнана, вид не по силам) — окончательный: без
        // «непонятых» слов формула другая («sin(x) > 0» → «(x) > 0»), её решение — неверный ответ (D-238l).
        $refused = array_filter($cands, fn($c) => !$c['result']['ok'] && in_array($c['result']['kind'] ?? '', ['equation', 'inequality', 'system', 'calculus'], true));
        if ($refused === [] && array_filter($cands, fn($c) => $c['result']['ok']) === [] && ($quiet = $this->quiet($core)) !== $core) {
            foreach ($this->candidates($quiet) as $c) { $c['how'][] = 'без непонятых слов: «' . $quiet . '»'; $cands[] = $c; }
            $cands = array_values(array_filter($cands, fn($c) => $c['result'] !== null));
        }
        if ($cands === []) return null;
        foreach ($cands as &$c) {
            $c['used'] = $this->used($c, $nums);
            $c['rank'] = self::RANK[$c['solver']] ?? 1;
            // Ответ, равный одному из данных чисел, ничего не вычислил («4 карандаша стоят 15 рублей», «6 часов»): решение
            // не объяснило условие — его счёт объяснённого уменьшается.
            if ($this->stale($c, $nums)) { $c['used'] = max(0, $c['used'] - 1); $c['rank'] -= 3; $c['stale'] = true; }
            if ($remembered !== null && $remembered['solver'] === $c['id']) $c['rank'] += 3;
        }
        unset($c);
        // Самопроверка (RitaComprehend::audit): каждое решение проверяется само и сверяется с другими; замечания — штраф,
        // прошлые ошибки этого алгоритма на этой конструкции — тоже. Решение с замечаниями уступает решению без них.
        $sig = $this->safeSignature($core);
        $cands = $this->audit($cands, $nums, $sig, $core);
        // Сначала решённые, затем меньше замечаний, затем больше объяснённых чисел, затем определённость алгоритма.
        usort($cands, fn($a, $b) => [(int)$b['result']['ok'], -count($b['issues']), $b['used'], $b['rank']] <=> [(int)$a['result']['ok'], -count($a['issues']), $a['used'], $a['rank']]);
        $best = $cands[0];
        $res = $best['result'];
        // Замеченное у отвергнутых решений — опыт: алгоритм, ошибившийся на этой конструкции, в следующий раз идёт позже.
        // Ошибкой считается только отвергнутое решение: у выбранного замечание — сомнение, а не урок. Одна ошибка
        // записывается один раз (повторный расчёт той же реплики её не удваивает).
        // В память ошибок — только безусловные проверки (не «расхождение»: оно относительное) и отзыв человека.
        foreach ($cands as $c) if ($c['id'] !== $best['id'] && $c['result']['ok']) foreach ($c['issues'] as $iss) if (!in_array($iss['check'], ['history', 'disagree'], true)) $this->noteIssue($sig, $c['id'], $iss['check']);
        $understood = [];
        if ($in['corrections'] !== []) $understood[] = 'исправила: ' . implode(', ', array_map(fn($c) => "«{$c['from']}» → «{$c['to']}»", $in['corrections']));
        if ($in['wrapper'] !== []) $understood[] = 'просьба: ' . ($in['intent'] ?? implode(' ', $in['wrapper'])) . '; суть: «' . $core . '»';
        foreach ($best['how'] as $h) $understood[] = $h;
        $understood[] = sprintf('объяснено чисел условия: %d из %d; алгоритм: %s', $best['used'], count($nums), $best['title']);
        $checks = $this->checksText($best, $cands);
        if ($checks !== null) $understood[] = $checks;
        $this->board()->conclude('solve', ['goal' => $in['core'], 'solver' => $best['id'], 'answer' => $res['answer'], 'ok' => $res['ok'], 'used' => $best['used'], 'numbers' => count($nums),
            'issues' => array_column($best['issues'], 'check'), 'rejected' => array_values(array_map(fn($c) => $c['id'], array_filter($cands, fn($c) => $c['id'] !== $best['id'] && $c['issues'] !== [])))], $text);
        $this->trace->step('comprehend', 'comprehend.solve@1', $best['id'] . ': ' . $res['answer']);
        return $res + ['solver' => $best['id'], 'used' => $best['used'], 'numbers' => count($nums), 'understood' => $understood, 'intent' => $in, 'signature' => $sig,
            'issues' => $best['issues'],
            'tried' => array_map(fn($c) => ['id' => $c['id'], 'ok' => $c['result']['ok'], 'used' => $c['used'], 'answer' => $c['result']['answer'], 'issues' => array_column($c['issues'], 'check')], $cands)];
    }

    /**
     * Самопроверка решений. Проверки — правила над решением и условием, не над словами:
     *   unexplained  числа условия, не вошедшие в решение, когда другое решение объясняет их все;
     *   stale        ответ — одно из данных чисел без вычисления;
     *   negative     отрицательный счёт предметов («осталось −3 яблока»);
     *   fraction     дробный счёт неделимых предметов («2,5 карандаша»), когда ответ — штуки;
     *   disagree     другой независимый способ, объяснивший столько же чисел, дал другой ответ;
     *   history      этот алгоритм уже ошибался на этой конструкции (rita_construct_issue) или человек сказал «неверно».
     * → кандидаты с полем issues: list<{check, note}>
     */
    private function audit(array $cands, array $nums, string $sig, string $text = ''): array
    {
        $maxUsed = 0;
        foreach ($cands as $c) if ($c['result']['ok']) $maxUsed = max($maxUsed, (int)$c['used']);
        $answerNum = function (array $c): ?float {
            if (is_array($c['result']['value'] ?? null) && $c['result']['value'][1] != 0 && $c['solver'] !== 'problem') return $c['result']['value'][0] / $c['result']['value'][1];
            foreach ($this->tokens((string)$c['result']['answer']) as $t) if ($t['t'] === 'num') return $t['v'][0] / $t['v'][1];
            return null;
        };
        $past = [];
        try { foreach ($this->mem->rows('SELECT solver, check_name, n FROM rita_construct_issue WHERE sig = ?', [$sig]) as $r) $past[(string)$r['solver']][(string)$r['check_name']] = (int)$r['n']; }
        catch (Throwable) { }
        require_once __DIR__ . '/../../competences/physics/RitaPhysics.php';
        $phys = new RitaPhysics($this->mem);
        $asked = $text !== '' ? $phys->asked($text) : null;
        foreach ($cands as $i => &$c) {
            $c['issues'] = [];
            if (!$c['result']['ok']) continue;
            if ((int)$c['used'] < $maxUsed && $maxUsed === count($nums)) $c['issues'][] = ['check' => 'unexplained', 'note' => sprintf('учтено чисел %d из %d', $c['used'], count($nums))];
            if (!empty($c['stale'])) $c['issues'][] = ['check' => 'stale', 'note' => 'ответ повторяет данное число'];
            // Ответ о другой величине, чем спрошена (L-314m): «… Какая выталкивающая сила?» → «Объём равен …».
            if ($asked !== null && ($named = $phys->named((string)$c['result']['answer'])) !== null && $named !== $asked) $c['issues'][] = ['check' => 'asked', 'note' => $named . ' ≠ ' . $asked];
            $v = $answerNum($c);
            $counting = in_array($c['solver'], ['mind', 'rule'], true) && !in_array($c['id'], ['rule:compare', 'rule:share'], true) && !str_starts_with($c['id'], 'mind:expr') && !str_starts_with($c['id'], 'mind:equation');
            if ($counting && $v !== null && $v < 0) $c['issues'][] = ['check' => 'negative', 'note' => 'отрицательный счёт предметов'];
            // Размерность: складывать или усреднять можно только величины одной природы — «300 км + 4 ч» бессмысленно.
            if ($c['solver'] !== 'problem' && ($mix = $this->mixedSum($c, $text)) !== null) $c['issues'][] = ['check' => 'units', 'note' => 'складывает величины разной природы: ' . $mix];
            if ($counting && $v !== null && abs($v - round($v)) > 1e-9 && preg_match('/^(сколько|всего|осталось)/iu', (string)$c['result']['answer'] . ' ') !== 1 && in_array($c['id'], ['mind:state', 'mind:total', 'rule:genus_sum', 'rule:whole_rest'], true))
                $c['issues'][] = ['check' => 'fraction', 'note' => 'дробное число неделимых предметов'];
            // Одна ошибка — один раз: алгоритм, однажды ошибившийся на этой конструкции (проверка или отзыв человека), для неё
            // больше не выбирается, пока человек не подтвердит его («верно» снимает пометку).
            $bad = $past[$c['id']] ?? [];
            if (isset($bad['human'])) $c['issues'][] = ['check' => 'history', 'note' => 'человек отметил это решение неверным'];
            elseif ($bad !== []) $c['issues'][] = ['check' => 'history', 'note' => 'уже ошибалась так: ' . implode(', ', array_keys($bad))];
        }
        unset($c);
        // Расхождение способов — второй проход: сверка только с решениями без собственных замечаний (неверное решение не
        // свидетельствует против верного).
        foreach ($cands as $i => &$c) {
            if (!$c['result']['ok'] || (int)$c['used'] < count($nums)) continue;
            $v = $answerNum($c);
            foreach ($cands as $j => $o) {
                if ($j === $i || !$o['result']['ok'] || $o['issues'] !== [] || (int)$o['used'] !== (int)$c['used'] || explode(':', $o['id'])[0] === explode(':', $c['id'])[0]) continue;
                $w = $answerNum($o);
                if ($v !== null && $w !== null && abs($v - $w) > 1e-9 * max(1.0, abs($v)) && $o['rank'] > $c['rank'] && empty($o['stale']) && $c['solver'] !== 'algo') { $c['issues'][] = ['check' => 'disagree', 'note' => "не сходится с решением, где {$o['title']}"]; break; }
            }
        }
        unset($c);
        return $cands;
    }

    /**
     * Сумма величин разной природы в решении: числа шага со знаком «+» — величины условия с разными понятиями (путь и
     * время, масса и цена). → «путь и время» или null
     */
    private function mixedSum(array $c, string $text): ?string
    {
        $q = $this->quantities($text);
        $means = [];
        foreach ($q as $x) if ($x['means'] !== null) $means[(string)$x['value']] = (string)$x['means'];
        if (count(array_unique($means)) < 2) return null;
        foreach ((array)$c['result']['steps'] as $st) {
            if (!str_contains((string)$st, '+')) continue;
            $in = [];
            foreach ($this->tokens((string)$st) as $t) if ($t['t'] === 'num' && isset($means[RitaArith::text($t['v'])])) $in[$means[RitaArith::text($t['v'])]] = true;
            if (count($in) >= 2) return implode(' и ', array_map(fn($m) => $this->problems()->name($m), array_keys($in)));
        }
        return null;
    }

    /** Итог проверки словами: что проверено и что исправлено выбором. */
    private function checksText(array $best, array $cands): ?string
    {
        $done = [];
        if ($best['issues'] === [] && (int)$best['used'] > 0) $done[] = 'все числа условия учтены';
        $agree = array_filter($cands, fn($c) => $c !== $best && $c['result']['ok'] && $c['issues'] === [] && explode(':', $c['id'])[0] !== explode(':', $best['id'])[0] && trim((string)$c['result']['answer']) !== '' && self::firstNum((string)$c['result']['answer']) === self::firstNum((string)$best['result']['answer']));
        if ($agree !== []) $done[] = 'другой способ даёт тот же ответ';
        // «Отвергла» — только когда самопроверка изменила выбор: отвергнутое без замечаний выиграло бы (больше чисел или выше).
        $rejected = array_values(array_filter($cands, fn($c) => $c['result']['ok'] && $c['issues'] !== [] && $c['id'] !== $best['id']
            && [(int)$c['used'], (int)$c['rank']] >= [(int)$best['used'], (int)$best['rank']]));
        if ($rejected !== []) $done[] = 'отвергла: ' . implode('; ', array_map(fn($c) => "«{$c['result']['answer']}» — " . implode(', ', array_column($c['issues'], 'note')), array_slice($rejected, 0, 2)));
        if ($best['issues'] !== []) $done[] = 'сомневаюсь: ' . implode(', ', array_column($best['issues'], 'note'));
        return $done === [] ? null : 'проверила: ' . implode('; ', $done);
    }

    private static function firstNum(string $s): ?string
    {
        foreach (RitaMathMind::tokens($s) as $t) if ($t['t'] === 'num') return RitaArith::text($t['v']);
        return null;
    }

    private function safeSignature(string $core): string
    {
        try { return $this->signature($core); } catch (Throwable) { return substr(sha1($core), 0, 16); }
    }

    /** Ошибка алгоритма на конструкции — в опыт (rita_construct_issue). */
    public function noteIssue(string $sig, string $solver, string $check): void
    {
        try {
            $now = gmdate('Y-m-d H:i:s');
            if ($this->mem->value('SELECT n FROM rita_construct_issue WHERE sig = ? AND solver = ? AND check_name = ?', [$sig, $solver, $check]) === null)
                $this->mem->exec('INSERT INTO rita_construct_issue (sig, solver, check_name, n, last_at) VALUES (?,?,?,1,?)', [$sig, $solver, $check, $now]);
            else $this->mem->exec('UPDATE rita_construct_issue SET n = n + 1, last_at = ? WHERE sig = ? AND solver = ? AND check_name = ?', [$now, $sig, $solver, $check]);
        } catch (Throwable) { }
    }

    /**
     * Отзыв человека о решении («неверно», «ошибка», «не так»): алгоритм решения этой конструкции помечается ошибочным;
     * следующее такое условие решается другим способом, без него. → понятие отзыва записано или нет
     */
    public function feedback(string $sig, string $solver, bool $right): void
    {
        if ($right) {
            try { $this->mem->exec('DELETE FROM rita_construct_issue WHERE sig = ? AND solver = ?', [$sig, $solver]); } catch (Throwable) { }
            return;
        }
        $this->noteIssue($sig, $solver, 'human');
        try { $this->mem->exec('UPDATE rita_construct SET solver = NULL WHERE sig = ? AND solver = ?', [$sig, $solver]); } catch (Throwable) { }
    }

    /**
     * Цепочка задач. Связки rita_order chain.word («а потом», «затем», «после этого») делят просьбу на шаги, если в каждом
     * есть число или неизвестное. Шаг решается целиком (тем же solve), его ответ — значение: корень уравнения («x = 4»)
     * или первое число ответа; в следующем шаге неизвестное (x) и ссылки на ответ (rita_order chain.ref: «ответ»,
     * «результат», «это число») заменяются этим значением. → решение с ответами всех шагов или null
     */
    private function chain(string $core, array $in): ?array
    {
        $words = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'chain.word' AND version = 1 ORDER BY LENGTH(key_name) DESC"), 'key_name');
        if ($words === []) return null;
        $re = '/[,;]?\s*(?<!\p{L})(' . implode('|', array_map(fn($w) => preg_quote((string)$w, '/'), $words)) . ')(?!\p{L})\s*/iu';
        $parts = array_values(array_filter(array_map('trim', preg_split($re, $core) ?: []), fn($p) => $p !== ''));
        if (count($parts) < 2) return null;
        // Шаг цепочки — самостоятельная задача: число или неизвестное и свой вопрос или просьба («реши …», «найди …»).
        // «Проехал 300 км, а потом ещё 200 км. Какая средняя скорость?» — одна задача в два этапа, не цепочка.
        $hasTask = fn(string $p) => (preg_match('/\d/u', $p) || preg_match('/(?<!\p{L})[xхyу](?!\p{L})/u', $p) || preg_match('/(?<!\p{L})(' . implode('|', array_map(fn($r) => preg_quote((string)$r, '/'), $this->chainRefs())) . ')(?!\p{L})/iu', $p))
            && ($this->clause($p)['imper'] || $this->clause($p)['verb'] !== null || $this->clause($p)['ask']);
        if (array_filter($parts, fn($p) => !$hasTask($p)) !== []) return null;
        $refs = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'chain.ref' AND version = 1 ORDER BY LENGTH(key_name) DESC"), 'key_name');
        $answers = []; $steps = []; $understood = []; $solvers = []; $value = null; $ok = true;
        foreach ($parts as $k => $p) {
            $text = $p;
            if ($value !== null && $k > 0) {
                $v = RitaArith::text($value);
                $text = (string)preg_replace('/(?<!\p{L})[xх](?!\p{L})/u', $v, $text);
                foreach ($refs as $r) $text = (string)preg_replace('/(?<!\p{L})' . preg_quote((string)$r, '/') . '(?!\p{L})/iu', $v, $text);
                if ($text !== $p) $understood[] = 'шаг ' . ($k + 1) . ': подставляю ответ шага ' . $k . ' — ' . $v;
            }
            $sol = $this->solve($text);
            if ($sol === null || !$sol['ok']) { $ok = false; $answers[] = ($k + 1) . ') ' . ($sol['answer'] ?? 'не решила'); break; }
            $answers[] = ($k + 1) . ') ' . $sol['answer'];
            foreach ($sol['steps'] as $st) $steps[] = $st;
            $solvers[] = $sol['solver'];
            $value = null;
            if (preg_match('/(?<!\p{L})[xх]\s*=\s*(-?\d+(?:[.,]\d+)?)/u', (string)$sol['answer'], $m)) $value = RitaPerceive::fraction(str_replace(',', '.', $m[1]));
            elseif (is_array($sol['value'] ?? null) && count($sol['value']) === 2 && is_int($sol['value'][0])) $value = $sol['value'];
            else foreach ($this->tokens((string)$sol['answer']) as $t) if ($t['t'] === 'num') { $value = $t['v']; break; }
        }
        $understood[] = 'цепочка из ' . count($parts) . ' шагов: ответ шага — условие следующего';
        return ['ok' => $ok, 'kind' => 'chain', 'value' => $value, 'approx' => null, 'answer' => implode('; ', $answers), 'steps' => $steps, 'missing' => [],
            'solver' => 'chain:' . implode('+', $solvers), 'used' => 0, 'numbers' => 0, 'understood' => $understood, 'intent' => $in, 'signature' => $this->safeSignature($core), 'issues' => [], 'tried' => []];
    }

    private function chainRefs(): array
    {
        return array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'chain.ref' AND version = 1"), 'key_name') ?: ['ответ'];
    }

    /** Текст без слов, у которых нет смысла: нет разбора или словарная заготовка не предмета, не действия, не признака. */
    private function quiet(string $text): string
    {
        $drop = [];
        foreach (preg_split('/(?<=[.!?])\s+/u', trim($text)) ?: [] as $s) foreach ($this->sit($s)['readings'] as $r) {
            $c = (string)($r['concept'] ?? '');
            if (($r['lemma'] ?? null) === null || (str_starts_with($c, 'lex:') && !in_array($r['pos'] ?? '', ['NOUN', 'VERB', 'ADJ', 'NUM'], true))) $drop[mb_strtolower((string)$r['word'])] = true;
        }
        if ($drop === []) return $text;
        $out = preg_replace_callback('/\p{L}+/u', fn($m) => isset($drop[mb_strtolower($m[0][0])]) && !$this->isFormulaWord($m[0][0]) && !self::inFormula($text, $m[0][1], strlen($m[0][0]))
            ? '' : $m[0][0], $text, -1, $count, PREG_OFFSET_CAPTURE) ?? $text;
        return trim((string)preg_replace('/\s{2,}/u', ' ', $out));
    }

    /**
     * Слово внутри формулы — между знаками действий или знаком и числом («x^2 + px + 6 = 0»): это величина или параметр,
     * а не лишнее слово речи; убирать его нельзя — получится другое уравнение. Смотрится только соседство знаков.
     */
    private static function inFormula(string $text, int $at, int $len): bool
    {
        $op = '[-+*\/^=<>·×÷]';
        $before = (bool)preg_match('/' . $op . '\s*$/u', substr($text, 0, $at));
        $after = (bool)preg_match('/^\s*' . $op . '/u', substr($text, $at + $len));
        return $before && $after;
    }

    private function isFormulaWord(string $w): bool
    {
        $c = $this->connect()->concepts($w);
        return isset($c[0]) && !str_starts_with($c[0]['concept'], 'word:');
    }

    /** Решатели над текстом: рамки задач, сеть законов, счёт предметов и выражения. */
    private function candidates(string $text): array
    {
        $out = [];
        // Время суток и длительность (RitaClock, порт math): «выехал в 9:40, ехал 2 часа 35 минут — когда приехал?».
        // Считается всегда, когда спрошено о времени: это не разбор чисел, а сложение времени с проверкой обратным счётом.
        $clk = $this->ports()->port('math')->call(['op' => 'clock.solve', 'text' => $text]);
        if (is_array($clk)) $out[] = ['id' => 'mind:clock', 'solver' => 'verified', 'title' => (string)($clk['title'] ?? ''), 'result' => $clk, 'how' => [], 'inputs' => null];
        $looks = RitaMathMind::looks($text);
        if ($looks) {
            // Решатели — через их порты (Rita/brain/ports): стык держит контракт solver.result.
            $a = $this->ports()->port('solver.algo')->call(['text' => $text]);
            if ($a !== null) $out[] = ['id' => 'algo:' . $a['algo'], 'solver' => 'algo', 'title' => 'рамка задачи «' . ($a['kind'] ?? '') . '»', 'result' => $a, 'how' => [], 'inputs' => null];
        }
        $p = $this->lawSolve($text);
        if ($p !== null) $out[] = $p;
        // Физика цепочкой законов с проверкой (D-244l) — отдельный кандидат рядом с разбором математики: неверный разбор
        // («2 + 80») остаётся в испробованном и отвергается самопроверкой, проверенное решение выигрывает рангом.
        // Вопрос о величине без чисел («какой выигрыш даёт подвижный блок?») — тоже к физике: ответ из постоянных (E-208m).
        if ($looks || (RitaMathMind::asks($text) && !preg_match('/\d/u', $text))) {
            require_once __DIR__ . '/../../competences/physics/RitaPhysics.php';
            $ph = (new RitaPhysics($this->mem))->solve($text);
            if ($ph !== null && $ph['ok']) $out[] = ['id' => 'mind:physics', 'solver' => 'verified', 'title' => 'физика: цепочка законов',
                'result' => ['ok' => true, 'kind' => 'physics', 'value' => null, 'approx' => null, 'answer' => $ph['answer'], 'steps' => $ph['steps'], 'missing' => []], 'how' => [], 'inputs' => null];
        }
        if ($looks) {
            $m = $this->ports()->port('solver.mind')->call(['text' => $text]);
            if ($m !== null) $out[] = ['id' => 'mind:' . $m['kind'], 'solver' => in_array($m['kind'], ['equation', 'expr'], true) ? 'equation' : (in_array($m['kind'], self::VERIFIED, true) ? 'verified' : 'mind'), 'title' => 'разбор задачи (' . $m['kind'] . ')', 'result' => $m, 'how' => [], 'inputs' => null];
        }
        return $out;
    }

    /** Задача о величинах: модель (величины — понятия картины мира), путь по законам, значения, ответ с единицей. */
    private function lawSolve(string $text): ?array
    {
        $r = $this->problems();
        $p = $this->model($text);
        if ($p === null || ($p['given'] ?? []) === []) return null;
        try { [$p, $path] = $r->settle($p); } catch (Throwable) { return null; }
        $named = array_map(fn($g) => $r->title($p, $g['id']) . ' — ' . $g['src'], $p['given']);
        $how = ['величины: ' . implode('; ', $named), 'искомое: ' . $r->title($p, $p['target']['id'])];
        if (!$path['found']) {
            $miss = $path['missing'] !== [] ? 'Чтобы найти ' . $r->title($p, $p['target']['id'], 'acc') . ', не хватает: ' . $r->missingText($p, $path['missing']) : 'Не нашла законов, связывающих данные с искомым';
            return ['id' => 'problem', 'solver' => 'problem', 'title' => 'сеть законов', 'how' => $how, 'inputs' => [],
                'result' => ['ok' => false, 'kind' => 'problem', 'value' => null, 'approx' => null, 'answer' => $miss, 'steps' => [], 'missing' => $path['missing']]];
        }
        if (!array_filter($path['chain'], fn($l) => $l['how'] === 'law')) return null;
        try { $v = $r->evaluate($p, $path['chain']); } catch (Throwable) { return null; }
        $tid = $p['target']['id'];
        if (!isset($v[$tid]) || !is_finite($v[$tid])) return null;
        $value = $r->say($p, $p['target']['concept'], $v[$tid], $p['target']['form'] ?? null, true);   // ответ-фраза — словами (E-103)
        $steps = array_map(fn($l) => $r->stepText($p, $l, $v), $path['chain']);
        $assumed = array_values(array_filter($p['assumed'] ?? [], fn($a) => !str_starts_with($a, 'duplicate:')));
        // Числа, которые модель не взяла («4 карандаша» повторно) — не объяснены этим решателем.
        $inputs = array_values(array_filter(array_map(fn($g) => (string)$g['src'], $p['given']), fn($s) => preg_match('/\d/u', $s) || $this->tokens($s) !== []));
        foreach ($p['given'] as $g) if (($g['why'] ?? '') !== '' && str_starts_with((string)$g['why'], 'count:') && !preg_match('/\d/u', (string)$g['src'])) $inputs[] = (string)$g['src'];
        $laws = array_values(array_unique(array_map(fn($l) => (string)$r->law($l['law'])['name_ru'], array_filter($path['chain'], fn($l) => $l['how'] === 'law'))));
        return ['id' => 'problem:' . implode('+', array_map(fn($l) => $l['law'] ?? $l['how'], $path['chain'])), 'solver' => 'problem', 'title' => 'законы: ' . implode(', ', $laws),
            'how' => [...$how, ...($assumed !== [] ? ['допущение: ' . implode(', ', $assumed)] : [])], 'inputs' => $p['given'], 'si' => $v[$tid],
            'result' => ['ok' => true, 'kind' => 'problem', 'value' => null, 'approx' => null, 'answer' => rtrim($r->phrase($p, $value), '.'), 'steps' => $steps, 'missing' => []]];
    }

    /**
     * Правила над отношениями картины мира и устройством вопроса (не над словами): род и вид («сколько всего деревьев» —
     * яблони и груши — деревья), целое и часть («25 учеников, из них 12 девочек — сколько мальчиков»), сравнение двух
     * чисел, доля одного числа от другого той же единицы («какая часть … за 2 часа» при «за 6 часов»), перевод единицы
     * без числа («сколько секунд в часе» — в одном часе).
     */
    private function rules(string $text, array $nums, ?string $full = null): array
    {
        $out = [];
        $sentences = preg_split('/(?<=[.!?])\s+/u', trim($text)) ?: [];
        $question = end($sentences) ?: $text;
        $qsit = $this->sit($question);
        $asked = null;
        foreach ($qsit['nps'] as $n) if (($n['prep'] ?? null) === null && ($n['kind'] ?? '') === 'word' && !str_starts_with((string)($n['concept'] ?? ''), 'ptr:')) { $asked = $n; break; }
        $askHow = in_array($qsit['qword'], ['q:howmany'], true) || preg_match('/сколько/u', mb_strtolower($question)) === 1;
        $condition = trim(mb_substr($text, 0, max(0, mb_strlen($text) - mb_strlen($question))));
        $counts = $this->counted($condition !== '' ? $condition : $text);

        // Род и вид: всё сосчитанное — виды спрошенного рода.
        if ($askHow && $asked !== null && is_string($asked['concept'] ?? null) && count($counts) >= 2) {
            $genus = (string)$asked['concept'];
            $all = true; $sum = [0, 1]; $parts = []; $proof = [];
            foreach ($counts as $c) {
                if ($c['concept'] === null || !$this->world->isa($c['concept'], $genus)) { $all = false; break; }
                $sum = RitaArith::op('+', $sum, $c['v']); $parts[] = RitaArith::text($c['v']);
                $proof[] = $c['lemma'] . ' — ' . ($this->world->concept($genus)['head'] ?? $genus);
            }
            if ($all) $out[] = $this->rule('rule:genus_sum', 'род и вид: сумма видов рода', $sum, 'Всего ' . RitaArith::text($sum) . ' ' . $this->form((string)$asked['head'], $sum),
                [implode(' + ', $parts) . ' = ' . RitaArith::text($sum)], ['по картине мира: ' . implode('; ', $proof)]);
        }
        // Целое и часть: «N X, из них M Y. Сколько Z?» — Z — остальная часть того же целого.
        if ($askHow && $asked !== null && $this->partitive($condition) && count($counts) === 2) {
            [$whole, $part] = $counts;
            if ($asked['head'] !== $whole['lemma'] && $asked['head'] !== $part['lemma']) {
                $rest = RitaArith::op('-', $whole['v'], $part['v']);
                if ($rest[0] >= 0) $out[] = $this->rule('rule:whole_rest', 'целое и часть: остальная часть целого', $rest,
                    self::cap($this->form((string)$asked['head'], $rest, 'gen_pl')) . ' — ' . RitaArith::text($rest),
                    [RitaArith::text($whole['v']) . ' − ' . RitaArith::text($part['v']) . ' = ' . RitaArith::text($rest)],
                    ["целое — {$whole['lemma']} (" . RitaArith::text($whole['v']) . "), часть «из них» — {$part['lemma']} (" . RitaArith::text($part['v']) . ")", "допущение: {$whole['lemma']} — это {$part['lemma']} и {$asked['head']}"]);
            }
        }
        // Сравнение двух чисел: просьба сравнить или вопрос «какое больше/меньше».
        $exact = self::exactNumbers($full ?? $text);
        $low = mb_strtolower($full ?? $text);
        // Сравнение — по дереву связей (RitaSyntax): два числа без своего предлога при сравнительной степени («больше: 0,7
        // или 0,65») или при глаголе со смыслом act:compare («сравни 3/4 и 2/3»). «На 12 больше» — разница (у числа
        // предлог), не сравнение; «наибольший общий делитель» — не сравнительная степень.
        $cmpTree = $this->comparison($full ?? $text);
        $exact = $cmpTree['nums'] ?? [];
        $coord = $cmpTree !== null;
        $cmpWord = $coord;
        $low = mb_strtolower($full ?? $text);
        if ($coord && $cmpWord) {
            [$a, $b] = $exact;
            $cmp = $a['v'][0] * $b['v'][1] <=> $b['v'][0] * $a['v'][1];
            $sign = $cmp > 0 ? '>' : ($cmp < 0 ? '<' : '=');
            $common = $a['v'][1] * $b['v'][1] / RitaArith::gcd($a['v'][1], $b['v'][1]);
            $steps = ["к общему знаменателю {$common}: {$a['src']} = " . ($a['v'][0] * intdiv((int)$common, $a['v'][1])) . "/{$common}, {$b['src']} = " . ($b['v'][0] * intdiv((int)$common, $b['v'][1])) . "/{$common}"];
            $wantLess = ($cmpTree['dir'] ?? 'more') === 'less';
            $pick = $cmp === 0 ? null : (($cmp > 0) !== $wantLess ? $a : $b);
            $answer = $cmp === 0 ? "{$a['src']} = {$b['src']}: числа равны" : ($wantLess ? 'Меньше ' : 'Больше ') . $pick['src'] . ": {$a['src']} {$sign} {$b['src']}";
            $out[] = $this->rule('rule:compare', 'сравнение чисел через общий знаменатель', $pick['v'] ?? $a['v'], $answer, $steps, []);
        }
        // Доля: спрошена часть целого, два числа одной единицы — отношение спрошенного к данному.
        $q = $this->quantities($text);
        if ($this->asksShare($qsit) && count($nums) === 2 && count($q) === 2 && ($u0 = (string)($q[0]['unit'] ?: $q[0]['counts'])) !== '' && $this->sameDim($u0, (string)($q[1]['unit'] ?: $q[1]['counts']))) {
            $whole = $nums[0]['v']; $piece = $nums[1]['v'];
            $share = RitaArith::op('/', $piece, $whole);
            $out[] = $this->rule('rule:share', 'доля: часть за данное время от целого', $share, 'Часть ' . RitaArith::text($share),
                [RitaArith::text($piece) . ' / ' . RitaArith::text($whole) . ' = ' . RitaArith::text($share)], ["целое — {$q[0]['src']}, спрошено — {$q[1]['src']}"]);
        }
        // Единица без числа: «сколько секунд в часе» — в одном часе.
        if ($nums === [] && $askHow) {
            $one = (string)preg_replace('/\b(в|во)\s+(\p{L}+)/u', '$1 1 $2', $text, 1);
            if ($one !== $text) foreach ($this->candidates($one) as $c) if ($c['result']['ok']) { $c['how'][] = 'единица без числа — одна: «' . $one . '»'; $c['solver'] = 'rule'; $c['used'] = 0; $out[] = $c; break; }
        }
        return $out;
    }

    /**
     * Сравнение по дереву: сказуемое — сравнительная степень (морфология, суффикс) или глагол со смыслом act:compare; при
     * нём ровно два числа без своего предлога. Направление — rita_order compare.direction у леммы сравнительной степени
     * (less — «меньше», «дешевле»), иначе more. → { nums: [{v, src}, {v, src}], dir } или null
     */
    private function comparison(string $text): ?array
    {
        foreach (preg_split('/(?<=[.!?])\s+/u', trim($text)) ?: [] as $s) {
            $st = $this->sit($s);
            // «На сколько больше», «во сколько раз» — вопрос о разнице или отношении, не «какое больше».
            if (($st['qword'] ?? null) === 'q:howmany') continue;
            $t = $st['tree'] ?? null;
            if ($t === null) continue;
            foreach ($t['words'] as $h) {
                $isComp = in_array('comp', $h['feats']['vform'] ?? [], true);
                $isVerb = $h['pos'] === 'VERB' && $h['lemma'] !== null && in_array('act:compare', $this->actionsOf((string)$h['lemma']), true);
                if (!$isComp && !$isVerb) continue;
                $nums = [];
                foreach ($t['words'] as $d) {
                    if ($d['pos'] !== 'NUM' || $d['head'] !== $h['i']) continue;
                    if (array_filter($t['words'], fn($x) => $x['head'] === $d['i'] && $x['link'] === 'case') !== []) continue;
                    $nums[] = $d;
                }
                // Второе число однородно первому: при первом через союз (conj) или тоже при сказуемом.
                foreach ($t['words'] as $d) if ($d['pos'] === 'NUM' && $d['link'] === 'conj' && in_array($d['head'], array_column($nums, 'i'), true)) $nums[] = $d;
                if (count($nums) !== 2) continue;
                $vals = [];
                foreach ($nums as $d) {
                    $src = (string)$d['word'];
                    if (str_contains($src, '/')) { [$a, $b] = explode('/', $src, 2); $v = RitaArith::reduce((int)$a, (int)$b); }
                    else { $v = RitaPerceive::fraction(str_replace(',', '.', $src)); }
                    $vals[] = ['v' => $v, 'src' => $src];
                }
                $dir = 'more';
                if ($isComp) try { $dir = (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'compare.direction' AND version = 1 AND key_name = ?", [mb_strtolower((string)$h['word'])]) ?? 'more'); } catch (Throwable) { }
                return ['nums' => $vals, 'dir' => $dir];
            }
        }
        return null;
    }

    /**
     * Действия глагола по картине мира с видовой парой: совершенный вид «сравнить» → несовершенный «сравнивать»
     * (-ить → -ивать, -ать → -ивать/-ывать), как записаны действия.
     */
    private function actionsOf(string $verb): array
    {
        $acts = $this->world->actionsOfVerb($verb);
        if ($acts !== []) return $acts;
        foreach ([['ить', 'ивать'], ['ать', 'ивать'], ['ать', 'ывать'], ['еть', 'евать']] as [$a, $b]) {
            if (!str_ends_with($verb, $a)) continue;
            $acts = $this->world->actionsOfVerb(mb_substr($verb, 0, -mb_strlen($a)) . $b);
            if ($acts !== []) return $acts;
        }
        return [];
    }

    private ?array $shareConcepts = null;

    /** Спрошена доля целого: у спрошенного существительного есть понятие доли (rita_order comprehend.share). */
    private function asksShare(array $qsit): bool
    {
        foreach ($qsit['nps'] as $n) foreach ([...array_column($this->word->senses((string)$n['head']), 'concept'), ...$this->world->allByHead((string)$n['head'])] as $c) {
            $c = (string)$c;
            $this->shareConcepts ??= array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'comprehend.share' AND version = 1"), 'key_name');
            foreach ($this->shareConcepts as $sc) if ($c === $sc || $this->world->isa($c, (string)$sc)) return true;
        }
        return false;
    }

    /** Разделительная конструкция «из них», «из которых»: местоимение-указание на прежнее множество с предлогом «из». */
    private function partitive(string $text): bool
    {
        foreach (preg_split('/(?<=[.!?])\s+/u', trim($text)) ?: [] as $s) {
            $t = $this->sit($s)['tree'] ?? null;
            if ($t === null) continue;
            foreach ($t['words'] as $x) if ($x['pos'] === 'PRON' && in_array((string)$x['lemma'], ['они', 'который'], true)
                && array_filter($t['words'], fn($p) => $p['head'] === $x['i'] && $p['link'] === 'case' && $p['lemma'] === 'из') !== []) return true;
        }
        return false;
    }

    private function rule(string $id, string $title, array $v, string $answer, array $steps, array $how): array
    {
        return ['id' => $id, 'solver' => 'rule', 'title' => $title, 'how' => $how, 'inputs' => null,
            'result' => ['ok' => true, 'kind' => $id, 'value' => $v, 'approx' => null, 'answer' => $answer, 'steps' => $steps, 'missing' => []]];
    }

    /** Сосчитанные предметы условия: число и существительное за ним (лемма, понятие картины мира). */
    private function counted(string $text): array
    {
        $out = [];
        $toks = $this->tokens($text);
        foreach ($toks as $i => $t) {
            if ($t['t'] !== 'num') continue;
            for ($j = $i + 1; $j <= $i + 3 && isset($toks[$j]); $j++) {
                if ($toks[$j]['t'] !== 'word') break;
                $noun = null;
                foreach ($this->word->analyze((string)$toks[$j]['low']) as $a) if ($a['pos'] === 'NOUN') { $noun = (string)$a['lemma']; break; }
                if ($noun === null) continue;
                $c = $this->world->findByName($noun, []);
                $out[] = ['v' => $t['v'], 'lemma' => $noun, 'concept' => $c, 'src' => $t['src'] . ' ' . $toks[$j]['src']];
                break;
            }
        }
        return $out;
    }

    /** Точные числа текста: дроби «3/4», десятичные «0,65», целые и числа словами. */
    private static function exactNumbers(string $text): array
    {
        $out = [];
        if (preg_match_all('/-?\d+(?:[.,]\d+)?(?:\/\d+)?/u', $text, $m)) foreach ($m[0] as $s) {
            if (str_contains($s, '/')) { [$a, $b] = explode('/', $s); $out[] = ['v' => RitaArith::reduce((int)$a, (int)$b), 'src' => $s]; }
            else $out[] = ['v' => RitaPerceive::fraction(str_replace(',', '.', $s)), 'src' => $s];
        }
        return $out;
    }

    private function sameDim(string $u1, string $u2): bool
    {
        if ($u1 === $u2) return true;
        $a = $this->mem->value('SELECT base FROM rita_si_unit WHERE form = ?', [$u1]);
        $b = $this->mem->value('SELECT base FROM rita_si_unit WHERE form = ?', [$u2]);
        return $a !== null && $a === $b;
    }

    /** Форма слова после числа: «5 деревьев», «13 мальчиков»; $gram — нужная форма без числа. */
    private function form(string $lemma, array $v, ?string $gram = null): string
    {
        $n = $v[1] === 1 ? abs($v[0]) : 5;
        $g = $gram ?? ($n % 10 === 1 && $n % 100 !== 11 ? 'nom_sg' : ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 12 || $n % 100 > 14) ? 'gen_sg' : 'gen_pl'));
        return $this->word->inflect($lemma, $g) ?? $lemma;
    }

    /** Ответ — одно из данных чисел без вычисления. */
    private function stale(array $c, array $nums): bool
    {
        if (!$c['result']['ok'] || count($nums) < 2) return false;
        $v = null;
        if (isset($c['si'])) {
            foreach ((array)$c['inputs'] as $g) if (abs((float)$g['value'] - $c['si']) < 1e-9 * max(1.0, abs($c['si']))) return true;
            return false;
        }
        if (is_array($c['result']['value'] ?? null)) $v = $c['result']['value'][0] / max(1, $c['result']['value'][1]);
        elseif ($c['result']['steps'] === []) {
            foreach ($this->tokens((string)$c['result']['answer']) as $t) if ($t['t'] === 'num') { $v = $t['v'][0] / $t['v'][1]; break; }
        }
        // Ответ с ходом решения не застывший, даже если число совпало с данным («огурец — не фрукт» → 3 фрукта из 3 яблок).
        if ($v === null || ($c['result']['steps'] ?? []) !== []) return false;
        foreach ($nums as $x) if (abs($x['v'][0] / $x['v'][1] - $v) < 1e-9) return true;
        return false;
    }

    /** Сколько чисел условия объяснило решение: числа из ответа и шагов, совпавшие с числами текста. */
    private function used(array $c, array $nums): int
    {
        if (isset($c['used'])) return (int)$c['used'];
        $text = implode(' ', [...$c['result']['steps'], ...$c['how'], ...($c['result']['steps'] === [] ? [(string)$c['result']['answer']] : [])]);
        if (is_array($c['inputs'])) $text .= ' ' . implode(' ', array_map(fn($g) => (string)$g['src'], $c['inputs']));
        $have = [];
        foreach ($this->tokens($text) as $t) if ($t['t'] === 'num') $have[] = $t['v'][0] / $t['v'][1];
        $n = 0;
        foreach ($nums as $x) {
            $v = $x['v'][0] / $x['v'][1];
            foreach ($have as $k => $h) if (abs($h - $v) < 1e-9) { $n++; unset($have[$k]); continue 2; }
        }
        return $n;
    }

    // ── 4. Память конструкций ─────────────────────────────────────────────────────────────────────────────────────

    /** Подпись задачи без чисел: устройство условия и вопроса (то, что остаётся при других числах). */
    public function signature(string $text): string
    {
        $c = $this->construct($text);
        return $c['signature'];
    }

    /** Запомненный алгоритм той же конструкции. */
    public function recall(string $text): ?array
    {
        try { $sig = $this->signature($text); return $this->mem->row('SELECT * FROM rita_construct WHERE sig = ? AND solver IS NOT NULL', [$sig]); }
        catch (Throwable) { return null; }
    }

    /**
     * Запомнить конструкцию: подпись, шаблон без чисел и имён, сущности и связи (понятия картины мира), алгоритм,
     * которым она решена. Повтор той же конструкции увеличивает счёт и подтверждает алгоритм.
     */
    public function remember(array $construct, ?array $solution, string $src): void
    {
        try {
            $now = gmdate('Y-m-d H:i:s');
            $plan = json_encode(['entities' => array_map(fn($e) => ['id' => $e['id'], 'roles' => array_values(array_unique($e['roles'])), 'known' => $e['known']], $construct['entities']),
                'relations' => array_map(fn($r) => [$r['subj'], $r['rel'], $r['obj']], array_filter($construct['relations'], fn($r) => $r['personal'] === null)),
                'quantities' => array_map(fn($q) => $q['means'] ?? ($q['counts'] !== null ? 'count:' . $q['counts'] : null), $construct['quantities'])], JSON_UNESCAPED_UNICODE);
            $row = $this->mem->row('SELECT seen, solver FROM rita_construct WHERE sig = ?', [$construct['signature']]);
            $solver = $solution !== null && ($solution['ok'] ?? false) ? (string)$solution['solver'] : null;
            if ($row === null) {
                $this->mem->exec('INSERT INTO rita_construct (sig, shape, template, plan, solver, seen, solved, source, first_at, last_at) VALUES (?,?,?,?,?,1,?,?,?,?)',
                    [$construct['signature'], mb_substr($construct['shape'], 0, 1000), mb_substr($construct['template'], 0, 500), $plan, $solver, $solver !== null ? 1 : 0, $src, $now, $now]);
            } else {
                $this->mem->exec('UPDATE rita_construct SET seen = seen + 1, solved = solved + ?, solver = COALESCE(?, solver), last_at = ? WHERE sig = ?',
                    [$solver !== null ? 1 : 0, $solver, $now, $construct['signature']]);
            }
        } catch (Throwable) { /* таблицы ещё нет */ }
    }

    /** Объяснение для человека: как понято и как решено. */
    public static function explain(array $s): string
    {
        $parts = [];
        foreach ($s['understood'] ?? [] as $u) $parts[] = $u;
        return implode('; ', $parts);
    }
}
