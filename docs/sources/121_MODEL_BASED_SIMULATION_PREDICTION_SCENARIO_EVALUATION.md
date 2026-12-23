# Research 121 — Model-Based Simulation, Prediction and Scenario Evaluation

## Назначение

Научные основания AL-AR04-533: моделирование, верификация, валидация, количественная оценка неопределённости, гибридные модели и цифровые двойники. Источники обосновывают требования, но не доказывают корректность будущей реализации IThink.

## Источники

1. Oberkampf, W. L. & Roy, C. J. (2010). *Verification and Validation in Scientific Computing*. Cambridge University Press. https://doi.org/10.1017/CBO9780511760396 — систематическое различение verification, validation и предсказательной неопределённости.
2. Roy, C. J. & Oberkampf, W. L. (2011). A comprehensive framework for verification, validation, and uncertainty quantification in scientific computing. *Computer Methods in Applied Mechanics and Engineering*, 200, 2131–2144. https://doi.org/10.1016/j.cma.2011.03.016 — aleatory/epistemic uncertainty, модельная форма и численная ошибка.
3. National Academies of Sciences, Engineering, and Medicine (2024). *Foundational Research Gaps and Future Directions for Digital Twins*. National Academies Press. https://doi.org/10.17226/26894 — модельные композиции, VVUQ, неопределённость и проблемы гибридных цифровых двойников.
4. American Bureau of Shipping (2024). *Guidance Notes on Verification and Validation of Models, Simulations, and Digital Twins*. https://ww2.eagle.org/content/dam/eagle/rules-and-guides/current/design_and_analysis/348-guidance-notes-on-verification-and-validation-of-models%2C-simulations%2C-and-digital-twins-2024/348-vandv-gn-nov24.pdf — intended use, концептуальная валидация, verification и evidence framework.
5. Thacker, B. H. et al. (2004). Concepts of Model Verification and Validation. *Journal of Structural Engineering*, 130(10), 1509–1517. https://doi.org/10.1061/(ASCE)0733-9399(2004)130:10(1509) — инженерная методология V&V.
6. Fonseca i Casas, P. (2023). A Continuous Process for Validation, Verification, and Accreditation of Simulation Models. *Mathematics*, 11(4), 845. https://doi.org/10.3390/math11040845 — непрерывная оценка предпосылок и корректности моделей.
7. The Digital Twin Landscape. NCBI Bookshelf (2024). https://www.ncbi.nlm.nih.gov/books/NBK605499/ — VVUQ, доверие к прогнозам, data/model uncertainty и особенности цифровых двойников.
8. The Digital Twin Landscape: VVUQ summary. NCBI Bookshelf. https://www.ncbi.nlm.nih.gov/books/NBK605502/ — системные требования к VVUQ на протяжении жизненного цикла.
9. The Digital Twin Landscape: Foundational Research Gaps and Future Directions. National Academies Press (2024). https://www.nationalacademies.org/read/26894/chapter/5 — интеграция data-driven и mechanistic models, масштабирование неопределённости и валидация гибридных моделей.
10. How to tell the difference between a model and a digital twin. *Data-Centric Engineering* (2021). https://doi.org/10.1017/dce.2021.6 — различение модели и цифрового двойника, доверие к данным и процессам обновления.
11. Unified Framework and Survey for Model Verification, Validation and Uncertainty Quantification. *Archives of Computational Methods in Engineering* (2020). https://doi.org/10.1007/s11831-020-09473-7 — модульная структура VVUQ и перенос неопределённости на новые условия.
12. Verification and validation for trustworthy scientific machine learning. *Machine Learning: Science and Technology* (2026). https://doi.org/10.1088/2632-2153/ae59ec — независимая валидация, прогнозная неопределённость и экстраполяция научных ML-моделей.

## Синтез архитектурных требований

- Модель должна иметь intended use, явные предпосылки, входы/выходы и область применимости.
- Verification, validation и UQ — три разных класса доказательств.
- Калибровка на данных не заменяет независимую валидацию.
- Ошибка численного решения, измерительная неопределённость, параметрическая неопределённость и model discrepancy должны учитываться раздельно.
- Неопределённость при экстраполяции часто существенно выше, чем при интерполяции; прогноз должен явно отражать выход за валидированный диапазон.
- Гибридное сопряжение моделей создаёт дополнительные ошибки и потенциальные неустойчивости; валидации требуют и компоненты, и интегрированная система.
- Для цифровых двойников состояние физического объекта, датчики, каналы данных и обновления модели влияют на непрерывную VVUQ.
- Модель не должна приниматься как истинная только потому, что вычислитель корректно решил её уравнения.

## Ограничения

Моделирование не предоставляет прямого знания о будущем. Достоверность ограничена предпосылками, качеством данных, идентифицируемостью параметров, структурной адекватностью, вычислительной точностью и intended use. Документальные требования не доказывают наличие симуляционного runtime в IThink.
