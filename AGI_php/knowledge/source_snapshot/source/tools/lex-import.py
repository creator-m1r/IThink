#!/usr/bin/env python3
"""
Большой словарь русского языка для Риты: OpenCorpora → SQL-ветка Rita/lex/*.sql.

Источник — словарь OpenCorpora (opencorpora.org, лицензия CC BY-SA 3.0), сборка пакета pymorphy3-dicts-ru.
Читается библиотекой pymorphy3; сама Рита от неё не зависит: после выгрузки словарь — обычные таблицы.

Для каждой леммы формы раскладываются по граммемам Риты (nom_sg … prep_pl, nom_sg_m …, inf, 1s … 3p, past_*,
imper_*), основа — общее начало форм, окончания — остаток. Одинаковые наборы окончаний образуют одну парадигму
(lx_<хеш>). Отбрасываются: мат и грубая лексика, ошибки и искажения (Erro, Dist), сокращения (Abbr, Init),
фамилии и отчества (Surn, Patr), жаргон (Slng), слова не кириллицей. Леммы из Rita/kb (rita_lemma) не трогаются:
мозг сначала смотрит свой словарь, потом большой.

  python3 -m venv <env> && <env>/bin/pip install pymorphy3 pymorphy3-dicts-ru
  <env>/bin/python -I Rita/tools/lex-import.py Rita/lex

Спецификация — Rita/docs/19-DATABASE.md, раздел 4.4.
"""
import hashlib
import os
import re
import sys
from collections import defaultdict

import pymorphy3

OUT = sys.argv[1] if len(sys.argv) > 1 else 'Rita/lex'

DROP_TAGS = {'Erro', 'Dist', 'Abbr', 'Init', 'Surn', 'Patr', 'Slng'}
# Мат и грубая лексика — по корням, с приставками. Проверяется лемма и каждая форма.
OBSCENE = re.compile(
    r'(^|^(за|вы|по|на|от|до|у|при|раз|рас|с|съ|под|подъ|об|объ|из|изъ|недо|пере|про|въ|вз|разъ|о|обо)?)'
    r'(е|ё)б(а|у|л|н|и|ы|ё|е|о|с|ч)'
    r'|^(на|по|от|за|до|о|об|ни)?ху[йеёияю]'
    r'|пизд|бля[дт]|^муд[аои][кзлх]|залуп|шлюх|гандон|пид[оа]?р|педераст|^манд[аеуыо]$|^жоп'
    r'|^(на|по|об|за|вы|из|от|про)?сра[тлн]|говн|дерьм|^с?сыкл|^(на|об|за|вы|от)?сса[тл]|^дроч|^трах(ат|ну|ал)'
    r'|^сука$|^сучар|^шалав|^гнид'
)
CYRILLIC = re.compile(r'^[а-яё]+(-[а-яё]+)*$')

CASE = {'nomn': 'nom', 'gent': 'gen', 'datv': 'dat', 'accs': 'acc', 'ablt': 'ins', 'loct': 'prep'}
GENDER = {'masc': 'm', 'femn': 'f', 'neut': 'n'}
POS = {'NOUN': 'NOUN', 'ADJF': 'ADJ', 'INFN': 'VERB', 'VERB': 'VERB', 'ADVB': 'ADV', 'PREP': 'PREP', 'CONJ': 'CONJ',
       'PRCL': 'PART', 'INTJ': 'INTJ', 'PRED': 'ADV'}
INVARIANT = {'ADV', 'PREP', 'CONJ', 'PART', 'INTJ'}


def gram_of(tag):
    """Граммема Риты для формы или None (варианты V-*, звательный, второй родительный, причастия — не берутся)."""
    g = tag.grammemes
    if any(x.startswith('V-') for x in g) or g & {'voct', 'gen2', 'acc2', 'loc2', 'Infr', 'Arch'}:
        return None
    pos = tag.POS
    if pos == 'NOUN':
        if tag.case not in CASE or tag.number is None:
            return None
        return f"{CASE[tag.case]}_{'sg' if tag.number == 'sing' else 'pl'}"
    if pos == 'ADJF':
        if tag.case not in CASE or 'Supr' in g or 'Cmp2' in g:
            return None
        if tag.case == 'accs' and 'anim' in g:
            return None                      # винительный одушевлённых строит мозг из родительного
        if tag.number == 'plur':
            return f"{CASE[tag.case]}_pl"
        return f"{CASE[tag.case]}_sg_{GENDER[tag.gender]}" if tag.gender in GENDER else None
    if pos == 'INFN':
        return 'inf'
    if pos == 'VERB':
        num = 's' if tag.number == 'sing' else 'p'
        if tag.mood == 'impr':
            return None if 'incl' in g else f"imper_{'sg' if num == 's' else 'pl'}"
        if tag.tense == 'past':
            return 'past_pl' if tag.number == 'plur' else (f"past_{GENDER[tag.gender]}" if tag.gender in GENDER else None)
        if tag.person:
            return f"{tag.person[0]}{num}"
        return None
    if POS.get(pos) in INVARIANT:
        return 'inv'
    return None


def lcp(words):
    s = min(words)
    e = max(words)
    i = 0
    while i < len(s) and s[i] == e[i]:
        i += 1
    return s[:i]


def esc(s):
    return "'" + s.replace("'", "''") + "'" if s is not None else 'NULL'


def main():
    m = pymorphy3.MorphAnalyzer()
    d = m.dictionary
    meta = d.meta
    paradigms = {}            # id → (pos, endings dict)
    rows = defaultdict(list)  # файл → строки леммы
    stats = defaultdict(int)
    seen = set()

    for word, (pid, idx) in d.words.iteritems():
        if idx != 0 or (word, pid) in seen:
            continue
        seen.add((word, pid))
        lexeme = m.parse(word)
        parse = next((p for p in lexeme if p.methods_stack[0][2] == pid and p.methods_stack[0][3] == 0), None) \
            if hasattr(lexeme[0], 'methods_stack') else None
        if parse is None:
            parse = lexeme[0]
        tag = parse.tag
        pos = POS.get(tag.POS)
        if pos is None:
            stats['skip_pos'] += 1
            continue
        if tag.grammemes & DROP_TAGS:
            stats['skip_tag'] += 1
            continue
        lemma = parse.normal_form
        forms = {}
        bad = False
        for f in parse.lexeme:
            if not CYRILLIC.match(f.word) or OBSCENE.search(f.word.replace('ё', 'е')) or OBSCENE.search(f.word):
                if f.word == lemma or OBSCENE.search(f.word.replace('ё', 'е')):
                    bad = True
                    break
                continue
            if f.tag.grammemes & DROP_TAGS:
                continue
            g = gram_of(f.tag)
            if g is not None and g not in forms:
                forms[g] = f.word
        if bad or not CYRILLIC.match(lemma):
            stats['skip_filter'] += 1
            continue
        if pos in INVARIANT:
            forms = {'inv': lemma}
        if not forms:
            stats['skip_empty'] += 1
            continue
        stem = lcp(list(forms.values()))
        endings = tuple(sorted((g, w[len(stem):]) for g, w in forms.items()))
        pid_rita = 'lx_' + hashlib.sha1(repr((pos, endings)).encode()).hexdigest()[:10]
        paradigms[pid_rita] = (pos, dict(endings))
        gender = next((GENDER[x] for x in ('masc', 'femn', 'neut') if x in tag.grammemes), None) if pos == 'NOUN' else None
        anim = (1 if 'anim' in tag.grammemes else 0) if pos == 'NOUN' else None
        aspect = ('perf' if 'perf' in tag.grammemes else 'imperf' if 'impf' in tag.grammemes else None) if pos == 'VERB' else None
        trans = (1 if 'tran' in tag.grammemes else 0 if 'intr' in tag.grammemes else None) if pos == 'VERB' else None
        kind = 'name' if tag.grammemes & {'Name', 'Geox', 'Orgn', 'Trad'} else 'common'
        stem_n = stem.replace('ё', 'е')
        file = {'NOUN': '20-lex-nouns', 'ADJ': '30-lex-adjectives', 'VERB': '40-lex-verbs'}.get(pos, '50-lex-other')
        if kind == 'name':
            file = '60-lex-names'
        rows[file].append((stem_n, lemma, pid_rita, stem, pos, gender, anim, aspect, trans, kind))
        stats[pos] += 1

    os.makedirs(OUT, exist_ok=True)
    head = (f"-- Рита: большой словарь русского языка (Rita/tools/lex-import.py). Не править вручную.\n"
            f"-- Источник: OpenCorpora ({meta.get('source')}, ревизия {meta.get('source_revision')}), лицензия CC BY-SA 3.0;\n"
            f"-- сборка pymorphy3-dicts-ru {meta.get('version', '')}. Отфильтрованы мат, грубость, ошибки, сокращения.\n")
    with open(os.path.join(OUT, '10-lex-paradigms.sql'), 'w') as f:
        f.write(head + '\n')
        items = sorted(paradigms.items())
        f.write('REPLACE INTO rita_lex_paradigm (id, pos) VALUES\n')
        f.write(',\n'.join(f"({esc(k)}, {esc(v[0])})" for k, v in items) + ';\n\n')
        ends = [(k, g, e) for k, v in items for g, e in sorted(v[1].items())]
        for i in range(0, len(ends), 2000):
            f.write('REPLACE INTO rita_lex_ending (ending, paradigm, gram) VALUES\n')
            f.write(',\n'.join(f"({esc(e)}, {esc(k)}, {esc(g)})" for k, g, e in ends[i:i + 2000]) + ';\n')
    for file, rs in sorted(rows.items()):
        rs.sort(key=lambda r: (r[0], r[1], r[2]))
        with open(os.path.join(OUT, file + '.sql'), 'w') as f:
            f.write(head + '\n')
            for i in range(0, len(rs), 1000):
                f.write('REPLACE INTO rita_lex (stem_n, lemma, paradigm, stem, pos, gender, anim, aspect, trans, kind) VALUES\n')
                f.write(',\n'.join('(' + ', '.join('NULL' if v is None else (str(v) if isinstance(v, int) else esc(v)) for v in r) + ')'
                                   for r in rs[i:i + 1000]) + ';\n')
    print(dict(stats), 'paradigms', len(paradigms), {k: len(v) for k, v in rows.items()})


if __name__ == '__main__':
    main()
