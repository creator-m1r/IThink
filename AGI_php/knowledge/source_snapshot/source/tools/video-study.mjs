#!/usr/bin/env node
/**
 * Рита — поиск по Ютубу, скачивание и раскладка видео на кадры и аудио для изучения.
 *
 *   node Rita/tools/video-study.mjs check
 *   node Rita/tools/video-study.mjs install                     # yt-dlp в Rita/var/tools (без brew)
 *   node Rita/tools/video-study.mjs search "запрос" [--limit=10] [--json]
 *   node Rita/tools/video-study.mjs fetch  <ссылка|id> [--out=папка] [--max-height=720] [--subs=ru,en]
 *   node Rita/tools/video-study.mjs split  <папка|файл> [--frames=24] [--mode=both] [--scene=0.3]
 *   node Rita/tools/video-study.mjs all    "<запрос>" [--pick=1] [остальные те же]
 *   node Rita/tools/video-study.mjs index  <папка>              # пересобрать index.json и README.md
 *
 * Материалы — в Rita/var/study/<слаг>/ (в git не попадает): видео, meta.json, субтитры, transcript.md,
 * кадры JPEG с временами, листы-обзоры 5×4 и аудио (wav 16 кГц моно для распознавания + mp3 для слуха).
 * Нужны yt-dlp и ffmpeg; ничего не выдумывается: нет субтитров — так и пишется, дорожка для распознавания рядом.
 */
import fs from 'node:fs';
import path from 'node:path';
import { spawn } from 'node:child_process';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
export const STUDY_ROOT = path.join(ROOT, 'Rita', 'var', 'study');
const TOOLS_DIR = path.join(ROOT, 'Rita', 'var', 'tools');
const YTDLP_URL = 'https://github.com/yt-dlp/yt-dlp/releases/latest/download/yt-dlp_macos';
const VIDEO_EXT = new Set(['.mp4', '.webm', '.mkv', '.m4a', '.mov', '.flv']);

// ── мелочи ───────────────────────────────────────────────────────────────────────────────────────────

export const formatTime = (sec) => {
  const s = Math.max(0, Number(sec) || 0);
  const h = Math.floor(s / 3600), m = Math.floor((s % 3600) / 60), r = s % 60;
  const two = (n) => String(n).padStart(2, '0');
  return h > 0 ? `${h}:${two(m)}:${r.toFixed(1).padStart(4, '0')}` : `${two(m)}:${r.toFixed(1).padStart(4, '0')}`;
};

export const formatDuration = (sec) => {
  const s = Math.round(Number(sec) || 0);
  const h = Math.floor(s / 3600), m = Math.floor((s % 3600) / 60), r = s % 60;
  return h > 0 ? `${h} ч ${String(m).padStart(2, '0')} мин` : `${m} мин ${String(r).padStart(2, '0')} с`;
};

/** Имя папки изучения: латиница, цифры, дефис; без пустых и «мусорных» хвостов. */
export function slugify(text, { max = 60 } = {}) {
  const map = { а: 'a', б: 'b', в: 'v', г: 'g', д: 'd', е: 'e', ё: 'e', ж: 'zh', з: 'z', и: 'i', й: 'y', к: 'k', л: 'l', м: 'm', н: 'n', о: 'o', п: 'p', р: 'r', с: 's', т: 't', у: 'u', ф: 'f', х: 'h', ц: 'c', ч: 'ch', ш: 'sh', щ: 'sch', ъ: '', ы: 'y', ь: '', э: 'e', ю: 'yu', я: 'ya' };
  const s = String(text ?? '').toLowerCase()
    .split('').map((ch) => map[ch] ?? ch).join('')
    .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
  return (s.slice(0, max).replace(/-+$/g, '') || 'video');
}

/** Ссылка или голый id → полная ссылка. */
export function normalizeUrl(input) {
  const s = String(input ?? '').trim();
  if (/^[a-zA-Z0-9_-]{11}$/.test(s)) return `https://www.youtube.com/watch?v=${s}`;
  return s;
}

export const isUrl = (s) => /^https?:\/\//i.test(String(s ?? '').trim());

// ── запуск внешних программ ─────────────────────────────────────────────────────────────────────────

/** stdout собирается, stderr идёт в консоль (прогресс yt-dlp и ffmpeg виден человеку). */
function run(cmd, args, { cwd = ROOT, stream = true } = {}) {
  return new Promise((resolve, reject) => {
    const p = spawn(cmd, args, { cwd, stdio: ['ignore', 'pipe', stream ? 'inherit' : 'pipe'] });
    const out = [], err = [];
    p.stdout.on('data', (d) => out.push(d));
    if (!stream) p.stderr.on('data', (d) => err.push(d));
    p.on('error', (e) => reject(new Error(e.code === 'ENOENT' ? `${cmd} не найден` : e.message)));
    p.on('close', (code) => {
      const stderr = Buffer.concat(err).toString();
      if (code === 0) resolve({ stdout: Buffer.concat(out).toString(), stderr });
      else reject(new Error(`${path.basename(cmd)}: ${(stderr || Buffer.concat(out).toString()).slice(-600).trim()}`));
    });
  });
}

function which(cmd) {
  if (path.isAbsolute(cmd)) return fs.existsSync(cmd) ? cmd : null;
  for (const dir of String(process.env.PATH ?? '').split(path.delimiter)) {
    if (!dir) continue;
    const p = path.join(dir, cmd);
    try { fs.accessSync(p, fs.constants.X_OK); return p; } catch { /* дальше */ }
  }
  return null;
}

/** yt-dlp: --ytdlp → YTDLP → Rita/var/tools → PATH. */
export function findYtdlp(explicit = null) {
  const candidates = [explicit, process.env.YTDLP, path.join(TOOLS_DIR, 'yt-dlp')].filter(Boolean);
  for (const c of candidates) if (which(c)) return c;
  return null;
}

export function findFfmpeg() {
  return which(process.env.FFMPEG || 'ffmpeg');
}

export function findFfprobe() {
  return which(process.env.FFPROBE || 'ffprobe');
}

async function requireTools(opts, { need = 'both' } = {}) {
  const ffmpeg = findFfmpeg();
  const ytdlp = need === 'ffmpeg' ? null : findYtdlp(opts.ytdlp);
  if (need !== 'ffmpeg' && !ytdlp) throw new Error('yt-dlp не найден. Установить: node Rita/tools/video-study.mjs install (или --ytdlp=/путь).');
  if (!ffmpeg) throw new Error('ffmpeg не найден. macOS: brew install ffmpeg.');
  return { ytdlp, ffmpeg, ffprobe: findFfprobe() || ffmpeg };
}

// ── разбор субтитров ─────────────────────────────────────────────────────────────────────────────────

const unescapeVtt = (s) => s
  .replace(/<br\s*\/?>/gi, ' ')
  .replace(/<[^>]+>/g, '')
  .replace(/&nbsp;/g, ' ').replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>')
  .replace(/&quot;/g, '"').replace(/&#39;/g, "'")
  .replace(/\s+/g, ' ').trim();

/**
 * VTT → реплики { start, end, text }.
 * YouTube отдаёт «катящиеся» строки (одна и та же фраза в соседних репликах) — повторы склеиваются.
 */
export function parseVtt(text) {
  const lines = String(text ?? '').replace(/\r\n?/g, '\n').split('\n');
  const cues = [];
  const timeRe = /^((?:\d{1,2}:)?\d{2}:\d{2}\.\d{3})\s*-->\s*((?:\d{1,2}:)?\d{2}:\d{2}\.\d{3})/;
  const toSec = (t) => {
    const parts = t.split(':').map(Number);
    while (parts.length < 3) parts.unshift(0);
    return parts[0] * 3600 + parts[1] * 60 + parts[2];
  };
  let cur = null;
  const flush = () => {
    if (!cur) return;
    const body = cur.body.join(' ').trim();
    const text2 = unescapeVtt(body);
    if (text2) {
      const prev = cues[cues.length - 1];
      if (prev && text2 === prev.text) prev.end = Math.max(prev.end, cur.end);
      else if (prev && text2.startsWith(`${prev.text} `)) {
        // «катящиеся» субтитры: первая строка — повтор предыдущей реплики, новая речь — в хвосте.
        const rest = text2.slice(prev.text.length + 1).trim();
        if (!rest) prev.end = Math.max(prev.end, cur.end);
        else cues.push({ start: cur.start, end: cur.end, text: rest });
      } else cues.push({ start: cur.start, end: cur.end, text: text2 });
    }
    cur = null;
  };
  for (const raw of lines) {
    const line = raw.trim();
    const m = timeRe.exec(line);
    if (m) { flush(); cur = { start: toSec(m[1]), end: toSec(m[2]), body: [] }; continue; }
    if (!cur) continue;
    if (!line) continue; // пустая строка внутри реплики — не конец реплики (Ютуб ставит такую в начало)
    if (/^(WEBVTT|NOTE|KIND|LANGUAGE|STYLE|REGION)\b/.test(line)) continue;
    if (/^\d+$/.test(line) && cur.body.length === 0) continue;
    cur.body.push(line);
  }
  flush();
  return cues;
}

/**
 * Реплики → блоки для чтения: пауза больше gapSec или длина блока больше blockSec начинает новый.
 * Возвращает [{ start, text }] и общий текст без времени.
 */
export function buildTranscript(cues, { gapSec = 2.2, blockSec = 40 } = {}) {
  const blocks = [];
  let cur = null;
  for (const c of cues ?? []) {
    if (!cur || c.start - cur.end > gapSec || c.end - cur.start > blockSec) {
      cur = { start: c.start, end: c.end, parts: [c.text] };
      blocks.push(cur);
    } else {
      cur.parts.push(c.text);
      cur.end = Math.max(cur.end, c.end);
    }
  }
  return blocks.map((b) => ({ start: b.start, end: b.end, text: b.parts.join(' ') }));
}

export const transcriptText = (blocks) => (blocks ?? []).map((b) => b.text).join('\n');
export const transcriptMarkdown = (blocks, { perLine = 1 } = {}) => {
  const out = [];
  for (let i = 0; i < (blocks ?? []).length; i += perLine) {
    const chunk = blocks.slice(i, i + perLine);
    out.push(`**[${formatTime(chunk[0].start)}]** ${chunk.map((b) => b.text).join(' ')}`);
  }
  return out.join('\n\n');
};

/** Времена кадров: смены сцены + равномерная сетка, без близких повторов, с ограничением. */
export function planFrameTimes({ duration, scene = [], even = 24, mode = 'both', minGap = 1, maxFrames = 160, start = 0, end = null }) {
  const from = Math.max(0, Number(start) || 0);
  const to = Math.min(Number(duration) || 0, Number(end) || Number(duration) || 0);
  if (!(to > from)) return [];
  const picked = [];
  if (mode === 'even' || mode === 'both') {
    const n = Math.max(1, Math.min(600, Math.floor(even) || 1));
    const step = (to - from) / n;
    for (let i = 0; i < n; i += 1) picked.push({ t: from + step * (i + 0.5), kind: 'even' });
  }
  if (mode === 'scene' || mode === 'both') {
    for (const t of scene ?? []) if (t > from && t < to) picked.push({ t, kind: 'scene' });
  }
  picked.sort((a, b) => a.t - b.t);
  const out = [];
  for (const f of picked) {
    const prev = out[out.length - 1];
    if (prev && f.t - prev.t < minGap) continue;
    out.push(f);
  }
  if (out.length > maxFrames) {
    const step = out.length / maxFrames;
    const keep = [];
    for (let i = 0; i < maxFrames; i += 1) keep.push(out[Math.floor(i * step)]);
    return keep;
  }
  return out;
}

/** Разбор stdout ffmpeg (`metadata=print`) — времена смен сцены. */
export function parseSceneMetadata(text) {
  const times = [];
  for (const line of String(text ?? '').split('\n')) {
    const m = /pts_time:([0-9.]+)/.exec(line);
    if (m) { const t = Number(m[1]); if (Number.isFinite(t) && t >= 0) times.push(t); }
  }
  return [...new Set(times)].sort((a, b) => a - b);
}

// ── проверки окружения ──────────────────────────────────────────────────────────────────────────────

export async function checkTools({ json = false } = {}) {
  const ytdlp = findYtdlp();
  const ffmpeg = findFfmpeg();
  const ffprobe = findFfprobe();
  let ytdlpVersion = null;
  if (ytdlp) {
    try { ytdlpVersion = (await run(ytdlp, ['--version'], { stream: false })).stdout.trim(); } catch { ytdlpVersion = null; }
  }
  let ffmpegVersion = null;
  if (ffmpeg) {
    try { ffmpegVersion = (await run(ffmpeg, ['-version'], { stream: false })).stdout.split('\n')[0]; } catch { ffmpegVersion = null; }
  }
  const report = {
    ok: Boolean(ytdlp && ffmpeg),
    ytdlp: ytdlp ? { path: ytdlp, version: ytdlpVersion } : null,
    ffmpeg: ffmpeg ? { path: ffmpeg, version: ffmpegVersion } : null,
    ffprobe: ffprobe ?? null,
    studyRoot: STUDY_ROOT,
    hint: ytdlp ? (ffmpeg ? null : 'brew install ffmpeg') : 'node Rita/tools/video-study.mjs install',
  };
  if (json) console.log(JSON.stringify(report, null, 2));
  else {
    console.log(`yt-dlp:  ${ytdlp ? `${ytdlp} (${ytdlpVersion ?? 'версия неизвестна'})` : 'НЕТ'}`);
    console.log(`ffmpeg:  ${ffmpeg ? ffmpegVersion : 'НЕТ'}`);
    console.log(`материалы: ${STUDY_ROOT}`);
    if (report.hint) console.log(`чего не хватает: ${report.hint}`);
  }
  return report;
}

/** Скачать автономный yt-dlp (macOS) в Rita/var/tools — не трогая brew и системные каталоги. */
async function installYtdlp() {
  fs.mkdirSync(TOOLS_DIR, { recursive: true });
  const dest = path.join(TOOLS_DIR, 'yt-dlp');
  console.log(`скачиваю ${YTDLP_URL}`);
  const res = await fetch(YTDLP_URL, { redirect: 'follow' });
  if (!res.ok) throw new Error(`не удалось скачать yt-dlp: HTTP ${res.status}`);
  fs.writeFileSync(dest, Buffer.from(await res.arrayBuffer()));
  fs.chmodSync(dest, 0o755);
  const v = (await run(dest, ['--version'], { stream: false })).stdout.trim();
  console.log(`yt-dlp готов: ${dest} (${v})`);
  return dest;
}

// ── поиск ───────────────────────────────────────────────────────────────────────────────────────────

/** Общие ключи yt-dlp: без списков, с повторами, прокси и куками браузера по нужде. */
function ytOptions(opts = {}) {
  const extra = [];
  if (opts.proxy) extra.push('--proxy', String(opts.proxy));
  if (opts.cookies) extra.push('--cookies-from-browser', String(opts.cookies));
  return extra;
}

export async function search(query, { limit = 10, ytdlp = null, proxy = null, cookies = null } = {}) {
  const bin = findYtdlp(ytdlp);
  if (!bin) throw new Error('yt-dlp не найден. node Rita/tools/video-study.mjs install');
  const n = Math.max(1, Math.min(50, Number(limit) || 10));
  const { stdout } = await run(bin, ['--flat-playlist', '--dump-single-json', ...ytOptions({ proxy, cookies }), `ytsearch${n}:${query}`]);
  const raw = JSON.parse(stdout);
  return (raw.entries ?? []).filter(Boolean).map((e) => ({
    id: e.id,
    title: e.title ?? '',
    url: e.webpage_url ?? e.url ?? (e.id ? `https://www.youtube.com/watch?v=${e.id}` : null),
    duration: Number(e.duration) || null,
    channel: e.channel ?? e.uploader ?? null,
    channelUrl: e.channel_url ?? null,
    views: Number(e.view_count) || null,
    description: String(e.description ?? '').split('\n')[0] || null,
  }));
}

function printSearch(results, query) {
  if (!results.length) { console.log(`По запросу «${query}» ничего не найдено.`); return; }
  console.log(`Найдено ${results.length} по запросу «${query}»:`);
  results.forEach((r, i) => {
    const d = r.duration ? formatDuration(r.duration) : '?';
    const views = r.views ? ` · ${r.views.toLocaleString('ru-RU')} просмотров` : '';
    console.log(`${String(i + 1).padStart(2)}. [${d}] ${r.title}`);
    console.log(`    ${r.url}${r.channel ? ` · ${r.channel}` : ''}${views}`);
  });
}

// ── скачивание ──────────────────────────────────────────────────────────────────────────────────────

async function probeMedia(ffprobe, file) {
  const { stdout } = await run(ffprobe, ['-v', 'error', '-show_entries', 'format=duration:stream=codec_type,width,height,duration', '-of', 'json', file], { stream: false });
  const j = JSON.parse(stdout);
  const v = (j.streams ?? []).find((s) => s.codec_type === 'video');
  const a = (j.streams ?? []).find((s) => s.codec_type === 'audio');
  return {
    duration: Number(j.format?.duration) || Number(v?.duration) || 0,
    width: Number(v?.width) || null,
    height: Number(v?.height) || null,
    hasVideo: Boolean(v),
    hasAudio: Boolean(a),
  };
}

function findMainVideo(dir) {
  const files = fs.readdirSync(dir).filter((f) => VIDEO_EXT.has(path.extname(f).toLowerCase()) && !f.startsWith('.'));
  if (!files.length) return null;
  const named = files.filter((f) => /^source\./i.test(f));
  return path.join(dir, (named[0] ?? files[0]));
}

async function download(url, dir, { maxHeight = 720, subs = 'ru,en', ytdlp = null, force = false, proxy = null, cookies = null } = {}) {
  const bin = findYtdlp(ytdlp);
  const absDir = path.resolve(dir);
  fs.mkdirSync(absDir, { recursive: true });
  const existing = findMainVideo(absDir);
  if (existing && !force && fs.statSync(existing).size > 0) {
    console.log(`видео уже есть: ${existing} (--force — скачать заново)`);
    return existing;
  }
  const outTpl = path.join(absDir, 'source.%(ext)s');
  const fmt = `bv*[height<=${maxHeight}]+ba/b[height<=${maxHeight}]/b`;
  const common = ['--no-playlist', '--no-warnings', '--no-mtime', ...ytOptions({ proxy, cookies }), '-o', outTpl];
  const retries = ['-R', '3', '--fragment-retries', '5'];
  console.log(`скачиваю ${url} (не выше ${maxHeight}p)…`);
  await run(bin, [...common, ...retries, '-f', fmt, '--merge-output-format', 'mp4',
    '--write-info-json', '--write-thumbnail',
    '--write-subs', '--sub-langs', subs, '--convert-subs', 'vtt', url]);
  let file = findMainVideo(absDir);
  if (!file) throw new Error(`yt-dlp не оставил видеофайл в ${absDir}`);
  // Субтитры: если обычных нет — пробуем автоматические отдельным проходом (иначе имена файлов спорят).
  const hasSubs = fs.readdirSync(absDir).some((f) => f.endsWith('.vtt'));
  if (!hasSubs && subs) {
    try {
      console.log('обычных субтитров нет — пробую автоматические…');
      await run(bin, [...common, '--skip-download', '--write-auto-subs', '--sub-langs', subs, '--convert-subs', 'vtt', url]);
    } catch (e) { console.log(`автоматические субтитры не получены: ${e.message}`); }
  }
  return file;
}

// ── раскладка на кадры и звук ───────────────────────────────────────────────────────────────────────

async function sceneTimes(ffmpeg, file, threshold) {
  try {
    const { stdout } = await run(ffmpeg, ['-hide_banner', '-nostats', '-v', 'info', '-i', file, '-an', '-sn',
      '-vf', `scale=320:-2,select='gt(scene,${threshold})',metadata=print:file=-`, '-f', 'null', '-'], { stream: false });
    return parseSceneMetadata(`${stdout}`);
  } catch (e) {
    console.log(`смены сцены не определились (${e.message}); беру ровную сетку`);
    return [];
  }
}

async function extractFrames(ffmpeg, file, times, framesDir, { width = 1280, quality = 4, concurrency = 4 } = {}) {
  fs.mkdirSync(framesDir, { recursive: true });
  const out = [];
  const total = times.length;
  let next = 0;
  const worker = async () => {
    while (next < total) {
      const i = next; next += 1;
      const t = times[i].t;
      const file2 = path.join(framesDir, `${String(i + 1).padStart(5, '0')}.jpg`);
      await run(ffmpeg, ['-v', 'error', '-y', '-ss', t.toFixed(3), '-i', file, '-frames:v', '1',
        '-vf', `scale=${Math.max(64, Math.round(width))}:-2`, '-q:v', String(quality), file2], { stream: false });
      out[i] = { n: i + 1, t: Number(t.toFixed(3)), kind: times[i].kind, file: path.relative(path.dirname(framesDir), file2) };
      if ((i + 1) % 10 === 0 || i + 1 === total) process.stdout.write(`\rкадры: ${i + 1}/${total}`);
    }
  };
  await Promise.all(Array.from({ length: Math.max(1, Math.min(concurrency, total)) }, worker));
  process.stdout.write('\n');
  return out.filter(Boolean);
}

async function contactSheets(ffmpeg, framesDir, sheetsDir) {
  const files = fs.readdirSync(framesDir).filter((f) => f.endsWith('.jpg')).sort();
  if (!files.length) return [];
  fs.mkdirSync(sheetsDir, { recursive: true });
  const perSheet = 20, out = [];
  for (let i = 0; i < files.length; i += perSheet) {
    const start = Number(path.basename(files[i]).replace('.jpg', '')) || i + 1;
    const count = Math.min(perSheet, files.length - i);
    const cols = Math.min(5, count);
    const rows = Math.ceil(count / cols);
    const sheet = path.join(sheetsDir, `sheet-${String(out.length + 1).padStart(2, '0')}.jpg`);
    await run(ffmpeg, ['-v', 'error', '-y', '-start_number', String(start), '-i', path.join(framesDir, '%05d.jpg'),
      '-vf', `scale=320:180:force_original_aspect_ratio=decrease,pad=320:180:(ow-iw)/2:(oh-ih)/2:color=#202020,tile=${cols}x${rows}:padding=4:margin=4`,
      '-frames:v', '1', '-q:v', '4', sheet], { stream: false });
    if (!fs.existsSync(sheet)) continue;
    const nums = [];
    for (let k = 0; k < perSheet; k += 1) { const n = start + k; if (n <= files.length) nums.push(n); }
    out.push({ file: path.relative(path.dirname(sheetsDir), sheet), from: nums[0], to: nums[nums.length - 1], frames: nums });
  }
  return out;
}

async function extractAudio(ffmpeg, file, dir, { wav = true, mp3 = true, hasAudio = true } = {}) {
  if (!hasAudio) return {};
  const out = {};
  if (wav) {
    const p = path.join(dir, 'audio.wav');
    console.log('звук: wav 16 кГц моно (для распознавания)…');
    await run(ffmpeg, ['-v', 'error', '-y', '-i', file, '-vn', '-ac', '1', '-ar', '16000', '-c:a', 'pcm_s16le', p], { stream: false });
    if (fs.existsSync(p)) out.wav = path.relative(dir, p);
  }
  if (mp3) {
    const p = path.join(dir, 'audio.mp3');
    console.log('звук: mp3 (для слуха)…');
    await run(ffmpeg, ['-v', 'error', '-y', '-i', file, '-vn', '-ac', '1', '-b:a', '128k', p], { stream: false });
    if (fs.existsSync(p)) out.mp3 = path.relative(dir, p);
  }
  return out;
}

/** Субтитры в папке: обычные важнее автоматических, ru важнее остальных. */
export function pickSubtitle(files) {
  const vtt = (files ?? []).filter((f) => f.toLowerCase().endsWith('.vtt'));
  if (!vtt.length) return null;
  const auto = /\.auto\.|auto-generated/i;
  const lang = (f) => (/(?:\.|^)([a-z]{2}(?:-[A-Za-z]{2,4})?)\.vtt$/.exec(f)?.[1] ?? '').toLowerCase();
  const rank = (f) => (auto.test(f) ? 100 : 0) + (lang(f).startsWith('ru') ? 0 : lang(f).startsWith('en') ? 10 : 20);
  return [...vtt].sort((a, b) => rank(a) - rank(b))[0];
}

async function transcribeWithLocalAsr(dir, wavFile, { lang = 'ru' } = {}) {
  const mlx = which('mlx_whisper');
  const whisper = mlx ? null : which('whisper');
  if (!mlx && !whisper) return null;
  const args = mlx
    ? [wavFile, '--output-format', 'vtt', '--output-dir', dir, '--language', lang]
    : [wavFile, '--output_format', 'vtt', '--output_dir', dir, '--language', lang, '--fp16', 'False'];
  const bin = mlx ?? whisper;
  console.log(`распознавание речи: ${path.basename(bin)}…`);
  await run(bin, args);
  const made = fs.readdirSync(dir).filter((f) => f.endsWith('.vtt') && /audio/i.test(f));
  return made.length ? path.join(dir, made[0]) : null;
}

// ── итоговые файлы ──────────────────────────────────────────────────────────────────────────────────

export async function buildStudyIndex(dir, { query = null } = {}) {
  const absDir = path.resolve(dir);
  fs.mkdirSync(absDir, { recursive: true });
  const metaFile = fs.readdirSync(absDir).find((f) => f.endsWith('.info.json'));
  const meta = metaFile ? JSON.parse(fs.readFileSync(path.join(absDir, metaFile), 'utf8')) : {};
  // yt-dlp .info.json содержит поле "format" — описание стрима (например, "397 - 854x480..."),
  // но book-ingest.php ожидает здесь расширение файла для наших текстовых материалов (.txt/.md/...).
  if (!('format' in meta) || meta.format !== 'txt') {
    meta.format = 'txt';
  }
  const metaPath = path.join(absDir, 'meta.json');
  const video = findMainVideo(absDir);
  const vtt = pickSubtitle(fs.readdirSync(absDir));
  const vttPath = vtt ? path.join(absDir, vtt) : null;
  const blocks = vttPath ? buildTranscript(parseVtt(fs.readFileSync(vttPath, 'utf8'))) : [];
  if (blocks.length) {
    fs.writeFileSync(path.join(absDir, 'transcript.md'), `# ${meta.title ?? path.basename(absDir)}\n\n${transcriptMarkdown(blocks, { perLine: 2 })}\n`);
    fs.writeFileSync(path.join(absDir, 'transcript.txt'), `${transcriptText(blocks)}\n`);
  }
  const framesFile = path.join(absDir, 'frames.json');
  const frames = fs.existsSync(framesFile) ? JSON.parse(fs.readFileSync(framesFile, 'utf8')) : [];
  const sheetsDir = path.join(absDir, 'sheets');
  const sheets = fs.existsSync(sheetsDir)
    ? fs.readdirSync(sheetsDir).filter((f) => f.endsWith('.jpg')).sort().map((f) => `sheets/${f}`)
    : [];
  const base = {
    query,
    id: meta.id ?? null,
    title: meta.title ?? path.basename(absDir),
    url: meta.webpage_url ?? (meta.id ? `https://www.youtube.com/watch?v=${meta.id}` : null),
    channel: meta.channel ?? meta.uploader ?? null,
    duration: Number(meta.duration) || null,
    watchedAt: new Date().toISOString(),
    video: video ? path.basename(video) : null,
    subtitles: vtt ?? null,
    transcriptBlocks: blocks.length,
    audio: [fs.existsSync(path.join(absDir, 'audio.wav')) ? 'audio.wav' : null, fs.existsSync(path.join(absDir, 'audio.mp3')) ? 'audio.mp3' : null].filter(Boolean),
    frames: frames.length,
    sheets,
    files: {
      meta: 'meta.json', transcriptMd: blocks.length ? 'transcript.md' : null,
      transcriptTxt: blocks.length ? 'transcript.txt' : null,
      frames: frames.length ? 'frames.json' : null, index: 'index.json', readme: 'README.md',
    },
    frameList: frames,
  };
  if (metaFile || fs.existsSync(metaPath)) fs.writeFileSync(metaPath, JSON.stringify(meta, null, 1));
  fs.writeFileSync(path.join(absDir, 'index.json'), `${JSON.stringify(base, null, 2)}\n`);
  fs.writeFileSync(path.join(absDir, 'README.md'), renderStudyReadme(base, frames));
  return base;
}

export function renderStudyReadme(index, frames = []) {
  const lines = [];
  lines.push(`# ${index.title}`, '');
  if (index.url) lines.push(`- источник: ${index.url}`);
  if (index.channel) lines.push(`- канал: ${index.channel}`);
  if (index.duration) lines.push(`- длительность: ${formatDuration(index.duration)}`);
  lines.push(`- скачано: ${index.watchedAt.slice(0, 19).replace('T', ' ')}`);
  lines.push('', '## Что лежит рядом', '');
  if (index.video) lines.push(`- \`${index.video}\` — видео целиком`);
  if (index.audio?.length) lines.push(`- ${index.audio.map((a) => `\`${a}\``).join(', ')} — звуковая дорожка`);
  if (index.files.transcriptMd) lines.push('- `transcript.md` — речь с временем; `transcript.txt` — без времени (годится для `Rita/tools/book-ingest.php`)');
  else lines.push('- субтитров не было: речь — в аудио; `--transcribe` распознаёт локально, если установлен whisper');
  if (index.sheets.length) lines.push(`- ${index.sheets.map((s) => `\`${s}\``).join(', ')} — листы-обзоры кадров (сетка 5×4, по 20 кадров)`);
  if (frames.length) {
    lines.push('', `## Кадры (${frames.length})`, '', '| № | время | как взят |', '| --- | --- | --- |');
    const secLink = (t) => (index.url ? `[${formatTime(t)}](${index.url}${index.url.includes('?') ? '&' : '?'}t=${Math.floor(t)}s)` : formatTime(t));
    for (const f of frames) lines.push(`| ${f.n} | ${secLink(f.t)} | ${f.kind === 'scene' ? 'смена сцены' : 'сетка'} |`);
  }
  lines.push('', '## Порядок изучения', '',
    '1. Прочитать `transcript.md` (или прослушать `audio.mp3`), выписать утверждения с временем.',
    '2. Посмотреть `sheets/sheet-*.jpg` подряд — обзор всего видео; спорное открыть кадром по времени.',
    '3. Проверить по кадрам то, что сказано словами: числа, схемы, названия, порядок действий.',
    '4. Знание — в данные Риты (`book-ingest.php`), сомнительное — в `DOUBTS.md`, опыт — в `EXPERIMENTS.md`.');
  return `${lines.join('\n')}\n`;
}

// ── конвейеры команд ────────────────────────────────────────────────────────────────────────────────

function parseArgs(argv) {
  const opts = {}, pos = [];
  for (const a of argv) {
    const m = /^--([a-zA-Z][\w-]*)(?:=(.*))?$/s.exec(a);
    if (m) opts[m[1]] = m[2] === undefined ? true : m[2];
    else pos.push(a);
  }
  return { opts, pos };
}

const bool = (v, def = true) => (v === undefined ? def : !(v === false || v === 'false' || v === 'no' || v === '0'));

async function cmdFetch(pos, opts) {
  const { ytdlp, ffprobe } = await requireTools(opts);
  const url = normalizeUrl(pos[0]);
  if (!url) throw new Error('нужна ссылка или id видео');
  const tmp = path.join(STUDY_ROOT, '.probe');
  fs.mkdirSync(tmp, { recursive: true });
  // имя папки — по названию: узнаём его до скачивания (одна плоская выборка метаданных).
  const info = await run(ytdlp, ['--no-playlist', '--no-warnings', ...ytOptions(opts), '--skip-download', '--dump-single-json', url], { stream: false });
  const j = JSON.parse(info.stdout);
  const slug = opts.out ? path.resolve(String(opts.out)) : path.join(STUDY_ROOT, slugify(j.title || j.id));
  const existingDir = fs.existsSync(slug) ? slug : null;
  const existingMetaFile = existingDir && fs.existsSync(path.join(existingDir, 'source.info.json'))
    ? path.join(existingDir, 'source.info.json') : null;
  const existingMeta = existingMetaFile ? JSON.parse(fs.readFileSync(existingMetaFile, 'utf8')) : null;
  if (existingDir && existingMeta && j.id !== existingMeta.id) {
    // одно название — разные видео: уникализируем папку id видео
    const slug2 = slugify(j.title || j.id) + '-' + j.id;
    console.log(`Папка ${slug} занята другим видео (${existingMeta.id}), беру ${slug2}`);
    const slug2abs = path.join(STUDY_ROOT, slug2);
    if (!bool(opts.force, false)) {
      const file2 = await download(url, slug2abs, {
        maxHeight: Number(opts['max-height'] ?? 720), subs: String(opts.subs ?? 'ru,en'),
        ytdlp: opts.ytdlp, force: false, proxy: opts.proxy, cookies: opts.cookies,
      });
      const media2 = await probeMedia(ffprobe, file2);
      const index2 = await buildStudyIndex(slug2abs, { query: null });
      console.log(JSON.stringify({ dir: slug2abs, video: path.basename(file2), duration: media2.duration, audio: media2.hasAudio, index: index2.files.index }, null, 2));
      return slug2abs;
    }
    const file = await download(url, slug, {
      maxHeight: Number(opts['max-height'] ?? 720), subs: String(opts.subs ?? 'ru,en'),
      ytdlp: opts.ytdlp, force: bool(opts.force, false), proxy: opts.proxy, cookies: opts.cookies,
    });
    const media = await probeMedia(ffprobe, file);
    const index = await buildStudyIndex(slug, { query: null });
    console.log(JSON.stringify({ dir: slug, video: path.basename(file), duration: media.duration, audio: media.hasAudio, index: index.files.index }, null, 2));
    return slug;
  }
  const file = await download(url, slug, {
    maxHeight: Number(opts['max-height'] ?? 720), subs: String(opts.subs ?? 'ru,en'),
    ytdlp: opts.ytdlp, force: bool(opts.force, false), proxy: opts.proxy, cookies: opts.cookies,
  });
  const media = await probeMedia(ffprobe, file);
  const index = await buildStudyIndex(slug, { query: null });
  console.log(JSON.stringify({ dir: slug, video: path.basename(file), duration: media.duration, audio: media.hasAudio, index: index.files.index }, null, 2));
  return slug;
}

async function cmdSplit(pos, opts) {
  const { ffmpeg, ffprobe } = await requireTools(opts, { need: 'ffmpeg' });
  let dir;
  let file;
  if (pos[0] && fs.existsSync(pos[0]) && fs.statSync(pos[0]).isFile()) {
    file = path.resolve(pos[0]);
    dir = path.dirname(file);
  } else {
    dir = path.resolve(pos[0] ?? '.');
    file = findMainVideo(dir);
    if (!file) throw new Error(`в ${dir} нет видеофайла`);
  }
  const media = await probeMedia(ffprobe, file);
  if (!(media.duration > 0)) throw new Error('не удалось определить длительность видео');
  const mode = String(opts.mode ?? 'both');
  const even = Number(opts.frames ?? 24);
  const threshold = Number(opts.scene ?? 0.3);
  const scene = mode === 'even' ? [] : await sceneTimes(ffmpeg, file, threshold);
  const times = planFrameTimes({
    duration: media.duration, scene, even, mode,
    minGap: Number(opts['min-gap'] ?? Math.max(0.5, media.duration / 2000)),
    maxFrames: Number(opts['max-frames'] ?? 160),
    start: Number(opts.start ?? 0), end: opts.end ? Number(opts.end) : null,
  });
  console.log(`кадров: ${times.length} (смен сцены найдено: ${scene.length})`);
  const framesDir = path.join(dir, 'frames');
  fs.rmSync(framesDir, { recursive: true, force: true });
  const frames = await extractFrames(ffmpeg, file, times, framesDir, { width: Math.min(Number(opts.width ?? 1280), media.width || 1280) });
  fs.writeFileSync(path.join(dir, 'frames.json'), `${JSON.stringify(frames, null, 1)}\n`);
  const sheets = await contactSheets(ffmpeg, framesDir, path.join(dir, 'sheets'));
  const wanted = String(opts.audio ?? 'both');
  const audio = await extractAudio(ffmpeg, file, dir, {
    wav: wanted === 'both' || wanted === 'wav', mp3: wanted === 'both' || wanted === 'mp3', hasAudio: media.hasAudio,
  });
  if (!media.hasAudio) console.log('в видео нет звуковой дорожки');
  if (opts.transcribe && audio.wav) {
    const vtt = await transcribeWithLocalAsr(dir, path.join(dir, audio.wav), { lang: String(opts.lang ?? 'ru') });
    if (vtt) console.log(`речь распознана: ${path.basename(vtt)}`);
    else console.log('распознавания нет: поставьте mlx-whisper (`pip install mlx-whisper`) или whisper');
  }
  if (!bool(opts['keep-video'], true)) {
    if (/^source\./i.test(path.basename(file))) { fs.rmSync(file); console.log(`видео удалено (остались кадры и звук): ${path.basename(file)}`); }
    else console.log(`видео не удаляю: ${path.basename(file)} не скачано инструментом (--keep-video работает только для source.*)`);
  }
  const index = await buildStudyIndex(dir, { query: opts.query ?? null });
  console.log(JSON.stringify({ dir, frames: frames.length, sheets: sheets.length, audio, transcript: index.subtitles }, null, 2));
  return dir;
}

async function cmdAll(pos, opts) {
  const query = pos.join(' ').trim();
  if (!query) throw new Error('нужен запрос или ссылка');
  let url = query;
  let title = null;
  if (!isUrl(query) && !/^[a-zA-Z0-9_-]{11}$/.test(query)) {
    const results = await search(query, { limit: Number(opts.limit ?? 10), ytdlp: opts.ytdlp, proxy: opts.proxy, cookies: opts.cookies });
    printSearch(results, query);
    const pick = Math.max(1, Number(opts.pick ?? 1));
    const chosen = results[pick - 1];
    if (!chosen) throw new Error(`в выдаче нет пункта ${pick}`);
    url = chosen.url; title = chosen.title;
    console.log(`\nберу: ${title}\n${url}`);
    if (bool(opts['ask'], false)) return null; // только поиск и показ — выбор делает человек
    if (!url) throw new Error('у выбранного результата нет ссылки');
  }
  const dir = await cmdFetch([url], { ...opts });
  const finalDir = await cmdSplit([dir], { ...opts, query });
  console.log(`\nготово: ${finalDir}`);
  return finalDir;
}

async function main() {
  const [cmd, ...rest] = process.argv.slice(2);
  const { opts, pos } = parseArgs(rest);
  switch (cmd) {
    case 'check': await checkTools({ json: Boolean(opts.json) }); break;
    case 'install': await installYtdlp(); break;
    case 'search': {
      const q = pos.join(' ').trim();
      if (!q) throw new Error('нужен запрос: search "запрос"');
      const results = await search(q, { limit: Number(opts.limit ?? 10), ytdlp: opts.ytdlp, proxy: opts.proxy, cookies: opts.cookies });
      if (opts.json) console.log(JSON.stringify(results, null, 2));
      else printSearch(results, q);
      break;
    }
    case 'fetch': await cmdFetch(pos, opts); break;
    case 'split': await cmdSplit(pos, opts); break;
    case 'all': await cmdAll(pos, opts); break;
    case 'index': {
      if (!pos[0]) throw new Error('нужна папка: index <папка>');
      const idx = await buildStudyIndex(pos[0], { query: opts.query ?? null });
      console.log(JSON.stringify({ dir: path.resolve(pos[0]), frames: idx.frames, sheets: idx.sheets.length, transcript: idx.subtitles }, null, 2));
      break;
    }
    default:
      console.log(`Рита — видео для изучения.

  node Rita/tools/video-study.mjs check
  node Rita/tools/video-study.mjs install
  node Rita/tools/video-study.mjs search "запрос" [--limit=10] [--json]
  node Rita/tools/video-study.mjs fetch <ссылка|id> [--out=папка] [--max-height=720] [--subs=ru,en]
  node Rita/tools/video-study.mjs split <папка|файл> [--frames=24] [--mode=both|scene|even] [--scene=0.3]
  node Rita/tools/video-study.mjs all "<запрос>" [--pick=1] [--ask]
  node Rita/tools/video-study.mjs index <папка>

Материалы: Rita/var/study/<слаг>/ — видео, субтитры, transcript.md|txt, кадры, листы 5×4, звук, index.json, README.md`);
  }
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  main().catch((e) => {
    console.error(`ошибка: ${e.message}`);
    if (/Failed to resolve|nodename nor servname|Temporary failure in name resolution|getaddrinfo/i.test(e.message)) {
      console.error('Имя не разрешается — это DNS или VPN, а не наш код. Проверьте `dig +short www.youtube.com`; '
        + 'помогает смена DNS/VPN, строка в /etc/hosts или `--proxy=socks5://…`.');
    }
    if (/Sign in to confirm|age|not a bot|HTTP Error 403/i.test(e.message)) {
      console.error('Ютуб требует вход: повторите с `--cookies="cookies=браузер"`, например `--cookies=chrome` (yt-dlp берёт куки из браузера).');
    }
    process.exit(1);
  });
}
