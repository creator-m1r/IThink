<?php
declare(strict_types=1);

namespace IThink\\AgiPhp;

// LemmaType and ProcessorId are declared in multi-class source files.
require_once __DIR__ . '/Lemma.php';
require_once __DIR__ . '/Router.php';

/**
 * Deterministic Interpret processor for the structured lemma contract.
 *
 * Normative owner: docs/human-thought-algorithms/03_REASONING_PIPELINE.md,
 * stage 3 (Understanding), with the source/interpretation/conclusion separation
 * defined by Lemma.php and semantic grounding boundaries from AL-117.
 *
 * Important boundary:
 * This handler does not pretend to be a general natural-language parser.
 * It preserves the original statement, consumes explicit annotations, detects
 * a small set of transparent lexical markers, and reports unresolved semantic
 * work. It never fabricates a paraphrase, definition, subject, predicate,
 * object, example, counterexample, or verified meaning.
 */
final class InterpretHandler implements ProcessorHandler
{
    /** @param array<string,mixed> $input */
    public function execute(ProcessorInvocation $invocation): ProcessorHandlerResult
    {
        if ($invocation->processorId !== ProcessorId::Interpret->value) {
            throw new \\InvalidArgumentException('InterpretHandler accepts only the interpret processor');
        }

        $lemmas = $invocation->payload['lemmas'] ?? null;
        if (!is_array($lemmas)) {
            throw new \\InvalidArgumentException('Interpret invocation payload must contain a lemma list');
        }

        $termDefinitions = $invocation->payload['term_definitions'] ?? [];
        if (!is_array($termDefinitions)) {
            $termDefinitions = [];
        }

        $records = [];
        $warnings = [];
        $complete = 0;
        $partial = 0;

        foreach ($lemmas as $index => $lemma) {
            if (!is_array($lemma)) {
                $records[] = [
                    'input_index' => $index,
                    'interpretation_status' => 'INVALID_INPUT',
                    'missing_fields' => ['lemma_record'],
                    'ambiguities' => ['Lemma must be an associative array; original item was not interpreted.'],
                ];
                $partial++;
                $warnings[] = 'At least one lemma item had an invalid shape.';
                continue;
            }

            $id = $this->stringOrNull($lemma['id'] ?? null);
            $formulation = $this->stringOrNull($lemma['formulation'] ?? null);
            $sourceQuote = $this->stringOrNull($lemma['sourceQuote'] ?? $lemma['source_quote'] ?? null);
            $source = $this->stringOrNull($lemma['source'] ?? null);
            $context = $this->stringOrNull($lemma['context'] ?? null);
            $layer = $this->stringOrNull($lemma['layer'] ?? 'source') ?? 'source';

            $provided = [
                'paraphrase' => $this->stringOrNull($lemma['paraphrase'] ?? null),
                'subject' => $this->stringOrNull($lemma['subject'] ?? null),
                'action' => $this->stringOrNull($lemma['action'] ?? null),
                'object' => $this->stringOrNull($lemma['object'] ?? null),
                'conditions' => $this->stringList($lemma['conditions'] ?? []),
                'modality' => $this->stringOrNull($lemma['modality'] ?? null),
                'negation' => is_bool($lemma['negation'] ?? null) ? $lemma['negation'] : null,
                'example' => $this->stringOrNull($lemma['example'] ?? null),
                'counterexample_or_boundary' => $this->stringOrNull($lemma['counterexampleOrBoundary'] ?? $lemma['counterexample_or_boundary'] ?? null),
                'why_relevant' => $this->stringOrNull($lemma['whyRelevant'] ?? $lemma['why_relevant'] ?? null),
                'verifiability' => $this->stringOrNull($lemma['verifiability'] ?? null),
            ];

            $modality = $this->detectModality($formulation ?? '', $provided['modality']);
            $negation = $this->detectNegation($formulation ?? '', $provided['negation']);
            $conditions = $provided['conditions'] !== []
                ? array_map(static fn (string $value): array => [
                    'text' => $value,
                    'origin' => 'EXPLICIT_INPUT_ANNOTATION',
                    'status' => 'UNVERIFIED_ANNOTATION',
                ], $provided['conditions'])
                : $this->detectConditionClauses($formulation ?? '');

            $terms = $this->interpretTerms($this->stringList($lemma['terms'] ?? []), $termDefinitions);
            $unresolvedTerms = array_values(array_filter(
                $terms,
                static fn (array $term): bool => $term['status'] === 'UNRESOLVED'
            ));

            $ambiguities = $this->stringList($lemma['ambiguities'] ?? []);
            $missing = [];
            if ($id === null) {
                $missing[] = 'lemma_id';
            }
            $lemmaType = LemmaType::tryFrom((string) ($lemma['type'] ?? ''));
            if ($lemmaType === null) {
                $missing[] = 'lemma_type';
                $ambiguities[] = 'Тип леммы отсутствует или не распознан; типозависимые требования не могут быть применены.';
            }
            if ($formulation === null) {
                $missing[] = 'formulation';
                $ambiguities[] = 'Исходная формулировка отсутствует; смысловое толкование заблокировано.';
            }
            foreach (['paraphrase', 'subject', 'action', 'object'] as $field) {
                if ($provided[$field] === null) {
                    $missing[] = $field;
                }
            }
            if ($unresolvedTerms !== []) {
                $missing[] = 'term_definitions';
                $ambiguities[] = 'Не все термины имеют определения, подтверждённые контекстом данного вызова.';
            }
            if ($provided['example'] === null) {
                $missing[] = 'example';
            }
            if ($provided['counterexample_or_boundary'] === null) {
                $missing[] = 'counterexample_or_boundary';
            }
            if ($provided['why_relevant'] === null) {
                $missing[] = 'why_relevant';
            }
            if ($lemmaType?->requiresVerifiability() === true && $provided['verifiability'] === null) {
                $missing[] = 'verifiability';
            }

            if ($modality['status'] === 'AMBIGUOUS') {
                $ambiguities[] = 'Обнаружено несколько маркеров модальности; их область действия не установлена.';
            }
            if ($negation['status'] === 'SCOPE_UNRESOLVED') {
                $ambiguities[] = 'Обнаружен лексический маркер отрицания, но его область действия не установлена.';
            }
            if ($conditions !== []) {
                $ambiguities[] = 'Условные фрагменты выделены по лексическим маркерам; логическая область действия требует проверки.';
            }

            $ambiguities = array_values(array_unique($ambiguities));
            $status = $missing === [] ? 'STRUCTURED_INPUT_COMPLETE' : 'PARTIAL';
            if ($status === 'STRUCTURED_INPUT_COMPLETE') {
                $complete++;
            } else {
                $partial++;
            }

            $records[] = [
                'lemma_id' => $id,
                'interpretation_status' => $status,
                'source_layer' => [
                    'formulation' => $formulation,
                    'source_quote' => $sourceQuote,
                    'source' => $source,
                    'context' => $context,
                    'layer' => $layer,
                    'original_record' => $lemma,
                ],
                'interpretation_layer' => [
                    'paraphrase' => $provided['paraphrase'],
                    'subject' => $provided['subject'],
                    'action' => $provided['action'],
                    'object' => $provided['object'],
                    'conditions' => $conditions,
                    'modality' => $modality,
                    'negation' => $negation,
                    'terms' => $terms,
                    'example' => $provided['example'],
                    'counterexample_or_boundary' => $provided['counterexample_or_boundary'],
                    'why_relevant' => $provided['why_relevant'],
                    'verifiability' => $provided['verifiability'],
                    'ambiguities' => $ambiguities,
                ],
                'own_conclusion_layer' => [
                    'created' => false,
                    'reason' => 'Interpret does not create the reader conclusion; later evidence and reasoning stages own that operation.',
                ],
                'missing_fields' => array_values(array_unique($missing)),
                'unresolved_terms' => $unresolvedTerms,
                'semantic_claims_verified' => false,
            ];
        }

        if ($partial > 0) {
            $warnings[] = 'Interpretation is partial for one or more lemmas; missing meaning was not guessed.';
        }
        if ($lemmas === []) {
            $warnings[] = 'No lemmas were supplied; no interpretation was performed.';
        }

        return new ProcessorHandlerResult(
            summary: sprintf(
                'Interpret processed %d lemma record(s): %d structured-input complete, %d partial; no semantic claim was automatically verified.',
                count($lemmas),
                $complete,
                $partial
            ),
            output: [
                'operation' => 'INTERPRET_STAGE_3',
                'operation_version' => '1.0.0',
                'input_count' => count($lemmas),
                'complete_count' => $complete,
                'partial_count' => $partial,
                'records' => $records,
                'semantic_claims_verified' => false,
                'source_layer_preserved' => true,
                'own_conclusion_created' => false,
            ],
            evidenceRefs: [],
            warnings: array_values(array_unique($warnings))
        );
    }

    private function stringOrNull(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }
        $value = trim($value);
        return $value === '' ? null : $value;
    }

    /** @return list<string> */
    private function stringList(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }
        $result = [];
        foreach ($value as $item) {
            if (is_string($item) && trim($item) !== '') {
                $result[] = trim($item);
            }
        }
        return array_values(array_unique($result));
    }

    /** @return array{value:?string,status:string,origin:string,matched_markers:list<string>} */
    private function detectModality(string $text, ?string $provided): array
    {
        if ($provided !== null) {
            return ['value' => $provided, 'status' => 'EXPLICIT_INPUT_ANNOTATION', 'origin' => 'input', 'matched_markers' => []];
        }

        $patterns = [
            'POSSIBILITY' => '/(?<!\p{L})(?:может|возможно|вероятно|может быть|may|might|possibly|perhaps)(?!\p{L})/iu',
            'OBLIGATION' => '/(?<!\p{L})(?:должен|обязан|необходимо|надо|следует|must|should|required)(?!\p{L})/iu',
            'UNIVERSAL' => '/(?<!\p{L})(?:всегда|никогда|always|never)(?!\p{L})/iu',
            'PROHIBITION' => '/(?<!\p{L})(?:запрещено|нельзя|запрещается|must not|shall not)(?!\p{L})/iu',
        ];
        $matches = [];
        foreach ($patterns as $category => $pattern) {
            if (preg_match_all($pattern, $text, $found) > 0) {
                foreach ($found[0] as $marker) {
                    $matches[] = ['category' => $category, 'marker' => $marker];
                }
            }
        }
        $categories = array_values(array_unique(array_column($matches, 'category')));
        if ($matches === []) {
            return ['value' => null, 'status' => 'NOT_DETECTED', 'origin' => 'lexical_scan', 'matched_markers' => []];
        }
        return [
            'value' => count($categories) === 1 ? $categories[0] : null,
            'status' => count($categories) === 1 ? 'LEXICAL_CANDIDATE_SCOPE_UNVERIFIED' : 'AMBIGUOUS',
            'origin' => 'lexical_scan',
            'matched_markers' => array_values(array_unique(array_column($matches, 'marker'))),
        ];
    }

    /** @return array{value:?bool,status:string,origin:string,matched_markers:list<string>} */
    private function detectNegation(string $text, ?bool $provided): array
    {
        if ($provided !== null) {
            return ['value' => $provided, 'status' => 'EXPLICIT_INPUT_ANNOTATION', 'origin' => 'input', 'matched_markers' => []];
        }
        $pattern = '/(?<!\p{L})(?:не|нет|без|никогда|ни|not|no|never|without)(?!\p{L})/iu';
        preg_match_all($pattern, $text, $found);
        $markers = array_values(array_unique($found[0] ?? []));
        if ($markers === []) {
            return ['value' => null, 'status' => 'NOT_DETECTED', 'origin' => 'lexical_scan', 'matched_markers' => []];
        }
        return [
            'value' => null,
            'status' => 'SCOPE_UNRESOLVED',
            'origin' => 'lexical_scan',
            'matched_markers' => $markers,
        ];
    }

    /** @return list<array{text:string,origin:string,status:string}> */
    private function detectConditionClauses(string $text): array
    {
        $clauses = preg_split('/(?<=[.!?;])\s+/u', trim($text)) ?: [];
        $markers = '/(?<!\p{L})(?:если|когда|при условии|в случае если|при|unless|if|when|provided that)(?!\p{L})/iu';
        $result = [];
        foreach ($clauses as $clause) {
            if (preg_match($markers, $clause) === 1) {
                $result[] = [
                    'text' => trim($clause),
                    'origin' => 'lexical_marker_candidate',
                    'status' => 'SCOPE_UNVERIFIED',
                ];
            }
        }
        return $result;
    }

    /**
     * @param list<string> $terms
     * @param array<string,mixed> $definitions
     * @return list<array{term:string,definition:?string,status:string,origin:string}>
     */
    private function interpretTerms(array $terms, array $definitions): array
    {
        $result = [];
        foreach ($terms as $term) {
            $definition = $this->stringOrNull($definitions[$term] ?? null);
            $result[] = [
                'term' => $term,
                'definition' => $definition,
                'status' => $definition === null ? 'UNRESOLVED' : 'CONTEXT_DEFINITION_PROVIDED_UNVERIFIED',
                'origin' => $definition === null ? 'no_definition_in_invocation' : 'invocation_context',
            ];
        }
        return $result;
    }
}
