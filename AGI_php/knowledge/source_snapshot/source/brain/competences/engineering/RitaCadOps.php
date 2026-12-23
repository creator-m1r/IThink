<?php
declare(strict_types=1);

/**
 * Логика САПР-операций (компетенция engineering): из rita-cad-sense/1 собрать
 * упорядоченный план шагов моделирования.
 *
 * Детерминированно: одни и те же ops/features → тот же план.
 * Нет данных — status=empty, без выдуманных шагов.
 *
 * Контракт: rita-cad-ops/1
 */
final class RitaCadOps
{
    /**
     * @param array<string, mixed> $sense результат RitaCadSense::sense()
     * @return array{schema:string,status:string,plan:list<array>,gaps:list<string>,domain:string}
     */
    public function plan(array $sense): array
    {
        $ops = $sense['ops'] ?? [];
        $feats = $sense['features'] ?? [];
        $stds = $sense['standards'] ?? [];
        $domain = (string)($sense['domain'] ?? 'none');

        if ($ops === [] && $feats === [] && $stds === []) {
            return [
                'schema' => 'rita-cad-ops/1',
                'status' => 'empty',
                'plan'   => [],
                'gaps'   => ['Нет распознанных САПР-операций или признаков.'],
                'domain' => $domain,
            ];
        }

        $plan = [];
        $gaps = [];
        $hasSketch = false;
        $hasBody = false;

        foreach ($ops as $op) {
            $id = (string)($op['id'] ?? '');
            $step = $this->stepFor($id, $op, $feats);
            if ($step === null) {
                $gaps[] = 'Неизвестная операция: ' . $id;
                continue;
            }
            if (($step['needs_sketch'] ?? false) && !$hasSketch) {
                $plan[] = [
                    'n'     => count($plan) + 1,
                    'op'    => 'op.sketch',
                    'title' => 'Эскиз',
                    'note'  => 'Предварительный контур для последующей операции.',
                    'inputs'=> ['plane' => 'front'],
                ];
                $hasSketch = true;
            }
            $step['n'] = count($plan) + 1;
            $plan[] = $step;
            if (in_array($id, ['op.extrude', 'op.extrude_boss', 'op.revolve', 'op.boss'], true)) {
                $hasBody = true;
            }
            if ($id === 'op.sketch') {
                $hasSketch = true;
            }
        }

        // Признаки без операции — подсказки о недостающем.
        foreach ($feats as $f) {
            $fid = (string)($f['id'] ?? '');
            if ($fid === 'feat.hole' && !$this->planHas($plan, 'op.cut') && !$this->planHas($plan, 'op.hole')) {
                $gaps[] = 'Упомянуто отверстие, но нет операции вырезания/отверстия.';
            }
            if ($fid === 'feat.body' && !$hasBody && $ops === []) {
                $gaps[] = 'Упомянуто тело без операции построения.';
            }
        }

        // Стандарты — как ограничения на оформление.
        foreach ($stds as $s) {
            $sid = (string)($s['id'] ?? '');
            $plan[] = [
                'n'     => count($plan) + 1,
                'op'    => 'op.check_std',
                'title' => 'Проверка стандарта',
                'note'  => 'Сверить результат с ' . $sid,
                'inputs'=> ['standard' => $sid],
            ];
        }

        return [
            'schema' => 'rita-cad-ops/1',
            'status' => $plan === [] ? 'empty' : ($gaps === [] ? 'ready' : 'partial'),
            'plan'   => $plan,
            'gaps'   => $gaps,
            'domain' => $domain,
        ];
    }

    /**
     * Короткая текстовая сводка плана для речи.
     * @param array<string, mixed> $planResult
     */
    public function brief(array $planResult): string
    {
        $plan = $planResult['plan'] ?? [];
        if ($plan === []) {
            return 'САПР-операций в реплике не нашла.';
        }
        $parts = [];
        foreach ($plan as $s) {
            $parts[] = ((int)$s['n']) . ') ' . (string)$s['title'];
        }
        $text = 'План: ' . implode('; ', $parts) . '.';
        $gaps = $planResult['gaps'] ?? [];
        if ($gaps !== []) {
            $text .= ' Пробелы: ' . implode(' ', $gaps);
        }
        return $text;
    }

    /**
     * @param array<string, mixed> $op
     * @param list<array<string, mixed>> $feats
     * @return ?array<string, mixed>
     */
    private function stepFor(string $id, array $op, array $feats): ?array
    {
        $targets = $this->targetsFrom($feats);
        return match ($id) {
            'op.fillet' => [
                'op' => $id, 'title' => 'Скругление',
                'note' => 'Скруглить указанные кромки.',
                'needs_sketch' => false,
                'inputs' => ['edges' => $targets['edges'], 'radius' => null],
            ],
            'op.chamfer' => [
                'op' => $id, 'title' => 'Фаска',
                'note' => 'Снять фаску на кромках.',
                'needs_sketch' => false,
                'inputs' => ['edges' => $targets['edges'], 'distance' => null],
            ],
            'op.extrude', 'op.extrude_boss' => [
                'op' => $id, 'title' => 'Выдавливание',
                'note' => 'Выдавить профиль эскиза.',
                'needs_sketch' => true,
                'inputs' => ['profile' => $targets['profiles'][0] ?? null, 'depth' => null],
            ],
            'op.cut', 'op.cut_pocket' => [
                'op' => $id, 'title' => 'Вырезание',
                'note' => 'Вырезать по профилю.',
                'needs_sketch' => true,
                'inputs' => ['profile' => $targets['profiles'][0] ?? null, 'depth' => null],
            ],
            'op.revolve' => [
                'op' => $id, 'title' => 'Вращение',
                'note' => 'Вращать профиль вокруг оси.',
                'needs_sketch' => true,
                'inputs' => ['profile' => $targets['profiles'][0] ?? null, 'axis' => $targets['axes'][0] ?? null],
            ],
            'op.shell' => [
                'op' => $id, 'title' => 'Оболочка',
                'note' => 'Сделать тонкостенную оболочку.',
                'needs_sketch' => false,
                'inputs' => ['thickness' => null, 'faces' => $targets['faces']],
            ],
            'op.pattern' => [
                'op' => $id, 'title' => 'Массив',
                'note' => 'Тиражировать выбранный элемент.',
                'needs_sketch' => false,
                'inputs' => ['count' => null, 'spacing' => null],
            ],
            'op.mirror' => [
                'op' => $id, 'title' => 'Зеркало',
                'note' => 'Отразить относительно плоскости.',
                'needs_sketch' => false,
                'inputs' => ['plane' => $targets['planes'][0] ?? null],
            ],
            'op.constrain', 'op.constrain_coincident', 'op.mate' => [
                'op' => $id, 'title' => 'Ограничение',
                'note' => 'Наложить геометрическое ограничение.',
                'needs_sketch' => false,
                'inputs' => ['entities' => array_merge($targets['edges'], $targets['faces'], $targets['planes'])],
            ],
            'op.sketch' => [
                'op' => $id, 'title' => 'Эскиз',
                'note' => 'Построить контур на плоскости.',
                'needs_sketch' => false,
                'inputs' => ['plane' => $targets['planes'][0] ?? 'front'],
            ],
            'op.boss' => [
                'op' => $id, 'title' => 'Бобышка',
                'note' => 'Добавить бобышку выдавливанием.',
                'needs_sketch' => true,
                'inputs' => ['profile' => $targets['profiles'][0] ?? null],
            ],
            'op.pocket' => [
                'op' => $id, 'title' => 'Карман',
                'note' => 'Вырезать карман.',
                'needs_sketch' => true,
                'inputs' => ['profile' => $targets['profiles'][0] ?? null],
            ],
            'op.draft' => [
                'op' => $id, 'title' => 'Уклон',
                'note' => 'Задать уклон граней.',
                'needs_sketch' => false,
                'inputs' => ['faces' => $targets['faces'], 'angle' => null],
            ],
            'op.rib' => [
                'op' => $id, 'title' => 'Ребро жёсткости',
                'note' => 'Добавить ребро.',
                'needs_sketch' => true,
                'inputs' => ['profile' => $targets['profiles'][0] ?? null],
            ],
            'op.section' => [
                'op' => $id, 'title' => 'Сечение',
                'note' => 'Построить сечение.',
                'needs_sketch' => false,
                'inputs' => ['plane' => $targets['planes'][0] ?? null],
            ],
            'op.unfold' => [
                'op' => $id, 'title' => 'Развёртка',
                'note' => 'Развернуть листовое тело.',
                'needs_sketch' => false,
                'inputs' => [],
            ],
            'op.weld' => [
                'op' => $id, 'title' => 'Сварка',
                'note' => 'Сварное соединение.',
                'needs_sketch' => false,
                'inputs' => ['edges' => $targets['edges']],
            ],
            default => null,
        };
    }

    /**
     * @param list<array<string, mixed>> $feats
     * @return array{edges:list<string>,faces:list<string>,planes:list<string>,axes:list<string>,profiles:list<string>}
     */
    private function targetsFrom(array $feats): array
    {
        $out = ['edges' => [], 'faces' => [], 'planes' => [], 'axes' => [], 'profiles' => []];
        foreach ($feats as $f) {
            $id = (string)($f['id'] ?? '');
            $lemma = (string)($f['lemma'] ?? $id);
            match ($id) {
                'feat.edge' => $out['edges'][] = $lemma,
                'feat.face', 'feat.surface' => $out['faces'][] = $lemma,
                'feat.plane' => $out['planes'][] = $lemma,
                'feat.axis' => $out['axes'][] = $lemma,
                'feat.contour', 'feat.profile', 'feat.section' => $out['profiles'][] = $lemma,
                default => null,
            };
        }
        return $out;
    }

    /** @param list<array<string, mixed>> $plan */
    private function planHas(array $plan, string $opId): bool
    {
        foreach ($plan as $s) {
            if (($s['op'] ?? '') === $opId) return true;
        }
        return false;
    }
}
