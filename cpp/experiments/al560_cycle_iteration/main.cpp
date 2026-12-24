#include <algorithm>
#include <cctype>
#include <cmath>
#include <cstdint>
#include <iostream>
#include <stdexcept>
#include <string>
#include <utility>
#include <vector>

namespace ithink::al560 {

enum class IterationStatus {
    Continue, CloseComplete, CloseNoValue, Wait, Blocked,
    BlockedResource, NeedsAssessment, IterationLimitReached,
    CycleTerminal, InvalidInput
};

struct Cycle {
    std::string cycle_id;
    std::string lifecycle_state;
    std::uint64_t iteration{};
    std::uint64_t maximum_iterations{};
};

struct Signals {
    bool completion_criteria_satisfied{};
    bool has_unresolved_questions{};
    bool has_unmet_criteria{};
    std::string new_event_id;
    std::string last_processed_event_id;
};

struct Estimate {
    std::string status;
    double expected_information_value{};
    double expected_compute_cost{};
    double remaining_resource_budget{};
    std::string calibration_ref;
    std::string common_unit;
    std::string estimate_basis;
};

struct IterationDecision {
    IterationStatus status{IterationStatus::InvalidInput};
    std::string reason_code;
    std::uint64_t next_iteration{};
    bool may_dispatch_work{};
    bool may_perform_external_effects{};
};

bool known_active_state(const std::string& state) {
    static const std::vector<std::string> active{
        "CREATED", "INTAKE", "QUALIFICATION", "ATTENTION", "CONTEXT_READY",
        "INTERPRETATION", "KNOWLEDGE_RETRIEVAL", "HYPOTHESIS_FORMATION",
        "REASONING", "VERIFICATION", "DECISION_GATE", "ACTION_OR_RESPONSE",
        "OUTCOME_RECONCILIATION", "LEARNING_REVIEW", "RESEARCH_REQUIRED",
        "INTERRUPTED", "SUSPENDED", "DEGRADED", "PARTIAL"
    };
    return std::find(active.begin(), active.end(), state) != active.end();
}

bool blank(const std::string& value) {
    return value.empty() || std::all_of(value.begin(), value.end(), [](unsigned char ch) {
        return std::isspace(ch) != 0;
    });
}

IterationDecision decide_iteration(const Cycle& cycle,
                                   const Signals& signals,
                                   const Estimate& estimate) {
    const auto finish = [](IterationStatus status, std::string reason,
                           std::uint64_t next) {
        return IterationDecision{status, std::move(reason), next, false, false};
    };

    if (blank(cycle.cycle_id) || blank(cycle.lifecycle_state) ||
        cycle.iteration == 0 || cycle.maximum_iterations == 0 ||
        cycle.iteration > cycle.maximum_iterations ||
        (!signals.new_event_id.empty() && blank(signals.new_event_id)) ||
        (!signals.last_processed_event_id.empty() && blank(signals.last_processed_event_id))) {
        return finish(IterationStatus::InvalidInput, "CYCLE_ID_OR_ITERATION_INVALID", 0);
    }
    if (cycle.lifecycle_state == "COMPLETE" ||
        cycle.lifecycle_state == "FAILED" ||
        cycle.lifecycle_state == "CANCELLED") {
        return finish(IterationStatus::CycleTerminal, "CYCLE_ALREADY_TERMINAL", cycle.iteration);
    }
    if (cycle.lifecycle_state == "BLOCKED") {
        return finish(IterationStatus::Blocked, "CYCLE_BLOCKED_BY_CANONICAL_OWNER", cycle.iteration);
    }
    if (signals.completion_criteria_satisfied) {
        return finish(IterationStatus::CloseComplete, "COMPLETION_CRITERIA_SATISFIED", cycle.iteration);
    }
    if (cycle.lifecycle_state == "WAITING_FOR_INPUT") {
        return finish(IterationStatus::Wait, "CYCLE_WAITING_FOR_REQUIRED_INPUT", cycle.iteration);
    }
    if (!known_active_state(cycle.lifecycle_state)) {
        return finish(IterationStatus::InvalidInput,
                      "CYCLE_LIFECYCLE_STATE_UNSUPPORTED", cycle.iteration);
    }
    if (cycle.iteration >= cycle.maximum_iterations) {
        return finish(IterationStatus::IterationLimitReached, "MAXIMUM_ITERATIONS_REACHED", cycle.iteration);
    }

    const bool fresh_event = !signals.new_event_id.empty() &&
        signals.new_event_id != signals.last_processed_event_id;
    if (!signals.has_unresolved_questions && !signals.has_unmet_criteria && !fresh_event) {
        return finish(IterationStatus::CloseNoValue,
                      "NO_OPEN_QUESTION_CRITERION_OR_FRESH_EVENT", cycle.iteration);
    }
    if (estimate.status != "CALIBRATED" ||
        !std::isfinite(estimate.expected_information_value) ||
        !std::isfinite(estimate.expected_compute_cost) ||
        !std::isfinite(estimate.remaining_resource_budget) ||
        estimate.expected_information_value < 0.0 ||
        estimate.expected_compute_cost < 0.0 ||
        estimate.remaining_resource_budget < 0.0 ||
        blank(estimate.calibration_ref) || blank(estimate.common_unit) ||
        blank(estimate.estimate_basis)) {
        return finish(IterationStatus::NeedsAssessment,
                      "ITERATION_VALUE_ESTIMATE_NOT_CALIBRATED_OR_INCOMPLETE",
                      cycle.iteration);
    }
    if (estimate.expected_compute_cost > estimate.remaining_resource_budget) {
        return finish(IterationStatus::BlockedResource,
                      "ITERATION_COST_EXCEEDS_REMAINING_BUDGET", cycle.iteration);
    }
    if (estimate.expected_information_value <= estimate.expected_compute_cost) {
        return finish(IterationStatus::CloseNoValue,
                      "EXPECTED_INFORMATION_VALUE_NOT_GREATER_THAN_COST",
                      cycle.iteration);
    }
    return finish(IterationStatus::Continue,
                  "OPEN_OBLIGATION_AND_POSITIVE_CALIBRATED_NET_VALUE",
                  cycle.iteration + 1);
}

} // namespace ithink::al560

int main() {
    using namespace ithink::al560;
    const Cycle cycle{"cycle:iteration:001", "LEARNING_REVIEW", 2, 8};
    const Signals signals{false, true, false, "", ""};
    const Estimate estimate{"CALIBRATED", 8.0, 3.0, 10.0,
                             "AL507:calibration:fixture",
                             "normalized_compute_value_v1",
                             "AL045:metareasoning:fixture"};
    const auto decision = decide_iteration(cycle, signals, estimate);
    if (decision.status != IterationStatus::Continue ||
        decision.next_iteration != 3 || decision.may_dispatch_work ||
        decision.may_perform_external_effects) {
        throw std::runtime_error("valid iteration admission failed");
    }
    auto terminal = cycle;
    terminal.lifecycle_state = "CANCELLED";
    if (decide_iteration(terminal, signals, estimate).status != IterationStatus::CycleTerminal)
        throw std::runtime_error("terminal cycle was continued");
    auto limit = cycle;
    limit.iteration = 8;
    if (decide_iteration(limit, signals, estimate).status != IterationStatus::IterationLimitReached)
        throw std::runtime_error("iteration limit was not enforced");
    auto no_obligation = signals;
    no_obligation.has_unresolved_questions = false;
    if (decide_iteration(cycle, no_obligation, estimate).status != IterationStatus::CloseNoValue)
        throw std::runtime_error("empty cycle was needlessly continued");
    auto unknown = estimate;
    unknown.status = "UNKNOWN";
    if (decide_iteration(cycle, signals, unknown).status != IterationStatus::NeedsAssessment)
        throw std::runtime_error("unknown estimate was treated as calibrated");
    auto over_budget = estimate;
    over_budget.expected_compute_cost = 11.0;
    if (decide_iteration(cycle, signals, over_budget).status != IterationStatus::BlockedResource)
        throw std::runtime_error("over-budget iteration was admitted");
    std::cout << "AL560.30 iteration gate: PASS (6 assertions)\n";
    return 0;
}
