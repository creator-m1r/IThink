-- Двоичные файлы и числа из байтов (D-597m, перенос весов DeepSeek-R1 в PHP + SQL + JavaScript).
-- Строка байтов (PHP — string, JavaScript — Buffer): чтение куска файла по смещению, дозапись, длина в байтах,
-- целое 64 бит little-endian, хэш файла; числа из байтов: bf16 → float (сдвиг в старшие 16 бит float32), float32 туда и обратно.
-- Байты весов не меняются: перенос — копия байт в байт, перевод в числа — только при вычислении.
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'file_size', 'filesize({1})', 100, 'int', NULL, 0),
  ('php', 'fn', 'read_bytes', 'file_get_contents({1}, false, null, {2}, {3})', 100, 'str', NULL, 0),
  ('php', 'fn', 'write_bytes', 'file_put_contents({1}, {2})', 100, 'void', NULL, 1),
  ('php', 'fn', 'append_bytes', 'file_put_contents({1}, {2}, FILE_APPEND)', 100, 'void', NULL, 1),
  ('php', 'fn', 'byte_len', 'strlen({1})', 100, 'int', NULL, 0),
  ('php', 'fn', 'byte_slice', 'substr({1}, {2}, {3})', 100, 'str', NULL, 0),
  ('php', 'fn', 'u64le', 'unpack(''P'', {1}, {2})[1]', 100, 'int', NULL, 0),
  ('php', 'fn', 'make_dir', 'is_dir({1}) || mkdir({1}, 0777, true)', 100, 'void', NULL, 1),
  ('php', 'fn', 'sha256_file', 'hash_file(''sha256'', {1})', 100, 'str', NULL, 0),
  ('php', 'fn', 'base_name', 'basename({1})', 100, 'str', NULL, 0),
  ('php', 'fn', 'u8_list', 'array_values(unpack(''C*'', {1}))', 100, 'list<int>', NULL, 0),
  ('php', 'fn', 'bf16_floats', 'array_values(unpack(''g*'', pack(''V*'', ...array_map(fn($u) => $u << 16, array_values(unpack(''v*'', {1}))))))', 100, 'list<float>', NULL, 0),
  ('php', 'fn', 'f32_floats', 'array_values(unpack(''g*'', {1}))', 100, 'list<float>', NULL, 0),
  ('php', 'fn', 'f32_bytes', 'pack(''g*'', ...{1})', 100, 'str', NULL, 0),
  ('php', 'fn', 'time_s', 'microtime(true)', 100, 'float', NULL, 0),
  ('php', 'fn', 'pow2', '(2.0 ** ({1}))', 100, 'float', NULL, 0),

  ('javascript', 'fn', 'file_size', 'require(''fs'').statSync({1}).size', 100, 'int', NULL, 0),
  ('javascript', 'fn', 'read_bytes', '((fd, b) => (require(''fs'').readSync(fd, b, 0, b.length, {2}), require(''fs'').closeSync(fd), b))(require(''fs'').openSync({1}, ''r''), Buffer.alloc({3}))', 100, 'str', NULL, 0),
  ('javascript', 'fn', 'write_bytes', 'require(''fs'').writeFileSync({1}, {2})', 100, 'void', NULL, 1),
  ('javascript', 'fn', 'append_bytes', 'require(''fs'').appendFileSync({1}, {2})', 100, 'void', NULL, 1),
  ('javascript', 'fn', 'byte_len', 'Buffer.byteLength({1})', 100, 'int', NULL, 0),
  ('javascript', 'fn', 'byte_slice', 'Buffer.from({1}).subarray({2}, ({2}) + ({3}))', 100, 'str', NULL, 0),
  ('javascript', 'fn', 'u64le', 'Number(Buffer.from({1}).readBigUInt64LE({2}))', 100, 'int', NULL, 0),
  ('javascript', 'fn', 'make_dir', 'require(''fs'').mkdirSync({1}, { recursive: true })', 100, 'void', NULL, 1),
  ('javascript', 'fn', 'sha256_file', 'require(''crypto'').createHash(''sha256'').update(require(''fs'').readFileSync({1})).digest(''hex'')', 100, 'str', NULL, 0),
  ('javascript', 'fn', 'base_name', 'require(''path'').basename({1})', 100, 'str', NULL, 0),
  ('javascript', 'fn', 'u8_list', 'Array.from(Buffer.from({1}))', 100, 'list<int>', NULL, 0),
  ('javascript', 'fn', 'bf16_floats', '((b) => Array.from({ length: b.length >> 1 }, (_, i) => { const t = Buffer.alloc(4); t.writeUInt16LE(b.readUInt16LE(i * 2), 2); return t.readFloatLE(0); }))(Buffer.from({1}))', 100, 'list<float>', NULL, 0),
  ('javascript', 'fn', 'f32_floats', '((b) => Array.from({ length: b.length >> 2 }, (_, i) => b.readFloatLE(i * 4)))(Buffer.from({1}))', 100, 'list<float>', NULL, 0),
  ('javascript', 'fn', 'f32_bytes', 'Buffer.from(new Float32Array({1}).buffer)', 100, 'str', NULL, 0),
  ('javascript', 'fn', 'time_s', '(Date.now() / 1000)', 100, 'float', NULL, 0),
  ('javascript', 'fn', 'pow2', '(2 ** ({1}))', 100, 'float', NULL, 0);

-- Алгоритм прохода через слой (D-597m): сигмоида — маршрутизатор экспертов и SiLU.
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'sigmoid', '(1.0 / (1.0 + exp(-({1}))))', 100, 'float', NULL, 0),
  ('javascript', 'fn', 'sigmoid', '(1 / (1 + Math.exp(-({1}))))', 100, 'float', NULL, 0);
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('javascript', 'fn', 'exp', 'Math.exp({1})', 100, 'float', NULL, 0);
-- Хэш по частям (SHA-256 тензора, который пишется в SQL блоками).
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'hash_new', 'hash_init(''sha256'')', 100, 'any', NULL, 0),
  ('php', 'fn', 'hash_add', 'hash_update({1}, {2})', 100, 'void', NULL, 1),
  ('php', 'fn', 'hash_end', 'hash_final({1})', 100, 'str', NULL, 0);
-- Слова словаря модели (byte-level BPE): символ по номеру Юникода, номер символа, байты → строка.
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'chr_u', 'mb_chr({1}, ''UTF-8'')', 100, 'str', NULL, 0),
  ('php', 'fn', 'ord_u', 'mb_ord({1}, ''UTF-8'')', 100, 'int', NULL, 0),
  ('php', 'fn', 'bytes_str', 'pack(''C*'', ...{1})', 100, 'str', NULL, 0);
-- Токенизатор и выбор слова (D-597m-5): куски текста по образцу (Split «Isolated» — совпавшие и несовпавшие части),
-- образец буквально, номера по убыванию значения.
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'regex_pieces', 'preg_split("\x01(" . {1} . ")\x01u", {2}, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY)', 100, 'list<str>', NULL, 0),
  ('php', 'fn', 'regex_quote', 'preg_quote({1})', 100, 'str', NULL, 0),
  ('php', 'fn', 'argsort_desc', '(function (array $a): array { arsort($a); return array_keys($a); })({1})', 100, 'list<int>', NULL, 0);
-- Целые 32 бит со знаком из байтов (заголовки llama2.c, D-597m-8).
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'i32_list', 'array_values(unpack(''l*'', {1}))', 100, 'list<int>', NULL, 0);
