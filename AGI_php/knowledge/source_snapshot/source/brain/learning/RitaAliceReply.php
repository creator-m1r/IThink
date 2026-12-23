<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/learning/RitaRead.php';
require_once dirname(__DIR__) . '/learning/RitaLearn.php';
require_once dirname(__DIR__) . '/perception/RitaPerceive.php';

/**
 * Алиса — источник дополнительных знаний в разговоре (D-676m). Вопрос человека уходит локальной модели Алисы
 * (YandexGPT-5 Lite, llama-server, строка rita_search_model из alice.reply.model) через research.search — ответ
 * записывается в граф утверждений как предложение модели (trusted = false). Затем Рита читает ответ своим чтением
 * (RitaRead::readSentence): каждое предложение проходит её разбор, понятые определения, состав и рассказы о понятиях
 * ложатся во временную память с цитатой и меткой источника alice:<сессия>#<ход> — непроверенными; в постоянную память
 * их переносит только руководитель. Ответ человеку: свой твёрдый ответ Риты остаётся, новое от Алисы — дописано с
 * пометкой «не проверено»; слабый ответ (не знает) заменяется тем, что Рита поняла из ответа Алисы, с той же пометкой.
 *
 * Порядок здесь, слова и пороги — данные rita_order alice.reply (99-alice-reply.sql). Живой вызов модели — только при
 * RITA_MODEL=on или RITA_NET=on (приложение включает его переключателем «Алиса помогает»).
 */
final class RitaAliceReply
{
    private array $cfg;

    public function __construct(private RitaMemory $mem, private RitaWord $word, private RitaWorld $world, private RitaSentence $parser)
    {
        $this->cfg = array_column($mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'alice.reply' AND version = 1 ORDER BY n"), 'dir', 'key_name');
    }

    private function c(string $k, string $d = ''): string { return (string)($this->cfg[$k] ?? $d); }
    private function list(string $k): array { return array_values(array_filter(array_map('trim', explode('|', $this->c($k))), fn($x) => $x !== '')); }

    /** Включено и живой вызов разрешён. */
    public function on(): bool
    {
        if ($this->c('on', '0') !== '1') return false;
        return strtolower((string)getenv('RITA_MODEL')) === 'on' || strtolower((string)getenv('RITA_NET')) === 'on';
    }

    /**
     * Ответ ядра $r на реплику $text → тот же ответ, дополненный Алисой (или прежний, если Алиса не нужна или молчит).
     * $ask — вызов порта research.search (fn(array $payload): array).
     */
    public function apply(string $session, string $text, array $r, callable $ask, ?RitaTrace $trace = null): array
    {
        if (!$this->on()) return $r;
        $act = (string)($r['act'] ?? '');
        if ($this->list('acts') !== [] && !in_array($act, $this->list('acts'), true)) return $r;
        $words = preg_split('/[^\p{L}\p{N}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if (count($words) < (int)$this->c('min_words', '2')) return $r;

        $prompt = str_replace('{question}', trim($text), $this->c('prompt', '{question}'));
        try { $res = $ask(['question' => trim($text), 'models' => [$this->c('model', 'alice-local')], 'prompt' => $prompt, 'system' => $this->c('system')]); }
        catch (Throwable) { return $r; }
        $answer = trim((string)($res['answers'][0]['claim'] ?? ''));
        if ($answer === '') { $trace?->step('alice', 'alice.reply@1', 'нет ответа модели'); return $r; }

        // Рита читает ответ Алисы своим чтением: каждое предложение — её разбор, понятое — во временную память.
        $src = $this->c('source', 'alice-chat') . ':' . $session . '#' . (int)($r['turn'] ?? 0);
        $reader = new RitaRead($this->mem, $this->word, true);   // запись: самоизученное (status self), человек утверждает
        $learner = new RitaLearn($this->mem, $this->world, $this->word);
        $understood = []; $conflicts = []; $counts = []; $prev = null;
        foreach ($this->sentences($answer) as $s) {
            try { $read = $reader->readSentence($this->parser, $this->world, $learner, $s, $prev, $src); }
            catch (Throwable) { $read = ['status' => 'not_understood', 'claims' => [], 'subject' => null]; }
            $st = (string)($read['status'] ?? 'not_understood');
            $counts[$st] = ($counts[$st] ?? 0) + 1;
            if ($st === 'conflict') $conflicts[] = $s;
            elseif ($st !== 'not_understood') $understood[] = ['s' => $s, 'status' => $st, 'subject' => (string)($read['subject'] ?? $prev ?? '')];
            if (!empty($read['subject'])) $prev = (string)$read['subject'];
        }
        $this->world->setContext(null);
        $trace?->step('alice', 'alice.reply@1', 'ответ ' . mb_strlen($answer) . ' зн.; прочитано: ' . json_encode($counts, JSON_UNESCAPED_UNICODE));

        $reply = trim((string)($r['reply'] ?? ''));
        $this->lesson($session, (int)($r['turn'] ?? 0), $text, $answer, $reply, $counts, $understood);
        // Режим «отвечает Алиса, Рита учится» (alice.reply.mode = alice_first): человеку — ответ Алисы как есть,
        // свой ответ Рита держит для сравнения в журнале уроков.
        if ($this->c('mode') === 'alice_first') {
            $r['rita_reply'] = $reply;
            $r['reply'] = trim($answer . ($this->c('say_alice_first') !== '' ? "\n\n" . $this->c('say_alice_first') : ''));
            $r['alice'] = ['answer' => $answer, 'read' => $counts, 'mode' => 'alice_first', 'src' => $src, 'trusted' => false];
            return $r;
        }
        $weak = $this->weak($r);
        $lines = [];
        if ($weak) {
            // Свой ответ слабый: то, что Рита поняла из ответа Алисы; не поняла ничего — ответ Алисы как есть.
            $body = $understood !== [] ? implode(' ', array_column($understood, 's')) : $answer;
            $lines[] = $this->c('say_lead') !== '' ? $this->c('say_lead') . ' ' . $body : $body;
        } else {
            $lines[] = $reply;
            // Дописывается только сказанное о предмете ответа Риты (понятия её утверждений): чужая тема не примешивается.
            $topics = [];
            foreach ((array)($r['claims'] ?? []) as $c) foreach ((array)($c['roles'] ?? []) as $v) if (is_string($v) && str_starts_with($v, 'obj:')) $topics[$v] = true;
            $news = array_values(array_filter($understood, fn($u) => in_array($u['status'], $this->list('new_statuses'), true)
                && ($topics === [] || isset($topics[(string)($u['subject'] ?? '')]))));
            $news = array_slice(array_column($news, 's'), 0, max(0, (int)$this->c('add_max', '2')));
            if ($news !== []) $lines[] = $this->c('say_add') . ' ' . implode(' ', $news);
        }
        if ($conflicts !== []) $lines[] = str_replace('{s}', implode(' ', array_slice($conflicts, 0, 2)), $this->c('say_conflict', '{s}'));
        $r['reply'] = implode("\n\n", array_filter($lines, fn($x) => trim($x) !== ''));
        $r['alice'] = ['answer' => $answer, 'read' => $counts, 'weak' => $weak, 'src' => $src, 'claim_id' => (string)($res['answers'][0]['claim_id'] ?? ''),
            'trusted' => false];
        return $r;
    }

    /**
     * Урок по ответу Алисы (rita_alice_lesson): как построен ответ — длина в знаках и словах, предложения и их средняя
     * длина, какие конструкции Рита распознала своим чтением (статусы RitaRead), первые слова предложений; рядом —
     * собственный ответ Риты для сравнения. Только запись наблюдений: выводы и правила — отдельный шаг под присмотром.
     */
    private function lesson(string $session, int $turn, string $question, string $answer, string $own, array $counts, array $understood): void
    {
        try {
            $this->mem->exec('CREATE TABLE IF NOT EXISTS rita_alice_lesson (id INTEGER PRIMARY KEY, at TEXT, session TEXT, turn INTEGER, question TEXT, answer TEXT,'
                . ' chars INTEGER, words INTEGER, sentences INTEGER, words_per_sentence REAL, read_json TEXT, openers TEXT, rita_reply TEXT)');
            $sent = $this->sentences($answer);
            $words = count(preg_split('/[^\p{L}\p{N}-]+/u', $answer, -1, PREG_SPLIT_NO_EMPTY) ?: []);
            $openers = array_map(fn($x) => implode(' ', array_slice(preg_split('/\s+/u', $x) ?: [], 0, 2)), $sent);
            $this->mem->exec('INSERT INTO rita_alice_lesson (at, session, turn, question, answer, chars, words, sentences, words_per_sentence, read_json, openers, rita_reply)'
                . ' VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [gmdate('Y-m-d H:i:s'), $session, $turn, $question, $answer, mb_strlen($answer), $words, count($sent),
                count($sent) ? round($words / count($sent), 2) : 0, json_encode(['status' => $counts, 'understood' => count($understood)], JSON_UNESCAPED_UNICODE),
                json_encode($openers, JSON_UNESCAPED_UNICODE), $own]);
        } catch (Throwable) {}
    }

    /** Ответ ядра слабый: пуст, нет твёрдых утверждений или в нём слова незнания (данные weak_reply). */
    private function weak(array $r): bool
    {
        $reply = trim((string)($r['reply'] ?? ''));
        if ($reply === '') return true;
        $solid = $this->list('solid_status') ?: ['known', 'computed', 'proved', 'derived'];
        $st = array_values(array_filter(array_map(fn($c) => is_array($c) ? (string)($c['status'] ?? '') : '', (array)($r['claims'] ?? [])), fn($x) => $x !== ''));
        if ($st === [] || array_diff($st, $solid) !== []) return true;
        $re = $this->c('weak_reply');
        return $re !== '' && @preg_match('/' . $re . '/iu', $reply) === 1;
    }

    /** Предложения ответа: по концам предложений, без пустых и служебных строк. */
    private function sentences(string $t): array
    {
        $t = preg_replace('/```.*?```/su', ' ', $t) ?? $t;   // код — не предложения для чтения (урок пишется по тексту вокруг)
        $t = preg_replace('/\s+/u', ' ', strip_tags($t)) ?? $t;
        $t = preg_replace('/[*#_`]+/u', '', $t) ?? $t;
        $out = [];
        foreach (preg_split('/(?<=[.!?…])\s+(?=\p{Lu}|\d)/u', trim($t)) ?: [] as $s) {
            $s = trim($s);
            if (mb_strlen($s) >= 6) $out[] = $s;
        }
        return array_slice($out, 0, max(1, (int)$this->c('max_sentences', '8')));
    }
}
