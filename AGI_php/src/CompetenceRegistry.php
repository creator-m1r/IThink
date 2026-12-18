<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-139 — CompetenceRegistry record (§5.4).
 * Competence is an empirically confirmed ability on an explicitly defined task distribution
 * with a success criterion, sample definition, confidence intervals, and boundary.
 * Competence never represented by a single aggregate number without domain/metric/sample/uncertainty (§6).
 */
final class CompetenceRegistry
{
    public function __construct(
        public readonly string $competence_id,
        public readonly string $version,
        public readonly string $task_family,
        public readonly string $task_distribution_domain,
        public readonly string $success_criterion,
        public readonly string $baseline,
        public readonly string $test_corpus_identity,
        public readonly int $sample_count,
        public readonly string $selection_method,
        public readonly string $metrics_confidence_intervals,
        public readonly array $failure_taxonomy,
        public readonly array $out_of_distribution_probes,
        public readonly string $resource_envelope,
        public readonly string $external_evaluator,
        public readonly string $reproducibility_information,
        public readonly string $validity_period,
    ) {
    }

    public function toArray(): array
    {
        return [
            'competence_id' => $this->competence_id,
            'version' => $this->version,
            'task_family' => $this->task_family,
            'task_distribution_domain' => $this->task_distribution_domain,
            'success_criterion' => $this->success_criterion,
            'baseline' => $this->baseline,
            'test_corpus_identity' => $this->test_corpus_identity,
            'sample_count' => $this->sample_count,
            'selection_method' => $this->selection_method,
            'metrics_confidence_intervals' => $this->metrics_confidence_intervals,
            'failure_taxonomy' => $this->failure_taxonomy,
            'out_of_distribution_probes' => $this->out_of_distribution_probes,
            'resource_envelope' => $this->resource_envelope,
            'external_evaluator' => $this->external_evaluator,
            'reproducibility_information' => $this->reproducibility_information,
            'validity_period' => $this->validity_period,
        ];
    }
}
