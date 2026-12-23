<?php
declare(strict_types=1);

/**
 * Среда вопроса (L-298m, D-477m): из уточнения реплики («циклон в промышленности», «пласт в геологии») определяется
 * среда — области картины мира (rita_domain), к которым относится слово уточнения. Среда понятия — области, в которых
 * понятие состоит (rita_domain_member). Среды не пересекаются (ни одна область не вложена в другую: производство и
 * география) — значит, речь о другом значении слова, и знание понятия из чужой среды отвечать не должно: «циклон» из
 * географии — атмосферный вихрь, а в промышленности — пылеуловитель.
 *
 * Слово уточнения → области: понятие с этим словом без признаков — его области; область, чьё понятие названо этим
 * словом, — сама область, а если понятие области с признаком («пищевая промышленность»), то область-родитель (вся
 * «промышленность»). Предлоги уточнения — данные research.seek.context_preps; в PHP только порядок разбора.
 */
final class RitaThinkMedium
{
    /** Пути областей: id → path ('technology/food'), родитель, понятие области. */
    private ?array $domains = null;

    public function __construct(private RitaMemory $mem, private RitaWord $word) {}

    /**
     * Уточнения реплики: предлог из списка и следующее существительное, кроме самого предмета.
     * → [['lemma' => …, 'word' => словоформа, 'domains' => [id области…]]] — только те, у кого среда нашлась.
     */
    public function contexts(string $raw, array $preps, string $subjectLemma): array
    {
        preg_match_all('/[\p{L}]+(?:-[\p{L}]+)*/u', mb_strtolower($raw), $m);
        $tok = $m[0];
        $out = [];
        for ($i = 0; $i + 1 < count($tok); $i++) {
            if (!in_array($tok[$i], $preps, true)) continue;
            $w = $tok[$i + 1];
            $lemma = null;
            foreach ($this->word->analyze($w) as $a) if ((string)($a['pos'] ?? '') === 'NOUN') { $lemma = (string)$a['lemma']; break; }
            if ($lemma === null || $lemma === $subjectLemma) continue;
            $doms = $this->lemmaDomains($lemma);
            if ($doms !== []) $out[] = ['lemma' => $lemma, 'word' => $w, 'phrase' => $tok[$i] . ' ' . $w, 'domains' => $doms];
        }
        return $out;
    }

    /**
     * Признак при предмете, которого у понятия нет (L-304m): «вечный двигатель», а понятие — «двигатель» без признака,
     * и понятия «вечный двигатель» в картине мира нет. → «вечный двигатель» (как в реплике) или null.
     */
    public function modifierMismatch(string $raw, string $concept): ?string
    {
        $row = $this->mem->rows('SELECT head, mods FROM rita_concept WHERE id = ?', [$concept])[0] ?? null;
        if ($row === null) return null;
        $head = (string)$row['head'];
        preg_match_all('/[\p{L}]+(?:-[\p{L}]+)*/u', mb_strtolower($raw), $m);
        $tok = $m[0];
        for ($i = 1; $i < count($tok); $i++) {
            $isHead = false;
            foreach ($this->word->analyze($tok[$i]) as $a) if ((string)($a['lemma'] ?? '') === $head) { $isHead = true; break; }
            if (!$isHead) continue;
            $adj = null;
            foreach ($this->word->analyze($tok[$i - 1]) as $a) if ((string)($a['pos'] ?? '') === 'ADJ') { $adj = (string)$a['lemma']; break; }
            if ($adj === null || str_contains(' ' . (string)$row['mods'] . ' ', ' ' . $adj . ' ')) return null;
            if ((int)$this->mem->value('SELECT COUNT(*) FROM rita_concept WHERE head = ? AND mods LIKE ?', [$head, '%' . $adj . '%']) > 0) return null;
            return $tok[$i - 1] . ' ' . $tok[$i];
        }
        return null;
    }

    /**
     * Контекстная область текста (D-483m): существительные реплики → их области (понятие слова, понятие области);
     * области считаются по голосам, побеждает самая частая, при равенстве — более узкая (длиннее путь).
     * → список id областей по убыванию веса (пусто — область не определена).
     */
    public function textDomains(string $raw): array
    {
        preg_match_all('/[\p{L}]+(?:-[\p{L}]+)*/u', mb_strtolower($raw), $m);
        $votes = [];
        foreach ($m[0] as $w) {
            if (mb_strlen($w) < 3) continue;
            $lemma = null;
            foreach ($this->word->analyze($w) as $a) if ((string)($a['pos'] ?? '') === 'NOUN') { $lemma = (string)$a['lemma']; break; }
            if ($lemma === null) continue;
            foreach ($this->lemmaDomains($lemma) as $d) $votes[$d] = ($votes[$d] ?? 0) + 1;
        }
        uksort($votes, fn($a, $b) => ($votes[$b] <=> $votes[$a]) ?: (strlen($this->path($b)) <=> strlen($this->path($a))));
        return array_keys($votes);
    }

    /** Путь области ('technology/food') — для маршрутов по ветке картины мира. */
    public function domainPath(string $domain): string { return $this->path($domain); }

    /** Области понятия картины мира (членство). */
    public function conceptDomains(string $concept): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT domain FROM rita_domain_member WHERE concept = ?', [$concept]) as $r) $out[(string)$r['domain']] = true;
        return array_keys($out);
    }

    /**
     * Самые узкие области набора (D-672m): область, под которой в том же наборе лежит другая, убирается — «литература»
     * состоит и в «культуре», и в «культура/литература»; общая «культура» иначе делала музыку и литературу одной средой.
     */
    public function narrow(array $ids): array
    {
        $out = [];
        foreach ($ids as $x) {
            $px = $this->path((string)$x);
            $under = false;
            foreach ($ids as $y) { $py = $this->path((string)$y); if ($px !== '' && $py !== $px && str_starts_with($py . '/', $px . '/')) { $under = true; break; } }
            if (!$under) $out[] = (string)$x;
        }
        return array_values(array_unique($out));
    }

    /** Среды пересекаются: какая-то область одной вложена в область другой (или совпадает). */
    public function overlap(array $a, array $b): bool
    {
        foreach ($a as $x) foreach ($b as $y) {
            $px = $this->path($x); $py = $this->path($y);
            if ($px === '' || $py === '') continue;
            if ($px === $py || str_starts_with($px . '/', $py . '/') || str_starts_with($py . '/', $px . '/')) return true;
        }
        return false;
    }

    /** Имя области словом (лемма понятия области) — для речи. */
    public function domainName(string $domain): string
    {
        $d = $this->all()[$domain] ?? null;
        if ($d === null || $d['concept'] === '') return '';
        return $this->conceptName($d['concept']);
    }

    /** Имя понятия словом: признаки и голова из картины мира. */
    public function conceptName(string $concept): string
    {
        $row = $this->mem->rows('SELECT head, mods FROM rita_concept WHERE id = ?', [$concept])[0] ?? null;
        if ($row === null) return $this->word->lemmaOf($concept) ?? '';
        return trim((string)$row['mods'] . ' ' . (string)$row['head']);
    }

    /** Род понятия (первое is_a) — id понятия-рода или null. */
    public function genusOf(string $concept): ?string
    {
        $r = $this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'is_a' ORDER BY n LIMIT 1", [$concept])[0] ?? null;
        return $r === null ? null : (string)$r['obj'];
    }

    /** Понятие области (id) или null. */
    public function domainConcept(string $domain): ?string
    {
        $c = (string)($this->all()[$domain]['concept'] ?? '');
        return $c === '' ? null : $c;
    }

    /** Слова среды для выбора страницы: слово уточнения и имена областей среды. */
    public function stems(array $contexts, int $stemLen): array
    {
        $out = [];
        $add = function (string $w) use (&$out, $stemLen): void {
            foreach (preg_split('/\s+/u', mb_strtolower(trim($w))) as $p) {
                if (mb_strlen($p) < 4) continue;
                $s = mb_strlen($p) > $stemLen + 1 ? mb_substr($p, 0, $stemLen) : $p;
                $out[$s] = true;
            }
        };
        foreach ($contexts as $c) {
            $add((string)$c['lemma']);
            foreach ((array)$c['domains'] as $d) $add((string)(preg_split('/\s+/u', $this->domainName((string)$d))[0] ?? ''));
        }
        return array_keys($out);
    }

    /** Слово → области: понятие без признаков — его области; понятие области — область или её родитель. */
    private function lemmaDomains(string $lemma): array
    {
        $out = [];
        // Внутри одного понятия — самые узкие области (D-672m: «литература» — не вся «культура»); между одноимёнными
        // понятиями — объединение («биология» и «биология охраны природы»).
        foreach ($this->mem->rows("SELECT id FROM rita_concept WHERE head = ? AND mods = ''", [$lemma]) as $c)
            foreach ($this->narrow($this->conceptDomains((string)$c['id'])) as $d) $out[$d] = true;
        foreach ($this->all() as $id => $d) {
            if ($d['concept'] === '') continue;
            $row = $this->mem->rows('SELECT head, mods FROM rita_concept WHERE id = ?', [$d['concept']])[0] ?? null;
            if ($row === null || (string)$row['head'] !== $lemma) continue;
            $target = trim((string)$row['mods']) === '' ? $id : ($d['parent'] !== '' ? $d['parent'] : $id);
            $out[$target] = true;
        }
        return array_keys($out);
    }

    private function path(string $domain): string { return (string)($this->all()[$domain]['path'] ?? ''); }

    private function all(): array
    {
        if ($this->domains === null) {
            $this->domains = [];
            foreach ($this->mem->rows('SELECT id, parent, path, concept FROM rita_domain') as $r)
                $this->domains[(string)$r['id']] = ['parent' => (string)($r['parent'] ?? ''), 'path' => (string)($r['path'] ?? ''), 'concept' => (string)($r['concept'] ?? '')];
        }
        return $this->domains;
    }
}
