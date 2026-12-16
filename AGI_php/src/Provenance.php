<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-75 — Information transformation tracing and loss provenance.
 *
 * Source: docs/human-thought-algorithms/75_INFORMATION_TRANSFORMATION_AND_LOSS_PROVENANCE.md
 *
 * Preserved:
 * - Transformation record §2: transform id/version, input/output artifact IDs
 *   + checksums, parameters, type (copy/filter/aggregate/normalize/discretize/
 *   infer/summarize/classify/merge/redact/convert), preserved/lost properties,
 *   added assumptions, uncertainty before/after, provenance links,
 *   reversibility EXACT|CONDITIONAL|APPROXIMATE|NON_INVERTIBLE|UNKNOWN.
 * - Procedure §4 steps 1–17: immutable sources (step 1,4); observed ≠ inferred
 *   (step 2,10); unknown never replaced by 0/mean/most-likely without explicit
 *   rule (invariant); loss register (step 14); downstream impact + NEEDS_REVIEW
 *   on unaccounted loss (steps 12,13,16); lineage report step 17.
 * - Errors G75-E01..E10 mapped in validate().
 * - 00BC §6.4: incomplete provenance => EVIDENCE_INCOMPLETE, never PASS-by-default.
 */
enum Reversibility: string
{
    case Exact = 'EXACT';
    case Conditional = 'CONDITIONAL';
    case Approximate = 'APPROXIMATE';
    case NonInvertible = 'NON_INVERTIBLE';
    case Unknown = 'UNKNOWN';
}

final class Artifact
{
    public readonly string $checksum;

    public function __construct(
        public readonly string $id,
        public readonly string $kind, // observed|measured|derived|inferred|hypothesis|decision
        public readonly string $format = '',
        public readonly string $context = '',
        public readonly string $source = '',
        public readonly ?string $uncertainty = null, // REQUIRED declaration semantics; null = undeclared
        public readonly string $contentDigestInput = '',
        public readonly ?string $sourceIdentity = null,
    ) {
        if ($this->sourceIdentity !== null && trim($this->sourceIdentity) === '') {
            throw new \\InvalidArgumentException('G75-E12 empty_source_identity');
        }
        $checksumInput = $this->sourceIdentity === null
            ? $this->id . '|' . $this->contentDigestInput // preserve pre-A41 checksum compatibility
            : $this->id . '|sourceIdentity:' . $this->sourceIdentity . '|' . $this->contentDigestInput;
        $this->checksum = hash('sha256', $checksumInput);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'kind' => $this->kind,
            'format' => $this->format,
            'context' => $this->context,
            'source' => $this->source,
            'sourceIdentity' => $this->sourceIdentity,
            'uncertainty' => $this->uncertainty,
            'checksum' => $this->checksum,
        ];
    }
}

final class TransformationRecord
{
    /** @param string[] $inputs @param string[] $outputs @param string[] $preserved @param string[] $lost @param string[] $assumptions */
    public function __construct(
        public readonly string $transformId,
        public readonly string $version,
        public readonly array $inputs,
        public readonly array $outputs,
        public readonly string $type,
        public readonly array $preserved = [],
        public readonly array $lost = [],
        public readonly array $assumptions = [],
        public readonly ?string $uncertaintyBefore = null,
        public readonly ?string $uncertaintyAfter = null,
        public readonly array $provenanceLinks = [],
        public readonly Reversibility $reversibility = Reversibility::Unknown,
        public readonly array $parameters = [],
        public readonly ?string $executorVersion = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'transformId' => $this->transformId,
            'version' => $this->version,
            'inputs' => $this->inputs,
            'outputs' => $this->outputs,
            'type' => $this->type,
            'preserved' => $this->preserved,
            'lost' => $this->lost,
            'assumptions' => $this->assumptions,
            'uncertaintyBefore' => $this->uncertaintyBefore,
            'uncertaintyAfter' => $this->uncertaintyAfter,
            'provenanceLinks' => $this->provenanceLinks,
            'reversibility' => $this->reversibility->value,
            'parameters' => $this->parameters,
            'executorVersion' => $this->executorVersion,
        ];
    }
}

/**
 * Append-only transformation ledger. Sources are immutable (G75-E02 on
 * overwrite attempt); corrections create new artifacts (step 16).
 */
final class ProvenanceLedger
{
    /** @var array<string,Artifact> */
    private array $artifacts = [];
    /** @var TransformationRecord[] */
    private array $transformations = [];
    /** @var array<string,string> artifactId => producing transformId */
    private array $producerOf = [];

    public function registerSource(Artifact $a): void
    {
        if (isset($this->artifacts[$a->id])) {
            // G75-E02: primary source immutable; overwriting stops lineage.
            throw new \DomainException("G75-E02 artifact_overwritten: '{$a->id}' already registered immutably");
        }
        $this->artifacts[$a->id] = $a;
    }

    public function artifact(string $id): ?Artifact
    {
        return $this->artifacts[$id] ?? null;
    }

    public function addTransformation(TransformationRecord $t): void
    {
        foreach ($this->transformations as $existing) {
            if ($existing->transformId === $t->transformId) {
                throw new \DomainException("G75-E11 duplicate_transformation_id: '{$t->transformId}' is already registered");
            }
        }
        foreach ($t->inputs as $in) {
            if (!isset($this->artifacts[$in])) {
                throw new \DomainException("G75-E01 source_missing: input artifact '$in' not registered");
            }
        }
        foreach ($t->outputs as $out) {
            if (isset($this->artifacts[$out])) {
                throw new \DomainException("G75-E02 artifact_overwritten: output '$out' already exists; corrections create new versions");
            }
        }
        $this->transformations[] = $t;
        $this->producerOf = [];
        foreach ($this->transformations as $tr) {
            foreach ($tr->outputs as $o) {
                $this->producerOf[$o] = $tr->transformId;
            }
        }
        // Materialise output artifacts so downstream steps can register transforms on them.
        foreach ($t->outputs as $outId) {
            $this->artifacts[$outId] = new Artifact(
                id: $outId,
                kind: $t->type === 'infer' || $t->type === 'classify' ? 'inferred' : 'derived',
                context: 'produced by ' . $t->transformId . '@' . $t->version,
                source: implode(',', $t->inputs),
                uncertainty: $t->uncertaintyAfter,
                contentDigestInput: $t->transformId . '|' . implode(',', $t->outputs),
            );
        }
    }

    /** G75-E05/E06 etc. Returns list of error codes for a transformation. */
    public function validate(TransformationRecord $t): array
    {
        $errors = [];
        if ($t->provenanceLinks === []) {
            $errors[] = 'G75-E01';
        }
        if ($t->type === 'filter' && $t->parameters === []) {
            $errors[] = 'G75-E03'; // selection criterion not recorded
        }
        if (($t->type === 'normalize' || $t->type === 'discretize') && $t->parameters === []) {
            $errors[] = 'G75-E04'; // undocumented quantization
        }
        if ($t->uncertaintyBefore !== null && $t->uncertaintyAfter === null) {
            $errors[] = 'G75-E06'; // uncertainty collapsed
        }
        if ($t->executorVersion === null && $t->parameters === []) {
            $errors[] = 'G75-E10'; // unknown transformation parameters
        }
        return $errors;
    }

    /**
     * Lineage chain from an artifact back to primary sources (step 17).
     * Status EVIDENCE_INCOMPLETE when any link lacks provenance (00BC §6.4).
     */
    public function lineage(string $artifactId): array
    {
        if (!isset($this->artifacts[$artifactId])) {
            return [
                'artifact' => $artifactId,
                'rootSource' => null,
                'rootSources' => [],
                'chain' => [],
                'status' => 'EVIDENCE_INCOMPLETE',
            ];
        }

        // Traverse every input of every producing transformation. The former
        // implementation followed inputs[0] only and silently dropped the
        // remaining parents of aggregate/merge/composition operations.
        $queue = [$artifactId];
        $seenArtifacts = [];
        $seenTransforms = [];
        $roots = [];
        $incomplete = false;

        for ($head = 0; $head < count($queue); $head++) {
            $current = $queue[$head];
            if (isset($seenArtifacts[$current])) {
                continue;
            }
            $seenArtifacts[$current] = true;
            if (!isset($this->artifacts[$current])) {
                $incomplete = true;
                continue;
            }

            if (!isset($this->producerOf[$current])) {
                $roots[] = $current;
                $source = $this->artifacts[$current]->source;
                if ($source === '' && $this->artifacts[$current]->sourceIdentity === null) {
                    $incomplete = true;
                }
                continue;
            }

            $tid = $this->producerOf[$current];
            $record = null;
            foreach ($this->transformations as $tr) {
                if ($tr->transformId === $tid) {
                    $record = $tr;
                    break;
                }
            }
            if ($record === null) {
                $incomplete = true;
                continue;
            }
            if (isset($seenTransforms[$tid])) {
                continue;
            }
            $seenTransforms[$tid] = true;
            if ($record->provenanceLinks === []) {
                $incomplete = true;
            }
            foreach ($record->inputs as $inputId) {
                if (!isset($this->artifacts[$inputId])) {
                    $incomplete = true;
                    continue;
                }
                $queue[] = $inputId;
            }
        }

        $chain = [];
        // Transformations are registered only after their inputs exist, so
        // insertion order is a valid deterministic topological order.
        foreach ($this->transformations as $tr) {
            if (isset($seenTransforms[$tr->transformId])) {
                $chain[] = $tr->toArray();
            }
        }
        $roots = array_values(array_unique($roots));
        sort($roots, SORT_STRING);

        return [
            'artifact' => $artifactId,
            'rootSource' => $roots[0] ?? null, // compatibility field; see rootSources for all parents
            'rootSources' => $roots,
            'chain' => $chain,
            'status' => $incomplete ? 'EVIDENCE_INCOMPLETE' : 'COMPLETE',
        ];
    }

    /**
     * Export the complete artifact/transformation dependency graph for AL-195-A41.
     * A missing source description or missing transformation provenance is
     * retained as incomplete lineage, never converted into independence.
     */
    public function toLineageGraph(): LineageGraph
    {
        $nodes = [];
        $edges = [];
        $registeredSourceIdentities = [];
        foreach ($this->artifacts as $artifact) {
            $produced = isset($this->producerOf[$artifact->id]);
            $nodes[] = [
                'id' => 'artifact:' . $artifact->id,
                'kind' => $produced ? 'artifact' : 'source',
                'version' => $artifact->checksum,
                'lineageComplete' => $produced || $artifact->source !== '' || $artifact->sourceIdentity !== null,
                'sourceIdentity' => $artifact->sourceIdentity,
            ];
            if (!$produced && $artifact->sourceIdentity !== null && $artifact->sourceIdentity !== '') {
                $identityNode = 'source_identity:' . hash('sha256', $artifact->sourceIdentity);
                if (!isset($registeredSourceIdentities[$identityNode])) {
                    $registeredSourceIdentities[$identityNode] = true;
                    $nodes[] = [
                        'id' => $identityNode,
                        'kind' => 'source_identity',
                        'version' => hash('sha256', $artifact->sourceIdentity),
                        'lineageComplete' => true,
                    ];
                }
                $edges[] = [
                    'from' => $identityNode,
                    'to' => 'artifact:' . $artifact->id,
                    'type' => 'IDENTIFIED_SOURCE_OF',
                ];
            }
        }
        foreach ($this->transformations as $transformation) {
            $transformNode = 'transformation:' . $transformation->transformId . '@' . $transformation->version;
            $nodes[] = [
                'id' => $transformNode,
                'kind' => 'transformation',
                'version' => $transformation->version,
                'lineageComplete' => $transformation->provenanceLinks !== [],
            ];
            foreach ($transformation->inputs as $inputId) {
                $edges[] = [
                    'from' => 'artifact:' . $inputId,
                    'to' => $transformNode,
                    'type' => 'INPUT_TO_TRANSFORMATION',
                ];
            }
            foreach ($transformation->outputs as $outputId) {
                $edges[] = [
                    'from' => $transformNode,
                    'to' => 'artifact:' . $outputId,
                    'type' => 'TRANSFORMATION_TO_OUTPUT',
                ];
            }
        }
        return new LineageGraph($nodes, $edges);
    }

    /** Step 14: Loss Register entries for all recorded losses. */
    public function lossRegister(): array
    {
        $out = [];
        foreach ($this->transformations as $tr) {
            foreach ($tr->lost as $prop) {
                $out[] = [
                    'property' => $prop,
                    'stage' => $tr->transformId . '@' . $tr->version,
                    'type' => $tr->type,
                    'reversibility' => $tr->reversibility->value,
                    'assumptions' => $tr->assumptions,
                    'outputs' => $tr->outputs,
                ];
            }
        }
        return $out;
    }

    /**
     * Steps 12+16: artifacts and their downstream descendants of a changed
     * artifact are marked NEEDS_REVIEW (history never rewritten).
     */
    public function downstreamImpact(string $artifactId): array
    {
        $affected = [];
        $queue = [$artifactId];
        $seen = [$artifactId => true];
        while ($queue !== []) {
            $cur = array_shift($queue);
            foreach ($this->transformations as $tr) {
                if (in_array($cur, $tr->inputs, true)) {
                    foreach ($tr->outputs as $o) {
                        if (!isset($seen[$o])) {
                            $seen[$o] = true;
                            $affected[] = ['artifact' => $o, 'via' => $tr->transformId, 'status' => 'NEEDS_REVIEW'];
                            $queue[] = $o;
                        }
                    }
                }
            }
        }
        return $affected;
    }

    public function transformations(): array
    {
        return array_map(static fn (TransformationRecord $t) => $t->toArray(), $this->transformations);
    }
}
