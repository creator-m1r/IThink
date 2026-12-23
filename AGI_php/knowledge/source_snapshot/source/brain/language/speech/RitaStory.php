<?php
declare(strict_types=1);

require_once __DIR__ . '/../../knowledge/world/RitaGraph.php';

/** Рассказ по фактам и связям снимка базы знаний. */
final class RitaStory
{
    private RitaGraph $graph;
    private array $templates = [];
    private array $books = [];

    public function __construct(array $snapshot)
    {
        $this->graph = new RitaGraph($snapshot);
        foreach ($snapshot['tables']['story_tpl'] ?? [] as $row) $this->templates[$row['id']] = $row['template'];
        foreach ($snapshot['tables']['book'] ?? [] as $row) $this->books[$row['id']] = $row;
    }

    public function bookSummary(string $bookId): array
    {
        $book = $this->books[$bookId] ?? null;
        if ($book === null) throw new MirProblem(404, 'NOT_FOUND', 'Книга или журнал не найдены.');
        $author = isset($book['author']) ? $this->graph->entity($book['author']) : null;
        $values = [
            'title' => $book['title'], 'author' => $author['title_ru'] ?? null,
            'genre' => $book['genre'] ?? null, 'year' => $book['year'] ?? null,
            'themes' => $book['themes'] ?? null, 'plot' => $book['plot'] ?? null,
        ];
        $template = $this->templates['book_desc'] ?? '«{title}» — {genre} {author} ({year} год). {plot} Темы: {themes}.';
        if (empty($values['genre'])) $template = str_replace('{genre} ', '', $template);
        if (empty($values['author'])) $template = str_replace(' {author}', '', $template);
        if (empty($values['year'])) $template = str_replace(' ({year} год)', '', $template);
        if (empty($values['plot'])) $template = str_replace(' {plot}', '', $template);
        if (empty($values['themes'])) $template = str_replace(' Темы: {themes}.', '', $template);
        if (empty($values['genre']) && empty($values['author'])) $template = str_replace(' —.', '.', $template);
        $replacements = [];
        foreach ($values as $key => $value) $replacements['{' . $key . '}'] = (string)($value ?? '');
        return ['title' => $values['title'], 'author' => $values['author'], 'genre' => $values['genre'],
            'year' => $values['year'], 'themes' => $values['themes'], 'text' => strtr($template, $replacements)];
    }

    public function journalSummary(string $id): array
    {
        return $this->bookSummary($id);
    }

    public function story(string $entityId): array
    {
        $entity = $this->graph->entity($entityId);
        if ($entity === null) throw new MirProblem(404, 'NOT_FOUND', 'Сущность не найдена.');
        $facts = [];
        foreach ($entity['facts'] as $fact) $facts[$fact['predicate']] ??= $fact;
        $values = ['name' => $entity['title_ru'], 'title' => $entity['title_ru']];
        foreach (['born', 'died', 'year', 'country', 'period', 'material', 'genre', 'plot', 'themes'] as $key) {
            if (isset($facts[$key]) && $facts[$key]['object'] !== '') $values[$key] = $facts[$key]['object'];
        }
        $works = []; $representatives = []; $movements = [];
        foreach ($entity['outgoing'] as $link) {
            if (!$link['to_title_ru']) continue;
            if ($link['rel'] === 'author_of') $works[] = $link['to_title_ru'];
            if ($link['rel'] === 'representative') $movements[] = $link['to_title_ru'];
        }
        foreach ($entity['incoming'] as $link) {
            if (!$link['from_title_ru']) continue;
            if ($link['rel'] === 'author_of') $values['author'] = $link['from_title_ru'];
            if ($link['rel'] === 'representative') $representatives[] = $link['from_title_ru'];
        }
        $kind = $entity['kind'];
        $tpl = match ($kind) {
            'artist', 'writer', 'composer' => 'bio_artist',
            'work' => 'work_desc', 'book' => 'book_desc', 'movement' => 'movement_desc',
            default => null,
        };
        $template = $tpl === null ? '' : ($this->templates[$tpl] ?? '');
        if ($tpl === 'bio_artist') {
            $occupation = match ($kind) { 'writer' => 'писатель', 'composer' => 'композитор', default => 'художник' };
            $template = str_replace('художник', $occupation, $template);
            $template = str_replace(' в {country}', '', $template);
            $template = str_replace(', умер в {died} году', '. Умер в {died} году', $template);
            if (isset($values['country'])) $template .= ' Страна: {country}.';
            $gender = $entity['gender'] ?? 'm';
            $template = str_replace(['Родился', 'Умер'], match ($gender) {
                'f' => ['Родилась', 'Умерла'], 'n' => ['Родилось', 'Умерло'], default => ['Родился', 'Умер'],
            }, $template);
        }
        if ($tpl === 'work_desc') {
            $template = str_replace('произведение {author}, {year} год, {material}', 'произведение. Автор: {author}. Год: {year}. Материал: {material}', $template);
        }
        if ($tpl === 'book_desc') $template = str_replace('{genre} {author}', '{genre}. Автор: {author}', $template);

        $sentences = []; $used = [];
        foreach (preg_split('/(?<=[.!?])\s+/u', trim($template), -1, PREG_SPLIT_NO_EMPTY) as $part) {
            preg_match_all('/\{([a-z_]+)\}/', $part, $matches);
            foreach ($matches[1] as $key) if (!isset($values[$key])) continue 2;
            $replacements = [];
            foreach ($matches[1] as $key) {
                $replacements['{' . $key . '}'] = $values[$key];
                if (isset($facts[$key])) $used[$key] = $facts[$key];
            }
            $sentences[] = strtr($part, $replacements);
        }
        if (!$sentences) $sentences[] = $entity['title_ru'] . '.';
        if ($movements) $sentences[] = 'Направление: ' . implode(', ', array_unique($movements)) . '.';
        $list = $kind === 'movement' ? $representatives : $works;
        if ($list) {
            $listTemplate = $kind === 'movement' ? 'Представители: {list}.' : ($this->templates['works_list'] ?? 'Основные работы: {list}.');
            $sentences[] = str_replace('{list}', implode(', ', array_unique($list)), $listTemplate);
        }
        return ['text' => implode(' ', $sentences), 'sentences' => $sentences, 'source_facts' => array_values($used)];
    }
}
