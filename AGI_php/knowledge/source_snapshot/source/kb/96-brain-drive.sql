-- Движущая причина (D-175): мотивы живых и движущие силы неживого. Метка строк — source = 'kb:96-brain-drive'.
-- Сведения: школьные учебники физики (электрический ток, теплопередача, ветер), химии (энергия реакций),
-- биологии (поведение животных, рост растений), обществознания (труд и потребности человека).

DELETE FROM rita_drive WHERE source LIKE 'kb:96-brain-drive%';
DELETE FROM rita_drive_rule WHERE source LIKE 'kb:96-brain-drive%';
DELETE FROM rita_concept WHERE source = 'kb:96-brain-drive';
DELETE FROM rita_relation WHERE source = 'kb:96-brain-drive';

-- Действия, которых не было.
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('act:drive', 'action', 'вести', '', '', NULL, 'kb', 'kb:96-brain-drive', 'kb', NULL),
  ('act:ride', 'action', 'ехать', '', '', NULL, 'kb', 'kb:96-brain-drive', 'kb', NULL),
  ('act:flow', 'action', 'течь', '', '', NULL, 'kb', 'kb:96-brain-drive', 'kb', NULL),
  ('act:react', 'action', 'реагировать', '', '', NULL, 'kb', 'kb:96-brain-drive', 'kb', NULL),
  ('act:hunt', 'action', 'охотиться', '', '', NULL, 'kb', 'kb:96-brain-drive', 'kb', NULL);
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('act:drive', 'is_a', 'act:action', NULL, 1, 'kb', 'kb:96-brain-drive', 'kb'), ('act:ride', 'is_a', 'act:move', NULL, 1, 'kb', 'kb:96-brain-drive', 'kb'),
  ('act:flow', 'is_a', 'act:move', NULL, 1, 'kb', 'kb:96-brain-drive', 'kb'), ('act:react', 'is_a', 'act:action', NULL, 1, 'kb', 'kb:96-brain-drive', 'kb'),
  ('act:hunt', 'is_a', 'act:action', NULL, 1, 'kb', 'kb:96-brain-drive', 'kb');

REPLACE INTO rita_drive (subject, act, n, kind, cause, why_ru, source) VALUES
  ('obj:driver', 'act:drive', 1, 'motive', 'заработок', 'Водитель ведёт автобус ради заработка: это его работа, а пассажирам он даёт нужную поездку.', 'kb:96-brain-drive'),
  ('obj:human', 'act:ride', 1, 'motive', 'добраться до цели', 'Человек едет, чтобы добраться туда, куда ему нужно; на велосипеде — ещё и ради здоровья и удовольствия.', 'kb:96-brain-drive'),
  ('obj:predator', 'act:hunt', 1, 'motive', 'пища', 'Хищник охотится, чтобы добыть пищу и выжить.', 'kb:96-brain-drive'),
  ('obj:bee', 'act:fly', 1, 'motive', 'нектар', 'Пчела летает к цветкам за нектаром и пыльцой — это пища для её семьи.', 'kb:96-brain-drive'),
  ('obj:plant', 'act:grow', 1, 'motive', 'свет и вода', 'Растение растёт и тянется к свету и воде: так оно получает питание.', 'kb:96-brain-drive'),
  ('obj:electron', 'act:move', 1, 'force', 'электрическое поле', 'Электроны движутся под действием электрического поля, которое создаёт разность потенциалов; их согласованное движение и есть электрический ток.', 'kb:96-brain-drive'),
  ('obj:electric_current', 'act:move', 1, 'force', 'разность потенциалов', 'Ток течёт, пока между концами проводника есть разность потенциалов, — её создаёт источник тока.', 'kb:96-brain-drive'),
  ('obj:water', 'act:flow', 1, 'force', 'сила тяжести', 'Вода течёт вниз под действием силы тяжести — от высокого места к низкому.', 'kb:96-brain-drive'),
  ('obj:river', 'act:flow', 1, 'force', 'сила тяжести', 'Река течёт от истока к устью, потому что исток выше: воду ведёт сила тяжести.', 'kb:96-brain-drive'),
  ('obj:wind', 'act:move', 1, 'force', 'разница давлений', 'Ветер дует из области высокого давления воздуха в область низкого.', 'kb:96-brain-drive'),
  ('obj:heat', 'act:move', 1, 'force', 'разница температур', 'Тепло переходит от горячего тела к холодному, пока их температуры не сравняются.', 'kb:96-brain-drive'),
  ('obj:substance', 'act:react', 1, 'force', 'переход к устойчивому состоянию', 'Вещества вступают в реакцию, когда продукты устойчивее исходных: запас энергии уменьшается, и разница выделяется теплом или светом.', 'kb:96-brain-drive'),
  ('obj:magnet', 'act:move', 1, 'force', 'магнитное поле', 'Магнит притягивает железо своим магнитным полем.', 'kb:96-brain-drive');

-- Правила классов: когда у сущности своего нет — мотив рода (живое) или сила (неживое).
REPLACE INTO rita_drive_rule (class, act, kind, cause, why_ru, source) VALUES
  ('obj:specialist', '*', 'motive', 'заработок и польза людям', 'Специалист работает ради заработка и пользы, которую приносит людям своим делом.', 'kb:96-brain-drive'),
  ('obj:human', '*', 'motive', 'потребность', 'Человек действует, чтобы удовлетворить потребность: добраться, получить нужное, общаться, узнавать новое.', 'kb:96-brain-drive'),
  ('obj:animal', '*', 'motive', 'выживание', 'Животное действует, чтобы выжить: найти пищу и укрытие, избежать опасности, продолжить род.', 'kb:96-brain-drive'),
  ('obj:plant', '*', 'motive', 'свет, вода и питание', 'Растение растёт и поворачивается так, чтобы получать свет, воду и питание.', 'kb:96-brain-drive'),
  ('obj:celestial_body', '*', 'force', 'тяготение', 'Небесные тела движутся под действием тяготения: притяжение звезды или планеты держит их на орбитах.', 'kb:96-brain-drive'),
  ('obj:matter', '*', 'force', 'разность', 'Неживое движется не по желанию, а под действием силы — тяжести, поля, разницы давлений, температур или потенциалов.', 'kb:96-brain-drive');

-- Ответ на прямой вопрос о причине — законченное пояснение из записи.
DELETE FROM rita_construction WHERE id = 'drive_why';
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'drive_why', 1, 's:text', '', 'req', 'Водитель ведёт автобус ради заработка: это его работа…');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 5278, 'kind = drive_why', 'out:drive_why', NULL, NULL, 'human', NULL);
