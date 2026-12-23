<?php
declare(strict_types=1);

require_once __DIR__ . '/../../competences/engineering/RitaEngineer.php';

/** Доверенный каталог исходного кода, не реестр опубликованных версий. */
final class RitaAlgorithmCatalog
{
    public static function all(): array
    {
        $expression = ['id' => 'rita.expression.evaluate', 'version' => '1'];
        $entries = [
            'rita.expression.evaluate' => [
                'type' => 'expression', 'purpose' => 'Вычисление ограниченного арифметического выражения.',
                'location' => 'Rita/brain/knowledge/rules/RitaExpression.php', 'handler' => 'RitaExpression::evaluate',
                'version' => '1', 'dependencies' => [], 'inputs' => 'src: строка, vars: числовые параметры',
                'output' => 'Конечное число', 'limitations' => 'Только поддерживаемый синтаксис; произвольный PHP не исполняется.',
            ],
            'rita.engineer.assess' => [
                'type' => 'product-rules', 'purpose' => 'Проверка изделия по правилам и необязательное исправление параметров.',
                'location' => 'Rita/brain/competences/engineering/RitaEngineer.php', 'handler' => 'RitaEngineer::assess',
                'version' => '1', 'dependencies' => [$expression], 'inputs' => 'snapshot: снимок знаний, input: изделие и параметры',
                'output' => 'Проверки, параметры, исправления и их зависимости',
                'limitations' => 'Правила не подтверждают пригодность всей конструкции; результат зависит от снимка знаний.',
            ],
            'rita.engineer.beam' => [
                'type' => 'calculation', 'purpose' => 'Расчёт напряжения и прогиба балки.',
                'location' => 'Rita/brain/competences/engineering/RitaEngineer.php', 'handler' => 'RitaEngineer::beam',
                'version' => '1', 'dependencies' => [], 'inputs' => 'input: размеры, центральная нагрузка и материал',
                'output' => 'Напряжение, прогиб и проверка пределов',
                'limitations' => 'Прямоугольное сечение, две опоры и сосредоточенная сила посередине.',
            ],
            'rita.client.engineering.beam' => [
                'type' => 'calculation', 'purpose' => 'Предварительный расчёт балки на двух опорах.',
                'location' => 'Rita/js/rita-engineering.mjs', 'handler' => 'simplySupportedBeam',
                'environment' => 'javascript', 'callSite' => 'Rita/js/rita-decide.mjs:scoreVariant',
                'version' => '1', 'dependencies' => [], 'inputs' => 'Пролёт, сечение, нагрузка и материал',
                'output' => 'Напряжение, прогиб и предварительная пригодность',
                'limitations' => 'Две опоры, прямоугольное сечение и сила посередине; не серверный PHP-обработчик.',
            ],
            'rita.client.engineering.product-load' => [
                'type' => 'product-load', 'purpose' => 'Предварительная оценка нагрузки изделия по тексту.',
                'location' => 'Rita/js/rita-engineering.mjs', 'handler' => 'assessProductLoad',
                'environment' => 'javascript', 'callSite' => 'Rita/js/rita-decide.mjs:scoreVariant',
                'version' => '1', 'dependencies' => [['id' => 'rita.client.engineering.beam', 'version' => '1']],
                'inputs' => 'Текст и параметры изделия', 'output' => 'Предварительная оценка или отсутствие данных',
                'limitations' => 'Поддерживаются только определённые изделия и явно указанные нагрузка и материал; не PHP-обработчик.',
            ],
        ];
        foreach ($entries as $id => &$entry) {
            $entry['id'] = $id;
            $entry['sourceHash'] = hash_file('sha256', dirname(__DIR__, 4) . '/' . $entry['location']);
            $entry['environment'] = $entry['environment'] ?? 'php';
            $entry['origin'] = $entry['environment'] === 'php' ? 'Исходный код сервера' : 'Общий исходный код клиента';
            $entry['state'] = 'registered';
        }
        return array_values($entries);
    }

    public static function get(string $id): array
    {
        foreach (self::all() as $entry) if ($entry['id'] === $id) return $entry;
        throw new InvalidArgumentException('Неизвестный идентификатор алгоритма: ' . $id);
    }

    /** Входы выбираются только фиксированным кодом, а не именем метода или путём из данных. */
    public static function invoke(string $id, array $arguments): mixed
    {
        self::get($id);
        return match ($id) {
            'rita.expression.evaluate' => RitaExpression::evaluate($arguments['src'], $arguments['vars'] ?? []),
            'rita.engineer.assess' => (new RitaEngineer($arguments['snapshot']))->assess($arguments['input']),
            'rita.engineer.beam' => RitaEngineer::beam($arguments['input']),
            default => throw new InvalidArgumentException('Клиентский алгоритм не является PHP-обработчиком.'),
        };
    }
}
