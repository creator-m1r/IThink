<?php
declare(strict_types=1);
/**
 * Точность ответа «Что такое X?» против числа связей понятия X (П-39, E-72): пробы картины мира делятся по плотности связей
 * понятия; верно — живая проба (без todo), не упавшая в выводе world-check. Бедные понятия с неверным ответом — в TSV
 * (список для задания на дополнение связей и повторного замера).
 *   node Rita/tools/world-check.mjs Rita/kb/world --probes > wc.txt
 *   php -d memory_limit=3G Rita/tools/link-density.php <база.sqlite> wc.txt [бедные.tsv]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
$m = RitaMemory::open($argv[1]); $w = new RitaWorld($m, new RitaTrace());
$failed = []; foreach (file($argv[2]) as $l) if (preg_match('/ВОПРОС  «([^»]+)»/u', $l, $mm)) $failed[$mm[1]] = true;
$deg = []; foreach ($m->rows("SELECT subj AS c, COUNT(*) AS n FROM rita_relation GROUP BY subj") as $r) $deg[$r['c']] = (int)$r['n'];
foreach ($m->rows("SELECT obj AS c, COUNT(*) AS n FROM rita_relation GROUP BY obj") as $r) $deg[$r['c']] = ($deg[$r['c']] ?? 0) + (int)$r['n'];
$bins = []; $seen = 0; $found = 0;
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(dirname(__DIR__) . '/kb/world', FilesystemIterator::SKIP_DOTS)) as $f) {
  if (!preg_match('/probes-.*\.json$/', $f->getFilename())) continue;
  foreach (json_decode(file_get_contents($f->getPathname()), true) ?: [] as $p) {
    if (!preg_match('/^Что такое (.+)\?$/u', (string)$p['q'], $mm)) continue; $seen++;
    $words = preg_split('/\s+/u', mb_strtolower($mm[1])); $head = array_pop($words);
    $c = null; try { $c = $w->findByName($head, $words); } catch (Throwable) {}
    if ($c === null && $words) { $head2 = array_shift($words); try { $c = $w->findByName($head2, array_merge($words, [$head])); } catch (Throwable) {} }
    if ($c === null) continue; $found++;
    $ok = !isset($p['todo']) && !isset($failed[$p['q']]);
    $d = $deg[$c] ?? 0; $b = $d <= 2 ? '0–2' : ($d <= 4 ? '3–4' : ($d <= 7 ? '5–7' : ($d <= 12 ? '8–12' : '13+')));
    if ($d <= 2 && !$ok && isset($argv[3])) file_put_contents($argv[3], "$c\t{$p['q']}\t" . substr($f->getPathname(), strlen(dirname(__DIR__, 2)) + 1) . "\n", FILE_APPEND);
    $bins[$b][0] = ($bins[$b][0] ?? 0) + 1; $bins[$b][1] = ($bins[$b][1] ?? 0) + ($ok ? 1 : 0);
  }
}
echo "вопросов «Что такое X?» $seen, понятие найдено $found\n";
foreach (['0–2','3–4','5–7','8–12','13+'] as $b) if (isset($bins[$b])) printf("  связей %-5s: вопросов %4d, верно %4d (%d %%)\n", $b, $bins[$b][0], $bins[$b][1], round(100*$bins[$b][1]/$bins[$b][0]));
