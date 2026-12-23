-- Слой данных структурного графа модели (Rita/tools/graph).
-- Данные и программа разделены: здесь только таблицы, код графа — в graph.php, шаблоны — в templates.php.
-- Все таблицы создаются заново в отдельной базе Rita/var/graph/<модель>/graph.sqlite; база порта не меняется.

CREATE TABLE IF NOT EXISTS mg_model (
    id INTEGER PRIMARY KEY CHECK (id = 1),
    name TEXT NOT NULL,
    slug TEXT NOT NULL,
    arch TEXT NOT NULL,
    license TEXT,
    authors TEXT,
    source TEXT,
    config TEXT NOT NULL,
    penalty REAL DEFAULT 1.1,
    created TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS mg_config (
    k TEXT PRIMARY KEY,
    v TEXT NOT NULL
);

-- Физический слой: тензоры модели. name — имя в исходном файле (как в safetensors),
-- part — ключ, под которым тензор лежит в памяти исполнителя (qwLoad).
CREATE TABLE IF NOT EXISTS mg_tensor (
    name TEXT PRIMARY KEY,
    part TEXT,
    layer INTEGER,
    role TEXT,
    kind TEXT,
    dtype TEXT,
    rows INTEGER,
    cols INTEGER,
    bytes INTEGER,
    db TEXT,
    origin TEXT
);

-- Логический слой: узлы вычислений. layer = -1 для pre/post, -2 для управления.
CREATE TABLE IF NOT EXISTS mg_node (
    id TEXT PRIMARY KEY,
    seq INTEGER,
    scope TEXT NOT NULL,
    layer INTEGER NOT NULL,
    op TEXT NOT NULL,
    dst TEXT,
    src TEXT,
    src2 TEXT,
    part TEXT,
    plan_part TEXT,
    shape TEXT,
    tensor TEXT,
    required INTEGER DEFAULT 1,
    implemented INTEGER DEFAULT 0,
    note TEXT
);

CREATE TABLE IF NOT EXISTS mg_edge (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    from_node TEXT NOT NULL,
    to_node TEXT NOT NULL,
    slot INTEGER NOT NULL DEFAULT 0,
    kind TEXT NOT NULL DEFAULT 'data'
);

CREATE TABLE IF NOT EXISTS mg_binding (
    node TEXT NOT NULL,
    tensor TEXT NOT NULL,
    role TEXT NOT NULL,
    PRIMARY KEY (node, tensor, role)
);

-- Свёрнутая программа: один блок слоя вместо 24 одинаковых. Части с {L} разворачиваются в $l.
CREATE TABLE IF NOT EXISTS mg_plan (
    seq INTEGER PRIMARY KEY,
    scope TEXT NOT NULL,
    op TEXT NOT NULL,
    dst TEXT,
    src TEXT,
    src2 TEXT,
    part TEXT,
    shape TEXT,
    trace_when TEXT
);

-- Листинг для проверки чисел: строка = что записать в qw_trace после вычисления.
CREATE TABLE IF NOT EXISTS mg_trace_plan (
    seq INTEGER PRIMARY KEY,
    scope TEXT NOT NULL,
    op TEXT NOT NULL,
    layer_expr TEXT,
    dst TEXT,
    src TEXT,
    src2 TEXT,
    part TEXT,
    value_expr TEXT,
    when_expr TEXT
);

CREATE TABLE IF NOT EXISTS mg_template (
    op TEXT PRIMARY KEY,
    php TEXT NOT NULL,
    note TEXT
);

CREATE TABLE IF NOT EXISTS mg_impl (
    op TEXT NOT NULL,
    k TEXT NOT NULL,
    v TEXT,
    source TEXT,
    note TEXT,
    PRIMARY KEY (op, k)
);

CREATE TABLE IF NOT EXISTS mg_arch (
    arch TEXT NOT NULL,
    op TEXT NOT NULL,
    supported INTEGER NOT NULL,
    note TEXT,
    PRIMARY KEY (arch, op)
);

-- Найденные пробелы: чего не хватает в данных, программе или исполнении.
CREATE TABLE IF NOT EXISTS mg_gap (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    kind TEXT NOT NULL,
    severity TEXT NOT NULL,
    node TEXT,
    tensor TEXT,
    detail TEXT,
    suggestion TEXT,
    resolved INTEGER DEFAULT 0
);

CREATE TABLE IF NOT EXISTS mg_check (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    expected TEXT,
    actual TEXT,
    ok INTEGER NOT NULL,
    note TEXT
);

CREATE TABLE IF NOT EXISTS mg_run (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    created TEXT NOT NULL,
    model TEXT,
    nodes INTEGER,
    edges INTEGER,
    plan INTEGER,
    gaps INTEGER,
    program TEXT,
    sha256 TEXT,
    verified INTEGER DEFAULT 0,
    reference TEXT,
    generated TEXT,
    note TEXT
);
