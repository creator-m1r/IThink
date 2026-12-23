<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaBoard.php';

/**
 * Контракт двухфазного чтения реплики (Rita/ai-engineer/02-TZ-UNDERSTANDING-AND-DIALOGUE.md, раздел 1.1): каждый
 * входной шлюз и решатель объявляет, что понял в реплике, и выполняет действие отдельно. Первая фаза (propose) —
 * чистое чтение: ни записи в базу, ни памяти сеанса; вторая (execute) — вызывается арбитром только для победителя.
 *
 * Чтение возвращается данными, а не готовым ответом:
 *   gate                — имя шлюза (уникально в соревновании);
 *   act                 — намерение: ask | tell | command | design;
 *   explained_tokens    — номера слов разбора, которые шлюз объяснил (для счёта покрытия);
 *   covered_lemmas      — леммы объяснённых слов, если шлюзу удобнее назвать слова, а не их номера;
 *   unexplained_serious — леммы содержательных слов, оставшихся без объяснения;
 *   specificity         — точность предметной рамки, 0..1 (равный счёт решает в пользу точнее);
 *   spec                — вид точной рамки: formal | deduce | world (вес — данные rita_order);
 *   payload             — для второй фазы.
 * Необязательные поля: subject и sense (одно понятие — два смысла), self_citation (ссылка на слова текущей реплики).
 */
interface RitaReadingCandidate
{
    /**
     * Фаза 1 — чистое чтение реплики. null — шлюз не признал реплику своей.
     * @return array{gate:string, act:string, explained_tokens:list<int>, covered_lemmas?:list<string>,
     *               unexplained_serious:list<string>, specificity:float, payload:mixed}|null
     */
    public function propose(RitaBoard $board): ?array;

    /**
     * Фаза 2 — исполнить действие победившего чтения и собрать утверждения.
     * @return array<string, mixed>
     */
    public function execute(RitaBoard $board, mixed $payload): array;
}

/**
 * Чтение, знающее своё имя до пробы: нужно для данных rita_order (arbitrator.gate) — точность рамки и порядок
 * разрешения равного счёта известны до вызова propose, поэтому соревнование может остановиться, когда оставшиеся
 * шлюзы уже не могут обогнать найденное чтение.
 */
interface RitaReadingNamed
{
    public function gateName(): string;
}

/**
 * Обёртка входного шлюза в контракт чтения: готовое чтение и исполнение передаются замыканиями, поэтому старый шлюз
 * становится кандидатом без переписывания, а любые его побочные записи на пробе откатывает арбитр (SAVEPOINT).
 */
final class RitaReadingGate implements RitaReadingCandidate, RitaReadingNamed
{
    /**
     * @param \Closure(RitaBoard):(array<string, mixed>|null) $propose фаза 1 — чтение без побочных действий
     * @param \Closure(RitaBoard, mixed):array<string, mixed>  $execute фаза 2 — действие победившего чтения
     * @param string $name имя шлюза для данных arbitrator.gate (пусто — имя из самого чтения)
     */
    public function __construct(private \Closure $propose, private \Closure $execute, private string $name = '') {}

    public function gateName(): string { return $this->name; }

    public function propose(RitaBoard $board): ?array
    {
        $r = ($this->propose)($board);
        return is_array($r) ? $r : null;
    }

    public function execute(RitaBoard $board, mixed $payload): array
    {
        return ($this->execute)($board, $payload);
    }
}

/**
 * Расчёт покрытия содержательных токенов реплики (общая арифметика арбитра): какие слова шлюз объяснил, какие из
 * содержательных остались без объяснения и какова доля покрытия. Слова — из RitaFrame::content, порядок — здесь.
 */
final class RitaReadingCoverage
{
    /** Токены, объяснение которых обязательно: сущности картины мира и числа (content[serious]). */
    public static function serious(array $content): array
    {
        return array_values(array_filter($content, static fn($w) => !empty($w['serious'])));
    }

    /**
     * Номера содержательных слов, чьи леммы шлюз назвал объяснёнными (covered_lemmas): удобно, когда шлюз думает
     * словами, а не номерами разбора. Совпадение — по точной лемме, повтор леммы объясняет все её вхождения.
     */
    public static function explainLemmas(array $content, array $lemmas): array
    {
        $set = [];
        foreach ($lemmas as $l) $set[(string)$l] = true;
        $out = [];
        foreach (self::serious($content) as $w) if (isset($set[(string)$w['lemma']])) $out[] = (int)$w['i'];
        return $out;
    }

    /** Слить номера и леммы в один список объяснённых токенов. */
    public static function explained(array $content, array $tokens, array $lemmas = []): array
    {
        return array_values(array_unique(array_merge(array_map('intval', $tokens), self::explainLemmas($content, $lemmas))));
    }

    /** Леммы содержательных слов, которых нет среди объяснённых номеров. */
    public static function unexplained(array $content, array $explained): array
    {
        $set = array_flip(array_map('intval', $explained));
        $out = [];
        foreach (self::serious($content) as $w) if (!isset($set[(int)$w['i']])) $out[] = (string)$w['lemma'];
        return $out;
    }

    /** Доля объяснённых содержательных слов, 0..1; нет содержательных — 1.0 (спорить не о чем). */
    public static function ratio(array $content, array $explained): float
    {
        $serious = self::serious($content);
        if ($serious === []) return 1.0;
        $set = array_flip(array_map('intval', $explained));
        $hit = 0;
        foreach ($serious as $w) if (isset($set[(int)$w['i']])) $hit++;
        return $hit / count($serious);
    }
}
