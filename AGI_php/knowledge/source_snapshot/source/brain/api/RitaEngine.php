<?php
declare(strict_types=1);

require_once __DIR__ . '/../learning/RitaMind.php';
require_once __DIR__ . '/../competences/engineering/RitaEngineer.php';
require_once __DIR__ . '/../infra/RitaSettings.php';
require_once __DIR__ . '/../knowledge/registry/RitaDrafts.php';
require_once __DIR__ . '/../knowledge/registry/RitaRegistry.php';
require_once __DIR__ . '/../knowledge/registry/RitaVersions.php';
require_once __DIR__ . '/../knowledge/registry/RitaDrift.php';
require_once __DIR__ . '/../knowledge/registry/RitaIntegrity.php';
require_once __DIR__ . '/../knowledge/registry/RitaBulk.php';
require_once __DIR__ . '/../knowledge/registry/RitaTransfer.php';
require_once __DIR__ . '/../infra/RitaAudit.php';
require_once __DIR__ . '/../infra/RitaSnapshot.php';
require_once __DIR__ . '/../knowledge/registry/RitaHealth.php';
require_once __DIR__ . '/../infra/RitaSchema.php';

/**
 * Рита на сервере МИР: база знаний в MySQL (на разработке — SQLite через тот же слой), снимок для браузера, опыт
 * пользователей сайта. Разбор фраз и геометрия — в Rita/js/; структурированная инженерная проверка
 * доступна также на PHP (RitaEngineer), с той же базой правил и пропорций.
 *
 *   ensureKb()          — загрузить Rita/kb/*.sql (данные) в базу, если файлы изменились (хеш — rita_meta.kb_hash).
 *                         Схема таблиц — миграция 'rita' (Rita/kb/00-schema.sql). Выученное (rita_weight_learn,
 *                         rita_lexeme_learn) при обновлении базы знаний не трогается.
 *   snapshot()          — снимок для ядра JavaScript: { format, version, tables, learned, lexemes } (как Rita/tools/build-kb.mjs).
 *   feedback(uid, kind) — оценка, заметка, пример от пользователя сайта (rita_feedback) — на разбор человеком и агентом.
 *   listFeedback()      — опыт для разбора (администратору).
 *   saveLearned()       — общие выученные поправки и слова (администратор или агент переносит выученное на устройстве)
 *   photo(uid)          — образец зрения Риты «фото → эскиз» (rita_photo); listPhotos, photoSample, markPhoto — разбор.
 */
final class RitaEngine
{
    /** Таблицы снимка и порядок строк — как SNAPSHOT_TABLES в Rita/tools/build-kb.mjs. */
    public const SNAPSHOT = [
        'meta' => 'k', 'command' => 'ord, name', 'value_type' => 'name', 'slot' => 'command, ord, slot', 'enum_value' => 'enum, value',
        'slot_combo' => 'command, val_kind', 'type_fit' => 'val_kind, type', 'lexeme' => 'form, concept', 'cue_slot' => 'cue, command, slot',
        'enum_map' => 'concept, enum', 'const' => 'concept, slot', 'ref_role' => 'command, prep, slot', 'weight' => 'feature, target', 'stage' => 'seq', 'param' => 'k',
        'material' => 'name', 'thread' => 'size', 'unit' => 'form', 'numword' => 'form', 'example' => 'id',
        'part_role' => 'part', 'product' => 'name', 'product_param' => 'product, param', 'product_kind' => 'name', 'option' => 'scope, name', 'rule' => 'id', 'rule_fix' => 'id', 'genus' => 'word, product',
        // два режима — переходные (Rita/docs/16-CURRENT-STATE.md)
        'mode' => 'k', 'funnel_alias' => 'kind, from_value', 'requirement' => 'name', 'dialog_rule' => 'id', 'decision_criterion' => 'name',
        // свободное общение (02-talk-schema.sql, 78-talk.sql)
        'talk_act' => 'id', 'talk_reply' => 'act, ord, id', 'self' => 'k',
        // грамматика и смысл (03-grammar-schema.sql)
        'pos' => 'code', 'grammeme' => 'code', 'paradigm' => 'id', 'ending' => 'paradigm, gram', 'lemma' => 'lemma', 'affix' => 'affix', 'root' => 'root',
        'wf_model' => 'id', 'deriv' => 'derived, base, affix', 'role' => 'code', 'pattern' => 'id', 'frame' => 'command, role, slot', 'role_hint' => 'concept, role',
        // знания и связи (20-knowledge-schema.sql)
        'entity' => 'id', 'link' => 'from_id, to_id, rel', 'fact' => 'id', 'story_tpl' => 'id', 'book' => 'id', 'formula' => 'id', 'solver' => 'id',
        // рассуждение (30-reason-schema.sql)
        'reason' => 'id', 'answer_tpl' => 'id',
        // проектирование по контракту (Rita/tools/build-kb.mjs)
        'design_domain' => 'domain', 'design_var' => 'domain, var', 'design_calc' => 'domain, n, id', 'design_limit' => 'domain, id', 'design_child' => 'domain, n', 'design_emit' => 'domain, n',
        'draw_rule' => 'id', 'design_norm' => 'domain, n',
    ];
    /** Числовые столбцы: снимок отдаёт их числами (MySQL возвращает строки). */
    private const NUMERIC = ['w', 'ord', 'seq', 'v', 'factor', 'value', 'clearance', 'tap', 'delta', 'n', 'min_v', 'max_v', 'weight', 'anim', 'trans', 'year'];
    private const MAX_IMAGE = 3_000_000;

    public function __construct(private PDO $pdo, private string $kbDir) {}

    /** Разум Риты: выученные изделия, вопросы, оценка опыта (RitaMind.php). */
    public function mind(): RitaMind { $this->ensureKb(); return new RitaMind($this->pdo); }
    /** Задачи автономной работы и дерево хода (RitaTasks.php). */
    public function tasks(): RitaTasks { return new RitaTasks($this->pdo); }
    public function settings(): RitaSettings { $this->ensureKb(); return new RitaSettings($this->pdo); }
    public function drafts(): RitaDrafts { return new RitaDrafts($this->pdo); }
    public function examples(): RitaExamples { return new RitaExamples($this->pdo); }
    public function registry(): RitaRegistry { return new RitaRegistry($this->pdo); }
    /** Реестр версий, связей и анализ влияния (RitaVersions.php). */
    public function versions(): RitaVersions { return new RitaVersions($this->pdo); }
    /** Manifest доверенных артефактов и обнаружение drift (RitaDrift.php). */
    public function drift(): RitaDrift { return new RitaDrift($this->pdo, dirname(__DIR__, 3)); }
    /** Плановые проверки целостности с записью результата (RitaIntegrity.php). */
    public function integrity(): RitaIntegrity { return new RitaIntegrity($this->pdo, dirname(__DIR__, 3)); }
    /** Массовые проверка и применение версий одной транзакцией (RitaBulk.php). */
    public function bulk(): RitaBulk { return new RitaBulk($this->pdo); }
    /** Экспорт и импорт реестра версий, связей и состояний (RitaTransfer.php). */
    public function transfer(): RitaTransfer { return new RitaTransfer($this->pdo); }
    /** Журнал аудита: история реестра и manifest с фильтрами и выгрузкой (RitaAudit.php). */
    public function audit(): RitaAudit { return new RitaAudit($this->pdo); }
    /** Версионированный снимок реестра для отдельного зеркала (RitaSnapshot.php). */
    public function registrySnapshot(): RitaSnapshot { return new RitaSnapshot($this->pdo); }
    /** Готовность реестра для отказоустойчивости: хранилище и целостность активных версий (RitaHealth.php). */
    public function registryHealth(): RitaHealth { return new RitaHealth($this->pdo); }
    /** Безопасная миграция схемы реестра без потери данных и выученного слоя (RitaSchema.php). */
    public function registrySchema(): RitaSchema { return new RitaSchema($this->pdo, $this->kbDir . '/00-schema.sql'); }
    /** Инженерная проверка по актуальной базе, включая проверенные изделия из опыта. */
    public function engineer(array $in): array { return (new RitaEngineer($this->snapshot()))->assess($in); }

    /**
     * Настоящий серверный расчёт балки. Если администратор активировал опубликованную версию
     * rita.engineer.beam, её ограниченные пределы (config.limits) применяются поверх запроса; без активной
     * версии расчёт полностью прежний. Физика остаётся в RitaEngineer::beam, данные версии не исполняются.
     */
    public function beam(array $in): array
    {
        try { $active = $this->registry()->activeConfig('rita.engineer.beam'); }
        catch (Throwable $e) { error_log('rita beam registry: ' . $e->getMessage()); $active = null; }
        $limits = is_array($active['config']['limits'] ?? null) ? $active['config']['limits'] : [];
        $effective = $limits ? array_merge($in, $limits) : $in;
        $out = RitaEngineer::beam($effective);
        if ($active === null) return $out;
        $out['limits'] = [
            'safetyFactor' => (float)($effective['safetyFactor'] ?? RitaEngineer::DEFAULT_SAFETY_FACTOR),
            'deflectionRatio' => (float)($effective['deflectionRatio'] ?? RitaEngineer::DEFAULT_DEFLECTION_RATIO),
        ];
        $out['config'] = ['algorithmId' => 'rita.engineer.beam', 'source' => 'published',
            'version' => $active['version'], 'hash' => $active['hash']];
        return $out;
    }

    public static function fromEnv(PDO $pdo): self { return new self($pdo, dirname(__DIR__, 2) . '/kb'); }

    /** SQL-файлы данных базы знаний (без схемы). */
    private function dataFiles(): array
    {
        $files = glob($this->kbDir . '/*.sql') ?: [];
        sort($files);
        return array_values(array_filter($files, fn($f) => basename($f) !== '00-schema.sql'));
    }

    /** Операторы SQL с учётом кавычек: «;» и «--» внутри строк — часть данных. */
    public static function statements(string $sql): array
    {
        $out = []; $cur = ''; $q = false; $n = strlen($sql);
        for ($i = 0; $i < $n; $i++) {
            $c = $sql[$i];
            if ($q) { $cur .= $c; if ($c === "'") { if (($sql[$i + 1] ?? '') === "'") { $cur .= "'"; $i++; } else $q = false; } continue; }
            if ($c === "'") { $q = true; $cur .= $c; continue; }
            if ($c === '-' && ($sql[$i + 1] ?? '') === '-') { while ($i < $n && $sql[$i] !== "\n") $i++; $cur .= "\n"; continue; }
            if ($c === ';') { if (trim($cur) !== '') $out[] = trim($cur); $cur = ''; continue; }
            $cur .= $c;
        }
        if (trim($cur) !== '') $out[] = trim($cur);
        return $out;
    }

    /** Загрузить данные базы знаний, если они изменились. → { loaded, hash, statements } */
    public function ensureKb(): array
    {
        $files = $this->dataFiles();
        $hash = sha1(implode("\n", array_map(fn($f) => basename($f) . ':' . sha1_file($f), $files)));
        $have = $this->metaValue('kb_hash');
        if ($have === $hash) return ['loaded' => false, 'hash' => $hash, 'statements' => 0];
        $count = 0;
        $this->pdo->beginTransaction();
        try {
            foreach ($files as $f) {
                foreach (self::statements((string)file_get_contents($f)) as $st) { $this->pdo->exec($st); $count++; }
            }
            $this->setMeta('kb_hash', $hash);
            $this->setMeta('kb_loaded_at', gmdate('c'));
            $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
        return ['loaded' => true, 'hash' => $hash, 'statements' => $count];
    }

    private function metaValue(string $k): ?string
    {
        try {
            $s = $this->pdo->prepare('SELECT v FROM rita_meta WHERE k = :k');
            $s->execute(['k' => $k]);
            $v = $s->fetchColumn();
            return $v === false ? null : (string)$v;
        } catch (Throwable) { return null; }
    }

    private function setMeta(string $k, string $v): void
    {
        $this->pdo->prepare('REPLACE INTO rita_meta (k, v) VALUES (:k, :v)')->execute(['k' => $k, 'v' => $v]);
    }

    private function rows(string $sql, array $args = []): array
    {
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return array_map(function (array $r): array {
            foreach ($r as $k => $v) if ($v !== null && in_array($k, self::NUMERIC, true) && is_numeric($v)) $r[$k] = $v + 0;
            return $r;
        }, $s->fetchAll(PDO::FETCH_ASSOC));
    }

    /** Снимок базы знаний для ядра JavaScript + общие выученные поправки и слова. */
    public function snapshot(): array
    {
        $this->ensureKb();
        $tables = [];
        foreach (self::SNAPSHOT as $name => $order) $tables[$name] = $this->rows("SELECT * FROM rita_{$name} ORDER BY {$order}");
        $settings = (new RitaSettings($this->pdo))->all();
        $tables['param'] = array_map(fn($s) => ['k' => $s['key'], 'v' => $s['value'], 'note_ru' => $s['description']], $settings);
        $learned = $this->rows("SELECT feature, target, delta FROM rita_weight_learn WHERE scope = 'global' ORDER BY feature, target");
        $lexemes = $this->rows("SELECT form, concept, w, mode, lang FROM rita_lexeme_learn WHERE scope = 'global' ORDER BY form, concept");
        // Изделия, выученные из опыта и проверенные им (RitaMind) — всем, поверх базы знаний.
        $products = (new RitaMind($this->pdo))->trustedProducts();
        $version = substr(sha1(($this->metaValue('kb_hash') ?? '') . ':' . count($learned) . ':' . ($this->metaValue('learned_at') ?? '') . ':' . count($products) . ':' . ($this->metaValue('mind_at') ?? '') . ':' . json_encode($tables['param'])), 0, 12);
        return ['format' => 'rita-kb/1', 'version' => $version, 'tables' => $tables, 'learned' => $learned, 'lexemes' => $lexemes, 'products' => $products];
    }

    private static function id(string $prefix): string { return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4)); }
    private static function text(mixed $v, int $max): ?string
    {
        if ($v === null) return null;
        $s = trim((string)$v);
        return $s === '' ? null : mb_substr($s, 0, $max);
    }

    /** Факт от вошедшего пользователя: пока только в очередь примеров для проверки. */
    public function fact(string $uid, array $in): array
    {
        if (trim($uid) === '') throw new MirProblem(401, 'UNAUTHORIZED', 'Факты принимаются от вошедших.');
        foreach (['subject' => 60, 'predicate' => 20, 'object' => 200] as $key => $max) {
            $value = $in[$key] ?? null;
            if (!is_string($value) || trim($value) === '' || mb_strlen(trim($value)) > $max) {
                throw new MirProblem(422, 'VALIDATION_ERROR', "Поле {$key} обязательно и не должно превышать {$max} символов.");
            }
            $in[$key] = trim($value);
        }
        $this->ensureKb();
        $s = $this->pdo->prepare('SELECT 1 FROM rita_entity WHERE id = :id');
        $s->execute(['id' => $in['subject']]);
        if (!$s->fetchColumn()) throw new MirProblem(422, 'VALIDATION_ERROR', 'Неизвестная сущность.');
        $draft = json_encode(['subject' => $in['subject'], 'predicate' => $in['predicate'], 'object' => $in['object']], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        return $this->feedback($uid, 'example', ['text' => $draft, 'expect' => 'Проверить факт']);
    }

    /**
     * Оценка, заметка или пример от пользователя сайта. kind: rating { episodeAt, request, score, comment, correction },
     * note { kind: text | voice | screenshot | link, text, url, image (data:image/…) }, example { text, expect }.
     */
    public function feedback(?string $uid, string $kind, array $in): array
    {
        if (!in_array($kind, ['rating', 'note', 'example'], true)) throw new MirProblem(422, 'VALIDATION_ERROR', 'kind: rating | note | example');
        $noteKind = $kind === 'note' ? (string)($in['kind'] ?? '') : null;
        if ($kind === 'note' && !in_array($noteKind, ['text', 'voice', 'screenshot', 'link'], true)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Заметка: kind — text, voice, screenshot или link.');
        if ($kind === 'example' && (self::text($in['text'] ?? null, 4000) === null || self::text($in['expect'] ?? null, 4000) === null)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Пример: text и expect.');
        $image = null;
        if ($kind === 'note' && is_string($in['image'] ?? null)) {
            if (!preg_match('#^data:image/(png|jpeg|webp);base64,[A-Za-z0-9+/=]+$#', $in['image'])) throw new MirProblem(422, 'VALIDATION_ERROR', 'Снимок — data:image/png|jpeg|webp;base64.');
            if (strlen($in['image']) > self::MAX_IMAGE) throw new MirProblem(413, 'TOO_LARGE', 'Снимок больше 3 МБ.');
            $image = $in['image'];
        }
        $row = [
            'id' => self::id('fb'), 'at' => gmdate('c'), 'user_id' => $uid, 'kind' => $kind,
            'episode_at' => self::text($in['episodeAt'] ?? null, 40), 'request' => self::text($in['request'] ?? ($in['text'] ?? null), 4000),
            'score' => isset($in['score']) && is_numeric($in['score']) ? max(-5, min(5, (int)$in['score'])) : null,
            'comment' => self::text($in['comment'] ?? null, 4000), 'correction' => self::text($in['correction'] ?? ($in['expect'] ?? null), 4000),
            'note_kind' => $noteKind, 'text' => self::text($kind === 'note' ? ($in['text'] ?? null) : null, 8000),
            'url' => self::text($in['url'] ?? null, 2000), 'image' => $image,
        ];
        if ($row['url'] !== null && !preg_match('#^https?://#', $row['url'])) throw new MirProblem(422, 'VALIDATION_ERROR', 'Ссылка — http(s)://');
        $cols = array_keys($row);
        $this->pdo->prepare('INSERT INTO rita_feedback (' . implode(', ', $cols) . ') VALUES (:' . implode(', :', $cols) . ')')->execute($row);
        return ['ok' => true, 'id' => $row['id']];
    }

    /** Опыт пользователей для разбора: новые первыми; снимок — отдельно по id. */
    public function listFeedback(int $limit = 100, ?string $status = null): array
    {
        $limit = max(1, min(500, $limit));
        $where = $status !== null ? 'WHERE status = :s' : '';
        $rows = $this->rows("SELECT id, at, user_id, kind, episode_at, request, score, comment, correction, note_kind, text, url, status, CASE WHEN image IS NULL THEN 0 ELSE 1 END AS has_image FROM rita_feedback {$where} ORDER BY at DESC LIMIT {$limit}", $status !== null ? ['s' => $status] : []);
        return ['feedback' => $rows];
    }

    public function feedbackImage(string $id): ?string
    {
        $s = $this->pdo->prepare('SELECT image FROM rita_feedback WHERE id = :id');
        $s->execute(['id' => $id]);
        $v = $s->fetchColumn();
        return is_string($v) ? $v : null;
    }

    /** Отметить разобранное: status — new | seen | used (стало примером, словом, весом) | rejected. */
    public function markFeedback(string $id, string $status): array
    {
        if (!in_array($status, ['new', 'seen', 'used', 'rejected'], true)) throw new MirProblem(422, 'VALIDATION_ERROR', 'status: new | seen | used | rejected');
        $this->pdo->prepare('UPDATE rita_feedback SET status = :s WHERE id = :id')->execute(['s' => $status, 'id' => $id]);
        return ['ok' => true];
    }

    /**
     * Образец зрения Риты «фото → эскиз» (Rita/docs/14-SKILLS.md): { image (data:image/…), name,
     * summary, params, result, entities, label? } — только от вошедших (фото — личное).
     */
    public function photo(string $uid, array $in): array
    {
        $image = $in['image'] ?? null;
        if (!is_string($image) || !preg_match('#^data:image/(png|jpeg|webp);base64,[A-Za-z0-9+/=]+$#', $image)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Фото — data:image/png|jpeg|webp;base64.');
        if (strlen($image) > self::MAX_IMAGE) throw new MirProblem(413, 'TOO_LARGE', 'Фото больше 3 МБ.');
        $json = function (string $k, int $max) use ($in): ?string {
            if (!isset($in[$k])) return null;
            $v = json_encode($in[$k], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($v === false || strlen($v) > $max) throw new MirProblem(413, 'TOO_LARGE', "Поле {$k} слишком большое.");
            return $v;
        };
        $row = [
            'id' => self::id('ph'), 'at' => gmdate('c'), 'user_id' => $uid, 'name' => self::text($in['name'] ?? null, 200),
            'summary' => self::text($in['summary'] ?? null, 2000), 'params' => $json('params', 4000), 'result' => $json('result', 60000),
            'entities' => $json('entities', 400000), 'label' => self::text($in['label'] ?? null, 80), 'image' => $image,
        ];
        $cols = array_keys($row);
        $this->pdo->prepare('INSERT INTO rita_photo (' . implode(', ', $cols) . ') VALUES (:' . implode(', :', $cols) . ')')->execute($row);
        return ['ok' => true, 'id' => $row['id']];
    }

    /** Образцы фото на разбор (администратору): без фото и элементов — их по id. */
    public function listPhotos(int $limit = 100, ?string $status = null): array
    {
        $limit = max(1, min(500, $limit));
        $where = $status !== null ? 'WHERE status = :s' : '';
        $rows = $this->rows("SELECT id, at, user_id, name, summary, params, result, label, correction, status FROM rita_photo {$where} ORDER BY at DESC LIMIT {$limit}", $status !== null ? ['s' => $status] : []);
        foreach ($rows as &$r) foreach (['params', 'result'] as $k) $r[$k] = $r[$k] !== null ? json_decode((string)$r[$k], true) : null;
        return ['photos' => $rows];
    }

    /** Один образец целиком: фото и элементы эскиза. */
    public function photoSample(string $id): ?array
    {
        $s = $this->pdo->prepare('SELECT id, at, name, summary, params, result, entities, label, correction, image, status FROM rita_photo WHERE id = :id');
        $s->execute(['id' => $id]);
        $r = $s->fetch(PDO::FETCH_ASSOC);
        if (!$r) return null;
        foreach (['params', 'result', 'entities'] as $k) $r[$k] = $r[$k] !== null ? json_decode((string)$r[$k], true) : null;
        return $r;
    }

    /** Разметка образца: класс узла, исправление, статус (new | seen | used | rejected). */
    public function markPhoto(string $id, array $in): array
    {
        $set = []; $p = ['id' => $id];
        if (array_key_exists('label', $in)) { $set[] = 'label = :label'; $p['label'] = self::text($in['label'], 80); }
        if (array_key_exists('correction', $in)) { $set[] = 'correction = :c'; $p['c'] = is_string($in['correction']) ? self::text($in['correction'], 60000) : json_encode($in['correction'], JSON_UNESCAPED_UNICODE); }
        if (array_key_exists('status', $in)) {
            if (!in_array($in['status'], ['new', 'seen', 'used', 'rejected'], true)) throw new MirProblem(422, 'VALIDATION_ERROR', 'status: new | seen | used | rejected');
            $set[] = 'status = :s'; $p['s'] = $in['status'];
        }
        if (!$set) throw new MirProblem(422, 'VALIDATION_ERROR', 'Нечего менять: label, correction или status.');
        $this->pdo->prepare('UPDATE rita_photo SET ' . implode(', ', $set) . ' WHERE id = :id')->execute($p);
        return ['ok' => true];
    }

    /** Общие выученные поправки и слова (заменяют прежние общие). */
    public function saveLearned(array $in): array
    {
        $learned = is_array($in['learned'] ?? null) ? array_slice($in['learned'], 0, 20000) : [];
        $lexemes = is_array($in['lexemes'] ?? null) ? array_slice($in['lexemes'], 0, 5000) : [];
        $at = gmdate('c');
        $this->pdo->beginTransaction();
        try {
            $this->pdo->exec("DELETE FROM rita_weight_learn WHERE scope = 'global'");
            $w = $this->pdo->prepare("INSERT INTO rita_weight_learn (feature, target, scope, delta, n, at) VALUES (:f, :t, 'global', :d, 1, :at)");
            foreach ($learned as $r) {
                if (!is_array($r) || !is_numeric($r['delta'] ?? null)) continue;
                $f = mb_substr((string)($r['feature'] ?? ''), 0, 80); $t = mb_substr((string)($r['target'] ?? ''), 0, 40);
                if ($f === '' || $t === '') continue;
                $w->execute(['f' => $f, 't' => $t, 'd' => (float)$r['delta'], 'at' => $at]);
            }
            $this->pdo->exec("DELETE FROM rita_lexeme_learn WHERE scope = 'global'");
            $l = $this->pdo->prepare("INSERT INTO rita_lexeme_learn (form, concept, w, mode, lang, scope, at) VALUES (:form, :c, :w, :m, :lang, 'global', :at)");
            foreach ($lexemes as $r) {
                if (!is_array($r) || ($r['form'] ?? '') === '' || ($r['concept'] ?? '') === '') continue;
                $mode = in_array($r['mode'] ?? 'stem', ['stem', 'prefix', 'exact'], true) ? $r['mode'] : 'stem';
                $l->execute(['form' => mb_substr((string)$r['form'], 0, 60), 'c' => mb_substr((string)$r['concept'], 0, 40), 'w' => (float)($r['w'] ?? 1), 'm' => $mode,
                    'lang' => mb_substr((string)($r['lang'] ?? 'ru'), 0, 4), 'at' => $at]);
            }
            $this->setMeta('learned_at', $at);
            $this->pdo->commit();
        } catch (Throwable $e) { $this->pdo->rollBack(); throw $e; }
        return ['ok' => true, 'learned' => count($learned), 'lexemes' => count($lexemes), 'at' => $at];
    }
}
