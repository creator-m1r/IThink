#!/usr/bin/env python3
"""Испытание П-248: снижает ли перекрёстная сверка долю ложных кандидатов из LLM (E-88).

Способы сверки (каждый даёт для кандидата «за», «против» или «молчит»):
  yes    — модель отвечает, верно ли утверждение;
  flip   — то же с обратным вопросом («ложно ли»): ответы должны быть согласованы;
  other  — тот же вопрос другой модели;
  think  — тот же вопрос с рассуждением модели;
  kind   — вид понятия (вещь, вещество, существо, занятие, отвлечённое): связи «части» и «материал» только у вещественных;
  text   — объект встречается в собственных текстах Риты о понятии (суть, факты).
Правила подбираются на seed 86, итог считается на seed 87. В базу ничего не пишется.
Запуск: python3 Rita/tools/llm-verify.py <база.sqlite> --out=<папка> [--think]
"""
import argparse, json, os, re, sqlite3, sys, urllib.request
from concurrent.futures import ThreadPoolExecutor

D = "Rita/docs/experiments-llm/"
SAY = {"is_a": "«{s}» — это разновидность понятия «{o}»", "has_part": "у понятия «{s}» есть составная часть «{o}»",
       "made_of": "«{s}» буквально сделано из материала «{o}»", "used_for": "«{s}» служит для цели «{o}»"}
KIND = ("Понятие: «{s}». К какому виду оно относится? Ответь одной буквой:\nA) предмет, устройство или сооружение\n"
        "B) вещество или материал\nC) живое существо или его часть\nD) занятие, действие или процесс\n"
        "E) отвлечённое понятие, документ, явление или произведение")


def stem(t):
    return [w[:5] for w in re.findall(r"[а-я]+", t.lower().replace("ё", "е")) if len(w) > 2]


def ask(url, prompt, think=False, tokens=10):
    body = {"messages": [{"role": "user", "content": prompt}], "temperature": 0.1,
            "max_tokens": 2500 if think else tokens, "chat_template_kwargs": {"enable_thinking": think}}
    req = urllib.request.Request(url + "/v1/chat/completions", json.dumps(body).encode(), {"Content-Type": "application/json"})
    return (json.load(urllib.request.urlopen(req, timeout=600))["choices"][0]["message"].get("content") or "").strip()


def yn(text):
    m = re.search(r"\b(да|нет|yes|no)\b", text.lower())
    return None if not m else m.group(1) in ("да", "yes")


def verify(c, a, texts):
    claim = SAY[c["rel"]].format(s=c["имя"], o=c["текст"])
    q = f"Утверждение: {claim}. Это верно? Ответь одним словом: да или нет."
    f = f"Утверждение: {claim}. Это ошибка или бессмыслица? Ответь одним словом: да или нет."
    r = {"yes": yn(ask(a.qwen, q)), "flip": yn(ask(a.qwen, f)), "other": yn(ask(a.lfm, q))}
    k = re.match(r"\W*([A-E])", ask(a.qwen, KIND.format(s=c["имя"])).upper())
    r["kind"] = k.group(1) if k else None
    body = " ".join(texts.get(c["subj"], []))
    r["text"] = bool(stem(c["текст"])) and all(w in body.lower().replace("ё", "е") for w in stem(c["текст"]))
    r["think"] = yn(ask(a.qwen, q, think=True)) if a.think else None
    return r


RULES = {
    "без сверки": lambda r, c: True,
    "yes": lambda r, c: r["yes"] is True,
    "yes+flip": lambda r, c: r["yes"] is True and r["flip"] is False,
    "other": lambda r, c: r["other"] is True,
    "yes+other": lambda r, c: r["yes"] is True and r["other"] is True,
    "kind": lambda r, c: not (c["rel"] in ("has_part", "made_of") and r["kind"] in ("D", "E")),
    "think": lambda r, c: r["think"] is True,
    "kind+think": lambda r, c: r["think"] is True and RULES["kind"](r, c),
    "kind+yes+flip": lambda r, c: RULES["kind"](r, c) and RULES["yes+flip"](r, c),
    "text": lambda r, c: r["text"],
}


def score(rows):
    out = {}
    for name, rule in RULES.items():
        kept = [x for x in rows if rule(x["r"], x)]
        bad = sum(x["ложь"] for x in kept)
        total_bad = sum(x["ложь"] for x in rows)
        out[name] = {"осталось": len(kept), "ложных": bad, "доля_ложных": round(bad / max(len(kept), 1), 3),
                     "поймано_лжи": round(1 - bad / max(total_bad, 1), 3),
                     "потеряно_не_ложных": sum(not x["ложь"] for x in rows) - (len(kept) - bad)}
    return out


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("kb")
    ap.add_argument("--qwen", default="http://127.0.0.1:8081")
    ap.add_argument("--lfm", default="http://127.0.0.1:8080")
    ap.add_argument("--think", action="store_true")
    ap.add_argument("--out", required=True)
    a = ap.parse_args()
    os.makedirs(a.out, exist_ok=True)
    db = sqlite3.connect(a.kb)
    texts = {}
    for c, t in db.execute("SELECT concept, note_ru FROM rita_essence"):
        texts.setdefault(c, []).append(t)
    labels = json.load(open(D + "labels-e86.json"))
    res = {}
    for seed in ("86", "87"):
        false = {tuple(x) for x in labels[seed]}
        rows = [json.loads(l) for l in open(D + f"qwen-candidates-seed{seed}.jsonl")]
        for x in rows:
            x["ложь"] = (x["имя"], x["rel"], x["текст"]) in false
        with ThreadPoolExecutor(4) as ex:
            for x, r in zip(rows, ex.map(lambda c: verify(c, a, texts), rows)):
                x["r"] = r
        found = sum(x["ложь"] for x in rows)
        assert found == len(false), (seed, found, len(false))
        with open(os.path.join(a.out, f"verify-{seed}.jsonl"), "w") as f:
            for x in rows:
                f.write(json.dumps(x, ensure_ascii=False) + "\n")
        res[seed] = score(rows)
    json.dump(res, open(os.path.join(a.out, "result.json"), "w"), ensure_ascii=False, indent=1)
    for seed, s in res.items():
        print("seed", seed)
        for k, v in s.items():
            print(f"  {k:16} {v}")


if __name__ == "__main__":
    sys.exit(main())
