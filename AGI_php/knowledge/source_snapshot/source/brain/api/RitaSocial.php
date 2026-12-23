<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/think/RitaThink.php';
require_once __DIR__ . '/../language/understanding/RitaDialogueRoute.php';
require_once __DIR__ . '/../language/speech/RitaSpeechWords.php';
require_once __DIR__ . '/../language/speech/RitaDiscourse.php';
require_once __DIR__ . '/../language/speech/RitaSpeechPlan.php';

/**
 * Рита в общении с людьми (D-312r, Rita/docs/67-SOCIAL.md): черновик ответа от имени владельца. Рита определяет, что
 * человек делает репликой (данные social.act: делится, уходит, шутит, ставит границу, спрашивает о владельце…),
 * выбирает шифр ответа (данные rita_social_shape: последовательность ролей) и собирает его из слов ролей (rita_social_part),
 * либо отвечает ядром мышления (вопрос о мире), помнит темы разговора (rita_social_topic) и помечает, где решать
 * владельцу (social.flag). Отправляет только человек: правка владельца — опыт (rita_social_log, rita_social_pick).
 *
 * Шифр — не готовая фраза, а порядок ролей: «глад + вопрос о вкусе» собирается в «Приятно познакомиться! Что тебя…».
 * Выбор шифра — мышление Риты, видно в «think»: вид реплики, тема, какие шифры были взвешены и почему выбран этот.
 *
 * Сведения о владельце — профиль (JSON вне git: поля about, name…); чего в профиле нет — не выдумывается.
 */
final class RitaSocial
{
    private RitaThink $think;
    /** @var array<string, bool> роль задаёт вопрос */
    private array $asks = [];
    private ?RitaWord $word = null;
    private ?string $unknownWord = null;
    private ?string $option2 = null;
    /** @var array<string, array<string, float>> склонности вида к ролям */
    private array $bias = [];
    /** Смысловой маршрут реплики (f9-2-4): вид по смыслу из проверенных правил; образцы social.act — запасной путь. */
    private ?RitaDialogueRoute $dialogueRoute = null;

    /** @var callable(): int время разговора (unix) */
    private $now;

    public function __construct(private RitaMemory $mem, private array $profile = [], ?callable $now = null)
    {
        $this->think = new RitaThink($mem);
        $this->now = $now ?? static fn(): int => time();
    }

    /** Реплика собеседника → { id, act, draft, flags: [пояснения], topic, shape, think: [ход мысли], triage }. */
    public function draft(string $chat, string $text): array
    {
        $low = mb_strtolower(trim($text));
        foreach ($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'social.strip' AND version = 1 ORDER BY n") as $r)
            $low = (string)preg_replace('/' . $r['key_name'] . '/u', '', $low);
        $turn = (int)$this->mem->value('SELECT COUNT(*) FROM rita_social_log WHERE chat = ?', [$chat]);
        $wasQuestion = str_contains((string)($this->mem->value('SELECT draft FROM rita_social_log WHERE chat = ? ORDER BY id DESC LIMIT 1', [$chat]) ?? ''), '?');
        $recentTexts = array_column($this->mem->rows('SELECT incoming FROM rita_social_log WHERE chat = ? ORDER BY id DESC LIMIT 3', [$chat]), 'incoming');
        $repeated = $low !== '' && in_array($low, array_map(fn($t) => mb_strtolower(trim((string)$t)), $recentTexts), true);
        [$act, $topic] = $this->act($low);
        // Смысловой маршрут (f9-2-4): понятный по смыслу вид подставляется первым, образцы social.act остаются
        // запасным путём. Тема по-прежнему берётся из образца, чтобы шифр ответа её не потерял.
        $route = $this->semanticRoute($text);
        if ($route !== null && ($route['route'] ?? '') === 'semantic') {
            $semAct = $this->dialogueRoute->socialAct(is_string($route['kind'] ?? null) ? (string)$route['kind'] : null);
            if ($semAct !== null) $act = $semAct;
        }
        $option2 = $this->option2;
        $secondary = $this->secondary($text, $act);
        $this->option2 = $option2;
        $this->unknownWord = $act === 'unknown' ? $this->unknownWord($text) : null;
        $this->answer($chat, $act);
        $flags = [];
        $think = ['act: ' . $act . ($topic !== null ? ', topic: ' . $topic : '')];
        if ($route !== null) $think[] = 'route: ' . $route['route'] . ($route['kind'] !== null ? ' (' . $route['kind'] . ')' : '');
        if ($act === 'person_name' && $topic !== null) {
            $this->mem->exec('REPLACE INTO rita_social_fact (chat, k, v, turn) VALUES (?,?,?,?)', [$chat, 'name', $topic, $turn]);
            $think[] = 'memory: name';
        }
        if ($secondary !== null) $think[] = 'act2: ' . $secondary;
        if ($topic !== null) {
            // Новая тема заменяет прежние: к старым не возвращаемся, пока собеседник сам о них не заговорит.
            $this->mem->exec("UPDATE rita_social_topic SET asked = 1 WHERE chat = ? AND kind = 'like' AND topic <> ?", [$chat, $topic]);
            $this->mem->exec('REPLACE INTO rita_social_topic (chat, topic, kind, turn, asked) VALUES (?, ?, ?, ?, 0)', [$chat, $topic, $act === 'boundary' ? 'no_go' : 'like', $turn]);
        }
        if ($act === 'boundary') $this->mem->exec("UPDATE rita_social_topic SET kind = 'no_go' WHERE chat = ? AND turn = (SELECT MAX(turn) FROM rita_social_topic WHERE chat = ? AND kind = 'like')", [$chat, $chat]);
        $draft = null; $shape = null;
        if ($act !== 'unknown') {
            $r = $this->reply($chat, $act, $topic, $turn, $flags, $think, $secondary !== null, $text);
            $draft = $r['text'] ?? null; $shape = $r['shape'] ?? null;
        } else {
            // Не бытовая реплика. Вопрос о мире — ядру, и в чат идёт только уверенный ответ (social.say core_ok); утверждение
            // к ядру не идёт: оно выучило бы слова незнакомого человека как знание. Иначе — переспросить, потом звать владельца.
            if (preg_match('/' . $this->say('question') . '/u', $low)) {
                $r = $this->think->think('social:' . $chat, $text, ['live_speech' => true]);
                $kinds = array_column((array)($r['claims'] ?? []), 'kind');
                $think[] = 'path: core, claims: ' . implode(' ', $kinds);
                if ($kinds !== [] && ($r['reply'] ?? '') !== '' && !array_diff($kinds, explode('|', $this->say('core_ok')))) $draft = (string)$r['reply'];
            }
            if ($draft === null) {
                $c = $this->reply($chat, $act, null, $turn, $flags, $think, $secondary !== null, $text);
                $draft = $c['text'] ?? null; $shape = $c['shape'] ?? null;
            }
            if ($draft === null) $flags[] = $this->flag('unknown');
            // Вопрос к «тебе» — о владельце: ядро отвечает взглядами Риты, это надо проверить.
            $you = $this->say('you');
            if ($draft !== null && $shape === null && $you !== '' && preg_match('/(?<!\p{L})(' . $you . ')(?!\p{L})/u', $low)) $flags[] = $this->flag('about_owner');
        }
        if ($draft !== null && $repeated) {
            $w = $this->mem->rows("SELECT word FROM rita_social_part WHERE role = 'repeat_user' ORDER BY n");
            if ($w !== []) { $draft = (string)$w[$turn % count($w)]['word'] . ' ' . $draft; $think[] = 'engine: repeated message'; }
        }
        if ($draft !== null && $wasQuestion && in_array($act, ['short', 'agreement', 'disagreement', 'partial_agree', 'uncertain'], true)) {
            $ack = $this->mem->rows("SELECT word FROM rita_social_part WHERE role = 'answer_ack' ORDER BY n");
            if ($ack !== []) { $draft = (string)$ack[$turn % count($ack)]['word'] . ' ' . $draft; $think[] = 'engine: answer acknowledged'; }
        }
        $name = trim((string)($this->mem->value("SELECT v FROM rita_social_fact WHERE chat = ? AND k = 'name'", [$chat]) ?? ''));
        if ($name !== '') $name = mb_strtoupper(mb_substr($name, 0, 1)) . mb_substr($name, 1);
        if ($name === '') $name = trim((string)($this->profile['name'] ?? ''));
        if ($draft !== null && $name !== '' && !str_starts_with($draft, $name)
            && $this->mem->value('SELECT act FROM rita_social_address WHERE act = ?', [$act]) !== null
            && !$this->addressedRecently($chat, $name)) {
            $draft = $name . ', ' . mb_strtolower(mb_substr($draft, 0, 1)) . mb_substr($draft, 1);
            $think[] = 'engine: addressed by name';
        }
        foreach (['meet', 'money', 'boundary'] as $f) if ($act === $f) $flags[] = $this->flag($f);
        // Похоже на бота или мошенника — не отвечать: черновика нет, решает владелец.
        $tri = $this->triage($chat, $text);
        if ($tri['bot'] >= 1) { $draft = null; $flags[] = $this->flag('bot'); $think[] = 'triage: bot, silent'; }
        $draft ??= '';
        $this->mem->exec('INSERT INTO rita_social_log (chat, incoming, act, draft, flags, at) VALUES (?, ?, ?, ?, ?, ?)', [$chat, $text, $act, $draft, implode('; ', $flags), date('c')]);
        $id = (int)$this->mem->value('SELECT MAX(id) FROM rita_social_log');
        // Шифр запоминается: по нему Рита учится (что владелец отправил как есть — то и сильнее).
        if ($shape !== null && $draft !== '') $this->mem->exec('INSERT INTO rita_social_pick (log_id, chat, act, shape) VALUES (?, ?, ?, ?)', [$id, $chat, $act, $shape]);
        return ['id' => $id, 'act' => $act, 'secondary' => $secondary, 'draft' => $draft, 'flags' => $flags, 'topic' => $topic, 'shape' => $shape, 'think' => $think, 'triage' => $tri,
            'route' => $route !== null ? ['route' => $route['route'], 'kind' => $route['kind'], 'rule' => $route['rule']] : null];
    }

    /** Смысловой маршрут реплики (f9-2-4): вид хода по проверенным правилам; null — маршрут недоступен. */
    private function semanticRoute(string $text): ?array
    {
        if (trim($text) === '') return null;
        try { return ($this->dialogueRoute ??= new RitaDialogueRoute($this->mem))->route(trim($text)); }
        catch (\Throwable) { return null; }
    }

    /**
     * Отсев (не ответ): признаки бота или мошенника по всей переписке собеседника (данные social.bot) и совпадение с
     * тем, что ищет владелец (профиль: looking_for — слова через запятую). → { bot: 0…1, signals, match: [слова] }.
     */
    public function triage(string $chat, string $now = ''): array
    {
        $all = mb_strtolower(implode("\n", [...array_column($this->mem->rows('SELECT incoming FROM rita_social_log WHERE chat = ?', [$chat]), 'incoming'), $now]));
        $score = 0.0; $signals = [];
        foreach ($this->mem->rows("SELECT key_name, dir, note_ru FROM rita_order WHERE tbl = 'social.bot' AND version = 1 ORDER BY n") as $r)
            if (@preg_match('/' . $r['key_name'] . '/um', $all)) { $score += (float)$r['dir']; $signals[] = (string)$r['note_ru']; }
        $want = array_filter(array_map('trim', explode(',', mb_strtolower((string)($this->profile['looking_for'] ?? '')))));
        $match = array_values(array_filter($want, fn($w) => $w !== '' && str_contains($all, $w)));
        // Кто пишет: признаки рода (social.gender) — по большинству; поровну или нет признаков — null.
        $g = ['f' => 0, 'm' => 0];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'social.gender' AND version = 1") as $r)
            $g[(string)$r['dir']] += (int)@preg_match_all('/' . $r['key_name'] . '/u', $all);
        $gender = $g['f'] > $g['m'] ? 'f' : ($g['m'] > $g['f'] ? 'm' : null);
        return ['bot' => min(1.0, round($score, 2)), 'signals' => $signals, 'match' => $match, 'gender' => $gender];
    }

    /** Честный режим: Рита пишет сама — первое сообщение представляет её помощницей владельца (social.disclose). */
    public function intro(string $kind = 'intro'): string
    {
        $t = (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'social.disclose' AND version = 1 AND key_name = ?", [$kind]) ?? '');
        return str_replace('{owner:name}', (string)($this->profile['name'] ?? ''), $t);
    }

    /**
     * Владелец отправил свой вариант → доля правки (0 — как есть, 1 — переписано целиком); шифр получает опыт.
     * Рита отправила сама ($auto) — владелец ничего не оценивал: текст записан, опыта нет (иначе шифр хвалит сам себя).
     */
    public function sent(int $id, string $text, bool $auto = false): ?float
    {
        if ($auto) { $this->mem->exec('UPDATE rita_social_log SET sent = ? WHERE id = ?', [$text, $id]); return null; }
        $d = (string)($this->mem->value('SELECT draft FROM rita_social_log WHERE id = ?', [$id]) ?? '');
        similar_text(mb_strtolower($d), mb_strtolower($text), $pct);
        $edit = $d === '' ? 1.0 : round(1 - $pct / 100, 3);
        $this->mem->exec('UPDATE rita_social_log SET sent = ?, edit = ? WHERE id = ?', [$text, $edit, $id]);
        $this->mem->exec('UPDATE rita_social_pick SET kept = ? WHERE log_id = ?', [$edit <= 0.2 ? 1 : 0, $id]);
        return $edit;
    }

    /** Сильные и слабые стороны по видам реплик: сколько черновиков, доля отправленных почти без правки. */
    public function report(): array
    {
        return $this->mem->rows("SELECT act, COUNT(*) AS drafts, SUM(CASE WHEN sent IS NOT NULL THEN 1 ELSE 0 END) AS sent,
            ROUND(AVG(edit), 2) AS edit, SUM(CASE WHEN edit IS NOT NULL AND edit <= 0.2 THEN 1 ELSE 0 END) AS as_is
            FROM rita_social_log GROUP BY act ORDER BY drafts DESC");
    }

    /** Опыт шифров: сколько раз выбран, отправлен как есть, оживил и погасил разговор — то, по чему Рита учит выбор. */
    public function shapes(): array
    {
        return $this->mem->rows("SELECT act, shape, COUNT(*) AS used, SUM(CASE WHEN kept = 1 THEN 1 ELSE 0 END) AS kept,
            SUM(CASE WHEN alive = 1 THEN 1 ELSE 0 END) AS alive, SUM(CASE WHEN alive = -1 THEN 1 ELSE 0 END) AS fade
            FROM rita_social_pick GROUP BY act, shape ORDER BY act, used DESC");
    }

    /**
     * Слабые места — то, ради чего Рита общается сама: чего она не поняла, где не хватило сведений, какие шифры гасят
     * разговор, что владелец переписал. → { unknown, no_profile, fading, rewritten }.
     */
    public function gaps(int $limit = 15): array
    {
        return [
            'unknown' => $this->mem->rows("SELECT incoming, COUNT(*) AS times FROM rita_social_log WHERE act = 'unknown' AND (draft = '' OR id IN (SELECT log_id FROM rita_social_pick)) GROUP BY incoming ORDER BY times DESC, MAX(id) DESC LIMIT " . $limit),
            'no_profile' => $this->mem->rows('SELECT act, COUNT(*) AS times FROM rita_social_log WHERE flags LIKE ? GROUP BY act ORDER BY times DESC', ['%' . $this->flag('no_profile') . '%']),
            'fading' => $this->mem->rows('SELECT act, shape, COUNT(*) AS used, SUM(CASE WHEN alive = -1 THEN 1 ELSE 0 END) AS fade FROM rita_social_pick GROUP BY act, shape HAVING fade > 0 ORDER BY fade DESC LIMIT ' . $limit),
            'rewritten' => $this->mem->rows('SELECT act, draft, sent FROM rita_social_log WHERE edit > 0.2 ORDER BY id DESC LIMIT ' . $limit),
        ];
    }

    /** Собеседник ответил — это реакция на прошлый ответ Риты (social.outcome), если тот был собран шифром. */
    private function answer(string $chat, string $act): void
    {
        $alive = (int)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'social.outcome' AND version = 1 AND key_name = ?", [$act]) ?? 0);
        $this->mem->exec('UPDATE rita_social_pick SET answer = ?, alive = ? WHERE answer IS NULL AND log_id = (SELECT MAX(id) FROM rita_social_log WHERE chat = ?)', [$act, $alive, $chat]);
    }

    /** → [вид, тема или null] по образцам social.act. */
    private function act(string $low): array
    {
        $this->option2 = null;
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'social.act' AND version = 1 ORDER BY n") as $r) {
            if (!@preg_match('/' . $r['key_name'] . '/u', $low, $m)) continue;
            $this->option2 = isset($m['topic2']) && $m['topic2'] !== '' ? trim((string)$m['topic2'], " .,!?") : null;
            $topic = trim((string)($m['topic'] ?? '') ?: (string)($m['topic2'] ?? ''), " .,!?") ?: null;
            return [(string)$r['dir'], $topic];
        }
        return ['unknown', null];
    }

    /** Роль задаёт вопрос: хотя бы один вариант её слова оканчивается знаком вопроса. */
    private function asks(string $role): bool
    {
        if (!array_key_exists($role, $this->asks)) {
            $rows = $this->mem->rows('SELECT word FROM rita_social_part WHERE role = ?', [$role]);
            $this->asks[$role] = array_filter($rows, fn($r) => str_contains((string)$r['word'], '?')) !== [];
        }
        return $this->asks[$role];
    }

    /** Второе намерение: вопрос внутри реплики, если главный вид — не вопрос. */
    private function secondary(string $text, string $primary): ?string
    {
        foreach (preg_split('/(?<=[.!?])\s+/u', trim($text)) ?: [] as $part) {
            if (!str_contains($part, '?')) continue;
            [$a] = $this->act(mb_strtolower($part));
            if ($a !== 'unknown' && $a !== $primary) return $a;
        }
        return null;
    }

    /**
     * Тема закрыта собеседником (вид boundary) — о ней больше не расспрашивать. Сравнение по лемме последнего слова:
     * «музыка», «музыке», «музыку» — одна тема.
     */
    private function topicClosed(string $chat, string $topic): bool
    {
        $key = $this->topicKey($topic);
        foreach ($this->mem->rows("SELECT topic FROM rita_social_topic WHERE chat = ? AND kind = 'no_go'", [$chat]) as $r)
            if ($this->topicKey((string)$r['topic']) === $key) return true;
        return false;
    }

    /** Ключ темы — лемма последнего слова (по словарю), иначе само слово в нижнем регистре. */
    private function topicKey(string $topic): string
    {
        $parts = preg_split('/\s+/u', mb_strtolower(trim($topic))) ?: [mb_strtolower(trim($topic))];
        $last = (string)array_pop($parts);
        if ($last === '') return '';
        if ($this->word === null) $this->word = new RitaWord($this->mem);
        foreach ($this->word->analyze($last) as $a) if (($a['pos'] ?? '') === 'NOUN') { $last = (string)$a['lemma']; break; }
        // Близкие темы: «треки» и «музыка» — одна тема; ключ — меньшее из двух слов.
        foreach ($this->mem->rows('SELECT a, b FROM rita_social_synonym WHERE a = ? OR b = ?', [$last, $last]) as $r) {
            $a = (string)$r['a']; $b = (string)$r['b'];
            return strcmp($a, $b) <= 0 ? $a : $b;
        }
        return $last;
    }

    /** Доля слов реплики (от четырёх букв), которых не было в шести прошлых репликах собеседника. */
    private function novelty(string $chat, string $text): float
    {
        $words = array_values(array_filter(preg_split('/[^\p{L}]+/u', mb_strtolower($text)) ?: [], fn($w) => mb_strlen((string)$w) >= 4));
        if ($words === []) return 0.0;
        $prev = mb_strtolower(implode(' ', array_column($this->mem->rows('SELECT incoming FROM rita_social_log WHERE chat = ? ORDER BY id DESC LIMIT 6', [$chat]), 'incoming')));
        $new = 0;
        foreach ($words as $w) if (!str_contains($prev, (string)$w)) $new++;
        return $new / count($words);
    }

    /** Самое длинное слово реплики, которого нет ни в словаре, ни в большом словаре; null — все знакомы. */
    private function unknownWord(string $text): ?string
    {
        $best = null;
        foreach (preg_split('/[^\p{L}]+/u', mb_strtolower($text)) ?: [] as $w) {
            if (mb_strlen($w) < 5) continue;
            $rows = $this->mem->rows('SELECT 1 FROM rita_lexeme WHERE form = ? LIMIT 1', [$w]);
            if ($rows !== []) continue;
            if ($this->word === null) $this->word = new RitaWord($this->mem);
            if ($this->word->analyze($w) !== []) continue;
            if ($best === null || mb_strlen($w) > mb_strlen($best)) $best = $w;
        }
        return $best;
    }

    /** Обращались ли по имени в последних трёх ответах. */
    private function addressedRecently(string $chat, string $name): bool
    {
        foreach ($this->mem->rows('SELECT draft FROM rita_social_log WHERE chat = ? ORDER BY id DESC LIMIT 3', [$chat]) as $r)
            if (str_starts_with((string)$r['draft'], $name . ',')) return true;
        return false;
    }

    /** Роль приветствия по текущему часу: утро 5–11, день 12–17, вечер 18–4. */
    private function greetRole(): string
    {
        $h = (int)date('G', (int)call_user_func($this->now));
        return $h >= 5 && $h < 12 ? 'hi_morning' : ($h >= 12 && $h < 18 ? 'hi_day' : 'hi_evening');
    }

    /** Короткая цитата слов собеседника: первая часть до 80 знаков, без знака в конце. */
    private function quote(string $text): string
    {
        $t = trim((string)preg_replace('/\s+/u', ' ', $text));
        $t = rtrim($t, " .,!?;:…");
        if (mb_strlen($t) > 80) {
            $cut = mb_substr($t, 0, 80);
            $sp = mb_strrpos($cut, ' ');
            $t = rtrim($sp === false ? $cut : mb_substr($cut, 0, (int)$sp), " ,;:") . '…';
        }
        return $t;
    }

    /** Настроение разговора: средний знак последних реплик собеседника (rita_social_valence). */
    private function mood(string $chat): float
    {
        $rows = $this->mem->rows('SELECT act FROM rita_social_log WHERE chat = ? ORDER BY id DESC LIMIT 6', [$chat]);
        $sum = 0.0; $n = 0;
        foreach ($rows as $r) {
            $v = $this->mem->value("SELECT weight FROM rita_social_valence WHERE act = ?", [(string)$r['act']]);
            if ($v === null) continue;
            $sum += (float)$v; $n++;
        }
        return $n === 0 ? 0.0 : $sum / $n;
    }

    /** Склонности настроения: тяжёлый разговор — понимание и спокойствие без шуток, светлый — радость и игра. */
    private function moodBias(float $mood, array $roles, ?string $forced = null): float
    {
        if ($forced !== null) $key = $forced;
        elseif ($mood <= -0.4) $key = 'low'; elseif ($mood >= 0.4) $key = 'high'; else return 0.0;
        if (!isset($this->bias[$key])) {
            $this->bias[$key] = [];
            foreach ($this->mem->rows('SELECT role, weight FROM rita_social_mood WHERE mood = ?', [$key]) as $r)
                $this->bias[$key][(string)$r['role']] = (float)$r['weight'];
        }
        $sum = 0.0;
        foreach ($roles as $role) $sum += $this->bias[$key][$role] ?? 0.0;
        return $sum;
    }

    /** Сумма склонностей вида к ролям шифра (rita_social_bias): данные, а не код. */
    private function biasOf(string $act, array $roles): float
    {
        if (!isset($this->bias[$act])) {
            $this->bias[$act] = [];
            foreach ($this->mem->rows('SELECT role, weight FROM rita_social_bias WHERE act = ?', [$act]) as $r)
                $this->bias[$act][(string)$r['role']] = (float)$r['weight'];
        }
        $sum = 0.0;
        foreach ($roles as $role) $sum += $this->bias[$act][$role] ?? 0.0;
        return $sum;
    }

    /** Оценка длины ответа до сборки: средняя длина слов ролей плюс разделители. */
    private function estimate(string $shape): int
    {
        $len = 0;
        foreach (explode(' ', $shape) as $role) {
            $rows = $this->mem->rows('SELECT word FROM rita_social_part WHERE role = ?', [$role]);
            if ($rows === []) return 0;
            $max = 0;
            foreach ($rows as $w) $max = max($max, mb_strlen((string)$w['word']));
            $len += $max + 1;
        }
        return $len;
    }

    /**
     * Ответ шифром: по виду реплики выбираются шифры (rita_social_shape); шифр с ролью owner без сведений о владельце,
     * с темой без темы — не годится. Вес шифра плюс опыт (владелец принял, разговор ожил), шифр, которым
     * уже ответили подряд, — в конце. Роли заполняются словами по номеру хода (без повторов подряд).
     * → ['text' => …, 'shape' => …] или null, если подходящего шифра нет.
     */
    private function reply(string $chat, string $act, ?string $topic, int $turn, array &$flags, array &$think, bool $wantQuestion = false, string $userText = ''): ?array
    {
        $hasOwner = trim((string)($this->profile['about'] ?? '')) !== '';
        // Тема для возврата — прежняя, к которой ещё не возвращались (кроме закрытых собеседником).
        $back = $topic === null ? $this->oldTopic($chat) : null;
        $closed = $topic !== null && $this->topicClosed($chat, $topic);
        $clarified = (int)$this->mem->value("SELECT COUNT(*) FROM rita_social_pick WHERE chat = ? AND shape LIKE '%clarify%'", [$chat]);
        $mood = $this->mood($chat);
        // Два вопроса подряд считаются допросом, только если собеседник отвечал коротко; содержательный ответ — диалог.
        $questionsInRow = 0;
        $answers = ['short', 'agreement', 'disagreement', 'partial_agree', 'uncertain'];
        $fresh = $this->novelty($chat, $userText);
        $rows = $this->mem->rows('SELECT draft, act FROM rita_social_log WHERE chat = ? ORDER BY id DESC LIMIT 3', [$chat]);
        foreach ($rows as $i => $row) {
            if (!str_contains((string)$row['draft'], '?')) break;
            // Свежие слова в ответе — это уже новый разговор, а не ответ одним словом.
            if ($i === 0 && $fresh >= 0.4) { $questionsInRow = 0; break; }
            $answered = $i === 0 ? $act : (string)$rows[$i - 1]['act'];
            if (!in_array($answered, $answers, true)) { $questionsInRow = 0; break; }
            $questionsInRow++;
        }
        $moodKey = ($questionsInRow >= 2 && $mood <= -0.4) ? 'tired' : null;
        $asked = (int)$this->mem->value("SELECT COUNT(*) FROM rita_social_pick WHERE chat = ? AND shape LIKE '%ask_topic%'", [$chat]);
        $recent = array_column($this->mem->rows('SELECT shape FROM rita_social_pick WHERE chat = ? ORDER BY log_id DESC LIMIT 2', [$chat]), 'shape');
        $stat = [];
        foreach ($this->mem->rows('SELECT shape, SUM(CASE WHEN kept = 1 THEN 1 ELSE 0 END) + SUM(CASE WHEN alive = 1 THEN 1 ELSE 0 END) AS good,
            COUNT(kept) + SUM(CASE WHEN alive IN (1, -1) THEN 1 ELSE 0 END) AS seen FROM rita_social_pick WHERE act = ? GROUP BY shape', [$act]) as $s)
            $stat[(string)$s['shape']] = $s;
        $cand = []; $lost = [];
        foreach ($this->mem->rows('SELECT shape, weight FROM rita_social_shape WHERE act = ? ORDER BY shape', [$act]) as $r) {
            $shape = (string)$r['shape']; $roles = explode(' ', $shape);
            if (in_array('owner', $roles, true) && !$hasOwner) { $lost[] = $shape . ' (no owner)'; continue; }
            if (($act === 'leave' || str_starts_with($act, 'farewell')) && preg_grep('/^(?:ask|clarify)/', $roles)) { $lost[] = $shape . ' (farewell)'; continue; }
            if ($act === 'uncertain' && preg_grep('/^(?:ask|clarify)/', $roles)) { $lost[] = $shape . ' (not pressing)'; continue; }
            if (preg_grep('/^clarify/', $roles) && ($recent[0] ?? null) === $shape) { $lost[] = $shape . ' (already asked)'; continue; }
            if (preg_grep('/^clarify/', $roles) && $clarified >= 1) { $lost[] = $shape . ' (clarify budget)'; continue; }
            if (in_array('interest', $roles, true) && $topic === null) { $lost[] = $shape . ' (no topic)'; continue; }
            if (in_array('back_topic', $roles, true) && $topic === null && $back === null) { $lost[] = $shape . ' (no old topic)'; continue; }
            if (preg_grep('/^(?:ask_topic|topic)/', $roles) && $topic === null) { $lost[] = $shape . ' (no topic)'; continue; }
            if ($closed && preg_grep('/^(?:ask_topic|topic|interest|back_topic)/', $roles)) { $lost[] = $shape . ' (topic closed)'; continue; }
            if (count(array_unique($roles)) !== count($roles)) { $lost[] = $shape . ' (repeated role)'; continue; }
            if ($this->estimate($shape) > 240) { $lost[] = $shape . ' (too long)'; continue; }
            $s = $stat[$shape] ?? ['good' => 0, 'seen' => 0];
            // Вес плюс опыт: доля удач среди оценённых (владелец принял, разговор ожил), сглаженная: мало данных — почти не меняет вес.
            $score = (float)$r['weight'] + 2 * ((int)$s['good'] + 1) / ((int)$s['seen'] + 2);
            $qs = count(array_filter($roles, fn($ro) => $this->asks($ro)));
            if ($qs > 1) $score -= 0.3;
            if ($wantQuestion && $qs > 0) $score += 0.4;
            if ($topic !== null && preg_grep('/^(?:ask_topic|interest)/', $roles)) $score += 0.2;
            $score += $this->biasOf($act, $roles) + $this->moodBias($mood, $roles, $moodKey);
            if ($moodKey === 'tired' && array_filter($roles, fn($ro) => $this->asks($ro))) $score -= 3.0;
            if ($asked >= 3 && preg_grep('/^(?:ask_topic|topic|interest|back_topic)/', $roles)) { $lost[] = $shape . ' (topic stale)'; continue; }
            if (($recent[0] ?? null) === $shape) $score -= 2; elseif (in_array($shape, $recent, true)) $score -= 1;
            $cand[] = ['score' => $score, 'shape' => $shape];
        }
        if ($cand === []) {
            if (array_filter($lost, fn($l) => str_contains($l, 'no owner'))) $flags[] = $this->flag('no_profile');
            $think[] = 'no shape' . ($lost ? ': ' . implode('; ', $lost) : '');
            // Тема уже расспрошена трижды — сменить тему, а не ходить по кругу.
            if ($asked >= 3) {
                $w = $this->mem->rows("SELECT word FROM rita_social_part WHERE role = 'pivot_fresh' ORDER BY n");
                if ($w !== []) {
                    $this->mem->exec("UPDATE rita_social_topic SET kind = 'tired' WHERE chat = ? AND kind = 'like'", [$chat]);
                    $think[] = 'engine: stale topic, pivot';
                    return ['text' => (string)$w[$turn % count($w)]['word'], 'shape' => null];
                }
            }
            // Тема закрыта собеседником — не расспрашивать о ней, коротко подтвердить границу.
            if ($closed) {
                $w = $this->mem->rows("SELECT word FROM rita_social_part WHERE role = 'bound' ORDER BY n");
                if ($w !== []) { $think[] = 'engine: topic closed, boundary reply'; return ['text' => (string)$w[$turn % count($w)]['word'], 'shape' => null]; }
            }
            return null;
        }
        usort($cand, fn($a, $b) => $b['score'] <=> $a['score'] ?: strcmp($a['shape'], $b['shape']));
        $best = $cand[0]['shape'];
        $biased = [];
        foreach (explode(' ', $best) as $role) if (($this->bias[$act][$role] ?? 0.0) != 0.0) $biased[] = $role . ' ' . $this->bias[$act][$role];
        if ($biased !== []) $think[] = 'bias: ' . implode(', ', $biased);
        $think[] = 'shape: ' . $best . ' (' . round($cand[0]['score'], 2) . ')'
            . ($cand[1] ?? null ? ', next: ' . $cand[1]['shape'] . ' (' . round($cand[1]['score'], 2) . ')' : '')
            . ($lost ? ', out: ' . implode('; ', $lost) : '');

        $roles = array_values(array_unique(explode(' ', $best))); $parts = [];
        $speech = new RitaSpeechWords($this->mem);
        $lastDrafts = implode(' ', array_column($this->mem->rows('SELECT draft FROM rita_social_log WHERE chat = ? ORDER BY id DESC LIMIT 2', [$chat]), 'draft'));
        $question = false;
        foreach ($roles as $role) {
            $roleQuery = $role === 'hi' ? $this->greetRole() : $role;
            $words = $this->mem->rows('SELECT word FROM rita_social_part WHERE role = ? ORDER BY n', [$roleQuery]);
            if ($words === []) $words = $this->mem->rows('SELECT word FROM rita_social_part WHERE role = ? ORDER BY n', [$role]);
            if ($words === []) { $think[] = 'no words for role ' . $role; return null; }
            $pick = $turn % count($words);
            for ($k = 0; $k < count($words); $k++) {
                $try = (string)$words[($pick + $k) % count($words)]['word'];
                if ($lastDrafts === '' || !str_contains($lastDrafts, $try)) { $pick = ($pick + $k) % count($words); break; }
            }
            $w = (string)$words[$pick]['word'];
            if (str_contains($w, '{topic') && $topic === null && $back !== null) {
                $this->mem->exec('UPDATE rita_social_topic SET asked = 1 WHERE chat = ? AND topic = ?', [$chat, $back]);
            }
            $w = str_replace('{quote}', $this->quote($userText), $w);
            $w = str_replace('{unknown}', (string)$this->unknownWord, $w);
            $w = str_replace('{option2}', (string)$this->option2, $w);
            if ($act === 'person_name') $w = str_replace('{name}', mb_strtoupper(mb_substr((string)$topic, 0, 1)) . mb_substr((string)$topic, 1), $w);
            $w = $speech->expand($w, $topic ?? $back, $turn);
            $w = preg_replace_callback('/\{owner:(\w+)\}/u', function ($m) use (&$flags) {
                $v = $this->profile[$m[1]] ?? null;
                if (!is_string($v) || trim($v) === '') { $flags[] = $this->flag('no_profile'); return ''; }
                return trim($v);
            }, $w);
            $w = trim((string)$w);
            if ($w === '') continue;
            if (str_contains($w, '?')) {
                if ($question) { $think[] = 'engine: extra question dropped'; continue; }
                $question = true;
            }
            $parts[] = $w;
            if (mb_strlen(implode(' ', $parts)) > 240) { array_pop($parts); $think[] = 'engine: reply shortened'; break; }
        }
        $text = trim(implode(' ', $parts));
        if ($text !== '') {
            try { $text = (new RitaSpeechPlan($this->mem))->smooth($text); } catch (\Throwable) { }
            $text = (string)preg_replace('/\s+([,.!?;:])/u', '$1', $text);
            if (!preg_match('/[.!?…]$/u', $text)) $text .= '.';
        }
        return $text === '' ? null : ['text' => $text, 'shape' => $best];
    }

    private function oldTopic(string $chat): ?string
    {
        $old = $this->mem->row("SELECT topic FROM rita_social_topic WHERE chat = ? AND kind = 'like' AND asked = 0 ORDER BY turn DESC LIMIT 1", [$chat]);
        return $old ? (string)$old['topic'] : null;
    }

    private function say(string $key): string
    {
        return (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'social.say' AND version = 1 AND key_name = ?", [$key]) ?? '');
    }

    private function flag(string $key): string
    {
        return (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'social.flag' AND version = 1 AND key_name = ?", [$key]) ?? $key);
    }
}
