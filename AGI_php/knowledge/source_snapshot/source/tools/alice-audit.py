#!/usr/bin/env python3
"""Алиса читает мышление Риты и даёт советы (E-91). Только чтение: у модели нет инструментов и доступа к файлам.

Скрипт сам берёт фрагменты файлов и передаёт их текстом; модель возвращает JSON, он пишется во временную память
Rita/var/hypotheses/alice-audit.jsonl (П-246). Код и база не меняются. Каждое замечание обязано нести дословную цитату:
цитата ищется в фрагменте, не нашлась — замечание помечается как выдуманное. Советы затем сверяет руководитель.
Запуск: python3 Rita/tools/alice-audit.py --url=http://127.0.0.1:8082
"""
import argparse, json, os, re, time, urllib.request
from concurrent.futures import ThreadPoolExecutor

OUT = "Rita/var/hypotheses/alice-audit.jsonl"
SIZE = 9000
FILES = ["Rita/brain/core/think/cycle/RitaThinkEntry.php", "Rita/brain/core/think/reasoning/RitaThinkMind.php", "Rita/brain/language/understanding/RitaComprehend.php",
         "Rita/brain/reasoning/RitaDeduce.php", "Rita/brain/competences/math/formal/RitaConjecture.php", "Rita/brain/competences/math/formal/RitaFormal.php",
         "Rita/brain/competences/chemistry/RitaChem.php", "Rita/brain/competences/physics/RitaPhysFrame.php", "Rita/docs/07-THINKING.md", "Rita/docs/42-DIRECTION.md"]
ASK = """Ты проводишь аудит мышления Риты, программы на PHP: у неё точные правила и данные вместо нейросети. Код менять нельзя, ты только советуешь.
Ниже фрагмент файла {f}. Найди в нём до трёх настоящих проблем: логическая ошибка, пропущенный случай, неверное допущение, слабое место рассуждения.
Не пиши общих советов вроде «добавить комментарии», «улучшить читаемость», «использовать нейросети». Если проблем нет, верни [].
Ответь только JSON-списком: [{{"цитата":"дословная строка из фрагмента","проблема":"что не так и при каком входе","совет":"что изменить"}}]

Фрагмент:
{c}"""


def ask(url, q):
    b = {"messages": [{"role": "user", "content": q}], "temperature": 0.2, "max_tokens": 700}
    r = urllib.request.Request(url + "/v1/chat/completions", json.dumps(b).encode(), {"Content-Type": "application/json"})
    return json.load(urllib.request.urlopen(r, timeout=600))["choices"][0]["message"].get("content") or ""


def items(t):
    m = re.search(r"\[.*\]", t, re.S)
    try:
        v = json.loads(m.group(0)) if m else []
    except ValueError:
        v = []
        for x in re.findall(r"\{[^{}]*\}", t):
            try:
                v.append(json.loads(x))
            except ValueError:
                pass
    return [x for x in v if isinstance(x, dict)]


def chunks(path):
    lines = open(path, encoding="utf8").read().split("\n")
    cur, size, start = [], 0, 1
    for i, l in enumerate(lines, 1):
        if size + len(l) > SIZE and cur:
            yield start, "\n".join(cur)
            cur, size, start = [], 0, i
        cur.append(l[:400])
        size += min(len(l), 400) + 1
    if cur:
        yield start, "\n".join(cur)


def squeeze(s):
    return re.sub(r"\s+", "", str(s))


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--url", default="http://127.0.0.1:8082")
    a = ap.parse_args()
    jobs = [(f, s, c) for f in FILES for s, c in chunks(f)]
    t0 = time.time()

    def run(j):
        f, s, c = j
        return f, s, c, items(ask(a.url, ASK.format(f=f, c=c)))
    rec = []
    with ThreadPoolExecutor(2) as ex:
        for f, s, c, its in ex.map(run, jobs):
            for x in its:
                q = squeeze(x.get("цитата", ""))
                real = len(q) >= 12 and q in squeeze(c)
                rec.append({"автор": "alice", "статус": "черновик", "файл": f, "строка_фрагмента": s, "цитата_найдена": real, **x})
    os.makedirs(os.path.dirname(OUT), exist_ok=True)
    with open(OUT, "w") as o:
        for r in rec:
            o.write(json.dumps(r, ensure_ascii=False) + "\n")
    print(json.dumps({"фрагментов": len(jobs), "замечаний": len(rec), "цитата_найдена": sum(r["цитата_найдена"] for r in rec), "секунд": round(time.time() - t0)}, ensure_ascii=False))


if __name__ == "__main__":
    main()
