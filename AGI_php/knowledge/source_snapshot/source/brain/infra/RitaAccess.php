<?php
declare(strict_types=1);

/**
 * Области прав админ-панели Риты (этап 49): просмотр, создание кандидатов, подтверждение, активация и откат.
 *
 * Права не заменяют существующую авторизацию, а надстраиваются над ней: сначала RitaEngineRouter, как и раньше,
 * требует роль из ADMIN_ROLES (RequestContext), и только затем проверяет область действия. Поэтому роль вне
 * ADMIN_ROLES не получает ничего, даже если её код случайно попал в таблицу ниже. Набор ролей и областей задан
 * явно в коде — никакого чтения правил из БД, запроса, eval или динамического include.
 *
 *   SUPER_ADMIN, ADMIN — все области (администратор полного доступа);
 *   CENTER_DIRECTOR   — просмотр, создание кандидатов и подтверждение, но не активация и не откат.
 *
 * Кандидат — это черновик версии, новая связь или регистрация manifest без смены живого состояния. Активация,
 * отзыв и откат меняют действующее состояние и требуют отдельной области. Импорт реестра с активными версиями
 * тоже требует активации: иначе ограниченная роль обошла бы запрет через файл.
 */
final class RitaAccess
{
    public const AREAS = ['view', 'candidate.create', 'confirm', 'activate', 'rollback'];

    public const LABELS = [
        'view' => 'Просмотр',
        'candidate.create' => 'Создание кандидатов',
        'confirm' => 'Подтверждение',
        'activate' => 'Активация',
        'rollback' => 'Откат',
    ];

    /** Явная таблица: роль → области. Роль, которой здесь нет, не даёт ни одной области. */
    private const ROLE_AREAS = [
        'SUPER_ADMIN' => self::AREAS,
        'ADMIN' => self::AREAS,
        'CENTER_DIRECTOR' => ['view', 'candidate.create', 'confirm'],
    ];

    /** @return string[] роли в верхнем регистре без повторов */
    public static function roles(array $roles): array
    {
        $out = [];
        foreach ($roles as $role) {
            $code = strtoupper(trim((string)$role));
            if ($code !== '' && !in_array($code, $out, true)) $out[] = $code;
        }
        return $out;
    }

    /** @return string[] области, разрешённые хотя бы одной из ролей, в порядке AREAS */
    public static function permissions(array $roles): array
    {
        $granted = [];
        foreach (self::roles($roles) as $role) {
            foreach (self::ROLE_AREAS[$role] ?? [] as $area) $granted[$area] = true;
        }
        return array_values(array_filter(self::AREAS, static fn(string $area): bool => isset($granted[$area])));
    }

    public static function allows(array $roles, string $area): bool
    {
        return in_array($area, self::permissions($roles), true);
    }

    public static function label(string $area): string
    {
        return self::LABELS[$area] ?? $area;
    }

    /** Ответ GET /rita/access: только собственные права, без данных реестра. */
    public static function summary(array $roles, bool $admin): array
    {
        $granted = self::permissions($roles);
        return [
            'format' => 'rita-access/1',
            'admin' => $admin,
            'roles' => self::roles($roles),
            'permissions' => $granted,
            'areas' => array_map(static fn(string $area): array => [
                'code' => $area, 'label' => self::label($area), 'allowed' => in_array($area, $granted, true),
            ], self::AREAS),
        ];
    }

    /**
     * Есть ли в импортируемом документе активная версия. Неизвестный или неразобранный документ считается
     * опасным: тогда для применения нужна активация, а не только подтверждение.
     */
    public static function importTouchesActive(array $input): bool
    {
        $doc = array_key_exists('document', $input) ? $input['document'] : $input;
        if (is_string($doc)) {
            $decoded = json_decode($doc, true);
            if (!is_array($decoded)) return true;
            $doc = $decoded;
        }
        if (!is_array($doc)) return true;
        $versions = $doc['versions'] ?? [];
        if (!is_array($versions)) return true;
        foreach ($versions as $v) {
            if (is_array($v) && strtolower(trim((string)($v['state'] ?? ''))) === 'active') return true;
        }
        return false;
    }
}
