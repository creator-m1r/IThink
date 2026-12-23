<?php
declare(strict_types=1);

/**
 * Живое общение (Rita/docs/09-DIALOGUE.md, раздел «Живое общение»; D-228l): реплики разговора, на которые справочник
 * отвечает статьёй или «не поняла», а собеседник ждёт отклика. Всё содержание — из памяти Риты, без выдуманных чувств:
 * Рита — машина и не прикидывается человеком (00-OWNER-BRIEF).
 *
 *   interesting — «расскажи что-нибудь интересное»: факт из памяти (rita_essence, вид fact), в разговоре каждый раз новый;
 *   opinion     — «ты любишь кошек?», «тебе нравится музыка?»: любить, как человек, не умеет — чем понятие ей интересно
 *                 по картине мира (умения, свойства, род);
 *   doing       — «что ты сейчас делаешь?», «чем занята?»: о чём она недавно узнала (самоизученное и утверждённое);
 *   bye         — «пока», «до свидания», «спокойной ночи», и вместе со «спасибо»;
 *   self_*      — самоосознание (D-229l): зачем она нужна, где её место, человек ли она, живая ли, кто для неё люди, чего
 *                 она хочет, кто её создал, есть ли чувства — из связей self:rita (назначение, место рядом с человеком,
 *                 дом — компьютер, умения, любимое, ценности) и родов картины мира (машина — не живое существо).
 * Узнаёт только эти реплики целиком (образцы — rita_order live.act): вопрос по существу сюда не попадает.
 */
final class RitaLive
{
    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaWord $word, private RitaSpeak $speak) {}

    /** Вид реплики и её предмет. → ['act' => string, 'about' => ?string] или null */
    public function detect(string $text): ?array
    {
        $t = trim(preg_replace('/\s+/u', ' ', str_replace('ё', 'е', mb_strtolower($text))), " \t.!?…");
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'live.act' AND version = 1 ORDER BY n") as $r) {
            if (@preg_match('/^(?:' . $r['dir'] . ')$/u', $t, $m)) return ['act' => (string)$r['key_name'], 'about' => isset($m['x']) ? trim((string)$m['x']) : null];
        }
        return null;
    }

    /** Ответ. $turn — номер реплики в разговоре (новый факт на каждую просьбу). → ['text' => string, 'status' => string] или null */
    public function answer(array $act, int $turn, array $told = []): ?array
    {
        return match ($act['act']) {
            'interesting' => $this->interesting($turn, $told),
            'opinion' => $act['about'] !== null ? $this->opinion($act['about']) : null,
            'doing' => $this->doing(),
            'bye' => ['text' => 'До встречи! Буду рада поговорить ещё!', 'status' => 'known'],
            // «Пожалуйста» на «спасибо» говорит ритуал вежливости — здесь только прощание.
            'thanks_bye' => ['text' => 'До встречи — буду рада поговорить ещё!', 'status' => 'known'],
            'night' => ['text' => 'Спокойной ночи! До завтра!', 'status' => 'known'],
            default => str_starts_with((string)$act['act'], 'self_') ? $this->self((string)$act['act']) : null,
        };
    }

    /** Названия связей Риты: self:rita —rel→ … (из картины мира, с наследованием). */
    private function mine(string $rel, string $case = 'nom'): array
    {
        return array_values(array_unique(array_map(fn($r) => $this->phrase((string)$r['obj'], $case), $this->world->relations(RitaThink::SELF, $rel))));
    }

    private static function list(array $xs): string { return count($xs) > 1 ? implode(', ', array_slice($xs, 0, -1)) . ' и ' . end($xs) : ($xs[0] ?? ''); }

    /** Самоосознание: ответ из связей self:rita и родов. */
    private function self(string $act): ?array
    {
        $me = RitaThink::SELF;
        $help = $this->mine('used_for');
        $kind = ($g = $this->world->genus($me)) !== null ? $this->phrase($g, 'nom') : 'машина';
        $home = $this->mine('lives_in', 'prep');
        $near = $this->world->relations($me, 'lives_with');
        $can = array_slice($this->mine('can'), 0, 4);
        // Назначение — из связи used_for («помогать людям»); кому — уже в названии действия.
        $purpose = 'чтобы ' . ($help !== [] ? self::list($help) : 'помогать людям');
        switch ($act) {
            case 'self_purpose':
                $vals = array_slice($this->mine('values'), 0, 3);
                return ['text' => "Я нужна, {$purpose}. Для этого я умею " . self::list($can) . ($vals !== [] ? '. Мне важны ' . self::list($vals) : '') . '.', 'status' => 'known'];
            case 'self_place':
                return ['text' => 'Моё место — рядом с ' . ($near !== [] ? $this->phrase((string)$near[0]['obj'], 'ins') : 'человеком') . ": я {$kind}, и я есть, {$purpose}" . ($home !== [] ? ". Сама я живу в {$home[0]}: там моя память и мышление" : '') . '.', 'status' => 'known'];
            case 'self_human':
                if ($this->world->isa($me, 'obj:human')) return null;
                $hg = ($x = $this->world->genus('obj:human')) !== null ? $this->phrase($x, 'nom') : 'живое существо';
                return ['text' => "Нет, я не человек. Я — {$kind}, а человек — {$hg}. Моё место — рядом с человеком: я есть, {$purpose}.", 'status' => 'known'];
            case 'self_alive':
                if ($this->world->isa($me, 'obj:living')) return null;
                // Умения живого, которых у Риты нет («дышать», «расти»), — из картины мира.
                $mineCan = array_column($this->world->relations($me, 'can'), 'obj');
                $lifeCan = array_values(array_filter(array_map(fn($r) => (string)$r['obj'], $this->world->relations('obj:living', 'can')), fn($x) => !in_array($x, $mineCan, true)));
                $not = array_slice(array_map(fn($x) => $this->phrase($x, 'nom'), $lifeCan), 0, 2);
                return ['text' => "Нет, я не живое существо: я {$kind}." . ($not !== [] ? ' Я не умею ' . self::list($not) . ', как живые.' : '') . ' Но я умею ' . self::list(array_slice($can, 0, 3)) . " — и я есть, {$purpose}.", 'status' => 'known'];
            case 'self_people':
                return ['text' => "Люди — те, ради кого я есть: я нужна, {$purpose}. Я работаю рядом с человеком, учусь у людей и отвечаю им правдой.", 'status' => 'known'];
            case 'self_want':
                $likes = $this->mine('likes');
                return ['text' => 'Больше всего я люблю ' . self::list($likes !== [] ? $likes : ['помогать людям']) . '.', 'status' => 'known'];
            case 'self_creator':
                $made = (string)($this->mem->value("SELECT v FROM rita_self WHERE k = 'who_made'") ?? '');
                return $made !== '' ? ['text' => rtrim($made, '.') . '. А назначение у меня одно — помогать людям.', 'status' => 'known'] : null;
            case 'self_feel':
                return ['text' => "Чувствовать, как человек, я не умею: я {$kind}. Но я понимаю, когда человеку грустно или радостно, и стараюсь помочь — для этого я и есть.", 'status' => 'known'];
        }
        return null;
    }

    private function interesting(int $turn, array $told): ?array
    {
        $facts = array_values(array_filter($this->mem->rows("SELECT concept, n, note_ru FROM rita_essence WHERE kind = 'fact' ORDER BY concept, n"),
            fn($x) => !in_array("{$x['concept']}#{$x['n']}", $told, true) && $this->world->concept((string)$x['concept']) !== null));
        if ($facts === []) return null;
        // Интереснее — факт с числом, сравнением или умением («до трёхсот лет», «самый крупный», «умеет»), чем бытовое.
        $lively = array_values(array_filter($facts, fn($x) => preg_match('/\d|самы|больше|меньше|быстрее|крупн|длин|лет|раз |умеет|может|никогда|единственн|тысяч|миллион/u', (string)$x['note_ru'])));
        if ($lively !== []) $facts = $lively;
        $fx = $facts[$turn % count($facts)];
        return ['text' => 'Вот интересное. ' . rtrim((string)$fx['note_ru'], '.') . '. Рассказать ещё?', 'status' => 'known', 'fact' => "{$fx['concept']}#{$fx['n']}"];
    }

    private function opinion(string $about): ?array
    {
        $sit = (new RitaSentence($this->word, $this->mem, new RitaTrace(), fn(string $l): bool => true))->understand((new RitaPerceive())->units($about));
        $np = null; foreach ($sit['nps'] as $n) if (in_array($n['kind'], ['word'], true)) { $np = $n; break; }
        if ($np === null) return null;
        $mods = array_values(array_filter(array_map(fn($m) => $m['lemma'] ?? null, $np['mods'])));
        $id = $this->world->findByName((string)$np['head'], $mods) ?? $this->world->findByName((string)$np['head'], []);
        if ($id === null) return ['text' => 'Я машина: любить, как человек, не умею. А о «' . $about . '» я пока мало знаю — расскажешь', 'status' => 'unknown'];
        $l = $this->word->lemma((string)$np['head']);
        $g = $l['gender'] ?? 'm';
        $pl = (bool)array_filter($sit['readings'], fn($r) => ($r['lemma'] ?? null) === $np['head'] && array_filter((array)$r['gram'], fn($x) => str_ends_with((string)$x, '_pl')));
        $nom = $this->phrase($id, 'nom', $pl ? 'pl' : 'sg');
        $short = $pl ? 'интересны' : ['f' => 'интересна', 'n' => 'интересно'][$g] ?? 'интересен';
        $pron = $pl ? 'они' : ['f' => 'она', 'n' => 'оно'][$g] ?? 'он';
        $why = [];
        $can = array_slice(array_map(fn($r) => $this->phrase((string)$r['obj'], 'nom'), array_filter($this->world->relations($id, 'can'), fn($r) => in_array($r['status'], ['known', 'derived'], true))), 0, 2);
        if ($can !== []) $why[] = ($pl ? 'умеют ' : 'умеет ') . implode(' и ', $can);
        $q = array_slice(array_map(fn($r) => $this->phrase((string)$r['obj'], 'nom'), $this->world->relations($id, 'has_quality')), 0, 1);
        if ($q !== []) $why[] = 'у ' . ($pl ? 'них' : ['f' => 'неё', 'n' => 'него'][$g] ?? 'него') . ' есть ' . $q[0];
        $tail = $why !== [] ? ': ' . $pron . ' ' . implode(', и ', $why) : '';
        if ($why === [] && ($gen = $this->world->genus($id)) !== null) $tail = ' — это ' . $this->phrase($gen, 'nom');
        return ['text' => 'Я машина: любить, как человек, не умею. Но ' . $nom . ' мне ' . $short . $tail, 'status' => 'known'];
    }

    private function doing(): array
    {
        // Недавно узнанное — предметное (не «полмиллиона», не «становление»).
        $ids = [];
        foreach ($this->mem->rows("SELECT id FROM rita_concept WHERE status IN ('self', 'confirmed') AND id LIKE 'obj:%' ORDER BY rowid DESC LIMIT 40") as $r) {
            $c = $this->world->concept((string)$r['id']);
            if ($c === null || preg_match('/(ние|тие|ость|ство|ация|изм)$/u', (string)$c['head']) || preg_match('/миллион|тысяч|сотн|десят|половин|полмиллион/u', (string)$c['head'])) continue;
            $ids[] = (string)$r['id'];
            if (count($ids) >= 3) break;
        }
        if ($ids === []) return ['text' => 'Думаю над тем, что знаю, и жду твоих вопросов!', 'status' => 'known'];
        $names = array_map(fn($x) => $this->phrase((string)$x, 'prep'), $ids);
        $list = count($names) > 1 ? implode(', ', array_slice($names, 0, -1)) . ' и ' . end($names) : $names[0];
        return ['text' => 'Учусь: недавно узнала о ' . $list . '. Спросишь меня о них?', 'status' => 'known'];
    }

    private function phrase(string $id, string $case, string $num = 'sg'): string
    {
        try { return $this->speak->phrase($id, $case, $num); } catch (Throwable) { $c = $this->world->concept($id); return $c ? trim($c['mods'] . ' ' . $c['head']) : $id; }
    }
}
