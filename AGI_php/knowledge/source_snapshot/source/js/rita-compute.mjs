/**
 * Рита — диспетчер вычислений (compute broker, док 20 §3; граница доверия — аудит 26/27, N2).
 *
 * Координатор выдаёт данные для фиксированного `toolId + version`, а не произвольный код. Аренда (lease)
 * с heartbeat и fencing-токеном: срок, executor и epoch проверяются непосредственно при завершении, даже
 * если фоновый уборщик не запускался. Выход проверяется по размеру и схеме; строгие числа не приводятся
 * из null/строк. Результат «computed» — ещё не принят: приём только после независимой проверки (verifier).
 *
 *   createComputeBroker()           — реестр заданий и инструментов.
 *   registerTool / submitJob         — разрешённый инструмент и задание с валидацией входа.
 *   leaseJob / heartbeat / expire    — аренда с capabilities, монотонным epoch и восстановлением.
 *   completeJob / acceptJob          — результат → computed → accepted/rejected (срок, размер, схема).
 *   cancelJob / jobStatuses          — отмена и наблюдаемые статусы.
 */
import { digestOf } from './rita-context.mjs';

export const JOB_STATUS = Object.freeze(['queued', 'leased', 'running', 'computed', 'verifying', 'accepted', 'rejected', 'cancelled', 'expired', 'retryable', 'blocked']);

const copy = (x) => (x == null ? null : JSON.parse(JSON.stringify(x)));
const nowMs = () => Date.now();
let seq = 0;
const id = (prefix) => `${prefix}-${(seq++).toString(36)}-${Math.random().toString(36).slice(2, 7)}`;
const byteLength = (x) => { const s = typeof x === 'string' ? x : JSON.stringify(x ?? null); return typeof TextEncoder !== 'undefined' ? new TextEncoder().encode(s).length : Buffer.byteLength(s, 'utf8'); };
const isNum = (v) => typeof v === 'number' && Number.isFinite(v);
const SCHEMA_TYPES = new Set(['number', 'array', 'string', 'boolean', 'object']);
const VERIFICATION_LEVEL = Object.freeze({ none: 0, 'independent-check-required': 1 });

/** Проверка входа/выхода по схеме: строгий тип числа (без приведения null/строк), пределы, размер массива. */
export function validateInput(schema, input) {
  const errors = [];
  for (const [name, rule] of Object.entries(schema ?? {})) {
    const value = input?.[name];
    if (rule.required && value === undefined) { errors.push(`${name}: обязательно`); continue; }
    if (value === undefined) continue;
    if (rule.type === 'number') {
      if (!isNum(value)) errors.push(`${name}: должно быть числом`);
      else if (rule.min != null && value < rule.min) errors.push(`${name}: меньше ${rule.min}`);
      else if (rule.max != null && value > rule.max) errors.push(`${name}: больше ${rule.max}`);
    } else if (rule.type === 'array') {
      if (!Array.isArray(value) || (rule.maxLength != null && value.length > rule.maxLength)) errors.push(`${name}: массив слишком велик или не массив`);
    } else if (rule.type === 'string') {
      if (typeof value !== 'string') errors.push(`${name}: должна быть строкой`);
    } else if (rule.type === 'boolean') {
      if (typeof value !== 'boolean') errors.push(`${name}: должно быть логическим значением`);
    } else if (rule.type === 'object') {
      if (value === null || typeof value !== 'object' || Array.isArray(value)) errors.push(`${name}: должен быть объектом`);
    } else {
      errors.push(`${name}: неподдерживаемый тип схемы`);
    }
  }
  return errors;
}

export function createComputeBroker({ registry = {}, now = nowMs } = {}) {
  return { tools: new Map(Object.entries(registry)), jobs: new Map(), now };
}

/** Разрешённый инструмент: id + версия + схемы входа/выхода, лимит байтов и требуемые capabilities. */
export function registerTool(broker, { id, version, moduleDigest = null, inputSchema = {}, outputSchema = {}, outputMaxBytes = 1_000_000, capabilities = [], verification = null }) {
  for (const schema of [inputSchema, outputSchema]) for (const rule of Object.values(schema ?? {})) {
    if (!rule || typeof rule !== 'object' || !SCHEMA_TYPES.has(rule.type)) throw new Error(`Неподдерживаемый тип схемы «${rule?.type ?? ''}».`);
  }
  const level = verification?.level ?? 'independent-check-required';
  if (!(level in VERIFICATION_LEVEL)) throw new Error(`Неизвестный уровень проверки «${level}».`);
  broker.tools.set(`${id}@${version}`, { id, version, moduleDigest, inputSchema, outputSchema, outputMaxBytes, capabilities: [...new Set(capabilities)], verification: { level } });
  return { id, version };
}

/** Ставит задание в очередь; проверяет инструмент и вход (строгие числа, пределы, размер массива). */
export function submitJob(broker, { taskId, contextId = null, tool, input = {}, revisions = null, resources = null, dataPolicy = null, verification = null, requiredCapabilities = null }) {
  const toolKey = `${tool?.id}@${tool?.version}`;
  const known = broker.tools.get(toolKey);
  if (!known) return { status: 'blocked', reason: `неизвестный инструмент ${toolKey}` };
  const inputErrors = validateInput(known.inputSchema, input);
  if (inputErrors.length) return { status: 'blocked', reason: `вход не валиден: ${inputErrors.join('; ')}` };
  const job = {
    id: id('job'), status: 'queued', taskId, contextId, attempt: 1, epoch: 0,
    tool: { id: tool.id, version: tool.version, moduleDigest: known.moduleDigest },
    input: copy(input), inputDigest: digestOf({ id: tool.id, version: tool.version, input }),
    outputMaxBytes: known.outputMaxBytes, outputSchema: known.outputSchema,
    requiredCapabilities: [...new Set([...(known.capabilities ?? []), ...(requiredCapabilities ?? [])])],
    revisions: copy(revisions ?? {}), resources: copy(resources ?? {}), dataPolicy: copy(dataPolicy ?? {}), verification: copy(known.verification ?? { level: 'independent-check-required' }), verificationRequest: copy(verification ?? null),
    lease: null, result: null, at: broker.now(),
  };
  broker.jobs.set(job.id, job);
  return { status: 'queued', job };
}

/**
 * Аренда: выдаётся подходящему исполнителю. Каждая аренда увеличивает монотонный epoch задания; держатель
 * прежнего epoch не может завершить. Задание без нужных capabilities не выдаётся.
 */
export function leaseJob(broker, { executor, capabilities = null, leaseMs = 60_000, jobId = null } = {}) {
  const t = broker.now();
  const caps = capabilities ?? [];
  const ready = [...broker.jobs.values()].filter((j) => (jobId == null || j.id === jobId) && (j.status === 'queued' || j.status === 'retryable') && (j.requiredCapabilities ?? []).every((c) => caps.includes(c)));
  if (!ready.length) return null;
  const job = ready[0];
  job.status = 'leased';
  job.executor = executor;
  job.epoch = (job.epoch ?? 0) + 1;
  job.lease = { id: id('lease'), epoch: job.epoch, issuedAt: t, expiresAt: t + leaseMs, leaseMs };
  return { job: { ...job }, lease: { ...job.lease } };
}

/** Heartbeat продлевает аренду; только держатель актуального epoch и до истечения срока. */
export function heartbeat(broker, { jobId, leaseId, leaseEpoch, leaseMs = null }) {
  const job = broker.jobs.get(jobId);
  if (!job) return { ok: false, reason: 'задание не найдено' };
  if (job.status !== 'leased' && job.status !== 'running') return { ok: false, reason: `задание в статусе ${job.status}` };
  if (!job.lease || job.lease.id !== leaseId || job.lease.epoch !== leaseEpoch) return { ok: false, reason: 'аренда устарела (fencing)' };
  const t = broker.now();
  if (t >= job.lease.expiresAt) { expireLeases(broker); return { ok: false, reason: 'аренда истекла' }; }
  job.lease.expiresAt = t + (leaseMs ?? job.lease.leaseMs);
  return { ok: true, expiresAt: job.lease.expiresAt };
}

/** Снятие истёкших аренд: задание снова в очередь (at least once, без потери). */
export function expireLeases(broker) {
  const t = broker.now();
  for (const job of broker.jobs.values()) {
    if ((job.status === 'leased' || job.status === 'running') && job.lease && t >= job.lease.expiresAt) {
      job.status = 'retryable';
      job.attempt += 1;
      job.lease = null;
    }
  }
  return [...broker.jobs.values()].filter((j) => j.status === 'retryable').map((j) => j.id);
}

/**
 * Результат вычисления. Сначала авторизация входящего запроса (lease/epoch, срок) — даже без уборщика, затем
 * идемпотентный повтор того же attempt/digest, затем версия, размер (байты) и схема выхода.
 */
export function completeJob(broker, { jobId, leaseId, leaseEpoch, output = null, version = null, seed = null }) {
  const job = broker.jobs.get(jobId);
  if (!job) return { status: 'rejected', reason: 'задание не найдено' };
  if (!job.lease || job.lease.id !== leaseId || job.lease.epoch !== leaseEpoch) return { status: 'rejected', reason: 'аренда не соответствует (fencing)' };
  const t = broker.now();
  if (t >= job.lease.expiresAt) { expireLeases(broker); return { status: 'rejected', reason: 'аренда истекла' }; }
  if (!['leased', 'running', 'computed'].includes(job.status)) return { status: 'rejected', reason: `задание в статусе ${job.status}` };
  if (version !== job.tool.version) return { status: 'rejected', reason: `версия результата ${version ?? '(не указана)'} ≠ ${job.tool.version}` };
  const outputDigest = digestOf(output);
  if (job.result && job.result.attempt === job.attempt) {
    if (job.result.outputDigest === outputDigest) return { status: 'computed', job };
    return { status: 'rejected', reason: 'конфликт: для этого attempt уже есть другой результат' };
  }
  const maxBytes = job.outputMaxBytes ?? 1_000_000;
  if (byteLength(output) > maxBytes) return { status: 'rejected', reason: `выход больше ${maxBytes} байт` };
  if (job.outputSchema && Object.keys(job.outputSchema).length) {
    const errs = validateInput(job.outputSchema, output);
    if (errs.length) return { status: 'rejected', reason: `выход не валиден: ${errs.join('; ')}` };
  }
  job.status = 'computed';
  job.result = { output: copy(output), outputDigest, attempt: job.attempt, version: version ?? job.tool.version, seed, at: t };
  return { status: 'computed', job };
}

/** Отмечает результат независимой проверкой; без этого acceptJob не может выдать accepted. */
export function verifyJob(broker, { jobId, attempt = null, outputDigest = null, method = null } = {}) {
  const job = broker.jobs.get(jobId);
  if (!job || job.status !== 'computed' || !job.result) return { status: 'rejected', reason: 'результат не готов к проверке' };
  if (attempt != null && attempt !== job.result.attempt) return { status: 'rejected', reason: 'проверяется устаревшая попытка' };
  if (outputDigest != null && outputDigest !== job.result.outputDigest) return { status: 'rejected', reason: 'отпечаток результата не совпадает' };
  job.status = 'verifying';
  job.verificationResult = { status: 'passed', attempt: job.result.attempt, outputDigest: job.result.outputDigest, method, at: broker.now() };
  return { status: 'passed', job };
}

/** Приём результата координатором: accepted/rejected. Только verifyJob создаёт право принять computed. */
export function acceptJob(broker, { jobId, verdict, reason = null, expectedAttempt = null }) {
  const job = broker.jobs.get(jobId);
  if (!job) return { status: 'rejected', reason: 'задание не найдено' };
  if (job.status !== 'computed' && job.status !== 'verifying') return { status: 'rejected', reason: `нечего принимать в статусе ${job.status}` };
  if (expectedAttempt != null && expectedAttempt !== job.result?.attempt) return { status: 'rejected', reason: 'старый результат не принимается как новый' };
  if (verdict === 'accepted' && (!job.verificationResult || job.verificationResult.status !== 'passed' || job.verificationResult.attempt !== job.result?.attempt || job.verificationResult.outputDigest !== job.result?.outputDigest)) return { status: 'rejected', reason: 'результат не прошёл независимую проверку' };
  if (verdict === 'accepted' && job.lease && broker.now() >= job.lease.expiresAt) { expireLeases(broker); return { status: 'rejected', reason: 'аренда истекла — результат остаётся историческим' }; }
  if (verdict === 'accepted') { job.status = 'accepted'; job.result.acceptedAt = broker.now(); }
  else { job.status = 'rejected'; job.result.rejection = reason; }
  return { status: job.status, job };
}

/** Отмена до долгого расчёта: частичный результат не считается полным. */
export function cancelJob(broker, { jobId, reason = null }) {
  const job = broker.jobs.get(jobId);
  if (!job) return { status: 'rejected', reason: 'задание не найдено' };
  if (['accepted', 'rejected', 'cancelled'].includes(job.status)) return { status: 'rejected', reason: `задание уже ${job.status}` };
  job.status = 'cancelled';
  job.result = { cancelled: true, reason, at: broker.now() };
  return { status: 'cancelled', job };
}

/** Статусы заданий для наблюдателя (свёрнутые, без секретов и больших массивов). */
export function jobStatuses(broker) {
  return [...broker.jobs.values()].map((j) => ({ id: j.id, status: j.status, attempt: j.attempt, epoch: j.epoch, tool: `${j.tool.id}@${j.tool.version}`, taskId: j.taskId }));
}

/**
 * Мост «диспетчер вычислений → исследовательский цикл» (N2+N3, N8 §11 шаг 2): оборачивает submitJob/leaseJob/
 * run/complete/verify/accept в асинхронный execute для runResearch. Результат — доказательство реального
 * вычисления, проверенное независимым verifier; без verifier и при отказе complete приём не выполняется.
 *
 *   researchExecutor(broker, { tool, run, verify, executor, inputOf }) → async (next, exp, research) =>
 *     { matched, evidence, jobId } | { error }
 */
export function researchExecutor(broker, { tool, run, verify = null, executor = 'research', capabilities = [], inputOf = (next, exp) => ({ hypothesisId: next.hypothesisId, ...(next.protocol ?? {}) }) } = {}) {
  if (typeof run !== 'function') throw new Error('Нужен run(input, tool) для исследовательского исполнителя.');
  return async (next, exp, research) => {
    const submitted = submitJob(broker, { taskId: research?.id ?? null, tool, input: inputOf(next, exp, research), verification: { level: 'independent-check-required' } });
    if (submitted.status !== 'queued') return { matched: null, error: submitted.reason };
    const leased = leaseJob(broker, { executor, capabilities, jobId: submitted.job.id });
    if (!leased) return { matched: null, error: 'нет доступного исполнителя' };
    const { job, lease } = leased;
    let output;
    try { output = await run(job.input, job.tool); }
    catch (err) { output = { error: String(err?.message ?? err) }; }
    if (output && typeof output === 'object' && output.error) {
      completeJob(broker, { jobId: job.id, leaseId: lease.id, leaseEpoch: lease.epoch, output, version: job.tool.version });
      acceptJob(broker, { jobId: job.id, verdict: 'rejected', reason: String(output.error) });
      return { matched: null, error: String(output.error) };
    }
    const completed = completeJob(broker, { jobId: job.id, leaseId: lease.id, leaseEpoch: lease.epoch, output, version: job.tool.version });
    if (completed.status !== 'computed') return { matched: null, error: completed.reason };
    let verdict = false;
    try { verdict = typeof verify === 'function' ? await verify(completed.job.result.output, job.input, job.tool) : false; }
    catch (err) {
      acceptJob(broker, { jobId: job.id, verdict: 'rejected', reason: String(err?.message ?? err) });
      return { matched: null, error: `ошибка проверки: ${String(err?.message ?? err)}` };
    }
    if (verdict !== true) { acceptJob(broker, { jobId: job.id, verdict: 'rejected', reason: 'не прошло независимую проверку' }); return { matched: null, evidence: completed.job.result.output, error: 'не прошло проверку' }; }
    const checked = verifyJob(broker, { jobId: job.id, attempt: job.attempt, outputDigest: completed.job.result.outputDigest, method: 'research-verifier' });
    if (checked.status !== 'passed') return { matched: null, error: checked.reason };
    const accepted = acceptJob(broker, { jobId: job.id, verdict: 'accepted', expectedAttempt: job.attempt });
    if (accepted.status !== 'accepted') return { matched: null, error: accepted.reason };
    const out = completed.job.result.output;
    return { matched: out && typeof out === 'object' ? (out.matched ?? true) : true, evidence: out, verified: true, jobId: job.id };
  };
}
