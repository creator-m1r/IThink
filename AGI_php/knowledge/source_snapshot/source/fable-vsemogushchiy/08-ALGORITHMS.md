# 08. Алгоритмы по шагам

Псевдокод к карточкам [07](07-EXECUTOR-GUIDE.md). Это порядок действий, а не готовый PHP: имена методов — предложения,
существующие имена отмечены «(есть)». Слова языка в алгоритмах не встречаются: они берутся из таблиц [09](09-DATA.md).

Как устроено сейчас (якоря на коммит `cde3b1149`, `Rita/brain/core/think/cycle/RitaThinkOne.php`):

| Стадия | Строки | Что происходит |
| --- | --- | --- |
| разбор | 54–56 | `RitaPerceive::units` → `RitaSentence::understand` → `$sit` (`nps`, `verb`, `verbs`, `qword`, `qmark`, `neg`, `readings`, `unknown`) |
| связывание | 69–200 | понятия групп, значения слов, тема `focus` из `rita_wm` |
| признаки | 201–420 | массив `$facts` для таблиц ветвлений |
| выбор хода | 421 | `$q = $this->branch->decide('think.query', $facts)` — первая подходящая строка |
| утверждения | 430–634 | `$claims` — массивы `['kind', 'roles', 'values', 'status', 'proof']`, собираются по месту |
| ход | 635 | `decide.move` |
| предложение продолжить | 638–650 | `nextOffer` добавляет утверждение `offer` |
| речь | 652–668 | цикл: утверждение → `speak.construction` → `RitaSpeak::realize` → предложение |
| правка текста | 669–680 | чистка стыков, пунктуация, `voice` |
| проверка | 686 | `reverseCheck` — только формы слов |
| опыт | 705 | эпизод, рабочая память |

## А1. Содержательные слова и покрытие (С1-3)

```text
вход: sit (разбор), таблицы rsense.function, cover.query
выход: content[], used[], open_content[]

content(sit):
  для каждого прочтения r из sit.readings с номером i:
    если лемма r в rsense.function → пропустить           # частицы, союзы, обращения, вводные
    если часть речи r ∈ {существительное, глагол, прилагательное, числительное, число, наречие-время}
      → добавить {i, lemma, pos, concept, group: номер группы nps, role}
  role слова:
    qword   — вопросительное слово
    verb    — sit.verb и sit.verbs
    subj    — группа в именительном без предлога (или первая группа-имя)
    obj     — группа в косвенном падеже без предлога
    cond    — группа с предлогом; придаточное с союзом из rsense.cond
    pair    — вторая и следующие группы при союзе выбора или сравнении
    num     — число и единица
    mod     — прилагательное при главном слове (покрыто, если покрыта его группа)

used(query):
  роли = cover.query[query]                                 # строка данных: «subj,verb,qword»
  вернуть слова content, чья role ∈ роли

open_content = content − used
след: шаг «cover»: query, used (леммы), open_content (леммы)
```

Замечания:

- Слово с ролью `mod` считается покрытым вместе со своей группой.
- Тема разговора (`focus`) покрытия не даёт: покрываются только слова реплики.
- Для шлюзов `RitaThinkEntry` строка `cover.query` заводится под именем шлюза (`teach_lesson`, `plan_task`, `process_scene`…).

## А2. Сторож покрытия (С1-4)

```text
вход: facts, sit, content, выбранная строка q (think.query)
признак: rita_order guard/cover = on, иначе выход без изменений

если move ∈ {wait} или вход — событие (open, idle, typing) → выход
serious(open) = в open есть слово с ролью subj, obj, pair, num, cond
                и (у слова есть понятие картины мира или это число)
если не serious(open_content(q)) → выход

кандидаты = branch.decideAll('think.query', facts, limit = 5)   # подходящие строки по порядку n
для каждого k из кандидатов:
  k.open = open_content(k.value)
  k.bad  = число serious-слов в k.open
лучший = кандидат с наименьшим bad; при равенстве — с меньшим n
если лучший ≠ q:
  query = лучший.value
  rita_error(kind = misroute, ref = адрес строки q, expected = лучший.value, got = q.value, input = реплика)
  след: шаг «guard»: «q → лучший, не покрыто: …»
если лучший.bad > 0:
  пометить facts.open_rest = леммы лучший.open    # ход ответит, план добавит пункт «не разобрала: …»
```

`decideAll` — копия `RitaBranch::decide` (строки 57–74), которая не возвращается на первой строке, а собирает до `limit`
подходящих; строка «иначе» (`*`) входит последней.

Проверка шлюзов перед ранним выходом (`RitaThinkEntry::thinkReply`, строки 119–169):

```text
шлюз G хочет ответить на реплику T:
  sense = RitaReplySense::read(T)                 # уже посчитан в think(), строка 59
  главное = sense.acts[sense.main]
  G разрешён, если вид просьбы G (данные cover.gate: G → form/kind) совпадает с главное.form/kind
           и сущность, которую берёт G, — это главное.concept, а не первая попавшаяся
  иначе — шлюз пропускает реплику дальше, rita_error(kind = misroute, ref = G)
```

## А3. Три вида «не знаю» (С1-5)

```text
вход: query = none или утверждения со статусом unknown; sit, content, open_content
1. если open_content содержит serious-слово:
     вид = not_parsed
     утверждение {kind: not_parsed, values: {rest: леммы open, got: леммы used}, status: unknown}
2. иначе subj = понятие главной группы; ключи = леммы глагола и объекта вопроса
     строки = SELECT n, note_ru, source FROM rita_essence WHERE concept = subj AND obj = '' LIMIT 20
     hit = первая строка, в note_ru которой есть форма любого ключа
           (сравнение по основе: RitaWord::analyze слов строки → леммы; не подстрокой)
     если hit:
       вид = not_reached
       утверждение {kind: prose_hint, roles: {theme: subj}, values: {quote: hit.note_ru},
                    status: hypothesis, proof: ["rita_essence:subj|n"]}
       строка в очередь разбора прозы (А8)
3. иначе:
     вид = no_knowledge
     утверждение незнания как сейчас + values.missing = «отношение о субъекте», запись в очередь пробелов
конструкции: not_parsed, prose_hint, прежняя — три разные (09, раздел 6)
```

Бюджет: шаг 2 — один запрос; выполнять только когда основной ход дал незнание.

## А4. Утверждение и основание хода (С1-1, С1-6)

```text
claim(kind, roles, values, status, proof):          # общий помощник вместо массивов по месту
  rel      = claim.rel[kind]            (данные; нет строки → null)
  polarity = values.polarity ?? '+'     (виды с отрицанием: cannot_*, isa_no → '-')
  quant    = values.quant ?? ''
  вернуть {kind, roles, values, rel, polarity, quant, status, proof}

basis(turn, text, sit, sense, q, rivals, move, claims, plan):
  запись = {turn, q: text, frame: sense.acts[main], open: open_content, rivals,
            query: q.value, address: q.address, move,
            claims: для каждого c: {rel, subj: c.roles.theme, obj: c.roles.* кроме theme, polarity, quant,
                                    status, proof, source: источник первой строки proof},
            missing, said: номера утверждений в plan, held: номера отложенных}
  wm 'basis-2' ← wm 'basis-1' ← wm 'basis' ← запись       # wmSet(session, id, 'basis', turn, json) (есть)
```

Источник строки: `rita_relation.source`, `rita_essence.source`; в слова — `RitaSelf::origin` (есть).

## А5. Связь со знаком: `holds` (С2-2)

```text
holds(subj, rel, obj, ctx):
  # 1. своё знание сеанса (после С3), затем картина мира
  для слоя из [связи сеанса, rita_relation]:
    r = строка (subj, rel, obj) в слое
    если r: вернуть ответ(r, via = subj, inherited = нет)

  # 2. предки по is_a, по уровням
  уровень = прямые роды subj; visited = {subj}
  пока уровень не пуст и глубина ≤ depth.isa (данные, по умолчанию 8):
    найденные = [строка (g, rel, obj) для g из уровень, если есть]
    если найденные:
      знаки = множество polarity найденных
      если |знаки| = 2: вернуть {answer: conflict, via: роды, status: unknown}     # сомнение
      r = найденные[0]; вернуть ответ(r, via = её род, inherited = да)
    уровень = роды всех g из уровень, не входящие в visited

  # 3. потомки объекта-действия (обобщение по действию), только для rel = can:
  #    «умеет двигаться» следует из «умеет летать», если act:fly is_a act:move — как сейчас, если это уже есть

  вернуть {answer: unknown}

ответ(r, via, inherited):
  quant = r.quant, пусто → rel.default[rel]
  answer = r.polarity = '+' ? yes : no
  status = статус строки (kb, confirmed → known; given → given)
  если inherited и quant = typical → status = assumed
  если inherited и quant = all     → status = derived
  вернуть {answer, quant, status, via, inherited, proof: [адрес строки, цепочка is_a]}
```

Вопрос с квантором (С2-4):

```text
askQuant(subj, rel, obj, quant_q):
  base = holds(subj, rel, obj)
  исключения = потомки subj (по is_a, вглубь до depth.isa, не больше 200 узлов),
               у которых своя строка (x, rel, obj) с polarity ≠ base.answer; взять до 3 по порядку n
  quant_q = all:      исключения есть → «нет» + quant базы + примеры; нет и base.quant = all → «да»;
                      нет и base.quant = typical → «обычно да, исключений не записано» (assumed)
  quant_q = some:     base = yes или есть положительные потомки → «да» + примеры
  quant_q = none:     зеркально all
  без квантора:       base, при typical — оговорка и до двух исключений
```

## А6. Сверка сказанного (С3-1)

```text
checkTold(frame):          # frame: subj, rel, obj, polarity, quant
  если понятия subj или obj нет → путь «новое слово» как сейчас
  h = holds(subj, rel, obj)
  h.answer совпал с frame.polarity:
      inherited = нет → {verdict: agree}
      inherited = да  → {verdict: agree_inherited}            # сказать и записать связь сеанса
  h.answer противоположен:
      frame.quant = some и h.quant = typical → {verdict: exception_ok}     # «некоторые птицы не летают»
      h.inherited и h.quant = typical        → {verdict: exception_ok}     # частное сильнее умолчания
      h.status = known и не inherited        → {verdict: object, proof: h.proof}
      h.quant = all                          → {verdict: object, proof: h.proof}
  h.answer = unknown:
      rel.single[rel] и есть другая строка (subj, rel, x), x ≠ obj, статус known
                                             → {verdict: object, other: x}
      иначе                                  → {verdict: accept}
  h.answer = conflict                        → {verdict: accept_doubt}

действия:
  agree*        → подтвердить
  exception_ok  → связь сеанса со статусом given; речь «обычно так, а здесь иначе»
  accept        → связь сеанса given
  object        → связь не пишется; сомнение сеанса; речь-возражение с источником; вопрос «откуда сведения?»
  accept_doubt  → связь сеанса given + сомнение
```

## А7. Знание сеанса и пересмотр (С3-2, С3-3)

```text
хранение: rita_wm, id = 'told:<n>', kind = 'told', body = {subj, rel, obj, polarity, quant, turn, quote, off: null}
новое понятие сеанса: адрес 'new:<лемма>' (такой вид уже есть — L-168), род — из сказанного

toldLinks(text, sit):
  рамки = разбор утверждения в рамки (после С4-1 — RitaReplySense; до него — нынешний разбор «X — это Y»)
  определительное придаточное и прилагательные главного слова → отдельные рамки с тем же subj:
     «синий зверь, который ест камни» → is_a зверь; has_quality синий; eats камень
  каждая рамка → checkTold → запись told:<n>

revise(frame_new):          # реплика-исправление: rsense.react = no + утверждение о том же subj
  старые = записи told с тем же subj и off = null
  для каждой старой s:
     то же rel и rel.single[rel] (is_a считать single для сказанного о новом понятии) → s.off = turn; changed += s
     то же rel, obj — признак того же вида (оба цвета: общий род признака)          → s.off = turn; changed += s
     иначе                                                                            → kept += s
  записать новые рамки
  выводы сеанса с proof на отменённые записи — убрать
  утверждение {kind: revised, values: {changed, kept}} → речь: что исправлено и что оставлено
```

`RitaWorld` читает записи `told` с `off = null` слоем поверх картины мира только для своего сеанса; в `rita_relation` они
не попадают.

## А8. Проза в связи (С2-5, С7)

```text
для строки e из rita_essence, где obj = '':
  sit = RitaSentence::understand(e.note_ru)
  subj = понятие e.concept (подлежащее строки должно совпасть с ним или быть местоимением)
  для каждого сказуемого с дополнением:
     rel = канон отношения (rita_rel_word по лемме глагола и рамке; до С4-2 — таблица из 09, раздел 3)
     obj = понятие дополнения (findByPhrase (есть), затем findByName (есть))
     polarity = '-' при отрицании сказуемого или при прилагательном из списка neg.adj
     quant = слово-квантор в строке (rsense.quant) или пусто
     если rel и obj найдены и покрытие строки полное:
        кандидат {subj, rel, obj, polarity, quant, basis: definition|observation, from: "rita_essence:concept|n", score}
     иначе: очередь {from, причина: no_rel | no_obj | partial, слова}
прилагательное-отрицание в сути («нелетающая птица»): neg.adj[лемма] → (rel, obj, '-')
кандидаты → временная память; отчёт: всего, кандидатов, в очереди по причинам, 100 случайных на проверку
```

Кандидат, спорящий со строкой `rita_relation` (та же тройка, другой знак), не отбрасывается: это находка — сомнение.

## А9. Рамка смысла и оценка прочтений (С4-1, С4-4)

```text
frame(sit, sense_act, content):
  act, form — как сейчас (RitaReplySense)
  rel      = rita_rel_word по лемме сказуемого / существительного отношения / вопросительного оборота и рамке управления
  subj,obj = понятия групп по ролям рамки управления (dir: subj→obj или наоборот)
  polarity = sit.neg; слово отношения с polarity '-' меняет знак
  quant    = rsense.quant
  modal    = rsense.can_verb (есть) → can; rsense.modal → must, may, want
  cond     = группы с предлогами и придаточные из rsense.cond (есть)
  time     = граммемы сказуемого → past, now, future; настоящее без обстоятельств времени у общего имени → generic
  ref      = rsense.ref (есть)
  shape    = rsense.shape
  cover    = слова content, давшие хоть одно поле; open = остальные

score(frame):            # веса — meaning.score
  s  = w.cover   × |cover| / |content|
  s += w.bound   × (все subj и obj найдены ? 1 : 0)
  s += w.form    × (form согласна с rel по таблице form.rel ? 1 : 0)
  s += w.explicit× (subj и obj взяты из реплики, не из темы ? 1 : 0)
  s += w.expect  × (реплика отвечает на ожидание expect ? 1 : 0)
  s −= w.open    × число serious-слов в open
  s −= w.oneword × (|cover| = 1 и |content| ≥ 3 ? 1 : 0)
  s −= w.penalty × (рамка оштрафована в этом сеансе, wm 'penalty')

выбор:
  кандидаты = рамки от всех узнавателей; отсортировать по score, при равенстве — по порядку узнавателя (детерминизм)
  A, B = первые две
  если B есть и A.score − B.score < meaning.gap и ответы A и B различаются по rel или subj:
       если прошлый ход уже был уточнением → взять A
       иначе ход уточнения с вариантами A и B (А13)
  иначе взять A
  след: все кандидаты с оценками и слагаемыми
```

## А10. Неполный вопрос и отсылки (С4-6)

```text
ellipsis(sit, basis):         # «А кошка?», «А летать?», «А в школу?»
  условие: реплика начинается союзом из rsense.swap (есть), в ней одна группа или один глагол, нет вопросительного слова
  F = basis.frame (последний вопрос человека; если последняя реплика — не вопрос, взять basis-1)
  X = понятие или действие реплики
  класс X — предмет:  заменить в F то поле (subj или obj), класс которого совпадает и род ближе (общий предок по is_a)
  класс X — действие: заменить obj-действие или сказуемое
  X с предлогом:      заменить элемент cond или obj с тем же предлогом; нет такого — добавить в cond
  вернуть новую рамку; слова реплики — в cover
  не удалось выбрать поле → обычный путь

entities(wm 'entities'): список {concept, gender, number, turn, role}, новые — в начало, хранить 12
pronoun(слово):
  он/она/оно → первая сущность списка с тем же родом и числом ед.; явная сущность реплики всегда сильнее
  они        → сущности последней реплики, где их было ≥ 2 (союз, перечисление); иначе две последние одного рода по is_a
  ответ на вопрос с «они» → ход по каждой сущности; арбитр объединяет равные утверждения

saidBefore(claim): есть ли в basis, basis-1, basis-2 или rita_episode утверждение с тем же rel, subj, obj
  оборот «я уже говорила» разрешён только при saidBefore = да
```

## А11. План речи (С5)

```text
plan(claims, frame, basis_prev, shape):
  1. оценка каждого утверждения c (веса — speech.select):
       v  = w.answers   × (c.rel = frame.rel и c.subj ∈ frame.subj ? 1 : 0)
       v += w.essential × (c из сути essential ? 1 : 0)
       v += w.distinct  × (связь есть у понятия и её нет ни у одного прямого рода ? 1 : 0)
       v += w.own       × (связь своя, не унаследованная ? 1 : 0)
       v −= w.far       × (унаследовано дальше второго колена ? 1 : 0)
       v −= w.said      × (saidBefore(c) ? 1 : 0)
       v −= w.weak      × (status ∈ {hypothesis} ? 1 : 0)
     утверждения с v ≤ 0 и не отвечающие на вопрос — в held
  2. объём: n = shape.sentences ?? speech.len[вид вопроса][shape.len ?? normal]
     взять первые n по v; обязательное (отвечает на вопрос, оговорка, возражение) не отбрасывается
  3. порядок: схема speech.order[вид вопроса] — список видов утверждений по порядку; внутри вида — по v
  4. связность: два утверждения одного subj и одного rel объединяются в один перечень;
     перечень длиннее speech.list_max → первые по v и пометка «и другое»
  5. именование: для каждого упоминания сущности по порядку текста:
       первое → full; следующее в соседнем пункте → pronoun, если между ними нет другой сущности того же рода и числа
       self:rita → местоимение первого лица во всех случаях
       слово человека сохраняется, если оно не главное имя понятия
  6. предложение продолжить: offer допустим, если move = answer, вид вопроса не из offer.never,
       первый элемент held существует, отвечает offer.kinds и не предлагался в сеансе (wm 'offered')
  7. open_rest (А2) → пункт «не разобрала: …» последним
  вернуть {items: [{claim, name, construction_hint}], held}
```

Сборка остаётся прежней: пункт → `speak.construction` → `RitaSpeak::realize`. Местоимение — уже есть место `pn:` в
конструкциях; план передаёт признак, какую форму имени взять.

## А12. Проверка смысла своего ответа (С5-6)

```text
check(reply, plan):
  если trim(reply) = '' → дефект empty
  для каждого предложения s текста:
     sit = RitaSentence::understand(s);  рамки = frame(sit)
  для каждого пункта p плана (кроме ритуала, цитаты, решения задачи):
     найден = есть рамка с тем же rel, subj, obj (местоимение раскрыть по правилу А10)
     не найден            → дефект lost_claim
     найден, знак другой  → дефект polarity
  число и единица каждого пункта есть в тексте в том же значении → иначе дефект number
  status ∈ {assumed, hypothesis} → в предложении есть слово из hedge.words → иначе дефект no_hedge
  соседние одинаковые леммы содержательных слов в одном предложении → дефект repeat
  рамка текста, которой нет в плане (и это не цитата) → дефект extra

при дефекте:
  1-я попытка: пункт собирается следующей подходящей конструкцией (decideAll по speak.construction)
  2-я попытка: простая форма (конструкция plain_<rel>)
  не помогло: пункт убирается, если он не обязательный; обязательный — остаётся простой формой
  rita_error(kind = speech_defect, got = текст, expected = пункт)
```

Проверку не применять к пунктам, чьи конструкции Рита пока не умеет разобрать обратно: список таких конструкций —
данные (`speech.nocheck`), он должен только убывать; каждое исключение — строка в `LIMITS.md`.

## А13. Уточняющий вопрос (С4-7)

```text
clarify(A, B):
  варианты = короткое имя прочтения: clarify.name[rel] + сущности
  значение слова: варианты = имена понятий findAllByName(слово) (есть) с уточнением (mods, tail или род), не больше 4
  утверждение {kind: clarify_choice, values: {options}} → конструкция
  wm 'expect' = {kind: choice, options, frames: [A, B]}        # ожидание уже есть как механизм
следующая реплика: совпала с вариантом по слову или номеру → взять его рамку;
                   вес выбранного узнавателя поправить правилом rita_intent_learn (есть)
```

## А14. Вопросы об основании и операции над ответом (С6-1, С6-5)

```text
basisAnswer(rel_q, basis):          # basis — запись последнего содержательного ответа (не мета)
  basis_source:     для главного утверждения: proof → источник словами (RitaSelf::origin (есть)); given → «с твоих слов, реплика N»
  basis_confidence: худший статус и quant утверждений → строка confidence.say
  basis_why:        move = answer → «ты спросил <frame словами>; я нашла <claims>»
                    незнание      → вид из А3 + missing
                    если frame.subj ⊄ subj утверждений → признать: «я ответила про X, а вопрос был про Y» и перерешить
  basis_how:        proof главного утверждения по шагам: строка → правило → вывод (как в ответах deduce)
  basis_alt:        rivals и проигравшие кандидаты арбитра

metaOp(op, basis):
  simpler:  plan(claims из said, shape = {audience: child, len: min}); термины → пояснение из сути
  shorter:  первый пункт said
  more:     следующие speech.len пунктов из held; пусто → честно «больше не записано»
  rephrase: те же пункты, конструкции — следующий вариант (decideAll), текст обязан отличаться от прошлого
  example:  вид или экземпляр главного понятия (потомок по is_a с сутью); нет → честно
  repeat:   прошлый текст
  why:      причина главного утверждения (rita_cause, causes (есть)); нет → утверждение unknown, не пустой план
  correct:  человек сказал «неверно»: штраф рамке (wm 'penalty'), взять следующую рамку или кандидата;
            нет других → признать и спросить, как правильно
условие операции: act = meta или request, в реплике нет своих сущностей картины мира
```

## А15. Арбитр (С7)

```text
arbiter(frame, решатели):
  кандидаты = [решатель(frame) для подходящих решателей в пределах бюджета глубины]
  отбросить не прошедших покрытие (А2 по рамке)
  ранг статуса: computed = known > derived > given > assumed > hypothesis > unknown
  лучшие = кандидаты с наивысшим рангом
  один → он
  несколько, утверждения совпадают → объединить proof
  несколько, противоречат → оба в ответ с источниками, сомнение
  все unknown → ход «поиск» (70), затем А3
  след: кандидаты, ранг, номер правила arbiter.rule
```

## А16. Что обязано остаться неизменным

- Детерминизм: любые «первые N» — по заданному порядку (`n`, первичный ключ), сортировки — устойчивые, случайных чисел нет.
- Один разбор на реплику: все алгоритмы читают лист разбора (`RitaBoard`), повторный разбор текста реплики запрещён.
- Новый запрос к базе на каждую реплику — только с кэшем по `RitaMemory::tableGen` (E-80: поиск на реплику удваивал время).
- Каждый слой выключается строкой `rita_order`, `tbl = 'guard'`.
