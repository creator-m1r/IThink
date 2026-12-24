#include <algorithm>
#include <cctype>
#include <cstdint>
#include <iostream>
#include <map>
#include <set>
#include <stdexcept>
#include <string>
#include <utility>
#include <vector>

namespace ithink::al560 {

enum class Lifecycle {
    Interrupted, Suspended, WaitingForInput, Blocked, Degraded,
    Complete, Failed, Cancelled, Running
};

enum class ResumeStatus {
    Admissible,
    InvalidCheckpoint,
    IdentityMismatch,
    CycleMismatch,
    StateVersionConflict,
    PolicyRevalidationRequired,
    PendingOperationReconciliationRequired,
    AuthorizationRefreshRequired,
    TerminalCheckpoint,
    UnsupportedLifecycle
};

struct Checkpoint {
    std::string system_identity;
    std::string cycle_id;
    std::string checkpoint_id;
    std::string stage;
    Lifecycle lifecycle{Lifecycle::Interrupted};
    std::uint64_t state_version{};
    std::uint64_t sequence{};
    std::map<std::string, std::string> policy_versions;
    std::string payload_digest;
    std::string checkpoint_digest;
    std::string previous_checkpoint_digest;
    std::vector<std::string> pending_operation_ids;
    std::vector<std::string> provenance_refs;
};

struct ResumeRequest {
    std::string system_identity;
    std::string cycle_id;
    std::uint64_t expected_state_version{};
    std::map<std::string, std::string> current_policy_versions;
    bool authorization_context_fresh{};
    bool integrity_verified{};
    std::string verified_checkpoint_digest;
};

struct ResumeAssessment {
    ResumeStatus status{ResumeStatus::InvalidCheckpoint};
    std::vector<std::string> reason_codes;
    bool may_restore_working_state{};
    bool may_replay_pending_operations{};
    bool may_perform_external_effects{};
};

bool all_non_empty(const std::vector<std::string>& values) {
    return std::all_of(values.begin(), values.end(), [](const std::string& value) {
        return !value.empty() && std::any_of(value.begin(), value.end(), [](unsigned char ch) {
            return std::isspace(ch) == 0;
        });
    });
}

bool is_hex_digest(const std::string& value) {
    return value.size() == 64 &&
        std::all_of(value.begin(), value.end(), [](unsigned char ch) {
            return (ch >= '0' && ch <= '9') || (ch >= 'a' && ch <= 'f');
        });
}

bool is_resumable(Lifecycle state) {
    return state == Lifecycle::Interrupted ||
           state == Lifecycle::Suspended ||
           state == Lifecycle::WaitingForInput ||
           state == Lifecycle::Blocked ||
           state == Lifecycle::Degraded;
}

ResumeAssessment assess_resume(const Checkpoint& checkpoint,
                               const ResumeRequest& request) {
    ResumeAssessment result;
    const auto reject = [&result](ResumeStatus status, const std::string& reason) {
        result.status = status;
        result.reason_codes.push_back(reason);
        result.may_restore_working_state = false;
        result.may_replay_pending_operations = false;
        result.may_perform_external_effects = false;
        return result;
    };

    if (checkpoint.system_identity.empty() || checkpoint.cycle_id.empty() ||
        checkpoint.checkpoint_id.empty() || checkpoint.stage.empty() ||
        checkpoint.state_version == 0 || checkpoint.sequence == 0 ||
        checkpoint.provenance_refs.empty() || checkpoint.policy_versions.empty() ||
        !all_non_empty(checkpoint.pending_operation_ids) ||
        !all_non_empty(checkpoint.provenance_refs) ||
        std::any_of(checkpoint.policy_versions.begin(), checkpoint.policy_versions.end(),
            [](const auto& entry) {
                const auto blank = [](const std::string& value) {
                    return value.empty() || std::all_of(value.begin(), value.end(), [](unsigned char ch) {
                        return std::isspace(ch) != 0;
                    });
                };
                return blank(entry.first) || blank(entry.second);
            }) ||
        !is_hex_digest(checkpoint.payload_digest) ||
        !is_hex_digest(checkpoint.checkpoint_digest) ||
        (!checkpoint.previous_checkpoint_digest.empty() &&
         !is_hex_digest(checkpoint.previous_checkpoint_digest))) {
        return reject(ResumeStatus::InvalidCheckpoint, "CHECKPOINT_STRUCTURE_INVALID");
    }
    if (!request.integrity_verified ||
        request.verified_checkpoint_digest != checkpoint.checkpoint_digest) {
        return reject(ResumeStatus::InvalidCheckpoint, "CHECKPOINT_INTEGRITY_NOT_VERIFIED");
    }
    if (request.system_identity != checkpoint.system_identity) {
        return reject(ResumeStatus::IdentityMismatch, "COGNITIVE_IDENTITY_MISMATCH");
    }
    if (request.cycle_id != checkpoint.cycle_id) {
        return reject(ResumeStatus::CycleMismatch, "CYCLE_ID_MISMATCH");
    }
    if (request.expected_state_version != checkpoint.state_version) {
        return reject(ResumeStatus::StateVersionConflict, "WORKING_STATE_VERSION_CONFLICT");
    }
    if (!is_resumable(checkpoint.lifecycle)) {
        return reject(ResumeStatus::TerminalCheckpoint, "CHECKPOINT_LIFECYCLE_NOT_RESUMABLE");
    }
    if (request.current_policy_versions != checkpoint.policy_versions) {
        return reject(ResumeStatus::PolicyRevalidationRequired, "POLICY_VERSION_CHANGED");
    }
    if (!checkpoint.pending_operation_ids.empty()) {
        return reject(ResumeStatus::PendingOperationReconciliationRequired,
                      "PENDING_OPERATIONS_REQUIRE_RECONCILIATION");
    }
    if (!request.authorization_context_fresh) {
        return reject(ResumeStatus::AuthorizationRefreshRequired,
                      "AUTHORIZATION_CONTEXT_MUST_BE_REFRESHED");
    }

    result.status = ResumeStatus::Admissible;
    result.reason_codes.push_back("CHECKPOINT_RESUME_ADMISSIBLE");
    result.may_restore_working_state = true;
    // A checkpoint never authorizes replay or external effects.
    result.may_replay_pending_operations = false;
    result.may_perform_external_effects = false;
    return result;
}

const char* to_string(ResumeStatus status) {
    switch (status) {
        case ResumeStatus::Admissible: return "ADMISSIBLE";
        case ResumeStatus::InvalidCheckpoint: return "INVALID_CHECKPOINT";
        case ResumeStatus::IdentityMismatch: return "IDENTITY_MISMATCH";
        case ResumeStatus::CycleMismatch: return "CYCLE_MISMATCH";
        case ResumeStatus::StateVersionConflict: return "STATE_VERSION_CONFLICT";
        case ResumeStatus::PolicyRevalidationRequired: return "POLICY_REVALIDATION_REQUIRED";
        case ResumeStatus::PendingOperationReconciliationRequired: return "PENDING_OPERATION_RECONCILIATION_REQUIRED";
        case ResumeStatus::AuthorizationRefreshRequired: return "AUTHORIZATION_REFRESH_REQUIRED";
        case ResumeStatus::TerminalCheckpoint: return "TERMINAL_CHECKPOINT";
        case ResumeStatus::UnsupportedLifecycle: return "UNSUPPORTED_LIFECYCLE";
    }
    return "UNKNOWN";
}

} // namespace ithink::al560

int main() {
    using namespace ithink::al560;
    const std::string digest(64, 'a');
    Checkpoint checkpoint{
        "ithink:system:primary", "cycle:2026-12-24:001", "checkpoint:001",
        "VERIFICATION", Lifecycle::Interrupted, 17, 3,
        {{"decision-policy", "4"}, {"memory-contract", "2"}},
        digest, digest, std::string(64, 'b'), {}, {"trace:001", "snapshot:017"}
    };
    ResumeRequest request{
        "ithink:system:primary", "cycle:2026-12-24:001", 17,
        {{"decision-policy", "4"}, {"memory-contract", "2"}},
        true, true, digest
    };

    auto assessment = assess_resume(checkpoint, request);
    if (assessment.status != ResumeStatus::Admissible ||
        !assessment.may_restore_working_state ||
        assessment.may_replay_pending_operations ||
        assessment.may_perform_external_effects) {
        throw std::runtime_error("valid checkpoint admission contract failed");
    }

    auto altered = request;
    altered.system_identity = "ithink:system:other";
    if (assess_resume(checkpoint, altered).status != ResumeStatus::IdentityMismatch)
        throw std::runtime_error("identity mismatch was not rejected");

    altered = request;
    altered.expected_state_version = 18;
    if (assess_resume(checkpoint, altered).status != ResumeStatus::StateVersionConflict)
        throw std::runtime_error("state version conflict was not rejected");

    altered = request;
    altered.current_policy_versions["decision-policy"] = "5";
    if (assess_resume(checkpoint, altered).status != ResumeStatus::PolicyRevalidationRequired)
        throw std::runtime_error("policy drift was not rejected");

    auto pending = checkpoint;
    pending.pending_operation_ids = {"operation:uncertain"};
    if (assess_resume(pending, request).status != ResumeStatus::PendingOperationReconciliationRequired)
        throw std::runtime_error("pending operation replay boundary was not enforced");

    altered = request;
    altered.authorization_context_fresh = false;
    if (assess_resume(checkpoint, altered).status != ResumeStatus::AuthorizationRefreshRequired)
        throw std::runtime_error("stale authorization context was not rejected");

    altered = request;
    altered.integrity_verified = false;
    if (assess_resume(checkpoint, altered).status != ResumeStatus::InvalidCheckpoint)
        throw std::runtime_error("unverified integrity was not rejected");

    auto terminal = checkpoint;
    terminal.lifecycle = Lifecycle::Complete;
    if (assess_resume(terminal, request).status != ResumeStatus::TerminalCheckpoint)
        throw std::runtime_error("terminal checkpoint was accepted");

    std::cout << "AL560 cycle checkpoint admission: PASS (7 assertions)\n";
    return 0;
}
