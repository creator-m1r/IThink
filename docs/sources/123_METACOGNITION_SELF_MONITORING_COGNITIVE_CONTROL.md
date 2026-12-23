# Research 123 — Metacognition, Self-Monitoring and Cognitive Control

## Назначение

Исследовательская основа AL-AR04-535 охватывает metacognitive monitoring, metacognitive control, confidence calibration, metareasoning, uncertainty communication и оценку собственных ограничений AI-систем. Источники используются для архитектурных требований и проектирования будущих проверок; они не подтверждают runtime-способности IThink.

## Источники

1. Nelson, T. O. & Narens, L. (1990). Metamemory: A Theoretical Framework and New Findings. *The Psychology of Learning and Motivation*, 26, 125–173. https://doi.org/10.1016/S0079-7421(08)60053-5 — классическая двухуровневая модель monitoring/control; применяется как функциональная аналогия, не как буквальная архитектура мозга.
2. Ackerman, R. & Thompson, V. A. (2017). Meta-Reasoning: Monitoring and Control of Thinking and Reasoning. *Trends in Cognitive Sciences*, 21(8), 607–617. https://doi.org/10.1016/j.tics.2017.05.004 — мониторинг хода рассуждения, уверенность и регулирование усилий.
3. Fleming, S. M. & Lau, H. (2014). How to Measure Metacognition. *Frontiers in Human Neuroscience*, 8, 443. https://doi.org/10.3389/fnhum.2014.00443 — различия метакогнитивной чувствительности и эффективности измерений.
4. Fleming, S. M. (2024). Metacognition and Confidence: A Review and Synthesis. *Annual Review of Psychology*, 75, 241–268. https://doi.org/10.1146/annurev-psych-022423-032425 — confidence, uncertainty и связь внутренних оценок с производительностью.
5. Richardson, B. H. & Ball, L. J. (2024). Progressing the Development of a Collaborative Metareasoning Framework: Prospects and Challenges. *Journal of Intelligence*, 12(3), 28. https://doi.org/10.3390/jintelligence12030028 — взаимодействие мониторинга, контроля и распределения когнитивных ресурсов.
6. Steyvers, M. & Peters, M. A. K. (2025). Metacognition and Uncertainty Communication in Humans and Large Language Models. *Current Directions in Psychological Science*. https://doi.org/10.1177/09637214251391158 — сравнение человеческой и LLM-метакогниции, confidence, uncertainty, calibration и sensitivity.
7. Luo, W. & Jho, H. (2026). Predictive metacognition: a neuro-computational framework for self-monitoring in large language models. *Scientific Reports*, 16, 23962. https://doi.org/10.1038/s41598-026-54840-2 — экспериментальный подход к self-monitoring и calibration в LLM; результаты конкретной экспериментальной конфигурации не следует обобщать на все модели.
8. OECD (2025). OECD AI Capability Indicators: Introducing the OECD AI Capability Indicators — Metacognition and critical thinking scale. https://www.oecd.org/en/publications/introducing-the-oecd-ai-capability-indicators_be745f04-en/full-report/component-6.html — оценка распознавания неизвестного, стратегии, критического мышления и необходимых сведений.
9. Guo, C., Pleiss, G., Sun, Y., Weinberger, K. Q. (2017). On Calibration of Modern Neural Networks. *Proceedings of ICML*, PMLR 70, 1321–1330. https://proceedings.mlr.press/v70/guo17a.html — post-hoc calibration, temperature scaling и Expected Calibration Error.
10. Brier, G. W. (1950). Verification of Forecasts Expressed in Terms of Probability. *Monthly Weather Review*, 78(1), 1–3. https://doi.org/10.1175/1520-0493(1950)078%3C0001:VOFEIT%3E2.0.CO;2 — proper scoring rule для вероятностных прогнозов.
11. Gneiting, T. & Raftery, A. E. (2007). Strictly Proper Scoring Rules, Prediction, and Estimation. *Journal of the American Statistical Association*, 102(477), 359–378. https://doi.org/10.1198/016214506000001437 — свойства proper scoring rules и оценка вероятностных прогнозов.
12. Lichtenstein, S., Fischhoff, B., Phillips, L. D. (1982). Calibration of Probabilities: The State of the Art to 1980. In *Judgment under Uncertainty: Heuristics and Biases*. Cambridge University Press. https://doi.org/10.1017/CBO9780511809477.023 — классические результаты и ограничения calibration research.
13. Ackerman, R. & Thompson, V. A. (2018). Slowing down and thinking straight: The role of metacognition in the formation of rational beliefs. *Current Directions in Psychological Science*. https://doi.org/10.1177/0963721417746792 — контроль усилий, замедление и пересмотр рассуждений.
14. Fleming, S. M. (2026). Towards an integrative neuroscience of metacognition. *Nature Reviews Neuroscience*, 27, 789–806. https://doi.org/10.1038/s41583-026-01081-x — интеграция локальной неопределённости, глобальных self-beliefs и контроля на разных временных масштабах.
15. von Zahn, M. et al. (2025). Knowing (Not) to Know: Explainable Artificial Intelligence and Human Metacognition. *Information Systems Research*. https://doi.org/10.1287/isre.2024.1431 — explainability, confidence calibration и решения о проверке/делегировании.

## Архитектурный синтез

- Monitoring и control — взаимосвязанные, но разные функции: оценка процесса не равна решению о следующем шаге.
- Confidence не гарантирует accuracy. Калибровка и чувствительность к конкретным ошибкам требуют отдельных метрик.
- Внутренние эвристические сигналы могут быть полезны для управления усилиями, но не должны выдаваться за ground truth.
- Метакогнитивная оценка зависит от модели мира и модели собственных возможностей; обе могут быть ошибочны.
- Контроль вычислительных ресурсов должен учитывать ожидаемую ценность дополнительного рассуждения, стоимость ошибки и альтернативные способы проверки.
- Abstention, запрос данных и эскалация — легитимные исходы при недостатке доказательств.
- Метрики должны проверяться по доменам, размерам выборок, сдвигам распределения и независимым исходам.
- Объяснение должно отделять наблюдаемое доказательство от самооценки и гипотезы.

## Ограничения

Нейронаучные механизмы не переносятся в программную архитектуру буквально. Метрики confidence calibration не измеряют субъективный опыт и не доказывают сознание. Результаты отдельных LLM-экспериментов зависят от модели, данных, протокола и метрик. AL-535 не утверждает, что текстовая самооценка уже является надёжным метапознанием.
