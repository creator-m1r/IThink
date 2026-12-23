/**
 * Правила сквозного моделирования повреждения зеркала.
 *
 * Чистые функции сравнивают две копии одной цепочки и честно называют расхождение:
 * синхронность, устаревание зеркала, отставание первичной копии, неизвестную эпоху или
 * конфликт одной последовательности с разным содержимым. Ни в одном случае «правда» не
 * выбирается автоматически: одинаковый хеш подтверждает только совпадение байтов, а не
 * истинность факта, поэтому решение о восстановлении или разрешении остаётся за человеком.
 */
export const DRILL_SCHEMA = 'rita-mirror-drill/1';

export const DRILL_SCENARIOS = Object.freeze([
  'knowledge-damage',
  'knowledge-both-corrupted',
  'knowledge-stale',
  'algorithm-damage',
  'algorithm-both-corrupted',
  'algorithm-stale',
  'conflict',
]);

export const DETECTION_CODES = Object.freeze([
  'payload-hash-mismatch',
  'payload-size-mismatch',
  'snapshot-hash-mismatch',
  'record-hash-mismatch',
  'integrity-failed',
  'snapshot-unreadable',
  'artifact-hash-mismatch',
  'artifact-size-mismatch',
  'meta-corrupt',
]);

function decimal(value) {
  try {
    return typeof value === 'string' && /^(0|[1-9][0-9]*)$/.test(value) ? BigInt(value) : null;
  } catch {
    return null;
  }
}

const base = (extra) => ({
  comparable: false,
  sameContent: false,
  stale: null,
  behindSide: null,
  lag: null,
  usableAsTruth: false,
  autoChosen: null,
  requiresHuman: true,
  ...extra,
});

/**
 * Сравнить первичную копию и зеркало одной области. Возвращает только наблюдение,
 * а не выбранную «истину»: во всех ветках autoChosen === null.
 */
export function compareKnowledgeState({ primary, mirror } = {}) {
  if (!primary || !mirror) {
    return base({ code: 'copy-missing', reason: 'Нет одной из сравниваемых копий' });
  }
  if (primary.sourceId !== mirror.sourceId || primary.scope !== mirror.scope) {
    return base({ code: 'different-chain', reason: 'Разные источник или область: копии не сравниваются' });
  }
  if (primary.epoch !== mirror.epoch) {
    return base({ code: 'unknown-epoch', reason: 'Разные эпохи источника: последовательности не сравниваются' });
  }
  const left = decimal(primary.sequence);
  const right = decimal(mirror.sequence);
  if (left === null || right === null) {
    return base({ code: 'invalid-sequence', reason: 'Последовательность не является десятичной строкой' });
  }
  if (left === right) {
    if (primary.manifestHash === mirror.manifestHash) {
      return {
        comparable: true,
        code: 'in-sync',
        sameContent: true,
        stale: false,
        behindSide: null,
        lag: '0',
        usableAsTruth: false,
        autoChosen: null,
        requiresHuman: false,
        reason: 'Копии совпадают по последовательности и хешу; совпадение хешей не доказывает истинность',
      };
    }
    return {
      comparable: true,
      code: 'same-sequence-conflict',
      sameContent: false,
      stale: false,
      behindSide: null,
      lag: '0',
      usableAsTruth: false,
      autoChosen: null,
      requiresHuman: true,
      reason: 'Одна последовательность с разным хешем: обе копии сохраняются, нужен явный выбор',
    };
  }
  if (left > right) {
    return {
      comparable: true,
      code: 'mirror-stale',
      sameContent: false,
      stale: true,
      behindSide: 'mirror',
      lag: (left - right).toString(),
      usableAsTruth: false,
      autoChosen: null,
      requiresHuman: false,
      reason: 'Зеркало отстало от первичной копии: его нельзя молча выдавать за текущее состояние',
    };
  }
  return {
    comparable: true,
    code: 'primary-behind',
    sameContent: false,
    stale: true,
    behindSide: 'primary',
    lag: (right - left).toString(),
    usableAsTruth: false,
    autoChosen: null,
    requiresHuman: true,
    reason: 'Первичная копия отстала от зеркала: это отдельное решение, а не автоматическое повышение',
  };
}

/** Свести проверки сценариев в один итог. Падение любой проверки — провал учения. */
export function summarizeDrill({ scenarios = {}, checks = [] } = {}) {
  const list = Object.entries(scenarios).flatMap(([scenario, result]) =>
    (result?.checks ?? []).map((check) => ({ scenario, ...check })));
  const all = [...checks, ...list];
  return {
    schema: DRILL_SCHEMA,
    checks: all,
    passed: all.length > 0 && all.every((check) => check.ok === true),
  };
}

export const detectionCode = (code) => DETECTION_CODES.includes(code);
