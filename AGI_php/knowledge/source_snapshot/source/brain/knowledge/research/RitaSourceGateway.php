<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once __DIR__ . '/RitaClaimGraph.php';

/**
 * Безопасный приём свидетельств и внешних моделей (Rita/ai-engineer/30 §5–6, 33 §2 R2, 34 §2.3).
 *
 * Документ (браузер источников и чтение книг) проходит нормализацию: снимаются сценарии, стили и разметка,
 * декодируются сущности, вычищаются управляющие знаки. Считаются две контрольные суммы — сырого и
 * нормализованного текста; локатор, тип источника и происхождение сохраняются. Опасные признаки (встроенный
 * сценарий, исполняемая разметка, указание внутри текста, код, макрос, опасная ссылка) — строки данных
 * rita_research_threat; содержимое документа ВСЕГДА только данные — не исполняется, а лишь помечается карантином.
 *
 * Ответ Алисы, Luna или другой модели помечается origin_kind=model_proposal и НЕ является доказательством:
 * знак поддержки такого источника понижается до уточнения, а сам ответ пишется только в исследовательский
 * контур (rita_research_evidence, rita_research_model_call), не в картину мира. Вызов модели ограничен бюджетом
 * (стоимость, токены, время) и пределом повторов из данных research.budget; сырой ответ хранится отпечатком и
 * выпиской. Два предложения одного провайдера связываются зависимостью model_family — не независимы.
 *
 * Слова, знаки, типы и пределы — строки данных research.*; в PHP только порядок приёма.
 */
final class RitaSourceGateway
{
    public function __construct(private RitaMemory $mem, private ?RitaClaimGraph $claims = null)
    {
        $this->claims ??= new RitaClaimGraph($mem);
    }

    /**
     * Принять набор источников и выписок и собрать доказательный пакет evidence-package/1. Источник с полем
     * content — документ: нормализуется, получает контрольную сумму, карантин и запись rita_research_document.
     */
    public function intake(array $in): array
    {
        $gapId = (string)($in['gap_id'] ?? '');
        $packageId = self::id('rpkg');
        $retrievedAt = (string)($in['retrieved_at'] ?? self::now());
        $licenseStatus = $this->enumValue('research.license', (string)($in['license_status'] ?? ''), 'unknown');
        $defaultQuarantine = (string)($in['quarantine_status'] ?? 'clean');
        $claimsIn = (array)($in['claims'] ?? []);

        $sources = [];
        $documents = [];
        $byKey = [];
        foreach (array_values((array)($in['sources'] ?? [])) as $i => $s) {
            if (!is_array($s)) throw new InvalidArgumentException('evidence: source — объект');
            $locator = trim((string)($s['locator'] ?? ''));
            if ($locator === '') throw new InvalidArgumentException('evidence: у источника нужен locator');
            $origin = $this->enumValue('research.origin', (string)($s['origin_kind'] ?? ''), 'secondary');
            $sourceId = (string)($s['source_id'] ?? ('src-' . ($i + 1)));
            $trusted = array_key_exists('trusted', (array)$s) ? (bool)$s['trusted'] : ($origin === 'primary');
            $kind = (string)($s['kind'] ?? '');
            $row = ['source_id' => $sourceId, 'locator' => $locator, 'kind' => $kind,
                'title' => (string)($s['title'] ?? ''), 'author' => (string)($s['author'] ?? ''),
                'published_at' => (string)($s['published_at'] ?? ''), 'retrieved_at' => (string)($s['retrieved_at'] ?? $retrievedAt),
                'origin_kind' => $origin, 'trusted' => $trusted,
                'license_status' => $this->enumValue('research.license', (string)($s['license_status'] ?? $licenseStatus), 'unknown'),
                'source_type' => $this->sourceType($kind, $origin),
                'quarantine_status' => $defaultQuarantine];
            $doc = null;
            if (array_key_exists('content', $s)) {
                $norm = $this->normalize((string)$s['content']);
                $limits = $this->order('research.budget');
                $maxChars = (int)($limits['max_chars'] ?? 0);
                if ($maxChars > 0 && $norm['chars'] > $maxChars) throw new InvalidArgumentException('evidence: документ слишком длинный');
                $quar = $this->quarantineFor($norm['threats']);
                $row['content_hash'] = hash('sha256', $norm['text']);
                $row['threats'] = $norm['threats'];
                $row['quarantine_status'] = $quar;
                $doc = ['source_id' => $sourceId, 'locator' => $locator, 'source_kind' => $row['source_type'],
                    'format' => (string)($s['format'] ?? ''), 'content_hash' => $row['content_hash'],
                    'raw_hash' => hash('sha256', (string)$s['content']), 'chars' => $norm['chars'],
                    'threats' => $norm['threats'], 'quarantine_status' => $quar,
                    'excerpt' => mb_substr($norm['text'], 0, 500)];
            }
            $sources[] = $row;
            if ($doc !== null) $documents[] = $doc;
            $byKey[$sourceId] = $row;
            $byKey[$locator] = $row;
        }

        $maxSources = (int)($this->order('research.budget')['max_sources'] ?? 0);
        if ($maxSources > 0 && count($sources) > $maxSources) throw new InvalidArgumentException('evidence: слишком много источников');

        $hash = substr(hash('sha256', (string)json_encode([$sources, $claimsIn])), 0, 64);
        $evidenceBySource = [];
        $docBySource = [];
        foreach ($documents as $d) $docBySource[$d['source_id']] = $d;
        foreach ($sources as $s) {
            $evidenceId = self::id('revd');
            $evidenceBySource[$s['source_id']] = $evidenceId;
            $this->mem->exec(
                'INSERT INTO rita_research_evidence (id, package_id, source_id, locator, kind, title, author, published_at, retrieved_at, origin_kind, trusted, license_status, quarantine_status, integrity_hash, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$evidenceId, $packageId, $s['source_id'], $s['locator'], $s['kind'], $s['title'], $s['author'], $s['published_at'],
                 $s['retrieved_at'], $s['origin_kind'], $s['trusted'] ? 1 : 0, $s['license_status'], $s['quarantine_status'], $hash, 'research-gateway']
            );
            if (!isset($docBySource[$s['source_id']])) continue;
            $d = $docBySource[$s['source_id']];
            $this->mem->exec(
                'INSERT INTO rita_research_document (id, package_id, evidence_id, source_id, locator, source_kind, format, content_hash, raw_hash, chars, threats, quarantine_status, excerpt, at, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [self::id('rdoc'), $packageId, $evidenceId, $d['source_id'], $d['locator'], $d['source_kind'], $d['format'],
                 $d['content_hash'], $d['raw_hash'], $d['chars'], implode(',', $d['threats']), $d['quarantine_status'], $d['excerpt'], $retrievedAt, 'research-gateway']
            );
        }

        $dependencies = $this->dependencies($sources, (array)($in['source_dependencies'] ?? []));
        foreach ($dependencies as $d)
            $this->mem->exec('REPLACE INTO rita_research_source_link (source_a, source_b, kind, why_ru, source) VALUES (?, ?, ?, NULL, ?)',
                [$d['source_a'], $d['source_b'], $d['kind'], 'research-gateway']);

        $claimsOut = $this->attachClaims($packageId, $gapId, $claimsIn, $byKey, $evidenceBySource);

        $packageQuarantine = $defaultQuarantine;
        foreach ($documents as $d) if ($d['quarantine_status'] !== 'clean') $packageQuarantine = 'quarantined';
        $out = ['schema' => 'evidence-package/1', 'id' => $packageId, 'gap_id' => $gapId, 'claims' => $claimsOut, 'sources' => $sources,
            'source_dependencies' => $dependencies, 'retrieved_at' => $retrievedAt, 'license_status' => $licenseStatus,
            'integrity_hash' => $hash, 'quarantine_status' => $packageQuarantine];
        if ($documents !== []) $out['documents'] = $documents;
        return $out;
    }

    /** Принять документ из браузера источников или чтения книги: обёртка над intake с одним источником. */
    public function document(array $in): array
    {
        $locator = trim((string)($in['locator'] ?? ''));
        if ($locator === '') throw new InvalidArgumentException('evidence.document: нужен locator');
        $source = ['source_id' => (string)($in['source_id'] ?? ('doc-' . substr(hash('sha1', $locator), 0, 16))),
            'locator' => $locator, 'kind' => (string)($in['kind'] ?? ''), 'title' => (string)($in['title'] ?? ''),
            'author' => (string)($in['author'] ?? ''), 'published_at' => (string)($in['published_at'] ?? ''),
            'origin_kind' => (string)($in['origin_kind'] ?? 'secondary'), 'license_status' => (string)($in['license_status'] ?? ''),
            'format' => (string)($in['format'] ?? ''), 'content' => (string)($in['content'] ?? '')];
        if (array_key_exists('trusted', $in)) $source['trusted'] = (bool)$in['trusted'];
        $claims = [];
        foreach ((array)($in['claims'] ?? []) as $c) {
            if (!is_array($c)) continue;
            if (trim((string)($c['source_id'] ?? $c['source'] ?? '')) === '') $c['source_id'] = $source['source_id'];
            $claims[] = $c;
        }
        $payload = ['gap_id' => (string)($in['gap_id'] ?? ''), 'sources' => [$source],
            'source_dependencies' => (array)($in['source_dependencies'] ?? []), 'claims' => $claims];
        if (trim((string)($in['retrieved_at'] ?? '')) !== '') $payload['retrieved_at'] = (string)$in['retrieved_at'];
        return $this->intake($payload);
    }

    /**
     * Принять ответ внешней модели (Алиса, Luna, другая) как MODEL_PROPOSAL: предложение, не доказательство.
     * Модель, версия, отпечатки запроса и ответа, бюджет и повторы записываются; знак всегда уточнение; в картину
     * мира ничего не пишется. Бюджет и повторы ограничены данными research.budget, отказ — именованный код.
     */
    public function proposal(array $in): array
    {
        $gapId = (string)($in['gap_id'] ?? '');
        $provider = strtolower(trim((string)($in['provider'] ?? '')));
        if (!isset($this->order('research.provider')[$provider])) throw new InvalidArgumentException('evidence.proposal: неизвестный провайдер модели');
        $model = trim((string)($in['model'] ?? ''));
        if ($model === '') throw new InvalidArgumentException('evidence.proposal: нужна модель');
        $version = (string)($in['model_version'] ?? '');
        $prompt = (string)($in['prompt'] ?? '');
        $response = (string)($in['response'] ?? '');
        $attempts = max(1, (int)($in['attempts'] ?? 1));
        $b = (array)($in['budget'] ?? []);
        $budget = ['cost' => (float)($b['cost'] ?? 0), 'tokens' => (int)($b['tokens'] ?? 0), 'time_s' => (int)($b['time_s'] ?? 0), 'attempts' => $attempts];

        $limits = $this->order('research.budget');
        $maxAttempts = (int)($limits['max_attempts'] ?? 0);
        if ($maxAttempts > 0 && $attempts > $maxAttempts)
            return $this->refused('retry-limit', $provider, $model, $version, ['attempts' => $attempts, 'max_attempts' => $maxAttempts]);
        $maxCost = (float)($limits['max_cost'] ?? 0);
        $maxTokens = (int)($limits['max_tokens'] ?? 0);
        $maxTime = (int)($limits['max_time_s'] ?? 0);
        $spent = $this->spent($gapId);
        if (($maxCost > 0 && $spent['cost'] + $budget['cost'] > $maxCost)
            || ($maxTokens > 0 && $spent['tokens'] + $budget['tokens'] > $maxTokens)
            || ($maxTime > 0 && $spent['time_s'] + $budget['time_s'] > $maxTime))
            return $this->refused('budget-exceeded', $provider, $model, $version,
                ['spent' => $spent, 'requested' => $budget, 'limits' => ['cost' => $maxCost, 'tokens' => $maxTokens, 'time_s' => $maxTime]]);

        $norm = $this->normalize($response);
        $packageId = self::id('rpkg');
        $callId = self::id('rmc');
        $evidenceId = self::id('revd');
        $sourceId = $provider . ':' . substr(hash('sha1', $model . "\n" . $response), 0, 16);
        $promptHash = hash('sha256', $prompt);
        $responseHash = hash('sha256', $response);
        $quar = $this->quarantineFor($norm['threats']);
        $at = self::now();
        $locator = 'model:' . $provider . ':' . $model . ($version !== '' ? '@' . $version : '');
        $this->mem->exec(
            'INSERT INTO rita_research_evidence (id, package_id, source_id, locator, kind, title, author, published_at, retrieved_at, origin_kind, trusted, license_status, quarantine_status, integrity_hash, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$evidenceId, $packageId, $sourceId, $locator, 'model', $model, $provider, '', $at, 'model_proposal', 0, 'unknown', $quar, $promptHash . ':' . $responseHash, 'research-gateway']
        );
        $this->mem->exec(
            'INSERT INTO rita_research_model_call (id, gap_id, package_id, source_id, provider, model, model_version, prompt_hash, response_hash, response_excerpt, budget_cost, budget_tokens, budget_time_s, attempts, status, at, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$callId, $gapId, $packageId, $sourceId, $provider, $model, $version, $promptHash, $responseHash, mb_substr($norm['text'], 0, 500),
             $budget['cost'], $budget['tokens'], $budget['time_s'], $attempts, 'model_proposal', $at, 'research-gateway']
        );
        foreach ($this->mem->rows('SELECT source_id FROM rita_research_model_call WHERE gap_id = ? AND provider = ? AND source_id <> ? ORDER BY at, id', [$gapId, $provider, $sourceId]) as $r) {
            $other = (string)$r['source_id'];
            if ($other === '') continue;
            $this->mem->exec('REPLACE INTO rita_research_source_link (source_a, source_b, kind, why_ru, source) VALUES (?, ?, ?, NULL, ?)',
                [$other, $sourceId, 'model_family', 'research-gateway']);
        }

        $modelRow = ['source_id' => $sourceId, 'origin_kind' => 'model_proposal', 'locator' => $locator];
        $byKey = [$sourceId => $modelRow, $provider => $modelRow, $model => $modelRow, '' => $modelRow];
        $claims = [];
        foreach ((array)($in['claims'] ?? []) as $c) if (is_array($c)) { $c['source_id'] = $sourceId; $claims[] = $c; }
        $claimsOut = $this->attachClaims($packageId, $gapId, $claims, $byKey, [$sourceId => $evidenceId], 'context');

        return ['schema' => 'model-proposal/1', 'ok' => true, 'provider' => $provider, 'model' => $model, 'model_version' => $version,
            'package_id' => $packageId, 'call_id' => $callId, 'source_id' => $sourceId, 'evidence_id' => $evidenceId,
            'origin_kind' => 'model_proposal', 'trusted' => false, 'quarantine_status' => $quar, 'threats' => $norm['threats'],
            'claims' => $claimsOut, 'budget' => $budget];
    }

    /** Состояние бюджета и повторов пробела: израсходовано и осталось против норм research.budget. */
    public function budget(string $gapId): array
    {
        $l = $this->order('research.budget');
        $limits = ['cost' => (float)($l['max_cost'] ?? 0), 'tokens' => (int)($l['max_tokens'] ?? 0), 'time_s' => (int)($l['max_time_s'] ?? 0),
            'attempts' => (int)($l['max_attempts'] ?? 0), 'sources' => (int)($l['max_sources'] ?? 0), 'chars' => (int)($l['max_chars'] ?? 0)];
        $spent = $this->spent($gapId);
        return ['gap_id' => $gapId, 'limits' => $limits, 'spent' => $spent,
            'remaining' => ['cost' => max(0.0, $limits['cost'] - $spent['cost']), 'tokens' => max(0, $limits['tokens'] - $spent['tokens']),
                'time_s' => max(0, $limits['time_s'] - $spent['time_s'])],
            'calls' => count($this->calls($gapId))];
    }

    /** Журнал вызовов внешних моделей пробела (append-only), без сырого текста — только отпечатки и бюджет. */
    public function calls(string $gapId): array
    {
        $rows = $this->mem->rows('SELECT * FROM rita_research_model_call WHERE gap_id = ? ORDER BY at, id', [$gapId]);
        return array_map(static fn(array $r) => ['call_id' => (string)$r['id'], 'provider' => (string)$r['provider'], 'model' => (string)$r['model'],
            'model_version' => (string)$r['model_version'], 'source_id' => (string)$r['source_id'], 'status' => (string)$r['status'],
            'attempts' => (int)$r['attempts'], 'cost' => (float)$r['budget_cost'], 'tokens' => (int)$r['budget_tokens'],
            'time_s' => (int)$r['budget_time_s'], 'response_hash' => (string)$r['response_hash'], 'at' => (string)$r['at']], $rows);
    }

    /** Нормы предела и числовые подписи одного вызова. */
    private function spent(string $gapId): array
    {
        $r = $this->mem->row('SELECT COALESCE(SUM(budget_cost), 0) AS cost, COALESCE(SUM(budget_tokens), 0) AS tokens, ' .
            'COALESCE(SUM(budget_time_s), 0) AS time_s, COUNT(*) AS calls, COALESCE(SUM(attempts), 0) AS attempts ' .
            'FROM rita_research_model_call WHERE gap_id = ?', [$gapId]);
        return ['cost' => (float)($r['cost'] ?? 0), 'tokens' => (int)($r['tokens'] ?? 0), 'time_s' => (int)($r['time_s'] ?? 0),
            'calls' => (int)($r['calls'] ?? 0), 'attempts' => (int)($r['attempts'] ?? 0)];
    }

    /** Нормализация текста документа: снимает исполнимые вставки и разметку, возвращает угрозы и длину. */
    public function normalize(string $raw): array
    {
        $threats = $this->threats($raw);
        $text = $raw;
        if (str_starts_with($text, "\xEF\xBB\xBF")) $text = substr($text, 3);
        $text = preg_replace('#<script\b[^>]*>.*?</script>#is', ' ', $text) ?? $text;
        $text = preg_replace('#<style\b[^>]*>.*?</style>#is', ' ', $text) ?? $text;
        $text = preg_replace('#<[^>]*>#s', ' ', $text) ?? $text;
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', ' ', $text) ?? $text;
        $text = preg_replace('/[ \t\x{00A0}]+/u', ' ', $text) ?? $text;
        $text = preg_replace('/ *\n */u', "\n", $text) ?? $text;
        $text = trim($text);
        return ['text' => $text, 'threats' => array_keys($threats), 'chars' => mb_strlen($text), 'raw_chars' => mb_strlen($raw)];
    }

    /** Найденные виды угроз по строкам-образцам rita_research_threat (поиск без регулярок, портируемо). */
    private function threats(string $scan): array
    {
        $found = [];
        $hay = mb_strtolower(html_entity_decode($scan, ENT_QUOTES | ENT_HTML5, 'UTF-8'), 'UTF-8');
        foreach ($this->mem->rows('SELECT code, pattern FROM rita_research_threat ORDER BY code, pattern') as $r) {
            $p = mb_strtolower((string)$r['pattern'], 'UTF-8');
            if ($p !== '' && mb_strpos($hay, $p) !== false) $found[(string)$r['code']] = true;
        }
        return $found;
    }

    /** Карантин: чисто, если опасных признаков нет; иначе документ хранится, но помечается. */
    private function quarantineFor(array $threats): string
    {
        return $threats === [] ? 'clean' : 'quarantined';
    }

    /** Тип источника по словарю research.source.kind; неизвестный вид приводится к родовому. */
    private function sourceType(string $kind, string $origin): string
    {
        $map = $this->order('research.source.kind');
        if ($origin === 'model_proposal' && isset($map['model'])) return 'model';
        $k = strtolower(trim($kind));
        if (isset($map[$k])) return $k;
        $alias = ['article' => 'publication', 'paper' => 'publication', 'journal' => 'publication', 'report' => 'publication',
            'gost' => 'standard', 'iso' => 'standard', 'norm' => 'standard', 'spec' => 'standard',
            'book' => 'textbook', 'wiki' => 'textbook', 'encyclopedia' => 'textbook', 'review' => 'textbook',
            'catalog' => 'manufacturer', 'manual' => 'manufacturer', 'datasheet' => 'manufacturer',
            'forum' => 'user', 'blog' => 'user', 'experience' => 'user'];
        $k = $alias[$k] ?? '';
        return isset($map[$k]) ? $k : (isset($map['other']) ? 'other' : '');
    }

    /** Число независимых источников: без тех, что связаны зависимостью с другими. */
    public function independentCount(array $package): int
    {
        $deps = (array)($package['source_dependencies'] ?? []);
        $linked = [];
        foreach ($deps as $d) { $linked[(string)$d['source_a']] = true; $linked[(string)$d['source_b']] = true; }
        return count(array_filter((array)($package['sources'] ?? []), fn($s) => !isset($linked[(string)$s['source_id']])));
    }

    /** Привязать выписки к утверждениям через знак; у предложения модели знак всегда уточнение. */
    private function attachClaims(string $packageId, string $gapId, array $claimList, array $byKey, array $evidenceBySource, string $forceSign = ''): array
    {
        $out = [];
        foreach (array_values($claimList) as $c) {
            if (!is_array($c)) continue;
            $key = (string)($c['source_id'] ?? $c['source'] ?? '');
            $src = $byKey[$key] ?? null;
            $sign = (string)($c['sign'] ?? 'support');
            if ($forceSign !== '') $sign = $forceSign;
            if ($src !== null && ($src['origin_kind'] ?? '') === 'model_proposal' && $sign === 'support') $sign = 'context';
            if ($src !== null && ($src['quarantine_status'] ?? 'clean') !== 'clean' && in_array($sign, ['support', 'refute'], true)) $sign = 'context';
            $claimId = (string)($c['claim_id'] ?? '');
            if ($claimId === '') {
                $created = $this->claims->add($gapId, [['subject' => (string)($c['subject'] ?? ''), 'predicate' => (string)($c['predicate'] ?? ''),
                    'value' => (string)($c['value'] ?? ''), 'unit' => (string)($c['unit'] ?? ''), 'kind' => (string)($c['kind'] ?? '')]]);
                $claimId = (string)($created[0]['id'] ?? '');
            }
            $sourceId = is_array($src) ? (string)$src['source_id'] : $key;
            $evidenceId = (string)($evidenceBySource[$sourceId] ?? $this->mem->value('SELECT id FROM rita_research_evidence WHERE package_id = ? AND source_id = ? ORDER BY id', [$packageId, $sourceId]));
            $this->claims->linkEvidence($claimId, $evidenceId, $sign, $sourceId, (string)($c['quote'] ?? ''));
            $out[] = ['claim_id' => $claimId, 'subject' => (string)($c['subject'] ?? ''), 'predicate' => (string)($c['predicate'] ?? ''),
                'sign' => $sign, 'source_id' => $sourceId, 'quote' => (string)($c['quote'] ?? '')];
        }
        return $out;
    }

    /**
     * Зависимости источников: явные из входа плюс выведенные. Два предложения моделей одного семейства
     * (kind) не подтверждают друг друга — связь model_family.
     */
    private function dependencies(array $sources, array $explicit): array
    {
        $out = [];
        $seen = [];
        foreach ($explicit as $d) {
            if (!is_array($d)) continue;
            $a = (string)($d['source_a'] ?? ''); $b = (string)($d['source_b'] ?? ''); $k = (string)($d['kind'] ?? '');
            if ($a === '' || $b === '' || $k === '') continue;
            $key = $a . "\n" . $b . "\n" . $k;
            if (isset($seen[$key])) continue;
            $seen[$key] = true;
            $out[] = ['source_a' => $a, 'source_b' => $b, 'kind' => $k];
        }
        $models = array_values(array_filter($sources, fn($s) => $s['origin_kind'] === 'model_proposal'));
        for ($i = 0; $i < count($models); $i++) for ($j = $i + 1; $j < count($models); $j++) {
            if ($models[$i]['kind'] === '' || $models[$i]['kind'] !== $models[$j]['kind']) continue;
            $a = $models[$i]['source_id']; $b = $models[$j]['source_id'];
            $key = $a . "\n" . $b . "\nmodel_family";
            if (isset($seen[$key])) continue;
            $seen[$key] = true;
            $out[] = ['source_a' => $a, 'source_b' => $b, 'kind' => 'model_family'];
        }
        return $out;
    }

    /** Строки-данные одного словаря: значение → подпись, в порядке n. */
    private function order(string $tbl): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$tbl]) as $r)
            $out[(string)$r['key_name']] = (string)$r['dir'];
        return $out;
    }

    /** Значение из словаря данных или запасное, если вход пуст. */
    private function enumValue(string $tbl, string $value, string $fallback): string
    {
        $allowed = array_keys($this->order($tbl));
        if ($value !== '' && in_array($value, $allowed, true)) return $value;
        return in_array($fallback, $allowed, true) || $allowed === [] ? $fallback : (string)$allowed[0];
    }

    /** Отказ вызова модели в форме model-proposal/1 с именованным кодом причины. */
    private function refused(string $code, string $provider, string $model, string $version, array $detail): array
    {
        return ['schema' => 'model-proposal/1', 'ok' => false, 'code' => $code, 'provider' => $provider, 'model' => $model,
            'model_version' => $version, 'package_id' => '', 'call_id' => '', 'source_id' => '', 'evidence_id' => '',
            'origin_kind' => 'model_proposal', 'trusted' => false, 'quarantine_status' => 'rejected', 'threats' => [],
            'claims' => [], 'budget' => ['cost' => 0, 'tokens' => 0, 'time_s' => 0, 'attempts' => (int)($detail['attempts'] ?? 0)],
            'detail' => $detail];
    }

    private static function id(string $prefix): string { return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4)); }
    private static function now(): string { return gmdate('Y-m-d\TH:i:s\Z'); }
}