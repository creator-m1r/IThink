/**
 * Рита — своя локальная модель МИР 4D: рассуждение любой языковой модели или короткая команда человека и агента →
 * точные команды ядра САПР. Не нейросеть-«чёрный ящик», а сортировщик на базе данных: знания, ход разбора и веса — в
 * таблицах (Rita/kb/*.sql → MySQL на сервере, снимок Rita/snapshot/kb.json в сборках), вычисление — здесь, в
 * JavaScript: одно ядро для сайта, приложения и телефона.
 *
 *   createRita(snapshot, { learned }) → rita
 *     sort(text, { scene, trace })   — фраза → команды RCL (rita-sort.mjs)
 *     compile(commands, context)     — команды → операции ядра B-Rep (rita-compile.mjs)
 *     parse(rcl), format(commands)   — запись команд (rita-rcl.mjs): агент может писать RCL прямо
 *     product(text), engineer(cmds)  — изделие по схеме и инженерная проверка плана (rita-engineer.mjs)
 *     assess(cmds)                   — оценка конструкции: устойчивость, детали друг в друге (советы)
 *     understand(text, context)      — sort + compile + уверенность: можно ли строить без языковой модели
 *     learn(examples)                — дообучение весов по примерам (rita-learn.mjs)
 *     learnProduct, ask, answer,     — самообучение (rita-mind.mjs): изделие из постройки, вопросы, ответы, оценка опыта
 *     research                       — Рита ищет знание сама (rita-research.mjs): источник → выписка → предложение
 *     reflect
 *   loadRita({ fetchImpl, urls })  — загрузить снимок базы (сервер — свежие общие веса, иначе файл сборки).
 */
import { createKb } from './rita-kb.mjs';
import { sortText } from './rita-sort.mjs';
import { compileCommands } from './rita-compile.mjs';
import { withLibrary, preferLibrary } from './rita-library.mjs';
import { parseRcl, formatCommands, formatCommand } from './rita-rcl.mjs';
import { productOf, engineer, assess, photoPhrase, composeProducts } from './rita-engineer.mjs';
import { learnExamples } from './rita-learn.mjs';
import { generalizeProduct, inquire, answerToProduct, reflect, objectWord } from './rita-mind.mjs';
import { research, cleanSource } from './rita-research.mjs';
import { createRitaModes } from './rita-modes.mjs';
import { funnelPlan } from './rita-funnel.mjs';
import * as project from './rita-project.mjs';
import * as semantics from './rita-understand.mjs';
import * as context from './rita-context.mjs';
import * as experiment from './rita-experiment.mjs';
import * as journal from './rita-journal.mjs';
import * as freedom from './rita-freedom.mjs';
import * as review from './rita-review.mjs';
import { evidenceReport, reportSummary } from './rita-report.mjs';
import * as compute from './rita-compute.mjs';
import { runNight, runResearch } from './rita-coordinator.mjs';
import * as session from './rita-session.mjs';
import { searchExperience, matchesQuery, checkApplicability } from './rita-resolver.mjs';
import { createIdbContextStore } from './rita-context-idb.mjs';
import { observeProject, feedFreedom } from './rita-observe.mjs';
import { createFreedomLoop, freedomTick } from './rita-freedom-loop.mjs';
import { synthesize, synthesizeFromText, TRANSFORMS, createLayers, layerOps } from './rita-synthesize.mjs';
import * as outbox from './rita-outbox.mjs';
import { proposeAlternatives, proposalToOpportunity, STRATEGIES } from './rita-alternatives.mjs';
import * as selfReview from './rita-selfreview.mjs';
import * as sessionController from './rita-session-controller.mjs';
import { meaningDistribution, guessWord, rankUnknown, buildCooccurrence, lexicalSimilarity, evaluateGuesser, learningProposal, applyLearningProposal, proposalsFromUnknown } from './rita-guess.mjs';
import { readPdf, openPdf, defaultInflate } from './rita-pdf.mjs';
import { linesFromItems, buildBook, extractKnowledge, bookToMarkdown } from './rita-book.mjs';
import { bookToDocx, docxToText } from './rita-docx.mjs';
import { createShelf, restoreShelf, applyToProduct, proposalPhrase } from './rita-shelf.mjs';
import * as font from './rita-font.mjs';
import * as raster from './rita-raster.mjs';
import * as talk from './rita-talk.mjs';

export const RITA_SNAPSHOT_URLS = Object.freeze(['/api/v1/rita/kb', '/Rita/snapshot/kb.json']);

/**
 * Что Рита не поняла и как ей помочь — для рассуждающей модели и агента, работающих с ней в паре:
 *   gaps         — { unknown: незнакомые слова, unplaced: числа без места, incomplete: команды без обязательного,
 *                    doubtful: сомнение между командами, design: задача на проектирование };
 *   instructions — строки по-русски: что не так и как написать (образцы фраз из базы знаний);
 *   teach        — шаблон примера для cad_rita_teach: фраза → команды RCL (что Рита поняла, поправить и отправить).
 */
export function gapReport(u, kb) {
  const title = (cmd) => kb.commands.get(cmd)?.title_ru ?? cmd;
  const example = (cmd) => kb.commands.get(cmd)?.example_ru ?? null;
  const gaps = { unknown: u.unknown ?? [], unplaced: (u.unusedValues ?? []).map((v) => ({ text: v.text, clause: v.clause })), incomplete: [], doubtful: [], design: (u.reasons ?? []).some((r) => r.startsWith('задача на проектирование')), guesses: [] };
  if (gaps.unknown.length && kb) { gaps.guesses = rankUnknown(gaps.unknown, { kb }).filter((g) => g.best); gaps.learning = gaps.unknown.map((w) => learningProposal(w, { kb })).filter(Boolean); }
  const lines = [];
  for (const c of u.commands ?? []) {
    const C = kb.commands.get(c.cmd);
    if (c.missing?.length) {
      const need = c.missing.map((g) => C.slots.filter((s) => s.need === g).map((s) => s.title_ru).join(' или '));
      gaps.incomplete.push({ cmd: c.cmd, clause: c.clause, missing: need });
      lines.push(`«${c.clause}»: у команды «${title(c.cmd)}» не хватает: ${need.join('; ')}. Образец: «${example(c.cmd)}».`);
    }
    if (c.margin !== undefined && c.margin < kb.param('confident_margin', 1.5) && c.alt?.length) {
      gaps.doubtful.push({ cmd: c.cmd, alt: c.alt[0].cmd, margin: c.margin, clause: c.clause });
      lines.push(`«${c.clause}»: сомневаюсь — «${title(c.cmd)}» или «${title(c.alt[0].cmd)}». Назови команду словом из образца: «${example(c.cmd)}» / «${example(c.alt[0].cmd)}».`);
    }
  }
  for (const r of u.reasons ?? []) if (/размеры без подсказки/.test(r)) lines.push(`${r}. Подпиши размеры: «длина 200, ширина 100, высота 50», «200×100×50» или «Ø40 высотой 120».`);
  if (gaps.unknown.length) {
    lines.push(`Незнакомые слова: ${gaps.unknown.join(', ')}. Если это деталь или действие — замени словом из образцов или научи меня примером (cad_rita_teach).`);
    if (gaps.guesses.length) lines.push(`Возможно, они означают: ${gaps.guesses.map((g) => `${g.word} → «${g.best.concept}» (${Math.round((g.best.p ?? 0) * 100)}%)`).join('; ')}. Подтверди или поправь.`);
    if (gaps.learning?.length) lines.push(`Могу выучить: ${gaps.learning.map((p) => `${p.word} → «${p.concept}» (${Math.round(p.p * 100)}%)`).join('; ')} — подтверди через cad_rita_teach.`);
  }
  for (const v of gaps.unplaced) lines.push(`Число «${v.text}» в «${v.clause}» не знаю куда отнести — подпиши его: «диаметр ${v.text}», «высота ${v.text}», «глубина ${v.text}», «отступ ${v.text}», «шаг ${v.text}».`);
  if (gaps.design) lines.push('Это задача на проектирование: сначала продумай конструкцию и напиши шаги построения — по детали или операции в строке.');
  if (!(u.commands ?? []).length && !gaps.design) lines.push('Не нашла ни одной команды построения. Пиши шаги как в образцах: «Основание — плита 300×200×20», «4 отверстия Ø9 по углам основания с отступом 15».');
  return { gaps, instructions: lines, teach: { tool: 'cad_rita_teach', examples: [{ text: u.text ?? '', expect: u.rcl || '<верные команды RCL, по одной через « ; »>' }] } };
}

/** Текст — уже запись RCL (каждая строка — команда языка с параметрами)? Тогда разбирать нечего. */
export function looksLikeRcl(text, kb) {
  const lines = String(text ?? '').split(/\n|;\s+/).map((l) => l.trim()).filter(Boolean);
  return lines.length > 0 && lines.every((l) => { const [head, ...rest] = l.split(/\s+/); return kb.commands.has(head) && rest.length > 0 && rest.every((p) => /^[a-z0-9]+(=\S+)?$/.test(p)); });
}

export function createRita(snapshot, { learned = [], products = [], check = null } = {}) {
  const kb = createKb(snapshot, { learned, products: [...(snapshot?.products ?? []), ...products] });
  const api = {
    kb,
    version: kb.version,
    /** Переключатель режимов; старые вызовы understand/planWithRita остаются без изменений. */
    modes: null,
    // Изделия библиотеки во фразе («корпус подшипника UCP205», «двигатель габарит 80») — командой part (rita-library.mjs).
    sort: (text, opts = {}) => withLibrary(sortText(text, kb, opts), text, kb),
    compile: (commands, ctx = {}) => compileCommands(commands, { kb, ...ctx }),
    parse: (rcl) => parseRcl(rcl, kb),
    format: (commands) => formatCommands(commands, kb),
    formatOne: (command) => formatCommand(command, kb),
    learn: (examples, opts) => learnExamples(kb, examples, opts),
    /** Изделие во фразе («стол 1200×800, высота 750») → команды по схеме из базы (rita-engineer.mjs) или null. */
    // Типоразмер из библиотеки назван явно («корпус подшипника под 6205», «двигатель габарит 80») — готовое изделие
    // библиотеки точнее схемы: изделие по схеме не строится, разбор даст команду part.
    product: (text, opts = {}) => { const p = productOf(text, kb, opts); return p && preferLibrary(text, p) ? null : p; },
    /** Инженерная проверка плана: ориентация по роли, столешница на ножках, опора → { commands, list, notes, changed }. */
    engineer: (commands, ctx = {}) => engineer(commands, { kb, compile: (cmds) => compileCommands(cmds, { kb, ...ctx }) }),
    // ── Самообучение (rita-mind.mjs, D-32) ──
    /**
     * Выучить изделие из постройки: команды → схема от габарита. remember: true — сразу в базу этого экземпляра (если
     * схема повторяет постройку). → { product, kind, fidelity, scaled, learned } или { error }.
     */
    learnProduct(name, commands, { remember = true, ...opts } = {}) {
      const g = generalizeProduct(name, commands, { kb, compile: (cmds) => compileCommands(cmds, { kb }), ...opts });
      if (g.error) return g;
      return { ...g, learned: remember && g.fidelity ? kb.addProduct(g) : false };
    },
    /** Вопросы Риты по запросу: что это, на что похоже, размеры; что принято само. */
    ask: (text) => inquire(text, api),
    /**
     * Ответ на вопрос «что это» («как табурет, высота 420») → изделие-потомок в базе. source — откуда знание (найденное
     * Ритой в статье, ссылка агента): хранится рядом с изделием. → { product, kind, source? } или null.
     */
    answer(question, text, { source = null } = {}) {
      const x = answerToProduct(question, text, kb);
      if (!x) return null;
      const src = cleanSource(source);
      if (src) {
        x.source = src;
        x.product.help_ru = String(x.product.help_ru ?? '').replace(/\(выучено из ответа: .*\)$/, `(по статье «${src.title || src.url}», ${src.name})`);
      }
      kb.addProduct(x);
      return x;
    },
    /** Найти знание о незнакомом самой: источники → выписка → предложение (ничего не учит). → research() из rita-research.mjs. */
    research: (subject, opts = {}) => research(subject, { kb, ...opts }),
    /** Оценка опыта: что учить, что спросить, чему доверять (то же правило — RitaMind::reflect на сервере). */
    reflect: (records) => reflect(records, kb),
    /** Несколько изделий в одной фразе («рабочее место: стол, стул и тумба») — в ряд. → { items, commands, brief, checks } или null. */
    compose: (text) => composeProducts(text, kb, { compile: (cmds) => compileCommands(cmds, { kb }) }),
    /** Изделие по фото: «стол» + силуэт вида спереди (photoSketch) → фраза с размерами и изделие. → { text, product, … } или null. */
    fromPhoto(text, sketch) { const x = photoPhrase(text, sketch, kb); return x ? { ...x, product: productOf(x.text, kb) } : null; },
    /** Изделие, которое просит человек: { word, known } или null. */
    objectOf: (text) => objectWord(text, kb),
    /** Оценка конструкции: устойчивость, детали друг в друге → [{ id, level, msg, advice }] — советы, не правки. */
    assess: (commands, ctx = {}) => assess(commands, { kb, compile: (cmds) => compileCommands(cmds, { kb, ...ctx }) }),

    /**
     * Общий контракт проекта (rita-project.mjs): ревизии ТЗ и реестр проверок. Один и тот же тип
     * доказательств для auto, modes, codesign и сервера. → project.{createProjectIntent, addRequirement,
     * bumpRequirementsRevision, registerCheck, aggregateChecks, decide, …}.
     */
    project,

    // ── Понимание текста и осмысленные ответы (rita-understand.mjs, аудит §9) ──
    /** Семантический слой: намерение, отрицания, ссылки на сцену, область чисел, противоречия, краткая сводка и вопросы. */
    semantics,

    // ── Исследовательская система и контекстная память (доки 20–22, детерминированные ядра) ──
    /** Контекстные базы, версии, ссылки и resolver (rita-context.mjs). */
    context,
    /** Исследовательский цикл: паспорт, гипотезы, план опыта, выводы (rita-experiment.mjs). */
    experiment,
    /** Журнал событий append-only, checkpoint, хеш-цепочка (rita-journal.mjs). */
    journal,
    /** Система побуждений «Свобода»: возможности, намерения, попытки (rita-freedom.mjs). */
    freedom,
    /** Внутренний проверяющий: замечания, диалог, барьер ревью (rita-review.mjs). */
    review,
    /** Отчёт доказательств: сводит ревизии, проверки, гипотезы и следующий шаг (rita-report.mjs). */
    report: { evidenceReport, reportSummary },
    /** Диспетчер вычислений: аренда, fencing, идемпотентность (rita-compute.mjs, док 20 §3). */
    compute,
    /** Координатор исследования (ночной исполнитель, R3): runNight/runResearch (rita-coordinator.mjs). */
    runNight,
    runResearch,
    /** Сессия «Свободы»: автомат состояний, пауза/стоп (rita-session.mjs, F1). */
    session,
    /** Resolver опыта: поиск применимых карточек по контекстам (rita-resolver.mjs, док 20 §4.6). */
    experience: { search: searchExperience, matchesQuery, checkApplicability },
    /** IndexedDB-хранилище контекстов для браузера (rita-context-idb.mjs): createIdbContextStore(indexedDB). */
    contextIdb: { createStore: createIdbContextStore },
    /** Наблюдатель инициативы: сигналы проекта → возможности «Свободы» (rita-observe.mjs, F2). */
    observe: { project: observeProject, feed: feedFreedom },
    /** Исполнитель «Свободы»: наблюдение → выбор → намерение → попытка → проверка (rita-freedom-loop.mjs, F1–F3). */
    freedomLoop: { create: createFreedomLoop, tick: freedomTick },
    /** Синтез нового: преобразование сущностей и слои (rita-synthesize.mjs). */
    synthesize: { catalog: TRANSFORMS, layers: createLayers, layerOps, run: synthesize, fromText: synthesizeFromText },
    /** Outbox межконтекстных ссылок: идемпотентная доставка, pending не доказательство (rita-outbox.mjs, N4). */
    outbox,
    /** Генератор альтернатив «Свободы»: конечные проверяемые стратегии (rita-alternatives.mjs, N5). */
    alternatives: { strategies: STRATEGIES, propose: proposeAlternatives, toOpportunity: proposalToOpportunity },
    /** Внутренний проверяющий: снимок, детерминированные замечания, test_request (rita-selfreview.mjs, N6). */
    selfReview,
    /** Контроллер сессии: один владелец документа, охрана ревизии, общий маршрут входа (rita-session-controller.mjs, N7). */
    sessionController,
    /** Книги: PDF → текст/картинки → структура книги → Word (rita-pdf/book/docx.mjs, док 24). */
    book: { readPdf, openPdf, defaultInflate, linesFromItems, buildBook, extractKnowledge, bookToMarkdown, bookToDocx, docxToText },
    /** Библиотека книг: поиск с цитатой, знания, применение к изделию предложением (rita-shelf.mjs). */
    shelf: { create: createShelf, restore: restoreShelf, applyToProduct, proposalPhrase },
    /** Рисунок: серое, Оцу/Саувола, компоненты, проекции, наклон, утончение (rita-raster.mjs). */
    raster,
    /** Шрифт TrueType/OpenType: разбор и отрисовка текста в растр (rita-font.mjs). */
    font,
    /** Свободное общение: маршрут реплики и ответ по базе (rita-talk.mjs). */
    talk,
    /** Оценка смысла новых слов: распределение вероятностей по понятиям и сортировка входящих (rita-guess.mjs). */
    meaning: { distribution: meaningDistribution, guess: guessWord, rank: rankUnknown, cooccurrence: buildCooccurrence, similarity: lexicalSimilarity, evaluate: evaluateGuesser, proposeLearning: learningProposal, applyLearning: applyLearningProposal, fromUnknown: proposalsFromUnknown },

    /**
     * Понять запрос без языковой модели: { commands, compiled, confident, reasons, unknown, unusedValues, rcl, trace }.
     * confident — все команды полные, у каждой запас по счёту не меньше param confident_margin, нет непонятых чисел и
     * перевод в операции без ошибок. Иначе запрос идёт рассуждающей модели, а Рита разбирает её ответ.
     */
    understand(text, { bodies = [], operations = [], trace = false } = {}) {
      const rcl = looksLikeRcl(text, kb);
      const sorted = rcl ? { commands: parseRcl(text, kb).commands, unknown: [], unusedValues: [] } : withLibrary(sortText(text, kb, { scene: { bodies }, trace }), text, kb);
      const commands = sorted.commands.filter((c) => c.cmd !== 'none');
      const compiled = compileCommands(commands, { kb, bodies, operations });
      const reasons = [];
      if (!commands.length) reasons.push('нет команд построения');
      if (sorted.intents?.includes('design')) reasons.push('задача на проектирование — нужна рассуждающая модель');
      for (const c of commands) {
        if (c.missing?.length) reasons.push(`${c.cmd}: не хватает ${c.missing.join(', ')}`);
        if (!rcl && c.margin !== undefined && c.margin < kb.param('confident_margin', 1.5)) reasons.push(`${c.cmd}: неуверенно (запас ${c.margin})`);
        // Противоречие: из группы обязательности заполнено больше одного (Ø и резьба сразу).
        const C = kb.commands.get(c.cmd);
        // Размеры новой детали только «по порядку» (без подсказки, знака × или Ø) — догадка, а не понимание.
        // Запись размеров через × (200×150×12, Ø40×120) — явная; догадка — только отдельные числа без подписи.
        const explicit = Object.keys(c.args ?? {}).some((k) => ['vec2', 'vec3', 'steps'].includes(C?.slot.get(k)?.type) || /составное/.test(c.why?.[k] ?? ''));
        const sized = Object.keys(c.args ?? {}).filter((k) => C?.slot.get(k)?.type === 'len' && k !== 'z');
        if (!rcl && C?.kind === 'create' && !explicit && sized.length && sized.every((k) => /^по порядку/.test(c.why?.[k] ?? ''))) reasons.push(`${c.cmd}: размеры без подсказки (${sized.join(', ')}) — догадка`);
        for (const n of C?.needs ?? []) {
          const filled = C.slots.filter((s) => s.need === n && c.args[s.slot] !== undefined && !(n === 'size' && c.cmd === 'box'));
          if (filled.length > 1) reasons.push(`${c.cmd}: сразу ${filled.map((s) => s.slot).join(' и ')}`);
        }
      }
      if (sorted.unusedValues.length) reasons.push(`непонятые числа: ${sorted.unusedValues.map((v) => v.text).join(', ')}`);
      for (const e of compiled.errors) reasons.push(`${e.cmd}: ${e.message}`);
      const out = { text, commands, compiled, confident: !reasons.length, reasons, unknown: sorted.unknown, unusedValues: sorted.unusedValues,
        rcl: formatCommands(commands, kb), direct: rcl, ...(trace ? { trace: sorted.clauses } : {}) };
      if (!out.confident) Object.assign(out, gapReport(out, kb));
      return out;
    },
  };
  api.modes = createRitaModes({ mode: 'flow', flow: (input, ctx = {}) => funnelPlan(input, { ...ctx, rita: api, kb, check: ctx.check ?? check }) });
  return api;
}

/** Загрузить снимок базы: первый ответивший адрес (сервер отдаёт свежие общие веса, файл сборки — всегда). */
export async function loadRita({ fetchImpl = globalThis.fetch?.bind(globalThis), urls = RITA_SNAPSHOT_URLS, learned = [], products = [] } = {}) {
  let lastErr = null;
  for (const url of urls) {
    try {
      const r = await fetchImpl(url, { credentials: 'same-origin', headers: { Accept: 'application/json' } });
      if (!r.ok) { lastErr = new Error(`${url}: ${r.status}`); continue; }
      const snap = await r.json();
      if (snap?.format !== 'rita-kb/1' && snap?.format !== 'rita1-kb/1') { lastErr = new Error(`${url}: не снимок базы Риты`); continue; }
      return createRita(snap, { learned: [...(snap.learned ?? []), ...learned], products });
    } catch (err) { lastErr = err; }
  }
  throw lastErr ?? new Error('База знаний Риты не загрузилась');
}
