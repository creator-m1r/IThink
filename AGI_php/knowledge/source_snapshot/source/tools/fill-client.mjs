// Клиент постоянного помощника Риты (Rita/tools/fill-helper.php serve, D-156): база, словарь и картина мира
// загружаются один раз на процесс, а не на каждый шаг обучения — меньше чтений с диска и быстрее. Запросы — по одному
// в порядке очереди; помощник упал — поднимается заново, запрос повторяется.
import { spawn } from 'node:child_process';
import { createInterface } from 'node:readline';

export function fillHelper(db, env) {
  let proc = null, seq = 0;
  const wait = new Map();
  const start = () => {
    proc = spawn('php', ['Rita/tools/fill-helper.php', 'serve', `--db=${db}`], { env, stdio: ['pipe', 'pipe', 'inherit'] });
    createInterface({ input: proc.stdout }).on('line', (line) => {
      let r; try { r = JSON.parse(line); } catch { return; }
      const w = wait.get(r.id); if (!w) return;
      wait.delete(r.id);
      if (r.error !== undefined) w.reject(new Error(r.error)); else w.resolve(r.out);
    });
    // Помощник упал между запросами — запись в закрытый канал (EPIPE) не роняет процесс: ждём exit и повторяем.
    proc.stdin.on('error', () => {});
    proc.on('exit', () => {
      proc = null;
      // Упал посреди запросов — повторить их в новом процессе.
      const left = [...wait.values()]; wait.clear();
      for (const w of left) send(w.cmd, w.data, w);
    });
    proc.unref?.();
  };
  const send = (cmd, data, w) => {
    if (!proc) start();
    const id = ++seq;
    wait.set(id, { ...w, cmd, data });
    try { proc.stdin.write(JSON.stringify({ id, cmd, data }) + '\n'); } catch { /* повторится после перезапуска (exit) */ }
  };
  const call = (cmd, data = {}) => new Promise((resolve, reject) => send(cmd, data, { resolve, reject }));
  call.close = () => { try { proc?.stdin.end(); } catch {} };
  return call;
}
