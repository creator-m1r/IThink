<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMorphGuess.php';

/**
 * Словообразование правилами (Ф9-L1, f9-1-2): значение производного слова выводится из корня и аффиксов по правилам
 * rita_wf_rule_value, когда готового слова нет в словаре. Модуль — порядок вывода, а слова и значения — строки SQL:
 *
 *   - готовая словообразовательная связь rita_deriv (производное ← основа) берётся, если есть;
 *   - иначе слово членится на словообразующие приставку, корень и суффикс (rita_affix, rita_root); грамматические
 *     аффиксы (причастие, деепричастие, постфикс, окончание) в словообразовании не участвуют — у них нет модели
 *     rita_wf_model;
 *   - способ словообразования — приставочный, суффиксальный или приставочно-суффиксальный — определяется по тому,
 *     какие морфемы найдены;
 *   - правило rita_wf_rule_value по способу и аффиксу даёт шаблон значения с подстановками {base} (значение корня
 *     или производящей основы), {prefix}, {suffix} и {affix}; модуль подставляет значения и получает значение
 *     производного слова.
 *
 * Например «перегрев» = пере- (чрезмерность) + гре- (нагрев): правила дают «повтор, перемещение или чрезмерность:
 * нагрев, греть». Готового слова в словаре нет, но значение выведено из корня и приставки. Знание (шаблоны, корни,
 * аффиксы, связи) — только в SQL; PHP держит порядок членения и подстановки.
 */
final class RitaMorphWordForm
{
    /** @var array<string, array{affix: string, meaning: string, model: string}> словообразующие приставки по основе */
    private array $prefixes = [];
    /** @var array<string, array{affix: string, meaning: string, model: string}> словообразующие суффиксы по основе */
    private array $suffixes = [];
    /** @var array<string, string> корень (без дефиса) → значение */
    private array $roots = [];
    /** @var array<string, string> способ словообразования → русское название */
    private array $models = [];
    /** @var array<string, array{base: string, affix: string, model: string}> производное → готовая связь */
    private array $deriv = [];
    /** @var array<string, array{model: string, template: string, confidence: float}> правила «способ|аффикс» */
    private array $rules = [];
    /** @var array<string, array{model: string, template: string, confidence: float}> правила по способу (аффикс пуст) */
    private array $generic = [];

    public function __construct(private RitaMemory $mem, private RitaWord $word)
    {
        foreach ($this->mem->rows('SELECT affix, meaning, model FROM rita_affix WHERE kind = ? AND model IS NOT NULL AND model <> ?', ['prefix', '']) as $r) {
            $surface = $this->surface((string)$r['affix']);
            // Приставка стоит в начале слова: её запись кончается дефисом («пере-»); «-ся» — постфикс, не сюда.
            if ($surface === '' || !str_ends_with((string)$r['affix'], '-') || str_starts_with((string)$r['affix'], '-')) continue;
            $this->prefixes[$surface] = ['affix' => (string)$r['affix'], 'meaning' => (string)$r['meaning'], 'model' => (string)$r['model']];
        }
        foreach ($this->mem->rows('SELECT affix, meaning, model FROM rita_affix WHERE kind = ? AND model IS NOT NULL AND model <> ?', ['suffix', '']) as $r) {
            $surface = $this->surface((string)$r['affix']);
            // Словообразующий суффикс стоит в конце слова: запись начинается дефисом и им не кончается («-ость»);
            // «-и-», «-овк-» — основы внутри слова и словом не заканчиваются.
            if ($surface === '' || !str_starts_with((string)$r['affix'], '-') || str_ends_with((string)$r['affix'], '-')) continue;
            $this->suffixes[$surface] = ['affix' => (string)$r['affix'], 'meaning' => (string)$r['meaning'], 'model' => (string)$r['model']];
        }
        foreach ($this->mem->rows('SELECT root, meaning FROM rita_root') as $r) {
            $surface = $this->surface((string)$r['root']);
            if ($surface !== '') $this->roots[$surface] = (string)$r['meaning'];
        }
        foreach ($this->mem->rows('SELECT id, title_ru FROM rita_wf_model') as $r) $this->models[(string)$r['id']] = (string)$r['title_ru'];
        foreach ($this->mem->rows('SELECT derived, base, affix, model FROM rita_deriv') as $r)
            $this->deriv[(string)$r['derived']] = ['base' => (string)$r['base'], 'affix' => (string)$r['affix'], 'model' => (string)$r['model']];
        foreach ($this->mem->rows('SELECT model, affix, template_ru, confidence FROM rita_wf_rule_value') as $r) {
            $rule = ['model' => (string)$r['model'], 'template' => (string)$r['template_ru'], 'confidence' => (float)$r['confidence']];
            if ((string)$r['affix'] === '') $this->generic[$rule['model']] = $rule;
            else $this->rules[$rule['model'] . '|' . (string)$r['affix']] = $rule;
        }
    }

    /**
     * Словообразование слова: готовая связь rita_deriv или вывод значения из корня и аффиксов по rita_wf_rule_value.
     * → { schema, word, formed, known, derived, model, model_title, base, root, affixes, parts, meaning, confidence,
     * basis } или null, если ни связи, ни морфем с правилом нет (честно: сказать нечего).
     * known — слово есть в словаре; derived — взята готовая связь; formed — значение удалось вывести.
     */
    public function derive(string $word): ?array
    {
        $raw = trim($word);
        $w = RitaWord::norm($raw);
        if ($w === '') return null;
        $known = $this->word->analyze($w) !== [];

        if (isset($this->deriv[$w])) {
            $d = $this->deriv[$w];
            return $this->fromLink($raw, $w, $d['base'], $d['affix'], $d['model'], $known);
        }

        $seg = $this->segment($w);
        if ($seg === null) return null;
        return $this->fromMorphemes($raw, $w, $seg, $known);
    }

    /**
     * Готовое звено словообразования: производное ← основа с аффиксом по модели. Значение основы и обоих аффиксов
     * приставочно-суффиксального звена берётся из rita_root и rita_affix; значение собирается правилом rita_wf_rule_value.
     */
    private function fromLink(string $raw, string $w, string $base, string $affix, string $model, bool $known): ?array
    {
        $prefix = null; $suffix = null;
        foreach (preg_split('/\s*\+\s*/u', $affix) ?: [] as $part) {
            if (str_ends_with($part, '-') && !str_starts_with($part, '-')) { $s = substr($part, 0, -1); if ($s !== '' && isset($this->prefixes[$s])) $prefix = $this->prefixes[$s]; }
            elseif (str_starts_with($part, '-')) { $s = trim($part, '-'); if ($s !== '' && isset($this->suffixes[$s])) $suffix = $this->suffixes[$s]; }
        }
        $rule = $this->rule($model, $prefix, $suffix, $affix);
        if ($rule === null) return null;
        $baseMeaning = $this->meaningOf($base);
        $meaning = $this->fill($rule['template'], $baseMeaning, $prefix['meaning'] ?? null, $suffix['meaning'] ?? null, $affix);
        return [
            'schema' => 'rita-wordform/1',
            'word' => $raw,
            'formed' => true,
            'known' => $known,
            'derived' => true,
            'model' => $model,
            'model_title' => $this->models[$model] ?? null,
            'base' => $base,
            'root' => null,
            'affixes' => array_values(array_filter([$prefix, $suffix])),
            'parts' => $this->linkParts($base, $affix),
            'meaning' => $meaning,
            'confidence' => $this->confidence($rule, false, true),
            'basis' => ['link', 'rule:' . ($rule['model'] ?? $model)],
        ];
    }

    /** Значение, выведенное из морфем слова: приставка + корень + суффикс по правилу способа словообразования. */
    private function fromMorphemes(string $raw, string $w, array $seg, bool $known): ?array
    {
        $model = $seg['model'];
        $rule = $this->rule($model, $seg['prefix']['entry'] ?? null, $seg['suffix']['entry'] ?? null, null);
        if ($rule === null) return null;
        $baseMeaning = $seg['root']['meaning'];
        $meaning = $this->fill($rule['template'], $baseMeaning, $seg['prefix']['entry']['meaning'] ?? null, $seg['suffix']['entry']['meaning'] ?? null, null);
        $basis = ['morphemes'];
        if ($seg['prefix'] !== null) $basis[] = 'prefix';
        if ($seg['suffix'] !== null) $basis[] = 'suffix';
        $basis[] = 'root';
        $basis[] = 'rule:' . $model;
        return [
            'schema' => 'rita-wordform/1',
            'word' => $raw,
            'formed' => true,
            'known' => $known,
            'derived' => false,
            'model' => $model,
            'model_title' => $this->models[$model] ?? null,
            'base' => $seg['root']['surface'],
            'root' => ['surface' => $seg['root']['surface'], 'meaning' => $seg['root']['meaning']],
            'affixes' => array_values(array_filter([$seg['prefix']['entry'] ?? null, $seg['suffix']['entry'] ?? null])),
            'parts' => $seg['parts'],
            'meaning' => $meaning,
            'confidence' => $this->confidence($rule, true, false),
            'basis' => $basis,
        ];
    }

    /**
     * Членение слова на словообразующие приставку, корень и суффикс. Если корень не находится после «снятой»
     * приставки («с-» у «сверлильщика»), приставка отбрасывается и корень ищется в целом слове. → разбор или null.
     * @return ?array{prefix: ?array, root: array{surface: string, meaning: string, at: int}, suffix: ?array, model: string, parts: list<array<string, mixed>>}
     */
    private function segment(string $w): ?array
    {
        $prefix = $this->longestPrefix($w);
        $rest = $prefix === null ? $w : mb_substr($w, mb_strlen($prefix['surface']));
        [$suffix, $body] = $this->splitSuffix($rest);
        $root = $this->rootIn($body);
        if ($root === null && $prefix !== null) {
            // Приставку признаём только вместе с корнем: «пере-» + «грев», а не случайное «с-» + «верлильщик».
            [$suffix, $body] = $this->splitSuffix($w);
            $root = $this->rootIn($body);
            if ($root !== null) $prefix = null;
            else return null;
        }
        if ($root === null) return null;
        $model = null;
        if ($prefix !== null && $suffix !== null) $model = 'prefixal-suffixal';
        elseif ($prefix !== null) $model = 'prefixal';
        elseif ($suffix !== null) $model = 'suffixal';
        if ($model === null) return null;   // только корень без аффикса — не производное слово
        $parts = $this->parts($w, $prefix, $root, $suffix);
        return ['prefix' => $prefix, 'root' => $root, 'suffix' => $suffix, 'model' => $model, 'parts' => $parts];
    }

    /** Морфемы слова по границам: приставка, часть до корня, корень, часть после корня, суффикс. */
    private function parts(string $w, ?array $prefix, array $root, ?array $suffix): array
    {
        $parts = [];
        $offset = 0;
        if ($prefix !== null) {
            $parts[] = ['kind' => 'prefix', 'text' => $prefix['surface'], 'affix' => $prefix['entry']['affix'], 'meaning' => $prefix['entry']['meaning']];
            $offset = mb_strlen($prefix['surface']);
        }
        $before = mb_substr($w, $offset, $root['at']);
        if ($before !== '') $parts[] = ['kind' => 'part', 'text' => $before, 'affix' => null, 'meaning' => null];
        $parts[] = ['kind' => 'root', 'text' => $root['surface'], 'affix' => null, 'meaning' => $root['meaning']];
        $afterAt = $offset + $root['at'] + mb_strlen($root['surface']);
        $after = $suffix === null ? mb_substr($w, $afterAt) : mb_substr($w, $afterAt, mb_strlen($w) - mb_strlen($suffix['surface']) - $afterAt);
        if ($after !== '') $parts[] = ['kind' => 'part', 'text' => $after, 'affix' => null, 'meaning' => null];
        if ($suffix !== null) $parts[] = ['kind' => 'suffix', 'text' => $suffix['surface'], 'affix' => $suffix['entry']['affix'], 'meaning' => $suffix['entry']['meaning']];
        return $parts;
    }

    /** Морфемы готового звена: приставка перед основой, основа и суффикс после неё — по записи аффикса. */
    private function linkParts(string $base, string $affix): array
    {
        $parts = [];
        foreach (preg_split('/\s*\+\s*/u', $affix) ?: [] as $part) {
            if (str_ends_with($part, '-') && !str_starts_with($part, '-')) {
                $s = substr($part, 0, -1);
                $parts[] = ['kind' => 'prefix', 'text' => $s, 'affix' => $part, 'meaning' => $this->prefixes[$s]['meaning'] ?? null];
            }
        }
        $parts[] = ['kind' => 'base', 'text' => $base, 'affix' => null, 'meaning' => null];
        foreach (preg_split('/\s*\+\s*/u', $affix) ?: [] as $part) {
            if (str_starts_with($part, '-')) {
                $s = trim($part, '-');
                $parts[] = ['kind' => 'suffix', 'text' => $s, 'affix' => $part, 'meaning' => $this->suffixes[$s]['meaning'] ?? null];
            }
        }
        return $parts;
    }

    /** Правило значения: сперва по способу и аффиксу, затем по способу целиком. Нет правила — null. */
    private function rule(string $model, ?array $prefix, ?array $suffix, ?string $affix): ?array
    {
        $keys = [];
        if ($affix !== null && $affix !== '') $keys[] = $model . '|' . $affix;
        if ($suffix !== null) $keys[] = $model . '|' . $suffix['affix'];
        if ($prefix !== null) $keys[] = $model . '|' . $prefix['affix'];
        foreach ($keys as $k) if (isset($this->rules[$k])) return $this->rules[$k];
        return $this->generic[$model] ?? null;
    }

    /** Значение производного: подстановка значений основы и аффиксов в шаблон правила. */
    private function fill(string $template, string $base, ?string $prefix, ?string $suffix, ?string $affix): string
    {
        $out = str_replace(
            ['{base}', '{root}', '{prefix}', '{suffix}', '{affix}'],
            [$base, $base, (string)$prefix, (string)$suffix, (string)($affix ?? $prefix ?? $suffix)],
            $template
        );
        $out = preg_replace('/\s*;\s*;/u', ';', $out) ?? $out;
        $out = trim(preg_replace('/\s+/u', ' ', $out) ?? $out, " ;:");
        return $out;
    }

    /** Уверенность вывода: готовая связь крепче вывода из морфем, точное правило — крепче общего. */
    private function confidence(array $rule, bool $morphemes, bool $link): float
    {
        $conf = (float)$rule['confidence'];
        if ($link) $conf += 0.1;
        if ($morphemes) $conf += 0.05;
        return round(min(0.95, max(0.1, $conf)), 2);
    }

    /** Значение производящей основы: корень внутри основы — его значение; иначе — сама основа. */
    private function meaningOf(string $base): string
    {
        $root = $this->rootIn($base);
        return $root === null ? $base : $root['meaning'];
    }

    /**
     * Самая длинная словообразующая приставка, которой слово начинается.
     * @return ?array{surface: string, entry: array{affix: string, meaning: string, model: string}}
     */
    private function longestPrefix(string $w): ?array
    {
        $best = null; $bestLen = 0;
        foreach ($this->prefixes as $surface => $entry) {
            $len = mb_strlen($surface);
            if ($len <= $bestLen || $len > mb_strlen($w) - 1) continue;
            if (str_starts_with($w, $surface)) { $best = ['surface' => $surface, 'entry' => $entry]; $bestLen = $len; }
        }
        return $best;
    }

    /**
     * Самый длинный словообразующий суффикс в конце текста и остаток без него. Пустой остаток не берётся.
     * @return array{0: ?array{surface: string, entry: array{affix: string, meaning: string, model: string}}, 1: string}
     */
    private function splitSuffix(string $text): array
    {
        $best = null; $bestLen = 0;
        foreach ($this->suffixes as $surface => $entry) {
            $len = mb_strlen($surface);
            if ($len <= $bestLen || $len >= mb_strlen($text)) continue;
            if (str_ends_with($text, $surface)) { $best = ['surface' => $surface, 'entry' => $entry]; $bestLen = $len; }
        }
        if ($best === null) return [null, $text];
        return [$best, mb_substr($text, 0, mb_strlen($text) - $bestLen)];
    }

    /** Самый длинный известный корень, встречающийся в основе (предпочтение — корню у начала). */
    private function rootIn(string $body): ?array
    {
        $best = null; $bestLen = 0; $bestAt = PHP_INT_MAX;
        foreach ($this->roots as $surface => $meaning) {
            $len = mb_strlen($surface);
            $at = mb_strpos($body, $surface);
            if ($at === false) continue;
            if ($len > $bestLen || ($len === $bestLen && $at < $bestAt)) { $best = ['surface' => $surface, 'meaning' => $meaning, 'at' => $at]; $bestLen = $len; $bestAt = $at; }
        }
        return $best;
    }

    /** Основа морфемы без дефисов: «пере-» → «пере», «-ость» → «ость». */
    private function surface(string $affix): string
    {
        return trim($affix, '-');
    }
}
