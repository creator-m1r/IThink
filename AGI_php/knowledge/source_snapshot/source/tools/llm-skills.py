#!/usr/bin/env python3
"""Испытание П-247: что Рита может взять у малой модели в инструментах и коде (E-87).

tools — модели даются настоящие описания инструментов mir-4d, по каждой задаче сверяется выбранный инструмент.
code  — модель пишет CadQuery; код НЕ исполняется, разбирается как текст (ast) в цепочку операций.
Итог — файл наблюдений для временной памяти, в базу Риты ничего не пишется.
Запуск: python3 Rita/tools/llm-skills.py --url=http://127.0.0.1:8081 --out=<папка>
"""
import argparse, ast, collections, json, os, re, urllib.request

TASKS = [
    ("Что сейчас видит человек в окне программы? Узнай текстом.", "cad_ui_state"),
    ("Какой документ открыт и сколько в нём тел?", "cad_status"),
    ("Сделай снимок окна приложения.", "cad_window_shot"),
    ("Построй пластину 100 на 50 на 10 мм, чтобы человек видел процесс.", "cad_apply_plan"),
    ("Открой файл /tmp/part.step.", "cad_import_step"),
    ("Загрузи сетку /tmp/scan.stl.", "cad_import_stl"),
    ("Напиши человеку, что модель готова.", "cad_agent_say"),
    ("Дождись следующего запроса человека.", "cad_agent_wait"),
    ("Ответь на запрос человека: отверстие добавлено.", "cad_agent_reply"),
    ("Спроси Риту: построй вал диаметром 20.", "cad_rita"),
    ("Научи Риту новому сокращению «фл» — фланец.", "cad_rita_teach"),
    ("Пусть Рита объяснит, почему она так поняла фразу.", "cad_rita_explain"),
    ("Узнай, в каком режиме работает Рита.", "cad_rita_mode"),
    ("Выгрузи модель в файл.", "cad_export"),
]
PARTS = [
    "Plate 100x60x8 mm with four 6 mm holes at the corners, 10 mm from the edges.",
    "Flange: outer diameter 80 mm, thickness 12 mm, central bore 30 mm, six 8 mm bolt holes on a 60 mm circle.",
    "L-shaped bracket 50x50 mm, width 30 mm, thickness 5 mm, with 3 mm fillet on the inner corner.",
    "Stepped shaft: diameter 30 mm length 40 mm, then diameter 20 mm length 60 mm.",
    "Hollow box 80x60x40 mm, wall 3 mm, open on top.",
    "Bushing: outer diameter 40 mm, inner diameter 25 mm, length 30 mm, 1 mm chamfer on the outer edges.",
    "Spur-like disc: diameter 60 mm, thickness 10 mm, 20 mm hub boss 15 mm tall in the center, 8 mm bore.",
    "Rectangular plate 120x40x6 mm with a 60x10 mm slot in the center.",
    "Cylinder diameter 50 mm height 20 mm with a 30x30 mm square pocket 10 mm deep on top.",
    "Pipe elbow: 90 degree sweep of a 20 mm circle with 5 mm wall along a 50 mm radius arc.",
    "Knob: revolve profile, diameter 30 mm, height 20 mm, with 6 mm blind hole 12 mm deep from the bottom.",
    "Mounting block 40x40x20 mm with a counterbored hole: 6 mm through, 11 mm counterbore 4 mm deep.",
]
# Методы cq.Workplane, которые реально есть: для подсчёта выдуманных.
API = set("""Workplane workplane box cylinder sphere circle rect polygon polyline lineTo line hLine vLine moveTo move threePointArc
radiusArc sagittaArc spline close extrude revolve sweep loft shell fillet chamfer hole cboreHole cskHole cutThruAll cutBlind
faces edges vertices wires solids shells pushPoints rarray polarArray translate rotate rotateAboutCenter mirror union cut
intersect center tag val vals end first last add newObject transformed slot2D ellipse text twistExtrude workplaneFromTagged
hLineTo vLineTo offset2D clean each eachpoint section sphere wedge tangentArcPoint mirrorY mirrorX consolidateWires
item size all findSolid""".split())


def call(url, body):
    req = urllib.request.Request(url + "/v1/chat/completions", json.dumps(body).encode(), {"Content-Type": "application/json"})
    return json.load(urllib.request.urlopen(req, timeout=180))["choices"][0]["message"]


def load_tools(path):
    """Имена и описания из файла сервера mir-4d; схема входа упрощена — проверяется выбор инструмента."""
    src = open(path, encoding="utf8").read()
    out = {}
    for name, desc in re.findall(r"name: '((?:cad|rita)_[a-z_]+)',\s*description: '((?:[^'\\]|\\.)*)'", src):
        out[name] = desc[:300]
    return out


def tools_part(url, known, log):
    names = dict(known)
    for _, want in TASKS:
        names.setdefault(want, want.replace("_", " "))
    tools = [{"type": "function", "function": {"name": n, "description": d,
              "parameters": {"type": "object", "properties": {"text": {"type": "string"}}}}} for n, d in names.items()]
    ok = 0
    for task, want in TASKS:
        m = call(url, {"messages": [{"role": "user", "content": task}], "tools": tools, "temperature": 0.1, "max_tokens": 300,
                       "chat_template_kwargs": {"enable_thinking": False}})
        got = [c["function"]["name"] for c in (m.get("tool_calls") or [])]
        ok += want in got[:1]
        log.write(json.dumps({"task": task, "want": want, "got": got}, ensure_ascii=False) + "\n")
    return {"инструментов": len(tools), "задач": len(TASKS), "верно_первым": ok,
            "из_файла_описаний": len(known)}


class Chain(ast.NodeVisitor):
    def __init__(self):
        self.ops = []

    def visit_Call(self, n):
        self.generic_visit(n)  # сначала вложенный вызов — порядок цепочки слева направо
        if isinstance(n.func, ast.Attribute):
            self.ops.append(n.func.attr)


def code_part(url, log):
    good, fake, pairs, uses = 0, collections.Counter(), collections.Counter(), collections.Counter()
    for p in PARTS:
        m = call(url, {"messages": [{"role": "system", "content": "Write a complete CadQuery Python script. Millimeters. "
                                     "import cadquery as cq, assign the final solid to result. Only code."},
                                    {"role": "user", "content": p}], "temperature": 0.2, "max_tokens": 900,
                       "chat_template_kwargs": {"enable_thinking": False}})
        code = re.sub(r"^```\w*\n|```\s*$", "", (m.get("content") or "").strip(), flags=re.M)
        try:
            tree = ast.parse(code)
        except SyntaxError:
            log.write(json.dumps({"part": p, "syntax": False, "code": code}, ensure_ascii=False) + "\n")
            continue
        good += 1
        c = Chain()
        c.visit(tree)
        ops = [o for o in c.ops if o not in ("append", "range", "exportStl")]
        uses.update(ops)
        fake.update(o for o in ops if o not in API)
        pairs.update(zip(ops, ops[1:]))
        log.write(json.dumps({"part": p, "syntax": True, "ops": ops, "code": code}, ensure_ascii=False) + "\n")
    return {"деталей": len(PARTS), "разобрано": good, "операций": sum(uses.values()), "не_из_API": dict(fake),
            "частые_операции": uses.most_common(12), "частые_переходы": [(a + "→" + b, n) for (a, b), n in pairs.most_common(12)]}


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--url", default="http://127.0.0.1:8081")
    ap.add_argument("--mcp", default="ai-cad-desktop/mcp/mir-cad-mcp.mjs")
    ap.add_argument("--out", required=True)
    a = ap.parse_args()
    os.makedirs(a.out, exist_ok=True)
    with open(os.path.join(a.out, "log.jsonl"), "w") as log:
        res = {"инструменты": tools_part(a.url, load_tools(a.mcp), log), "код": code_part(a.url, log)}
    json.dump(res, open(os.path.join(a.out, "result.json"), "w"), ensure_ascii=False, indent=1)
    print(json.dumps(res, ensure_ascii=False, indent=1))


if __name__ == "__main__":
    main()
