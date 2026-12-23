<?php
declare(strict_types=1);

/** Разрешённые параметры разбора и обучения; остальные строки БД не раскрываются. */
final class RitaSettings
{
    private const RANGES = [
        'anchor_merge' => ['integer', 0, 100], 'top_k' => ['integer', 1, 100], 'learn_epochs' => ['integer', 1, 1000],
        'cue_before_1' => ['number', 0, 100], 'cue_before_2' => ['number', 0, 100],
        'cue_before_3' => ['number', 0, 100], 'cue_before_4' => ['number', 0, 100],
        'cue_after_1' => ['number', 0, 100], 'cue_after_2' => ['number', 0, 100],
        'cnt_after_1' => ['number', 0, 100], 'cnt_after_2' => ['number', 0, 100], 'cnt_before' => ['number', 0, 100],
        'count_before' => ['number', 0, 100], 'self_kind' => ['number', 0, 100], 'order_fit' => ['number', 0, 100],
        'span_cross' => ['number', 0, 100], 'complete_bonus' => ['number', 0, 100], 'missing_penalty' => ['number', 0, 100],
        'shaft_single_step' => ['number', 0, 100], 'min_score' => ['number', 0, 100],
        'confident_margin' => ['number', 0, 100], 'word_feature' => ['number', 0, 100], 'learn_rate' => ['number', 0, 10],
    ];

    public function __construct(private PDO $pdo) {}

    public function all(): array
    {
        $rows = $this->pdo->query('SELECT p.k, p.v, p.note_ru, o.v AS override_v, o.revision, o.actor, o.updated_at FROM rita_param p LEFT JOIN rita_param_override o ON p.k = o.k ORDER BY p.k')->fetchAll(PDO::FETCH_ASSOC);
        $items = [];
        foreach ($rows as $r) {
            if (!isset(self::RANGES[$r['k']])) continue;
            [$type, $min, $max] = self::RANGES[$r['k']];
            $revision = (int)($r['revision'] ?? 0);
            $items[] = ['key' => $r['k'], 'value' => ($r['override_v'] ?? $r['v']) + 0, 'type' => $type,
                'min' => $min, 'max' => $max, 'description' => $r['note_ru'],
                'source' => $revision ? 'admin' : 'rita_param', 'revision' => $revision,
                'actor' => $r['actor'], 'updatedAt' => $r['updated_at']];
        }
        return $items;
    }

    public function save(array $in, string $actor): array
    {
        $key = $in['key'] ?? null; $value = $in['value'] ?? null; $rev = $in['revision'] ?? null;
        if (!is_string($key) || !isset(self::RANGES[$key]) || !is_int($rev) || $rev < 0 || (!is_int($value) && !is_float($value)) || !is_finite((float)$value)) {
            throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите зарегистрированный ключ, числовое значение и ревизию.');
        }
        [$type, $min, $max] = self::RANGES[$key];
        if ($value < $min || $value > $max || ($type === 'integer' && floor($value) !== (float)$value)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Значение вне допустимого диапазона или неверного типа.');
        $exists = $this->pdo->prepare('SELECT k FROM rita_param WHERE k = :k');
        $exists->execute(['k' => $key]);
        if (!$exists->fetchColumn()) throw new MirProblem(404, 'NOT_FOUND', 'Параметр отсутствует в базе знаний.');
        $args = ['k' => $key, 'v' => $value, 'actor' => $actor, 'at' => gmdate('c')];
        if ($rev === 0) {
            try {
                $this->pdo->prepare('INSERT INTO rita_param_override (k, v, revision, actor, updated_at) VALUES (:k, :v, 1, :actor, :at)')->execute($args);
            } catch (PDOException $e) {
                if (!in_array((string)$e->getCode(), ['23000', '23505', '19'], true)) throw $e;
                throw new MirProblem(409, 'CONFLICT', 'Ревизия настройки изменилась.');
            }
        } else {
            $args['revision'] = $rev;
            $s = $this->pdo->prepare('UPDATE rita_param_override SET v = :v, revision = revision + 1, actor = :actor, updated_at = :at WHERE k = :k AND revision = :revision');
            $s->execute($args);
            if ($s->rowCount() !== 1) throw new MirProblem(409, 'CONFLICT', 'Ревизия настройки изменилась.');
        }
        foreach ($this->all() as $item) if ($item['key'] === $key) return $item;
        throw new MirProblem(404, 'NOT_FOUND', 'Параметр отсутствует.');
    }
}
