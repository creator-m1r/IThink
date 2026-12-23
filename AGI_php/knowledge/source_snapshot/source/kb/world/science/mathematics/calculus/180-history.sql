-- Математический анализ: история развития после 2018 года, задача 180.
-- Новых понятий нет: используются понятия предыдущих файлов ветви.
-- Источники: официальные страницы премии Абеля и Международного математического союза.
-- Метка строк — source = 'world:calculus/180'.

DELETE FROM rita_history WHERE source LIKE 'world:calculus/180%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.mathematics.calculus', 27, 2019, '2019', 'В 2019 году Карен Уленбек получила Абелевскую премию за работы по геометрическому анализу и теории калибровочных полей.', 'obj:differential_equation', 'world:calculus/180 — Abel Prize, страница «Karen Keskulla Uhlenbeck»'),
  ('dom:science.mathematics.calculus', 28, 2020, '2020', 'В 2020 году Хиллел Фюрстенберг получил Абелевскую премию за работы в области теории динамических систем и дифференциальных методов.', 'obj:function', 'world:calculus/180 — Abel Prize, страница «Hillel Furstenberg»'),
  ('dom:science.mathematics.calculus', 29, 2020, '2020', 'В 2020 году Григорий Маргулис получил Абелевскую премию за работы в теории групп, динамике и анализе математических структур.', 'obj:function', 'world:calculus/180 — Abel Prize, страница «Gregory Margulis»'),
  ('dom:science.mathematics.calculus', 30, 2021, '2021', 'В 2021 году Ласло Ловас получил Абелевскую премию за фундаментальный вклад в дискретную математику и теоретическую информатику.', 'obj:optimization_problem', 'world:calculus/180 — Abel Prize, страница «László Lovász»'),
  ('dom:science.mathematics.calculus', 31, 2021, '2021', 'В 2021 году Ави Виджерсон получил Абелевскую премию за фундаментальный вклад в теоретическую информатику и дискретную математику.', 'obj:optimization_problem', 'world:calculus/180 — Abel Prize, страница «Avi Wigderson»'),
  ('dom:science.mathematics.calculus', 32, 2022, '2022', 'В 2022 году Марина Вязовская получила медаль Филдса за решение задачи о наиболее плотной упаковке одинаковых шаров в восьмимерном пространстве.', 'obj:optimization_problem', 'world:calculus/180 — International Mathematical Union, Fields Medal 2022 citation'),
  ('dom:science.mathematics.calculus', 33, 2023, '2023', 'В 2023 году Луис Каффарелли получил Абелевскую премию за основополагающий вклад в регулярность решений нелинейных уравнений в частных производных.', 'obj:partial_differential_equation', 'world:calculus/180 — Abel Prize, страница «Luis Caffarelli»'),
  ('dom:science.mathematics.calculus', 34, 2024, '2024', 'В 2024 году Мишель Талагран получил Абелевскую премию за работы по концентрации меры, случайным процессам и функциональному анализу.', 'obj:integral', 'world:calculus/180 — Abel Prize, страница «Michel Talagrand»');
