import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

test('текущие посылки не выдаются за предыдущие реплики', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-recall-'));
  const say = (session, text) => JSON.parse(execFileSync('php', ['Rita/tools/rita-chat.php', '--live', '--json', `--db=${join(dir, 'brain.sqlite')}`, `--session=${session}`, text], {
    encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: join(dir, 'memory') },
  })).reply;
  try {
    const answer = say('fresh', 'Дельфин — млекопитающее. Дельфин летает?');
    assert.doesNotMatch(answer, /С твоих слов: «Дельфин — млекопитающее/i, answer);
    const multiple = say('multiple', 'Дельфин — млекопитающее. Дельфин живёт в море. Дельфин летает?');
    assert.doesNotMatch(multiple, /С твоих слов: «Дельфин (?:— млекопитающее|живёт в море)/i, multiple);
    say('old', 'Воробей не умеет летать.');
    assert.match(say('old', 'Воробей умеет летать?'), /С твоих слов, воробей не умеет летать/i);
    assert.doesNotMatch(say('other', 'Воробей умеет летать?'), /С твоих слов, воробей не умеет летать/i);
    say('repeated', 'Дельфин — млекопитающее.');
    const repeated = say('repeated', 'Дельфин — млекопитающее. Дельфин летает?');
    assert.match(repeated, /С твоих слов: «Дельфин — млекопитающее/i, repeated);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
