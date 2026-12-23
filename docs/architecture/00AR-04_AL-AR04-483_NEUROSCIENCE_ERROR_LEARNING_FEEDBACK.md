# AL-AR04-483 — Нейробиология обучения на ошибках, предсказательных расхождениях и обратной связи

**Версия:** 1.0. **Статус:** documentary L1 evidence supplement.  
**Правило проекта:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение
AL-483 описывает полный контур работы с ошибкой: предсказание до результата, наблюдение, оценка качества измерения, классификация расхождения, причинная диагностика, выбор коррекции и независимая проверка. Ошибка — не один универсальный сигнал. Неожиданность, uncertainty и prediction error — разные признаки.

## 2. Канонические владельцы
AL-073 — единая Cognitive Identity/runtime; AL-423 — единственная World Model; AL-247 — internal models, prediction error and counterfactual reasoning; AL-095/100 — causal model and prediction-error revision; AL-214 — единственная learning trajectory; AL-435/470 — confidence and metacognition; AL-436/437 — semantic integration and abstraction; AL-441 — executive control; AL-417 — action authorization; AL-028/420 — execution/orchestration; AL-182/183 — provenance; AL-074/023/177/178/245 — memory and consolidation; AL-471/472 — agency and sensorimotor representation; AL-481/482 — continual learning and skill acquisition.

**Запрет:** AL-483 не создаёт второй prediction-error engine, learner, evidence engine, evaluator, belief database, World Model или action planner.

## 3. Научные основания
- Мета-анализ FRN в когнитивных и моторных задачах показывает, что обработка обратной связи зависит от домена; в моторных задачах ошибка может возникать при выборе и при исполнении. [Faßbender et al., 2023](https://doi.org/10.1111/psyp.14439).
- Обзор EEG performance monitoring описывает преобразование сигналов ошибки/feedback в адаптационные сигналы; EEG-компонент не является готовым алгоритмом. [2024 review](https://doi.org/10.1111/psyp.14553).
- Мета-анализ нейровизуализационных исследований cognitive control рассматривает обработку успешных и ошибочных ответов; оценка результата и адаптация должны различаться. [Cieslik et al., 2024](https://doi.org/10.1016/j.neubiorev.2023.105468).
- Временной профиль немедленной и задержанной положительной обратной связи влияет на обработку prediction error. Отложенный результат нельзя без проверки приписывать последнему действию. [Weber & Bellebaum, 2024](https://doi.org/10.1038/s41598-024-60328-8).
- Сенсорная неопределённость влияет на использование обратной связи и адаптацию feedforward-планов. Расхождение интерпретируется вместе с качеством измерения. [Hewitson et al., 2023](https://doi.org/10.1371/journal.pcbi.1010526).
- Reward prediction error связан с обновлением ожиданий, но не является универсальной мерой сенсорных, причинных, временных и семантических расхождений. [Review, 2023](https://doi.org/10.3389/fnins.2023.1171612).
- Внутренние прогнозы могут помогать обучению, но также усиливать ошибочные ожидания, если представления не соответствуют задаче. Самоподтверждение не заменяет независимую проверку. [Trends in Cognitive Sciences, 2024](https://doi.org/10.1016/j.tics.2024.09.005).
- Metric error monitoring рассматривает направление и величину собственного промаха; самооценка передаётся AL-435/470 для калибровки, а не принимается за ground truth. [European Journal of Neuroscience, 2023](https://doi.org/10.1111/ejn.16182).

## 4. Обязательные различия
| Различие | Сохраняемая информация |
|---|---|
| Prediction / observation | прогноз до события отдельно от результата |
| Prediction error / uncertainty | величина расхождения отдельно от надёжности |
| Signed / unsigned | направление отдельно от величины |
| Sensory / reward | физическое отличие отдельно от оценки результата |
| Selection / execution | ошибка выбора отдельно от исполнения |
| Model / measurement | ошибка объяснения отдельно от дефекта измерения |
| Immediate / delayed | задержка и осторожная причинная атрибуция |
| Online correction / learning | текущая компенсация отдельно от изменения будущей модели |
| Local / global revision | параметр отдельно от пересмотра механизма |
| Subjective / objective | самооценка отдельно от независимой проверки |

## 5. Шестьдесят пять алгоритмов
### AL483.01 — Prediction registration

Функция: Prediction registration. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.02 — Prediction versus observation

Функция: Prediction versus observation. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.03 — Prediction-error taxonomy

Функция: Prediction-error taxonomy. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.04 — Signed error

Функция: Signed error. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.05 — Unsigned error

Функция: Unsigned error. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.06 — Multidimensional discrepancy

Функция: Multidimensional discrepancy. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.07 — Goal-relative error

Функция: Goal-relative error. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.08 — Observation provenance

Функция: Observation provenance. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.09 — Measurement validity

Функция: Measurement validity. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.10 — Measurement uncertainty

Функция: Measurement uncertainty. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.11 — Temporal alignment

Функция: Temporal alignment. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.12 — State comparison

Функция: State comparison. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.13 — Discrepancy localization

Функция: Discrepancy localization. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.14 — Selection error

Функция: Selection error. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.15 — Execution error

Функция: Execution error. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.16 — Model error

Функция: Model error. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.17 — Prediction error

Функция: Prediction error. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.18 — Feedback error

Функция: Feedback error. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.19 — Source conflict

Функция: Source conflict. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.20 — Causal diagnosis

Функция: Causal diagnosis. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.21 — Alternative explanations

Функция: Alternative explanations. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.22 — Discriminating test

Функция: Discriminating test. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.23 — Error magnitude

Функция: Error magnitude. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.24 — Novelty detection

Функция: Novelty detection. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.25 — Environmental volatility

Функция: Environmental volatility. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.26 — Change-point detection

Функция: Change-point detection. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.27 — Correction classification

Функция: Correction classification. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.28 — Local correction

Функция: Local correction. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.29 — Global model revision

Функция: Global model revision. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.30 — Hypothesis preservation

Функция: Hypothesis preservation. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.31 — Correction cost

Функция: Correction cost. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.32 — Risk and reversibility

Функция: Risk and reversibility. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.33 — Post-correction verification

Функция: Post-correction verification. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.34 — Repeated-error analysis

Функция: Repeated-error analysis. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.35 — Positive feedback interpretation

Функция: Positive feedback interpretation. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.36 — Negative feedback interpretation

Функция: Negative feedback interpretation. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.37 — Delayed feedback

Функция: Delayed feedback. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.38 — Credit assignment

Функция: Credit assignment. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.39 — Sparse feedback

Функция: Sparse feedback. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.40 — Partial feedback

Функция: Partial feedback. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.41 — Counterfactual comparison

Функция: Counterfactual comparison. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.42 — Control versus learning

Функция: Control versus learning. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.43 — Online correction

Функция: Online correction. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.44 — Across-trial adaptation

Функция: Across-trial adaptation. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.45 — Feedback schedule

Функция: Feedback schedule. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.46 — Self-generated prediction

Функция: Self-generated prediction. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.47 — Error awareness

Функция: Error awareness. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.48 — Confidence update

Функция: Confidence update. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.49 — Stop condition

Функция: Stop condition. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.50 — Escalation

Функция: Escalation. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.51 — Knowledge revision

Функция: Knowledge revision. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.52 — Skill correction

Функция: Skill correction. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.53 — Memory consolidation

Функция: Memory consolidation. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.54 — Evidence provenance

Функция: Evidence provenance. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.55 — Reward-error boundary

Функция: Reward-error boundary. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.56 — Human/tool feedback

Функция: Human/tool feedback. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.57 — Simulation boundary

Функция: Simulation boundary. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.58 — Safety boundary

Функция: Safety boundary. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.59 — Correction explanation

Функция: Correction explanation. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.60 — Rollback

Функция: Rollback. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.61 — Transfer validation

Функция: Transfer validation. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.62 — Drift monitoring

Функция: Drift monitoring. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.63 — Independent evaluation

Функция: Independent evaluation. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.64 — No silent self-modification

Функция: No silent self-modification. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

### AL483.65 — No duplicate error engine

Функция: No duplicate error engine. Сохранять контекст, источник, условия применимости и границы неопределённости; передавать изменение знаний, обучения, уверенности и исполнения соответствующему каноническому владельцу.

## 6. Взаимодействие в едином мозге
1. AL-247 формирует и сопоставляет внутренние прогнозы и контрфактические варианты; AL-423 остаётся единственной World Model.
2. Наблюдения и происхождение связываются через AL-182/183; uncertainty не исчезает при интеграции.
3. AL-095/100 участвуют в причинной диагностике и пересмотре причинных моделей.
4. AL-436/437 интегрируют смысл и абстракции; AL-214 управляет корректирующим обучением.
5. AL-435/470 оценивают субъективную уверенность и точность самоконтроля.
6. AL-441 решает, продолжать ли когнитивную работу, остановить автоматическую последовательность или запросить проверку.
7. AL-417 разрешает реальные действия; AL-028/420 исполняют только разрешённые действия.
8. AL-074/023/177/178/245 сохраняют и консолидируют знания и опыт с provenance.

## 7. Восемьдесят восемь инвариантов
1. Prediction is registered before feedback.
2. Unexpectedness alone does not prove error.
3. Direction and magnitude remain distinct.
4. Signed and unsigned errors are not conflated.
5. Sensory and reward prediction errors remain distinct.
6. Selection and execution errors remain distinct.
7. Measurement and model errors remain distinct.
8. Observation has source and timestamp.
9. Units and coordinates are comparable.
10. Noise is not treated as signal.
11. Observation uncertainty remains explicit.
12. Missing data is not guessed.
13. Delayed feedback is explicitly marked.
14. Sparse feedback does not invent intermediate scores.
15. Partial feedback is not a complete evaluation.
16. Positive outcome does not prove causal model.
17. Negative outcome does not refute whole model.
18. Conflicting sources are not averaged blindly.
19. Evidence provenance is retained.
20. Instrument quality is checked.
21. Localization seeks minimal explanatory discrepancy.
22. Correlation alone does not establish cause.
23. Alternative hypotheses remain available.
24. Tests discriminate between hypotheses.
25. Counterfactual reasoning belongs to AL-247.
26. Credit is not assigned by temporal adjacency alone.
27. Multiple steps may contribute.
28. Delayed outcome needs cautious attribution.
29. Environmental change is represented.
30. Change point is not inferred from one noisy sample.
31. Volatility affects confidence in old expectations.
32. New context does not inherit calibration blindly.
33. Immediate compensation differs from long-term learning.
34. Online correction differs from across-trial adaptation.
35. Correction of execution does not automatically rewrite model.
36. Local correction needs evidence.
37. Systematic error may require global revision.
38. Old hypothesis is retained until new one is tested.
39. Correction has risk and reversibility assessment.
40. Verification criteria are predeclared.
41. Post-correction independent verification is required.
42. One success does not prove stability.
43. Repeatability is checked across contexts.
44. Negative transfer is monitored.
45. No universal feedback schedule is assumed.
46. More feedback is not always better.
47. Feedback removal tests independence.
48. Self-prediction differs from post-hoc rationalization.
49. Subjective error awareness is calibrated.
50. Confidence does not replace evidence.
51. Unresolved uncertainty triggers escalation.
52. Critical discrepancy stops automatic continuation.
53. Unknown state is not assumed safe.
54. External action requires AL-417.
55. Execution belongs to AL-028/420.
56. Executive control belongs to AL-441.
57. Causal diagnosis belongs to AL-095/100.
58. Prediction-error ownership is not duplicated.
59. World Model remains AL-423.
60. Learning trajectory remains AL-214.
61. Semantic integration remains AL-436.
62. Abstraction remains AL-437.
63. Confidence calibration remains AL-435/470.
64. Agency monitoring remains AL-471.
65. Sensorimotor model remains AL-472.
66. Provenance remains AL-182/183.
67. Memory consolidation remains AL-074/023/177/178/245.
68. Continual learning remains AL-481.
69. Skill correction does not create another learner.
70. New knowledge retains provenance.
71. Simulation does not validate physical outcome.
72. Tool feedback has known limits.
73. Human feedback accounts for source competence.
74. Source disagreement remains visible until resolved.
75. Workaround is marked temporary.
76. Unresolved error is not marked fixed.
77. Changes retain history and rollback.
78. Correction is explainable from evidence.
79. Training data is not sole independent validation.
80. No hidden self-modification.
81. No second error engine.
82. No second evidence engine.
83. No separate belief database.
84. No new canonical owner.
85. Neural analogy is not implementation.
86. Structural checks are not scientific validation.
87. Scenarios remain NOT_STARTED until performed.
88. No CI/GitHub Actions.

## 8. Десять read-only evidence views
### EV483-V01 — Prediction register

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V02 — Error taxonomy

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V03 — Observation quality

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V04 — Discrepancy localization

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V05 — Causal diagnosis

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V06 — Correction proposals

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V07 — Feedback and credit assignment

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V08 — Post-correction validation

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V09 — Confidence and escalation

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V10 — Canonical owner audit

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

## 9. Критерии зрелости L1
- 65 уникальных алгоритмов AL483.01–AL483.65.
- 88 инвариантов.
- 10 read-only evidence views.
- EXP-396: 96 уникальных сценариев T396-001–T396-096, восемь групп по 12, все NOT_STARTED.
- Research 71: 16 библиографических источников и 3 синтезирующие записи.
- Нет новых canonical owners.
- Нет runtime, SQL, hardware/robot execution, clinical procedures, human/animal experiments, neural recordings/stimulation, CI или GitHub Actions.
- Структурная проверка не равна научной или runtime валидации.


## AL-507 interface adoption — cross-owner outcome evidence

AL-483 remains an evidence supplement describing error and feedback learning mechanisms. It does not own the operational prediction-error detector, causal diagnosis, confidence estimator, learner or model-update lifecycle. AL-507 provides explicit forecast/outcome matching, attribution uncertainty, delayed-feedback lineage, evaluator quality and owner routing. AL-095 retains prediction-error decomposition; AL-100/031 causal identification; AL-105 confidence calibration; AL-214 learning trajectory; AL-034 model update governance. Error detection, causal credit assignment, corrective action, durable learning and independent verification remain separate transitions.
