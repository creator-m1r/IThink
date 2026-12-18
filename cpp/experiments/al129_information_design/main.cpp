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

struct ConditionalInformationProfile {
    std::string action_id;
    std::vector<double> conditional_kl_nats;
    double reference_eig_nats{};
    double integrated_outcome_probability{};
};

ConditionalInformationProfile compute_conditional_information_profile(
    const std::vector<Hypothesis>& model_set,
    const std::vector<Prior>& reference_prior,
    const Action& action,
    double observation_standard_deviation,
    std::size_t bins = 4000) {
    validate_inputs(model_set, reference_prior, action,
                    observation_standard_deviation, bins);

    std::vector<double> means;
    means.reserve(model_set.size());
    for (const auto& hypothesis : model_set) {
        means.push_back(predict_velocity(hypothesis, action));
    }

    const auto [minimum_mean, maximum_mean] =
        std::minmax_element(means.begin(), means.end());
    const double lower_bound = *minimum_mean - 8.0 * observation_standard_deviation;
    const double upper_bound = *maximum_mean + 8.0 * observation_standard_deviation;
    const double width = (upper_bound - lower_bound) / static_cast<double>(bins);

    ConditionalInformationProfile profile;
    profile.action_id = action.id;
    profile.conditional_kl_nats.assign(model_set.size(), 0.0);

    // This profile evaluates Z_i = KL(P(Y|H_i,a) || P_ref(Y|a)).
    // Y is the explicitly quantized observation cell, including both Gaussian tails.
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

        std::vector<double> likelihoods(model_set.size(), 0.0);
        double reference_marginal_probability = 0.0;
        for (std::size_t h = 0; h < model_set.size(); ++h) {
            const double lower_probability =
                std::isinf(lower) && lower < 0.0
                    ? 0.0
                    : normal_cdf((lower - means[h]) / observation_standard_deviation);
            const double upper_probability =
                std::isinf(upper) && upper > 0.0
                    ? 1.0
                    : normal_cdf((upper - means[h]) / observation_standard_deviation);
            likelihoods[h] = std::max(0.0, upper_probability - lower_probability);
            reference_marginal_probability +=
                reference_prior[h].probability * likelihoods[h];
        }

        profile.integrated_outcome_probability += reference_marginal_probability;
        if (reference_marginal_probability <= 0.0) continue;

        for (std::size_t h = 0; h < model_set.size(); ++h) {
            const double likelihood = likelihoods[h];
            if (likelihood > 0.0 && reference_prior[h].probability > 0.0) {
                profile.conditional_kl_nats[h] += likelihood *
                    std::log(likelihood / reference_marginal_probability);
            }
        }
    }

    if (std::abs(profile.integrated_outcome_probability - 1.0) > 1e-8) {
        throw std::runtime_error("conditional information profile lost predictive probability mass");
    }

    for (std::size_t h = 0; h < model_set.size(); ++h) {
        double& value = profile.conditional_kl_nats[h];
        if (!std::isfinite(value) || value < -kMetricTolerance) {
            throw std::runtime_error("conditional KL information is invalid");
        }
        value = std::max(0.0, value);
        profile.reference_eig_nats += reference_prior[h].probability * value;
    }
    return profile;
}

enum class RobustSolutionRegime {
    ReferencePrior,
    InteriorKLBudgetActive,
    MinimumInformationBoundary
};

struct RobustInformationScore {
    std::string action_id;
    double ambiguity_radius_nats{};
    double reference_eig_nats{};
    double affine_reig_nats{};
    double dual_temperature{};
    double achieved_kl_radius_nats{};
    std::vector<double> worst_case_prior;
    RobustSolutionRegime regime{RobustSolutionRegime::ReferencePrior};
};

struct TiltedPrior {
    std::vector<double> probabilities;
    double kl_from_reference_nats{};
};

TiltedPrior make_exponential_tilted_prior(const std::vector<Prior>& reference_prior,
                                         const std::vector<double>& information_terms,
                                         double dual_temperature) {
    if (!std::isfinite(dual_temperature) || dual_temperature <= 0.0 ||
        reference_prior.size() != information_terms.size()) {
        throw std::runtime_error("invalid exponential tilt inputs");
    }

    const double minimum_information =
        *std::min_element(information_terms.begin(), information_terms.end());
    std::vector<double> log_weights(reference_prior.size(),
        -std::numeric_limits<double>::infinity());
    double maximum_log_weight = -std::numeric_limits<double>::infinity();

    for (std::size_t i = 0; i < reference_prior.size(); ++i) {
        const double probability = reference_prior[i].probability;
        const double information = information_terms[i];
        if (!std::isfinite(probability) || probability < 0.0 ||
            !std::isfinite(information) || information < -kMetricTolerance) {
            throw std::runtime_error("invalid prior probability or information term");
        }
        if (probability > 0.0) {
            log_weights[i] = std::log(probability) -
                (information - minimum_information) / dual_temperature;
            maximum_log_weight = std::max(maximum_log_weight, log_weights[i]);
        }
    }

    if (!std::isfinite(maximum_log_weight)) {
        throw std::runtime_error("reference prior has no positive support");
    }

    std::vector<double> weights(reference_prior.size(), 0.0);
    double weight_sum = 0.0;
    for (std::size_t i = 0; i < reference_prior.size(); ++i) {
        if (std::isfinite(log_weights[i])) {
            weights[i] = std::exp(log_weights[i] - maximum_log_weight);
            weight_sum += weights[i];
        }
    }
    if (!std::isfinite(weight_sum) || weight_sum <= 0.0) {
        throw std::runtime_error("exponential tilt normalization failed");
    }

    TiltedPrior result;
    result.probabilities.resize(reference_prior.size(), 0.0);
    for (std::size_t i = 0; i < reference_prior.size(); ++i) {
        result.probabilities[i] = weights[i] / weight_sum;
        const double q = result.probabilities[i];
        const double p = reference_prior[i].probability;
        if (q > 0.0) {
            if (p <= 0.0) {
                throw std::runtime_error("tilted prior violated absolute continuity");
            }
            result.kl_from_reference_nats += q * std::log(q / p);
        }
    }
    return result;
}

RobustInformationScore evaluate_affine_reig(
    const std::vector<Prior>& reference_prior,
    const ConditionalInformationProfile& profile,
    double ambiguity_radius_nats) {
    if (!std::isfinite(ambiguity_radius_nats) || ambiguity_radius_nats < 0.0) {
        throw std::runtime_error("KL ambiguity radius must be finite and non-negative");
    }
    if (reference_prior.empty() ||
        reference_prior.size() != profile.conditional_kl_nats.size()) {
        throw std::runtime_error("reference prior and conditional information dimensions differ");
    }

    double prior_sum = 0.0;
    for (std::size_t i = 0; i < reference_prior.size(); ++i) {
        const double p = reference_prior[i].probability;
        const double z = profile.conditional_kl_nats[i];
        if (!std::isfinite(p) || p < 0.0 || !std::isfinite(z) ||
            z < -kMetricTolerance) {
            throw std::runtime_error("invalid affine REIG input");
        }
        prior_sum += p;
    }
    if (std::abs(prior_sum - 1.0) > kProbabilityTolerance) {
        throw std::runtime_error("reference prior must sum to one");
    }

    const double minimum_information =
        *std::min_element(profile.conditional_kl_nats.begin(),
                          profile.conditional_kl_nats.end());
    const double maximum_information =
        *std::max_element(profile.conditional_kl_nats.begin(),
                          profile.conditional_kl_nats.end());
    const double tie_tolerance = 1e-12 *
        std::max(1.0, std::max(std::abs(minimum_information),
                               std::abs(maximum_information)));

    double minimum_support_mass = 0.0;
    for (std::size_t i = 0; i < reference_prior.size(); ++i) {
        if (std::abs(profile.conditional_kl_nats[i] - minimum_information) <= tie_tolerance) {
            minimum_support_mass += reference_prior[i].probability;
        }
    }
    if (minimum_support_mass <= 0.0) {
        throw std::runtime_error("minimum-information set has no reference-prior support");
    }

    RobustInformationScore result;
    result.action_id = profile.action_id;
    result.ambiguity_radius_nats = ambiguity_radius_nats;
    result.reference_eig_nats = profile.reference_eig_nats;
    result.worst_case_prior.assign(reference_prior.size(), 0.0);

    if (ambiguity_radius_nats == 0.0) {
        for (std::size_t i = 0; i < reference_prior.size(); ++i) {
            result.worst_case_prior[i] = reference_prior[i].probability;
        }
        result.affine_reig_nats = profile.reference_eig_nats;
        result.dual_temperature = std::numeric_limits<double>::infinity();
        result.achieved_kl_radius_nats = 0.0;
        result.regime = RobustSolutionRegime::ReferencePrior;
        return result;
    }

    // If the KL ball is large enough to put all mass on the minimum-Z hypotheses,
    // the constrained minimum is reached at the boundary q_i ∝ p_i on that set.
    const double minimum_support_kl = -std::log(minimum_support_mass);
    if (ambiguity_radius_nats >= minimum_support_kl - kProbabilityTolerance) {
        for (std::size_t i = 0; i < reference_prior.size(); ++i) {
            if (std::abs(profile.conditional_kl_nats[i] - minimum_information) <= tie_tolerance) {
                result.worst_case_prior[i] =
                    reference_prior[i].probability / minimum_support_mass;
            }
        }
        for (std::size_t i = 0; i < reference_prior.size(); ++i) {
            const double q = result.worst_case_prior[i];
            const double p = reference_prior[i].probability;
            if (q > 0.0) result.achieved_kl_radius_nats += q * std::log(q / p);
            result.affine_reig_nats += q * profile.conditional_kl_nats[i];
        }
        result.dual_temperature = 0.0;
        result.regime = RobustSolutionRegime::MinimumInformationBoundary;
        return result;
    }

    const double information_range =
        std::max(maximum_information - minimum_information, 1e-6);
    double low_log_temperature = std::log(information_range) - 30.0;
    double high_log_temperature = std::log(information_range) + 30.0;

    const auto tilted_at_log_temperature =
        [&](double log_temperature) -> TiltedPrior {
            const double temperature = std::exp(log_temperature);
            return make_exponential_tilted_prior(
                reference_prior, profile.conditional_kl_nats, temperature);
        };

    TiltedPrior low_solution = tilted_at_log_temperature(low_log_temperature);
    TiltedPrior high_solution = tilted_at_log_temperature(high_log_temperature);
    if (low_solution.kl_from_reference_nats + 1e-9 < ambiguity_radius_nats ||
        high_solution.kl_from_reference_nats - 1e-9 > ambiguity_radius_nats) {
        throw std::runtime_error("could not bracket the KL-constrained dual temperature");
    }

    // KKT stationarity gives q_i ∝ p_i exp(-Z_i/lambda).
    // For an interior optimum, KL(q||p) equals the declared ambiguity radius.
    for (std::size_t iteration = 0; iteration < 180; ++iteration) {
        const double middle_log_temperature =
            0.5 * (low_log_temperature + high_log_temperature);
        const TiltedPrior middle_solution =
            tilted_at_log_temperature(middle_log_temperature);
        if (middle_solution.kl_from_reference_nats > ambiguity_radius_nats) {
            low_log_temperature = middle_log_temperature;
        } else {
            high_log_temperature = middle_log_temperature;
        }
    }

    const double log_temperature =
        0.5 * (low_log_temperature + high_log_temperature);
    const double temperature = std::exp(log_temperature);
    const TiltedPrior adversarial =
        make_exponential_tilted_prior(reference_prior,
                                      profile.conditional_kl_nats,
                                      temperature);

    result.worst_case_prior = adversarial.probabilities;
    result.achieved_kl_radius_nats = adversarial.kl_from_reference_nats;
    result.dual_temperature = temperature;
    result.regime = RobustSolutionRegime::InteriorKLBudgetActive;
    for (std::size_t i = 0; i < result.worst_case_prior.size(); ++i) {
        result.affine_reig_nats +=
            result.worst_case_prior[i] * profile.conditional_kl_nats[i];
    }

    // The affine objective is the expected Z under the KL-adversarial prior.
    // It must not exceed the nominal EIG and must respect the ambiguity radius.
    if (result.affine_reig_nats > profile.reference_eig_nats + 1e-8 ||
        result.achieved_kl_radius_nats > ambiguity_radius_nats + 1e-8) {
        throw std::runtime_error("affine REIG result violates its upper or KL bound");
    }
    return result;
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

void test_conditional_information_terms_reproduce_reference_eig() {
    const auto model_set = hypotheses();
    const auto prior = declared_prior();
    const auto action = candidate_actions().front();
    const auto profile =
        compute_conditional_information_profile(model_set, prior, action, 0.5, 4000);
    const auto direct = evaluate_design(model_set, prior, action, 0.5, 4000);

    require(std::abs(profile.reference_eig_nats -
                     direct.expected_information_gain_nats) < 2e-8,
            "prior-weighted conditional KL terms do not reproduce the original EIG");
    require(std::abs(profile.integrated_outcome_probability - 1.0) < 1e-8,
            "conditional information profile lost probability mass");
}

void test_zero_radius_reig_equals_nominal_eig() {
    const auto prior = declared_prior();
    const auto profile = compute_conditional_information_profile(
        hypotheses(), prior, candidate_actions().front(), 0.5, 4000);
    const auto robust = evaluate_affine_reig(prior, profile, 0.0);

    require(std::abs(robust.affine_reig_nats - profile.reference_eig_nats) < 1e-12,
            "zero-radius REIG must equal reference-prior EIG");
    require(robust.regime == RobustSolutionRegime::ReferencePrior,
            "zero-radius REIG must preserve the reference prior regime");
    require(robust.worst_case_prior.size() == prior.size(),
            "zero-radius REIG changed the prior vector dimension");
    for (std::size_t i = 0; i < prior.size(); ++i) {
        require(std::abs(robust.worst_case_prior[i] - prior[i].probability) < 1e-12,
                "zero-radius REIG changed the reference prior");
    }
}

void test_reig_decreases_monotonically_with_ambiguity_radius() {
    const auto prior = declared_prior();
    const auto profile = compute_conditional_information_profile(
        hypotheses(), prior, candidate_actions().front(), 0.5, 4000);
    const std::vector<double> radii{0.0, 0.005, 0.01, 0.02, 0.05, 0.1, 0.2};
    double previous = std::numeric_limits<double>::infinity();
    for (const double radius : radii) {
        const auto robust = evaluate_affine_reig(prior, profile, radius);
        require(robust.affine_reig_nats <= previous + 1e-10,
                "REIG increased when the ambiguity set expanded");
        require(robust.affine_reig_nats <= profile.reference_eig_nats + 1e-10,
                "REIG exceeded reference-prior EIG");
        previous = robust.affine_reig_nats;
    }
}

void test_interior_adversarial_prior_saturates_kl_radius() {
    const auto prior = declared_prior();
    const auto profile = compute_conditional_information_profile(
        hypotheses(), prior, candidate_actions().front(), 0.5, 4000);
    const double radius = 0.05;
    const auto robust = evaluate_affine_reig(prior, profile, radius);

    require(robust.regime == RobustSolutionRegime::InteriorKLBudgetActive,
            "moderate ambiguity radius should produce an interior KL-constrained solution");
    require(std::abs(robust.achieved_kl_radius_nats - radius) < 1e-8,
            "adversarial prior does not use the declared KL radius");
    double probability_sum = 0.0;
    for (std::size_t i = 0; i < prior.size(); ++i) {
        probability_sum += robust.worst_case_prior[i];
        require(robust.worst_case_prior[i] >= 0.0,
                "adversarial prior contains negative probability");
        if (prior[i].probability == 0.0) {
            require(robust.worst_case_prior[i] == 0.0,
                    "adversarial prior violated absolute continuity");
        }
    }
    require(std::abs(probability_sum - 1.0) < 1e-10,
            "adversarial prior does not sum to one");
}

void test_reig_matches_reference_affine_dual_values() {
    const auto prior = declared_prior();
    const auto model_set = hypotheses();
    const auto actions = candidate_actions();
    const auto profile_a =
        compute_conditional_information_profile(model_set, prior, actions[0], 0.5, 4000);
    const auto profile_b =
        compute_conditional_information_profile(model_set, prior, actions[1], 0.5, 4000);

    const auto robust_a = evaluate_affine_reig(prior, profile_a, 0.05);
    const auto robust_b = evaluate_affine_reig(prior, profile_b, 0.05);

    require(std::abs(robust_a.affine_reig_nats - 0.215491905) < 2e-6,
            "action A REIG differs from the independent numerical reference");
    require(std::abs(robust_b.affine_reig_nats - 0.141204417) < 2e-6,
            "action B REIG differs from the independent numerical reference");
    require(robust_a.affine_reig_nats > robust_b.affine_reig_nats,
            "REIG action ranking differs from the declared baseline result");
}

void test_large_ambiguity_radius_reaches_minimum_information_boundary() {
    const auto prior = declared_prior();
    const auto profile = compute_conditional_information_profile(
        hypotheses(), prior, candidate_actions().front(), 0.5, 4000);
    const auto robust = evaluate_affine_reig(prior, profile, 1.0);

    require(robust.regime == RobustSolutionRegime::MinimumInformationBoundary,
            "large ambiguity radius should reach the minimum-information support");
    require(std::abs(robust.affine_reig_nats -
                     *std::min_element(profile.conditional_kl_nats.begin(),
                                       profile.conditional_kl_nats.end())) < 1e-12,
            "boundary REIG is not the minimum conditional information term");
    require(robust.achieved_kl_radius_nats <= 1.0 + 1e-10,
            "minimum-information boundary exceeded the ambiguity radius");
}

void test_reig_is_not_greater_than_nominal_for_both_actions() {
    const auto prior = declared_prior();
    for (const auto& action : candidate_actions()) {
        const auto profile = compute_conditional_information_profile(
            hypotheses(), prior, action, 0.5, 4000);
        const auto robust = evaluate_affine_reig(prior, profile, 0.1);
        require(robust.affine_reig_nats <= robust.reference_eig_nats + 1e-10,
                "REIG exceeded nominal EIG");
    }
}

void test_invalid_ambiguity_radius_is_rejected() {
    const auto prior = declared_prior();
    const auto profile = compute_conditional_information_profile(
        hypotheses(), prior, candidate_actions().front(), 0.5, 4000);
    bool rejected_negative = false;
    bool rejected_nan = false;
    try {
        (void)evaluate_affine_reig(prior, profile, -0.01);
    } catch (const std::runtime_error&) { rejected_negative = true; }
    try {
        (void)evaluate_affine_reig(prior, profile,
            std::numeric_limits<double>::quiet_NaN());
    } catch (const std::runtime_error&) { rejected_nan = true; }
    require(rejected_negative && rejected_nan,
            "negative or non-finite KL ambiguity radius was accepted");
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
        {"conditional KL terms reproduce EIG", test_conditional_information_terms_reproduce_reference_eig},
        {"zero-radius REIG equals nominal EIG", test_zero_radius_reig_equals_nominal_eig},
        {"REIG monotone in KL ambiguity radius", test_reig_decreases_monotonically_with_ambiguity_radius},
        {"interior adversarial prior saturates KL radius", test_interior_adversarial_prior_saturates_kl_radius},
        {"REIG matches affine dual reference values", test_reig_matches_reference_affine_dual_values},
        {"large radius reaches minimum-information boundary", test_large_ambiguity_radius_reaches_minimum_information_boundary},
        {"REIG does not exceed nominal EIG", test_reig_is_not_greater_than_nominal_for_both_actions},
        {"invalid KL ambiguity radius rejected", test_invalid_ambiguity_radius_is_rejected},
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
    std::cout << "\nAL-129 EXP-129-HD-06 — affine REIG over KL ambiguity balls\n";
    const auto reig_prior = declared_prior();
    const auto reig_actions = candidate_actions();
    const std::vector<double> ambiguity_radii{0.0, 0.01, 0.05, 0.1, 0.2};
    for (const double radius : ambiguity_radii) {
        std::vector<RobustInformationScore> scores;
        for (const auto& action : reig_actions) {
            const auto profile = compute_conditional_information_profile(
                hypotheses(), reig_prior, action, 0.5, 4000);
            scores.push_back(evaluate_affine_reig(reig_prior, profile, radius));
        }
        std::cout << "epsilon=" << radius << " nats";
        for (const auto& score : scores) {
            std::cout << " " << score.action_id
                      << " REIG=" << score.affine_reig_nats
                      << " achieved_KL=" << score.achieved_kl_radius_nats
                      << " lambda=" << score.dual_temperature;
        }
        std::cout << " winner="
                  << (scores[0].affine_reig_nats >= scores[1].affine_reig_nats
                      ? scores[0].action_id : scores[1].action_id)
                  << '\n';
    }
    std::cout << "checks: " << passed << "/" << tests.size() << '\n';
    std::cout << "Scope: assumed finite hypothesis set, declared prior and Gaussian observation model; "
                 "no physical noise calibration, no real-world action authorization.\n";

    return passed == tests.size() ? 0 : 1;
}
