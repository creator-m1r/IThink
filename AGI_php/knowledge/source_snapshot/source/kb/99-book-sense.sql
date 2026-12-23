-- Смысл учебника → знания и правила Риты (D-663m). Слова — здесь, логика — шифры Rita/learn/book/*.cipher.
-- rita_book_marker: как в предложении учебника записано утверждение. kind: split — маркер делит предложение на две
-- части; side — где термин (left / right), другая часть — род, свойство или предмет связи; rel — вид знания:
--   def (определение: род и признаки), isa (род), kinds (виды), part (состав), means (что обозначает), answers (на какой
--   вопрос отвечает), changes (как изменяется), purpose (для чего), has (что имеет), cause (причина), cond (если — то), order (порядок: сначала — затем; маркеры порядка и причины «вследствие, ввиду», «включает в себя», «относится к» — из конвейера MIR_Text_Determinism, mir_semantic.py, D-664m).
-- rel_clause — начало придаточного «который»: признак определяемого; task — начало упражнения (не знание, а задание);
-- ins_end — окончания творительного падежа (запасной признак имени в «X называют Y», когда слова нет в словаре);
-- eq — признак равенства (довод «против» по константе — только при нём);
-- addr — обращение к читателю («если вы…»): условие с ним — совет читателю (advice), не правило предмета (D-667m);
-- gen — слова общности («всегда», «все»): утверждение — закон, а не случай; neg — отрицание.
-- ord: меньший проверяется раньше (сначала узкие маркеры, тире — последним).
CREATE TABLE IF NOT EXISTS rita_book_marker (id VARCHAR(24) PRIMARY KEY, kind VARCHAR(12) NOT NULL, rel VARCHAR(12) NOT NULL DEFAULT '',
  marker VARCHAR(60) NOT NULL, side VARCHAR(6) NOT NULL DEFAULT 'left', ord INTEGER NOT NULL DEFAULT 50);
REPLACE INTO rita_book_marker (id, kind, rel, marker, side, ord) VALUES
  ('def_eto1','split','def',' — это ','left',10), ('def_eto2','split','def',' - это ','left',10), ('def_eto3','split','def',' – это ','left',10),
  ('def_nazyv1','split','def',' называется ','right',12), ('def_nazyv2','split','def',' называются ','right',12),
  ('def_nazyv3','split','def',' называют ','left',13), ('def_est','split','def',' есть ','left',40),
  ('isa_yavl1','split','isa',' является ','left',20), ('isa_yavl2','split','isa',' являются ','left',20),
  ('kinds1','split','kinds',' бывают ','left',15), ('kinds2','split','kinds',' бывает ','left',15),
  ('kinds3','split','kinds',' делятся на ','left',15), ('kinds4','split','kinds',' делится на ','left',15),
  ('kinds5','split','kinds',' подразделяются на ','left',15), ('kinds6','split','kinds',' разделяются на ','left',15),
  ('part1','split','part',' состоит из ','left',16), ('part2','split','part',' состоят из ','left',16),
  ('part3','split','part',' содержит ','left',30), ('part4','split','part',' содержат ','left',30),
  ('means1','split','means',' обозначает ','left',17), ('means2','split','means',' обозначают ','left',17),
  ('means3','split','means',' означает ','left',17), ('means4','split','means',' выражает ','left',18), ('means5','split','means',' выражают ','left',18),
  ('ans1','split','answers',' отвечает на вопросы ','left',11), ('ans2','split','answers',' отвечают на вопросы ','left',11),
  ('ans3','split','answers',' отвечает на вопрос ','left',11), ('ans4','split','answers',' отвечают на вопрос ','left',11),
  ('chg1','split','changes',' изменяется по ','left',14), ('chg2','split','changes',' изменяются по ','left',14),
  ('pur1','split','purpose',' служит для ','left',19), ('pur2','split','purpose',' служат для ','left',19),
  ('pur3','split','purpose',' нужен для ','left',19), ('pur4','split','purpose',' нужны для ','left',19), ('pur5','split','purpose',' нужна для ','left',19),
  ('has1','split','has',' имеет ','left',35), ('has2','split','has',' имеют ','left',35),
  ('cause1','split','cause',', потому что ','left',21), ('cause2','split','cause',', так как ','left',21), ('cause3','split','cause',' потому, что ','left',21),
  ('part5','split','part',' включает в себя ','left',16), ('part6','split','part',' включают в себя ','left',16),
  ('isa_otn1','split','isa',' относится к ','left',22), ('isa_otn2','split','isa',' относятся к ','left',22),
  ('cause4','split','cause',' вследствие того, что ','left',21), ('cause5','split','cause',', ввиду того, что ','left',21), ('cause6','split','cause',' по причине того, что ','left',21),
  ('order1','split','order',', а затем ','left',23), ('order2','split','order',', после этого ','left',23), ('order3','split','order',', прежде чем ','left',23),
  ('isa_dash1','split','isa',' — ','left',90), ('isa_dash2','split','isa',' – ','left',90),
  ('cond_if','cond','cond','если ','left',5), ('cond_then','cond_then','cond',', то ','left',5),
  ('rc1','rel_clause','',', который ','left',1), ('rc2','rel_clause','',', которая ','left',1), ('rc3','rel_clause','',', которое ','left',1), ('rc4','rel_clause','',', которые ','left',1),
  ('t1','task','','спиши','left',1), ('t2','task','','прочитай','left',1), ('t3','task','','напиши','left',1), ('t4','task','','подбери','left',1),
  ('t5','task','','вставь','left',1), ('t6','task','','объясни','left',1), ('t7','task','','найди','left',1), ('t8','task','','составь','left',1),
  ('t9','task','','реши','left',1), ('t10','task','','вычисли','left',1), ('t11','task','','запиши','left',1), ('t12','task','','подчеркни','left',1),
  ('t13','task','','определи','left',1), ('t14','task','','сравни','left',1), ('t15','task','','расскажи','left',1), ('t16','task','','ответь','left',1),
  ('t17','task','','назови','left',1), ('t18','task','','обозначь','left',1), ('t19','task','','поставь','left',1), ('t20','task','','выпиши','left',1),
  ('ie1','ins_end','','ыми','left',1), ('ie2','ins_end','','ими','left',1), ('ie3','ins_end','','ами','left',1), ('ie4','ins_end','','ями','left',1),
  ('ie5','ins_end','','ым','left',1), ('ie6','ins_end','','им','left',1), ('ie7','ins_end','','ом','left',1), ('ie8','ins_end','','ем','left',1), ('ie9','ins_end','','ой','left',1), ('ie10','ins_end','','ей','left',1),
  ('eq1','eq','','=','left',1), ('eq2','eq','','равн','left',1), ('eq3','eq','','составляет','left',1),
  ('g1','gen','','всегда','left',1), ('g2','gen','','никогда','left',1), ('g3','gen','','всякий','left',1), ('g4','gen','','каждый','left',1),
  ('g5','gen','','любой','left',1), ('g6','gen','','все','left',1), ('n1','neg','','не','left',1), ('n2','neg','','нет','left',1),
  ('a1','addr','','вы','left',1), ('a2','addr','','вам','left',1), ('a3','addr','','вас','left',1), ('a4','addr','','ваш','left',1), ('a5','addr','','ваша','left',1),
  ('a6','addr','','ваши','left',1), ('a7','addr','','вашей','left',1), ('a8','addr','','вашего','left',1), ('a9','addr','','вашу','left',1), ('a10','addr','','вашим','left',1);

-- Как Рита записывает выведенное знание словами (правило для себя). {t} — термин, {o} — другая часть.
CREATE TABLE IF NOT EXISTS rita_book_say (rel VARCHAR(12) PRIMARY KEY, phrase VARCHAR(200) NOT NULL, why VARCHAR(200) NOT NULL DEFAULT '');
REPLACE INTO rita_book_say (rel, phrase, why) VALUES
  ('def','{t} — это {o}.','Почему {t} — это {o}?'),
  ('isa','{t} — вид понятия «{o}».','Почему {t} относится к «{o}»?'),
  ('kinds','{t} бывает: {o}.','Почему у понятия «{t}» такие виды: {o}?'),
  ('part','{t} состоит из: {o}.','Почему {t} состоит из: {o}?'),
  ('means','{t} обозначает {o}.','Почему {t} обозначает {o}?'),
  ('answers','Если слово отвечает на вопрос {o}, то это может быть {t}.','Почему {t} отвечает на вопрос {o}?'),
  ('changes','{t} изменяется по {o}.','Почему {t} изменяется по {o}?'),
  ('purpose','{t} служит для {o}.','Почему {t} служит для {o}?'),
  ('has','{t} имеет {o}.','Почему {t} имеет {o}?'),
  ('cause','{t}, потому что {o}.','Верно ли, что причина — {o}?'),
  ('cond','Если {o}, то {t}.','Почему из «{o}» следует «{t}»?'),
  ('_neg','Неверно, что {t}','Почему неверно, что {t}?'),
  ('advice','Совет читателю (как в книге): если {o}, то {t}.','Помогает ли совет: если {o}, то {t}?'),
  ('order','Сначала {t}, затем {o}.','Почему {t} идёт раньше, чем {o}?'),
  ('law','Закон (как в книге): {o}','Чем подтверждается закон: {o}?'),
  ('rule','Правило (как в книге): {o}','Чем подтверждается правило: {o}?'),
  ('theorem','Теорема (как в книге): {o}','Где доказательство теоремы: {o}?'),
  ('norm','Норма (как в книге): {o}','Чем подтверждается норма: {o}?'),
  ('inherit','{t} — {o} (выведено через род).','Переходит ли признак рода на вид: {t} — {o}?');
