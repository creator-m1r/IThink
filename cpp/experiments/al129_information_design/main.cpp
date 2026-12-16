#include <algorithm>
#include <cmath>
#include <cstddef>
#include <iomanip>
#include <iostream>
#include <limits>
#include <stdexcept>
#include <string>
#include <utility>
#include <vector>

namespace ithink::al129::information_design {

constexpr double kProbabilityTolerance = 1e-10;
constexpr double kMetricTolerance = 1e-9;
constexpr double kSqrtTwo = 1.4142135623730950488;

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

struct Action {
    std::string id;
    double initial_velocity_m_per_s{};
    double force_n{};
    double duration_s{1.0};
};

struct Prior {
    std::string hypothesis_id;
    double probability{};
};

struct DesignScore {
    std::string action_id;
    double expected_information_gain_nats{};
    double expected_value_sample_information{};
    double mean_pairwise_separation_m_per_s{};
    double prior_classification_accuracy{};
    double expected_posterior_classification_accuracy{};
    double integrated_outcome_probability{};
};

struct DesignEvaluation {
    Action action;
    DesignScore score;
};

double predict_velocity(const Hypothesis& hypothesis, const Action& action) {
    if (action.id.empty() ||
        !std::isfinite(action.initial_velocity_m_per_s) ||
        !std::isfinite(action.force_n) ||
        !std::isfinite(action.duration_s) ||
        action.duration_s <= 0.0) {
        throw std::runtime_error("invalid action contract");
    }

    double mass = 2.0;
    double damping = 0.0;
    double force_bias = 0.0;
    double sensor_bias = 0.0;

    switch (hypothesis.mechanism) {
        case Mechanism::BaselineNoDamping:
            break;
        case Mechanism::ViscousDamping:
            damping = hypothesis.parameter;
            break;
        case Mechanism::ConstantForceBias:
            force_bias = hypothesis.parameter;
            break;
        case Mechanism::MassMismatch:
            mass = hypothesis.parameter;
            break;
        case Mechanism::SensorBias:
            sensor_bias = hypothesis.parameter;
            break;
    }

    if (!std::isfinite(mass) || mass <= 0.0 ||
        !std::isfinite(damping) || damping < 0.0 ||
        !std::isfinite(force_bias) || !std::isfinite(sensor_bias)) {
        throw std::runtime_error("invalid hypothesis parameterization");
    }

    const double acceleration =
        (action.force_n + force_bias - damping * action.initial_velocity_m_per_s) / mass;
    return action.initial_velocity_m_per_s + acceleration * action.duration_s + sensor_bias;
}

double normal_cdf(double z) {
    if (z == std::numeric_limits<double>::infinity()) return 1.0;
    if (z == -std::numeric_limits<double>::infinity()) return 0.0;
    return 0.5 * std::erfc(-z / kSqrtTwo);
}

double normal_interval_probability(double lower, double upper,
                                   double mean, double standard_deviation) {
    if (!(lower < upper)) return 0.0;
    const double lower_probability =
        std::isinf(lower) && lower < 0.0
            ? 0.0
            : normal_cdf((lower - mean) / standard_deviation);
    const double upper_probability =
        std::isinf(upper) && upper > 0.0
            ? 1.0
            : normal_cdf((upper - mean) / standard_deviation);
    return std::max(0.0, upper_probability - lower_probability);
}

void validate_inputs(const std::vector<Hypothesis>& hypotheses,
                     const std::vector<Prior>& prior,
                     const Action& action,
                     double observation_standard_deviation,
                     std::size_t bins) {
    if (hypotheses.size() < 2 || prior.size() != hypotheses.size()) {
        throw std::runtime_error("at least two hypotheses and one aligned prior per hypothesis are required");
    }
    if (action.id.empty() ||
        !std::isfinite(action.initial_velocity_m_per_s) ||
        !std::isfinite(action.force_n) ||
        !std::isfinite(action.duration_s) ||
        action.duration_s <= 0.0) {
        throw std::runtime_error("invalid action");
    }
    if (!std::isfinite(observation_standard_deviation) ||
        observation_standard_deviation <= 0.0) {
        throw std::runtime_error("observation standard deviation must be finite and positive");
    }
    if (bins < 100 || bins > 100000) {
        throw std::runtime_error("integration bin count is outside the declared range [100, 100000]");
    }

    double probability_sum = 0.0;
    for (std::size_t i = 0; i < hypotheses.size(); ++i) {
        if (hypotheses[i].id.empty() || prior[i].hypothesis_id != hypotheses[i].id) {
            throw std::runtime_error("hypothesis and prior IDs are not aligned");
        }
        if (!std::isfinite(prior[i].probability) || prior[i].probability < 0.0) {
            throw std::runtime_error("prior probability is invalid");
        }
        probability_sum += prior[i].probability;
    }
    if (std::abs(probability_sum - 1.0) > kProbabilityTolerance) {
        throw std::runtime_error("prior probabilities must sum to one");
    }
    if (std::none_of(prior.begin(), prior.end(),
                     [](const Prior& item) { return item.probability > 0.0; })) {
        throw std::runtime_error("prior has no positive probability mass");
    }
}

double mean_pairwise_separation(const std::vector<double>& means) {
    if (means.size() < 2) return 0.0;
    double total = 0.0;
    std::size_t pairs = 0;
    for (std::size_t i = 0; i < means.size(); ++i) {
        for (std::size_t j = i + 1; j < means.size(); ++j) {
            total += std::abs(means[i] - means[j]);
            ++pairs;
        }
    }
    return total / static_cast<double>(pairs);
}

DesignScore evaluate_design(const std::vector<Hypothesis>& hypotheses,
                            const std::vector<Prior>& prior,
                            const Action& action,
                            double observation_standard_deviation,
                            std::size_t bins = 4000) {
    validate_inputs(hypotheses, prior, action, observation_standard_deviation, bins);

    std::vector<double> means;
    means.reserve(hypotheses.size());
    for (const auto& hypothesis : hypotheses) {
        means.push_back(predict_velocity(hypothesis, action));
    }

    const auto [minimum_mean, maximum_mean] =
        std::minmax_element(means.begin(), means.end());
    const double lower_bound = *minimum_mean - 8.0 * observation_standard_deviation;
    const double upper_bound = *maximum_mean + 8.0 * observation_standard_deviation;
    const double width = (upper_bound - lower_bound) / static_cast<double>(bins);

    // Explicit left/right tail cells prevent silently dropping Gaussian tail mass.
    double expected_information_gain = 0.0;
    double expected_posterior_accuracy = 0.0;
    double integrated_probability = 0.0;
    const double prior_accuracy = std::max_element(
        prior.begin(), prior.end(),
        [](const Prior& a, const Prior& b) {
            return a.probability < b.probability;
        })->probability;

    const std::size_t outcome_count = bins + 2;
    for (std::size_t outcome_index = 0; outcome_index < outcome_count; ++outcome_index) {
        double lower = -std::numeric_limits<double>::infinity();
        double upper = std::numeric_limits<double>::infinity();

        if (outcome_index == 0) {
            upper = lower_bound;
        } else if (outcome_index == outcome_count - 1) {
            lower = upper_bound;
        } else {
            lower = lower_bound + static_cast<double>(outcome_index - 1) * width;
            upper = lower + width;
        }

        std::vector<double> weighted_likelihoods(hypotheses.size(), 0.0);
        double marginal_probability = 0.0;
        for (std::size_t h = 0; h < hypotheses.size(); ++h) {
            const double likelihood = normal_interval_probability(
                lower, upper, means[h], observation_standard_deviation);
            weighted_likelihoods[h] = prior[h].probability * likelihood;
            marginal_probability += weighted_likelihoods[h];
        }

        if (marginal_probability <= 0.0) continue;
        integrated_probability += marginal_probability;

        double posterior_accuracy = 0.0;
        for (std::size_t h = 0; h < hypotheses.size(); ++h) {
            const double posterior = weighted_likelihoods[h] / marginal_probability;
            if (posterior > posterior_accuracy) posterior_accuracy = posterior;
            if (posterior > 0.0 && prior[h].probability > 0.0) {
                expected_information_gain += marginal_probability * posterior *
                    std::log(posterior / prior[h].probability);
            }
        }
        expected_posterior_accuracy += marginal_probability * posterior_accuracy;
    }

    if (std::abs(integrated_probability - 1.0) > 1e-8) {
        throw std::runtime_error("predictive outcome mass failed normalization");
    }

    // EVSI here is intentionally scoped to the zero-one utility of correctly
    // identifying the hypothesis. It is not a generic economic/engineering value.
    const double evsi = expected_posterior_accuracy - prior_accuracy;
    if (expected_information_gain < -kMetricTolerance ||
        evsi < -kMetricTolerance) {
        throw std::runtime_error("information or decision value became negative beyond numerical tolerance");
    }

    return {
        action.id,
        std::max(0.0, expected_information_gain),
        std::max(0.0, evsi),
        mean_pairwise_separation(means),
        prior_accuracy,
        expected_posterior_accuracy,
        integrated_probability
    };
}

std::vector<Hypothesis> hypotheses() {
    return {
        {"H0-no-damping", Mechanism::BaselineNoDamping, 0.0},
        {"H1-viscous-damping", Mechanism::ViscousDamping, 0.5},
        {"H2-force-bias", Mechanism::ConstantForceBias, 0.8},
        {"H3-mass-mismatch", Mechanism::MassMismatch, 2.5},
        {"H4-sensor-bias", Mechanism::SensorBias, 0.2}
    };
}

std::vector<Prior> declared_prior() {
    // Deliberately non-uniform; these are fixture assumptions, not measured frequencies.
    return {
        {"H0-no-damping", 0.0433},
        {"H1-viscous-damping", 0.0979},
        {"H2-force-bias", 0.0202},
        {"H3-mass-mismatch", 0.7377},
        {"H4-sensor-bias", 0.1009}
    };
}

std::vector<Action> candidate_actions() {
    return {
        {"A-high-velocity-high-force", 8.0, 6.0, 1.0},
        {"B-high-velocity-coast", 8.0, 0.0, 1.0}
    };
}

std::vector<DesignEvaluation> evaluate_all(double sigma, std::size_t bins) {
    const auto model_set = hypotheses();
    const auto prior = declared_prior();
    std::vector<DesignEvaluation> result;
    for (const auto& action : candidate_actions()) {
        result.push_back({action, evaluate_design(model_set, prior, action, sigma, bins)});
    }
    return result;
}

const DesignEvaluation& best_by_eig(const std::vector<DesignEvaluation>& evaluations) {
    return *std::max_element(evaluations.begin(), evaluations.end(),
        [](const auto& a, const auto& b) {
            return a.score.expected_information_gain_nats <
                   b.score.expected_information_gain_nats;
        });
}

const DesignEvaluation& best_by_evsi(const std::vector<DesignEvaluation>& evaluations) {
    return *std::max_element(evaluations.begin(), evaluations.end(),
        [](const auto& a, const auto& b) {
            return a.score.expected_value_sample_information <
                   b.score.expected_value_sample_information;
        });
}

const DesignEvaluation& best_by_separation(const std::vector<DesignEvaluation>& evaluations) {
    return *std::max_element(evaluations.begin(), evaluations.end(),
        [](const auto& a, const auto& b) {
            return a.score.mean_pairwise_separation_m_per_s <
                   b.score.mean_pairwise_separation_m_per_s;
        });
}

struct PriorScenario {
    std::string id;
    std::vector<Prior> prior;
};

std::vector<PriorScenario> sensitivity_prior_scenarios() {
    const auto baseline = declared_prior();
    const std::vector<Prior> uniform{
        {"H0-no-damping", 0.2},
        {"H1-viscous-damping", 0.2},
        {"H2-force-bias", 0.2},
        {"H3-mass-mismatch", 0.2},
        {"H4-sensor-bias", 0.2}
    };

    auto flattened = baseline;
    for (std::size_t i = 0; i < flattened.size(); ++i) {
        flattened[i].probability =
            0.9 * baseline[i].probability + 0.1 * uniform[i].probability;
    }

    auto favor_h1 = baseline;
    favor_h1[1].probability += 0.15;
    favor_h1[3].probability -= 0.15;

    const std::vector<Prior> favor_h3{
        {"H0-no-damping", 0.025},
        {"H1-viscous-damping", 0.025},
        {"H2-force-bias", 0.025},
        {"H3-mass-mismatch", 0.9},
        {"H4-sensor-bias", 0.025}
    };

    return {
        {"baseline_declared", baseline},
        {"uniform", uniform},
        {"flattened_10pct", flattened},
        {"mass_shifted_to_H1", favor_h1},
        {"concentrated_on_H3", favor_h3}
    };
}

struct SensitivityCase {
    std::string prior_scenario_id;
    double sigma_m_per_s{};
    std::string eig_winner;
    std::string evsi_winner;
    double eig_a{};
    double eig_b{};
    double evsi_a{};
    double evsi_b{};
};

std::vector<SensitivityCase> run_prior_noise_sensitivity(std::size_t bins = 4000) {
    const std::vector<double> noise_scales{0.25, 0.5, 1.0, 2.0};
    const auto model_set = hypotheses();
    const auto actions = candidate_actions();
    if (actions.size() != 2) {
        throw std::runtime_error("sensitivity fixture expects exactly two registered actions");
    }

    std::vector<SensitivityCase> results;
    for (const auto& scenario : sensitivity_prior_scenarios()) {
        for (const double sigma : noise_scales) {
            const auto evaluation_a =
                evaluate_design(model_set, scenario.prior, actions[0], sigma, bins);
            const auto evaluation_b =
                evaluate_design(model_set, scenario.prior, actions[1], sigma, bins);

            const bool eig_prefers_a =
                evaluation_a.expected_information_gain_nats >=
                evaluation_b.expected_information_gain_nats;
            const bool evsi_prefers_a =
                evaluation_a.expected_value_sample_information >=
                evaluation_b.expected_value_sample_information;

            results.push_back({
                scenario.id,
                sigma,
                eig_prefers_a ? actions[0].id : actions[1].id,
                evsi_prefers_a ? actions[0].id : actions[1].id,
                evaluation_a.expected_information_gain_nats,
                evaluation_b.expected_information_gain_nats,
                evaluation_a.expected_value_sample_information,
                evaluation_b.expected_value_sample_information
            });
        }
    }
    return results;
}

void require(bool condition, const std::string& message) {
    if (!condition) throw std::runtime_error(message);
}

void test_predictive_mass_is_normalized_and_eig_nonnegative() {
    const auto evaluations = evaluate_all(0.5, 4000);
    for (const auto& evaluation : evaluations) {
        require(std::abs(evaluation.score.integrated_outcome_probability - 1.0) < 1e-8,
                "predictive outcome probabilities do not sum to one");
        require(evaluation.score.expected_information_gain_nats >= 0.0,
                "EIG must not be negative beyond numerical tolerance");
    }
}

void test_evsi_is_gain_over_current_decision() {
    const auto evaluations = evaluate_all(0.5, 4000);
    for (const auto& evaluation : evaluations) {
        require(evaluation.score.expected_posterior_classification_accuracy + kMetricTolerance >=
                    evaluation.score.prior_classification_accuracy,
                "expected posterior decision accuracy is below the prior decision accuracy");
        require(evaluation.score.expected_value_sample_information >= 0.0,
                "EVSI must not be negative for the declared optimal-decision rule");
    }
}

void test_eig_and_evsi_can_select_different_actions() {
    const auto evaluations = evaluate_all(0.5, 4000);
    const auto& eig_choice = best_by_eig(evaluations);
    const auto& evsi_choice = best_by_evsi(evaluations);

    require(eig_choice.action.id == "A-high-velocity-high-force",
            "EIG did not select the expected high-velocity/high-force action");
    require(evsi_choice.action.id == "B-high-velocity-coast",
            "EVSI did not select the expected high-velocity/coast action");
    require(eig_choice.action.id != evsi_choice.action.id,
            "fixture should demonstrate criterion-dependent action selection");
}

void test_pairwise_separation_is_not_a_substitute_for_eig_or_evsi() {
    const auto evaluations = evaluate_all(0.5, 4000);
    const auto& separation_choice = best_by_separation(evaluations);
    const auto& eig_choice = best_by_eig(evaluations);
    const auto& evsi_choice = best_by_evsi(evaluations);
    require(separation_choice.action.id == eig_choice.action.id,
            "declared fixture expected pairwise separation and EIG to select action A");
    require(separation_choice.action.id != evsi_choice.action.id,
            "declared fixture expected separation and EVSI to select different actions");
}

void test_integration_resolution_converges() {
    const auto coarse = evaluate_all(0.5, 2000);
    const auto fine = evaluate_all(0.5, 8000);
    for (std::size_t i = 0; i < coarse.size(); ++i) {
        require(std::abs(coarse[i].score.expected_information_gain_nats -
                         fine[i].score.expected_information_gain_nats) < 2e-5,
                "EIG changed beyond convergence tolerance when the grid was refined");
        require(std::abs(coarse[i].score.expected_value_sample_information -
                         fine[i].score.expected_value_sample_information) < 2e-5,
                "EVSI changed beyond convergence tolerance when the grid was refined");
    }
}

void test_prior_and_noise_sensitivity_exposes_rank_reversals() {
    const auto cases = run_prior_noise_sensitivity();
    require(cases.size() == 20,
            "sensitivity grid must contain five priors by four noise scales");

    const auto find_case = [&](const std::string& prior_id, double sigma) -> const SensitivityCase& {
        const auto it = std::find_if(cases.begin(), cases.end(),
            [&](const SensitivityCase& item) {
                return item.prior_scenario_id == prior_id &&
                       std::abs(item.sigma_m_per_s - sigma) < kMetricTolerance;
            });
        if (it == cases.end()) throw std::runtime_error("required sensitivity case is absent");
        return *it;
    };

    const auto& baseline_low_noise = find_case("baseline_declared", 0.25);
    const auto& baseline_nominal_noise = find_case("baseline_declared", 0.5);
    const auto& baseline_high_noise = find_case("baseline_declared", 1.0);
    const auto& uniform_nominal_noise = find_case("uniform", 0.5);

    require(baseline_low_noise.eig_winner == "A-high-velocity-high-force",
            "baseline low-noise EIG winner differs from the declared result");
    require(baseline_nominal_noise.evsi_winner == "B-high-velocity-coast",
            "baseline nominal-noise EVSI winner differs from the declared result");
    require(baseline_high_noise.eig_winner == "B-high-velocity-coast",
            "baseline high-noise EIG rank reversal was not detected");
    require(uniform_nominal_noise.evsi_winner == "A-high-velocity-high-force",
            "uniform-prior EVSI rank reversal was not detected");
}

void test_sensitivity_grid_summary_is_reproducible() {
    const auto cases = run_prior_noise_sensitivity();
    std::size_t eig_a_count = 0;
    std::size_t evsi_a_count = 0;
    std::size_t disagreement_count = 0;

    for (const auto& item : cases) {
        if (item.eig_winner == "A-high-velocity-high-force") ++eig_a_count;
        if (item.evsi_winner == "A-high-velocity-high-force") ++evsi_a_count;
        if (item.eig_winner != item.evsi_winner) ++disagreement_count;
    }

    require(eig_a_count == 12,
            "EIG selection count changed for the fixed 20-case sensitivity grid");
    require(evsi_a_count == 8,
            "EVSI selection count changed for the fixed 20-case sensitivity grid");
    require(disagreement_count == 6,
            "EIG/EVSI disagreement count changed for the fixed 20-case sensitivity grid");
}

void test_prior_order_is_required() {
    auto prior = declared_prior();
    std::swap(prior[0], prior[1]);
    bool rejected = false;
    try {
        (void)evaluate_design(hypotheses(), prior, candidate_actions().front(), 0.5);
    } catch (const std::runtime_error&) {
        rejected = true;
    }
    require(rejected, "misaligned hypothesis/prior IDs were accepted");
}

void test_invalid_noise_scale_is_rejected() {
    bool rejected_zero = false;
    bool rejected_nan = false;
    try {
        (void)evaluate_design(hypotheses(), declared_prior(), candidate_actions().front(), 0.0);
    } catch (const std::runtime_error&) { rejected_zero = true; }
    try {
        (void)evaluate_design(hypotheses(), declared_prior(), candidate_actions().front(),
                              std::numeric_limits<double>::quiet_NaN());
    } catch (const std::runtime_error&) { rejected_nan = true; }
    require(rejected_zero && rejected_nan, "invalid observation noise scale was accepted");
}

void test_invalid_prior_is_rejected() {
    auto prior = declared_prior();
    prior[0].probability = -0.1;
    bool rejected = false;
    try {
        (void)evaluate_design(hypotheses(), prior, candidate_actions().front(), 0.5);
    } catch (const std::runtime_error&) { rejected = true; }
    require(rejected, "negative prior mass was accepted");
}

} // namespace ithink::al129::information_design

int main() {
    using namespace ithink::al129::information_design;
    const std::vector<std::pair<std::string, void(*)()>> tests{
        {"predictive outcome mass and EIG", test_predictive_mass_is_normalized_and_eig_nonnegative},
        {"EVSI is gain over current decision", test_evsi_is_gain_over_current_decision},
        {"EIG and EVSI may select different actions", test_eig_and_evsi_can_select_different_actions},
        {"pairwise separation is not EIG/EVSI substitute", test_pairwise_separation_is_not_a_substitute_for_eig_or_evsi},
        {"numerical integration resolution converges", test_integration_resolution_converges},
        {"prior/noise sensitivity rank reversals", test_prior_and_noise_sensitivity_exposes_rank_reversals},
        {"sensitivity grid summary reproducible", test_sensitivity_grid_summary_is_reproducible},
        {"prior IDs must align", test_prior_order_is_required},
        {"invalid noise scales rejected", test_invalid_noise_scale_is_rejected},
        {"invalid prior rejected", test_invalid_prior_is_rejected}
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

    const auto evaluations = evaluate_all(0.5, 4000);
    std::cout << std::fixed << std::setprecision(9);
    std::cout << "\nAL-129 EXP-129-HD-04 — finite synthetic design comparison\n";
    for (const auto& evaluation : evaluations) {
        const auto& s = evaluation.score;
        std::cout << s.action_id
                  << " mean_pairwise_separation=" << s.mean_pairwise_separation_m_per_s << " m/s"
                  << " EIG=" << s.expected_information_gain_nats << " nats"
                  << " EVSI=" << s.expected_value_sample_information
                  << " probability-points\n";
    }
    std::cout << "Selected by EIG: " << best_by_eig(evaluations).action.id << '\n';
    std::cout << "Selected by EVSI: " << best_by_evsi(evaluations).action.id << '\n';
    std::cout << "Selected by pairwise separation: "
              << best_by_separation(evaluations).action.id << '\n';
    const auto sensitivity = run_prior_noise_sensitivity();
    std::size_t eig_a_count = 0;
    std::size_t evsi_a_count = 0;
    std::size_t disagreement_count = 0;
    std::cout << "\nPrior/noise sensitivity grid — no parameter fitting or physical calibration\n";
    for (const auto& item : sensitivity) {
        if (item.eig_winner == "A-high-velocity-high-force") ++eig_a_count;
        if (item.evsi_winner == "A-high-velocity-high-force") ++evsi_a_count;
        if (item.eig_winner != item.evsi_winner) ++disagreement_count;
        std::cout << item.prior_scenario_id
                  << " sigma=" << item.sigma_m_per_s
                  << " EIG(A,B)=(" << item.eig_a << "," << item.eig_b << ")"
                  << " EVSI(A,B)=(" << item.evsi_a << "," << item.evsi_b << ")"
                  << " winners=(" << item.eig_winner << "," << item.evsi_winner << ")\n";
    }
    std::cout << "grid cases=" << sensitivity.size()
              << " EIG_A_wins=" << eig_a_count
              << " EVSI_A_wins=" << evsi_a_count
              << " EIG_EVSI_disagreements=" << disagreement_count << '\n';
    std::cout << "checks: " << passed << "/" << tests.size() << '\n';
    std::cout << "Scope: assumed finite hypothesis set, declared prior and Gaussian observation model; "
                 "no physical noise calibration, no real-world action authorization.\n";

    return passed == tests.size() ? 0 : 1;
}
