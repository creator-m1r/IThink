// Алиса читает книги и складывает знания в подробные таблицы Риты (Rita/kb/81-book-knowledge.sql).
// Книга → страницы → предложения → утверждения с цитатой, страницей и книгой → картина мира Риты.
//
//   node Rita/tools/alice-books.mjs add <файл> [--title=…] [--author=…] [--year=…] [--pages=N]
//   node Rita/tools/alice-books.mjs read [--book=id] [--pages=N] [--limit=число] [--batch=6]
//   node Rita/tools/alice-books.mjs sync [--book=id] [--min=0.4] [--limit=500]
//   node Rita/tools/alice-books.mjs queue [--book=id] [--limit=200]   — незнакомые Рите понятия в очередь alice-fill
//   node Rita/tools/alice-books.mjs stats
//
// Общие ключи: --db=… (по умолчанию база приложения), --api=http://127.0.0.1:8081 (llama-server Алисы).
//
// Что где: rita_book — реестр книг (общий с Ритой), rita_book_page — текст страниц, rita_book_sentence — предложения,
// rita_book_claim — знания (subject, rel, object, цитата, страница), rita_book_term — понятия с определениями,
// rita_book_sync — что уже перенесено в rita_concept/rita_relation/rita_essence.
//
// Перенос в картину мира — только вставками: новые строки получают метку источника alice:book:<книга>:<предложение>,
// существующие знания Риты и человека не меняются. Новые понятия заводятся отдельно (alice-fill.mjs) по очереди queue.
import { DatabaseSync } from 'node:sqlite';
import { execFileSync } from 'node:child_process';
import { existsSync, mkdtempSync, readFileSync, readdirSync, rmSync, writeFileSync, mkdirSync } from 'node:fs';
import { createHash } from 'node:crypto';
import os from 'node:os';
import path from 'node:path';
import { fillHelper } from './fill-client.mjs';

const ROOT = path.resolve(path.dirname(new URL(import.meta.url).pathname), '../..');
process.chdir(ROOT);

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const cmd = process.argv[2];
const APP_DB = path.join(os.homedir(), 'Library/Application Support/RitaMI/brain.sqlite');
const DB = arg('db', existsSync(APP_DB) ? APP_DB : path.join(ROOT, 'Rita/var/lab/brain.sqlite'));
const API = arg('api', process.env.ALICE_API || 'http://127.0.0.1:8081');
const MODEL = arg('model', 'alice');
const OCR = path.join(ROOT, 'Rita/tools/.build/ocr-book');
const now = () => new Date().toISOString().replace('T', ' ').slice(0, 19);

const db = new DatabaseSync(DB);
db.exec('PRAGMA busy_timeout=120000');

// Запись при работающем приложении: SQLite держит одного писателя, помощник Риты (fill-helper serve) может
// занимать базу дольше обычного — повторяем транзакцию с паузой, а не падаем с «database is locked».
const pause = (ms) => Atomics.wait(new Int32Array(new SharedArrayBuffer(4)), 0, 0, ms);
function tx(fn, tries = 10) {
    for (let i = 0; i < tries; i++) {
        try {
            db.exec('BEGIN IMMEDIATE');
            fn();
            db.exec('COMMIT');
            return;
        } catch (e) {
            try { db.exec('ROLLBACK'); } catch { /* транзакция не началась */ }
            if (/locked|busy/i.test(e.message) && i < tries - 1) { pause(500 * (i + 1)); continue; }
            throw e;
        }
    }
}

// --- схема: применяем Rita/kb/81-book-knowledge.sql, если таблиц ещё нет (приложение применит при следующем старте) ---
function ensureSchema() {
    const have = db.prepare("SELECT count(*) c FROM sqlite_master WHERE name = 'rita_book_claim'").get().c;
    if (!have) {
        db.exec(readFileSync(path.join(ROOT, 'Rita/kb/81-book-knowledge.sql'), 'utf8'));
        console.log('схема подробных таблиц создана');
    }
    const cols = db.prepare("PRAGMA table_info('rita_book_claim')").all().map((c) => c.name);
    if (!cols.includes('why')) db.exec('ALTER TABLE rita_book_claim ADD COLUMN why VARCHAR(200)');
}

// --- книга: текст страниц ---
const TRANSLIT = { а: 'a', б: 'b', в: 'v', г: 'g', д: 'd', е: 'e', ё: 'e', ж: 'zh', з: 'z', и: 'i', й: 'y', к: 'k', л: 'l', м: 'm', н: 'n', о: 'o', п: 'p', р: 'r', с: 's', т: 't', у: 'u', ф: 'f', х: 'h', ц: 'c', ч: 'ch', ш: 'sh', щ: 'sch', ъ: '', ы: 'y', ь: '', э: 'e', ю: 'yu', я: 'ya' };
const slug = (s) => s.toLowerCase().split('').map((c) => TRANSLIT[c] ?? (/[a-z0-9]/.test(c) ? c : '-')).join('').replace(/-+/g, '-').replace(/^-|-$/g, '').slice(0, 48);

function parsePages(out) {
    const pages = [];
    const re = /^@@PAGE (\d+)\t(\d+)\t(\w+)$/gm;
    const marks = [...out.matchAll(re)];
    for (let i = 0; i < marks.length; i++) {
        const start = marks[i].index + marks[i][0].length + 1;
        const end = i + 1 < marks.length ? marks[i + 1].index : out.length;
        pages.push({ n: Number(marks[i][1]), chars: Number(marks[i][2]), how: marks[i][3], text: out.slice(start, end).trim() });
    }
    return pages;
}

function textOf(file) {
    const ext = path.extname(file).toLowerCase();
    if (['.txt', '.md', '.fb2', '.html', '.htm'].includes(ext)) {
        let t = readFileSync(file, 'utf8');
        if (ext === '.fb2' || ext === '.html' || ext === '.htm') t = t.replace(/<[^>]+>/g, ' ').replace(/&[a-z]+;/g, ' ');
        return [{ n: 1, chars: t.length, how: 'text', text: t }];
    }
    if (!existsSync(OCR)) {
        execFileSync('mkdir', ['-p', path.dirname(OCR)]);
        execFileSync('swiftc', ['-O', '-o', OCR, path.join(ROOT, 'Rita/tools/ocr-book.swift')], { stdio: 'inherit' });
    }
    let pdf = file;
    let tmp = null;
    if (ext === '.djvu') {
        tmp = mkdtempSync(path.join(os.tmpdir(), 'rita-djvu-'));
        pdf = path.join(tmp, 'book.pdf');
        console.log('DjVu → PDF…');
        execFileSync('ddjvu', ['-format=pdf', '-quality=85', file, pdf], { stdio: 'ignore' });
    }
    const to = arg('pages', '0');
    const args = [pdf];
    if (to && Number(to) > 0) args.push(`--to=${to}`);
    const out = execFileSync(OCR, args, { maxBuffer: 512 * 1024 * 1024, stdio: ['ignore', 'pipe', 'inherit'] }).toString('utf8');
    if (tmp) rmSync(tmp, { recursive: true, force: true });
    return parsePages(out);
}

function addBook(file) {
    ensureSchema();
    if (!existsSync(file)) throw new Error('нет файла: ' + file);
    const base = path.basename(file).replace(/\.[^.]+$/, '').replace(/\.\s*(DjVu|PDF|pdf|djvu).*$/i, '');
    let id = slug(arg('id', base)) || 'book-' + createHash('sha1').update(file).digest('hex').slice(0, 8);
    const busy = db.prepare('SELECT 1 FROM rita_book WHERE id = ?').get(id);
    if (busy) id = id.slice(0, 52) + '-' + createHash('sha1').update(file).digest('hex').slice(0, 6);
    const pages = textOf(file);
    const chars = pages.reduce((s, p) => s + p.chars, 0);
    const title = arg('title', base);
    const author = arg('author', null);
    const year = arg('year', null) ? Number(arg('year')) : null;
    tx(() => {
        db.prepare('INSERT INTO rita_book (id, title, author, year, genre, themes, plot, note_ru) VALUES (?,?,?,?,?,?,?,?)')
            .run(id, title.slice(0, 200), author, year, 'учебник', null, null, `файл: ${file}`);
        const ins = db.prepare('INSERT OR REPLACE INTO rita_book_page (book, page, text, chars, how, at) VALUES (?,?,?,?,?,?)');
        for (const p of pages) ins.run(id, p.n, p.text, p.chars, p.how, now());
    });
    console.log(`книга ${id}: страниц ${pages.length}, знаков ${chars}, распознано ${pages.filter((p) => p.how === 'ocr').length}`);
    return id;
}

// --- предложения ---
const DEF = /(—|–|\s-\s)\s*(это|называ|есть|представля)|называ(ется|ют)|состоит из|входит в|делится на|бывает|служит для|применя(ют|ется)|представля(ет|ют) собой|равна|равен|равно|формул|измеря(ют|ется)|свойств/i;
const TASK = /^\s*\d+[.)]|реши|найди|вычисли|сколько будет|ответ\s*:|начерти|нарисуй|спиши|перепиши/i;

function splitSentences(text) {
    const t = text.replace(/\r/g, '')
        .replace(/([а-яё])-\n(?=[а-яё])/gi, '$1')
        .replace(/\n+/g, ' ')
        .replace(/\s+/g, ' ')
        .replace(/^\d{1,3}\s*$/, '')
        .trim();
    return t.split(/(?<=[.!?…])\s+(?=[«"А-ЯЁA-Z0-9])/).map((s) => s.trim())
        .filter((s) => s.length >= 35 && s.length <= 600 && /[а-яё]/i.test(s));
}

function prepareSentences(book) {
    const pages = db.prepare('SELECT page, text FROM rita_book_page WHERE book = ? ORDER BY page').all(book);
    const ins = db.prepare('INSERT OR IGNORE INTO rita_book_sentence (book, n, page, chapter, text, chars, kind, status, at) VALUES (?,?,?,?,?,?,?,?,?)');
    let n = 0, kept = 0;
    tx(() => {
        for (const p of pages) {
            for (const s of splitSentences(p.text)) {
                n++;
                const kind = TASK.test(s) ? 'task' : DEF.test(s) ? 'definition' : 'text';
                if (kind === 'task') continue;
                if (kind === 'text' && s.length < 60) continue;
                ins.run(book, n, p.page, null, s, s.length, kind, 'new', now());
                kept++;
            }
        }
    });
    return { total: n, kept };
}

// --- Алиса ---
const SYSTEM = 'Ты читаешь советский учебник и выписываешь знания для базы знаний. '
    + 'Ответ — только JSON-массив объектов {"subject","rel","object","note","quote"}. '
    + 'rel — одно из: is_a, part_of, has_part, made_of, used_for, has_prop, has_quality, measured_in, formula, lives_in, eats. '
    + 'subject и object — существительные в именительном падеже, без лишних слов. '
    + 'is_a — «X — это Y» (X — вид Y); part_of — X входит в Y; has_part — X состоит из Y; '
    + 'made_of — X делают из Y; used_for — X служит для Y; has_prop/has_quality — свойство; measured_in — единица измерения; '
    + 'lives_in — X живёт (обитает, водится) в Y; eats — X питается Y.'
    + 'quote — дословная фраза из текста, по которой видно знание. Ничего не выдумывай. Знаний нет — []. '
    + 'Не выписывай примеры, задачи, упражнения и числовые равенства (4+1=6, 7-2=5) — только знания: '
    + 'что это такое, из чего состоит, для чего служит, каким бывает, в чём измеряется, какая формула у величины. '
    + 'is_a ставь только тогда, когда object — существительное-род (прибор, растение, ткань, побег), а не признак '
    + 'и не название вида: «лист простой», «жилкование параллельное», «корневая система стержневая» — это НЕ is_a, '
    + 'такое пропускай. «Бывает нескольких видов», «делится на» — тоже не is_a.';

async function askRaw(system, user, maxTokens = 900) {
    const r = await fetch(`${API}/v1/chat/completions`, {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ model: MODEL, temperature: 0.1, max_tokens: maxTokens, messages: [{ role: 'system', content: system }, { role: 'user', content: user }] }),
        signal: AbortSignal.timeout(600000),
    });
    if (!r.ok) throw new Error(`Алиса: HTTP ${r.status}`);
    const d = await r.json();
    return d.choices?.[0]?.message?.content ?? '';
}

const ask = (user, maxTokens = 900) => askRaw(SYSTEM, user, maxTokens);

function parseJson(text) {
    let t = text.replace(/```[a-z]*\n?/gi, '').trim();
    const a = t.indexOf('['), b = t.lastIndexOf(']');
    if (a < 0 || b < a) return [];
    t = t.slice(a, b + 1).replace(/,\s*([\]}])/g, '$1');
    try { const v = JSON.parse(t); return Array.isArray(v) ? v : []; } catch { return []; }
}

const norm = (s) => String(s).toLowerCase().replace(/[^а-яёa-z0-9 ]/gi, ' ').replace(/\s+/g, ' ').trim();
function pickSentence(batch, quote, subject) {
    const q = norm(quote);
    let best = null, bestScore = 0;
    for (const s of batch) {
        const t = norm(s.text);
        const words = q.split(' ').filter((w) => w.length > 3);
        if (!words.length) continue;
        const hit = words.filter((w) => t.includes(w)).length / words.length;
        if (hit > bestScore) { bestScore = hit; best = s; }
    }
    if (best) return best;
    const sub = norm(subject);
    return batch.find((s) => norm(s.text).includes(sub)) ?? batch[0];
}

async function readBook(book, kindsOpt = null) {
    ensureSchema();
    if (!book) {
        const last = db.prepare("SELECT id FROM rita_book ORDER BY rowid DESC LIMIT 1").get();
        book = last?.id;
    }
    const pages = Number(arg('pages', '0'));
    const limit = Number(arg('limit', '0'));
    const batchSize = Number(arg('batch', 6));
    // По умолчанию читаем только определения и правила — там знания; остальной текст книги можно позже (--kinds=all).
    const kinds = kindsOpt ?? (['definition', 'text', 'all'].includes(arg('kinds', 'definition')) ? arg('kinds', 'definition') : 'definition');
    const kindSql = kinds === 'all' ? '' : `AND kind = '${kinds}'`;
    let rows;
    if (pages > 0) {
        rows = db.prepare(`SELECT * FROM rita_book_sentence WHERE book = ? AND status = 'new' AND page <= ? ${kindSql} ORDER BY n`).all(book, pages);
    } else {
        rows = db.prepare(`SELECT * FROM rita_book_sentence WHERE book = ? AND status = 'new' ${kindSql} ORDER BY n`).all(book);
    }
    if (limit > 0) rows = rows.slice(0, limit);
    if (!rows.length) { console.log('нечего читать: нет новых предложений (сначала add)'); return; }
    console.log(`читаю ${book}: предложений ${rows.length}`);

    const insClaim = db.prepare('INSERT OR IGNORE INTO rita_book_claim (book, sentence, page, subject, rel, object, note_ru, quote, confidence, model, run, status, at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
    const insTerm = db.prepare('INSERT OR IGNORE INTO rita_book_term (book, name, lemma, definition, genus, domain, sentence, page, quote, status, at) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
    const mark = db.prepare("UPDATE rita_book_sentence SET status = 'read' WHERE book = ? AND n = ?");
    const REL = new Set(['is_a', 'part_of', 'has_part', 'made_of', 'used_for', 'has_prop', 'has_quality', 'measured_in', 'formula', 'lives_in', 'eats']);
    let facts = 0, calls = 0;

    for (let i = 0; i < rows.length; i += batchSize) {
        const batch = rows.slice(i, i + batchSize);
        const text = batch.map((s) => s.text).join(' ');
        let out = '';
        try { out = await ask(text); } catch (e) { console.error('сбой вызова:', e.message); continue; }
        calls++;
        const list = parseJson(out);
        tx(() => {
            for (const c of list) {
                if (!c || !c.subject || !c.rel || !REL.has(String(c.rel))) continue;
                const s = pickSentence(batch, c.quote ?? '', c.subject);
                const subj = String(c.subject).trim().slice(0, 200);
                const obj = String(c.object ?? '').trim().slice(0, 200);
                const note = String(c.note ?? '').slice(0, 1000);
                const quote = String(c.quote ?? '').slice(0, 2000);
                // Отсев мусора: примеры, числовые равенства, обрывки. Знание должно называть понятие словом.
                if (!/[а-яёa-z]{3,}/i.test(subj)) continue;
                if (obj && !/[а-яёa-z]{3,}/i.test(obj)) continue;
                if (/^[\d\s+—–=?:.,()-]+$/.test(quote) || quote.length < 12) continue;
                if (c.rel === 'formula' && !/[а-яёa-z]{4,}/i.test(obj)) continue;
                const conf = c.rel === 'is_a' || c.rel === 'part_of' || c.rel === 'has_part' ? 0.7 : 0.55;
                insClaim.run(book, s.n, s.page, subj, String(c.rel), obj, note, quote, conf, MODEL, `book-${book}`, 'new', now());
                if (c.rel === 'is_a') insTerm.run(book, subj, subj, note || quote, obj, null, s.n, s.page, quote, 'new', now());
                facts++;
            }
            for (const s of batch) mark.run(book, s.n);
        });
        process.stderr.write(`\r${i + batch.length}/${rows.length} предложений, знаний ${facts}`);
    }
    process.stderr.write('\n');
    console.log(`прочитано: вызовов ${calls}, знаний ${facts}`);
}

// --- проверка знаний: подтверждает ли цитата утверждение (второй проход, пачками по 12) ---
const VERIFY_SYSTEM = 'Ты строго проверяешь знания, выписанные из учебника. У каждого пункта есть цитата-источник. '
    + 'Ответ — только JSON-массив {"n": номер, "ok": true|false, "why": "кратко"}. '
    + 'Правила проверки: 1) цитата прямо подтверждает утверждение; 2) направление верное — из «X называют Y» следует '
    + '«X — это Y» (X is_a Y), а не наоборот; из «состоит из» — has_part, из «входит в состав» — part_of; '
    + '3) род — существительное (прибор, растение, ткань), а не признак (простой, параллельное) и не название вида; '
    + '4) свойство — это качество, а не вид и не часть. Если сомневаешься или цитата повреждена — ok=false.';

const REL_RU = { is_a: '— это (вид)', part_of: 'входит в', has_part: 'состоит из', made_of: 'делают из', used_for: 'служит для', has_prop: 'имеет свойство', has_quality: 'имеет качество', measured_in: 'измеряется в', formula: 'формула', lives_in: 'живёт в', eats: 'питается' };

async function verify(bookOpt = null) {
    ensureSchema();
    const book = bookOpt ?? arg('book', null);
    const limit = Number(arg('limit', '0')) || 100000;
    const rows = db.prepare(`SELECT * FROM rita_book_claim WHERE status = 'new' ${book ? 'AND book = ?' : ''} ORDER BY id LIMIT ?`)
        .all(...(book ? [book, limit] : [limit]));
    if (!rows.length) { console.log('проверять нечего'); return; }
    const size = 12;
    const setOk = db.prepare("UPDATE rita_book_claim SET confidence = 0.9 WHERE id = ?");
    const setBad = db.prepare("UPDATE rita_book_claim SET status = 'rejected', why = 'проверка: цитата не подтверждает' WHERE id = ?");
    let okCount = 0, bad = 0;
    for (let i = 0; i < rows.length; i += size) {
        const batch = rows.slice(i, i + size);
        const text = batch.map((c, k) => `${k + 1}. ${c.subject} ${REL_RU[c.rel] ?? c.rel} ${c.object}. Цитата: «${c.quote}»`).join('\n');
        let list = [];
        try { list = parseJson(await askRaw(VERIFY_SYSTEM, text, 700)); } catch (e) { console.error('сбой проверки:', e.message); continue; }
        const verdict = new Map();
        for (const v of list) if (v && v.n) verdict.set(Number(v.n), v);
        tx(() => {
            for (let k = 0; k < batch.length; k++) {
                const v = verdict.get(k + 1);
                if (!v) continue;
                if (v.ok) { setOk.run(batch[k].id); okCount++; }
                else { setBad.run(batch[k].id); bad++; }
            }
        });
        process.stderr.write(`\rпроверено ${Math.min(i + size, rows.length)}/${rows.length}: верно ${okCount}, отклонено ${bad}`);
    }
    process.stderr.write('\n');
    console.log(`проверка: подтверждено ${okCount}, отклонено ${bad}`);
}

// Убрать из картины мира всё, что Рита взяла из книги: свои вставки (метка alice:book:<книга>:…) удаляются,
// знания возвращаются в состояние new — после проверки их можно перенести заново, уже отобранные.
// --- восстановление связи: если проверка отклонила тип связи, но понятия и цитата верны,
// спрашиваем модель заново — какое отношение цитата утверждает на самом деле. ---
const REPAIR_SYSTEM = 'Ты восстанавливаешь связь между двумя понятиями по цитате из учебника. '
    + 'Ответ — только JSON-массив {"n": номер, "rel": "...", "why": "кратко"}. rel — одно из: is_a, part_of, has_part, made_of, used_for, '
    + 'has_prop, has_quality, measured_in, lives_in, eats, none. is_a — «X — это Y» (X вид Y); part_of — X входит в Y; '
    + 'has_part — X состоит из Y; made_of — X сделан из Y; used_for — X служит для Y; has_prop/has_quality — свойство; '
    + 'measured_in — единица измерения; lives_in — X живёт в Y; eats — X питается Y. '
    + 'Если цитата не про эти два понятия или связи нет — rel: "none".';

async function repair(bookOpt = null) {
    ensureSchema();
    const book = bookOpt ?? arg('book', null);
    const rows = db.prepare(`SELECT * FROM rita_book_claim WHERE status = 'rejected'
        AND (why LIKE 'проверка:%' OR why = 'обратное направление уже известно Рите')
        ${book ? 'AND book = ?' : ''} ORDER BY id`).all(...(book ? [book] : []));
    if (!rows.length) { console.log('чинить нечего'); return; }
    const ALLOWED = new Set(['is_a', 'part_of', 'has_part', 'made_of', 'used_for', 'has_prop', 'has_quality', 'measured_in', 'lives_in', 'eats']);
    const setFixed = db.prepare("UPDATE rita_book_claim SET rel = ?, confidence = 0.85, status = 'new', why = NULL WHERE id = ?");
    const setReview = db.prepare("UPDATE rita_book_claim SET status = 'review', why = 'проверка сомневается в связи' WHERE id = ?");
    const setNone = db.prepare("UPDATE rita_book_claim SET why = 'проверка: связи нет' WHERE id = ?");
    let fixed = 0, review = 0, none = 0;
    for (let i = 0; i < rows.length; i += 12) {
        const part = rows.slice(i, i + 12);
        const text = part.map((c, k) => `${k + 1}. «${c.subject}» и «${c.object}». Цитата: «${c.quote}»`).join('\n');
        let list = [];
        try { list = parseJson(await askRaw(REPAIR_SYSTEM, text, 700)); } catch (e) { console.error('сбой починки:', e.message); continue; }
        const byN = new Map();
        for (const v of list) if (v && v.n) byN.set(Number(v.n), v);
        tx(() => {
            for (let k = 0; k < part.length; k++) {
                const c = part[k];
                const v = byN.get(k + 1);
                if (!v || !v.rel) continue;
                const rel = String(v.rel);
                if (rel === 'none' || !ALLOWED.has(rel)) { setNone.run(c.id); none++; }
                else if (rel === c.rel) { setReview.run(c.id); review++; }
                else { setFixed.run(rel, c.id); fixed++; }
            }
        });
        process.stderr.write(`\rпочинка ${Math.min(i + 12, rows.length)}/${rows.length}: исправлено ${fixed}, на проверку ${review}, без связи ${none}`);
    }
    process.stderr.write('\n');
    console.log(`починка: исправлено ${fixed}, на проверку человеку ${review}, без связи ${none}`);
}

// --- подтверждение спорных без модели: связь должна быть прямо выражена в цитате словами связи. ---
const REL_PAT = {
    part_of: /входит в состав|входит в|является частью|часть (?:чего|какого)|в составе/i,
    has_part: /состоит из|включает в себя|имеет в своём составе|слагается из/i,
    made_of: /делают из|сделан из|изготовляют из|изготовлен из|построен из/i,
    used_for: /служит для|используют для|используется для|применяют для|употребляют для|нужен для/i,
    has_prop: /имеет|обладает|отличается|характеризуется|зависит от/i,
    has_quality: /имеет|обладает|отличается|характеризуется/i,
    measured_in: /измеряют|измеряется|выражают в|выражается в/i,
    lives_in: /живёт в|живет в|обитает|водится|встречается в|распространён|распространен/i,
    eats: /питается|кормится|поедает|поедает|употребляет в пищу/i,
    is_a: /называют|называется|это |представляет собой/i,
};

function confirm(bookOpt = null) {
    ensureSchema();
    const book = bookOpt ?? arg('book', null);
    const rows = db.prepare(`SELECT c.*, s.text AS sent_text FROM rita_book_claim c
        JOIN rita_book_sentence s ON s.book = c.book AND s.n = c.sentence
        WHERE c.status = 'review' ${book ? 'AND c.book = ?' : ''} ORDER BY id`).all(...(book ? [book] : []));
    if (!rows.length) { console.log('подтверждать нечего'); return; }
    const setOk = db.prepare("UPDATE rita_book_claim SET status = 'new', confidence = 0.8, why = NULL WHERE id = ?");
    let ok = 0;
    tx(() => {
        for (const c of rows) {
            const pat = REL_PAT[c.rel];
            if (!pat) continue;
            if (!pat.test(c.quote)) continue;
            const s = norm(c.subject), o = norm(c.object), q = norm(c.quote);
            const sStem = s.split(' ')[0].slice(0, 4), oStem = o.split(' ')[0].slice(0, 4);
            if (sStem.length >= 4 && !q.includes(sStem)) continue;
            if (oStem.length >= 4 && !q.includes(oStem)) continue;
            setOk.run(c.id);
            ok++;
        }
    });
    console.log(`подтверждено по словам связи: ${ok} из ${rows.length}`);
}

function clean(bookOpt = null) {
    ensureSchema();
    const book = bookOpt ?? arg('book', null);
    if (!book) { console.log('нужна книга: --book=id'); return; }
    const like = `alice:book:${book}:%`;
    tx(() => {
        db.prepare('DELETE FROM rita_essence WHERE source LIKE ?').run(like);
        db.prepare('DELETE FROM rita_relation WHERE source LIKE ?').run(like);
        db.prepare('DELETE FROM rita_book_sync WHERE book = ?').run(book);
        db.prepare("UPDATE rita_book_claim SET status = 'new' WHERE book = ? AND status = 'linked'").run(book);
    });
    console.log(`убрано из картины мира: ${book}`);
}

// --- перенос в картину мира Риты ---
const REL_OK = new Set(['part_of', 'has_part', 'made_of', 'used_for', 'has_quality', 'measured_in', 'has_prop', 'lives_in', 'eats']);

// Правила до модели: то, что можно проверить без Алисы, проверяем здесь — дешевле и не ошибается.
const ADJ = /(ый|ий|ой|ая|ое|ые|ого|ому|ым|ыми|ых|ее|ей)$/i;
function ruleReject(c) {
    const s = norm(c.subject), o = norm(c.object);
    if (!s || !o) return 'пустое понятие';
    if (s === o) return 'тавтология';
    if (o.includes(s) || s.includes(o)) return 'тавтология';
    if (c.rel === 'is_a') {
        const last = c.object.trim().split(/\s+/).pop().toLowerCase();
        if (ADJ.test(last)) return 'род назван признаком';
    }
    const stem = s.split(' ')[0].slice(0, 4);
    if (stem.length >= 4 && !norm(c.quote).includes(stem)) return 'цитата не называет понятие';
    if (c.rel === 'formula' && !/\d/.test(c.quote)) return 'в цитате нет формулы';
    // Цитата должна быть в самом предложении книги, а не придумана: не меньше половины слов цитаты
    // (длиннее трёх букв) обязаны найтись в тексте предложения. Это ловит выдуманные и склеенные цитаты.
    if (c.sent_text) {
        const words = norm(c.quote).split(' ').filter((w) => w.length > 3);
        if (words.length >= 3) {
            const t = norm(c.sent_text);
            const hit = words.filter((w) => t.includes(w)).length / words.length;
            if (hit < 0.5) return 'цитаты нет в тексте книги';
        }
    }
    return null;
}

async function sync(bookOpt = null) {
    ensureSchema();
    const book = bookOpt ?? arg('book', null);
    const min = Number(arg('min', '0.4'));
    const limit = Number(arg('limit', '500'));
    const rows = db.prepare(`SELECT c.*, s.kind AS sent_kind, s.text AS sent_text FROM rita_book_claim c
        JOIN rita_book_sentence s ON s.book = c.book AND s.n = c.sentence
        WHERE c.status IN ('new', 'pending') AND c.confidence >= ? ${book ? 'AND c.book = ?' : ''}
        ORDER BY c.confidence DESC, c.id LIMIT ?`)
        .all(...(book ? [min, book, limit] : [min, limit]));
    if (!rows.length) { console.log('переносить нечего'); return; }
    const call = fillHelper(DB, { ...process.env });
    const cache = new Map();
    const lookup = async (name) => {
        const k = String(name).toLowerCase().trim();
        if (cache.has(k)) return cache.get(k);
        let r = null;
        try { r = await call('lookup', { name: String(name) }); } catch (e) { r = null; }
        const id = r && r.id ? r.id : null;
        cache.set(k, id);
        return id;
    };
    const titleOf = new Map(db.prepare('SELECT id, title FROM rita_book').all().map((r) => [r.id, r.title]));
    const insEssence = db.prepare("INSERT INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES (?, ?, 'told', 'told', '', ?, ?)");
    const insRel = db.prepare("INSERT OR IGNORE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES (?, ?, ?, NULL, ?, 'self', ?, ?)");
    const insSync = db.prepare('INSERT OR IGNORE INTO rita_book_sync (item, book, concept, at) VALUES (?,?,?,?)');
    const mark = db.prepare("UPDATE rita_book_claim SET status = 'linked' WHERE id = ?");
    let linked = 0, skipped = 0;

    const rejectStmt = db.prepare("UPDATE rita_book_claim SET status = 'rejected', why = ? WHERE id = ?");
    const reject = (c, why) => { try { tx(() => rejectStmt.run(why, c.id)); } catch { /* останется new */ } skipped++; };
    const pendingStmt = db.prepare("UPDATE rita_book_claim SET status = 'pending', why = ? WHERE id = ?");
    const pending = (c, why) => { try { tx(() => pendingStmt.run(why, c.id)); } catch { /* останется new */ } skipped++; };
    for (const c of rows) {
        const why = ruleReject(c);
        if (why) { reject(c, why); continue; }
        const subj = await lookup(c.subject);
        // Понятия нет в картине мира — не выбрасываем: ждём, пока alice-fill заведёт понятие, и повторим.
        if (!subj) { pending(c, 'понятия нет в картине мира'); continue; }
        const src = `alice:book:${c.book}:${c.sentence}`;
        const title = titleOf.get(c.book) ?? c.book;
        const note = c.quote ? `«${c.quote}» — ${title}, с. ${c.page}` : `${c.note_ru} — ${title}, с. ${c.page}`;
        const n = (db.prepare('SELECT COALESCE(MAX(n), 0) m FROM rita_essence WHERE concept = ?').get(subj).m) + 1;
        const item = `essence:${subj}|${n}`;
        if (!db.prepare('SELECT 1 FROM rita_book_sync WHERE item = ?').get(item)) {
            try {
                tx(() => {
                    insEssence.run(subj, n, note.slice(0, 2000), src);
                    insSync.run(item, c.book, subj, now());
                });
                linked++;
            } catch (e) { skipped++; }
        }
        if (REL_OK.has(c.rel) && c.object) {
            const obj = await lookup(c.object);
            if (obj && obj !== subj) {
                const opp = c.rel === 'part_of' ? 'has_part' : c.rel === 'has_part' ? 'part_of' : null;
                const known = (a, r, b) => db.prepare('SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?').get(a, r, b);
                if (opp && known(obj, opp, subj)) { reject(c, 'обратное направление уже известно Рите'); continue; }
                if (known(subj, c.rel, obj)) { mark.run(c.id); continue; }
                const k = (db.prepare('SELECT COUNT(*) c FROM rita_relation WHERE subj = ? AND rel = ?').get(subj, c.rel).c) + 1;
                const item2 = `rel:${subj}|${c.rel}|${obj}`;
                if (!db.prepare('SELECT 1 FROM rita_book_sync WHERE item = ?').get(item2)) {
                    try {
                        tx(() => {
                            insRel.run(subj, c.rel, obj, k, src, 'b_' + createHash('sha1').update(c.book).digest('hex').slice(0, 10));
                            insSync.run(item2, c.book, subj, now());
                        });
                        linked++;
                    } catch (e) { skipped++; }
                }
            } else if (!obj) {
                // Объекта связи Рита ещё не знает: рассказ (цитата) остаётся, связь не пишем.
                try { tx(() => db.prepare("UPDATE rita_book_claim SET why = 'связь без объекта (нет в картине мира)' WHERE id = ?").run(c.id)); } catch { /* не критично */ }
            }
        }
        mark.run(c.id);
    }
    call.close?.();
    console.log(`перенесено в картину мира: ${linked}, отклонено/пропущено: ${skipped}`);
}

// --- заведение понятий, которых Рита ещё не знает: только через помощника Риты (write) и только с проверенным родом. ---
async function grow(bookOpt = null) {
    ensureSchema();
    const book = bookOpt ?? arg('book', null);
    const limit = Number(arg('limit', '60'));
    const call = fillHelper(DB, { ...process.env });
    const lookup = async (name) => {
        try { const r = await call('lookup', { name: String(name) }); return r && r.id ? r.id : null; } catch { return null; }
    };
    const domainOf = async (id) => {
        try { const d = await call('domain_of', { id }); return Array.isArray(d) && d[0] ? d[0].id : null; } catch { return null; }
    };
    const subjects = db.prepare(`SELECT DISTINCT subject FROM rita_book_claim WHERE status = 'pending'
        ${book ? 'AND book = ?' : ''} ORDER BY subject LIMIT ?`).all(...(book ? [book, limit] : [limit]));
    if (!subjects.length) { console.log('заводить нечего'); call.close?.(); return; }
    let made = 0, skipped = 0;
    for (const { subject } of subjects) {
        const claims = db.prepare("SELECT * FROM rita_book_claim WHERE subject = ? AND status IN ('pending','new','linked','review')").all(subject);
        // Род берём только из подтверждённой связи is_a, чей род уже есть в картине мира.
        let genus = null;
        for (const c of claims.filter((x) => x.rel === 'is_a')) {
            const g = await lookup(c.object);
            if (g) { genus = g; break; }
        }
        if (!genus) { skipped++; continue; }
        const domain = await domainOf(genus);
        if (!domain) { skipped++; continue; }
        const links = [];
        for (const c of claims) {
            if (!REL_OK.has(c.rel)) continue;
            const o = await lookup(c.object);
            if (o && o !== genus) links.push([c.rel, o]);
        }
        const texts = claims.map((c) => c.quote).filter(Boolean).slice(0, 3);
        let base = slug(subject).replace(/-/g, '_').replace(/^[^a-z]/, 'b_$&').slice(0, 32);
        if (base.length < 3) base = `${base}_word`.slice(0, 32);
        let res = null;
        for (const id of [base, `${base}_2`, `${base}_3`]) {
            try { res = await call('write', { name: subject, id, genus, domain, links, text: texts.join(' '), run: `book-${book ?? 'all'}` }); } catch (e) { res = { ok: false, errors: [e.message] }; }
            if (res && res.ok) break;
            if (!/занят/.test(String(res?.errors?.join(' ')))) break;
        }
        if (res && res.ok) { made++; process.stderr.write(`\rзаведено ${made}: ${subject} (${res.id})`); }
        else { skipped++; process.stderr.write(`\rпропущено: ${subject}: ${(res?.errors ?? []).join('; ').slice(0, 90)}\n`); }
    }
    call.close?.();
    process.stderr.write('\n');
    console.log(`заведено понятий: ${made}, пропущено: ${skipped}`);
}

// --- очередь новых понятий для alice-fill.mjs ---
function queue() {
    ensureSchema();
    const book = arg('book', null);
    const limit = Number(arg('limit', '200'));
    const rows = db.prepare(`SELECT DISTINCT subject FROM rita_book_claim WHERE status IN ('new', 'pending') ${book ? 'AND book = ?' : ''} LIMIT ?`).all(...(book ? [book, limit] : [limit]));
    const dir = path.join(ROOT, 'Rita/var/lab/fill');
    mkdirSync(dir, { recursive: true });
    const file = path.join(dir, 'books-queue.txt');
    writeFileSync(file, rows.map((r) => r.subject).join('\n') + '\n');
    console.log(`очередь новых понятий: ${rows.length} → ${file}`);
    console.log(`запуск: node Rita/tools/alice-fill.mjs --queue=${file}`);
}

// --- пакет: папка книг подряд, с продолжением после остановки ---
const BOOK_EXT = new Set(['.pdf', '.djvu', '.txt', '.fb2', '.md']);

function walk(dir, out = []) {
    for (const e of readdirSync(dir, { withFileTypes: true })) {
        const p = path.join(dir, e.name);
        if (e.isDirectory()) walk(p, out);
        else if (BOOK_EXT.has(path.extname(e.name).toLowerCase())) out.push(p);
    }
    return out;
}

async function batch(dir) {
    ensureSchema();
    const files = walk(dir).sort();
    const limit = Number(arg('limit', '0')) || files.length;
    const logDir = path.join(ROOT, 'Rita/var/lab/books');
    mkdirSync(logDir, { recursive: true });
    const log = (s) => { const line = `${now()}\t${s}`; writeFileSync(path.join(logDir, 'run.log'), line + '\n', { flag: 'a' }); console.log(line); };
    let done = 0;
    for (const f of files.slice(0, limit)) {
        const base = path.basename(f).replace(/\.[^.]+$/, '');
        const id = slug(base);
        const known = db.prepare('SELECT 1 FROM rita_book WHERE id = ?').get(id);
        if (known && db.prepare('SELECT 1 FROM rita_book_claim WHERE book = ? LIMIT 1').get(id)) { log(`уже прочитана: ${base}`); continue; }
        try {
            const bookId = known ? id : addBook(f);
            prepareSentences(bookId);
            await readBook(bookId, 'definition');
            if (arg('full', '')) await readBook(bookId, 'text');
            await verify(bookId);
            await sync(bookId);
            done++;
            log(`готова: ${bookId}`);
        } catch (e) { log(`сбой: ${base}: ${e.message}`); }
    }
    log(`итого книг обработано: ${done}`);
}

// Выборка для ручной проверки точности + покрытие книги (сколько предложений прочитано).
function measure() {
    ensureSchema();
    const n = Number(arg('n', '25'));
    const book = arg('book', null);
    const rows = db.prepare(`SELECT * FROM rita_book_claim WHERE status = 'linked' ${book ? 'AND book = ?' : ''} ORDER BY random() LIMIT ?`)
        .all(...(book ? [book, n] : [n]));
    for (const r of rows) console.log(`#${r.id} [${r.book} с.${r.page}] ${r.subject} — ${r.rel} — ${r.object}\n    цитата: ${r.quote}`);
    const cov = db.prepare("SELECT book, count(*) s, sum(status='read') r FROM rita_book_sentence GROUP BY book").all();
    console.log('\nпокрытие предложений:');
    for (const c of cov) console.log(`  ${c.book}: прочитано ${c.r} из ${c.s}`);
}

// Сплошная проверка уже перенесённого: каждое знание сверяется с текстом книги и правилами.
// Ничего не меняет. Нарушения лечатся так: clean --book=<id>, затем sync --book=<id>.
function audit() {
    ensureSchema();
    const rows = db.prepare(`SELECT c.*, s.text AS sent_text FROM rita_book_claim c
        JOIN rita_book_sentence s ON s.book = c.book AND s.n = c.sentence
        WHERE c.status = 'linked'`).all();
    let bad = 0;
    const reasons = new Map();
    const list = [];
    for (const c of rows) {
        const why = ruleReject(c);
        if (!why) continue;
        bad++;
        reasons.set(why, (reasons.get(why) ?? 0) + 1);
        list.push([c.id, why, c]);
    }
    console.log(`связанных знаний: ${rows.length}, нарушений: ${bad}, чисто: ${rows.length - bad}`);
    for (const [w, n] of [...reasons].sort((a, b) => b[1] - a[1])) console.log(`  ${w}: ${n}`);
    for (const [id, w, c] of list.slice(0, 20)) console.log(`  #${id} [${c.book} с.${c.page}] ${c.subject} — ${c.rel} — ${c.object}: ${w}`);
    if (bad) console.log('лечение: clean --book=<книга>, затем sync --book=<книга>');
}

function report() {
    ensureSchema();
    const rows = db.prepare("SELECT book, count(*) n, sum(status='linked') linked, sum(status='rejected') rej, sum(status='pending') pend, sum(status='review') rev, sum(status='new') fresh FROM rita_book_claim GROUP BY book ORDER BY n DESC").all();
    console.log('книга\tвсего\tперенесено\tотклонено\tждут понятия\tна проверку\tне проверено');
    for (const r of rows) console.log(`${r.book}\t${r.n}\t${r.linked}\t${r.rej}\t${r.pend}\t${r.rev}\t${r.fresh}`);
    const why = db.prepare("SELECT why, count(*) c FROM rita_book_claim WHERE status = 'rejected' GROUP BY why ORDER BY c DESC").all();
    if (why.length) {
        console.log('\nпричины отказа:');
        for (const w of why) console.log(`  ${w.why}: ${w.c}`);
    }
    const s = db.prepare("SELECT count(*) n FROM rita_essence WHERE source LIKE 'alice:book:%'").get();
    const r = db.prepare("SELECT count(*) n FROM rita_relation WHERE source LIKE 'alice:book:%'").get();
    console.log(`\nв картине мира: рассказов ${s.n}, связей ${r.n}`);
}

function stats() {
    ensureSchema();
    const q = (s, ...p) => db.prepare(s).get(...p);
    const books = q('SELECT count(*) c FROM rita_book');
    const pages = q('SELECT count(*) c, COALESCE(SUM(chars),0) ch FROM rita_book_page');
    const sents = q('SELECT count(*) c FROM rita_book_sentence');
    const claims = q('SELECT count(*) c FROM rita_book_claim');
    const terms = q('SELECT count(*) c FROM rita_book_term');
    const linked = q("SELECT count(*) c FROM rita_book_claim WHERE status = 'linked'");
    const synced = q('SELECT count(*) c FROM rita_book_sync');
    console.log(`книг: ${books.c}, страниц: ${pages.c} (${Math.round(pages.ch / 1000)} тыс. знаков)`);
    console.log(`предложений: ${sents.c}, знаний: ${claims.c}, понятий с определением: ${terms.c}`);
    console.log(`перенесено в картину мира: ${linked.c} знаний, ${synced.c} записей`);
    const top = db.prepare('SELECT book, count(*) c FROM rita_book_claim GROUP BY book ORDER BY c DESC LIMIT 5').all();
    for (const t of top) console.log(`  ${t.book}: ${t.c}`);
}

try {
    if (cmd === 'add') { addBook(process.argv[3] ?? arg('file', '')); }
    else if (cmd === 'read') {
        const book = arg('book', null) ?? db.prepare('SELECT id FROM rita_book ORDER BY rowid DESC LIMIT 1').get()?.id;
        ensureSchema();
        prepareSentences(book);
        await readBook(book);
    } else if (cmd === 'sync') await sync();
    else if (cmd === 'verify') await verify();
    else if (cmd === 'repair') await repair();
    else if (cmd === 'confirm') await confirm();
    else if (cmd === 'grow') await grow();
    else if (cmd === 'clean') clean();
    else if (cmd === 'batch') await batch(process.argv[3] ?? arg('dir', ''));
    else if (cmd === 'queue') queue();
    else if (cmd === 'report') report();
    else if (cmd === 'audit') audit();
    else if (cmd === 'measure') measure();
    else if (cmd === 'stats') stats();
    else console.log(readFileSync(new URL(import.meta.url).pathname, 'utf8').split('\n').slice(1, 12).join('\n').replace(/^\/\/ ?/gm, ''));
} catch (e) {
    console.error('ошибка:', e.message);
    process.exit(1);
}
