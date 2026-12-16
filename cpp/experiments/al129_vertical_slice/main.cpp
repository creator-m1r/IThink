#include <algorithm>
#include <cmath>
#include <cstddef>
#include <iomanip>
#include <iostream>
#include <set>
#include <stdexcept>
#include <string>
#include <type_traits>
#include <vector>

namespace ithink::al129 {

constexpr double kTolerance = 1e-10;

struct WorldState {
    double position_m{};
    double velocity_m_per_s{};
};

struct Action {
    double force_n{};
    double duration_s{};
};

struct DynamicsModel {
    std::string version;
    double mass_kg{};
    double damping_n_s_per_m{};
};

struct ForecastRecord {
    // Forecasts are append-only evidence: their fields cannot be reassigned after creation.
    const std::string episode_id;
    const std::string model_version;
    const WorldState initial_state;
    const Action action;
    const WorldState predicted_state;
    const std::string target_definition{"position_and_velocity_after_action"};
};

static_assert(!std::is_copy_assignable_v<ForecastRecord>,
              "ForecastRecord must remain immutable after creation");

struct ObservedOutcome {
    std::string episode_id;
    WorldState observed_state;
    std::string source{"synthetic_test_plant"};
};

struct Episode {
    std::string id;
    WorldState initial_state;
    Action action;
};

struct Residual {
    std::string episode_id;
    double position_m{};
    double velocity_m_per_s{};
};

struct LearningCandidate {
    std::string candidate_id;
    std::string parent_model_version;
    double proposed_damping_n_s_per_m{};
    std::vector<std::string> training_episode_ids;
    double baseline_holdout_mae_velocity{};
    double candidate_holdout_mae_velocity{};
    bool holdout_passed{};
};

enum class GovernanceDecision { Pending, Denied, Approved };

struct AdmissionResult {
    DynamicsModel model;
    bool changed{};
};

void require(bool condition, const std::string& message) {
    if (!condition) throw std::runtime_error(message);
}

bool close(double a, double b, double tolerance = kTolerance) {
    return std::abs(a - b) <= tolerance;
}

void validate_model(const DynamicsModel& model) {
    require(!model.version.empty(), "model version is required");
    require(std::isfinite(model.mass_kg) && model.mass_kg > 0.0,
            "mass must be finite and positive");
    require(std::isfinite(model.damping_n_s_per_m) && model.damping_n_s_per_m >= 0.0,
            "damping must be finite and non-negative");
}

void validate_episode(const Episode& episode) {
    require(!episode.id.empty(), "episode id is required");
    require(std::isfinite(episode.initial_state.position_m), "initial position must be finite");
    require(std::isfinite(episode.initial_state.velocity_m_per_s), "initial velocity must be finite");
    require(std::isfinite(episode.action.force_n), "force must be finite");
    require(std::isfinite(episode.action.duration_s) && episode.action.duration_s > 0.0,
            "action duration must be finite and positive");
}

// Semi-implicit Euler transition. The integrator is deliberately explicit and shared
// by the predictor and synthetic plant; the experiment isolates damping-model mismatch.
WorldState transition(const DynamicsModel& model, const WorldState& state, const Action& action) {
    validate_model(model);
    require(std::isfinite(state.position_m) && std::isfinite(state.velocity_m_per_s),
            "state must be finite");
    require(std::isfinite(action.force_n), "force must be finite");
    require(std::isfinite(action.duration_s) && action.duration_s > 0.0,
            "duration must be finite and positive");

    const double acceleration =
        (action.force_n - model.damping_n_s_per_m * state.velocity_m_per_s) / model.mass_kg;
    const double next_velocity = state.velocity_m_per_s + acceleration * action.duration_s;
    const double next_position = state.position_m + next_velocity * action.duration_s;
    return {next_position, next_velocity};
}

ForecastRecord forecast(const DynamicsModel& model, const Episode& episode) {
    validate_episode(episode);
    return {episode.id, model.version, episode.initial_state, episode.action,
            transition(model, episode.initial_state, episode.action)};
}

ObservedOutcome observe_synthetic_plant(const DynamicsModel& plant, const Episode& episode) {
    validate_model(plant);
    validate_episode(episode);

    // Independent test-plant implementation: deliberately does not call transition().
    // This reduces the risk that predictor and synthetic ground truth share one code-path bug.
    const double damping_force = plant.damping_n_s_per_m * episode.initial_state.velocity_m_per_s;
    const double net_force = episode.action.force_n - damping_force;
    const double acceleration = net_force / plant.mass_kg;
    const double velocity_change = acceleration * episode.action.duration_s;
    const double observed_velocity = episode.initial_state.velocity_m_per_s + velocity_change;
    const double displacement = observed_velocity * episode.action.duration_s;
    const double observed_position = episode.initial_state.position_m + displacement;

    return {episode.id, {observed_position, observed_velocity}, "synthetic_test_plant"};
}

Residual compare(const ForecastRecord& forecast_record, const ObservedOutcome& outcome) {
    require(forecast_record.episode_id == outcome.episode_id,
            "forecast and outcome episode IDs are not comparable");
    require(forecast_record.target_definition == "position_and_velocity_after_action",
            "forecast target definition is unsupported");
    require(outcome.source == "synthetic_test_plant", "observation source is not declared");
    return {forecast_record.episode_id,
            outcome.observed_state.position_m - forecast_record.predicted_state.position_m,
            outcome.observed_state.velocity_m_per_s - forecast_record.predicted_state.velocity_m_per_s};
}

std::vector<Residual> diagnose_residuals(const std::vector<ForecastRecord>& forecasts,
                                         const std::vector<ObservedOutcome>& outcomes) {
    require(forecasts.size() == outcomes.size(), "forecast/outcome cardinality mismatch");
    std::vector<Residual> residuals;
    residuals.reserve(forecasts.size());
    for (std::size_t i = 0; i < forecasts.size(); ++i) {
        residuals.push_back(compare(forecasts[i], outcomes[i]));
    }
    return residuals;
}

// Least-squares estimate for the specified model family:
// m * dv/dt = F - b*v. This does not discover the model family; it estimates b
// only after the diagnostic hypothesis has selected this candidate family.
double estimate_damping(const DynamicsModel& baseline,
                        const std::vector<Episode>& training,
                        const std::vector<ObservedOutcome>& outcomes) {
    require(training.size() == outcomes.size() && !training.empty(),
            "training episodes and outcomes must be non-empty and aligned");
    double numerator = 0.0;
    double denominator = 0.0;
    std::set<std::string> ids;

    for (std::size_t i = 0; i < training.size(); ++i) {
        validate_episode(training[i]);
        require(training[i].id == outcomes[i].episode_id, "training outcome ID mismatch");
        require(ids.insert(training[i].id).second, "duplicate training episode ID");
        const double velocity = training[i].initial_state.velocity_m_per_s;
        require(std::abs(velocity) > kTolerance,
                "training episode has insufficient velocity excitation for damping estimate");
        const double observed_acceleration =
            (outcomes[i].observed_state.velocity_m_per_s - velocity) /
            training[i].action.duration_s;
        const double force_after_inertia =
            training[i].action.force_n - baseline.mass_kg * observed_acceleration;
        numerator += velocity * force_after_inertia;
        denominator += velocity * velocity;
    }

    require(denominator > kTolerance, "training data do not identify damping");
    const double estimate = numerator / denominator;
    require(std::isfinite(estimate) && estimate >= 0.0,
            "estimated damping is invalid under the declared non-negative model family");
    return estimate;
}

double mean_absolute_velocity_error(const DynamicsModel& model,
                                    const std::vector<Episode>& episodes,
                                    const std::vector<ObservedOutcome>& outcomes) {
    require(episodes.size() == outcomes.size() && !episodes.empty(),
            "holdout episodes and outcomes must be non-empty and aligned");
    double total = 0.0;
    for (std::size_t i = 0; i < episodes.size(); ++i) {
        require(episodes[i].id == outcomes[i].episode_id, "holdout outcome ID mismatch");
        const auto predicted = transition(model, episodes[i].initial_state, episodes[i].action);
        total += std::abs(outcomes[i].observed_state.velocity_m_per_s - predicted.velocity_m_per_s);
    }
    return total / static_cast<double>(episodes.size());
}

LearningCandidate build_candidate(const DynamicsModel& baseline,
                                  const std::vector<Episode>& training,
                                  const std::vector<ObservedOutcome>& training_outcomes,
                                  const std::vector<Episode>& holdout,
                                  const std::vector<ObservedOutcome>& holdout_outcomes) {
    std::set<std::string> training_ids;
    std::set<std::string> holdout_ids;
    for (const auto& episode : training) training_ids.insert(episode.id);
    for (const auto& episode : holdout) holdout_ids.insert(episode.id);
    for (const auto& id : training_ids)
        require(!holdout_ids.contains(id), "data leakage: training and holdout IDs overlap");

    const double proposed = estimate_damping(baseline, training, training_outcomes);
    DynamicsModel candidate_model{"candidate", baseline.mass_kg, proposed};
    const double baseline_error =
        mean_absolute_velocity_error(baseline, holdout, holdout_outcomes);
    const double candidate_error =
        mean_absolute_velocity_error(candidate_model, holdout, holdout_outcomes);

    std::vector<std::string> ids;
    ids.reserve(training.size());
    for (const auto& episode : training) ids.push_back(episode.id);

    return {"AL129-CANDIDATE-001", baseline.version, proposed, ids,
            baseline_error, candidate_error,
            candidate_error + kTolerance < baseline_error};
}

AdmissionResult apply_governed_candidate(const DynamicsModel& active,
                                         const LearningCandidate& candidate,
                                         GovernanceDecision decision) {
    validate_model(active);
    require(candidate.parent_model_version == active.version,
            "candidate parent version does not match active model");
    if (decision != GovernanceDecision::Approved || !candidate.holdout_passed) {
        return {active, false};
    }
    DynamicsModel admitted = active;
    admitted.version = active.version + ".1";
    admitted.damping_n_s_per_m = candidate.proposed_damping_n_s_per_m;
    validate_model(admitted);
    return {admitted, true};
}

std::vector<Episode> make_training_episodes() {
    return {
        {"TRAIN-01", {0.0, 1.0}, {0.0, 1.0}},
        {"TRAIN-02", {0.0, 2.0}, {1.0, 0.5}},
        {"TRAIN-03", {1.0, 3.0}, {2.0, 0.25}},
        {"TRAIN-04", {-1.0, 4.0}, {0.0, 0.2}}
    };
}

std::vector<Episode> make_holdout_episodes() {
    return {
        {"HOLDOUT-01", {2.0, 1.5}, {0.5, 0.75}},
        {"HOLDOUT-02", {-2.0, 2.5}, {1.5, 0.4}},
        {"HOLDOUT-03", {4.0, 5.0}, {3.0, 0.1}}
    };
}

std::vector<ObservedOutcome> observe_all(const DynamicsModel& plant,
                                         const std::vector<Episode>& episodes) {
    std::vector<ObservedOutcome> outcomes;
    outcomes.reserve(episodes.size());
    for (const auto& episode : episodes) outcomes.push_back(observe_synthetic_plant(plant, episode));
    return outcomes;
}

void test_invalid_duration_is_rejected() {
    bool rejected = false;
    try {
        (void)transition({"v1", 2.0, 0.0}, {0.0, 1.0}, {0.0, 0.0});
    } catch (const std::runtime_error&) { rejected = true; }
    require(rejected, "zero-duration action was not rejected");
}

void test_forecast_outcome_mismatch_is_rejected() {
    const ForecastRecord f{"A", "v1", {0.0, 1.0}, {0.0, 1.0}, {1.0, 1.0}};
    const ObservedOutcome o{"B", {1.0, 1.0}, "synthetic_test_plant"};
    bool rejected = false;
    try { (void)compare(f, o); } catch (const std::runtime_error&) { rejected = true; }
    require(rejected, "non-comparable episode IDs were accepted");
}

void test_non_identifiable_training_is_rejected() {
    const DynamicsModel baseline{"v1", 2.0, 0.0};
    const std::vector<Episode> training{{"ZERO-V", {0.0, 0.0}, {0.0, 1.0}}};
    const DynamicsModel plant{"plant", 2.0, 0.5};
    bool rejected = false;
    try { (void)estimate_damping(baseline, training, observe_all(plant, training)); }
    catch (const std::runtime_error&) { rejected = true; }
    require(rejected, "unidentifiable zero-velocity episode was accepted");
}

void test_training_holdout_overlap_is_rejected() {
    const DynamicsModel baseline{"v1", 2.0, 0.0};
    const DynamicsModel plant{"plant", 2.0, 0.5};
    const std::vector<Episode> training{{"DUPLICATE-ID", {0.0, 1.0}, {0.0, 1.0}}};
    const std::vector<Episode> holdout{{"DUPLICATE-ID", {0.0, 2.0}, {0.0, 1.0}}};
    bool rejected = false;
    try {
        (void)build_candidate(baseline, training, observe_all(plant, training),
                              holdout, observe_all(plant, holdout));
    } catch (const std::runtime_error&) { rejected = true; }
    require(rejected, "overlapping train/holdout episode IDs were accepted");
}

void test_stale_candidate_parent_is_rejected() {
    const DynamicsModel active{"baseline-v2", 2.0, 0.0};
    LearningCandidate candidate{"candidate", "baseline-v1", 0.5, {"T1"}, 0.5, 0.0, true};
    bool rejected = false;
    try { (void)apply_governed_candidate(active, candidate, GovernanceDecision::Approved); }
    catch (const std::runtime_error&) { rejected = true; }
    require(rejected, "candidate based on stale parent version was accepted");
}

void test_failed_holdout_candidate_cannot_be_admitted() {
    const DynamicsModel active{"baseline-v1", 2.0, 0.0};
    LearningCandidate candidate{"candidate", "baseline-v1", 0.5, {"T1"}, 0.1, 0.2, false};
    const auto result = apply_governed_candidate(active, candidate, GovernanceDecision::Approved);
    require(!result.changed && result.model.version == active.version,
            "candidate failing holdout was admitted despite approval");
}

void test_governance_denial_preserves_active_model() {
    const DynamicsModel active{"baseline-v1", 2.0, 0.0};
    LearningCandidate candidate{"candidate", "baseline-v1", 0.5, {"T1"}, 0.5, 0.0, true};
    const auto result = apply_governed_candidate(active, candidate, GovernanceDecision::Denied);
    require(!result.changed, "denied candidate changed active model");
    require(result.model.version == active.version, "denial changed model version");
    require(close(result.model.damping_n_s_per_m, active.damping_n_s_per_m),
            "denial changed active damping");
}

void test_pending_governance_preserves_active_model() {
    const DynamicsModel active{"baseline-v1", 2.0, 0.0};
    LearningCandidate candidate{"candidate", "baseline-v1", 0.5, {"T1"}, 0.5, 0.0, true};
    const auto result = apply_governed_candidate(active, candidate, GovernanceDecision::Pending);
    require(!result.changed && result.model.version == active.version,
            "pending candidate changed active model");
}

void test_approval_is_explicit_and_versioned() {
    const DynamicsModel active{"baseline-v1", 2.0, 0.0};
    LearningCandidate candidate{"candidate", "baseline-v1", 0.5, {"T1"}, 0.5, 0.0, true};
    const auto result = apply_governed_candidate(active, candidate, GovernanceDecision::Approved);
    require(result.changed, "explicit approval did not admit passing candidate");
    require(result.model.version == "baseline-v1.1", "admission did not create a new model version");
    require(close(result.model.damping_n_s_per_m, 0.5), "admitted parameter is incorrect");
}

void run_tests() {
    test_invalid_duration_is_rejected();
    test_forecast_outcome_mismatch_is_rejected();
    test_non_identifiable_training_is_rejected();
    test_training_holdout_overlap_is_rejected();
    test_stale_candidate_parent_is_rejected();
    test_failed_holdout_candidate_cannot_be_admitted();
    test_governance_denial_preserves_active_model();
    test_pending_governance_preserves_active_model();
    test_approval_is_explicit_and_versioned();
}

void run_experiment() {
    const DynamicsModel active{"baseline-v1", 2.0, 0.0};
    const DynamicsModel synthetic_plant{"synthetic-plant-v1", 2.0, 0.5};
    const auto training = make_training_episodes();
    const auto holdout = make_holdout_episodes();
    const auto training_outcomes = observe_all(synthetic_plant, training);
    const auto holdout_outcomes = observe_all(synthetic_plant, holdout);

    std::vector<ForecastRecord> forecasts;
    forecasts.reserve(training.size());
    for (const auto& episode : training) forecasts.push_back(forecast(active, episode));
    const auto residuals = diagnose_residuals(forecasts, training_outcomes);
    const auto candidate = build_candidate(active, training, training_outcomes, holdout, holdout_outcomes);

    const auto pending = apply_governed_candidate(active, candidate, GovernanceDecision::Pending);

    std::cout << std::fixed << std::setprecision(6);
    std::cout << "IThink AL-129 vertical slice — deterministic synthetic experiment\n";
    std::cout << "Active model: " << active.version << ", mass=" << active.mass_kg
              << " kg, damping=" << active.damping_n_s_per_m << " N*s/m\n";
    std::cout << "Training episodes: " << training.size()
              << "; locked holdout episodes: " << holdout.size() << "\n";
    std::cout << "Residuals (observed - forecast):\n";
    for (const auto& residual : residuals) {
        std::cout << "  " << residual.episode_id << ": dx=" << residual.position_m
                  << " m, dv=" << residual.velocity_m_per_s << " m/s\n";
    }
    std::cout << "Candidate: " << candidate.candidate_id
              << ", proposed damping=" << candidate.proposed_damping_n_s_per_m << " N*s/m\n";
    std::cout << "Holdout MAE velocity: baseline=" << candidate.baseline_holdout_mae_velocity
              << ", candidate=" << candidate.candidate_holdout_mae_velocity << " m/s\n";
    std::cout << "Holdout gate: " << (candidate.holdout_passed ? "PASS" : "FAIL") << "\n";
    std::cout << "Governance: PENDING; active model changed=" << (pending.changed ? "yes" : "no") << "\n";
    std::cout << "Scope: synthetic deterministic plant; no physical measurements; no generalization claim.\n";

    require(candidate.holdout_passed, "candidate did not improve locked holdout");
    require(close(candidate.proposed_damping_n_s_per_m, 0.5, 1e-8),
            "candidate estimate differs from synthetic plant parameter");
    require(!pending.changed && pending.model.version == active.version,
            "pending governance unexpectedly changed active model");
}

} // namespace ithink::al129

int main() {
    try {
        ithink::al129::run_tests();
        std::cout << "Contract, leakage and governance tests: PASS (9/9)\n";
        ithink::al129::run_experiment();
        std::cout << "Vertical slice: PASS\n";
        return 0;
    } catch (const std::exception& error) {
        std::cerr << "FAIL: " << error.what() << '\n';
        return 1;
    }
}
