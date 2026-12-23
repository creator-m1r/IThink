# Research 206 — Social commitments, goal lifecycle and verifiable interaction protocols

**Associated architecture:** AL-AR04-618 — External Commitment Semantics and Discharge Evidence.  
**Scope:** Research informs formal semantics for directed debtor/creditor relations, conditional activation, lifecycle transitions, observability and protocol compliance. It does not establish legal enforceability or prove any specific commitment.

## Sources

1. **Baldoni, Baroglio, Chopra & Singh (2015), Composing and Verifying Commitment-Based Multiagent Protocols, IJCAI.** Formalizes debtor/creditor commitments, create/cancel/release/assign/delegate/discharge operations, lifecycle states and verifiability from observable events. https://ijcai.org/proceedings/2015/9
2. **Yolum & Singh, Commitment Machines.** Dynamic social commitments and lifecycle semantics, including conditional, active, fulfilled and violated states. https://webspace.science.uu.nl/~yolum001/papers/jaamas-dynamic-commitments.pdf
3. **Thangarajah et al. (2010), On the Life-Cycle of BDI Agent Goals, ECAI.** Goal adoption, active/suspended states, achievement, failure and dropping; helps distinguish internal goal lifecycle from social commitment. https://homepage.tudelft.nl/0p6y8/papers/n79.pdf
4. **Singh (2008), Semantics of Business Contracts for Agent Communication.** Commitment-based semantics for communication and interaction. https://www.csc2.ncsu.edu/faculty/mpsingh/papers/mas/AAMAS-ProMAS-11.pdf
5. **Commitments and interaction norms in organisations.** Reviews commitment lifecycle variation, delegation, cancellation, satisfaction and interaction protocols. https://starlab.ewi.tudelft.nl/papers/j18.pdf
6. **Formalizing Communication Protocols for Multiagent Systems (IJCAI 2007).** Describes conditional commitment activation and discharge based on antecedent and consequent events. https://ijcai.org/proceedings/2007/245
7. **Computational Accountability in MAS Organizations with ADOPT.** Describes debtor/creditor commitments and operations including create, cancel, release, discharge, assign and delegate. https://www.mdpi.com/2076-3417/8/4/489
8. **Commitments and conventions: The foundation of coordination in multi-agent systems (Cambridge, 2009).** Frames commitments and conventions as coordination and monitoring mechanisms. https://www.cambridge.org/core/journals/knowledge-engineering-review/article/abs/commitments-and-conventions-the-foundation-of-coordination-in-multi-agent-systems/0413A9561EBA36994A0C465F6A37436F
9. **Conversational semantics sustained by commitments (Autonomous Agents and Multi-Agent Systems, 2007).** Connects dialogue acts, adoption, fulfillment, violation and discharge in conversational interaction. https://link.springer.com/article/10.1007/s10458-006-9005-1
10. **Planning and the Control of Action — Goals and Implementation Intentions.** Distinguishes goal setting from goal striving and discusses the intention–behavior gap. https://link.springer.com/chapter/10.1007/978-3-319-44588-5_10

## Synthesis and limitations

Commitment-based interaction literature treats a social commitment as a directed relation from debtor to creditor, often conditional on an antecedent and requiring a consequent. It models creation, activation/detachment, discharge, expiry, violation, cancellation, release, delegation and assignment as distinct operations. Protocol verifiability depends on whether parties can observe the events that establish these transitions. BDI goal lifecycle research, by contrast, studies an agent's internal goals and their adoption, suspension, resumption, achievement or failure. These are related but different semantic domains.

AL-618 adopts the directed social-commitment contract and observable transition evidence while preserving canonical storage in AL-534/AL-542 and governance in AL-548. The literature does not decide legal enforceability, agency, consent or liability in any jurisdiction. An implementation must not infer these from formal state labels alone.
