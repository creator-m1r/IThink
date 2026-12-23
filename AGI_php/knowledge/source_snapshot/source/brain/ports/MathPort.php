<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/infra/RitaTrace.php';
require_once dirname(__DIR__) . '/competences/math/RitaKinds.php';
require_once dirname(__DIR__) . '/competences/math/RitaEquation.php';
require_once dirname(__DIR__) . '/competences/math/RitaSolution.php';
require_once dirname(__DIR__) . '/competences/math/RitaCalc.php';
require_once dirname(__DIR__) . '/competences/math/RitaClock.php';

final class MathPort extends RitaPort
{
    public const NAME = 'math';
    public const IN = ['op' => 'string', 'text' => 'string'];
    public const SAMPLE = ['op' => 'kinds.parse_system', 'text' => 'x + y = 2; x - y = 0'];
    public const OUT = '';
    public const FILES = ['Rita/brain/competences/math/RitaKinds.php', 'Rita/brain/competences/math/RitaEquation.php', 'Rita/brain/competences/math/RitaSolution.php', 'Rita/brain/competences/math/RitaCalc.php', 'Rita/brain/competences/math/RitaClock.php'];

    public function call(array $in): mixed { return $this->run($in); }
    public function selfCheck(): array { try { $this->run(self::SAMPLE); return []; } catch (Throwable $e) { return [get_class($e)]; } }

    protected function run(array $in): mixed
    {
        return match ((string)$in['op']) {
            'kinds.parse_system' => RitaKinds::parseSystem((string)$in['text']),
            'kinds.parse_inequality' => RitaKinds::parseInequality((string)$in['text']),
            'kinds.parse_percent' => RitaKinds::parsePercent((string)$in['text']),
            'kinds.system' => RitaKinds::system((array)$in['a'], (array)$in['b']),
            'kinds.poly_roots' => RitaKinds::polyRoots((array)$in['poly']),
            'kinds.percent' => RitaKinds::percent((array)$in['data']),
            'equation.solve' => (new RitaEquation($this->ctx->mem))->solve((string)$in['text']),
            'solution.for_plan' => RitaSolution::forPlan((string)$in['text'], (array)$in['plan'], (array)$in['results'], $in['answer'] ?? null),
            'solution.quantities' => (new RitaSolution($in['reasoner']))->quantities((array)$in['plan'], (array)$in['results'], (string)$in['main']),
            'solution.system' => (new RitaSolution($in['reasoner']))->system((string)$in['text'], (array)$in['data'], (array)$in['raw'], (string)$in['summary']),
            'solution.inequality' => (new RitaSolution($in['reasoner']))->inequality((string)$in['text'], (array)$in['data'], (array)$in['roots'], (array)$in['intervals']),
            'solution.percent' => (new RitaSolution($in['reasoner']))->percent((string)$in['text'], (array)$in['data'], $in['value'], (string)$in['summary']),
            'solution.equation' => (new RitaSolution($in['reasoner']))->equation((string)$in['text'], (string)$in['expr'], (string)$in['var'], (array)$in['fixed'], (array)$in['checked']),
            'calc.solve' => (new RitaCalc($this->ctx->mem, $this->ctx->word(), $this->ctx->world(), new RitaTrace()))->solve((string)$in['text']),
            // Время суток как величина (L-309m): сложение часов и минут с проверкой обратным счётом.
            'clock.solve' => (new RitaClock($this->ctx->mem))->solve((string)$in['text']),
            'clock.asks' => (new RitaClock($this->ctx->mem))->asksTime((string)$in['text']),
            default => throw new InvalidArgumentException('Unknown math operation'),
        };
    }
}
