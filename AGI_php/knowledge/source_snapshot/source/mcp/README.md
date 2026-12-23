# Рита как MCP-сервер

Тонкий перевозчик между агентом (OpenCode и любой MCP-клиент) и настоящим разговором Риты:
мозг — `php Rita/tools/rita-chat.php`.

```text
агент ⇄ stdio (JSON-RPC) ⇄ rita-mcp.mjs ⇄ php Rita/tools/rita-chat.php --json
```

Здесь нет второй копии мышления и нет своих знаний: всё, что отвечает Рита, приходит из `Rita/brain` и
`Rita/kb`, помнит она базой `Rita/var/brain.sqlite` — то же, что в терминале и на сайте.

## Подключение к OpenCode

Корневой `opencode.json` проекта (OpenCode читает его вместе с глобальным конфигом):

```json
{
  "mcp": {
    "servers": {
      "rita": {
        "type": "local",
        "command": ["node", "/Users/sergejstepovoj/Desktop/mir_web/Rita/mcp/rita-mcp.mjs"]
      }
    }
  }
}
```

Конфиг перечитывается на ходу; после правки — `/reload` в OpenCode. Для Claude Code тот же сервер
добавляется строкой в `.mcp.json` (`"command": "node", "args": ["Rita/mcp/rita-mcp.mjs"]`).

## Инструмент

| Инструмент | Что делает |
| --- | --- |
| `rita_say` | реплика Рите: `text`, `session` (одна беседа — одно имя), `depth` (fast…max), `detail` (brief/full) |

`brief` — реплика Риты и вид хода (обычный случай, меньше токенов); `full` — утверждения, план, след мысли
(разбор ответа, отладка).

## Правила

- **Временная память.** По умолчанию сервер поднимает разговор с `RITA_AUTOSYNC=off`: выученное за беседу
  остаётся в базе, в постоянную память `Rita/memory` его переносит только супервизор (П-246). Включать
  выгрузку (`RITA_AUTOSYNC=1`) — осознанно.
- **Один разговор за раз.** Вызовы к PHP выстраиваются в очередь: SQLite не любит одновременной записи.
- **stdout — только протокол**; всё для человека — в stderr. Запуск вручную для проверки:

```bash
printf '%s\n' '{"jsonrpc":"2.0","id":1,"method":"tools/call","params":{"name":"rita_say","arguments":{"text":"Что такое стол?"}}}' \
  | node Rita/mcp/rita-mcp.mjs
```

Переменные: `PHP_BIN` (по умолчанию `php`), `RITA_MCP_TIMEOUT_MS` (120000), `RITA_AUTOSYNC` (`off`).
