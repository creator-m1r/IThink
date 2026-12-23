#!/usr/bin/env python3
"""Устойчивая потоковая загрузка большого файла (D-529m): куски по диапазонам байт, при обрыве — повтор с того же места.

  python3 Rita/tools/http-range-cat.py URL [кусок_МБ] | bzip2 -dc | ...

Пишет байты подряд в stdout; ход — в stderr каждые 1 ГБ. Сервер обрывал единый поток через ~3 часа, и обычный curl
молча заканчивал на середине дампа (Викиданные пришли не все).
"""
import sys, time, urllib.request

url = sys.argv[1]
chunk = int(sys.argv[2]) * 1024 * 1024 if len(sys.argv) > 2 else 256 * 1024 * 1024
UA = {'User-Agent': 'RitaKnowledgeTool/0.1 (local knowledge import)'}

def size():
    with urllib.request.urlopen(urllib.request.Request(url, method='HEAD', headers=UA), timeout=60) as r:
        return int(r.headers['Content-Length'])

total = size()
pos, mark, out = 0, 0, sys.stdout.buffer
t0 = time.time()
while pos < total:
    end = min(pos + chunk, total) - 1
    for attempt in range(30):
        try:
            req = urllib.request.Request(url, headers={**UA, 'Range': f'bytes={pos}-{end}'})
            with urllib.request.urlopen(req, timeout=120) as r:
                got = 0
                while True:
                    buf = r.read(1 << 20)
                    if not buf: break
                    out.write(buf); got += len(buf); pos += len(buf)
            if pos > end: break
        except BrokenPipeError:
            sys.exit(0)
        except Exception as e:
            print(f'{time.strftime("%H:%M:%S")} обрыв на {pos} байт ({e}); повтор {attempt + 1}', file=sys.stderr, flush=True)
            time.sleep(min(60, 5 * (attempt + 1)))
    else:
        print(f'не удалось продолжить с {pos} байт', file=sys.stderr, flush=True); sys.exit(1)
    if pos - mark >= 1 << 30:
        mark = pos
        print(f'{time.strftime("%H:%M:%S")} скачано {pos / 2**30:.1f} из {total / 2**30:.1f} ГБ, {int(time.time() - t0)} с', file=sys.stderr, flush=True)
out.flush()
print(f'скачано целиком: {pos} байт', file=sys.stderr, flush=True)
