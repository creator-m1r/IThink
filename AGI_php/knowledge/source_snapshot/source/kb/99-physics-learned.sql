-- Выучено петлёй «Рита-ученица» (Rita/learn, Rita/docs/90, D-509m) и перенесено супервизором (Claude, П-246):
-- величины, единицы, постоянные и законы школьной физики из книг mechanics и electro-hydro. Закреплены по задачникам
-- (wp — задачи, которые закон чинит, wn — которые ломает; см. note_ru). Признаки сужены при переносе: «момент» — только
-- «момент силы», «полезн» оставлен широким (E-217m: «полезная 700 Дж» без слова «работа») (иначе «в момент удара» стал бы моментом силы).

INSERT OR IGNORE INTO rita_phys_unit (sym, dim, factor, source) VALUES ('Н·м', 'Mo', '1', 'learn:mechanics');
REPLACE INTO rita_phys_qty (id, n, name_ru, cue, dim, unit, source) VALUES ('Mf', 15, 'момент силы', 'момент\w*\s+сил\w*', 'Mo', 'Н·м', 'learn:mechanics');
REPLACE INTO rita_phys_qty (id, n, name_ru, cue, dim, unit, source) VALUES ('d', 49, 'плечо силы', 'плеч\w*|ключ\w*\s+длиной', 'L', 'м', 'learn:mechanics');
REPLACE INTO rita_phys_qty (id, n, name_ru, cue, dim, unit, source) VALUES ('F2', 19, 'вторая сила', 'сил[аыуое]\w*|тяг\w*', 'F', 'Н', 'learn:mechanics');
REPLACE INTO rita_phys_qty (id, n, name_ru, cue, dim, unit, source) VALUES ('d2', 49, 'второе плечо', 'плеч\w*', 'L', 'м', 'learn:mechanics');
REPLACE INTO rita_phys_qty (id, n, name_ru, cue, dim, unit, source) VALUES ('kb', 5, 'выигрыш в силе', 'выигрыш\w*\s+в\s+сил\w*|выигрыш\w*', '1', '', 'learn:mechanics');
REPLACE INTO rita_phys_qty (id, n, name_ru, cue, dim, unit, source) VALUES ('Ap', 18, 'полезная работа', 'полезн\w*\s+работ\w*|полезн\w*', 'E', 'Дж', 'learn:mechanics');
REPLACE INTO rita_phys_qty (id, n, name_ru, cue, dim, unit, source) VALUES ('Az', 18, 'затраченная работа', 'затрачен\w*\s+работ\w*|затрачен\w*|полн\w*\s+работ\w*', 'E', 'Дж', 'learn:mechanics');
REPLACE INTO rita_phys_material (name, qty, value, title, source) VALUES ('подвижн', 'kb', '2', 'подвижный блок', 'learn:mechanics');
REPLACE INTO rita_phys_material (name, qty, value, title, source) VALUES ('неподвижн', 'kb', '1', 'неподвижный блок', 'learn:mechanics');
REPLACE INTO rita_phys_law (id, n, name_ru, expr, note_ru, status, source) VALUES ('learn_moment', 900, 'момент силы', 'Mf = F*d', 'wp=2 wn=0 e=0.83', 'kb', 'learn:mechanics');
REPLACE INTO rita_phys_law (id, n, name_ru, expr, note_ru, status, source) VALUES ('learn_lever', 900, 'правило рычага', 'F*d = F2*d2', 'wp=2 wn=0 e=0.83', 'kb', 'learn:mechanics');
REPLACE INTO rita_phys_law (id, n, name_ru, expr, note_ru, status, source) VALUES ('learn_block', 900, 'сила на верёвке блока', 'F = Ft/kb', 'wp=2 wn=0 e=0.83', 'kb', 'learn:mechanics');
REPLACE INTO rita_phys_law (id, n, name_ru, expr, note_ru, status, source) VALUES ('learn_efficiency', 900, 'КПД', 'eta = Ap/Az', 'wp=3 wn=0 e=0.88', 'kb', 'learn:mechanics');
REPLACE INTO rita_phys_law (id, n, name_ru, expr, note_ru, status, source) VALUES ('learn_lift_work', 900, 'работа против силы тяжести', 'A = m*g*h', 'wp=2 wn=0 e=0.83', 'kb', 'learn:mechanics');
INSERT OR IGNORE INTO rita_phys_unit (sym, dim, factor, source) VALUES ('Ом·м', 'Rs', '1', 'learn:electro-hydro');
REPLACE INTO rita_phys_qty (id, n, name_ru, cue, dim, unit, source) VALUES ('rhoe', 79, 'удельное сопротивление', 'удельн\w*\s+сопротивлени\w*', 'Rs', 'Ом·м', 'learn:electro-hydro');
REPLACE INTO rita_phys_qty (id, n, name_ru, cue, dim, unit, source) VALUES ('Sc', 78, 'площадь сечения', 'площад\w*\s+(?:поперечн\w*\s+)?сечени\w*|сечени\w*', 'S', 'м²', 'learn:electro-hydro');
REPLACE INTO rita_phys_qty (id, n, name_ru, cue, dim, unit, source) VALUES ('Fa', 14, 'архимедова сила', 'архимедов\w*\s+сил\w*|выталкива\w*\s+сил\w*|выталкива\w*', 'F', 'Н', 'learn:electro-hydro');
REPLACE INTO rita_phys_material (name, qty, value, title, source) VALUES ('мед', 'rhoe', '17/1000000000', 'медь', 'learn:electro-hydro');
REPLACE INTO rita_phys_material (name, qty, value, title, source) VALUES ('алюмини', 'rhoe', '28/1000000000', 'алюминий', 'learn:electro-hydro');
REPLACE INTO rita_phys_material (name, qty, value, title, source) VALUES ('желез', 'rhoe', '1/10000000', 'железо', 'learn:electro-hydro');
REPLACE INTO rita_phys_material (name, qty, value, title, source) VALUES ('нихром', 'rhoe', '11/10000000', 'нихром', 'learn:electro-hydro');
REPLACE INTO rita_phys_law (id, n, name_ru, expr, note_ru, status, source) VALUES ('learn_resistance', 900, 'сопротивление проводника', 'R = rhoe*l/Sc', 'wp=1 wn=0 e=0.75', 'kb', 'learn:electro-hydro');
REPLACE INTO rita_phys_law (id, n, name_ru, expr, note_ru, status, source) VALUES ('learn_archimedes', 900, 'архимедова сила', 'Fa = rho*g*V', 'wp=1 wn=0 e=0.75', 'kb', 'learn:electro-hydro');
