<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/infra/RitaTrace.php';
require_once dirname(__DIR__) . '/knowledge/rules/RitaBranch.php';
require_once dirname(__DIR__) . '/competences/domains/RitaDomain.php';

final class DomainPort extends RitaPort
{
    public const NAME = 'domain';
    public const IN = ['op' => 'string'];
    public const SAMPLE = ['op' => 'walk', 'facts' => []];
    public const OUT = '';
    public const FILES = ['Rita/brain/competences/domains/RitaDomain.php'];

    public function call(array $in): mixed { return $this->run($in); }
    public function selfCheck(): array { try { $this->run(self::SAMPLE); return []; } catch (Throwable $e) { return [get_class($e)]; } }

    protected function run(array $in): mixed
    {
        $branch = new RitaBranch($this->ctx->mem, new RitaTrace());
        $world = $this->ctx->world();
        $load = fn(string $id) => RitaDomain::load($id, $this->ctx->mem, $world, $branch, new RitaTrace());
        return match ((string)$in['op']) {
            'walk' => RitaDomain::walk((array)$in['facts'], $this->ctx->mem, $world, $branch, new RitaTrace()),
            'history' => (($d = $load((string)$in['id'])) === null) ? [] : $d->history(),
            'distance' => (($d = $load((string)$in['id'])) === null) ? null : $d->distance((string)$in['id'], (string)$in['concept']),
            'after' => (($d = $load((string)$in['id'])) === null) ? (array)$in['claims'] : $d->after((array)$in['claims'], (array)$in['facts'] + ['query' => (string)$in['query']]),
            default => throw new InvalidArgumentException('Unknown domain operation'),
        };
    }
}
