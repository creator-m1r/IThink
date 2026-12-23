-- Сомнения рамок перекрёстных связей xc1.
DELETE FROM rita_doubt WHERE source = 'world:doubts/xc1';
REPLACE INTO rita_doubt
  (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source)
VALUES
  ('d:xc1:path-length-scale', 'data', 'obj:path_length', 'масштаб относится к измеряемой величине, а не к отдельному природному уровню; выбран sc:material как рабочее приближение', 'asked', 'rita_cross_frame:obj:path_length.scale= sc:material', 'science', 'open', NULL, 'xc1', '2026-11-03', 'world:doubts/xc1'),
  ('d:xc1:atm-unit-scale', 'data', 'obj:atm_unit', 'атмосферная единица является единицей измерения давления, поэтому sc:particle может быть неверным уровнем существования', 'asked', 'rita_cross_frame:obj:atm_unit.scale= sc:particle', 'science.physics', 'open', NULL, 'xc1', '2026-11-03', 'world:doubts/xc1'),
  ('d:xc1:environmental-impact-scale', 'data', 'obj:environmental_impact', 'воздействие охватывает разные уровни от организма до экосистемы; выбран sc:ecosystem как наиболее общий для данного слоя', 'asked', 'rita_cross_frame:obj:environmental_impact.scale= sc:ecosystem', 'science.biology.ecology', 'open', NULL, 'xc1', '2026-11-03', 'world:doubts/xc1');
