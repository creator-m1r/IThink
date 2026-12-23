<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaLearned.php';

/**
 * Самоизученное (Rita/docs/25-READING.md, раздел 5): знания, которые Рита записала себе сама — из книг, уроков и
 * разговоров. Каждая запись лежит в своей таблице живой памяти с меткой: статус (given — со слов собеседника, self —
 * вычитано самой) и источник (book:<книга>:<предложение>, dialog:<сессия>:<реплика>). Рита пользуется ими сразу, а
 * человек и руководитель видят, что это, где оно в картине мира и откуда, и могут утвердить или извлечь:
 *
 *   rel:<subj>|<rel>|<obj>  — связь (род, часть, свойство);   утвердить — status confirmed; извлечь — удалить строку;
 *   concept:<id>            — новое понятие;                    утвердить — status confirmed; извлечь — с его связями;
 *   told:<concept>|<n>      — рассказ при понятии (цитата);      утвердить — метка approved: в источнике; извлечь — удалить строку.
 *
 * Утвердить — значит перенести в постоянную память (П-246): это право только супервизора (RitaLearned::SUPERVISORS).
 * Учитель-модель и автоматика только предлагают: строка остаётся во временной памяти, в журнале — отметка propose (L-148).
 * Журнал rita_self_mark — единый журнал переноса: кто, когда, откуда (что было) и почему.
 */
final class RitaSelf
{
    /** Метка источника рассказа, перенесённого супервизором: у rita_essence нет статуса (RitaSync отбирает по ней). */
    public const MOVED = 'approved:';

    public function __construct(private RitaMemory $mem, private RitaWorld $world) {}

    /** Откуда знание: книга, урок лаборатории или разговор. */
    public static function origin(string $source): string
    {
        if (str_starts_with($source, self::MOVED)) $source = substr($source, strlen(self::MOVED));
        return match (true) {
            str_starts_with($source, 'self:book:'), str_starts_with($source, 'book:') => 'книга',
            str_starts_with($source, 'dialog:lab') => 'урок',
            str_starts_with($source, 'alice:') => 'Алиса',
            default => 'разговор',
        };
    }

    /** Самоизученное. → [{ id, kind, what, where, origin, source, quote, status }] */
    public function list(): array
    {
        $marks = [];
        $flags = [];
        foreach ($this->mem->rows('SELECT item, action, what FROM rita_self_mark ORDER BY at') as $m) {
            if ($m['action'] === 'flag') { $flags[$m['item']] = (string)$m['what']; continue; }   // замечание экзамена — не решение
            $marks[$m['item']] = $m['action'];
            unset($flags[$m['item']]);
        }
        $out = [];
        foreach ($this->mem->rows("SELECT * FROM rita_concept WHERE status IN ('given', 'self', 'confirmed') AND source NOT LIKE 'world:%' AND source <> 'kb' ORDER BY id") as $c) {
            $id = "concept:{$c['id']}";
            $dom = (string)($this->mem->value("SELECT domain FROM rita_domain_member WHERE concept = ? ORDER BY domain LIMIT 1", [$c['id']]) ?? '');
            $out[] = ['id' => $id, 'kind' => 'понятие', 'what' => trim($c['mods'] . ' ' . $c['head']), 'where' => $this->where($c['id']) . ($dom !== '' ? " · область {$dom}" : ''),
                'origin' => self::origin($c['source']), 'source' => $c['source'], 'quote' => $this->quote($c['source']), 'status' => $c['status'] === 'confirmed' ? 'approved' : 'self'];
        }
        foreach ($this->mem->rows("SELECT * FROM rita_relation WHERE status IN ('given', 'self', 'confirmed') AND source NOT LIKE 'world:%' AND source <> 'kb' ORDER BY subj, rel, obj") as $r) {
            $out[] = ['id' => "rel:{$r['subj']}|{$r['rel']}|{$r['obj']}", 'kind' => 'связь', 'what' => $this->name($r['subj']) . ' — ' . $r['rel'] . ' — ' . $this->name($r['obj']),
                'where' => $this->where($r['subj']), 'origin' => self::origin($r['source']), 'source' => $r['source'], 'quote' => $this->quote($r['source']),
                'status' => $r['status'] === 'confirmed' ? 'approved' : 'self'];
        }
        foreach ($this->mem->rows("SELECT * FROM rita_essence WHERE kind = 'told' OR (kind IN ('essential', 'step') AND (source LIKE 'self:%' OR source LIKE 'dialog:%')) ORDER BY concept, n") as $e) {
            $id = "told:{$e['concept']}|{$e['n']}";
            $out[] = ['id' => $id, 'kind' => 'рассказ', 'what' => (string)$e['note_ru'], 'where' => $this->where($e['concept']),
                'origin' => self::origin($e['source']), 'source' => $e['source'], 'quote' => (string)$e['note_ru'], 'status' => ($marks[$id] ?? '') === 'approve' ? 'approved' : 'self'];
        }
        // Замечания экзамена (alice-exam.mjs): непроверенное с замечанием — «на проверку» с причиной.
        foreach ($out as &$r) if ($r['status'] === 'self' && isset($flags[$r['id']])) { $r['status'] = 'flagged'; $r['flag'] = $flags[$r['id']]; }
        unset($r);
        return $out;
    }

    /** Замечание экзамена к записи: видно человеку, решения не принимает. */
    public function flag(string $item, string $reason, string $by): void
    {
        $this->mark($item, 'flag', $by, mb_substr($reason, 0, 300));
    }

    /**
     * Утвердить — перенести в постоянную память. Не супервизор только предлагает: статус не меняется, в журнале — propose.
     * Связь переносится вместе с понятиями на её концах: иначе на другой машине она вела бы в пустоту.
     * → true, если перенесено
     */
    public function approve(string $item, string $by, string $why = ''): bool
    {
        [$kind, $key] = explode(':', $item, 2) + [1 => ''];
        $was = $this->find($item);
        if (!RitaLearned::supervisor($by)) {
            if ($was !== null) $this->mark($item, 'propose', $by, $why !== '' ? mb_substr($why, 0, 300) : null);
            return false;
        }
        $moved = (string)($was['source'] ?? '');
        if (!str_starts_with($moved, self::MOVED)) $moved = self::MOVED . $moved;
        $n = match ($kind) {
            // Базовые знания (kb) не переписываются: утверждение — только для выученного (ревизия видит и базовые строки).
            'rel' => RitaLearned::of($this->mem, 'human')->write("UPDATE rita_relation SET status = 'confirmed' WHERE subj = ? AND rel = ? AND obj = ? AND status <> 'kb'", explode('|', $key, 3)),
            'concept' => RitaLearned::of($this->mem, 'human')->write("UPDATE rita_concept SET status = 'confirmed' WHERE id = ? AND status <> 'kb'", [$key]),
            'told' => RitaLearned::of($this->mem, 'human')->write("UPDATE rita_essence SET source = ? WHERE concept = ? AND n = ? AND source <> 'kb'", [$moved, ...explode('|', $key, 2)]),
            default => 0,
        };
        if ($n === 0) return false;
        $this->mark($item, 'approve', $by, json_encode(['why' => $why, 'was' => $was], JSON_UNESCAPED_UNICODE));
        if ($kind === 'rel') foreach ([$was['subj'], $was['obj']] as $end)
            if ($this->mem->value("SELECT 1 FROM rita_concept WHERE id = ? AND status NOT IN ('kb', 'confirmed')", [$end])) $this->approve("concept:{$end}", $by, $why);
        $this->mem->touch();
        return true;
    }

    /** Извлечь — убрать из памяти Риты (понятие — вместе с его связями). → true, если запись найдена */
    public function remove(string $item, string $by): bool
    {
        [$kind, $key] = explode(':', $item, 2) + [1 => ''];
        $what = json_encode($this->find($item), JSON_UNESCAPED_UNICODE);
        $n = match ($kind) {
            'rel' => RitaLearned::of($this->mem, 'human')->write("DELETE FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ? AND status <> 'kb'", explode('|', $key, 3)),
            'concept' => RitaLearned::of($this->mem, 'human')->write("DELETE FROM rita_concept WHERE id = ? AND status <> 'kb'", [$key])
                + RitaLearned::of($this->mem, 'human')->write("DELETE FROM rita_relation WHERE (subj = ? OR obj = ?) AND status <> 'kb'", [$key, $key])
                + RitaLearned::of($this->mem, 'human')->write("DELETE FROM rita_domain_member WHERE concept = ? AND source <> 'kb'", [$key])
                + RitaLearned::of($this->mem, 'human')->write("DELETE FROM rita_essence WHERE concept = ? AND kind = 'told' AND source <> 'kb'", [$key]),
            'told' => RitaLearned::of($this->mem, 'human')->write("DELETE FROM rita_essence WHERE concept = ? AND n = ? AND source <> 'kb' AND source NOT LIKE 'world:%'", explode('|', $key, 2)),
            default => 0,
        };
        if ($n > 0) { $this->mark($item, 'remove', $by, $what); $this->mem->touch(); }
        return $n > 0;
    }

    /** Одна запись для журнала — прямым запросом (весь список — тысячи записей и сотни мегабайт). */
    private function find(string $item): ?array
    {
        [$kind, $key] = explode(':', $item, 2) + [1 => ''];
        $row = match ($kind) {
            'rel' => $this->mem->rows('SELECT * FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', explode('|', $key, 3) + [1 => '', 2 => ''])[0] ?? null,
            'concept' => $this->mem->rows('SELECT * FROM rita_concept WHERE id = ?', [$key])[0] ?? null,
            'told' => $this->mem->rows("SELECT * FROM rita_essence WHERE concept = ? AND n = ? AND source <> 'kb' AND source NOT LIKE 'world:%'", explode('|', $key, 2) + [1 => 0])[0] ?? null,
            default => null,
        };
        return $row === null ? null : ['id' => $item] + $row;
    }

    private function mark(string $item, string $action, string $by, ?string $what = null): void
    {
        $this->mem->exec('INSERT INTO rita_self_mark (item, action, by_whom, what, at) VALUES (?, ?, ?, ?, ?)', [$item, $action, $by, $what, gmdate('Y-m-d H:i:s')]);
    }

    /** Где в картине мира: цепочка родов вверх («кошка ← млекопитающее ← животное»). */
    private function where(string $id): string
    {
        $path = [$this->name($id)]; $seen = [$id => true];
        for ($i = 0, $x = $id; $i < 5 && ($g = $this->world->genus($x)) !== null && !isset($seen[$g]); $i++, $x = $g) {
            $seen[$g] = true; $path[] = $this->name($g);
        }
        return implode(' ← ', $path);
    }

    private ?RitaSpeak $speak = null;

    /** Имя понятия в именительном с согласованием («небесное тело»). */
    private function name(string $id): string
    {
        $c = $this->world->concept($id);
        if ($c === null) return $id;
        if ($c['mods'] === '') return (string)$c['head'];
        if ($this->speak === null) {
            $t = new RitaTrace(); $b = new RitaBranch($this->mem, $t); $b->setIsa(fn($x, $y) => $this->world->isa($x, $y));
            $this->speak = new RitaSpeak(new RitaWord($this->mem), $this->world, $b, $this->mem, $t);
        }
        try { return $this->speak->phrase($id, 'nom'); } catch (Throwable) { return trim($c['mods'] . ' ' . $c['head']); }
    }

    /** Цитата из книги — предложение, из которого вычитано. */
    private function quote(string $source): string
    {
        if (!preg_match('/^(?:self:)?book:(.+):(\d+)$/', $source, $m)) return '';
        return (string)($this->mem->value('SELECT text FROM rita_reading_sentence WHERE book = ? AND n = ?', [$m[1], (int)$m[2]]) ?? '');
    }
}
