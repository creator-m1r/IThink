#include <cstddef>
#include <iostream>
#include <stdexcept>
#include <string>
#include <utility>

namespace ithink::al640 {

enum class Status { Admit, Quarantine };

struct Invocation {
    std::string runtime_id;
    std::size_t cycle{};
    std::string procedure_id;
    std::string procedure_version;
    std::string goal_id;
    std::size_t state_version{};
};

struct CurrentState {
    std::string runtime_id;
    std::size_t cycle{};
    std::string goal_id;
    std::size_t state_version{};
};

struct Decision {
    Status status{Status::Quarantine};
    std::string reason;
    std::string invocation_runtime_id;
    std::string current_runtime_id;
    std::string invocation_goal_id;
    std::string current_goal_id;
    std::size_t invocation_version{};
    std::size_t current_version{};
    std::size_t invocation_cycle{};
    std::size_t current_cycle{};
};

Decision assess(const Invocation& invocation, const CurrentState& current) {
    const auto result = [&invocation, &current](Status status, std::string reason) {
        return Decision{
            status,
            std::move(reason),
            invocation.runtime_id,
            current.runtime_id,
            invocation.goal_id,
            current.goal_id,
            invocation.state_version,
            current.state_version,
            invocation.cycle,
            current.cycle
        };
    };

    if (invocation.runtime_id.empty() || invocation.procedure_id.empty() ||
        invocation.procedure_version.empty() || invocation.goal_id.empty() ||
        invocation.cycle == 0 || current.runtime_id.empty() ||
        current.cycle == 0 || current.goal_id.empty()) {
        return result(Status::Quarantine, "INVALID_ADMISSION_CONTEXT");
    }
    if (invocation.runtime_id != current.runtime_id) {
        return result(Status::Quarantine, "RUNTIME_IDENTITY_MISMATCH");
    }
    if (invocation.cycle != current.cycle) {
        return result(Status::Quarantine, "CYCLE_VERSION_MISMATCH");
    }
    if (invocation.goal_id != current.goal_id) {
        return result(Status::Quarantine, "GOAL_ID_MISMATCH");
    }
    if (invocation.state_version != current.state_version) {
        return result(Status::Quarantine, "WORKING_STATE_VERSION_MISMATCH");
    }
    return result(Status::Admit, "INVOCATION_CONTEXT_CURRENT");
}

} // namespace ithink::al640

int main() {
    using namespace ithink::al640;
    const Invocation invocation{
        "system:al640", 1, "fixture.procedure", "1.0.0", "goal:al640", 3
    };
    const CurrentState current{"system:al640", 1, "goal:al640", 3};

    const auto admitted = assess(invocation, current);
    if (admitted.status != Status::Admit ||
        admitted.reason != "INVOCATION_CONTEXT_CURRENT") {
        throw std::runtime_error("current context admission failed");
    }
    if (admitted.invocation_runtime_id != admitted.current_runtime_id ||
        admitted.invocation_goal_id != admitted.current_goal_id) {
        throw std::runtime_error("admission identity evidence was not retained");
    }

    auto stale = current;
    stale.state_version = 4;
    const auto staleDecision = assess(invocation, stale);
    if (staleDecision.status != Status::Quarantine ||
        staleDecision.reason != "WORKING_STATE_VERSION_MISMATCH" ||
        staleDecision.invocation_version != 3 ||
        staleDecision.current_version != 4) {
        throw std::runtime_error("stale version quarantine failed");
    }

    auto staleCycle = current;
    staleCycle.cycle = 2;
    if (assess(invocation, staleCycle).reason != "CYCLE_VERSION_MISMATCH") {
        throw std::runtime_error("cycle mismatch failed");
    }

    auto wrongGoal = current;
    wrongGoal.goal_id = "goal:other";
    const auto goalDecision = assess(invocation, wrongGoal);
    if (goalDecision.reason != "GOAL_ID_MISMATCH" ||
        goalDecision.invocation_goal_id != "goal:al640" ||
        goalDecision.current_goal_id != "goal:other") {
        throw std::runtime_error("goal mismatch failed");
    }

    auto wrongIdentity = current;
    wrongIdentity.runtime_id = "system:other";
    if (assess(invocation, wrongIdentity).reason != "RUNTIME_IDENTITY_MISMATCH") {
        throw std::runtime_error("identity mismatch failed");
    }

    auto invalid = invocation;
    invalid.procedure_id.clear();
    if (assess(invalid, current).reason != "INVALID_ADMISSION_CONTEXT") {
        throw std::runtime_error("invalid context admitted");
    }

    auto future = invocation;
    future.state_version = 4;
    if (assess(future, current).reason != "WORKING_STATE_VERSION_MISMATCH") {
        throw std::runtime_error("future state version admitted");
    }

    if (current.state_version != 3 || current.cycle != 1) {
        throw std::runtime_error("read-only gate mutated state");
    }

    std::cout << "AL-640 result admission gate: PASS (9 assertions)\n";
    return 0;
}
