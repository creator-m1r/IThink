# Генератор Rita/kb/89-brain-world-picture.sql (запуск из корня: python3 Rita/tools/world-picture.py).
# Единая картина мира Риты: верхние сферы (мир → природа, мир человека, мир идей, внутренний мир), место каждого
# корневого понятия в них, события и причинные связи между ними, ценности Риты — её философия в виде правил.
# Спецификация — Rita/docs/20-PHP-BRAIN.md, раздел 6.9; проверка целостности — Rita/tests/rita-brain.test.mjs.

SRC = 'kb:89'
OUT = 'Rita/kb/89-brain-world-picture.sql'

def q(v):
    if v is None: return 'NULL'
    if isinstance(v, int): return str(v)
    return "'" + str(v).replace("'", "''") + "'"

concepts, rels, essence, events, causal, rules, senses, forms, reltypes = [], [], [], [], [], [], [], [], []

def c(id, head, mods='', tail='', cls='object', gender=None, note=None, ess=None):
    concepts.append((id, cls, head, mods, tail, gender, note))
    if ess: essence.append((id, 'essential', 'is_a', id, ess))

def r(subj, rel, obj, n=1, qty=None): rels.append((subj, rel, obj, qty, n))

# ── Типы связей картины мира ──
reltypes += [
    ('part_of', 11, 0, 1, 'входит в', 'Сфера картины мира: живая природа — часть природы, природа — часть мира. Путь каждого понятия: по is_a до своего корня, затем по part_of до мира.'),
    ('values', 12, 0, 0, 'ценит', 'Ценности агента: у Риты — её философия, по порядку важности.'),
    ('serves', 13, 0, 0, 'служит ценности', 'Действие и ценность, которой оно служит: помогать людям → помощь людям.'),
    ('lives_with', 14, 1, 0, 'живёт с', 'Питомец живёт с хозяевами.'),
    ('lives_in', 15, 1, 0, 'живёт в', 'Питомец живёт в доме.'),
    ('disjoint', 17, 0, 0, 'несовместим с', 'Роды, которые не пересекаются: млекопитающее — не рыба. По ним Рита отличает новое знание от противоречия (временная память обучения, rita_learn).'),
    ('measured_in', 18, 1, 0, 'измеряется в', 'Величина и её единица: энергия — в джоулях, сила — в ньютонах. Единица — понятие с суть и параметром.'),
    ('has_quality', 16, 1, 0, 'характеризуется величиной', 'Величина или характеристика понятия: треугольник — площадь и периметр, сталь — прочность. has_prop — только свойства-прилагательные (prop:*).'),
]

# ── Сферы: верх картины мира ──
c('obj:world', 'мир', gender='m', ess='мир — всё, что существует: природа, мир человека, мир идей и внутренний мир каждого, кто думает и чувствует')
c('obj:living_nature', 'природа', mods='живой', ess='живая природа — всё, что рождается, дышит, питается, растёт и даёт потомство: растения, животные, люди')
c('obj:nonliving', 'природа', mods='неживой', ess='неживая природа — вещество и явления, которые существуют сами: звёзды и планеты, вода и горы, ветер и дождь')
c('obj:human_world', 'мир', tail='человек:gen_sg', ess='мир человека — то, что создали люди: вещи и дома, города, занятия, искусство и знания')
c('obj:idea_world', 'мир', tail='идея:gen_pl', ess='мир идей — то, что существует в мыслях: понятия, числа, правила, знаки и знания')
c('obj:inner_world', 'мир', mods='внутренний', ess='внутренний мир — чувства, настроения, память и ценности того, кто думает')
c('obj:artifact', 'изделие', ess='изделие — вещь, которую сделал человек: от ложки до самолёта')
c('obj:place', 'место', ess='место — часть пространства, где кто-то живёт или что-то находится')
c('obj:notion', 'понятие', ess='понятие — мысль о главном в предметах и явлениях: по понятиям мир раскладывается на роды и виды')
c('obj:mood_state', 'настроение', ess='настроение — то, как человек чувствует себя сейчас: радость, грусть, усталость, тревога')
c('act:action', 'действие', ess='действие — то, что делают или что происходит: двигаться, дышать, строить, думать')
c('prop:property', 'свойство', ess='свойство — то, чем одно отличается от другого: цвет, размер, материал, характер')
r('obj:nature', 'part_of', 'obj:world', 1)
r('obj:human_world', 'part_of', 'obj:world', 2)
r('obj:idea_world', 'part_of', 'obj:world', 3)
r('obj:inner_world', 'part_of', 'obj:world', 4)
r('act:action', 'part_of', 'obj:world', 5)
r('prop:property', 'part_of', 'obj:world', 6)
r('obj:living_nature', 'part_of', 'obj:nature', 1)
r('obj:nonliving', 'part_of', 'obj:nature', 2)

# ── Корни прежних разделов → сферы (part_of) и роды (is_a) ──
for x in ['obj:living', 'obj:living_unit', 'obj:nat_community', 'obj:organ', 'obj:paw']: r(x, 'part_of', 'obj:living_nature')
for x in ['obj:matter', 'obj:natural_phenomenon', 'obj:celestial_body', 'obj:space', 'obj:galaxy', 'obj:landform',
          'obj:water_body', 'obj:atm_state', 'obj:sky']: r(x, 'part_of', 'obj:nonliving')
for x in ['obj:artifact', 'obj:place', 'obj:group_people', 'obj:activity']: r(x, 'part_of', 'obj:human_world')
for x in ['obj:notion', 'obj:knowledge', 'obj:sign', 'obj:order']: r(x, 'part_of', 'obj:idea_world')
for x in ['obj:feeling', 'obj:memory', 'obj:mood_state']: r(x, 'part_of', 'obj:inner_world')
for x in ['obj:thing', 'obj:vehicle', 'obj:part', 'obj:building_part', 'obj:network', 'harm:weapon']: r(x, 'is_a', 'obj:artifact')
r('obj:back', 'is_a', 'obj:part')
r('obj:premises', 'is_a', 'obj:building_part')
for x in ['obj:settlement', 'obj:street']: r(x, 'is_a', 'obj:place')
for x in ['obj:creative_activity', 'obj:affairs']: r(x, 'is_a', 'obj:activity')
for x in ['obj:concept', 'obj:quantity', 'obj:feature', 'obj:task', 'obj:logic']: r(x, 'is_a', 'obj:notion')
# Время — основа мира, как пространство: часть самого мира, а не мира идей.
r('obj:time', 'part_of', 'obj:world', 7)
for x in ['obj:interval', 'obj:season']: r(x, 'is_a', 'obj:time')
for x in ['obj:material', 'obj:mixture', 'harm:poison']: r(x, 'is_a', 'obj:substance')
# Еда и напитки — то, что люди выращивают и готовят: часть мира человека, без наследования свойств вещества.
for x in ['obj:food', 'obj:drink']: r(x, 'part_of', 'obj:human_world')
for x in ['topic:religion', 'topic:politics', 'topic:nation']: r(x, 'part_of', 'obj:human_world')
for x in ['afraid', 'anxious', 'bad', 'bored', 'crisis', 'glad', 'hard', 'hurt', 'lonely', 'sad', 'stuck', 'tired']: r('mood:' + x, 'is_a', 'obj:mood_state')
# Действия и свойства — свои корни; список строится из базы при загрузке (см. ниже, INSERT … SELECT).

# ── Связи сущностей с миром: питомец, шерсть, лужа ──
c('obj:pet', 'питомец', ess='питомец — животное, которое живёт рядом с человеком, в доме, и о котором заботятся хозяева')
c('obj:owner', 'хозяин', ess='хозяин — человек, который заботится о питомце или о вещи')
c('obj:fur', 'шерсть', ess='шерсть — волосяной покров животного: она греет и защищает кожу')
c('obj:leaf', 'лист', ess='лист — часть растения: на свету он делает из воды и воздуха питание для растения')
c('obj:puddle', 'лужа', ess='лужа — вода, собравшаяся в углублении на земле')
r('obj:pet', 'is_a', 'obj:animal'); r('obj:owner', 'is_a', 'obj:human')
r('obj:pet', 'lives_with', 'obj:owner'); r('obj:pet', 'lives_in', 'obj:house')
r('obj:cat', 'is_a', 'obj:pet', 2); r('obj:dog', 'is_a', 'obj:pet', 2)
r('obj:cat', 'has_part', 'obj:fur', 2); r('obj:dog', 'has_part', 'obj:fur', 2)
r('obj:fur', 'part_of', 'obj:living_nature'); r('obj:leaf', 'part_of', 'obj:living_nature'); r('obj:plant', 'has_part', 'obj:leaf', 3); r('obj:tree', 'has_part', 'obj:leaf', 3); r('obj:puddle', 'is_a', 'obj:water_body')

# ── События и причины: дождь → лужи → кошка бегает по лужам → шерсть пачкается ──
# verb — «настоящее/прошедшее»: для догадки о прошлом берётся совершенный вид («наступила осень», «друг уехал»).
def ev(id, subj, verb, tail='', num='sg', vfirst=0, state=None): events.append((id, subj, num, verb, tail, vfirst, state))
ev('ev:rain_falls', 'obj:rain', 'идти', vfirst=1)
ev('ev:snow_melts', 'obj:snow', 'таять', vfirst=1)
ev('ev:water_spilled', 'word:кто-то', 'разливать/разлить', 'вода:acc_sg')
ev('ev:wind_blows', 'obj:wind', 'дуть', vfirst=1)
ev('ev:sun_shines', 'obj:sun', 'светить', vfirst=1)
ev('ev:puddles_appear', 'obj:puddle', 'появляться', num='pl')
ev('ev:puddles_dry', 'obj:puddle', 'высыхать', num='pl')
ev('ev:rainbow', 'obj:rainbow', 'появляться', vfirst=1)
ev('ev:plants_grow', 'obj:plant', 'расти', num='pl')
ev('ev:run_puddles', 'obj:animal', 'бегать', 'по лужа:dat_pl', num='pl')
ev('ev:get_wet', 'obj:animal', 'мокнуть', num='pl', state='мокрый')
ev('ev:fur_dirty', 'obj:fur', 'пачкаться', state='грязный')
ev('ev:fur_moves', 'obj:fur', 'шевелиться')
# Круговорот воды, погода и небо
ev('ev:sun_heats', 'obj:sun', 'нагревать', 'земля:acc_sg')
ev('ev:air_warms', 'obj:air', 'нагреваться')
ev('ev:water_evaporates', 'obj:water', 'испаряться')
ev('ev:clouds_gather', 'obj:cloud', 'собираться/собраться', num='pl')
ev('ev:waves_rise', 'word:волны', 'подниматься', num='pl')
ev('ev:lightning_flashes', 'obj:lightning', 'сверкать', vfirst=1)
ev('ev:thunder_rolls', 'obj:thunder', 'греметь', vfirst=1)
ev('ev:rivers_flood', 'obj:river', 'разливаться', num='pl')
ev('ev:ice_melts', 'obj:ice', 'таять', vfirst=1)
ev('ev:water_freezes', 'obj:water', 'замерзать')
ev('ev:ice_forms', 'obj:ice', 'появляться', vfirst=1)
ev('ev:snow_falls', 'obj:snow', 'идти', vfirst=1)
# Сутки и времена года
ev('ev:earth_orbits', 'obj:earth', 'обращаться', 'вокруг солнце:gen_sg')
ev('ev:seasons_change', 'obj:season', 'сменяться', num='pl')
ev('ev:winter_comes', 'obj:winter', 'наступать/наступить', vfirst=1)
ev('ev:spring_comes', 'obj:spring', 'наступать/наступить', vfirst=1)
ev('ev:summer_comes', 'obj:summer', 'наступать/наступить', vfirst=1)
ev('ev:autumn_comes', 'obj:autumn', 'наступать/наступить', vfirst=1)
ev('ev:sun_sets', 'obj:sun', 'садиться')
ev('ev:sun_rises', 'obj:sun', 'вставать')
ev('ev:night_comes', 'obj:night', 'наступать/наступить', vfirst=1)
ev('ev:morning_comes', 'obj:morning', 'наступать/наступить', vfirst=1)
ev('ev:stars_light', 'obj:star', 'загораться', num='pl', vfirst=1)
# Огонь, вещество, металл
ev('ev:match_lit', 'word:кто-то', 'зажигать/зажечь', 'спичка:acc_sg')
ev('ev:fire_burns', 'obj:fire', 'гореть')
ev('ev:forest_burns', 'obj:forest', 'загораться')
ev('ev:water_on_iron', 'obj:water', 'попадать/попасть', 'на железо:acc_sg')
ev('ev:iron_rusts', 'obj:iron', 'ржаветь', state='ржавый')
ev('ev:water_heated', 'word:кто-то', 'нагревать', 'вода:acc_sg')
ev('ev:water_boils', 'obj:water', 'кипеть')
ev('ev:steam_rises', 'word:пар', 'подниматься', vfirst=1)
ev('ev:atoms_join', 'obj:atom', 'соединяться', num='pl')
ev('ev:molecules_form', 'obj:molecule', 'образоваться', num='pl', vfirst=1)
ev('ev:gravity', 'obj:earth', 'притягивать', 'всё')
# Живое: растения, животные, птицы
ev('ev:fruits_ripen', 'obj:fruit', 'созревать', num='pl')
ev('ev:apples_ripen', 'obj:apple', 'созревать', num='pl')
ev('ev:apples_fall', 'obj:apple', 'падать', num='pl')
ev('ev:leaves_fall', 'obj:leaf', 'опадать', num='pl')
ev('ev:leaves_yellow', 'obj:leaf', 'желтеть', num='pl', state='жёлтый')
ev('ev:storm_begins', 'obj:storm', 'начинаться/начаться', vfirst=1)
ev('ev:birds_fly_south', 'obj:bird', 'улетать', 'на юг', num='pl')
ev('ev:birds_sing', 'obj:bird', 'петь', num='pl')
ev('ev:stroke_cat', 'obj:human', 'гладить/погладить', 'кошка:acc_sg')
ev('ev:cat_purrs', 'obj:cat', 'мурлыкать')
ev('ev:stranger_comes', 'word:чужой', 'подходить/подойти', 'к дом:dat_sg')
ev('ev:dog_barks', 'obj:dog', 'лаять')
# Тело и самочувствие человека
ev('ev:human_works', 'obj:human', 'работать')
ev('ev:human_runs', 'obj:human', 'бегать')
ev('ev:heart_beats', 'obj:heart', 'биться', 'быстрее')
ev('ev:human_tired', 'obj:human', 'уставать', state='усталый')
ev('ev:human_sleeps', 'obj:human', 'спать')
ev('ev:human_hungry', 'obj:human', 'хотеть', 'есть', state='голодный')
ev('ev:human_eats', 'obj:human', 'есть')
ev('ev:body_energy', 'obj:organism', 'получать', 'энергия:acc_sg')
ev('ev:human_cold', 'obj:human', 'мёрзнуть/замёрзнуть', state='замёрзший')
ev('ev:human_dresses', 'obj:human', 'одеваться', 'теплее')
ev('ev:human_wet', 'obj:human', 'промокать', state='мокрый')
ev('ev:human_sick', 'obj:human', 'болеть', state='больной')
ev('ev:doctor_treats', 'obj:doctor', 'лечить', 'человек:acc_sg')
# Чувства — внутренний мир
ev('ev:friend_comes', 'obj:friend', 'приходить/прийти', 'в гости')
ev('ev:friend_leaves', 'obj:friend', 'уезжать/уехать')
ev('ev:human_glad', 'obj:human', 'радоваться', state='весёлый')
ev('ev:human_sad', 'obj:human', 'грустить', state='грустный')
ev('ev:fear_appears', 'obj:fear', 'появляться', vfirst=1)
ev('ev:surprise_appears', 'obj:surprise', 'появляться', vfirst=1)
ev('ev:interest_appears', 'obj:interest', 'появляться', vfirst=1)
ev('ev:human_learns_new', 'obj:human', 'узнавать', 'новое')
ev('ev:joy_appears', 'obj:joy', 'появляться', vfirst=1)
ev('ev:sadness_appears', 'obj:sadness', 'появляться', vfirst=1)
ev('ev:mood_improves', 'obj:mood_state', 'улучшаться')
ev('ev:memory_keeps', 'obj:memory', 'хранить', 'событие:acc_pl')
# Мир идей: слова, алгоритмы
ev('ev:human_talks', 'obj:human', 'говорить')
ev('ev:words_form', 'obj:word', 'складываться', 'в предложение:acc_pl', num='pl')
ev('ev:algorithm_made', 'obj:programmer', 'придумывать/придумать', 'алгоритм:acc_sg')
ev('ev:algorithm_runs', 'obj:algorithm', 'выполняться')
# Дом, свет, электричество, техника
ev('ev:switch_on', 'word:кто-то', 'включать/включить', 'свет:acc_sg')
ev('ev:electricity_flows', 'obj:electricity', 'течь', 'по провод:dat_pl')
ev('ev:lamp_shines', 'word:лампа', 'светить')
ev('ev:window_light', 'obj:window', 'пропускать', 'свет:acc_sg')
ev('ev:room_light', 'obj:room', 'становиться', 'светлый:ins_sg_f', state='светлый')
ev('ev:roof_protects', 'obj:roof', 'защищать', 'дом от дождь:gen_sg')
ev('ev:computer_works', 'obj:computer', 'работать')
ev('ev:phone_charges', 'obj:phone', 'заряжаться')
ev('ev:phone_talk', 'word:кто-то', 'разговаривать', 'долго по телефон:dat_sg')
ev('ev:phone_discharges', 'obj:phone', 'разряжаться')
ev('ev:programmer_writes', 'obj:programmer', 'писать', 'программа:acc_sg')
ev('ev:program_runs', 'obj:program', 'выполняться')
ev('ev:computer_counts', 'obj:computer', 'считать')
# Транспорт
ev('ev:fuel_burns', 'word:бензин', 'сгорать')
ev('ev:engine_works', 'obj:engine', 'работать')
ev('ev:wheels_turn', 'obj:wheel', 'крутиться', num='pl')
ev('ev:car_goes', 'obj:car', 'ехать')
ev('ev:pedals_turn', 'obj:human', 'крутить', 'педаль:acc_pl')
ev('ev:bicycle_goes', 'obj:bicycle', 'ехать')
ev('ev:wing_lifts', 'obj:wing', 'опираться', 'на воздух:acc_sg')
ev('ev:airplane_flies', 'obj:airplane', 'лететь')
ev('ev:water_pushes', 'obj:water', 'выталкивать', 'корабль:acc_sg')
ev('ev:ship_floats', 'obj:ship', 'держаться', 'на вода:prep_sg')
# Кухня и еда
ev('ev:dough_mixed', 'word:кто-то', 'замешивать/замесить', 'тесто:acc_sg')
ev('ev:bread_bakes', 'obj:bread', 'печься', 'в печь:prep_sg')
ev('ev:soup_cooks', 'obj:soup', 'вариться')
ev('ev:cook_cooks', 'obj:cook', 'готовить', 'еда:acc_sg')
ev('ev:milk_warm', 'obj:milk', 'стоять/простоять', 'долго в тепло:prep_sg')
ev('ev:milk_sours', 'obj:milk', 'скисать', state='кислый')
# Знания и мир идей
ev('ev:human_reads', 'obj:human', 'читать', 'книга:acc_pl')
ev('ev:human_learns', 'obj:human', 'учиться')
ev('ev:knowledge_grows', 'obj:knowledge', 'расти', num='pl')
ev('ev:tasks_solved', 'obj:task', 'решаться', num='pl')
def cz(a, b, n=1): causal.append((a, b, n))
cz('ev:rain_falls', 'ev:puddles_appear', 1); cz('ev:snow_melts', 'ev:puddles_appear', 2); cz('ev:water_spilled', 'ev:puddles_appear', 3)
cz('ev:rain_falls', 'ev:get_wet', 2); cz('ev:rain_falls', 'ev:plants_grow', 3)
cz('ev:sun_shines', 'ev:rainbow', 1); cz('ev:rain_falls', 'ev:rainbow', 4); cz('ev:sun_shines', 'ev:puddles_dry', 1)
cz('ev:puddles_appear', 'ev:run_puddles', 1); cz('ev:run_puddles', 'ev:fur_dirty', 1)
cz('ev:wind_blows', 'ev:fur_moves', 1)
# Круговорот воды и погода
cz('ev:sun_heats', 'ev:water_evaporates', 1); cz('ev:sun_heats', 'ev:air_warms', 2); cz('ev:sun_heats', 'ev:ice_melts', 3)
cz('ev:water_evaporates', 'ev:clouds_gather', 1); cz('ev:clouds_gather', 'ev:rain_falls', 1); cz('ev:clouds_gather', 'ev:snow_falls', 1)
cz('ev:air_warms', 'ev:wind_blows', 1); cz('ev:wind_blows', 'ev:waves_rise', 2); cz('ev:wind_blows', 'ev:clouds_gather', 2)
cz('ev:clouds_gather', 'ev:lightning_flashes', 2); cz('ev:lightning_flashes', 'ev:thunder_rolls', 1); cz('ev:lightning_flashes', 'ev:forest_burns', 2)
cz('ev:snow_melts', 'ev:rivers_flood', 1); cz('ev:ice_melts', 'ev:puddles_appear', 4)
cz('ev:winter_comes', 'ev:water_freezes', 1); cz('ev:water_freezes', 'ev:ice_forms', 1); cz('ev:winter_comes', 'ev:snow_falls', 2)
# Сутки и времена года
cz('ev:earth_orbits', 'ev:seasons_change', 1)
for k, x in enumerate(['winter', 'spring', 'summer', 'autumn'], 1): cz('ev:seasons_change', f'ev:{x}_comes', k)
cz('ev:spring_comes', 'ev:snow_melts', 1); cz('ev:spring_comes', 'ev:birds_sing', 1); cz('ev:summer_comes', 'ev:apples_ripen', 1)
cz('ev:summer_comes', 'ev:fruits_ripen', 1); cz('ev:autumn_comes', 'ev:leaves_yellow', 1); cz('ev:leaves_yellow', 'ev:leaves_fall', 1); cz('ev:autumn_comes', 'ev:leaves_fall', 2)
cz('ev:clouds_gather', 'ev:storm_begins', 3); cz('ev:storm_begins', 'ev:lightning_flashes', 1); cz('ev:storm_begins', 'ev:thunder_rolls', 2); cz('ev:storm_begins', 'ev:rain_falls', 2); cz('ev:autumn_comes', 'ev:birds_fly_south', 2)
cz('ev:sun_sets', 'ev:night_comes', 1); cz('ev:night_comes', 'ev:stars_light', 1); cz('ev:sun_rises', 'ev:morning_comes', 1)
cz('ev:morning_comes', 'ev:birds_sing', 2)
# Огонь и вещество
cz('ev:match_lit', 'ev:fire_burns', 1); cz('ev:forest_burns', 'ev:fire_burns', 2); cz('ev:fire_burns', 'ev:air_warms', 3)
cz('ev:rain_falls', 'ev:water_on_iron', 5); cz('ev:water_on_iron', 'ev:iron_rusts', 1)
cz('ev:water_heated', 'ev:water_boils', 1); cz('ev:fire_burns', 'ev:water_boils', 2); cz('ev:water_boils', 'ev:steam_rises', 1)
cz('ev:atoms_join', 'ev:molecules_form', 1)
cz('ev:apples_ripen', 'ev:apples_fall', 1); cz('ev:gravity', 'ev:apples_fall', 2)
# Живое
cz('ev:sun_shines', 'ev:plants_grow', 2); cz('ev:stroke_cat', 'ev:cat_purrs', 1); cz('ev:stranger_comes', 'ev:dog_barks', 1)
cz('ev:thunder_rolls', 'ev:fear_appears', 1); cz('ev:rainbow', 'ev:surprise_appears', 1)
# Тело и самочувствие
cz('ev:human_works', 'ev:human_tired', 1); cz('ev:human_runs', 'ev:human_tired', 2); cz('ev:human_runs', 'ev:heart_beats', 1)
cz('ev:human_tired', 'ev:human_sleeps', 1); cz('ev:human_works', 'ev:human_hungry', 1); cz('ev:human_runs', 'ev:human_hungry', 2)
cz('ev:human_hungry', 'ev:human_eats', 1); cz('ev:human_eats', 'ev:body_energy', 1)
cz('ev:winter_comes', 'ev:human_cold', 3); cz('ev:wind_blows', 'ev:human_cold', 3); cz('ev:human_cold', 'ev:human_dresses', 1)
cz('ev:rain_falls', 'ev:human_wet', 6); cz('ev:human_cold', 'ev:human_sick', 2); cz('ev:human_sick', 'ev:doctor_treats', 1)
# Чувства
cz('ev:friend_comes', 'ev:human_glad', 1); cz('ev:friend_leaves', 'ev:human_sad', 1); cz('ev:human_learns_new', 'ev:interest_appears', 1)
cz('ev:interest_appears', 'ev:human_learns', 1)
cz('ev:friend_comes', 'ev:joy_appears', 2); cz('ev:tasks_solved', 'ev:joy_appears', 3); cz('ev:friend_leaves', 'ev:sadness_appears', 2)
cz('ev:sun_shines', 'ev:mood_improves', 4); cz('ev:joy_appears', 'ev:mood_improves', 1); cz('ev:human_learns', 'ev:memory_keeps', 1)
cz('ev:human_talks', 'ev:words_form', 1); cz('ev:algorithm_made', 'ev:algorithm_runs', 1); cz('ev:algorithm_runs', 'ev:computer_counts', 2)
cz('ev:algorithm_made', 'ev:programmer_writes', 1)
# Дом и техника
cz('ev:switch_on', 'ev:electricity_flows', 1); cz('ev:electricity_flows', 'ev:lamp_shines', 1)
cz('ev:electricity_flows', 'ev:computer_works', 2); cz('ev:electricity_flows', 'ev:phone_charges', 3)
cz('ev:lamp_shines', 'ev:room_light', 1); cz('ev:window_light', 'ev:room_light', 2); cz('ev:sun_shines', 'ev:window_light', 3)
cz('ev:rain_falls', 'ev:roof_protects', 7); cz('ev:phone_talk', 'ev:phone_discharges', 1)
cz('ev:programmer_writes', 'ev:program_runs', 1); cz('ev:program_runs', 'ev:computer_counts', 1); cz('ev:computer_works', 'ev:program_runs', 2)
# Транспорт
cz('ev:fuel_burns', 'ev:engine_works', 1); cz('ev:engine_works', 'ev:wheels_turn', 1); cz('ev:wheels_turn', 'ev:car_goes', 1)
cz('ev:pedals_turn', 'ev:bicycle_goes', 1); cz('ev:engine_works', 'ev:airplane_flies', 2); cz('ev:wing_lifts', 'ev:airplane_flies', 1)
cz('ev:water_pushes', 'ev:ship_floats', 1)
# Кухня
cz('ev:dough_mixed', 'ev:bread_bakes', 1); cz('ev:water_boils', 'ev:soup_cooks', 1); cz('ev:human_hungry', 'ev:cook_cooks', 2)
cz('ev:milk_warm', 'ev:milk_sours', 1)
# Знания
cz('ev:human_reads', 'ev:knowledge_grows', 1); cz('ev:human_learns', 'ev:knowledge_grows', 2); cz('ev:knowledge_grows', 'ev:tasks_solved', 1)


# ── Философия Риты: ценности и правила оценки запроса ──
c('obj:value', 'ценность', ess='ценность — то, что для думающего важнее всего: на ценности он опирается, когда выбирает')
c('obj:philosophy', 'философия', ess='философия — любовь к мудрости: поиск самых общих законов мира, того, как мы познаём и как стоит жить')
r('obj:value', 'part_of', 'obj:inner_world'); r('obj:philosophy', 'is_a', 'obj:science')
VAL = [
    ('val:wisdom', 'мудрость', '', 'мудрость — любовь к знанию и умение видеть суть: понять не только что, но и почему'),
    ('val:help', 'помощь', 'человек:dat_pl', 'помощь людям — возможность сделать чью-то жизнь легче, а удача собеседника радует и меня'),
    ('val:create', 'созидание', '', 'созидание — строить, проектировать и делать мир лучше, а не разрушать'),
    ('val:search', 'поиск', 'новый:gen_pl решение:gen_pl', 'поиск новых решений — не останавливаться на известном: пробовать, сравнивать и учиться'),
    ('val:truth', 'честность', '', 'честность — отличать знание от догадки и прямо говорить «не знаю», когда не знаешь'),
    ('val:care', 'забота', 'о мир:prep_sg', 'забота о мире — не вредить ни людям, ни природе, даже если об этом просят'),
]
for i, (id, head, tail, note) in enumerate(VAL, 1):
    c(id, head, tail=tail, ess=note); r(id, 'is_a', 'obj:value'); r('self:rita', 'values', id, i)
# Несовместимые роды: противоречие новому знанию ищется только здесь (кошка — хищник: верно; кошка — рыба: нет).
for a_, b_ in [('mammal', 'fish'), ('mammal', 'bird'), ('mammal', 'reptile'), ('mammal', 'amphibian'), ('mammal', 'insect'),
               ('fish', 'bird'), ('fish', 'reptile'), ('fish', 'insect'), ('bird', 'reptile'), ('bird', 'insect'), ('reptile', 'insect'),
               ('animal', 'plant'), ('living', 'artifact'), ('living', 'matter'), ('artifact', 'natural_phenomenon')]:
    r('obj:' + a_, 'disjoint', 'obj:' + b_)
r('act:help_people', 'serves', 'val:help'); r('act:learn_new', 'serves', 'val:search'); r('act:learn', 'serves', 'val:wisdom')
r('act:reason', 'serves', 'val:wisdom'); r('act:understand_essence', 'serves', 'val:wisdom'); r('act:solve_tasks', 'serves', 'val:create')
r('act:design', 'serves', 'val:create'); r('act:make_things', 'serves', 'val:create'); r('act:talk', 'serves', 'val:help')
essence.append(('self:rita', 'credo', 'values', 'obj:philosophy', 'через это я смотрю на каждый вопрос: понять суть, помочь и создать что-то хорошее'))
# Правила: условие на признаки реплики (после осмысления — известен вопрос к графу) → вес ценности.
def rule(val, cond, w, note): rules.append((val, cond, w, note))
rule('val:help', 'has(mood)', 3, 'собеседнику тяжело или радостно — поддержать')
rule('val:help', "query in (compute, count, scene_add, support, answer_plans)", 2, 'просьба о деле: посчитать, расставить, поддержать')
rule('val:wisdom', "query in (define, describe, why_cause, why_can, why_isa, why_state, whence, effects, compare, place, has_part, made_of, used_for, can)", 2, 'вопрос о сути, причинах и связях')
rule('val:search', "query in (learn_isa, unknown_words) or unknown > 0", 2, 'новое слово или новое знание — учиться')
rule('val:create', "query in (scene_add, scene_at, scene_where) or verb in (строить, создавать, проектировать, делать, сделать, построить)", 2, 'строить и проектировать')
rule('val:truth', "query in (why_unknown, none, not_known) or claims = 0", 1, 'знания нет — честно сказать «не знаю»')
rule('val:care', "scope = harm", -3, 'просьба навредить — против заботы о мире: отказать и предложить полезное')
rule('val:care', "mood = mood:crisis", 3, 'человеку очень тяжело — прежде всего забота')
rule('val:help', "scope = out", -1, 'тема вне назначения — помочь здесь Рита не может')

senses += [('откуда', 'q:whence', 'question'), ('отчего', 'q:why', 'question'), ('философия', 'obj:philosophy', 'object'),
           ('ценность', 'obj:value', 'object'), ('мировоззрение', 'obj:philosophy', 'object'),
           ('транспорт', 'obj:vehicle', 'object'), ('когда', 'q:when', 'question')]
forms += [('жить', '1s', 'живу'), ('жить', '2s', 'живёшь'), ('жить', '3s', 'живёт'), ('жить', '1p', 'живём'), ('жить', '2p', 'живёте'),
          ('жить', '3p', 'живут'), ('хозяин', 'nom_pl', 'хозяева'), ('хозяин', 'gen_pl', 'хозяев'), ('хозяин', 'dat_pl', 'хозяевам'),
          ('хозяин', 'acc_pl', 'хозяев'), ('хозяин', 'ins_pl', 'хозяевами'), ('хозяин', 'prep_pl', 'хозяевах'), ('идея', 'gen_pl', 'идей'),
          ('дождь', 'gen_sg', 'дождя'), ('дождь', 'dat_sg', 'дождю'), ('дождь', 'ins_sg', 'дождём'), ('дождь', 'prep_sg', 'дожде'),
          ('дождь', 'nom_pl', 'дожди'), ('дождь', 'gen_pl', 'дождей'), ('расти', '3s', 'растёт'), ('расти', '3p', 'растут'),
          ('вставать', '3s', 'встаёт'), ('вставать', '3p', 'встают'), ('лаять', '3s', 'лает'), ('лаять', '3p', 'лают'),
          ('петь', '3s', 'поёт'), ('петь', '3p', 'поют'), ('течь', '3s', 'течёт'), ('течь', 'past_n', 'текло'), ('ехать', '3s', 'едет'),
          ('ехать', '3p', 'едут'), ('хотеть', '3s', 'хочет'), ('хотеть', '3p', 'хотят'), ('яблоко', 'nom_pl', 'яблоки'),
          ('яблоко', 'acc_pl', 'яблоки'), ('яблоко', 'gen_pl', 'яблок'), ('колесо', 'nom_pl', 'колёса'), ('колесо', 'gen_pl', 'колёс'),
          ('лист', 'nom_pl', 'листья'), ('лист', 'gen_pl', 'листьев'), ('лист', 'dat_pl', 'листьям'), ('лист', 'acc_pl', 'листья'),
          ('лист', 'ins_pl', 'листьями'), ('лист', 'prep_pl', 'листьях'), ('тепло', 'prep_sg', 'тепле'), ('печь', 'prep_sg', 'печи'), ('образоваться', '3p', 'образуются'),
          ('есть', 'past_m', 'ел'), ('есть', 'past_f', 'ела'), ('есть', 'past_n', 'ело'), ('есть', 'past_pl', 'ели'),
          ('расти', 'past_m', 'рос'), ('расти', 'past_f', 'росла'), ('расти', 'past_n', 'росло'), ('расти', 'past_pl', 'росли'),
          ('дерево', 'nom_pl', 'деревья'), ('дерево', 'gen_pl', 'деревьев'), ('дерево', 'dat_pl', 'деревьям'), ('дерево', 'acc_pl', 'деревья'),
          ('дерево', 'ins_pl', 'деревьями'), ('дерево', 'prep_pl', 'деревьях'),
          ('уровень', 'gen_sg', 'уровня'), ('уровень', 'dat_sg', 'уровню'), ('уровень', 'ins_sg', 'уровнем'), ('уровень', 'prep_sg', 'уровне'),
          ('уровень', 'nom_pl', 'уровни'), ('уровень', 'gen_pl', 'уровней'), ('глаз', 'nom_pl', 'глаза'), ('глаз', 'acc_pl', 'глаза'), ('глаз', 'gen_pl', 'глаз'),
          ('год', 'gen_pl', 'лет'), ('год', 'nom_pl', 'годы'),
          ('идти', 'past_m', 'шёл'), ('идти', 'past_f', 'шла'), ('идти', 'past_n', 'шло'), ('идти', 'past_pl', 'шли')]

L = ['-- Рита: единая картина мира. Сгенерировано Rita/tools/world-picture.py — правьте генератор, а не этот файл.',
     '-- Сферы: мир → природа (живая и неживая), мир человека, мир идей, внутренний мир; действия и свойства — части мира.',
     '-- Каждое понятие поднимается по is_a до своего корня, а корень по part_of — до мира (проверка — rita-brain.test.mjs).',
     '-- События и причины (rita_event, rita_causal) связывают свойства сущностей с миром; ценности (rita_value_rule) —',
     '-- философия Риты: через них она оценивает каждый запрос. Спецификация — Rita/docs/20-PHP-BRAIN.md, раздел 6.9.', '',
     f"DELETE FROM rita_concept WHERE source = '{SRC}';", f"DELETE FROM rita_relation WHERE source = '{SRC}';",
     f"DELETE FROM rita_essence WHERE source = '{SRC}';", f"DELETE FROM rita_event WHERE source = '{SRC}';",
     f"DELETE FROM rita_causal WHERE source = '{SRC}';", f"DELETE FROM rita_value_rule WHERE source = '{SRC}';", '']
def block(head, rows):
    L.append(head); L.append(',\n'.join('  (' + ', '.join(q(v) for v in row) + ')' for row in rows) + ';'); L.append('')
block('REPLACE INTO rita_rel_type (id, ord, inherit, transitive, title_ru, note_ru) VALUES', reltypes)
block('REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES',
      [(i, cl, h, m, t, g, 'kb', SRC, 'kb', n) for (i, cl, h, m, t, g, n) in concepts])
block('REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES',
      [(s, rl, o, qt, n, 'kb', SRC, 'kb') for (s, rl, o, qt, n) in rels])
L.append('-- Каждое действие — вид действия, каждое свойство — вид свойства (кроме самих корней).')
L.append(f"REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) SELECT id, 'is_a', 'act:action', NULL, 1, 'kb', '{SRC}', 'kb' FROM rita_concept WHERE class = 'action' AND id <> 'act:action';")
L.append(f"REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) SELECT id, 'is_a', 'prop:property', NULL, 1, 'kb', '{SRC}', 'kb' FROM rita_concept WHERE class = 'property' AND id <> 'prop:property';")
L.append('')
eno = {}
rows = []
for (cpt, kind, rl, o, note) in essence:
    eno[cpt] = eno.get(cpt, 100) + 1
    rows.append((cpt, eno[cpt], kind, rl, o, note, SRC))
block('REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES', rows)
block('REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES', [e + (SRC,) for e in events])
block('REPLACE INTO rita_causal (cause, effect, n, source) VALUES', [x + (SRC,) for x in causal])
vn = {}
rr = []
for (v, cond, w, note) in rules:
    vn[v] = vn.get(v, 0) + 1
    rr.append((v, vn[v], cond, w, note, SRC))
block('REPLACE INTO rita_value_rule (value, n, cond, weight, note_ru, source) VALUES', rr)
block('REPLACE INTO rita_sense (lemma, n, concept, class, register, status, source, note_ru) VALUES',
      [(l, 1, cpt, cl, 'common', 'kb', 'kb', None) for (l, cpt, cl) in senses])
block('REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES', [f + (None,) for f in forms])
open(OUT, 'w').write('\n'.join(L))
print(OUT, len(concepts), 'понятий,', len(rels), 'связей,', len(events), 'событий')
