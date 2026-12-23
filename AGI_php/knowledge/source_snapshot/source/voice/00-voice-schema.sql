-- Голос Риты (RitaMI/voice): знания для собственного синтеза речи. Один SQL для SQLite и MySQL.
-- Код (C++) — только порядок обработки; звуки, буквы, ударения, числа, правила произношения и тембр — здесь.
-- Правка этих файлов меняет голос без пересборки программы: меню «Голос → Перечитать голос».

-- Фонема и её звучание. kind: V гласная, N носовая, L плавная, R дрожащая, J глайд (й), F щелевая, S смычная, A аффриката.
-- f1..f3 — форманты (для согласных — локусы, к которым тянутся переходы), b1..b3 — ширины полос, av — громкость голоса,
-- fric_* — шум щелевых (средняя частота, полоса, громкость, второй пик), burst_* — взрыв смычных, closure — смычка, мс,
-- dur — длительность, мс (гласная — под ударением), nasal — носовой резонанс (частота нуля), soft — мягкая, pair — пара по звонкости.
CREATE TABLE IF NOT EXISTS rita_voice_phone (
  id VARCHAR(8) PRIMARY KEY, kind VARCHAR(2) NOT NULL, voiced INTEGER NOT NULL, soft INTEGER NOT NULL, pair VARCHAR(8),
  f1 INTEGER NOT NULL, f2 INTEGER NOT NULL, f3 INTEGER NOT NULL, b1 INTEGER NOT NULL, b2 INTEGER NOT NULL, b3 INTEGER NOT NULL,
  av REAL NOT NULL, fric_f INTEGER, fric_bw INTEGER, fric_a REAL, fric_f2 INTEGER, fric_a2 REAL,
  burst_f INTEGER, burst_a REAL, closure INTEGER, dur INTEGER NOT NULL, nasal INTEGER, note TEXT
);

-- Буква → фонема. kind: c согласная, v гласная, s знак. hard/soft — твёрдая и мягкая фонема (одна и та же — всегда
-- твёрдая или всегда мягкая); vowel — гласная фонема, iot — йотированная (е ё ю я), softens — смягчает предыдущую.
CREATE TABLE IF NOT EXISTS rita_voice_letter (
  letter VARCHAR(4) PRIMARY KEY, kind VARCHAR(2) NOT NULL, hard VARCHAR(8), soft VARCHAR(8),
  vowel VARCHAR(8), iot INTEGER NOT NULL, softens INTEGER NOT NULL, note TEXT
);

-- Редукция безударных гласных. place: s ударная, p1 первый предударный (и начало слова), o прочие безударные,
-- f последний слог слова (заударный); after: h после твёрдой, s после мягкой или й, w после ж ш ц, b начало слова.
CREATE TABLE IF NOT EXISTS rita_voice_reduce (
  id VARCHAR(24) PRIMARY KEY, vowel VARCHAR(8) NOT NULL, place VARCHAR(2) NOT NULL, after VARCHAR(2) NOT NULL,
  result VARCHAR(8) NOT NULL, note TEXT
);

-- Произношение, расходящееся с написанием: kind word — слово целиком, suffix — конец слова, infix — сочетание внутри,
-- keep — слово-исключение из правил suffix. dst — запись «как слышится», ударение можно отметить знаком ́.
CREATE TABLE IF NOT EXISTS rita_voice_respell (
  id VARCHAR(40) PRIMARY KEY, kind VARCHAR(8) NOT NULL, src VARCHAR(40) NOT NULL, dst VARCHAR(40) NOT NULL, note TEXT
);

-- Словарь ударений: слово с отмеченным ударением — «+» перед ударной гласной (сл+ово) или знак ́ после неё;
-- ё ударна сама. Формы слова, которых нет в словаре, берут ударение у ближайшего слова с той же основой.
CREATE TABLE IF NOT EXISTS rita_voice_stress (
  marked VARCHAR(60) PRIMARY KEY
);

-- Правила ударения для слов вне словаря: окончание слова и номер ударной гласной от конца слова (1 — последняя).
CREATE TABLE IF NOT EXISTS rita_voice_stress_rule (
  suffix VARCHAR(16) PRIMARY KEY, from_end INTEGER NOT NULL, note TEXT
);

-- Безударные служебные слова: pro — примыкает к следующему (предлоги, частица не), en — к предыдущему (ли, же, бы).
CREATE TABLE IF NOT EXISTS rita_voice_clitic (
  word VARCHAR(20) PRIMARY KEY, kind VARCHAR(4) NOT NULL
);

-- Числа словами: n — значение, word — слово (именительный падеж, мужской род для 1 и 2).
CREATE TABLE IF NOT EXISTS rita_voice_number (
  n INTEGER PRIMARY KEY, word VARCHAR(30) NOT NULL
);

-- Слова, согласуемые с числом: f1 — «один …», f2 — «два …», f5 — «пять …»; fem — женский род (одна, две).
-- kind: scale (тысяча, миллион), unit (сокращения единиц после числа), frac (доли), word (обычные слова-счётчики).
CREATE TABLE IF NOT EXISTS rita_voice_count (
  id VARCHAR(24) PRIMARY KEY, kind VARCHAR(8) NOT NULL, f1 VARCHAR(40) NOT NULL, f2 VARCHAR(40) NOT NULL,
  f5 VARCHAR(40) NOT NULL, fem INTEGER NOT NULL
);

-- Знаки и сокращения, которые читаются словами.
CREATE TABLE IF NOT EXISTS rita_voice_symbol (
  sym VARCHAR(16) PRIMARY KEY, spoken VARCHAR(60) NOT NULL, kind VARCHAR(8) NOT NULL
);

-- Тембр и манера: высота, темп, мелодика, паузы, дыхание.
CREATE TABLE IF NOT EXISTS rita_voice_param (
  name VARCHAR(32) PRIMARY KEY, value REAL NOT NULL, note TEXT
);
