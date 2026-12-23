/**
 * Рита — компетенция синтеза: преобразование сущностей (transform) и слои (layer) для создания нового по запросу.
 *
 * Рита берёт уже построенное тело и создаёт из него НОВОЕ: зеркало, поворот, сдвиг, масштаб, массив — и раскладывает
 * результат по именованным слоям (видимый/скрытый), чтобы компоновать и сравнивать варианты. Это детерминированная
 * основа «создать новое, когда попросят»: модель и ядро выполняют команды, здесь — что и как преобразовать.
 *
 *   TRANSFORMS                    — каталог преобразований (label + RCL).
 *   createLayers / layerOps       — слои: создать, назначить тела, скрыть/показать.
 *   synthesize(request, ctx)      — { commands, layers, brief } по структурированному запросу.
 *   synthesizeFromText(text, ctx) — то же по фразе человека («сделай вторую такую», «отзеркаль», «4 по кругу»).
 */
export const TRANSFORMS = Object.freeze({
  mirror: { label: 'Зеркало', arity: 1, rcl: (body, a) => `mirror body=${body} plane=${a.plane ?? 'yz'}${a.merge ? ' merge' : ''}` },
  rotate: { label: 'Поворот', arity: 1, rcl: (body, a) => `move body=${body} rotate=${a.deg ?? 90} axis=${a.axis ?? 'z'} copy` },
  move: { label: 'Сдвиг', arity: 1, rcl: (body, a) => `move body=${body} by=${(a.by ?? [100, 0, 0]).join(',')} copy` },
  scale: { label: 'Масштаб', arity: 1, rcl: (body, a) => `scale body=${body} factor=${a.factor ?? 2}${a.factors ? ` factors=${a.factors.join(',')}` : ''}` },
  array: { label: 'Массив', arity: 1, rcl: (body, a) => (a.layout === 'circle'
    ? `array body=${body} count=${a.count ?? 4} layout=circle axis=${a.axis ?? 'z'}`
    : `array body=${body} count=${a.count ?? 3} by=${(a.by ?? [100, 0, 0]).join(',')}`) },
});

export function createLayers() {
  return new Map(); // name → { bodies: [], hidden: false }
}

/** Операции со слоями поверх Map; слой — именованная группа тел с видимостью. */
export function layerOps(layers) {
  return {
    create(name) { if (!layers.has(name)) layers.set(name, { bodies: [], hidden: false }); return layers.get(name); },
    assign(name, bodies) { const l = this.create(name); l.bodies = [...new Set([...l.bodies, ...(bodies ?? [])])]; return l; },
    hide(name) { if (layers.has(name)) layers.get(name).hidden = true; },
    show(name) { if (layers.has(name)) layers.get(name).hidden = false; },
    visible(name) { return layers.has(name) && !layers.get(name).hidden; },
    list() { return [...layers.entries()].map(([name, l]) => ({ name, bodies: [...l.bodies], hidden: l.hidden })); },
    /** RCL для слоёв: назначить тела и скрыть скрытые. */
    toRcl() { return [...layers.entries()].map(([name, l]) => `layer name=${name} add=${l.bodies.join(',')}${l.hidden ? ' hide' : ''}`); },
  };
}

const copy = (x) => (x == null ? null : JSON.parse(JSON.stringify(x)));

/**
 * Структурированный запрос на синтез: { transform, body, args?, layer?, count? }.
 * ctx: { bodies: [{ name, box }] } — чтобы предложить тело, когда оно не названо (последнее).
 */
export function synthesize(request, ctx = {}) {
  const transform = request?.transform ?? 'mirror';
  if (!TRANSFORMS[transform]) throw new Error(`Неизвестное преобразование «${transform}».`);
  const bodies = ctx?.bodies ?? [];
  const body = request?.body ?? bodies[bodies.length - 1]?.name ?? null;
  if (!body) throw new Error('Нет тела для преобразования — назовите его или сначала постройте деталь.');
  const args = copy(request?.args ?? {});
  const commands = [TRANSFORMS[transform].rcl(body, args)];
  const layers = ctx?.layers && ctx.layers instanceof Map ? ctx.layers : createLayers();
  const ops = layerOps(layers);
  const layer = request?.layer ?? `вариант: ${transform}`;
  const produced = []; // имена новых тел (для массива/копий) не вычисляются без ядра — указываем слой на исходник+результат
  ops.assign(layer, [body]);
  return { commands, layers, layer, ops, brief: `${TRANSFORMS[transform].label} «${body}» → слой «${layer}» (${commands.join('; ')})` };
}

/** Фраза человека → преобразование + параметры. Возвращает null, если фраза не о синтезе нового. */
export function synthesizeFromText(text, ctx = {}) {
  const t = String(text ?? '').toLowerCase().replace(/ё/g, 'е');
  if (/отзеркал|зеркал|симметричн/.test(t)) return synthesize({ transform: 'mirror', args: { plane: /горизонт|xy/.test(t) ? 'xy' : /xz/.test(t) ? 'xz' : 'yz' } }, ctx);
  if (/втор[ауюыое]*\s*(?:такая|такую|такой|такое|раз)?|еще одна|ещё одна|копия|дублик/.test(t) && /втор|копи|дублик|еще одна|ещё одна/.test(t)) return synthesize({ transform: 'move', args: { by: [100, 0, 0] } }, ctx);
  if (/(вдвое|в два раза|в 2 раза|вдва раза) (больше|меньше)|масштаб|увеличь|уменьши/.test(t)) {
    const factor = /вдвое|в два раза|в 2 раза/.test(t) ? 2 : /втрое|в три раза/.test(t) ? 3 : 1.5;
    return synthesize({ transform: 'scale', args: { factor } }, ctx);
  }
  const circle = /(\d+)\s*(штук|шт|раз|копий)?\s*по кругу|по кругу\s*(\d+)/.exec(t);
  if (/по кругу|вокруг|кругов/.test(t)) return synthesize({ transform: 'array', args: { layout: 'circle', count: Number(circle?.[1] ?? circle?.[3] ?? 4) } }, ctx);
  if (/(\d+)\s*(штук|шт|раз|копий)?\s*в ряд|в ряд\s*(\d+)/.test(t) || /несколько таких|ряд/.test(t)) return synthesize({ transform: 'array', args: { count: Number((t.match(/(\d+)\s*(штук|шт|раз|копий)?\s*в ряд/)?.[1]) ?? 3) } }, ctx);
  return null;
}
