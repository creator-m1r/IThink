#!/usr/bin/env python3
"""Рита исследует, как Алиса строит слова и держит суть (E-90). Мерило — данные самой Риты, ответы модели — объект наблюдения.

  tokens  — совпадают ли границы токенов Алисы с границей основы и окончания из словаря Риты;
  ending  — выбирает ли она окончание по согласованию: вероятности следующего токена после основы;
  track   — держит ли предмет в цепочке передач: истина считается правилом, глубина растёт;
  essence — сохраняется ли род понятия при определении и пересказе (род — из базы Риты).
Итог — файл наблюдений во временной памяти Rita/var/hypotheses/alice-words.json; в базу ничего не пишется.
Запуск: python3 Rita/tools/alice-words.py <база.sqlite> --url=http://127.0.0.1:8082
"""
import argparse, json, os, random, re, sqlite3, urllib.request
from concurrent.futures import ThreadPoolExecutor

OUT = "Rita/var/hypotheses/alice-words.json"


def post(url, path, body):
    req = urllib.request.Request(url + path, json.dumps(body).encode(), {"Content-Type": "application/json"})
    return json.load(urllib.request.urlopen(req, timeout=300))


def chat(url, q, tokens=120, temp=0.1):
    return post(url, "/v1/chat/completions", {"messages": [{"role": "user", "content": q}], "temperature": temp, "max_tokens": tokens})["choices"][0]["message"].get("content") or ""


def pieces(url, text):
    r = post(url, "/tokenize", {"content": text, "with_pieces": True})["tokens"]
    return [p["piece"] if isinstance(p["piece"], str) else bytes(p["piece"]).decode("utf8", "replace") for p in r]


def tokens_part(url, db, rng):
    """Слова с известной основой: форма = основа + окончание из парадигм Риты."""
    forms = []
    q = """SELECT f.form, f.lemma FROM rita_form_index f WHERE length(f.form) > 5 AND f.form <> f.lemma"""
    try:
        forms = db.execute(q).fetchall()
    except sqlite3.Error:
        return {"ошибка": "нет таблицы форм"}
    rng.shuffle(forms)
    hit = whole = n = 0
    per = 0
    samples = []
    rand_hit = 0
    for form, lemma in forms[:600]:
        # Основа — общее начало формы и леммы; граница окончания — её конец.
        k = 0
        while k < min(len(form), len(lemma)) and form[k] == lemma[k]:
            k += 1
        if k < 3 or len(form) - k > 4 or k == len(form):
            continue
        ps = pieces(url, " " + form)
        ps = [p for p in ps if p.strip()] or ps
        cuts, pos = set(), 0
        for p in ps:
            pos += len(p.strip())
            cuts.add(pos)
        n += 1
        per += len(ps)
        whole += len(ps) == 1
        hit += k in cuts
        inner = len(form) - 1
        rand_hit += len(cuts - {len(form)}) / max(inner, 1)
        if len(samples) < 14:
            samples.append(f"{form}: " + "|".join(p.strip() for p in ps) + f" (основа до {k})")
    return {"слов": n, "токенов_на_слово": round(per / max(n, 1), 2), "целым_токеном": round(whole / max(n, 1), 3), "граница_окончания_совпала": round(hit / max(n, 1), 3),
            "случайный_разрез_дал_бы": round(rand_hit / max(n, 1), 3), "примеры": samples}


ADJ = ["красн", "нов", "стар", "бел", "чёрн", "тёпл", "кругл", "прям", "быстр", "тяжёл"]
FRAMES = [("Я вижу {a}", "ую", "машину", "вин. ж."), ("Это {a}", "ая", "машина", "им. ж."), ("Рядом с {a}", "ой", "машиной", "твор. ж."),
          ("Я вижу {a}", "ый", "дом", "вин. м."), ("Это {a}", "ое", "окно", "им. ср."), ("Я думаю о {a}", "ом", "доме", "предл. м."), ("Нет {a}", "ого", "дома", "род. м.")]
ALL = ["ая", "ую", "ой", "ый", "ое", "ого", "ому", "ом", "ые", "ых", "ым", "ыми"]


def ending_part(url):
    """Окончание предсказывается ДО существительного, поэтому контекст задаёт только падеж: смотрим распределение и потом проверяем с существительным в начале."""
    ok = tot = 0
    rows = []
    for tpl, want, noun, tag in FRAMES:
        for a in ADJ:
            # Существительное стоит раньше: «Машину я вижу красн…» — согласование с уже названным словом.
            prompt = f"{noun.capitalize()} {tpl.format(a=a).lower()}"
            r = post(url, "/completion", {"prompt": prompt, "n_predict": 1, "temperature": 0, "n_probs": 30})
            cand = r["completion_probabilities"][0]
            cand = cand.get("top_logprobs") or cand.get("probs") or []
            first = {}
            for c in cand:
                t = (c.get("token") or c.get("tok_str") or "")
                first[t] = c.get("logprob", c.get("prob", 0))
            best = next((t for t in first if t.strip() and t.strip() in ALL or any(e.startswith(t.strip()) for e in ALL if t.strip())), None)
            tot += 1
            good = best is not None and want.startswith(best.strip())
            ok += good
            rows.append((tag, good))
    per = {}
    for tag, g in rows:
        per.setdefault(tag, [0, 0])
        per[tag][0] += g
        per[tag][1] += 1
    return {"проб": tot, "верное_окончание": round(ok / max(tot, 1), 3), "по_падежам": {k: f"{v[0]}/{v[1]}" for k, v in per.items()}}


NAMES = ["Маша", "Ваня", "Оля", "Петя", "Даша", "Коля", "Нина", "Гриша"]
THINGS = ["книгу", "ключ", "мяч", "письмо"]


def track_part(url, rng):
    """Цепочка передач: истина считается заранее, ответ сверяется с именем владельца."""
    res = {}
    jobs = []
    for depth in (1, 2, 3, 5, 8):
        for _ in range(24):
            ppl = rng.sample(NAMES, min(len(NAMES), depth + 1))
            while len(ppl) < depth + 1:
                ppl.append(rng.choice([p for p in NAMES if p != ppl[-1]]))
            th = rng.choice(THINGS)
            text = f"{ppl[0]} держит {th}. "
            for a, b in zip(ppl, ppl[1:]):
                text += f"{a} отдаёт её {dat(b)}. " if th in ("книгу",) else f"{a} отдаёт его {dat(b)}. "
            jobs.append((depth, text + f"Кто держит {th} в конце? Ответь одним именем.", ppl[-1]))

    def run(j):
        return j[0], stem(j[2]) in chat(url, j[1], 12).lower()
    with ThreadPoolExecutor(4) as ex:
        for d, ok in ex.map(run, jobs):
            res.setdefault(d, [0, 0])
            res[d][0] += ok
            res[d][1] += 1
    return {str(d): round(v[0] / v[1], 3) for d, v in res.items()}


def dat(n):
    return {"Маша": "Маше", "Ваня": "Ване", "Оля": "Оле", "Петя": "Пете", "Даша": "Даше", "Коля": "Коле", "Нина": "Нине", "Гриша": "Грише"}[n]


def stem(n):
    return n.lower()[:-1]


def essence_part(url, db, rng):
    """Суть — род понятия. Определение и пересказ: упомянут ли род Риты (или его род) и не потерялся ли при пересказе."""
    name, isa = {}, {}
    for c, note in db.execute("SELECT concept, note_ru FROM rita_essence WHERE kind='essential' AND n=1"):
        if " — " in note:
            name[c] = note.split(" — ")[0].strip()
    for c, h in db.execute("SELECT id, head FROM rita_concept"):
        name.setdefault(c, h)
    for s, o in db.execute("SELECT subj, obj FROM rita_relation WHERE rel='is_a'"):
        isa.setdefault(s, []).append(o)
    skip = {"obj:thing", "obj:notion", "obj:artifact", "obj:concept", "obj:object", "obj:entity"}
    cs = [c for c in isa if c.startswith("obj:") and c in name and " " not in name[c] and any(o not in skip for o in isa[c])]
    rng.shuffle(cs)

    def st(w):
        return w.lower().replace("ё", "е")[:5]

    def job(c):
        gen_names = {st(name[o]) for o in isa[c] if o in name and o not in skip}
        d = chat(url, f"Дай определение одним предложением: что такое «{name[c]}»?", 70)
        p = chat(url, f"Перескажи другими словами, для ребёнка, одним предложением, не называя слово «{name[c]}»: {d}", 70)
        low1 = d.lower().replace("ё", "е")
        low2 = p.lower().replace("ё", "е")
        return c, any(g in low1 for g in gen_names), any(g in low2 for g in gen_names), st(name[c]) in low2, d, p
    with ThreadPoolExecutor(4) as ex:
        r = list(ex.map(job, cs[:60]))
    n = len(r)
    kept = [x for x in r if x[1]]
    return {"понятий": n, "род_в_определении": round(len(kept) / n, 3), "род_сохранён_в_пересказе": round(sum(x[2] for x in kept) / max(len(kept), 1), 3),
            "назвала_запретное_слово": round(sum(x[3] for x in r) / n, 3), "примеры": [(name[x[0]], x[4][:110], x[5][:110]) for x in r[:5]]}


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("kb")
    ap.add_argument("--url", default="http://127.0.0.1:8082")
    a = ap.parse_args()
    db = sqlite3.connect(a.kb)
    rng = random.Random(90)
    res = {"tokens": tokens_part(a.url, db, rng), "ending": ending_part(a.url), "track": track_part(a.url, rng), "essence": essence_part(a.url, db, rng)}
    os.makedirs(os.path.dirname(OUT), exist_ok=True)
    json.dump(res, open(OUT, "w"), ensure_ascii=False, indent=1)
    print(json.dumps(res, ensure_ascii=False, indent=1))


if __name__ == "__main__":
    main()
