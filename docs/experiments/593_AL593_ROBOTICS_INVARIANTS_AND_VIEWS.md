# AL-593 — Invariant register and read-only audit projections

**Parent:** AL-AR04-593. **Invariant range:** INV-593-001…300. **Read-only views:** 26. **Level:** L1 documentary.

## Normative invariant register

A violated invariant blocks the affected claim, plan or state transition until an accountable disposition is recorded. These invariants constrain reasoning and evidence; they do not themselves implement a safety-rated controller.

- **INV-593-001 — Embodiment identity and task context:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-002 — Embodiment identity and task context:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-003 — Embodiment identity and task context:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-004 — Embodiment identity and task context:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-005 — Embodiment identity and task context:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-006 — Embodiment identity and task context:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-007 — Embodiment identity and task context:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-008 — Embodiment identity and task context:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-009 — Embodiment identity and task context:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-010 — Embodiment identity and task context:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-011 — Kinematic topology and joint semantics:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-012 — Kinematic topology and joint semantics:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-013 — Kinematic topology and joint semantics:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-014 — Kinematic topology and joint semantics:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-015 — Kinematic topology and joint semantics:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-016 — Kinematic topology and joint semantics:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-017 — Kinematic topology and joint semantics:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-018 — Kinematic topology and joint semantics:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-019 — Kinematic topology and joint semantics:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-020 — Kinematic topology and joint semantics:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-021 — Coordinate frames and transforms:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-022 — Coordinate frames and transforms:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-023 — Coordinate frames and transforms:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-024 — Coordinate frames and transforms:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-025 — Coordinate frames and transforms:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-026 — Coordinate frames and transforms:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-027 — Coordinate frames and transforms:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-028 — Coordinate frames and transforms:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-029 — Coordinate frames and transforms:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-030 — Coordinate frames and transforms:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-031 — Configuration space and joint limits:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-032 — Configuration space and joint limits:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-033 — Configuration space and joint limits:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-034 — Configuration space and joint limits:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-035 — Configuration space and joint limits:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-036 — Configuration space and joint limits:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-037 — Configuration space and joint limits:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-038 — Configuration space and joint limits:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-039 — Configuration space and joint limits:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-040 — Configuration space and joint limits:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-041 — Forward and inverse kinematics:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-042 — Forward and inverse kinematics:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-043 — Forward and inverse kinematics:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-044 — Forward and inverse kinematics:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-045 — Forward and inverse kinematics:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-046 — Forward and inverse kinematics:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-047 — Forward and inverse kinematics:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-048 — Forward and inverse kinematics:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-049 — Forward and inverse kinematics:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-050 — Forward and inverse kinematics:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-051 — Jacobians and singularities:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-052 — Jacobians and singularities:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-053 — Jacobians and singularities:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-054 — Jacobians and singularities:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-055 — Jacobians and singularities:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-056 — Jacobians and singularities:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-057 — Jacobians and singularities:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-058 — Jacobians and singularities:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-059 — Jacobians and singularities:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-060 — Jacobians and singularities:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-061 — Dynamics and inertial parameters:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-062 — Dynamics and inertial parameters:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-063 — Dynamics and inertial parameters:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-064 — Dynamics and inertial parameters:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-065 — Dynamics and inertial parameters:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-066 — Dynamics and inertial parameters:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-067 — Dynamics and inertial parameters:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-068 — Dynamics and inertial parameters:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-069 — Dynamics and inertial parameters:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-070 — Dynamics and inertial parameters:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-071 — Actuators, transmissions and power:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-072 — Actuators, transmissions and power:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-073 — Actuators, transmissions and power:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-074 — Actuators, transmissions and power:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-075 — Actuators, transmissions and power:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-076 — Actuators, transmissions and power:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-077 — Actuators, transmissions and power:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-078 — Actuators, transmissions and power:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-079 — Actuators, transmissions and power:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-080 — Actuators, transmissions and power:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-081 — Compliance, vibration and structural limits:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-082 — Compliance, vibration and structural limits:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-083 — Compliance, vibration and structural limits:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-084 — Compliance, vibration and structural limits:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-085 — Compliance, vibration and structural limits:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-086 — Compliance, vibration and structural limits:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-087 — Compliance, vibration and structural limits:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-088 — Compliance, vibration and structural limits:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-089 — Compliance, vibration and structural limits:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-090 — Compliance, vibration and structural limits:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-091 — Sensor contracts and calibration:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-092 — Sensor contracts and calibration:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-093 — Sensor contracts and calibration:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-094 — Sensor contracts and calibration:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-095 — Sensor contracts and calibration:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-096 — Sensor contracts and calibration:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-097 — Sensor contracts and calibration:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-098 — Sensor contracts and calibration:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-099 — Sensor contracts and calibration:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-100 — Sensor contracts and calibration:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-101 — Time alignment and state estimation:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-102 — Time alignment and state estimation:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-103 — Time alignment and state estimation:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-104 — Time alignment and state estimation:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-105 — Time alignment and state estimation:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-106 — Time alignment and state estimation:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-107 — Time alignment and state estimation:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-108 — Time alignment and state estimation:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-109 — Time alignment and state estimation:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-110 — Time alignment and state estimation:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-111 — Perception and unknown-space handling:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-112 — Perception and unknown-space handling:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-113 — Perception and unknown-space handling:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-114 — Perception and unknown-space handling:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-115 — Perception and unknown-space handling:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-116 — Perception and unknown-space handling:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-117 — Perception and unknown-space handling:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-118 — Perception and unknown-space handling:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-119 — Perception and unknown-space handling:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-120 — Perception and unknown-space handling:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-121 — Contact, force and tactile reasoning:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-122 — Contact, force and tactile reasoning:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-123 — Contact, force and tactile reasoning:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-124 — Contact, force and tactile reasoning:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-125 — Contact, force and tactile reasoning:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-126 — Contact, force and tactile reasoning:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-127 — Contact, force and tactile reasoning:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-128 — Contact, force and tactile reasoning:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-129 — Contact, force and tactile reasoning:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-130 — Contact, force and tactile reasoning:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-131 — Command, controller and physical-state distinction:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-132 — Command, controller and physical-state distinction:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-133 — Command, controller and physical-state distinction:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-134 — Command, controller and physical-state distinction:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-135 — Command, controller and physical-state distinction:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-136 — Command, controller and physical-state distinction:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-137 — Command, controller and physical-state distinction:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-138 — Command, controller and physical-state distinction:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-139 — Command, controller and physical-state distinction:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-140 — Command, controller and physical-state distinction:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-141 — Trajectory generation and feasibility:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-142 — Trajectory generation and feasibility:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-143 — Trajectory generation and feasibility:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-144 — Trajectory generation and feasibility:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-145 — Trajectory generation and feasibility:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-146 — Trajectory generation and feasibility:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-147 — Trajectory generation and feasibility:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-148 — Trajectory generation and feasibility:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-149 — Trajectory generation and feasibility:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-150 — Trajectory generation and feasibility:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-151 — Motion planning and collision reasoning:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-152 — Motion planning and collision reasoning:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-153 — Motion planning and collision reasoning:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-154 — Motion planning and collision reasoning:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-155 — Motion planning and collision reasoning:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-156 — Motion planning and collision reasoning:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-157 — Motion planning and collision reasoning:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-158 — Motion planning and collision reasoning:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-159 — Motion planning and collision reasoning:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-160 — Motion planning and collision reasoning:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-161 — Task planning and manipulation:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-162 — Task planning and manipulation:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-163 — Task planning and manipulation:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-164 — Task planning and manipulation:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-165 — Task planning and manipulation:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-166 — Task planning and manipulation:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-167 — Task planning and manipulation:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-168 — Task planning and manipulation:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-169 — Task planning and manipulation:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-170 — Task planning and manipulation:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-171 — Locomotion and terrain interaction:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-172 — Locomotion and terrain interaction:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-173 — Locomotion and terrain interaction:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-174 — Locomotion and terrain interaction:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-175 — Locomotion and terrain interaction:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-176 — Locomotion and terrain interaction:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-177 — Locomotion and terrain interaction:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-178 — Locomotion and terrain interaction:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-179 — Locomotion and terrain interaction:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-180 — Locomotion and terrain interaction:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-181 — Local limb autonomy and bounded control:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-182 — Local limb autonomy and bounded control:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-183 — Local limb autonomy and bounded control:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-184 — Local limb autonomy and bounded control:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-185 — Local limb autonomy and bounded control:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-186 — Local limb autonomy and bounded control:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-187 — Local limb autonomy and bounded control:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-188 — Local limb autonomy and bounded control:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-189 — Local limb autonomy and bounded control:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-190 — Local limb autonomy and bounded control:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-191 — Central coordination and shared world state:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-192 — Central coordination and shared world state:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-193 — Central coordination and shared world state:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-194 — Central coordination and shared world state:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-195 — Central coordination and shared world state:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-196 — Central coordination and shared world state:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-197 — Central coordination and shared world state:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-198 — Central coordination and shared world state:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-199 — Central coordination and shared world state:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-200 — Central coordination and shared world state:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-201 — Distributed timing and consistency:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-202 — Distributed timing and consistency:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-203 — Distributed timing and consistency:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-204 — Distributed timing and consistency:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-205 — Distributed timing and consistency:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-206 — Distributed timing and consistency:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-207 — Distributed timing and consistency:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-208 — Distributed timing and consistency:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-209 — Distributed timing and consistency:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-210 — Distributed timing and consistency:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-211 — Control stability and real-time evidence:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-212 — Control stability and real-time evidence:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-213 — Control stability and real-time evidence:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-214 — Control stability and real-time evidence:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-215 — Control stability and real-time evidence:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-216 — Control stability and real-time evidence:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-217 — Control stability and real-time evidence:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-218 — Control stability and real-time evidence:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-219 — Control stability and real-time evidence:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-220 — Control stability and real-time evidence:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-221 — Functional safety and protective systems:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-222 — Functional safety and protective systems:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-223 — Functional safety and protective systems:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-224 — Functional safety and protective systems:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-225 — Functional safety and protective systems:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-226 — Functional safety and protective systems:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-227 — Functional safety and protective systems:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-228 — Functional safety and protective systems:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-229 — Functional safety and protective systems:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-230 — Functional safety and protective systems:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-231 — Human-robot interaction and workspace:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-232 — Human-robot interaction and workspace:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-233 — Human-robot interaction and workspace:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-234 — Human-robot interaction and workspace:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-235 — Human-robot interaction and workspace:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-236 — Human-robot interaction and workspace:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-237 — Human-robot interaction and workspace:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-238 — Human-robot interaction and workspace:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-239 — Human-robot interaction and workspace:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-240 — Human-robot interaction and workspace:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-241 — Middleware and communication contracts:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-242 — Middleware and communication contracts:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-243 — Middleware and communication contracts:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-244 — Middleware and communication contracts:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-245 — Middleware and communication contracts:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-246 — Middleware and communication contracts:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-247 — Middleware and communication contracts:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-248 — Middleware and communication contracts:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-249 — Middleware and communication contracts:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-250 — Middleware and communication contracts:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-251 — Cybersecurity and command provenance:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-252 — Cybersecurity and command provenance:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-253 — Cybersecurity and command provenance:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-254 — Cybersecurity and command provenance:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-255 — Cybersecurity and command provenance:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-256 — Cybersecurity and command provenance:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-257 — Cybersecurity and command provenance:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-258 — Cybersecurity and command provenance:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-259 — Cybersecurity and command provenance:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-260 — Cybersecurity and command provenance:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-261 — Simulation and digital-twin credibility:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-262 — Simulation and digital-twin credibility:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-263 — Simulation and digital-twin credibility:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-264 — Simulation and digital-twin credibility:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-265 — Simulation and digital-twin credibility:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-266 — Simulation and digital-twin credibility:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-267 — Simulation and digital-twin credibility:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-268 — Simulation and digital-twin credibility:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-269 — Simulation and digital-twin credibility:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-270 — Simulation and digital-twin credibility:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-271 — System identification and parameter learning:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-272 — System identification and parameter learning:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-273 — System identification and parameter learning:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-274 — System identification and parameter learning:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-275 — System identification and parameter learning:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-276 — System identification and parameter learning:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-277 — System identification and parameter learning:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-278 — System identification and parameter learning:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-279 — System identification and parameter learning:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-280 — System identification and parameter learning:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-281 — Verification, validation and metrology:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-282 — Verification, validation and metrology:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-283 — Verification, validation and metrology:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-284 — Verification, validation and metrology:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-285 — Verification, validation and metrology:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-286 — Verification, validation and metrology:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-287 — Verification, validation and metrology:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-288 — Verification, validation and metrology:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-289 — Verification, validation and metrology:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-290 — Verification, validation and metrology:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.
- **INV-593-291 — Execution authorization, lifecycle and AL-588 handoff:** Every claim is bound to an immutable embodiment revision, task definition and operating context.
- **INV-593-292 — Execution authorization, lifecycle and AL-588 handoff:** Every physical quantity carries a dimension, unit, frame, timestamp and source identity.
- **INV-593-293 — Execution authorization, lifecycle and AL-588 handoff:** Unknown or unobserved state remains UNKNOWN; it is not replaced by a convenient nominal value.
- **INV-593-294 — Execution authorization, lifecycle and AL-588 handoff:** Estimated, simulated, calculated, commanded, measured and independently observed values remain distinct.
- **INV-593-295 — Execution authorization, lifecycle and AL-588 handoff:** Every transformation or derived result retains method, inputs, assumptions, uncertainty and applicability domain.
- **INV-593-296 — Execution authorization, lifecycle and AL-588 handoff:** Conflicting, failed, rejected, aborted and superseded evidence remains append-only and retrievable.
- **INV-593-297 — Execution authorization, lifecycle and AL-588 handoff:** Changes to geometry, payload, firmware, calibration, controller or environment trigger dependency impact analysis.
- **INV-593-298 — Execution authorization, lifecycle and AL-588 handoff:** Limits and acceptance criteria are fixed before evaluating the result and cannot be weakened retrospectively.
- **INV-593-299 — Execution authorization, lifecycle and AL-588 handoff:** Local subsystem autonomy cannot override global constraints, safety boundaries or authorization.
- **INV-593-300 — Execution authorization, lifecycle and AL-588 handoff:** Physical execution requires explicit AL-575 authorization and AL-586 execution governance.

## Read-only audit projections

### VIEW-593-01 — embodiment_configuration_registry

Versioned robot identity, task, environment, links, joints, actuators, sensors, software and safety subsystem configuration.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-02 — kinematic_topology_and_joint_limits

Link/joint graph, generalized coordinates, joint types, limits, loops, constraints and topology validation.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-03 — coordinate_frame_and_transform_audit

Frame tree, transform authority, convention, units, timestamp, calibration revision and disconnected/conflicting frames.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-04 — kinematic_solution_evidence

Forward/inverse kinematics, candidate solution sets, residuals, limits, singularity metrics and model provenance.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-05 — dynamics_and_inertial_parameter_ledger

Mass, center of mass, inertia, friction, compliance, external wrench, parameter source and identification status.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-06 — actuator_transmission_capability

Motor/drive/transmission envelopes, torque-speed, thermal, power, backlash, brake and measured-versus-declared capability.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-07 — sensor_calibration_and_health

Sensor contracts, calibration status, extrinsics, timestamp quality, noise, bias, health and recalibration triggers.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-08 — state_estimation_and_fusion_trace

Raw observations, aligned samples, estimator outputs, covariance, innovations, stale data and unresolved conflicts.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-09 — perception_contact_and_unknown_space

Objects, obstacles, occlusion, contact hypotheses, force/tactile evidence and unknown-region boundaries.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-10 — trajectory_feasibility_and_constraints

Paths, time parameterization, joint/velocity/acceleration/jerk/torque limits, collision margins and controller compatibility.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-11 — collision_scene_and_environment_freshness

Robot/tool/payload geometry, human/dynamic obstacle model, scene timestamp and uncertainty envelope.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-12 — limb_local_state_and_reflex_audit

Per-limb state contracts, local control bounds, faults, resource state, rejected requests and fallback transitions.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-13 — central_coordination_and_conflict_log

Global goals, task allocation, load sharing, local/global discrepancies, arbitration and conflict history.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-14 — distributed_clock_and_deadline_health

Clock domains, synchronization error, message age, latency, jitter, deadline misses and overload events.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-15 — controller_stability_and_realtime_evidence

Plant/controller revision, sample rate, saturation, watchdog, stability evidence and measured worst-case timing.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-16 — functional_safety_and_validation_matrix

Hazards, safety functions, protective devices, required integrity/performance, validation evidence and responsible authority.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-17 — human_workspace_and_interaction_modes

Human presence estimates, workspace boundaries, operating modes, protective measures and validated application conditions.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-18 — middleware_interface_and_lifecycle

Nodes/components, topics/services/actions, message types, QoS, lifecycle states, version and fault handling.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-19 — cybersecurity_command_lineage

Authenticated principal, command source, configuration changes, access policy, secure update and audit trail.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-20 — simulation_to_physical_discrepancy

Model purpose, validation domain, parameter versions, simulated outputs, physical observations and discrepancy register.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-21 — system_identification_and_learning_candidates

Experiment design, excitation limits, fitted parameters, independent validation, uncertainty and candidate skill/model revisions.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-22 — verification_validation_and_metrology

Requirement links, test method, calibration, uncertainty, verification results and independent physical validation.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-23 — fault_recovery_and_degradation

Fault hypotheses, detection evidence, degraded capability, safe state, recovery prerequisites and unresolved risk.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-24 — maintenance_and_embodiment_lifecycle

Wear, thermal drift, backlash, sensor aging, service events, calibration changes and end-of-life status.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-25 — physical_action_request_audit

Bounded requested task, preconditions, workspace, limits, abort semantics, AL-575 decision and AL-586 execution record.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

### VIEW-593-26 — knowledge_provenance_and_al588_candidates

Source episode, embodiment context, model revision, validation evidence, limitations and owner-governed candidate status.

**Required behavior:** read-only projection; preserve exact source IDs, revisions, frame/unit/time semantics, evidence class, uncertainty, unknown markers, access policy and audit lineage. No projection may write to a controller, change a configuration or authorize motion.

## Common evidence envelope

Every record carries immutable ID, embodiment revision, task/context ID, source component, event/acquisition/arrival times where applicable, coordinate frame, units, evidence class, method/software revision, uncertainty, validity domain, health/quality flags, reviewer and status. Derived claims must be reproducible from identified source records and a versioned transformation.

The views expose command intent and physical observation as separate columns. A requested trajectory is never rendered as an achieved trajectory unless independent evidence supports that conclusion.
