#!/usr/bin/env python3
"""Викиданные (CC0) → своя офлайн-база Риты (D-529m): потоковый разбор дампа latest-truthy.nt.bz2 без хранения дампа.

  curl -s https://dumps.wikimedia.org/wikidatawiki/entities/latest-truthy.nt.bz2 | bzip2 -dc \
    | LC_ALL=C grep -E -f Rita/tools/wikidata-ru.grep | python3 Rita/tools/wikidata-ru.py Rita/var/wikidata-ru.sqlite

Сохраняется объект с русским названием: название, описание, связи (что это, разновидность, часть, состав, материал,
назначение, страна, место, род занятий, кто открыл, автор, создатель, в честь кого, причина, следствие,
противоположность) и годы (рождение, смерть, основание, открытие, начало, конец, событие). Дамп сгруппирован по
объектам: строки одного объекта идут подряд, поэтому объект без русского названия просто не пишется.
"""
import json, re, sqlite3, sys, time

REL = {'P31': 'is_a', 'P279': 'subclass', 'P361': 'part_of', 'P527': 'has_part', 'P186': 'made_of', 'P366': 'used_for',
       'P17': 'country', 'P131': 'located_in', 'P276': 'location', 'P106': 'occupation', 'P61': 'discoverer', 'P50': 'author',
       'P170': 'creator', 'P138': 'named_after', 'P828': 'has_cause', 'P1542': 'has_effect', 'P461': 'opposite_of',
       'P19': 'born_in', 'P20': 'died_in', 'P27': 'citizen_of', 'P101': 'field', 'P737': 'influenced_by', 'P1050': 'condition',
       'P36': 'capital', 'P30': 'continent', 'P38': 'currency', 'P37': 'language', 'P206': 'near_water', 'P176': 'maker',
       'P1376': 'capital_of', 'P495': 'origin_country', 'P136': 'genre', 'P800': 'notable_work', 'P166': 'award', 'P69': 'educated_at'}
# Числа (D-554m): единица у truthy-значения не хранится — берутся свойства с обычной единицей (метры, км², человек,
# килограммы, градусы Цельсия чаще всего); единицу ответа модуль говорит по свойству.
NUM = {'P2044': 'elevation', 'P1082': 'population', 'P2046': 'area', 'P2043': 'length', 'P2048': 'height', 'P2067': 'mass',
       'P2386': 'diameter', 'P2054': 'density', 'P2101': 'melting', 'P2102': 'boiling', 'P2120': 'radius', 'P2049': 'width'}
NEWREL = {'capital', 'continent', 'currency', 'language', 'near_water', 'maker', 'capital_of', 'origin_country', 'genre', 'notable_work', 'award', 'educated_at'}
DATE = {'P569': 'born', 'P570': 'died', 'P571': 'founded', 'P575': 'discovered', 'P580': 'start', 'P582': 'end', 'P585': 'time'}
E = 'http://www.wikidata.org/entity/'
rx = re.compile(r'^<' + re.escape(E) + r'(Q\d+)> <([^>]+)> (.+) \.$')
lit = re.compile(r'^"((?:[^"\\]|\\.)*)"@ru$')
year = re.compile(r'^"([+-]?\d{1,9})-')
dec = re.compile(r'^"([+-]?\d+(?:\.\d+)?(?:[eE][+-]?\d+)?)"\^\^<http://www\.w3\.org/2001/XMLSchema#decimal>$')

db = sqlite3.connect(sys.argv[1] if len(sys.argv) > 1 else 'Rita/var/wikidata-ru.sqlite')
db.executescript('''PRAGMA journal_mode=WAL; PRAGMA synchronous=OFF;
CREATE TABLE IF NOT EXISTS item (q TEXT PRIMARY KEY, label TEXT, descr TEXT);
CREATE TABLE IF NOT EXISTS rel (q TEXT, p TEXT, o TEXT);
CREATE TABLE IF NOT EXISTS yr (q TEXT, p TEXT, y INTEGER);
CREATE TABLE IF NOT EXISTS num (q TEXT, p TEXT, v REAL);''')

# Повторный проход после обрыва: объекты, которые уже в базе, не пишутся (связи не задваиваются).
have = set(q for (q,) in db.execute('SELECT q FROM item'))
cur, label, descr, rels, yrs, nums = None, None, None, [], [], []
nnum = 0
items = nrel = nlines = 0
t0 = time.time()

def unesc(s):
    # Экранирование N-Triples (\" \\ \n \t \uXXXX) совместимо с JSON; \UXXXXXXXX — в пару JSON. Сбой — строка как есть.
    if '\\' not in s: return s
    try: return json.loads('"' + re.sub(r'\\U([0-9A-Fa-f]{8})', lambda m: chr(int(m.group(1), 16)), s) + '"')
    except Exception: return s

def flush():
    global items, nrel, nnum
    # Числа пишутся и для объектов, уже загруженных прошлым проходом (там чисел не было).
    if cur and nums and (label or cur in have):
        db.executemany('INSERT INTO num VALUES (?,?,?)', [(cur, p, v) for p, v in nums]); nnum += len(nums)
    # Новые связи (D-555m) — и для объектов прошлого прохода: только свойства, которых раньше не было.
    if cur and cur in have and rels:
        extra = [(cur, p, o) for p, o in rels if p in NEWREL]
        if extra: db.executemany('INSERT INTO rel VALUES (?,?,?)', extra); nrel += len(extra)
    if cur and label and cur not in have:
        db.execute('INSERT OR REPLACE INTO item VALUES (?,?,?)', (cur, label, descr))
        if rels: db.executemany('INSERT INTO rel VALUES (?,?,?)', [(cur, p, o) for p, o in rels])
        if yrs: db.executemany('INSERT INTO yr VALUES (?,?,?)', [(cur, p, y) for p, y in yrs])
        items += 1; nrel += len(rels)
        if items % 100000 == 0:
            db.commit()
            print(f'{time.strftime("%H:%M:%S")} объектов {items}, связей {nrel}, чисел {nnum}, строк {nlines}, {int(time.time() - t0)} с', flush=True)

bad = 0
for line in sys.stdin:
    nlines += 1
    # Фиксация и отчёт каждые 2 млн строк (D-562m): числа и новые связи для объектов прошлого прохода не ждут новых
    # объектов — иначе всё копится в одной транзакции и теряется при сбое.
    if nlines % 2000000 == 0:
        db.commit()
        print(f'{time.strftime("%H:%M:%S")} строк {nlines}, новых объектов {items}, связей {nrel}, чисел {nnum}, {int(time.time() - t0)} с', flush=True)
    try:
        m = rx.match(line.rstrip('\n'))
        if not m: continue
        q, p, o = m.groups()
        if q != cur:
            flush(); cur, label, descr, rels, yrs, nums = q, None, None, [], [], []
        if p.endswith('rdf-schema#label'):
            l = lit.match(o)
            if l: label = unesc(l.group(1))
        elif p == 'http://schema.org/description':
            l = lit.match(o)
            if l: descr = unesc(l.group(1))
        elif p.startswith('http://www.wikidata.org/prop/direct/'):
            pid = p.rsplit('/', 1)[1]
            if pid in REL and o.startswith('<' + E + 'Q'): rels.append((REL[pid], o[len(E) + 1:-1]))
            elif pid in NUM:
                v = dec.match(o)
                if v: nums.append((NUM[pid], float(v.group(1))))
            elif pid in DATE:
                y = year.match(o)
                if y: yrs.append((DATE[pid], int(y.group(1))))
    except Exception:
        bad += 1
flush(); db.commit()
db.executescript('CREATE INDEX IF NOT EXISTS rel_q ON rel(q); CREATE INDEX IF NOT EXISTS rel_o ON rel(o); CREATE INDEX IF NOT EXISTS item_label ON item(label); CREATE INDEX IF NOT EXISTS yr_q ON yr(q); CREATE INDEX IF NOT EXISTS num_q ON num(q); CREATE INDEX IF NOT EXISTS num_pq ON num(p, q); CREATE INDEX IF NOT EXISTS yr_pq ON yr(p, q); CREATE INDEX IF NOT EXISTS rel_op ON rel(o, p);')
print(f'готово: объектов {items}, связей {nrel}, чисел {nnum}, строк {nlines}, сбойных {bad}, {int(time.time() - t0)} с', flush=True)
