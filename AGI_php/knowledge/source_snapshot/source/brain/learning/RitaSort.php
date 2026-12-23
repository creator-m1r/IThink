<?php
declare(strict_types=1);

/**
 * Пресортировка опыта (Rita/docs/24-WORLD-DOMAINS.md, раздел 12): всё, что Рита узнала в общении и сложила во
 * временную память rita_learn, раскладывается по полкам, не трогая долговременную память:
 *
 *   useful   — полезное: можно переносить в картину мира (повторяется, грамотно, о понятии, с проверяемым содержанием);
 *   review   — на проверку человеку: интересное, но решения машина не берёт на себя;
 *   junk     — мусор: искажённые слова, чужой алфавит, личное, обрывки;
 *   conflict — спорит с картиной мира (несовместимые роды) — не переносится.
 *
 * PHP считает признаки записи, решение — таблица ветвлений learn.sort (данные, правится строкой). Причина решения —
 * в поле suggest, чтобы человек видел, почему запись на этой полке.
 */
final class RitaSort
{
    public function __construct(private RitaMemory $mem, private RitaWord $word, private RitaWorld $world, private RitaBranch $branch) {}

    /** Разложить все несортированные и прежде отсортированные записи (кроме перенесённых и отклонённых людьми). → счёт по полкам */
    public function run(): array
    {
        $count = ['useful' => 0, 'review' => 0, 'junk' => 0, 'conflict' => 0];
        foreach ($this->mem->rows("SELECT * FROM rita_learn WHERE status NOT IN ('placed', 'rejected')") as $r) {
            $f = $this->features($r);
            $d = $this->branch->decide('learn.sort', $f);
            $shelf = $d['value'];
            $why = (string)($this->mem->value('SELECT note_ru FROM rita_branch WHERE tbl = ? AND n = ? AND version = 1', ['learn.sort', $d['n']]) ?? '');
            // suggest — «причина · куда разместить»; место, предложенное при записи, сохраняется при пересортировке.
            $old = (string)($r['suggest'] ?? '');
            $place = str_contains($old, ' · ') ? explode(' · ', $old, 2)[1] : $old;
            $note = $why . ($place !== '' ? ' · ' . $place : '');
            $this->mem->exec('UPDATE rita_learn SET status = ?, suggest = ? WHERE kind = ? AND text = ?', [$shelf, mb_substr($note, 0, 400), $r['kind'], $r['text']]);
            $count[$shelf] = ($count[$shelf] ?? 0) + 1;
        }
        return $count;
    }

    /** Признаки записи для таблицы learn.sort. */
    public function features(array $r): array
    {
        $text = (string)$r['text'];
        $words = preg_split('/[^\p{L}]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $known = 0;
        foreach ($words as $w) if ($this->word->analyze($w) !== []) $known++;
        $f = [
            'kind' => (string)$r['kind'],
            'status0' => (string)$r['status'],
            'seen' => (int)$r['seen'],
            'words' => count($words),
            'known_ratio' => $words === [] ? 0 : intdiv($known * 100, count($words)),
            // Только кириллица, цифры и знаки — иначе чужой алфавит (китайские знаки, латиница от маленьких моделей).
            'cyr' => preg_match('/[^\p{Cyrillic}\p{N}\s.,;:!?«»"()—–\-%°]/u', $text) ? 'no' : 'yes',
            // Искажённое слово: три одинаковые буквы подряд или несочетаемые окончания («первыео», «первыее»).
            'garbage' => preg_match('/(.)\1\1|ые[ео]\b|ыо\b|[ъь][аеёиоуыэюя]{2}/u', mb_strtolower($text)) ? 'yes' : 'no',
            'lex' => $words !== [] && $this->word->analyze($words[0]) !== [] ? 'yes' : 'no',
            'first_person' => preg_match('/\b(я|мне|меня|мой|моя|моё|мои|мы|нас|наш)\b/u', mb_strtolower($text)) ? 'yes' : 'no',
            'has_number' => preg_match('/\d/u', $text) ? 'yes' : 'no',
            // Похоже на форму русского слова, которой нет в словаре (причастия, краткие формы): «управляющая», «расположены».
            'word_shape' => preg_match('/^[а-яё-]+(ющ|ящ|ащ|ущ|ем|им|енн|анн|нн|вш)(ий|ая|ее|ие|их|им|ими|ую|ого|ому|ой|ый|ые|ых|ым|ыми|ое)$|^[а-яё-]+(ен|ан|ён|ят|ит)(а|о|ы)?$/u', mb_strtolower($text)) ? 'yes' : 'no',
            'has_verb' => 'no',
            'genus_known' => 'no',
            'subj_noun' => 'no',
        ];
        foreach ($words as $w) foreach ($this->word->analyze($w) as $a) if ($a['pos'] === 'VERB') { $f['has_verb'] = 'yes'; break 2; }
        if ($r['kind'] === 'claim' && preg_match('/^(\S+) is_a (\S+)$/', $text, $m)) {
            $f['genus_known'] = ($this->world->concept($m[2])['status'] ?? '') === 'kb' ? 'yes' : 'no';
            $head = (string)($this->world->concept($m[1])['head'] ?? '');
            // Существительное — из словаря или картины мира, а не из собственных догадок Риты (status hypothesis).
            foreach ($this->word->analyze($head) as $a) if ($a['pos'] === 'NOUN' && $a['lemma'] === $head && in_array($a['status'] ?? 'kb', ['kb', 'lex'], true)) { $f['subj_noun'] = 'yes'; break; }
            $f['garbage'] = preg_match('/ые[ео]$|ыо$|(.)\1\1/u', $head) ? 'yes' : $f['garbage'];
            $f['cyr'] = preg_match('/[^\p{Cyrillic}\s-]/u', $head) ? 'no' : 'yes';
        }
        return $f;
    }
}
