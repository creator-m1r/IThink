CREATE TABLE IF NOT EXISTS dl_rule (
    code TEXT PRIMARY KEY,
    pattern TEXT NOT NULL,
    operand_max INTEGER NOT NULL CHECK (operand_max BETWEEN 1 AND 1000000),
    source TEXT NOT NULL,
    enabled INTEGER NOT NULL DEFAULT 1 CHECK (enabled IN (0, 1))
);

INSERT OR IGNORE INTO dl_rule (code, pattern, operand_max, source)
VALUES ('arithmetic.integer.binary.v1',
        '~\A[ \t]*(?<left>[+-]?[0-9]{1,7})[ \t]*(?<op>[+*/-])[ \t]*(?<right>[+-]?[0-9]{1,7})[ \t]*(?:=\?|\?|=)[ \t]*\z~D',
        1000000, 'integer arithmetic: +, -, *, exact division');
