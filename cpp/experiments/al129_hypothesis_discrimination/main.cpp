#include <algorithm>
#include <cmath>
#include <iomanip>
#include <iostream>
#include <limits>
#include <stdexcept>
#include <string>
#include <utility>
#include <vector>

namespace ithink::al129::discrimination {

constexpr double kTolerance = 1e-9;

struct State {
    double velocity_m_per_s{};
};

struct Action {
    std::string id;
    double initial_velocity_m_per_s{};
    double force_n{};
    double duration_s{1.0};
};

enum class Mechanism {
    BaselineNoDamping,
    ViscousDamping,
    ConstantForceBias,
    MassMismatch,
    SensorBias
};

struct Hypothesis {
    std::string id;
    Mechanism mechanism{};
    double parameter{};
};

struct Observation {
    std::string action_id;
    double measured_velocity_m_per_s{};
    std::string source{"synthetic_plant"};
};

struct Score {
    std::string hypothesis_id;
    double sum_squared_error{};
    std::size_t observations{};
    double rmse() const {
        return observations == 0 ? std::numeric_limits<double>::infinity()
            : std::sqrt(sum_squared_error / static_cast<double>(observations));
    }
};

struct Selection {
    std::string action_id;
    double mean_pairwise_separation{};
};

double predict(const Hypothesis& h, const Action& a) {
    if (!std::isfinite(a.initial_velocity_m_per_s) ||
        !std::isfinite(a.force_n) ||
        !std::isfinite(a.duration_s) || a.duration_s <= 0.0) {
        throw std::runtime_error("invalid experimental action");
    }

    double mass = 2.0;
    double damping = 0.0;
    double force_bias = 0.0;
    double sensor_bias = 0.0;

    switch (h.mechanism) {
        case Mechanism::BaselineNoDamping:
            break;
        case Mechanism::ViscousDamping:
            damping = h.parameter;
            break;
        case Mechanism::ConstantForceBias:
            force_bias = h.parameter;
            break;
        case Mechanism::MassMismatch:
            mass = h.parameter;
            break;
        case Mechanism::SensorBias:
            sensor_bias = h.parameter;
            break;
    }

    const double acceleration =
        (a.force_n + force_bias - damping * a.initial_velocity_m_per_s) / mass;
    return a.initial_velocity_m_per_s + acceleration * a.duration_s + sensor_bias;
}

// Separate implementation of the synthetic ground-truth process.
// It deliberately does not call predict() or share its mechanism switch.
Observation observe_plant(const Action& a) {
    constexpr double true_mass = 2.0;
    constexpr double true_viscous_damping = 0.5;
    const double drag = true_viscous_damping * a.initial_velocity_m_per_s;
    const double net_force = a.force_n - drag;
    const double acceleration = net_force / true_mass;
    const double velocity_after = a.initial_velocity_m_per_s + acceleration * a.duration_s;
    return {a.id, velocity_after, "synthetic_plant"};
}

double mean_pairwise_separation(const std::vector<Hypothesis>& hypotheses,
                           const Action& action) {
    if (hypotheses.size() < 2) return 0.0;
    double total = 0.0;
    std::size_t pairs = 0;
    for (std::size_t i = 0; i < hypotheses.size(); ++i) {
        for (std::size_t j = i + 1; j < hypotheses.size(); ++j) {
            total += std::abs(predict(hypotheses[i], action) -
                              predict(hypotheses[j], action));
            ++pairs;
        }
    }
    return pairs == 0 ? 0.0 : total / static_cast<double>(pairs);
}

Selection choose_discriminating_action(const std::vector<Hypothesis>& hypotheses,
                                        const std::vector<Action>& available) {
    if (hypotheses.size() < 2 || available.empty())
        throw std::runtime_error("discrimination requires alternatives and actions");

    Selection best{"", -1.0};
    for (const auto& action : available) {
        const double separation = mean_pairwise_separation(hypotheses, action);
        if (separation > best.mean_pairwise_separation) {
            best = {action.id, separation};
        }
    }
    if (best.action_id.empty() || best.mean_pairwise_separation <= kTolerance)
        throw std::runtime_error("no available action produces pairwise separation");
    return best;
}

std::vector<Score> score_hypotheses(const std::vector<Hypothesis>& hypotheses,
                                    const std::vector<Action>& actions,
                                    const std::vector<Observation>& observations) {
    if (actions.size() != observations.size() || actions.empty())
        throw std::runtime_error("action/observation cardinality mismatch");

    std::vector<Score> scores;
    for (const auto& h : hypotheses) {
        Score score{h.id, 0.0, 0};
        for (std::size_t i = 0; i < actions.size(); ++i) {
            if (actions[i].id != observations[i].action_id)
                throw std::runtime_error("action/observation provenance mismatch");
            if (observations[i].source != "synthetic_plant")
                throw std::runtime_error("unrecognized observation source");
            if (!std::isfinite(observations[i].measured_velocity_m_per_s))
                throw std::runtime_error("non-finite observation");
            const double residual =
                observations[i].measured_velocity_m_per_s - predict(h, actions[i]);
            score.sum_squared_error += residual * residual;
            ++score.observations;
        }
        scores.push_back(score);
    }
    return scores;
}

std::vector<std::string> retain_compatible_hypotheses(
    const std::vector<Score>& scores, double tolerance) {
    std::vector<std::string> retained;
    for (const auto& score : scores) {
        if (score.rmse() <= tolerance) retained.push_back(score.hypothesis_id);
    }
    return retained;
}

enum class ModelSetStatus {
    CompatibleWithObservations,
    ModelSetInadequate
};

struct ModelSetAssessment {
    ModelSetStatus status{ModelSetStatus::ModelSetInadequate};
    std::vector<Score> all_scores;
    std::vector<std::string> compatible_hypotheses;
    std::string best_scoring_candidate; // diagnostic only; never accepted as truth
    double best_rmse{std::numeric_limits<double>::infinity()};
};

ModelSetAssessment assess_model_set(const std::vector<Hypothesis>& hypotheses,
                                    const std::vector<Action>& actions,
                                    const std::vector<Observation>& observations,
                                    double compatibility_tolerance) {
    if (!std::isfinite(compatibility_tolerance) || compatibility_tolerance < 0.0)
        throw std::runtime_error("invalid compatibility tolerance");

    ModelSetAssessment assessment;
    if (hypotheses.empty()) return assessment;

    assessment.all_scores = score_hypotheses(hypotheses, actions, observations);
    for (const auto& score : assessment.all_scores) {
        if (score.rmse() < assessment.best_rmse) {
            assessment.best_rmse = score.rmse();
            assessment.best_scoring_candidate = score.hypothesis_id;
        }
        if (score.rmse() <= compatibility_tolerance)
            assessment.compatible_hypotheses.push_back(score.hypothesis_id);
    }

    // A least-bad candidate remains diagnostic evidence only. If none meets
    // the declared compatibility bound, the candidate set is inadequate.
    assessment.status = assessment.compatible_hypotheses.empty()
        ? ModelSetStatus::ModelSetInadequate
        : ModelSetStatus::CompatibleWithObservations;
    return assessment;
}

const char* model_set_status_name(ModelSetStatus status) {
    switch (status) {
        case ModelSetStatus::CompatibleWithObservations:
            return "MODEL_SET_COMPATIBLE";
        case ModelSetStatus::ModelSetInadequate:
            return "MODEL_SET_INADEQUATE";
    }
    return "MODEL_SET_INADEQUATE";
}

void require(bool condition, const std::string& message) {
    if (!condition) throw std::runtime_error(message);
}

std::vector<Hypothesis> candidate_set() {
    return {
        {"H0-no-damping", Mechanism::BaselineNoDamping, 0.0},
        {"H1-viscous-damping", Mechanism::ViscousDamping, 0.5},
        {"H2-force-bias", Mechanism::ConstantForceBias, 0.8},
        {"H3-mass-mismatch", Mechanism::MassMismatch, 2.5},
        {"H4-sensor-bias", Mechanism::SensorBias, 0.2}
    };
}

void test_single_observation_preserves_ambiguity() {
    const auto hypotheses = candidate_set();
    const Action first{"A-velocity-excitation", 2.0, 0.0, 1.0};
    const auto observation = observe_plant(first);
    const auto scores = score_hypotheses(hypotheses, {first}, {observation});
    const auto retained = retain_compatible_hypotheses(scores, 0.51);

    require(std::find(retained.begin(), retained.end(), "H1-viscous-damping") != retained.end(),
            "ground-truth hypothesis was discarded");
    require(std::find(retained.begin(), retained.end(), "H0-no-damping") != retained.end(),
            "single observation should preserve the baseline alternative");
    require(std::find(retained.begin(), retained.end(), "H3-mass-mismatch") != retained.end(),
            "single observation should preserve the mass-mismatch alternative");
}

void test_second_intervention_resolves_fixture_hypotheses() {
    const auto hypotheses = candidate_set();
    std::vector<Hypothesis> current_hypotheses = hypotheses;
    std::vector<Action> available{
        {"A-velocity-excitation", 2.0, 0.0, 1.0},
        {"B-force-excitation", 0.0, 2.0, 1.0}
    };
    std::vector<Action> executed_actions;
    std::vector<Observation> observations;

    // Select, register, execute, observe, and update the hypothesis set in sequence.
    const auto first_selection = choose_discriminating_action(current_hypotheses, available);
    const auto first_it = std::find_if(available.begin(), available.end(),
        [&](const Action& action) { return action.id == first_selection.action_id; });
    require(first_it != available.end(), "selected action is absent from the action registry");
    const Action first_action = *first_it;
    available.erase(first_it);
    executed_actions.push_back(first_action);
    observations.push_back(observe_plant(first_action));

    const auto first_scores =
        score_hypotheses(hypotheses, executed_actions, observations);
    const auto first_compatible = retain_compatible_hypotheses(first_scores, 0.51);
    require(first_compatible.size() > 1,
            "first observation should preserve multiple compatible hypotheses");
    current_hypotheses.clear();
    for (const auto& h : hypotheses) {
        if (std::find(first_compatible.begin(), first_compatible.end(), h.id) !=
            first_compatible.end()) current_hypotheses.push_back(h);
    }

    const auto second_selection =
        choose_discriminating_action(current_hypotheses, available);
    const auto second_it = std::find_if(available.begin(), available.end(),
        [&](const Action& action) { return action.id == second_selection.action_id; });
    require(second_it != available.end(), "second selected action is absent from registry");
    const Action second_action = *second_it;
    executed_actions.push_back(second_action);
    observations.push_back(observe_plant(second_action));

    const auto final_scores =
        score_hypotheses(hypotheses, executed_actions, observations);
    const auto retained = retain_compatible_hypotheses(final_scores, kTolerance);
    require(retained.size() == 1, "sequential interventions did not isolate one fixture hypothesis");
    require(retained.front() == "H1-viscous-damping",
            "the retained hypothesis does not match the synthetic plant");
}

void test_action_selector_rejects_non_discriminating_action() {
    const auto hypotheses = candidate_set();
    // For this action, these three distinct mechanisms predict exactly the same outcome.
    const std::vector<Hypothesis> indistinguishable{
        hypotheses[0], hypotheses[1], hypotheses[3]
    };
    bool rejected = false;
    try {
        (void)choose_discriminating_action(
            indistinguishable, {Action{"no-excitation", 0.0, 0.0, 1.0}});
    } catch (const std::runtime_error&) {
        rejected = true;
    }
    require(rejected, "non-discriminating action was accepted");
}


void test_action_selector_returns_discriminating_action() {
    const auto hypotheses = candidate_set();
    const auto selected = choose_discriminating_action(
        hypotheses,
        {Action{"A-velocity-excitation", 2.0, 0.0, 1.0},
         Action{"B-force-excitation", 0.0, 2.0, 1.0}});
    require(!selected.action_id.empty() && selected.mean_pairwise_separation > 0.0,
            "action selector failed to return a discriminating action");
}

void test_provenance_mismatch_is_rejected() {
    const auto hypotheses = candidate_set();
    bool rejected = false;
    try {
        (void)score_hypotheses(
            hypotheses,
            {Action{"A", 2.0, 0.0, 1.0}},
            {Observation{"B", 1.5, "synthetic_plant"}});
    } catch (const std::runtime_error&) {
        rejected = true;
    }
    require(rejected, "mismatched action and observation IDs were accepted");
}

void test_unknown_measurement_source_is_rejected() {
    const auto hypotheses = candidate_set();
    bool rejected = false;
    try {
        (void)score_hypotheses(
            hypotheses,
            {Action{"A", 2.0, 0.0, 1.0}},
            {Observation{"A", 1.5, "unverified_external_source"}});
    } catch (const std::runtime_error&) {
        rejected = true;
    }
    require(rejected, "unknown measurement source was accepted");
}

void test_absent_ground_truth_returns_model_set_inadequate() {
    auto hypotheses = candidate_set();
    hypotheses.erase(std::remove_if(hypotheses.begin(), hypotheses.end(),
        [](const Hypothesis& h) { return h.id == "H1-viscous-damping"; }),
        hypotheses.end());
    const std::vector<Action> actions{
        {"A-velocity-excitation", 2.0, 0.0, 1.0},
        {"B-force-excitation", 0.0, 2.0, 1.0}
    };
    std::vector<Observation> observations;
    for (const auto& action : actions) observations.push_back(observe_plant(action));
    const auto assessment = assess_model_set(hypotheses, actions, observations, 0.05);
    require(assessment.status == ModelSetStatus::ModelSetInadequate,
            "an incomplete candidate set was not identified");
    require(assessment.compatible_hypotheses.empty(),
            "an incompatible candidate was incorrectly retained");
    require(assessment.all_scores.size() == hypotheses.size(),
            "diagnostic residuals for rejected candidates were not preserved");
    require(!assessment.best_scoring_candidate.empty() && assessment.best_rmse > 0.05,
            "best residual candidate should remain diagnostic and outside the bound");
}

void test_empty_hypothesis_registry_is_inadequate() {
    const std::vector<Action> actions{{"A", 2.0, 0.0, 1.0}};
    const std::vector<Observation> observations{observe_plant(actions.front())};
    const auto assessment = assess_model_set({}, actions, observations, 0.05);
    require(assessment.status == ModelSetStatus::ModelSetInadequate,
            "empty registry must not be reported as compatible");
    require(assessment.all_scores.empty() && assessment.best_scoring_candidate.empty(),
            "empty registry must not fabricate a diagnostic winner");
}

void test_bounded_noise_can_remain_compatible() {
    const std::vector<Hypothesis> hypotheses{
        {"H1-viscous-damping", Mechanism::ViscousDamping, 0.5}
    };
    const std::vector<Action> actions{
        {"A", 2.0, 0.0, 1.0}, {"B", 0.0, 2.0, 1.0}
    };
    auto first = observe_plant(actions[0]);
    auto second = observe_plant(actions[1]);
    first.measured_velocity_m_per_s += 0.01;
    second.measured_velocity_m_per_s -= 0.01;
    const auto assessment = assess_model_set(hypotheses, actions, {first, second}, 0.02);
    require(assessment.status == ModelSetStatus::CompatibleWithObservations,
            "bounded measurement perturbations should remain within declared tolerance");
    require(assessment.compatible_hypotheses.size() == 1 &&
            assessment.compatible_hypotheses.front() == "H1-viscous-damping",
            "compatible hypothesis was not preserved under bounded perturbation");
}

void test_invalid_compatibility_tolerance_is_rejected() {
    bool rejected = false;
    const Action action{"A", 2.0, 0.0, 1.0};
    try {
        (void)assess_model_set(candidate_set(), {action}, {observe_plant(action)}, -0.1);
    } catch (const std::runtime_error&) {
        rejected = true;
    }
    require(rejected, "negative compatibility tolerance was accepted");
}

void test_non_finite_observation_is_rejected() {
    bool rejected = false;
    try {
        (void)score_hypotheses(candidate_set(),
            {Action{"A", 2.0, 0.0, 1.0}},
            {Observation{"A", std::numeric_limits<double>::quiet_NaN(), "synthetic_plant"}});
    } catch (const std::runtime_error&) {
        rejected = true;
    }
    require(rejected, "non-finite observation was accepted");
}

} // namespace ithink::al129::discrimination

int main() {
    using namespace ithink::al129::discrimination;
    const std::vector<std::pair<std::string, void(*)()>> tests{
        {"single observation preserves ambiguity", test_single_observation_preserves_ambiguity},
        {"second intervention resolves fixture hypotheses", test_second_intervention_resolves_fixture_hypotheses},
        {"non-discriminating action rejected", test_action_selector_rejects_non_discriminating_action},
        {"discriminating action selected", test_action_selector_returns_discriminating_action},
        {"action/observation provenance enforced", test_provenance_mismatch_is_rejected},
        {"unknown measurement source rejected", test_unknown_measurement_source_is_rejected},
        {"missing ground truth reports inadequate model set", test_absent_ground_truth_returns_model_set_inadequate},
        {"empty hypothesis registry reports inadequate", test_empty_hypothesis_registry_is_inadequate},
        {"bounded observation noise respects tolerance", test_bounded_noise_can_remain_compatible},
        {"invalid compatibility tolerance rejected", test_invalid_compatibility_tolerance_is_rejected},
        {"non-finite observation rejected", test_non_finite_observation_is_rejected}
    };

    std::size_t passed = 0;
    for (const auto& [name, test] : tests) {
        try {
            test();
            ++passed;
            std::cout << "[PASS] " << name << '\n';
        } catch (const std::exception& error) {
            std::cerr << "[FAIL] " << name << ": " << error.what() << '\n';
        }
    }

    const auto hypotheses = candidate_set();
    const std::vector<Action> actions{
        {"A-velocity-excitation", 2.0, 0.0, 1.0},
        {"B-force-excitation", 0.0, 2.0, 1.0}
    };
    std::vector<Observation> observations;
    for (const auto& action : actions) observations.push_back(observe_plant(action));
    const auto scores = score_hypotheses(hypotheses, actions, observations);
    const auto retained = retain_compatible_hypotheses(scores, kTolerance);

    std::cout << std::fixed << std::setprecision(6);
    std::cout << "candidate hypotheses: " << hypotheses.size() << '\n';
    for (const auto& score : scores)
        std::cout << score.hypothesis_id << " RMSE=" << score.rmse() << '\n';
    std::cout << "retained hypotheses: " << retained.size() << '\n';
    for (const auto& id : retained) std::cout << "  " << id << '\n';
    std::cout << "checks: " << passed << "/" << tests.size() << '\n';

    auto incomplete_hypotheses = hypotheses;
    incomplete_hypotheses.erase(std::remove_if(incomplete_hypotheses.begin(),
        incomplete_hypotheses.end(), [](const Hypothesis& h) {
            return h.id == "H1-viscous-damping";
        }), incomplete_hypotheses.end());
    const auto incomplete = assess_model_set(
        incomplete_hypotheses, actions, observations, 0.05);
    std::cout << "incomplete registry status: "
              << model_set_status_name(incomplete.status) << '\n';
    std::cout << "best residual candidate (diagnostic only): "
              << incomplete.best_scoring_candidate
              << " RMSE=" << incomplete.best_rmse << '\n';

    return passed == tests.size() && retained.size() == 1 &&
           retained.front() == "H1-viscous-damping" ? 0 : 1;
}
