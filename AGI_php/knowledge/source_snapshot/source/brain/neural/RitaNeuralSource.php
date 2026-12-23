<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaMemory.php';

/**
 * Поставщик гипотез нейросетевого слоя (Rita/docs/61-HANDOFF-D295.md, раздел 8): по назначению и запросу — список
 * [{value, confidence}]. Поставщик только предлагает: проверяет ядро (RitaNeuralCheck), выбирает ход — цикл мышления.
 */
interface RitaNeuralSource
{
    /** Имя в rita_order neural.provider. */
    public function id(): string;

    /** Версия модели или данных: входит в ключ журнала-кэша, новая версия — новые ответы. */
    public function version(): string;

    /** @return list<array{value:string, confidence:float}> */
    public function propose(string $purpose, array $request, int $budgetMs): array;
}

/**
 * Память кодов (свои обученные части, быстро и локально): реплики, понятые раньше, лежат кодами в rita_intent_log.
 * Похожесть — доля общих значений осей act, obj, q; намерение ближайших соседей — гипотеза с их похожестью.
 */
final class RitaNeuralMemory implements RitaNeuralSource
{
    public function __construct(private RitaMemory $mem) {}

    public function id(): string { return 'memory'; }

    public function version(): string { return 'intent_log:' . $this->mem->tableGen('rita_intent_log'); }

    public function propose(string $purpose, array $request, int $budgetMs): array
    {
        if ($purpose !== 'intent') return [];
        $mine = self::values((array)($request['code'] ?? []));
        if ($mine === []) return [];
        $min = (float)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'neural.trust' AND version = 1 AND key_name = 'min_similar'") ?? 0.5);
        $best = [];
        foreach ($this->mem->rows("SELECT code, intent, seen FROM rita_intent_log WHERE domain = ? AND intent <> ''", [(string)($request['domain'] ?? '')]) as $r) {
            $theirs = self::values((array)json_decode((string)$r['code'], true));
            if ($theirs === []) continue;
            $sim = count(array_intersect($mine, $theirs)) / count(array_unique([...$mine, ...$theirs]));
            if ($sim >= $min) $best[$r['intent']] = max($best[$r['intent']] ?? 0, $sim);
        }
        arsort($best);
        $out = [];
        foreach ($best as $intent => $sim) $out[] = ['value' => (string)$intent, 'confidence' => round($sim, 3)];
        return array_slice($out, 0, 3);
    }

    /** Значения осей кода без слов: ref:* — ссылка, не признак. */
    private static function values(array $code): array
    {
        $v = [];
        foreach (['act', 'obj', 'q'] as $ax) foreach ((array)($code[$ax] ?? []) as $x) $v[] = $ax . '|' . $x;
        return array_values(array_unique($v));
    }
}

/**
 * Своя речь (свободная формулировка, D-307r): варианты ответа строятся правилами речи Риты — данными rita_order
 * voice.rule ({from, to, w}: образец, замена, вес). Внешней модели нет: варианты — перестановки и связки её же фразы,
 * понятия и числа те же; что сказано то же самое, ещё раз проверяет ядро (RitaNeuralCheck::phrase).
 * Сначала — все подходящие правила вместе (живее: вес лучшего правила с надбавкой), затем по одному — со своим весом.
 * Вес учится на опыте: правило, чьи варианты ядро отвергает, теряет вес и замолкает (D-310r).
 */
final class RitaNeuralVoice implements RitaNeuralSource
{
    public function __construct(private RitaMemory $mem) {}

    public function id(): string { return 'voice'; }

    /** Версия — правила и их выученные веса: сменился опыт — новые ответы (журнал-кэш не держит старые). */
    public function version(): string { return 'voice.rule:' . substr(md5(json_encode($this->rules())), 0, 8); }

    public function propose(string $purpose, array $request, int $budgetMs): array
    {
        $draft = (string)($request['draft'] ?? '');
        if ($purpose !== 'phrase' || $draft === '') return [];
        $one = []; $all = $draft; $ws = []; $ids = [];
        foreach ($this->rules() as $r) {
            if ($r['w'] < $r['mute']) continue; // ядро слишком часто отвергало — правило молчит
            $v = @preg_replace('/' . $r['from'] . '/u', $r['to'], $draft);
            if (!is_string($v) || $v === $draft) continue;
            $one[] = ['value' => $v, 'confidence' => $r['w'], 'rules' => [$r['id']]];
            $all = (string)preg_replace('/' . $r['from'] . '/u', $r['to'], $all); $ws[] = $r['w']; $ids[] = $r['id'];
        }
        $out = count($ws) > 1 ? [['value' => $all, 'confidence' => min(1.0, max($ws) + 0.1), 'rules' => $ids]] : [];
        usort($one, fn($a, $b) => $b['confidence'] <=> $a['confidence']);
        return array_slice([...$out, ...$one], 0, 5);
    }

    /**
     * Правила с весом из опыта (D-310r): w = (принято + w0·k) / (предложено + k) — вес из данных w0 значит, пока опыта
     * мало (k — сила начального веса, voice.learn prior); опыт — rita_neural_trust с источником «voice#<правило>».
     * @return list<array{id:string, from:string, to:string, w:float, w0:float, mute:float}>
     */
    private function rules(): array
    {
        $learn = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'voice.learn' AND version = 1"), 'dir', 'key_name');
        $k = (float)($learn['prior'] ?? 5); $mute = (float)($learn['mute'] ?? 0.2);
        $seen = [];
        foreach ($this->mem->rows("SELECT source, proposed, accepted FROM rita_neural_trust WHERE purpose = 'phrase' AND source LIKE 'voice#%'") as $r)
            $seen[substr((string)$r['source'], 6)] = [(int)$r['proposed'], (int)$r['accepted']];
        $out = [];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'voice.rule' AND version = 1 ORDER BY n") as $r) {
            $j = json_decode((string)$r['dir'], true);
            if (!is_array($j) || !is_string($j['from'] ?? null) || !is_string($j['to'] ?? null)) continue;
            $w0 = (float)($j['w'] ?? 0.5); [$p, $a] = $seen[$r['key_name']] ?? [0, 0];
            $out[] = ['id' => (string)$r['key_name'], 'from' => $j['from'], 'to' => $j['to'], 'w' => round(($a + $w0 * $k) / ($p + $k), 3), 'w0' => $w0, 'mute' => $mute];
        }
        return $out;
    }
}
