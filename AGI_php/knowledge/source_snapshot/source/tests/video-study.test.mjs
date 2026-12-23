// Видео для изучения: разбор субтитров, план кадров, листы-обзоры и полная раскладка файла на кадры и звук.
// Сети не требует: видео для проверки рисуется ffmpeg во временной папке.
import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync, spawnSync } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import {
  buildTranscript, formatTime, normalizeUrl, parseSceneMetadata, parseVtt, pickSubtitle,
  planFrameTimes, renderStudyReadme, slugify, transcriptMarkdown, transcriptText,
} from '../tools/video-study.mjs';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const tool = path.join(root, 'Rita', 'tools', 'video-study.mjs');
const hasFfmpeg = spawnSync('ffmpeg', ['-version'], { stdio: 'ignore' }).status === 0;

const ROLLING = `WEBVTT
Kind: captions
Language: ru

00:00:00.120 --> 00:00:02.940 align:start position:0%

привет<00:00:00.480><c> как</c><00:00:00.720><c> дела</c>

00:00:02.940 --> 00:00:02.950 align:start position:0%
привет как дела
 

00:00:02.950 --> 00:00:05.400 align:start position:0%
привет как дела
у меня<00:00:03.120><c> всё</c><00:00:03.500><c> хорошо</c>

00:00:05.400 --> 00:00:06.900 align:start position:0%
вот<00:00:05.700><c> такая</c><00:00:06.100><c> история</c>
`;

test('время в подписи читается человеком', () => {
  assert.equal(formatTime(0), '00:00.0');
  assert.equal(formatTime(75.4), '01:15.4');
  assert.equal(formatTime(3725), '1:02:05.0');
});

test('слаг из названия — латиница и цифры, без пустых кусков', () => {
  assert.equal(slugify('Как устроен станок 16К20!'), 'kak-ustroen-stanok-16k20');
  assert.equal(slugify('ЩИТ — Юг'), 'schit-yug');
  assert.equal(slugify('!!!'), 'video');
  assert.ok(slugify('я'.repeat(200)).length <= 60);
});

test('ссылка или голый id видео', () => {
  assert.equal(normalizeUrl('dQw4w9WgXcQ'), 'https://www.youtube.com/watch?v=dQw4w9WgXcQ');
  assert.equal(normalizeUrl('https://youtu.be/dQw4w9WgXcQ?t=3'), 'https://youtu.be/dQw4w9WgXcQ?t=3');
});

test('катящиеся субтитры Ютуба не дублируют речь', () => {
  const cues = parseVtt(ROLLING);
  assert.deepEqual(cues.map((c) => c.text), [
    'привет как дела',
    'у меня всё хорошо',
    'вот такая история',
  ]);
  assert.ok(Math.abs(cues[0].end - 2.95) < 0.001);
  assert.equal(cues[1].start, 2.95);
});

test('повтор строки внутри реплики только удлиняет предыдущую', () => {
  const cues = parseVtt(`WEBVTT\n\n00:00:01.000 --> 00:00:02.000\nодна фраза\n\n00:00:02.000 --> 00:00:03.000\nодна фраза\n`);
  assert.equal(cues.length, 1);
  assert.equal(cues[0].end, 3);
});

test('транскрипт: блоки по паузам и длине, текст без времени для Риты', () => {
  const cues = [
    { start: 0, end: 3, text: 'первая мысль' },
    { start: 3.5, end: 6, text: 'продолжение мысли' },
    { start: 30, end: 33, text: 'после паузы' },
  ];
  const blocks = buildTranscript(cues);
  assert.equal(blocks.length, 2);
  assert.equal(blocks[0].text, 'первая мысль продолжение мысли');
  assert.equal(transcriptText(blocks), 'первая мысль продолжение мысли\nпосле паузы');
  assert.match(transcriptMarkdown(blocks), /^\*\*\[00:00\.0\]\*\* первая мысль/);
});

test('план кадров: сцена + сетка, близкие кадры склеиваются, потолок соблюдается', () => {
  const both = planFrameTimes({ duration: 100, even: 4, scene: [10, 10.2, 50], mode: 'both', minGap: 1 });
  assert.equal(both.length, 6);
  assert.deepEqual(both.filter((f) => f.kind === 'scene').map((f) => Math.round(f.t)), [10, 50]);
  const evenOnly = planFrameTimes({ duration: 100, even: 5, scene: [10], mode: 'even' });
  assert.ok(evenOnly.every((f) => f.kind === 'even'));
  assert.equal(evenOnly.length, 5);
  const capped = planFrameTimes({ duration: 1000, even: 30, scene: Array.from({ length: 200 }, (_, i) => i * 5), mode: 'both', maxFrames: 40 });
  assert.equal(capped.length, 40);
  assert.ok(capped.every((f, i) => i === 0 || f.t > capped[i - 1].t));
  assert.deepEqual(planFrameTimes({ duration: 0, even: 5 }), []);
});

test('смены сцены из вывода ffmpeg', () => {
  const text = 'frame:0    pts:0       pts_time:0\nlavfi.scene_score=0.1\nframe:12   pts:300     pts_time:12.5\nlavfi.scene_score=0.6\n';
  assert.deepEqual(parseSceneMetadata(text), [0, 12.5]);
});

test('субтитры: обычные важнее автоматических, русские — английских', () => {
  assert.equal(pickSubtitle(['source.ru.vtt', 'source.en.vtt']), 'source.ru.vtt');
  assert.equal(pickSubtitle(['source.en.auto.vtt', 'source.en.vtt']), 'source.en.vtt');
  assert.equal(pickSubtitle(['source.en.vtt', 'source.ru.auto.vtt']), 'source.en.vtt');
  assert.equal(pickSubtitle(['video.mp4', 'meta.json']), null);
});

test('указатель для изучения: ссылки на время видео и порядок действий', () => {
  const index = {
    title: 'Станок', url: 'https://youtu.be/abc', channel: 'Канал', duration: 90,
    watchedAt: '2026-11-20T10:00:00Z', video: 'source.mp4', audio: ['audio.wav'],
    files: { transcriptMd: 'transcript.md' }, sheets: ['sheets/sheet-01.jpg'],
  };
  const md = renderStudyReadme(index, [{ n: 1, t: 12.5, kind: 'scene' }, { n: 2, t: 40, kind: 'even' }]);
  assert.match(md, /https:\/\/youtu\.be\/abc\?t=12s/);
  assert.match(md, /смена сцены/);
  assert.match(md, /book-ingest\.php/);
});

test('полная раскладка файла: кадры, листы-обзоры, звук, index.json', { skip: !hasFfmpeg && 'нужен ffmpeg' }, () => {
  const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'mir-video-study-'));
  try {
    const video = path.join(dir, 'sample.mp4');
    execFileSync('ffmpeg', ['-v', 'error', '-y',
      '-f', 'lavfi', '-i', 'smptebars=size=320x180:rate=10:duration=3',
      '-f', 'lavfi', '-i', 'testsrc=size=320x180:rate=10:duration=3',
      '-f', 'lavfi', '-i', 'sine=frequency=440:duration=6',
      '-filter_complex', '[0:v][1:v]concat=n=2:v=1:a=0[v]', '-map', '[v]', '-map', '2:a',
      '-c:v', 'libx264', '-pix_fmt', 'yuv420p', '-c:a', 'aac', video]);

    const out = execFileSync(process.execPath, [tool, 'split', video, '--frames=4', '--mode=both'], { encoding: 'utf8' });
    const report = JSON.parse(out.slice(out.lastIndexOf('\n{') + 1));
    assert.ok(report.frames >= 5, `кадров слишком мало: ${report.frames}`);
    assert.deepEqual(report.audio, { wav: 'audio.wav', mp3: 'audio.mp3' });

    const index = JSON.parse(fs.readFileSync(path.join(dir, 'index.json'), 'utf8'));
    assert.equal(index.frames, report.frames);
    assert.ok(index.sheets.length >= 1);
    assert.ok(fs.statSync(path.join(dir, 'README.md')).size > 200);
    const frames = JSON.parse(fs.readFileSync(path.join(dir, 'frames.json'), 'utf8'));
    assert.equal(frames[0].file, 'frames/00001.jpg');
    assert.ok(fs.existsSync(path.join(dir, frames[0].file)));
    // листы-обзоры покрывают все кадры подряд
    const covered = index.sheets.map((s) => path.join(dir, s)).filter((s) => fs.existsSync(s));
    assert.equal(covered.length, index.sheets.length);
    // звук моно 16 кГц — годится для распознавания речи
    const probe = spawnSync('ffprobe', ['-v', 'error', '-show_entries', 'stream=sample_rate,channels', '-of', 'csv=p=0', path.join(dir, 'audio.wav')], { encoding: 'utf8' });
    assert.match(probe.stdout, /16000,1|1,16000/);
  } finally {
    fs.rmSync(dir, { recursive: true, force: true });
  }
});
