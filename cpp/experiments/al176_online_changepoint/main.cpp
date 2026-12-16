#include <algorithm>
#include <cmath>
#include <cstddef>
#include <functional>
#include <iomanip>
#include <iostream>
#include <limits>
#include <numeric>
#include <stdexcept>
#include <string>
#include <utility>
#include <vector>

namespace ithink::al176 {

constexpr double kProbabilityTolerance = 1e-10;
constexpr double kLogTwoPi = 1.83787706640934548356;

struct NormalKnownVarianceModel {
    double prior_mean{};
    double prior_mean_variance{};
    double observation_variance{};

    void validate() const {
        if (!std::isfinite(prior_mean) ||
            !std::isfinite(prior_mean_variance) ||
            !std::isfinite(observation_variance) ||
            prior_mean_variance <= 0.0 ||
            observation_variance <= 0.0) {
            throw std::runtime_error("normal model parameters must be finite and variances positive");
        }
    }

    double log_predictive(double observation,
                          double posterior_mean,
                          double posterior_mean_variance) const {
        validate();
        if (!std::isfinite(observation) ||
            !std::isfinite(posterior_mean) ||
            !std::isfinite(posterior_mean_variance) ||
            posterior_mean_variance <= 0.0) {
            throw std::runtime_error("invalid predictive input");
        }
        const double predictive_variance =
            observation_variance + posterior_mean_variance;
        const double residual = observation - posterior_mean;
        return -0.5 * (kLogTwoPi + std::log(predictive_variance) +
                       residual * residual / predictive_variance);
    }

    std::pair<double, double> update(double observation,
                                    double posterior_mean,
                                    double posterior_mean_variance) const {
        validate();
        if (!std::isfinite(observation) ||
            !std::isfinite(posterior_mean) ||
            !std::isfinite(posterior_mean_variance) ||
            posterior_mean_variance <= 0.0) {
            throw std::runtime_error("invalid posterior update input");
        }
        const double observation_precision = 1.0 / observation_variance;
        const double prior_precision = 1.0 / posterior_mean_variance;
        const double updated_variance =
            1.0 / (prior_precision + observation_precision);
        const double updated_mean =
            updated_variance *
            (posterior_mean * prior_precision + observation * observation_precision);
        return {updated_mean, updated_variance};
    }
};

struct RunState {
    std::size_t run_length{};
    double log_posterior{};
    double posterior_mean{};
    double posterior_mean_variance{};
};

struct ChangePointSummary {
    std::size_t observation_index{};
    double probability_at_current_boundary{};
    double probability_change_within_recent_window{};
    std::size_t map_run_length{};
    double posterior_entropy_nats{};
    double log_predictive_density{};
    double posterior_mass{};
    std::vector<double> run_length_posterior;
};

double log_add_exp(double left, double right) {
    if (left == -std::numeric_limits<double>::infinity()) return right;
    if (right == -std::numeric_limits<double>::infinity()) return left;
    const double maximum = std::max(left, right);
    return maximum + std::log(std::exp(left - maximum) + std::exp(right - maximum));
}

double log_sum_exp(const std::vector<double>& values) {
    double result = -std::numeric_limits<double>::infinity();
    for (const double value : values) result = log_add_exp(result, value);
    return result;
}

class BayesianOnlineChangePointDetector {
public:
    using HazardFunction = std::function<double(std::size_t)>;

    BayesianOnlineChangePointDetector(NormalKnownVarianceModel model,
                                       HazardFunction hazard)
        : model_(std::move(model)), hazard_(std::move(hazard)) {
        model_.validate();
        if (!hazard_) throw std::runtime_error("hazard function is required");
    }

    ChangePointSummary update(double observation, std::size_t recent_window = 5) {
        if (!std::isfinite(observation)) {
            throw std::runtime_error("non-finite observation rejected");
        }
        if (recent_window == 0) {
            throw std::runtime_error("recent change window must be positive");
        }

        if (states_.empty()) {
            const double log_predictive = model_.log_predictive(
                observation, model_.prior_mean, model_.prior_mean_variance);
            const auto [mean, variance] = model_.update(
                observation, model_.prior_mean, model_.prior_mean_variance);
            states_.push_back({0, 0.0, mean, variance});
            ++observation_count_;
            return summarize(0.0, log_predictive, recent_window);
        }

        const double reset_log_predictive = model_.log_predictive(
            observation, model_.prior_mean, model_.prior_mean_variance);
        const auto [reset_mean, reset_variance] = model_.update(
            observation, model_.prior_mean, model_.prior_mean_variance);

        std::vector<double> reset_log_terms;
        reset_log_terms.reserve(states_.size());
        std::vector<RunState> next_states;
        next_states.reserve(states_.size() + 1);

        for (const auto& state : states_) {
            const double hazard = hazard_(state.run_length);
            if (!std::isfinite(hazard) || hazard < 0.0 || hazard > 1.0) {
                throw std::runtime_error("hazard must be finite and within [0,1]");
            }

            const double log_hazard =
                hazard == 0.0 ? -std::numeric_limits<double>::infinity()
                              : std::log(hazard);
            const double log_survival =
                hazard == 1.0 ? -std::numeric_limits<double>::infinity()
                              : std::log1p(-hazard);

            if (std::isfinite(log_hazard)) {
                reset_log_terms.push_back(
                    state.log_posterior + log_hazard + reset_log_predictive);
            }

            if (std::isfinite(log_survival)) {
                const double growth_predictive = model_.log_predictive(
                    observation, state.posterior_mean,
                    state.posterior_mean_variance);
                const auto [growth_mean, growth_variance] = model_.update(
                    observation, state.posterior_mean,
                    state.posterior_mean_variance);
                next_states.push_back({
                    state.run_length + 1,
                    state.log_posterior + log_survival + growth_predictive,
                    growth_mean,
                    growth_variance
                });
            }
        }

        const double reset_log_mass = log_sum_exp(reset_log_terms);
        if (std::isfinite(reset_log_mass)) {
            next_states.push_back({
                0,
                reset_log_mass,
                reset_mean,
                reset_variance
            });
        }

        std::vector<double> joint_log_terms;
        joint_log_terms.reserve(next_states.size());
        for (const auto& state : next_states) {
            joint_log_terms.push_back(state.log_posterior);
        }
        const double log_predictive_density = log_sum_exp(joint_log_terms);
        if (!std::isfinite(log_predictive_density) || next_states.empty()) {
            throw std::runtime_error("run-length posterior normalization failed");
        }

        for (auto& state : next_states) {
            state.log_posterior -= log_predictive_density;
        }

        states_ = std::move(next_states);
        ++observation_count_;
        const double boundary_probability =
            std::isfinite(reset_log_mass)
                ? std::exp(reset_log_mass - log_predictive_density)
                : 0.0;
        return summarize(boundary_probability, log_predictive_density, recent_window);
    }

    const std::vector<RunState>& states() const noexcept { return states_; }
    std::size_t observation_count() const noexcept { return observation_count_; }

private:
    ChangePointSummary summarize(double boundary_probability,
                                 double log_predictive_density,
                                 std::size_t recent_window) const {
        ChangePointSummary result;
        result.observation_index = observation_count_;
        result.probability_at_current_boundary = boundary_probability;
        result.log_predictive_density = log_predictive_density;
        result.run_length_posterior.assign(observation_count_, 0.0);

        double maximum_probability = -1.0;
        std::size_t map_run_length = 0;
        for (const auto& state : states_) {
            const double probability = std::exp(state.log_posterior);
            result.posterior_mass += probability;
            if (state.run_length < recent_window) {
                result.probability_change_within_recent_window += probability;
            }
            if (probability > 0.0) {
                result.posterior_entropy_nats -= probability * std::log(probability);
            }
            if (probability > maximum_probability) {
                maximum_probability = probability;
                map_run_length = state.run_length;
            }
            if (state.run_length < result.run_length_posterior.size()) {
                result.run_length_posterior[state.run_length] = probability;
            }
        }
        result.map_run_length = map_run_length;
        if (std::abs(result.posterior_mass - 1.0) > kProbabilityTolerance) {
            throw std::runtime_error("run-length posterior does not sum to one");
        }
        return result;
    }

    NormalKnownVarianceModel model_;
    HazardFunction hazard_;
    std::vector<RunState> states_;
    std::size_t observation_count_{};
};

void require(bool condition, const std::string& message) {
    if (!condition) throw std::runtime_error(message);
}

std::vector<double> stable_stream(std::size_t count) {
    std::vector<double> values;
    values.reserve(count);
    for (std::size_t i = 0; i < count; ++i) {
        const double pattern = (i % 4 == 0) ? -0.20 :
                               (i % 4 == 1) ? 0.10 :
                               (i % 4 == 2) ? 0.20 : -0.10;
        values.push_back(pattern);
    }
    return values;
}

std::vector<double> shifted_stream() {
    auto values = stable_stream(60);
    const auto second = stable_stream(60);
    for (const double value : second) values.push_back(value + 3.0);
    return values;
}

NormalKnownVarianceModel fixture_model() {
    return {0.0, 4.0, 1.0};
}

BayesianOnlineChangePointDetector::HazardFunction constant_hazard(double mean_run_length) {
    if (!std::isfinite(mean_run_length) || mean_run_length <= 1.0) {
        throw std::runtime_error("mean run length must be finite and greater than one");
    }
    const double hazard = 1.0 / mean_run_length;
    return [hazard](std::size_t) { return hazard; };
}

void test_first_sample_initializes_without_claiming_preceding_change() {
    BayesianOnlineChangePointDetector detector(fixture_model(), constant_hazard(30.0));
    const auto result = detector.update(0.2);
    require(result.observation_index == 1, "first observation index must be one");
    require(result.probability_at_current_boundary == 0.0,
            "first observation must initialize the stream, not assert a prior boundary");
    require(result.posterior_mass == 1.0, "initial posterior is not normalized");
}

void test_posterior_normalizes_for_stable_and_shifted_stream() {
    BayesianOnlineChangePointDetector detector(fixture_model(), constant_hazard(30.0));
    const auto values = shifted_stream();
    for (std::size_t i = 0; i < values.size(); ++i) {
        const auto result = detector.update(values[i], 5);
        require(std::abs(result.posterior_mass - 1.0) < 1e-10,
                "posterior mass changed during online update");
        require(result.observation_index == i + 1,
                "stream observation index is inconsistent");
    }
}

void test_shift_raises_recent_change_probability() {
    BayesianOnlineChangePointDetector detector(fixture_model(), constant_hazard(30.0));
    const auto values = shifted_stream();
    double stable_mean_recent_mass = 0.0;
    for (std::size_t i = 0; i < 60; ++i) {
        stable_mean_recent_mass += detector.update(values[i], 5)
                                      .probability_change_within_recent_window;
    }
    stable_mean_recent_mass /= 60.0;

    double post_change_maximum = 0.0;
    for (std::size_t i = 60; i < values.size(); ++i) {
        const auto result = detector.update(values[i], 5);
        post_change_maximum = std::max(
            post_change_maximum, result.probability_change_within_recent_window);
    }
    require(post_change_maximum > stable_mean_recent_mass + 0.25,
            "mean shift did not increase recent-change posterior mass sufficiently");
}

void test_boundary_probability_is_data_dependent_under_constant_hazard() {
    BayesianOnlineChangePointDetector baseline(fixture_model(), constant_hazard(30.0));
    BayesianOnlineChangePointDetector surprise(fixture_model(), constant_hazard(30.0));
    for (int i = 0; i < 30; ++i) {
        (void)baseline.update(0.0);
        (void)surprise.update(0.0);
    }
    const auto ordinary = baseline.update(0.1);
    const auto changed = surprise.update(3.0);
    require(changed.probability_at_current_boundary >
                ordinary.probability_at_current_boundary,
            "current-boundary posterior did not respond to changed predictive evidence");
}

void test_zero_hazard_forces_growth_and_unit_hazard_forces_reset() {
    BayesianOnlineChangePointDetector no_changes(
        fixture_model(), [](std::size_t) { return 0.0; });
    (void)no_changes.update(0.0);
    const auto no_change = no_changes.update(0.0);
    require(no_change.probability_at_current_boundary == 0.0,
            "zero hazard must forbid changepoint transition");
    require(no_change.map_run_length == 1,
            "zero hazard must advance the run length");

    BayesianOnlineChangePointDetector always_changes(
        fixture_model(), [](std::size_t) { return 1.0; });
    (void)always_changes.update(0.0);
    const auto forced = always_changes.update(2.0);
    require(std::abs(forced.probability_at_current_boundary - 1.0) < 1e-12,
            "unit hazard must force a new run");
    require(forced.map_run_length == 0,
            "unit hazard must reset the run length");
}

void test_invalid_hazard_is_rejected() {
    BayesianOnlineChangePointDetector detector(
        fixture_model(), [](std::size_t) { return 1.2; });
    (void)detector.update(0.0);
    bool rejected = false;
    try {
        (void)detector.update(0.1);
    } catch (const std::runtime_error&) {
        rejected = true;
    }
    require(rejected, "hazard outside [0,1] was accepted");
}

void test_non_finite_observation_is_rejected() {
    BayesianOnlineChangePointDetector detector(fixture_model(), constant_hazard(30.0));
    bool rejected = false;
    try {
        (void)detector.update(std::numeric_limits<double>::quiet_NaN());
    } catch (const std::runtime_error&) {
        rejected = true;
    }
    require(rejected, "non-finite observation was accepted");
}

void test_run_length_distribution_retains_all_active_hypotheses() {
    BayesianOnlineChangePointDetector detector(fixture_model(), constant_hazard(30.0));
    for (int i = 0; i < 20; ++i) (void)detector.update(0.0);
    const auto result = detector.update(0.0);
    require(detector.states().size() == result.observation_index,
            "unpruned reference implementation must retain all feasible run lengths");
    require(result.run_length_posterior.size() == result.observation_index,
            "run-length posterior output has the wrong width");
}

void test_predictive_log_density_is_finite() {
    BayesianOnlineChangePointDetector detector(fixture_model(), constant_hazard(30.0));
    const auto values = shifted_stream();
    for (const double value : values) {
        const auto result = detector.update(value);
        require(std::isfinite(result.log_predictive_density),
                "predictive log evidence became non-finite");
    }
}

void test_missing_value_must_not_be_replaced_by_zero() {
    BayesianOnlineChangePointDetector detector(fixture_model(), constant_hazard(30.0));
    (void)detector.update(0.1);
    const auto count_before = detector.observation_count();
    bool rejected = false;
    try {
        (void)detector.update(std::numeric_limits<double>::quiet_NaN());
    } catch (const std::runtime_error&) {
        rejected = true;
    }
    require(rejected && detector.observation_count() == count_before,
            "missing observation was silently converted or advanced the stream");
}

} // namespace ithink::al176

int main() {
    using namespace ithink::al176;
    const std::vector<std::pair<std::string, void(*)()>> tests{
        {"first sample initialization", test_first_sample_initializes_without_claiming_preceding_change},
        {"posterior normalization", test_posterior_normalizes_for_stable_and_shifted_stream},
        {"mean shift raises recent-run mass", test_shift_raises_recent_change_probability},
        {"boundary probability reacts to predictive evidence", test_boundary_probability_is_data_dependent_under_constant_hazard},
        {"zero/unit hazard transition semantics", test_zero_hazard_forces_growth_and_unit_hazard_forces_reset},
        {"invalid hazard rejected", test_invalid_hazard_is_rejected},
        {"non-finite observation rejected", test_non_finite_observation_is_rejected},
        {"all run-length hypotheses retained", test_run_length_distribution_retains_all_active_hypotheses},
        {"predictive log density finite", test_predictive_log_density_is_finite},
        {"missing value is not replaced by zero", test_missing_value_must_not_be_replaced_by_zero}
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

    std::cout << "\nAL-176 — Bayesian online change-point detection\n";
    std::cout << "observations=120, hypotheses=all feasible run lengths, "
                 "likelihood=Gaussian known variance, hazard=constant 1/30\n";
    std::cout << "checks: " << passed << "/" << tests.size() << '\n';
    std::cout << "Scope: synthetic univariate stream; no real-world calibration, "
                 "no semantic event classification, no causal mechanism identification.\n";
    return passed == tests.size() ? 0 : 1;
}
