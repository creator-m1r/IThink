-- Сомнения медицинского слоя динамики. source = 'world:dynamics/dk3med/10'
INSERT OR REPLACE INTO rita_doubt
  (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source)
VALUES
  ('d:dk3med:generic-half-life', 'data', 'obj:drug.elimination_half_life', 'период полувыведения зависит от действующего вещества, лекарственной формы, дозы и состояния организма; универсальное число для лекарства без уточнения препарата недостоверно', 'asked', 'rita_param_sym:drug_half_life; значение не внесено', 'process', 'open', NULL, 'dk3med', '2026-11-03', 'world:dynamics/dk3med/10'),
  ('d:dk3med:overdose-threshold', 'data', 'proc:drug_overdose', 'порог передозировки нельзя задать одной общей концентрацией: он зависит от вещества, пути введения и клинического источника', 'asked', 'rita_process_trigger:proc:drug_overdose; q_limit задаётся сценой', 'process', 'open', NULL, 'dk3med', '2026-11-03', 'world:dynamics/dk3med/10');
