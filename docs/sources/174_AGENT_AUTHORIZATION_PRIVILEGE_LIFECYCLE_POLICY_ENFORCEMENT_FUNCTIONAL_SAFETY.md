# Research 174 — Agent authorization, privilege lifecycle, policy enforcement and functional safety

Curated references for AL-AR04-586. The collection covers AI agent identity, least privilege, delegation, authorization decision and enforcement points, zero-trust access, short-lived grants, human approval, safety engineering, industrial robot safeguards, secure software development and protocol-level authorization.

1. NIST (2023). Artificial Intelligence Risk Management Framework (AI RMF 1.0). https://doi.org/10.6028/NIST.AI.100-1

2. NIST (2024). Artificial Intelligence Risk Management Framework: Generative AI Profile. https://doi.org/10.6028/NIST.AI.600-1

3. NIST (2025). Design Tenets for Agent Identity Management Systems. https://www.nist.gov/blogs/cybersecurity-insights/design-tenets-agent-identity-management-systems

4. IEC (2010). IEC 61508: Functional safety of electrical/electronic/programmable electronic safety-related systems. https://www.iec.ch/functional-safety/faq

5. ISO (2025). ISO 10218-1:2025 Robotics — Safety requirements — Part 1: Industrial robots. https://www.iso.org/standard/73933.html

6. ISO (2025). ISO 10218-2:2025 Robotics — Safety requirements — Part 2: Industrial robot applications.

7. ISO (2010). ISO 12100: Safety of machinery — General principles for design — Risk assessment and risk reduction.

8. ISO (2015). ISO 13849-1: Safety of machinery — Safety-related parts of control systems — Part 1.

9. ISO (2015). ISO 13850: Safety of machinery — Emergency stop function — Principles for design.

10. IEC (2016). IEC 60204-1: Safety of machinery — Electrical equipment of machines — Part 1.

11. IEC (2021). IEC 62061: Safety of machinery — Functional safety of safety-related control systems.

12. Saltzer, J. H., & Schroeder, M. D. (1975). The protection of information in computer systems. Proceedings of the IEEE, 63(9), 1278–1308. https://doi.org/10.1109/PROC.1975.9939

13. Hardy, N. (1988). The confused deputy: (or why capabilities might have been invented). ACM SIGOPS Operating Systems Review, 22(4), 36–38. https://doi.org/10.1145/54289.871709

14. Sandhu, R. S., et al. (1996). Role-based access control models. Computer, 29(2), 38–47. https://doi.org/10.1109/2.485845

15. Hu, V. C., et al. (2014). Guide to Attribute Based Access Control. NIST SP 800-162. https://doi.org/10.6028/NIST.SP.800-162

16. Ferraiolo, D. F., Kuhn, D. R., & Chandramouli, R. (2003). Role-Based Access Control. Artech House.

17. Rose, S., et al. (2020). Zero Trust Architecture. NIST SP 800-207. https://doi.org/10.6028/NIST.SP.800-207

18. Souppaya, M., et al. (2022). Secure Software Development Framework (SSDF) Version 1.1. NIST SP 800-218. https://doi.org/10.6028/NIST.SP.800-218

19. OWASP Foundation (2025). OWASP Top 10 for LLM Applications. https://owasp.org/www-project-top-10-for-large-language-model-applications/

20. Cloud Security Alliance (2024). The Six Pillars of Agentic AI Security.

21. ITU-T FG-TIDA (2025). Security framework and requirements for authorization and privilege lifecycle management of AI agents, contribution 70 revision 1.1. https://tida-datatracker.org/doc/fg-tida-contribution-70/revision/1.1/

22. Hardt, D. (2012). The OAuth 2.0 Authorization Framework. RFC 6749. https://www.rfc-editor.org/rfc/rfc6749

23. Jones, M., Bradley, J., & Sakimura, N. (2015). JSON Web Token (JWT). RFC 7519. https://www.rfc-editor.org/rfc/rfc7519

24. Rescorla, E. (2018). The Transport Layer Security (TLS) Protocol Version 1.3. RFC 8446. https://www.rfc-editor.org/rfc/rfc8446

25. Birman, K. P. (1996). Building Secure and Reliable Network Applications. Manning Publications.

26. Schneider, F. B. (1999). Trust in cyberspace. National Academy Press. https://doi.org/10.17226/6161

27. NIST (2020). Security and Privacy Controls for Information Systems and Organizations. SP 800-53 Rev. 5. https://doi.org/10.6028/NIST.SP.800-53r5

28. NIST (2019). Risk Management Framework for Information Systems and Organizations. SP 800-37 Rev. 2. https://doi.org/10.6028/NIST.SP.800-37r2

## Research synthesis

Authorization should be deterministic, independently enforced and bound to identity, action, resource, purpose and current context. Short-lived, just-in-time and revocable privileges reduce the consequences of stale or compromised credentials. Policy reasoning must remain separate from the model's natural-language reasoning so untrusted content cannot change actual authority. Human approval must be informed, scoped and bound to the exact operation. For machinery and physical systems, hazard analysis, safety-related control systems and independent stop functions are essential; an AI permission layer is not a substitute for functional safety.

These sources inform the architecture. They do not certify a particular implementation, machine, deployment or safety integrity level.
