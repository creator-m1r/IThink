<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once __DIR__ . '/RitaAnswerBlocks.php';
require_once __DIR__ . '/RitaAnswerForm.php';
require_once __DIR__ . '/RitaAnswerVoice.php';
require_once __DIR__ . '/RitaAnswerVsLlm.php';

/**
 * Сборщик богатого ответа rita-answer/1 из результата мышления (Rita/ai-engineer/36 §4, задача f9-4-1).
 *
 * Вход — результат цикла мышления (контракт think.reply: reply, query, move, claims, plan, solution, trace, seek).
 * Выход — документ из блоков: связный текст ответа, список шагов, таблица сравнения, график, формула, 3D-модель
 * RCL-2, код, источники и свёрнутый ход мысли. Вид блока, его порядок и обязательные поля — данные
 * rita_answer_block; слова (подписи, столбцы, пороги уверенности) — словарь lang.answer. В PHP только порядок
 * сборки: ни одного русского литерала.
 *
 * Что чем становится. Текст — реплика ответа. Список — шаги плана, которых нет в тексте (чтобы не повторять уже
 * сказанное). Таблица — испробованные решатели из решения либо готовый блок из результата. График — ряд величины из
 * результата. Формула — зависимость из решения задачи. 3D-модель — программа RCL-2 из результата. Код — программа
 * из результата. Источники — доказательства утверждений (proof), явные источники и источники исследовательского
 * ответа (seek). Свёрнутый ход мысли — шаги следа (trace). Если в результате есть готовое поле нужного вида
 * (table, chart, formula, model3d, code, sources), оно берётся как есть — это путь для инженерных решателей Ф5–Ф7.
 *
 * Виды можно выбрать: options forms = список видов (порядок реестра сохраняется). Без него форму выбирают правила
 * rita_answer_form_rule (RitaAnswerForm): выведенный вид берётся, только если набралось достаточно материала, а готовый
 * блок из результата — как есть. Связный текст ответа (поле text) — деградация всего документа в один текст для голоса
 * и простого текста (RitaAnswerVoice): все числа сохранены, ход мысли свёрнут.
 *
 * Модуль ничего не пишет ни в картину мира, ни в память: это чистое преобразование результата мышления.
 */
final class RitaAnswer
{
    public const SCHEMA = 'rita-answer/1';

    private RitaAnswerBlocks $blocks;
    private RitaAnswerForm $form;
    private RitaAnswerVoice $voice;

    /** Виды, пришедшие готовыми полями результата (путь инженерных решателей): пороги правил к ним не применяются. */
    private array $explicit = [];

    public function __construct(private RitaMemory $mem)
    {
        $this->blocks = new RitaAnswerBlocks($mem);
        $this->form = new RitaAnswerForm($mem, $this->blocks);
        $this->voice = new RitaAnswerVoice($this->blocks);
    }

    /**
     * Собрать rita-answer/1 из результата мышления.
     * options: forms — список видов блоков; text — заменить связный текст; provenance и confidence — задать прямо.
     */
    public function build(array $thinking, array $opts = []): array
    {
        $cand = $this->candidates($thinking, $opts);
        $forms = is_array($opts['forms'] ?? null) ? array_map('strval', $opts['forms']) : null;
        $kept = $forms !== null
            ? array_filter($cand, static fn(string $k): bool => in_array($k, $forms, true), ARRAY_FILTER_USE_KEY)
            : $this->form->keep($cand, $this->explicit);
        $blocks = [];
        foreach ($kept as $kind => $block) {
            if ($this->blocks->missing($block) !== []) continue;
            if ($kind === 'text') $block['md'] = $this->form->lead((string)($block['md'] ?? ''), $thinking);
            $blocks[] = $block;
        }
        $blocks = $this->blocks->sort($blocks);

        $answer = ['schema' => self::SCHEMA, 'blocks' => $blocks,
            'provenance' => (string)($opts['provenance'] ?? $this->provenance($thinking)),
            'confidence' => isset($opts['confidence']) ? (float)$opts['confidence'] : $this->confidence($thinking)];
        $answer['form'] = implode(',', array_column($blocks, 'kind'));
        $answer['text'] = (string)($opts['text'] ?? $this->voice->speak($answer, ['thought' => !empty($opts['voice_thought'])]));
        $answer['counts'] = ['blocks' => count($blocks)];
        foreach (['query', 'competence'] as $k) if (isset($thinking[$k]) && (string)$thinking[$k] !== '') $answer[$k] = (string)$thinking[$k];
        if (isset($thinking['turn'])) $answer['turn'] = (int)$thinking['turn'];
        return $answer;
    }

    /** Связный текст ответа для голоса и простого текста: деградация документа в один текст. */
    public function voice(array $answer, array $opts = []): string { return $this->voice->speak($answer, $opts); }

    /** Подсказка отрисовки по документу: сравнение, таблица, заголовки разделов, число чисел. */
    public function advice(array $thinking, array $answer): array
    {
        $cand = [];
        foreach ((array)($answer['blocks'] ?? []) as $b) if (is_array($b)) $cand[(string)($b['kind'] ?? '')] = $b;
        return $this->form->advice((string)($answer['text'] ?? ($thinking['reply'] ?? '')), $cand);
    }

    /** Свод правил выбора формы (данные rita_answer_form_rule). */
    public function rules(): array { return $this->form->rules(); }

    /**
     * Слепое сравнение ответов с внешней моделью на отложенном наборе (RitaAnswerVsLlm): items — вопросы с рубрикой,
     * rita и llm — ответы по id. Судья не знает, чей документ он читает, — подписи ставит подсчёт пар.
     */
    public function compare(array $items, array $rita, array $llm, int $seed = 1): array
    {
        return (new RitaAnswerVsLlm($this->mem))->run($items, $rita, $llm, $seed);
    }

    /** Разбор отложенного набора сравнения (Rita/exam/answer-vs-llm.json). */
    public function examSet(string $file): array
    {
        $json = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        return is_array($json) ? $json : [];
    }

    /** Виды блока и их порядок — реестр контракта (данные). → list<string> */
    public function kinds(): array { return $this->blocks->kinds(); }

    /** Один блок без сборки документа — для проверок и отрисовки. */
    public function block(string $kind, array $fields): array { return $this->blocks->make($kind, $fields); }

    /**
     * Блоки из результата мышления: вид → блок. Явное поле нужного вида берётся как есть, иначе вид выводится из
     * частей результата (решение, утверждения, след).
     * @return array<string, array>
     */
    private function candidates(array $t, array $opts): array
    {
        $out = [];
        $this->explicit = [];
        $text = trim((string)($opts['text'] ?? ($t['reply'] ?? '')));
        if ($text !== '') $out['text'] = $this->blocks->make('text', ['md' => $text]);

        $list = $this->listItems($t, $text);
        if ($list !== []) $out['list'] = $this->blocks->make('list', ['items' => $list, 'ordered' => true,
            'caption' => $this->blocks->word('list_plan_title', 'Steps')]);

        $table = $this->table($t);
        if ($table !== null) $out['table'] = $table;

        $chart = $this->chart($t);
        if ($chart !== null) $out['chart'] = $chart;

        $formula = $this->formula($t);
        if ($formula !== null) $out['formula'] = $formula;

        $model = $this->model3d($t);
        if ($model !== null) $out['model3d'] = $model;

        $code = $this->code($t);
        if ($code !== null) $out['code'] = $code;

        $sources = $this->sources($t);
        if ($sources !== []) $out['sources'] = $this->blocks->make('sources', ['items' => $sources,
            'title' => $this->blocks->word('sources_title', 'Sources')]);

        $steps = $this->thoughtSteps($t);
        if ($steps !== []) $out['thought'] = $this->blocks->make('thought', ['steps' => $steps, 'collapsed' => true,
            'title' => $this->blocks->word('thought_title', 'How I thought')]);

        return $out;
    }

    /**
     * Шаги списка: явный список или тексты плана, которых нет в связном ответе. Пустые и повторы отбрасываются.
     * @return list<string>
     */
    private function listItems(array $t, string $text): array
    {
        if (is_array($t['list'] ?? null)) {
            $given = [];
            foreach ((array)$t['list'] as $x) if (is_string($x) && trim($x) !== '') $given[] = trim($x);
            if ($given !== []) { $this->explicit['list'] = true; return array_values(array_unique($given)); }
        }
        $out = [];
        foreach ((array)($t['plan'] ?? []) as $p) {
            $s = trim((string)(is_array($p) ? ($p['text'] ?? '') : $p));
            if ($s === '' || in_array($s, $out, true)) continue;
            if ($text !== '' && mb_stripos($text, $s) !== false) continue;   // уже сказано в тексте — не повторяем
            $out[] = $s;
        }
        return $out;
    }

    /** Таблица: явный блок из результата или испробованные решатели решения (не меньше двух). */
    private function table(array $t): ?array
    {
        $explicit = $t['table'] ?? null;
        if (is_array($explicit) && isset($explicit['columns'], $explicit['rows'])) {
            $this->explicit['table'] = true;
            return $this->blocks->make('table', ['columns' => array_values((array)$explicit['columns']),
                'rows' => array_values((array)$explicit['rows'])] + (isset($explicit['caption']) ? ['caption' => (string)$explicit['caption']] : []));
        }

        $tried = (array)($t['solution']['tried'] ?? []);
        if (count($tried) < 2) return null;
        $cols = $this->blocks->pipe('columns_solvers');
        if ($cols === []) $cols = ['solver', 'result', 'used', 'answer'];
        $rows = [];
        foreach ($tried as $x) {
            if (!is_array($x)) continue;
            $rows[] = [(string)($x['id'] ?? ''), ($x['ok'] ?? false) ? $this->blocks->word('yes_answer', 'ok') : $this->blocks->word('no_answer', 'no'),
                (string)($x['used'] ?? ''), (string)($x['answer'] ?? '')];
        }
        if ($rows === []) return null;
        return $this->blocks->make('table', ['columns' => $cols, 'rows' => $rows,
            'caption' => $this->blocks->word('table_solvers_title', 'Solutions')]);
    }

    /** График: явный блок или ряд величины из результата (list<number> или list<[x, y]>). */
    private function chart(array $t): ?array
    {
        $explicit = $t['chart'] ?? null;
        if (is_array($explicit) && isset($explicit['type'], $explicit['series'])) {
            $this->explicit['chart'] = true;
            return $this->blocks->make('chart', ['type' => (string)$explicit['type'], 'series' => array_values((array)$explicit['series'])]
                + (isset($explicit['x']) ? ['x' => $explicit['x']] : []) + (isset($explicit['caption']) ? ['caption' => (string)$explicit['caption']] : []));
        }
        $series = $t['series'] ?? null;
        if (!is_array($series) || $series === []) return null;
        return $this->blocks->make('chart', ['type' => $this->blocks->word('chart_default_type', 'line'),
            'x' => ['label' => ''], 'series' => array_values($series)]);
    }

    /** Формула: явный блок или зависимость из решения задачи (в ответе есть знак равенства). */
    private function formula(array $t): ?array
    {
        $explicit = $t['formula'] ?? null;
        if (is_array($explicit) && isset($explicit['tex'])) {
            $this->explicit['formula'] = true;
            return $this->blocks->make('formula', ['tex' => (string)$explicit['tex']]
                + (isset($explicit['explain']) ? ['explain' => (string)$explicit['explain']] : []));
        }
        $ans = trim((string)($t['solution']['answer'] ?? ''));
        if ($ans === '' || !str_contains($ans, '=')) return null;
        return $this->blocks->make('formula', ['tex' => $ans, 'explain' => $this->explain($t)]);
    }

    /** Пояснение к формуле: первый понятный шаг решения, иначе подпись из данных. */
    private function explain(array $t): string
    {
        foreach ((array)($t['solution']['steps'] ?? []) as $s) if (is_string($s) && trim($s) !== '') return trim($s);
        foreach ((array)($t['solution']['understood'] ?? []) as $s) if (is_string($s) && trim($s) !== '') return trim($s);
        return $this->blocks->word('formula_explain', '');
    }

    /** 3D-модель: явный блок или программа RCL-2 (поле rcl, model3d или решение). */
    private function model3d(array $t): ?array
    {
        $explicit = $t['model3d'] ?? null;
        if (is_array($explicit) && isset($explicit['rcl'])) {
            $this->explicit['model3d'] = true;
            return $this->blocks->make('model3d', ['rcl' => (string)$explicit['rcl']]
                + (isset($explicit['placements']) ? ['placements' => $explicit['placements']] : [])
                + (isset($explicit['caption']) ? ['caption' => (string)$explicit['caption']] : []));
        }
        $rcl = (string)($t['rcl'] ?? ($t['solution']['rcl'] ?? ''));
        if (trim($rcl) === '') return null;
        return $this->blocks->make('model3d', ['rcl' => $rcl]);
    }

    /** Код: явная программа из результата. */
    private function code(array $t): ?array
    {
        $explicit = $t['code'] ?? null;
        if (is_string($explicit) && trim($explicit) !== '') {
            $this->explicit['code'] = true;
            return $this->blocks->make('code', ['text' => $explicit, 'lang' => $this->blocks->word('code_lang', 'text')]);
        }
        if (is_array($explicit) && isset($explicit['text'])) {
            $this->explicit['code'] = true;
            return $this->blocks->make('code', ['text' => (string)$explicit['text'],
                'lang' => (string)($explicit['lang'] ?? $this->blocks->word('code_lang', 'text'))]);
        }
        return null;
    }

    /**
     * Источники ответа: явные, доказательства утверждений (proof) и источники исследовательского ответа seek.
     * @return list<array{title:string,url:string,trust:float}>
     */
    private function sources(array $t): array
    {
        $trust = $this->blocks->number('trust_default', 1.0);
        if ((array)($t['sources'] ?? []) !== []) $this->explicit['sources'] = true;
        $out = [];
        $seen = [];
        $add = function (array $item) use (&$out, &$seen, $trust): void {
            $title = trim((string)($item['title'] ?? ''));
            $url = trim((string)($item['url'] ?? ''));
            if ($title === '' && $url === '') return;
            $key = $title . "\n" . $url;
            if (isset($seen[$key])) return;
            $seen[$key] = true;
            $out[] = ['title' => $title !== '' ? $title : $url, 'url' => $url,
                'trust' => isset($item['trust']) ? (float)$item['trust'] : $trust];
        };
        foreach ((array)($t['sources'] ?? []) as $s) if (is_array($s)) $add($s);
        // Источники исследовательского ответа: у него свой блок sources с готовыми записями.
        foreach ((array)(($t['seek']['answer']['sources'] ?? [])) as $s) if (is_array($s)) $add($s);
        // Доказательства утверждений: строки proof — адреса строк памяти или ссылки.
        foreach ((array)($t['claims'] ?? []) as $c) {
            foreach ((array)(is_array($c) ? ($c['proof'] ?? []) : []) as $p) {
                $loc = trim((string)$p);
                if ($loc === '') continue;
                // Ссылка на пробел исследования — служебная: его источники уже перечислены из ответа seek.
                if (($t['seek']['gap_id'] ?? '') !== '' && $loc === 'rita_research_gap:' . $t['seek']['gap_id']) continue;
                $add(['title' => $loc, 'url' => str_starts_with($loc, 'http') ? $loc : '', 'trust' => $trust]);
            }
        }
        return $out;
    }

    /**
     * Свёрнутый ход мысли: шаги следа (стадия и исход) плюс ход исследовательского ответа. Число шагов — из данных.
     * @return list<string>
     */
    private function thoughtSteps(array $t): array
    {
        $max = (int)$this->blocks->number('max_thought', 7);
        if ($max <= 0) $max = 7;
        $out = [];
        foreach ((array)($t['trace'] ?? []) as $s) {
            if (!is_array($s)) continue;
            $stage = trim((string)($s['stage'] ?? ''));
            $what = trim((string)($s['outcome'] ?? ($s['note'] ?? ($s['algo'] ?? ''))));
            $line = $stage === '' ? $what : ($what === '' ? $stage : $stage . ': ' . $what);
            if ($line !== '' && !in_array($line, $out, true)) $out[] = $line;
            if (count($out) >= $max) break;
        }
        foreach ((array)($t['seek']['answer']['blocks'] ?? []) as $b) {
            if (!is_array($b) || (string)($b['kind'] ?? '') !== 'thought') continue;
            foreach ((array)($b['steps'] ?? []) as $s) {
                $line = trim((string)$s);
                if ($line !== '' && !in_array($line, $out, true)) $out[] = $line;
                if (count($out) >= $max) break 2;
            }
        }
        return $out;
    }

    /** Происхождение ответа: предложение модели, расчёт, проверенное, найденное или ничего. */
    private function provenance(array $t): string
    {
        $seek = $t['seek']['answer']['provenance'] ?? null;
        if (is_string($seek) && $seek !== '') return $seek;
        if (($t['solution']['ok'] ?? false) === true) return 'derived';
        $claims = array_values(array_filter((array)($t['claims'] ?? []), 'is_array'));
        if ($claims === []) return (array)($t['sources'] ?? []) !== [] || (array)($t['seek'] ?? []) !== [] ? 'found' : 'none';
        $withProof = 0;
        $allKnown = true;
        foreach ($claims as $c) {
            if ((array)($c['proof'] ?? []) !== []) $withProof++;
            if ((string)($c['status'] ?? '') !== 'known') $allKnown = false;
        }
        if ($withProof === 0) return 'none';
        return $allKnown && $withProof === count($claims) ? 'verified' : 'found';
    }

    /** Уверенность ответа: уверенность исследовательского ответа, расчёта или лучшего утверждения. */
    private function confidence(array $t): float
    {
        $c = $t['seek']['answer']['confidence'] ?? null;
        if (is_numeric($c)) return (float)$c;
        if (($t['solution']['ok'] ?? false) === true) return $this->blocks->number('conf_solution', 0.9);
        $best = 0.0;
        foreach ((array)($t['claims'] ?? []) as $claim) {
            if (!is_array($claim)) continue;
            $status = (string)($claim['status'] ?? 'unknown');
            $key = in_array($status, ['known', 'assumed', 'hypothesis', 'unknown'], true) ? 'conf_' . $status : 'conf_unknown';
            $w = $this->blocks->number($key, 0.1);
            if ($w > $best) $best = $w;
        }
        return $best;
    }
}
