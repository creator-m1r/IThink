import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { existsSync, readFileSync, readdirSync } from 'node:fs';
import path from 'node:path';

const SPEC = 'Rita/docs';
const SPEC_FILES = [
  'README.md', '00-OWNER-BRIEF.md', '01-CONCEPT.md', '02-ARCHITECTURE.md', '03-MACHINE.md', '04-WORD.md',
  '05-SENTENCE.md', '06-WORLD-GRAPH.md', '07-THINKING.md', '08-GENERATION.md', '09-DIALOGUE.md', '10-LEARNING.md',
  '11-MEMORY.md', '12-SCENE-PROTOCOL.md', '13-SCIENCE.md', '14-SKILLS.md', '15-TRACE.md', '16-CURRENT-STATE.md',
  '17-ROADMAP.md', '18-QUALITY.md', '19-DATABASE.md', '20-PHP-BRAIN.md', '21-AUTONOMY-LAB.md',
  '22-LANGUAGES-AND-CODE.md', '23-SAFETY.md', '24-WORLD-DOMAINS.md',
];

// Относительные ссылки Markdown [текст](путь) без внешних адресов и якорей внутри файла.
const localLinks = (file) => {
  const text = readFileSync(file, 'utf8').replace(/```[\s\S]*?```/g, '');
  return [...text.matchAll(/\]\(([^)\s]+)\)/g)].map((m) => m[1])
    .filter((href) => !/^[a-z]+:/i.test(href) && !href.startsWith('#'))
    .map((href) => href.split('#')[0]);
};

test('спецификация Риты на месте, оглавление ссылается на каждый документ', () => {
  for (const name of SPEC_FILES) assert.ok(existsSync(`${SPEC}/${name}`), `Отсутствует ${SPEC}/${name}`);
  const index = readFileSync(`${SPEC}/README.md`, 'utf8');
  for (const name of SPEC_FILES.slice(1)) assert.match(index, new RegExp(`\\]\\(${name.replace('.', '\\.')}\\)`), `оглавление без ${name}`);
});

test('вход в документацию Риты из системы автономного проектирования и указаний агентам', () => {
  const dir = 'docs/ai-cad/autonomous';
  assert.ok(existsSync(`${dir}/16-RITA.md`), 'Отсутствует 16-RITA.md');
  const index = readFileSync(`${dir}/README.md`, 'utf8');
  assert.match(index, /\]\(16-RITA\.md\)/);
  assert.match(index, /\]\(\.\.\/\.\.\/\.\.\/Rita\/docs\/README\.md\)/);
  assert.doesNotMatch(index, /\]\([^)]*RITA1[^)]*\.md/);
  assert.match(readFileSync(`${dir}/16-RITA.md`, 'utf8'), /\]\(\.\.\/\.\.\/\.\.\/Rita\/docs\/README\.md\)/);
  const agents = readFileSync('AGENTS.md', 'utf8');
  assert.match(agents, /docs\/ai-cad\/autonomous\/16-RITA\.md/);
  assert.match(agents, /Rita\/docs\/README\.md/);
});

test('документы прежней концепции удалены, ссылки на них не остались', () => {
  const removed = ['17-RITA-PHOTO', '18-RITA-MODES', '19-RITA-ARCHITECTURE', '25-RITA-TALK', '26-RITA-AUDIT-NEXT-STEPS'];
  for (const name of removed) assert.ok(!existsSync(`docs/ai-cad/autonomous/${name}.md`), `${name}.md должен быть удалён`);
  const pages = ['docs/ai-cad/autonomous/README.md', 'docs/ai-cad/autonomous/16-RITA.md', 'Rita/README.md',
    ...readdirSync(SPEC).filter((f) => f.endsWith('.md')).map((f) => `${SPEC}/${f}`)];
  for (const page of pages) {
    for (const href of localLinks(page)) {
      const target = path.normalize(path.join(path.dirname(page), href));
      assert.ok(existsSync(target), `${page}: ссылка ${href} ведёт на несуществующий ${target}`);
    }
  }
});
