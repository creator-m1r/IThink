<?php
declare(strict_types=1);

/**
 * САПР-смысл реплики (поверх RitaNormalize): из нормализованного текста вытащить
 * инженерные операции, геометрические признаки и стандарты.
 *
 * Код — только сопоставление известных маркеров; сами слова приходят уже
 * после rita_typo_map (филлет→скругление, чамфер→фаска, экструд→выдавливание…).
 * Нет маркера — честный пустой список, без догадок.
 *
 * Контракт: rita-cad-sense/1
 */
final class RitaCadSense
{
    /** @var array<string, array{kind:string, id:string, conf:float}> lemma → запись */
    private array $ops = [];
    /** @var array<string, array{kind:string, id:string, conf:float}> */
    private array $feats = [];
    /** @var array<string, array{kind:string, id:string, conf:float}> */
    private array $stds = [];

    public function __construct(?RitaMemory $mem = null)
    {
        // Встроенный минимальный набор: работает без таблицы; таблица расширяет.
        $this->seedBuiltin();
        if ($mem === null) return;
        try {
            $rows = $mem->rows(
                "SELECT id, kind, lemma, confidence FROM rita_cad_marker WHERE status = 'verified'"
            );
        } catch (Throwable) {
            return;
        }
        foreach ($rows as $r) {
            $lemma = mb_strtolower(trim((string)$r['lemma']));
            if ($lemma === '') continue;
            $row = [
                'kind' => (string)$r['kind'],
                'id'   => (string)$r['id'],
                'conf' => (float)$r['confidence'],
            ];
            match ($row['kind']) {
                'op'    => $this->ops[$lemma] = $row,
                'feat'  => $this->feats[$lemma] = $row,
                'std'   => $this->stds[$lemma] = $row,
                default => null,
            };
        }
    }

    /**
     * Разбор текста → { schema, text, ops, features, standards, domain, confidence }.
     * domain = cad | mixed | none.
     */
    public function sense(string $text): array
    {
        $raw = trim($text);
        if ($raw === '') {
            return $this->empty($raw);
        }

        $tokens = $this->tokens($raw);
        $ops = [];
        $feats = [];
        $stds = [];
        $hits = 0;
        $confSum = 0.0;

        foreach ($tokens as $t) {
            if (isset($this->ops[$t])) {
                $ops[] = $this->hit($this->ops[$t], $t);
                $hits++;
                $confSum += $this->ops[$t]['conf'];
            }
            if (isset($this->feats[$t])) {
                $feats[] = $this->hit($this->feats[$t], $t);
                $hits++;
                $confSum += $this->feats[$t]['conf'];
            }
            if (isset($this->stds[$t])) {
                $stds[] = $this->hit($this->stds[$t], $t);
                $hits++;
                $confSum += $this->stds[$t]['conf'];
            }
        }

        // Фразы из двух слов: «снять фаску», «сделать скругление».
        $low = mb_strtolower($raw);
        foreach ([
            'снять фаску' => ['op', 'op.chamfer', 0.9],
            'снять скругление' => ['op', 'op.fillet', 0.85],
            'сделать фаску' => ['op', 'op.chamfer', 0.88],
            'сделать скругление' => ['op', 'op.fillet', 0.88],
            'выдавить бобышку' => ['op', 'op.extrude_boss', 0.85],
            'вырезать карман' => ['op', 'op.cut_pocket', 0.85],
            'наложить ограничение' => ['op', 'op.constrain', 0.8],
            'прибить к плоскости' => ['op', 'op.constrain_coincident', 0.8],
            'завалить кромку' => ['op', 'op.chamfer', 0.82],
        ] as $phrase => $meta) {
            if (mb_strpos($low, $phrase) !== false) {
                $ops[] = ['id' => $meta[1], 'kind' => $meta[0], 'lemma' => $phrase, 'confidence' => $meta[2]];
                $hits++;
                $confSum += $meta[2];
            }
        }

        $ops = $this->uniqueById($ops);
        $feats = $this->uniqueById($feats);
        $stds = $this->uniqueById($stds);

        $domain = 'none';
        if ($ops || $feats || $stds) {
            $domain = (count($ops) + count($feats) + count($stds) >= 2) ? 'cad' : 'mixed';
        }

        return [
            'schema'     => 'rita-cad-sense/1',
            'text'       => $raw,
            'ops'        => $ops,
            'features'   => $feats,
            'standards'  => $stds,
            'domain'     => $domain,
            'confidence' => $hits > 0 ? round($confSum / $hits, 3) : 0.0,
        ];
    }

    private function seedBuiltin(): void
    {
        $ops = [
            'скругление' => 'op.fillet', 'фаска' => 'op.chamfer',
            'выдавливание' => 'op.extrude', 'вырезание' => 'op.cut',
            'вращение' => 'op.revolve', 'оболочка' => 'op.shell',
            'массив' => 'op.pattern', 'зеркало' => 'op.mirror',
            'ограничение' => 'op.constrain', 'сопряжение' => 'op.mate',
            'эскиз' => 'op.sketch', 'бобышка' => 'op.boss',
            'карман' => 'op.pocket', 'ребро' => 'op.rib',
            'уклон' => 'op.draft', 'сечение' => 'op.section',
            'развёртка' => 'op.unfold', 'сварка' => 'op.weld',
        ];
        foreach ($ops as $lemma => $id) {
            $this->ops[$lemma] = ['kind' => 'op', 'id' => $id, 'conf' => 0.85];
        }

        $feats = [
            'кромка' => 'feat.edge', 'грань' => 'feat.face', 'тело' => 'feat.body',
            'поверхность' => 'feat.surface', 'ребро' => 'feat.edge',
            'отверстие' => 'feat.hole', 'паз' => 'feat.slot',
            'ось' => 'feat.axis', 'плоскость' => 'feat.plane',
            'точка' => 'feat.point', 'контур' => 'feat.contour',
            'профиль' => 'feat.profile', 'секция' => 'feat.section',
        ];
        foreach ($feats as $lemma => $id) {
            $this->feats[$lemma] = ['kind' => 'feat', 'id' => $id, 'conf' => 0.8];
        }

        $stds = [
            'ескд' => 'std.eskd', 'гост' => 'std.gost', 'гдт' => 'std.gdt',
            'iso' => 'std.iso', 'din' => 'std.din', 'ansi' => 'std.ansi',
            'step' => 'std.step', 'iges' => 'std.iges', 'stl' => 'std.stl',
            'dxf' => 'std.dxf', 'dwg' => 'std.dwg',
        ];
        foreach ($stds as $lemma => $id) {
            $this->stds[$lemma] = ['kind' => 'std', 'id' => $id, 'conf' => 0.9];
        }
    }

    /** @return list<string> */
    private function tokens(string $text): array
    {
        if (preg_match_all('/[\p{L}\p{N}]+/u', mb_strtolower($text), $m) === false) {
            return [];
        }
        return $m[0];
    }

    /** @param array{kind:string,id:string,conf:float} $row */
    private function hit(array $row, string $lemma): array
    {
        return [
            'id'         => $row['id'],
            'kind'       => $row['kind'],
            'lemma'      => $lemma,
            'confidence' => $row['conf'],
        ];
    }

    /** @param list<array<string,mixed>> $items */
    private function uniqueById(array $items): array
    {
        $seen = [];
        $out = [];
        foreach ($items as $it) {
            $id = (string)$it['id'];
            if (isset($seen[$id])) continue;
            $seen[$id] = true;
            $out[] = $it;
        }
        return $out;
    }

    private function empty(string $raw): array
    {
        return [
            'schema'     => 'rita-cad-sense/1',
            'text'       => $raw,
            'ops'        => [],
            'features'   => [],
            'standards'  => [],
            'domain'     => 'none',
            'confidence' => 0.0,
        ];
    }
}
