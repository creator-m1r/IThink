<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/language/understanding/RitaNormalize.php';
require_once dirname(__DIR__) . '/language/understanding/RitaCadSense.php';
require_once dirname(__DIR__) . '/competences/engineering/RitaCadOps.php';

/**
 * Общая логика подготовки реплики (вход цикла мышления).
 *
 * Порядок детерминирован:
 *   1) нормализация ввода (опечатки, раскладка, сленг, слитно-раздельно);
 *   2) лёгкие признаки области (cad / math / talk / code) по маркерам текста;
 *   3) при cad-признаках — смысл и план САПР-операций.
 *
 * Нет опоры — поле остаётся пустым; выдумок нет.
 * Контракт: rita-logic/1
 */
final class RitaLogic
{
    private ?RitaNormalize $norm = null;
    private ?RitaCadSense $cadSense = null;
    private RitaCadOps $cadOps;

    public function __construct(private RitaMemory $mem, private ?RitaWord $lex = null)
    {
        $this->cadOps = new RitaCadOps();
        if ($lex !== null) {
            try {
                $this->norm = new RitaNormalize($mem, $lex);
            } catch (Throwable) {
                $this->norm = null;
            }
        }
        try {
            $this->cadSense = new RitaCadSense($mem);
        } catch (Throwable) {
            $this->cadSense = null;
        }
    }

    /**
     * Подготовка реплики до разбора.
     *
     * @return array{
     *   schema: string,
     *   raw: string,
     *   text: string,
     *   changed: bool,
     *   fixed_from: list<array>,
     *   domains: list<string>,
     *   cad: ?array,
     *   brief: string
     * }
     */
    public function prepare(string $text): array
    {
        $raw = $text;
        $fixed = $raw;
        $fixes = [];
        $changed = false;

        if ($this->norm !== null) {
            try {
                $n = $this->norm->text($raw);
                $fixed = (string)($n['fixed'] ?? $raw);
                $changed = (bool)($n['changed'] ?? false);
                $fixes = (array)($n['fixed_from'] ?? []);
            } catch (Throwable) {
                $fixed = $raw;
            }
        }

        $domains = $this->domainCues($fixed);
        $cad = null;
        $brief = '';

        if (in_array('cad', $domains, true) && $this->cadSense !== null) {
            try {
                $sense = $this->cadSense->sense($fixed);
                $plan = $this->cadOps->plan($sense);
                $cad = ['sense' => $sense, 'plan' => $plan];
                $brief = $this->cadOps->brief($plan);
            } catch (Throwable) {
                $cad = null;
            }
        }

        if ($changed && $fixes !== []) {
            $kinds = [];
            foreach ($fixes as $f) {
                $k = (string)($f['kind'] ?? '');
                if ($k !== '') $kinds[$k] = true;
            }
            $note = 'Нормализация: ' . implode(', ', array_keys($kinds)) . '.';
            $brief = $brief === '' ? $note : $note . ' ' . $brief;
        }

        return [
            'schema'     => 'rita-logic/1',
            'raw'        => $raw,
            'text'       => $fixed,
            'changed'    => $changed,
            'fixed_from' => $fixes,
            'domains'    => $domains,
            'cad'        => $cad,
            'brief'      => $brief,
        ];
    }

    /**
     * Только нормализация текста (для стадии input без полного prepare).
     * @return array{text: string, changed: bool, fixed_from: list<array>}
     */
    public function normalize(string $text): array
    {
        if ($this->norm === null) {
            return ['text' => $text, 'changed' => false, 'fixed_from' => []];
        }
        try {
            $n = $this->norm->text($text);
            return [
                'text'       => (string)($n['fixed'] ?? $text),
                'changed'    => (bool)($n['changed'] ?? false),
                'fixed_from' => (array)($n['fixed_from'] ?? []),
            ];
        } catch (Throwable) {
            return ['text' => $text, 'changed' => false, 'fixed_from' => []];
        }
    }

    /**
     * Лёгкие признаки области по маркерам (без графа мира).
     * Данные могут расширить через rita_domain_cue; встроенный набор — запасной.
     *
     * @return list<string>
     */
    public function domainCues(string $text): array
    {
        $low = mb_strtolower($text);
        $found = [];

        // Из базы, если есть.
        try {
            $rows = $this->mem->rows(
                "SELECT domain, cue FROM rita_domain_cue WHERE status = 'verified'"
            );
            foreach ($rows as $r) {
                $cue = mb_strtolower(trim((string)$r['cue']));
                if ($cue !== '' && mb_strpos($low, $cue) !== false) {
                    $found[(string)$r['domain']] = true;
                }
            }
        } catch (Throwable) {
            // таблица необязательна
        }

        // Встроенные маркеры — всегда.
        foreach ($this->builtinCues() as $domain => $cues) {
            foreach ($cues as $cue) {
                if (mb_strpos($low, $cue) !== false) {
                    $found[$domain] = true;
                    break;
                }
            }
        }

        // Порядок стабильный: cad, math, code, science, talk.
        $order = ['cad', 'math', 'code', 'science', 'talk'];
        $out = [];
        foreach ($order as $d) {
            if (isset($found[$d])) $out[] = $d;
        }
        foreach (array_keys($found) as $d) {
            if (!in_array($d, $out, true)) $out[] = $d;
        }
        return $out;
    }

    /** @return array<string, list<string>> */
    private function builtinCues(): array
    {
        return [
            'cad' => [
                'скругление', 'фаска', 'выдавливание', 'эскиз', 'бобышка', 'карман',
                'ограничение', 'сопряжение', 'ескд', 'гдт', 'solidworks', 'компас',
                'step', 'stl', 'dxf', 'dwg', 'nurbs', 'brep', 'chamfer', 'fillet',
                'extrude', 'снять фаску', 'завалить', 'прибить',
            ],
            'math' => [
                'уравнение', 'интеграл', 'производная', 'матрица', 'вектор',
                'синус', 'косинус', 'логарифм', 'квадратный корень', 'процент',
                'неравенство', 'система уравнений',
            ],
            'code' => [
                'function', 'class ', 'def ', 'import ', '<?php', 'console.log',
                'algorithm', 'алгоритм', 'переменная', 'цикл for', 'sql',
            ],
            'science' => [
                'молекула', 'атом', 'реакция', 'электрон', 'нейтрон',
                'сила тяжести', 'ускорение', 'энтропия', 'катализатор',
            ],
            'talk' => [
                'привет', 'здравствуй', 'как дела', 'спасибо', 'пожалуйста',
            ],
        ];
    }
}
