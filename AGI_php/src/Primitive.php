<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Named cognitive primitives.
 *
 * Normative source: docs/human-thought-algorithms/10_COGNITIVE_PRIMITIVES.md
 * - Base set of 15 primitives (section 2 table) preserved without rename/removal.
 * - Extended set of 8 primitives added 2026-12-15 (section 2a):
 *   Process, Broadcast, Learn, Meta, Conflict, Scope, Attribute, Commit.
 * Rule of extension (10 section 2a): a new primitive is introduced only when
 * (1) the action repeats across recipes, (2) it cannot be expressed by the
 * existing set without loss of verifiability, (3) a paper definition and a
 * visible trace exist. No further primitives are invented in this codebase.
 */
enum Primitive: string
{
    // Base 15 (10 §2)
    case Goal = 'Goal';               // Clarify Goal
    case Decompose = 'Decompose';
    case Extract = 'Extract';
    case Interpret = 'Interpret';
    case Filter = 'Filter';
    case Link = 'Link';
    case Model = 'Model';
    case Alt = 'Alt';                 // Generate Alternative
    case Counter = 'Counter';         // Seek Counterexample
    case Verify = 'Verify';
    case Compare = 'Compare';
    case Decide = 'Decide';
    case Backtrack = 'Backtrack';
    case Write = 'Write';             // Externalize
    case Load = 'Load';               // Monitor Load

    // Extended 8 (10 §2a, 2026-12-15)
    case Process = 'Process';
    case Broadcast = 'Broadcast';
    case Learn = 'Learn';
    case Meta = 'Meta';
    case Conflict = 'Conflict';
    case Scope = 'Scope';
    case Attribute = 'Attribute';
    case Commit = 'Commit';

    /** @return list<string> all primitive short names in normative order */
    public static function allNames(): array
    {
        return array_map(static fn (self $p): string => $p->value, self::cases());
    }

    /** Paper definition from 10 §3 (shortened only by removing line breaks). */
    public function paperDefinition(): string
    {
        return match ($this) {
            self::Goal => 'Записать: «Сейчас я отвечаю на вопрос: … Достаточным ответом будет: … В границы задачи входит: … / не входит: …»',
            self::Decompose => 'Взять текст, вопрос или сложную лемму и разбить на части, каждая из которых может быть понята и проверена отдельно.',
            self::Extract => 'Создать карточку леммы: ID, формулировка своими словами, источник, тип, условия.',
            self::Interpret => 'Для леммы: перефраз, раскрытие терминов, роли участников, условия, пример и/или граничный случай, двусмысленности.',
            self::Filter => 'Пометить: напрямую релевантно / косвенно / отложено. Для выбранного — кратко почему.',
            self::Link => 'Указать отношение к другим записям: подтверждает / уточняет / противоречит / является примером / является причиной и т.п.',
            self::Model => 'Построить явное представление: список сущностей + свойства + отношения и/или схема/таблица + пометки «неизвестно».',
            self::Alt => 'Сформулировать объяснение или вариант, который качественно отличается от текущего (другой механизм, другие данные, другая структура).',
            self::Counter => 'Записать: «Что должно быть истинным, чтобы эта модель/вывод оказались неверными?» и/или конкретный факт, который заставил бы отказаться.',
            self::Verify => 'Проверить происхождение, независимость источников, прямые vs косвенные свидетельства, что осталось непроверенным.',
            self::Compare => 'Свести варианты/модели в таблицу или список по одним и тем же критериям.',
            self::Decide => 'Выбрать (включая «собрать данные» / «пока не решать»), записать основания, отвергнутые варианты и условие пересмотра.',
            self::Backtrack => 'Явно вернуться: «Возвращаюсь к шагу X, потому что …». Сохранить то, что уже надёжно получено.',
            self::Write => 'Любой результат примитива должен появиться в записи. «Понял, но не записал» = не выполнен.',
            self::Load => 'Посмотреть, сколько независимых элементов сейчас активно. Если > 4–5 — разбить, сгруппировать или отложить.',
            self::Process => 'Взять содержимое Активного пространства, выполнить одну локальную операцию профильного рецепта и записать локальный результат отдельно от глобального вывода. Процессор не объявляет итог сам.',
            self::Broadcast => 'Записать: что именно объявляется, кому, с какой уверенностью и с какой областью применимости. Различать broadcast такта и итоговую выдачу (04 §5).',
            self::Learn => 'Записать эпизод: контекст, действие, ожидание, исход, сигнал ошибки, что именно считается уроком. Урок остаётся кандидатом, пока не проверен на границах (84).',
            self::Meta => 'Ответить на пять вопросов: продвинулись ли мы; не зациклились ли; хватает ли ресурса; не сработало ли стоп-условие; можно ли объяснить выбор. Результат записывается, а не подразумевается.',
            self::Conflict => 'Выписать утверждения в одной форме (субъект, отношение, объект, полярность, время, место, популяция, условия, единицы), сверить контекст, найти минимальный несовместимый набор. «Конфликта нет» — тоже запись, с указанием проверенных полей.',
            self::Scope => 'Записать границу: «действует при …; не действует при …; неизвестно за пределами …». Без Scope вывод нельзя переносить на новый случай.',
            self::Attribute => 'Для каждого наблюдённого расхождения записать: какая гипотеза объясняет какую часть, какая часть остаётся необъяснённой, какое наблюдение различило бы гипотезы. Атрибуция без остатка запрещена.',
            self::Commit => 'Записать обязательство: что делаем, кто отвечает, когда пересматриваем, что стоит откат, какие варианты сохраняем. Обязательство без условия пересмотра не считается Commit.',
        };
    }
}
