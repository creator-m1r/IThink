<?php
declare(strict_types=1);

require_once __DIR__ . '/../../reasoning/RitaChain.php';

/**
 * Единый реестр PHP-алгоритмов разума и их явных связей.
 *
 * Узел — реальный обработчик или диспетчер; ребро — подтверждённый вызов, зависимость или композиция.
 * Реестр только читается: имена, пути и код из запроса не принимаются, маршрут поиска не меняется.
 * Циклы считаются по направленным рёбрам; `missingDependencies` перечисляет зависимости, которых нет в
 * закрытом списке, а не скрывает их.
 */
final class RitaAlgorithms
{
    public const FORMAT = 'rita-algorithms/1';
    public const LINK_TYPES = ['calls', 'uses', 'feeds', 'composes'];

    public static function registry(): array
    {
        $base = RitaChain::registry();
        $nodes = [];
        foreach ($base['nodes'] as $node) $nodes[$node['key']] = $node;
        $edges = [];
        foreach ($base['edges'] as $edge) $edges[$edge['from'] . "\0" . $edge['to'] . "\0" . $edge['type']] = $edge;

        $mind = self::mindAlgorithms();
        foreach ($mind as $item) $nodes['algorithm:' . $item['id'] . '@' . $item['version']] = self::node($item);

        $route = ['id' => 'rita.mind.api', 'version' => '1', 'environment' => 'php', 'state' => 'registered',
            'purpose' => 'Маршруты разума: вывод, объяснение, аналогия, диалог, неоднозначность и творчество.',
            'location' => 'Rita/brain/api/RitaEngineRouter.php', 'handler' => 'RitaEngineRouter::route',
            'inputs' => 'Метод HTTP и ограниченный JSON; права проверяет роутер', 'output' => 'Ответ маршрута разума',
            'limitations' => 'Только зарегистрированные PHP-обработчики; исполняемый код и пути из запроса не принимаются.',
            'dependencies' => []];
        $nodes['algorithm:rita.mind.api@1'] = self::node($route);
        $routeKey = 'algorithm:rita.mind.api@1';
        foreach ($mind as $item) {
            $key = 'algorithm:' . $item['id'] . '@' . $item['version'];
            $edges[$routeKey . "\0" . $key . "\0calls"] = ['from' => $routeKey, 'to' => $key, 'type' => 'calls', 'source' => 'router'];
        }
        $chainKey = 'algorithm:rita.chain.run@1';
        $edges[$routeKey . "\0" . $chainKey . "\0calls"] = ['from' => $routeKey, 'to' => $chainKey, 'type' => 'calls', 'source' => 'router'];

        $missing = [];
        foreach ($base['missingDependencies'] as $edge) $missing[$edge['from'] . "\0" . $edge['to'] . "\0" . $edge['type']] = $edge;
        foreach ($mind as $item) {
            $from = 'algorithm:' . $item['id'] . '@' . $item['version'];
            foreach ($item['dependencies'] as $dependency) {
                $to = 'algorithm:' . $dependency['id'] . '@' . $dependency['version'];
                $edge = ['from' => $from, 'to' => $to, 'type' => 'uses', 'source' => 'mind-registry'];
                $key = $from . "\0" . $to . "\0uses";
                if (isset($nodes[$to])) $edges[$key] = $edge;
                else $missing[$key] = $edge;
            }
        }

        ksort($nodes, SORT_STRING);
        ksort($edges, SORT_STRING);
        ksort($missing, SORT_STRING);
        $cycles = self::cycles($nodes, $edges);
        return ['format' => self::FORMAT, 'nodes' => array_values($nodes), 'edges' => array_values($edges),
            'cycles' => $cycles, 'missingDependencies' => array_values($missing), 'linkTypes' => self::LINK_TYPES];
    }

    private static function node(array $item): array
    {
        $location = (string)$item['location'];
        return [
            'key' => 'algorithm:' . $item['id'] . '@' . $item['version'],
            'kind' => 'algorithm',
            'id' => $item['id'],
            'version' => $item['version'],
            'environment' => 'php',
            'state' => 'registered',
            'sourceHash' => is_file(dirname(__DIR__, 4) . '/' . $location) ? hash_file('sha256', dirname(__DIR__, 4) . '/' . $location) : null,
            'handler' => $item['handler'],
            'route' => $item['route'] ?? null,
            'dependencies' => $item['dependencies'],
            'contract' => ['inputs' => $item['inputs'], 'output' => $item['output'], 'limitations' => $item['limitations']],
        ];
    }

    private static function mindAlgorithms(): array
    {
        return [
            ['id' => 'rita.reason.infer', 'version' => '1', 'purpose' => 'Прямой вывод по правилам с глубиной, трассой и частичным результатом.',
                'location' => 'Rita/brain/knowledge/rules/RitaInference.php', 'handler' => 'RitaInference::run', 'route' => 'POST /api/v1/rita/reason',
                'inputs' => 'facts, rules, entity?, relation?, limits', 'output' => 'Факты, шаги, доказательство, stop и partial',
                'limitations' => 'Правила — ограниченные данные; предикат постоянный, переменные с «?»; время проверяется между выводами.',
                'dependencies' => []],
            ['id' => 'rita.reason.explain', 'version' => '1', 'purpose' => 'Объяснение понятия по фактам и связям снимка.',
                'location' => 'Rita/brain/reasoning/RitaReason.php', 'handler' => 'RitaReason::explain', 'route' => 'POST /api/v1/rita/reason/explain',
                'inputs' => 'entity', 'output' => 'Текст, факты и связи', 'limitations' => 'Шаблонный текст по снимку; не свободная беглость.',
                'dependencies' => []],
            ['id' => 'rita.reason.qa', 'version' => '1', 'purpose' => 'Ответ на вопрос по графу знаний.',
                'location' => 'Rita/brain/reasoning/RitaReason.php', 'handler' => 'RitaReason::qa', 'route' => 'POST /api/v1/rita/reason/qa',
                'inputs' => 'question', 'output' => 'Тип, сущность и ответ или неизвестность', 'limitations' => 'Эвристика вопроса и первый подходящий факт.',
                'dependencies' => []],
            ['id' => 'rita.reason.compare', 'version' => '1', 'purpose' => 'Сравнение двух сущностей по общим и различным признакам.',
                'location' => 'Rita/brain/reasoning/RitaReason.php', 'handler' => 'RitaReason::compare', 'route' => 'POST /api/v1/rita/reason/compare',
                'inputs' => 'a, b', 'output' => 'Общее, различия и текст', 'limitations' => 'Отсутствие данных не доказывает различие.',
                'dependencies' => []],
            ['id' => 'rita.reason.analogy', 'version' => '1', 'purpose' => 'Поиск похожих сущностей по именам связей и предикатов.',
                'location' => 'Rita/brain/reasoning/RitaReason.php', 'handler' => 'RitaReason::analogy', 'route' => 'POST /api/v1/rita/reason/analogy',
                'inputs' => 'entity, limit', 'output' => 'Кандидаты и общие признаки', 'limitations' => 'Не структурное сопоставление подграфов.',
                'dependencies' => []],
            ['id' => 'rita.explain.concept', 'version' => '1', 'purpose' => 'Объяснение с доказательством достижимых связей.',
                'location' => 'Rita/brain/api/RitaEngineRouter.php', 'handler' => 'RitaEngineRouter::route(/explain)', 'route' => 'POST /api/v1/rita/explain',
                'inputs' => 'entity', 'output' => 'Текст, факты, связи, evidence и reasoning', 'limitations' => 'Транзитивность только по объявленным правилам снимка.',
                'dependencies' => [['id' => 'rita.reason.infer', 'version' => '1'], ['id' => 'rita.reason.explain', 'version' => '1']]],
            ['id' => 'rita.association.analogy', 'version' => '1', 'purpose' => 'Структурное сопоставление подграфов и перенос гипотез.',
                'location' => 'Rita/brain/reasoning/RitaAssociation.php', 'handler' => 'RitaAssociation::run', 'route' => 'POST /api/v1/rita/analogy',
                'inputs' => 'source, target, limit?', 'output' => 'mapping, matched, transfers и вопрос', 'limitations' => 'Сопоставляются исходящие связи; перенос — гипотеза, не факт.',
                'dependencies' => []],
            ['id' => 'rita.ambiguity.resolve', 'version' => '1', 'purpose' => 'Несколько смыслов текста по известным сущностям.',
                'location' => 'Rita/brain/language/understanding/RitaAmbiguity.php', 'handler' => 'RitaAmbiguity::run', 'route' => 'POST /api/v1/rita/ambiguous',
                'inputs' => 'text', 'output' => 'status, meanings, selected и вопрос', 'limitations' => 'Смыслы — совпадения названий, а не полный семантический разбор.',
                'dependencies' => []],
            ['id' => 'rita.creation.generate', 'version' => '1', 'purpose' => 'Комбинаторные варианты из известных элементов и ограничений.',
                'location' => 'Rita/brain/reasoning/RitaCreation.php', 'handler' => 'RitaCreation::run', 'route' => 'POST /api/v1/rita/create',
                'inputs' => 'elements, constraints?, limits?', 'output' => 'Варианты, статусы ограничений и новизна', 'limitations' => 'Новизна относительна снимку; работоспособность не проверяется.',
                'dependencies' => []],
            ['id' => 'rita.dialogue.turn', 'version' => '1', 'purpose' => 'Многоходовой диалог с контекстом, вопросами и честной неизвестностью.',
                'location' => 'Rita/brain/reasoning/RitaDialogue.php', 'handler' => 'RitaDialogue::run', 'route' => 'POST /api/v1/rita/dialogue',
                'inputs' => 'state, text, useModel?', 'output' => 'reply, state, questions, evidence и source',
                'limitations' => 'Свободная беглость только через внедрённый RitaAsk; ответ модели не становится фактом.',
                'dependencies' => [['id' => 'rita.ambiguity.resolve', 'version' => '1'], ['id' => 'rita.reason.explain', 'version' => '1'],
                    ['id' => 'rita.reason.qa', 'version' => '1'], ['id' => 'rita.reason.compare', 'version' => '1'],
                    ['id' => 'rita.reason.analogy', 'version' => '1']]],
        ];
    }

    private static function cycles(array $nodes, array $edges): array
    {
        $reach = [];
        foreach ($nodes as $key => $_) {
            $seen = []; $stack = [$key];
            while ($stack) {
                $current = array_pop($stack);
                foreach ($edges as $edge) if ($edge['from'] === $current && !isset($seen[$edge['to']])) {
                    $seen[$edge['to']] = true; $stack[] = $edge['to'];
                }
            }
            $reach[$key] = $seen;
        }
        $cycles = []; $assigned = [];
        foreach ($nodes as $key => $_) {
            if (isset($assigned[$key]) || !isset($reach[$key][$key])) continue;
            $component = [];
            foreach ($nodes as $other => $_node) if (isset($reach[$key][$other], $reach[$other][$key])) {
                $component[] = $other; $assigned[$other] = true;
            }
            $cycles[] = $component;
        }
        return $cycles;
    }
}
