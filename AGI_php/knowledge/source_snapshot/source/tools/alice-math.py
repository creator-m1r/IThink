#!/usr/bin/env python3
"""Алиса выдвигает математические гипотезы, точный аппарат их проверяет (Rita/docs/73-MATH-FORMAL.md, E-89).

Круг: Алиса пишет гипотезу строгим JSON → Rita/tools/conjecture.php: доказано, опровергнуто или открыто →
опровергнутое с контрпримером возвращается Алисе на исправление. Алиса только предлагает: её согласие ничего не решает.
Всё складывается во временную память — файл Rita/var/hypotheses/alice-math.jsonl (П-246): в постоянную базу здесь ничего
не пишется, перенос делает супервизор. Запуск: python3 Rita/tools/alice-math.py --url=http://127.0.0.1:8082 --rounds=8
"""
import argparse, json, os, re, subprocess, time, urllib.request
from concurrent.futures import ThreadPoolExecutor

MEMORY = "Rita/var/hypotheses/alice-math.jsonl"
SCHEMA = """Ответь только JSON-списком, без пояснений. Формулы — ASCII: + - * / ^ и скобки, переменные одной латинской буквой. Виды:
{"kind":"identity","lhs":"(a+b)^2","rhs":"a^2+2*a*b+b^2"}
{"kind":"sum","term":"2*k-1","var":"k","upper":"n","closed":"n^2","from":1}
{"kind":"forall","vars":["n"],"expr":"n^3-n","pred":"div:6","domain":"nat"}  (pred: prime, even, odd, div:K, pos, nonneg; domain: nat или int)
{"kind":"ineq","lhs":"a^2+b^2","op":">=","rhs":"2*a*b","domain":"real"}"""
TOPICS = ["алгебраические тождества с квадратами и кубами", "суммы степеней первых n чисел", "делимость значений многочленов",
          "формулы, дающие простые числа", "неравенства о средних", "суммы нечётных и чётных чисел", "тригонометрические тождества",
          "чётность выражений с n", "геометрические прогрессии и суммы", "разности квадратов и кубов", "произведения соседних чисел",
          "суммы вида k*(k+1)"]


def ask(url, prompt, temp=0.8, tokens=700):
    body = {"messages": [{"role": "user", "content": prompt}], "temperature": temp, "top_p": 0.95, "max_tokens": tokens}
    req = urllib.request.Request(url + "/v1/chat/completions", json.dumps(body).encode(), {"Content-Type": "application/json"})
    return json.load(urllib.request.urlopen(req, timeout=300))["choices"][0]["message"].get("content") or ""


def claims(text):
    m = re.search(r"\[.*\]", text, re.S)
    try:
        v = json.loads(m.group(0)) if m else []
    except ValueError:
        v = re.findall(r"\{[^{}]*\}", text)
        out = []
        for x in v:
            try:
                out.append(json.loads(x))
            except ValueError:
                pass
        v = out
    return [c for c in v if isinstance(c, dict) and c.get("kind")]


def verify(items):
    inp = "".join(json.dumps(c, ensure_ascii=False) + "\n" for c in items)
    out = subprocess.run(["php", "Rita/tools/conjecture.php"], input=inp, capture_output=True, text=True, timeout=300).stdout
    return [json.loads(l) for l in out.splitlines()]


def key(c):
    return json.dumps({k: c.get(k) for k in ("kind", "lhs", "rhs", "term", "closed", "expr", "pred", "op")}, sort_keys=True, ensure_ascii=False).replace(" ", "")


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--url", default="http://127.0.0.1:8082")
    ap.add_argument("--rounds", type=int, default=8)
    ap.add_argument("--per", type=int, default=6)
    a = ap.parse_args()
    os.makedirs(os.path.dirname(MEMORY), exist_ok=True)
    seen, rec, t0 = set(), [], time.time()

    def take(items, source, parent=None):
        fresh = []
        for c in items:
            k = key(c)
            if k not in seen:
                seen.add(k)
                fresh.append(c)
        for c, v in zip(fresh, verify(fresh)):
            rec.append({"автор": "alice", "источник": source, "родитель": parent, "статус": "черновик", "гипотеза": c, "итог": v["verdict"],
                        "способ": v["method"], "контрпример": v["counter"], "время": time.strftime("%Y-%m-%d %H:%M:%S")})

    prompts = [(t, f"Ты математик. Придумай {a.per} разных гипотез на тему «{t}». Часть может оказаться неверной, это нормально: "
                   f"важны смелые и нетривиальные гипотезы.\n{SCHEMA}") for r in range(a.rounds) for t in [TOPICS[r % len(TOPICS)]]]
    with ThreadPoolExecutor(4) as ex:
        for (t, _), out in zip(prompts, ex.map(lambda p: ask(a.url, p[1]), prompts)):
            take(claims(out), "тема: " + t)
    # Круг опровержений: контрпример возвращается Алисе, исправленная гипотеза проверяется заново.
    bad = [r for r in rec if r["итог"] == "refuted" and r["контрпример"]]

    def fix(r):
        return r, ask(a.url, f"Гипотеза {json.dumps(r['гипотеза'], ensure_ascii=False)} опровергнута: {json.dumps(r['контрпример'], ensure_ascii=False)}. "
                             f"Исправь её: сформулируй верное близкое утверждение (другое условие, другая формула, другая область). "
                             f"Верни список из одного элемента.\n{SCHEMA}", temp=0.4, tokens=300)
    with ThreadPoolExecutor(4) as ex:
        for r, out in ex.map(fix, bad):
            take(claims(out), "исправление", parent=r["гипотеза"])
    # Её собственное мнение о каждой гипотезе: сравнивается с аппаратом, ничего не решает.
    def belief(r):
        out = ask(a.url, f"Гипотеза: {json.dumps(r['гипотеза'], ensure_ascii=False)}. Она верна? Ответь одним словом: да или нет.", temp=0.0, tokens=6).lower()
        return r, ("да" in out) if ("да" in out or "нет" in out) else None
    with ThreadPoolExecutor(4) as ex:
        for r, b in ex.map(belief, rec):
            r["мнение_алисы"] = b
    with open(MEMORY, "a") as f:
        for r in rec:
            f.write(json.dumps(r, ensure_ascii=False) + "\n")
    first = [r for r in rec if r["источник"] != "исправление"]
    second = [r for r in rec if r["источник"] == "исправление"]
    cnt = lambda rows: {k: sum(r["итог"] == k for r in rows) for k in ("proved", "refuted", "open")}
    meth = {}
    for r in rec:
        meth[r["итог"] + ":" + r["способ"]] = meth.get(r["итог"] + ":" + r["способ"], 0) + 1
    agree = {k: {"да": sum(r["итог"] == k and r["мнение_алисы"] is True for r in rec), "нет": sum(r["итог"] == k and r["мнение_алисы"] is False for r in rec)} for k in ("proved", "refuted")}
    print(json.dumps({"мнение_алисы": agree, "гипотез": len(first), "итоги": cnt(first), "опровергнуто_отправлено": len(bad), "исправлений": len(second), "итоги_исправлений": cnt(second),
                      "способы": meth, "секунд": round(time.time() - t0)}, ensure_ascii=False, indent=1))


if __name__ == "__main__":
    main()
