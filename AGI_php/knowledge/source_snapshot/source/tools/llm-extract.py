#!/usr/bin/env python3
"""Испытание П-245: можно ли брать знания из малой LLM через структуру Риты (E-86).

Модель здесь — только внешний источник на этапе подготовки данных, как Luna: в работу Риты не встраивается,
в базу ничего не пишет. Итог — файл кандидатов на разбор (карантин), а не строки картины мира.

Части опыта (мерило — база Риты, см. Rita/docs/EXPERIMENTS.md, E-86):
  know    — знает ли: выбор из двух (верный объект связи против подменённого), оба порядка ответов;
            факт «удержан», только если выбран верно в обоих порядках (случайное угадывание — 25 %).
  extract — открытое извлечение JSON по понятию в три формулировки; фильтры: устойчивость (не меньше 2 из 3)
            и структура (цикл рода, запрет disjoint). Сравнение точности до и после фильтров.

Запуск:  python3 Rita/tools/llm-extract.py <база.sqlite> --url=http://127.0.0.1:8080 --part=dev --n=100 --out=<папка>
         --mock — вместо модели случайный оракул, проверка самого стенда (итоги не считать опытом).
Часть dev — подбор запросов; test — отложенная, один прогон на окончательных запросах.
"""
import argparse, hashlib, json, os, random, re, sqlite3, sys, time, urllib.request

RELS = {
    "is_a": ("род", "К какому более общему понятию относится «{s}»?"),
    "has_part": ("части", "Какая часть есть у понятия «{s}»?"),
    "made_of": ("материал", "Из какого материала или вещества сделано «{s}»?"),
    "used_for": ("назначение", "Для чего служит «{s}»?"),
}
EXTRACT = [
    "Понятие: «{s}». Заполни JSON с короткими существительными или глаголами, без пояснений. Чего не знаешь — оставь пустым.\n"
    '{{"род":"", "части":[], "материал":[], "назначение":[]}}',
    "Опиши «{s}» структурно. Ответь только JSON. род — ближайшее более общее понятие; части — из каких частей состоит; "
    "материал — из какого вещества; назначение — для чего служит. Не выдумывай: если не уверен, оставь пусто.\n"
    '{{"род":"", "части":[], "материал":[], "назначение":[]}}',
    "Что такое «{s}»? Вместо текста верни только JSON с полями род (строка), части, материал, назначение (списки слов).",
]
KEY2REL = {"род": "is_a", "части": "has_part", "материал": "made_of", "назначение": "used_for"}


def letter(text):
    """Буква ответа: модель пишет и латиницей, и кириллицей; ответ без буквы — None, это не ошибка знания."""
    m = re.match(r"\W*([ABАВ])(?![а-яa-z])", text.strip(), re.I)
    return {"А": "A", "В": "B"}.get(m.group(1).upper(), m.group(1).upper()) if m else None


def norm(t):
    """Грубая основа для сверки: нижний регистр, ё→е, по 5 букв от каждого слова длиннее двух букв."""
    words = re.findall(r"[а-яa-z0-9-]+", str(t).lower().replace("ё", "е"))
    return " ".join(w[:5] for w in words if len(w) > 2)


class Kb:
    def __init__(self, path):
        db = sqlite3.connect(path)
        self.name = {}
        for cid, head in db.execute("SELECT id, head FROM rita_concept"):
            self.name[cid] = head
        for cid, note in db.execute("SELECT concept, note_ru FROM rita_essence WHERE kind='essential' AND n=1"):
            if " — " in note:
                self.name[cid] = note.split(" — ")[0].strip()
        self.rel = {}
        self.disjoint = set()
        for s, r, o in db.execute("SELECT subj, rel, obj FROM rita_relation"):
            self.rel.setdefault((s, r), set()).add(o)
            if r == "disjoint":
                self.disjoint |= {(s, o), (o, s)}
        self.by_norm = {}
        for cid, n in self.name.items():
            self.by_norm.setdefault(norm(n), set()).add(cid)

    def learn_domains(self, min_members=50, max_share=0.02):
        """Запрет из самой базы: у большого рода связь почти не встречается — значит, этому роду она не свойственна.
        Правило выводится из данных, списков «кому что нельзя» нет. Итог: связь → роды, где она запрещена."""
        members, having = {}, {}
        for c in self.name:
            if (c, "is_a") not in self.rel:
                continue
            for g in self.genera(c):
                members[g] = members.get(g, 0) + 1
                for r in KEY2REL.values():
                    if self.rel.get((c, r)):
                        having[(g, r)] = having.get((g, r), 0) + 1
        self.forbid = {r: {g for g, n in members.items()
                           if n >= min_members and having.get((g, r), 0) / n < max_share}
                       for r in KEY2REL.values()}

    def domain_cost(self):
        """Цена запрета: какая доля верных связей самой базы была бы отброшена."""
        out = {}
        for r, ban in self.forbid.items():
            pairs = [(c, o) for (c, rr), os in self.rel.items() if rr == r for o in os]
            hit = sum(1 for c, _ in pairs if self.genera(c) & ban)
            out[r] = {"родов_под_запретом": len(ban), "связей": len(pairs), "отброшено_верных": hit,
                      "доля": round(hit / max(len(pairs), 1), 4)}
        return out

    def genera(self, c, seen=None):
        seen = seen if seen is not None else set()
        for p in self.rel.get((c, "is_a"), ()):
            if p not in seen:
                seen.add(p)
                self.genera(p, seen)
        return seen

    def concepts(self, part):
        """Понятия-предметы с именем; часть определяется хешем адреса, поэтому постоянна между запусками."""
        out = []
        for c in self.name:
            if not c.startswith("obj:") or (c, "is_a") not in self.rel:
                continue
            h = int(hashlib.sha1(c.encode()).hexdigest(), 16) % 2
            if (part == "dev") == (h == 0):
                out.append(c)
        return sorted(out)

    def wrong_object(self, s, r, rng, pool):
        """Подмена: объект той же связи, которого нет у понятия ни прямо, ни через роды."""
        own = set(self.rel.get((s, r), ())) | self.genera(s)
        for g in self.genera(s):
            own |= self.rel.get((g, r), set())
        for _ in range(50):
            o = rng.choice(pool)
            if o not in own and o != s and self.name[o] != self.name[s]:
                return o
        return None


class Model:
    def __init__(self, url, mock, kb, think=False):
        self.url, self.mock, self.kb, self.calls, self.secs = url, mock, kb, 0, 0.0
        self.think, self.empty = think, 0
        self.rng = random.Random(1)

    def ask(self, prompt, tokens=200):
        self.calls += 1
        t = time.time()
        if self.mock:
            out = self._oracle(prompt)
        else:
            body = {"messages": [{"role": "user", "content": prompt}], "temperature": 0.1, "top_k": 50,
                    "repeat_penalty": 1.1, "max_tokens": tokens + (1500 if self.think else 0),
                    "chat_template_kwargs": {"enable_thinking": self.think}}
            req = urllib.request.Request(self.url + "/v1/chat/completions", json.dumps(body).encode(),
                                         {"Content-Type": "application/json"})
            out = json.load(urllib.request.urlopen(req, timeout=120))["choices"][0]["message"]["content"] or ""
            self.empty += not out.strip()  # пустой ответ — сбой стенда, а не незнание модели
        self.secs += time.time() - t
        return out

    def _oracle(self, prompt):
        """Случайный оракул для проверки стенда: выбор наугад (удержание ≈ 25 %), в извлечении — постоянный ответ."""
        if "Ответь одной буквой" in prompt:
            return self.rng.choice("AB")
        return json.dumps({"род": "предмет", "части": ["деталь"], "материал": [], "назначение": []}, ensure_ascii=False)


def part_know(kb, m, cs, n, rng, log):
    res = {}
    for r, (_, q) in RELS.items():
        pool = sorted({o for c in kb.name for o in kb.rel.get((c, r), ()) if o in kb.name})
        items = [c for c in cs if kb.rel.get((c, r))]
        rng.shuffle(items)
        held = tot = first = silent = 0
        picks = {"A": 0, "B": 0}
        for s in items[:n]:
            good = rng.choice(sorted(o for o in kb.rel[(s, r)] if o in kb.name) or [None])
            bad = kb.wrong_object(s, r, rng, pool)
            if not good or not bad:
                continue
            ok = []
            for a, b, right in ((good, bad, "A"), (bad, good, "B")):
                p = f"{q.format(s=kb.name[s])}\nA) {kb.name[a]}\nB) {kb.name[b]}\nОтветь одной буквой: A или B."
                raw = m.ask(p, 8)
                ans = letter(raw)
                silent += ans is None
                if ans:
                    picks[ans] += 1
                ok.append(ans == right)
            tot += 1
            first += ok[0]
            held += all(ok)
            log.write(json.dumps({"part": "know", "rel": r, "s": s, "good": good, "bad": bad, "ok": ok},
                                 ensure_ascii=False) + "\n")
        res[r] = {"пар": tot, "верно_в_первом_порядке": round(first / max(tot, 1), 3),
                  "удержано_в_обоих": round(held / max(tot, 1), 3),
                  "без_буквы": silent, "выбор_A_B": picks}
    return res


def parse(text):
    m = re.search(r"\{.*\}", text, re.S)
    try:
        d = json.loads(m.group(0)) if m else None
    except ValueError:
        d = None
    if not isinstance(d, dict):
        return None
    out = set()
    for k, r in KEY2REL.items():
        v = d.get(k) or []
        for x in ([v] if isinstance(v, str) else v if isinstance(v, list) else []):
            if isinstance(x, str) and norm(x):
                out.add((r, x.strip().lower()))
    return out


def classify(kb, s, r, text):
    """Куда попадает утверждение: gold — есть в базе (прямо или через роды); new — понятие известно, связи нет;
    bad — нарушает структуру; unknown — такого понятия в базе нет."""
    own = set(norm(kb.name[s]).split())
    words = set(norm(text).split())
    if words and words <= own:
        # Правило E-86: понятие не бывает частью, материалом или назначением самого себя; род из собственного имени
        # («реакция» у фотохимической реакции) верен, но нового не даёт.
        return ("trivial" if r == "is_a" else "self"), None
    ids = kb.by_norm.get(norm(text), set())
    gen = kb.genera(s)
    if r == "is_a" and not ids and re.fullmatch(r"\S+(ой|ий|ый|ая|яя|ое|ее)", text.strip()):
        return "form", None  # род — существительное; прилагательное здесь — помета словаря («мужской»)
    if gen & kb.forbid.get(r, set()) and not ids & set(kb.rel.get((s, r), ())):
        return "domain", None
    if not ids:
        return "unknown", None
    gold = set(kb.rel.get((s, r), ()))
    if r == "is_a":
        gold |= gen
    else:
        for g in gen:
            gold |= kb.rel.get((g, r), set())
    if ids & gold:
        return "gold", sorted(ids & gold)[0]
    o = sorted(ids)[0]
    if r == "is_a":
        up = kb.genera(o)
        if s in up or o == s:
            return "bad", o
        if any((a, b) in kb.disjoint for a in gen | {s} for b in up | {o}):
            return "bad", o
    return "new", o


def part_extract(kb, m, cs, n, rng, log):
    cs = list(cs)
    rng.shuffle(cs)
    broken = 0
    raw = {"gold": 0, "new": 0, "bad": 0, "unknown": 0, "self": 0, "trivial": 0, "domain": 0, "form": 0}
    kept = dict(raw)
    cand = []
    for s in cs[:n]:
        votes = {}
        for tpl in EXTRACT:
            got = parse(m.ask(tpl.format(s=kb.name[s]), 300))
            if got is None:
                broken += 1
                continue
            for r, t in got:
                votes.setdefault((r, norm(t)), []).append(t)
        for (r, _), texts in votes.items():
            kind, o = classify(kb, s, r, texts[0])
            raw[kind] += 1
            if len(texts) >= 2:
                kept[kind] += 1
                if kind in ("new", "unknown"):
                    cand.append({"subj": s, "имя": kb.name[s], "rel": r, "текст": texts[0], "obj": o, "вид": kind})
            log.write(json.dumps({"part": "extract", "s": s, "rel": r, "t": texts, "kind": kind, "o": o},
                                 ensure_ascii=False) + "\n")
    share = lambda d: round(d["gold"] / max(sum(d.values()), 1), 3)
    return {"понятий": min(n, len(cs)), "разбор_не_удался": broken, "все": raw, "доля_в_базе_все": share(raw),
            "устойчивые": kept, "доля_в_базе_устойчивые": share(kept)}, cand


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("kb")
    ap.add_argument("--url", default="http://127.0.0.1:8080")
    ap.add_argument("--part", choices=["dev", "test"], default="dev")
    ap.add_argument("--n", type=int, default=100)
    ap.add_argument("--out", required=True)
    ap.add_argument("--mock", action="store_true")
    ap.add_argument("--seed", type=int, default=86)
    ap.add_argument("--only-extract", action="store_true")
    ap.add_argument("--think", action="store_true", help="с рассуждением модели; запас токенов больше")
    a = ap.parse_args()
    os.makedirs(a.out, exist_ok=True)
    kb = Kb(a.kb)
    kb.learn_domains()
    rng = random.Random(a.seed)
    cs = kb.concepts(a.part)
    m = Model(a.url, a.mock, kb, a.think)
    with open(os.path.join(a.out, f"log-{a.part}-{a.seed}.jsonl"), "w") as log:
        know = {} if a.only_extract else part_know(kb, m, cs, a.n, rng, log)
        ext, cand = part_extract(kb, m, cs, a.n, rng, log)
    with open(os.path.join(a.out, f"candidates-{a.part}-{a.seed}.jsonl"), "w") as f:
        for c in cand:
            f.write(json.dumps(c, ensure_ascii=False) + "\n")
    res = {"часть": a.part, "понятий_в_части": len(cs), "цена_запрета": kb.domain_cost(), "знание": know, "извлечение": ext,
           "вызовов": m.calls, "пустых_ответов": m.empty, "рассуждение": a.think, "секунд": round(m.secs, 1), "оракул": a.mock}
    with open(os.path.join(a.out, f"result-{a.part}-{a.seed}.json"), "w") as f:
        json.dump(res, f, ensure_ascii=False, indent=1)
    print(json.dumps(res, ensure_ascii=False, indent=1))


if __name__ == "__main__":
    sys.exit(main())
