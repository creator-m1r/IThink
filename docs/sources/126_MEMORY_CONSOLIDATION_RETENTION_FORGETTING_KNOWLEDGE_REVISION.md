# Research 126 — Memory Consolidation, Retention, Forgetting and Knowledge Revision Governance

## Назначение

Источники рассматривают консолидацию и реконструкцию памяти, обновление и искажение воспоминаний, сохранение/забывание, continual learning и практики data retention. Биологические и ML результаты используются как источники ограниченных инженерных аналогий, а не как прямые спецификации IThink.

## Источники

1. Zaki, Y. & Cai, D. J. (2025). Memory engram stability and flexibility. *Neuropsychopharmacology*, 50, 285–293. https://doi.org/10.1038/s41386-024-01979-z — консолидация, обновление, reconsolidation, забывание, schema learning и динамичность памяти.
2. Brunswick, C. A., Carpenter, C. M., Dennis, N. A. & Kwapis, J. L. (2025). Not the same as it ever was: A review of memory modification, updating, and distortion in humans and rodents. *Neuroscience & Biobehavioral Reviews*, 174, 106195. https://doi.org/10.1016/j.neubiorev.2025.106195 — адаптивное и maladaptive изменение памяти, реконструкция и риск искажения.
3. Bayer, H., Bertoglio, L. J., Maren, S. & Stern, C. A. J. (2025). Windows of change: Revisiting temporal and molecular dynamics of memory reconsolidation and persistence. *Neuroscience & Biobehavioral Reviews*, 174, 106198. https://doi.org/10.1016/j.neubiorev.2025.106198 — временные ограничения и неопределённость механизмов reconsolidation.
4. Nadel, L. & Sederberg, P. B. (2024). Memory Reconsolidation: Making Predictions Better. In *Oxford Handbook of Human Memory*, pp. 1329–1347. https://doi.org/10.1093/oxfordhb/9780190917982.013.44 — связь реактивации, контекста, прогнозов и обновления.
5. Molecular Underpinnings of Memory Persistence and Forgetting (2025). *Journal of Neurochemistry*, 169(5), e70089. https://doi.org/10.1111/jnc.70089 — механизмы сохранения и активного забывания, зависимость от времени и активности.
6. Sleep’s contribution to memory formation (2025). *Physiological Reviews*. https://doi.org/10.1152/physrev.00054.2024 — консолидация, абстрагирование и компромисс между сохранением деталей и доступностью gist.
7. Li, S., Su, T., Zhang, X.-Y. & Wang, Z. (2025). Continual Learning With Knowledge Distillation: A Survey. *IEEE Transactions on Neural Networks and Learning Systems*, 36(6), 9798–9818. https://doi.org/10.1109/TNNLS.2024.3476068 — catastrophic forgetting и методы сохранения поведения при последовательном обучении.
8. Bonnet, D. et al. (2025). Bayesian continual learning and forgetting in neural networks. *Nature Communications*, 16, 9614. https://doi.org/10.1038/s41467-025-64601-w — баланс пластичности и устойчивости в continual learning.
9. Hacohen, G. & Tuytelaars, T. (2024). Forgetting Order of Continual Learning: Examples That are Learned First are Forgotten Last. arXiv:2406.09935. https://arxiv.org/abs/2406.09935 — зависимость забывания от истории обучения и стратегии replay.
10. RMAF: A replay method based on active forgetting for continual learning (2025). *Neurocomputing*, 652, 131098. https://doi.org/10.1016/j.neucom.2025.131098 — replay и селективное забывание как ML метод, не как общая политика удаления фактов.
11. Interagency Technology Regulatory Council (ITRC). Data Lifecycle — Retain. https://edm-1.itrcweb.org/data-lifecycle/ — retention planning: owner, purpose, duration, archive/deletion authority, backup and secure disposal.
12. Cognitive neuroscience perspective on memory: overview and summary (2023). *PMC*. https://pmc.ncbi.nlm.nih.gov/articles/PMC10410470/ — системная консолидация, взаимодействие гиппокампальных и неокортикальных процессов и организация долговременного хранения; обзорная перспектива, не спецификация цифровой архитектуры.

## Архитектурный синтез

- Биологическая память динамична: сохранение, обновление и забывание могут сосуществовать; реконструкция способна быть адаптивной или искажать содержание.
- Консолидация должна сохранять связь между исходным опытом и обобщением, а не заменять эпизод summary.
- Повторная активация не означает, что любое извлечённое знание автоматически должно переписываться.
- Continual learning выявляет отдельный риск потери ранее усвоенных способностей при обновлении моделей; его метрики полезны как тесты регрессии, но не являются governance для символической базы.
- Сохранение и забывание — компромисс; приоритет и доступность можно менять без уничтожения данных.
- Retention/deletion требует владельца, цели, срока, полномочий, учёта backup и процедуры безопасного удаления.
- Повторные ссылки на общий источник не являются независимым подтверждением.
- Политика удаления должна учитывать privacy и законные обязанности; AL-538 не придумывает юрисдикционные сроки и не заменяет юридическую policy authority.

## Ограничения

Нейробиологические механизмы не дают прямого алгоритма цифровой консолидации. ML catastrophic forgetting относится к параметрическим моделям и не тождественен забыванию записей в базе знаний. ITRC lifecycle guidance — общий governance источник, а не закон конкретной юрисдикции. Сроки хранения и основания удаления задаются применимой политикой и законом. AL-538 не утверждает сознание или AGI.
