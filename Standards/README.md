# Стандарты и нормативная документация (локальная база для ИИ)

## Назначение
Папка создана по запросу пользователя для локальной работы ИИ на основе действующих ГОСТ/ГОСТ Р и ISO стандартов по оформлению и ведению конструкторской документации.

Файлы сохранены в подпапках по категориям, не упрощены, не объединяются в summary-файлы без сохранения полного исходного содержания.

Соблюдается правило `ITHINK_NO_SIMPLIFICATION = TRUE`: полное содержание стандартов сохраняется без сокращений.

## Структура каталогов
```
Standards/
├── GOST/
│   ├── design_docs/        # Комплект КД, типы документов, спецификации, текстовые документы
│   ├── drawing_rules/      # Правила черчения: форматы, масштабы, линии, шрифты, виды, размеры, допуски, шероховатость
│   ├── formatting/         # Оформление: основные надписи, заголовки, поля данных (в разработке)
│   ├── standards/          # Общие положения ЕСКД (в разработке)
│   └── technical_docs/     # Технические документы: эксплуатация, ремонт, схемы, системы
├── ESKD/
│   ├── design_docs/        # В разработке (ЕСКД — система, не отдельный стандарт)
│   ├── drawing_rules/      # В разработке
│   ├── formatting/         # В разработке
│   └── standards/          # В разработке
├── ISO/
│   ├── drawing_standards/  # Библиография: ISO 128 series, ISO 5455, ISO 5456, ISO 5457, ISO 3098
│   ├── formatting_standards/# Библиография: ISO 7200, ISO 7573, ISO 7083
│   ├── general_standards/  # Библиография: ISO 16792, ISO 6433
│   └── technical_standards/# Библиография: прочие ISO по применимости
└── summaries/
    ├── GOST/               # Библиография, реестры изменений (в разработке)
    ├── ESKD/               # В разработке
    └── ISO/                # В разработке
```

## Загруженные файлы (GOST/ГОСТ Р)

| Стандарт | Каталог | Файл | Источник | Примечание | SHA-256 |
|---|---|---|---|---|---|
| ГОСТ Р 2.001-2023 | `GOST/design_docs/` | `GOST_R_2.001-2023.pdf` | `https://files.stroyinf.ru/Data/816/81674.pdf` | Общие положения ЕСКД | `e5a2fee4601e6826c3edcff0b6718bea496cbda19faa8ae5afc67550178f1b7b` |
| ГОСТ Р 2.002-2019 | `GOST/design_docs/` | `GOST_R_2.002-2019.pdf` | `https://files.stroyinf.ru/Data/709/70905.pdf` | Единые правила оформления КД | `14c745fe6d9f9237ea14fb076f515cb2c38853b0c2eb20ad0f2d10dbf94c5010` |
| ГОСТ Р 2.005-2023 | `GOST/design_docs/` | `GOST_R_2.005-2023.pdf` | `https://files.stroyinf.ru/Data/816/81658.pdf` | Термины и определения | `9482123c1e4be25c0703f51a08e0b15d2e3de019bd5d5543364b92ff96707171` |
| ГОСТ Р 2.051-2023 | `GOST/design_docs/` | `GOST_R_2.051-2023.pdf` | `https://files.stroyinf.ru/Data/816/81638.pdf` | Электронная КД, основные положения | `b4b9c39c18cd3fb5c5fdd41745bbe8aa81f0b1eca5ea4205ec2b92a86a3fd7aa` |
| ГОСТ Р 2.052-2024 | `GOST/design_docs/` | `GOST_R_2.052-2024.pdf` | `https://files.stroyinf.ru/Data/840/84079.pdf` | Электронная геометрическая модель | `e6726c5560714acc7d4e534d0cb4c87309fcec22b26e2ca40a664e62b15a50b9` |
| ГОСТ Р 2.053-2023 | `GOST/design_docs/` | `GOST_R_2.053-2023.pdf` | `https://files.stroyinf.ru/Data/816/81645.pdf` | Электронная структура изделия | `96f7a4f9724c706e0b6798db1e1ee154b396daf45c1ac09f17f674709d990ac7` |
| ГОСТ Р 2.101-2023 | `GOST/design_docs/` | `GOST_R_2.101-2023.pdf` | `https://files.stroyinf.ru/Data/816/81640.pdf` | Виды изделий | `e3da42307fd166f39ef305098cdbbd3aec7a6670542b5b05d6b5e228b53a3e2e` |
| ГОСТ Р 2.102-2023 | `GOST/design_docs/` | `GOST_R_2.102-2023.pdf` | `https://vnesenie-v-reestr.ru/kd/uploads/norms/gost-r-2-102-2023.pdf` | Виды и комплектность КД | `f5b72e27ac716a6da12db24a20017e9da3faeb0161a33621b9d1ab12d89101e3` |
| ГОСТ Р 2.104-2023 | `GOST/design_docs/` | `GOST_R_2.104-2023.pdf` | `https://vnesenie-v-reestr.ru/kd/uploads/norms/gost-r-2-104-2023.pdf` | Основные надписи | `6e2fe243e519434b546d25bc610f4cd45687c3103d6cea0cb3967867277a74f7` |
| ГОСТ Р 2.105-2019 | `GOST/design_docs/` | `GOST_R_2.105-2019.pdf` | `https://files.stroyinf.ru/Data/708/70827.pdf` | Общие требования к текстовым документам | `6345e7cf6ad42b8db4f11b5fb2a0d42951272e9aea5bb0f870caf26266065a2f` |
| ГОСТ Р 2.106-2019 | `GOST/design_docs/` | `GOST_R_2.106-2019.pdf` | `https://files.stroyinf.ru/Data/708/70838.pdf` | Текстовые документы, спецификация, ведомости | `c82f9828f07359f5138adb922e658027023e1bf14c5ed5a8134efe47106e2f08` |
| ГОСТ Р 2.109-2023 | `GOST/design_docs/` | `GOST_R_2.109-2023.pdf` | `https://files.stroyinf.ru/Data/816/81646.pdf` | Основные требования к чертежам | `0c1b3f9930b963b20e9e25c514ef78878d9eb9d206fa0015d8e792a621f2c087` |
| ГОСТ Р 2.201-2023 | `GOST/design_docs/` | `GOST_R_2.201-2023.pdf` | `https://files.stroyinf.ru/Data/816/81675.pdf` | Обозначение в КД | `9cecb1c845771093556d39a0c7b03cd286815a6cb4e0ae041dfc2b1266476022` |
| ГОСТ Р 2.308-2023 | `GOST/drawing_rules/` | `GOST_R_2.308-2023.pdf` | `https://files.stroyinf.ru/Data/817/81754.pdf` | Допуски формы и расположения | `28316f462c4a28d5297751acb8d8e12f566ef59d672e14a5d4b3029fe4bfd6f8` |
| ГОСТ Р 2.316-2023 | `GOST/drawing_rules/` | `GOST_R_2.316-2023.pdf` | `https://files.stroyinf.ru/Data/816/81673.pdf` | Надписи, технические требования, таблицы | `09ddb0aea9101e3a35edd98080a5c7b444ab5b43e2bfc39a794c29d05b5e40eb` |
| ГОСТ Р 2.056-2024 | `GOST/technical_docs/` | `GOST_R_2.056-2024.pdf` | `https://files.stroyinf.ru/Data/840/84075.pdf` | Электронная модель детали | `7eb7fc3bd65fe13ccf73499337318d2b28013cf19befe913ec36e424decfed13` |
| ГОСТ Р 2.057-2024 | `GOST/technical_docs/` | `GOST_R_2.057-2024.pdf` | `https://files.stroyinf.ru/Data/840/84083.pdf` | Электронная модель сборочной единицы | `2027c6af1153bbe3de978221f8d95c0975afe820ddab815965a8b947d2da7651` |
| ГОСТ Р 2.058-2023 | `GOST/technical_docs/` | `GOST_R_2.058-2023.pdf` | `https://files.stroyinf.ru/Data/816/81659.pdf` | Электронная модель изделия | `ef7464b284e7883d0e4c7e5968c54429a3823f80f9af0a0270c9748c39c8185a` |
| ГОСТ Р 2.503-2023 | `GOST/technical_docs/` | `GOST_R_2.503-2023.pdf` | `https://files.stroyinf.ru/Data/817/81752.pdf` | Документация эксплуатации | `09a6ddeabfa478dabeb3a4757de302c4e85cc6cf396f0a151cbf73fba86319ea` |
| ГОСТ Р 2.601-2019 | `GOST/technical_docs/` | `GOST_R_2.601-2019.pdf` | `https://files.stroyinf.ru/Data/708/70828.pdf` | Документация для ремонта и эксплуатации | `d1b3ead7e19d884f66434a305573afbef10ef9f399100433ff2253fa70e5386e` |
| ГОСТ Р 2.610-2019 | `GOST/technical_docs/` | `GOST_R_2.610-2019.pdf` | `https://files.stroyinf.ru/Data/708/70883.pdf` | Ведомость ремонтных документов | `a655e033a1c222b6318adfa5ba76e4d58aa5712f7a68a60186e92f4ca4430938` |
| ГОСТ Р 2.711-2023 | `GOST/technical_docs/` | `GOST_R_2.711-2023.pdf` | `https://files.stroyinf.ru/Data/816/81671.pdf` | Схемы электрические | `92c00008f25e28fe7e0f9c4e7984f0943b892948a576a9c97830c0b9f7f041c6` |
| ГОСТ Р 2.810-2023 | `GOST/technical_docs/` | `GOST_R_2.810-2023.pdf` | `https://files.stroyinf.ru/Data/816/81655.pdf` | КД, тексты | `fc3e7c529febadfab6bbfe5426296688d2ae11523fc0b99d4c7e21be0a7490e4` |
| ГОСТ Р 2.820-2023 | `GOST/technical_docs/` | `GOST_R_2.820-2023.pdf` | `https://files.stroyinf.ru/Data/816/81654.pdf` | КД, тексты | `558f658d45e8b49701cdbb45faf51b0274cee4ac8233fcd4b348467d4dfefef6` |

### Правила черчения (GOST 2.301-68 до 2.312-72)

| Стандарт | Каталог | Файл | Источник | Примечание | SHA-256 |
|---|---|---|---|---|---|
| ГОСТ 2.301-68 | `GOST/drawing_rules/` | `GOST_2.301-68.pdf` | `https://files.stroyinf.ru/Data/9/912.pdf` | Форматы | `4e3b3876ef59acb617e2de5ee4e26cf526464889087eab96554026650f6e73d8` |
| ГОСТ 2.302-68 | `GOST/drawing_rules/` | `GOST_2.302-68.pdf` | `https://files.stroyinf.ru/Data/5/598.pdf` | Масштабы | `ebf7cb312e2ab030b71fee5a38870c7c350aa068ae52202a6eaf73a6807e1840` |
| ГОСТ 2.303-68 | `GOST/drawing_rules/` | `GOST_2.303-68.pdf` | `https://files.stroyinf.ru/Data/11/1174.pdf` | Линии | `349f66c9206dcc2409b99b592e88c3d760c025683255705425faad5df3bcaf2f` |
| ГОСТ 2.304-81 | `GOST/drawing_rules/` | `GOST_2.304-81.pdf` | `https://files.stroyinf.ru/Data2/1/4294850/4294850401.pdf` | Шрифты чертежные | `cfca79056244fa62c012c0f1c62367d8f28ac52687908d8791a3d87b306922a8` |
| ГОСТ 2.305-2008 | `GOST/drawing_rules/` | `GOST_2.305-2008.pdf` | `https://files.stroyinf.ru/Data/479/47928.pdf` | Виды, разрезы, сечения | `f4be6bd4b1532fe6e8c633c84db17bfb5c702388ed862cd71bcaac3dcd86ded7` |
| ГОСТ 2.306-68 | `GOST/drawing_rules/` | `GOST_2.306-68.pdf` | `https://files.stroyinf.ru/Data/11/1121.pdf` | Обозначения материалов | `aad3024c5f5e531243d55c561cb114be38a703f6c7cac6b89e355ffd3dba18db` |
| ГОСТ 2.307-2011 | `GOST/drawing_rules/` | `GOST_2.307-2011.pdf` | `https://files.stroyinf.ru/Data2/1/4293800/4293800223.pdf` | Размеры и отклонения | `ae66eb7e4c33ca922fe159b3fe19518da925f83161237db7ad0bf484cfa7c6a2` |
| ГОСТ 2.309-73 | `GOST/drawing_rules/` | `GOST_2.309-73.pdf` | `https://files.stroyinf.ru/Data/2/245.pdf` | Шероховатость поверхностей | `e257db6e6e125dfdd4a057bd2c04a8cb44fb6474e1f3728edce494fcc50ed9b4` |
| ГОСТ 2.310-2022 | `GOST/drawing_rules/` | `GOST_2.310-2022.pdf` | `https://files.stroyinf.ru/Data/791/79159.pdf` | Покрытия, термическая обработка, аддитивное производство | `cec613956eb744326075e48bb8669e7e653c6576ef098e2488b715e9d5857c04` |
| ГОСТ 2.311-68 | `GOST/drawing_rules/` | `GOST_2.311-68.pdf` | `https://files.stroyinf.ru/Data/12/1278.pdf` | Изображение резьбы | `3554e571fa2be1d710a335baab284b8588af4d0122a569cbdf33638f1f3ec47b` |
| ГОСТ 2.312-72 | `GOST/drawing_rules/` | `GOST_2.312-72.pdf` | `https://files.stroyinf.ru/Data/8/851.pdf` | Условные изображения швов сварных соединений | `ffd87efa4d317106658e2b837343a2e00454631cdb15c7b3bd9c48a18ffb2cce` |

### Технические документы (GOST 2.701-2008 до 2.721-74)

| Стандарт | Каталог | Файл | Источник | Примечание | SHA-256 |
|---|---|---|---|---|---|
| ГОСТ 2.701-2008 | `GOST/technical_docs/` | `GOST_2.701-2008.pdf` | `https://files.stroyinf.ru/Data/479/47901.pdf` | Схемы. Виды и типы | `1bd519319acc98911a78b99154922c6fdc9ba6511faa47e7d97f87610f9c13ec` |
| ГОСТ 2.702-2011 | `GOST/technical_docs/` | `GOST_2.702-2011.pdf` | `https://files.stroyinf.ru/Data/511/51102.pdf` | Электрические схемы | `90a0ec866c7bc521ef4eb3c52adf0dc4e8d710cd28f341c1b0ca5111f4248d64` |
| ГОСТ 2.703-2011 | `GOST/technical_docs/` | `GOST_2.703-2011.pdf` | `https://files.stroyinf.ru/Data/510/51099.pdf` | Кинематические схемы | `ac056238cb6952e500fa3338a0ffd0b1d2b953a29cb35c618dfa9cfd1fe8ac98` |
| ГОСТ 2.704-2011 | `GOST/technical_docs/` | `GOST_2.704-2011.pdf` | `https://files.stroyinf.ru/Data/510/51092.pdf` | Гидравлические и пневматические схемы | `2941486dfae9888918428ed2404beaa22effb2a5fe849aee75a3b7570f3ad081` |
| ГОСТ 2.705-70 | `GOST/technical_docs/` | `GOST_2.705-70.pdf` | `https://files.stroyinf.ru/Data/426/42630.pdf` | Электрические схемы обмоток | `8feb7162dfc70d66355ba87abf59a8fad0bfb00b6b2138e0f4d6661925e26d30` |
| ГОСТ 2.708-81 | `GOST/technical_docs/` | `GOST_2.708-81.pdf` | `https://files.stroyinf.ru/Data/50/5000.pdf` | Электрические схемы цифровой техники | `5bbfafc71b2faf282a901c5666732144841577cd1144792f114e140a56e826e9` |
| ГОСТ 2.709-89 | `GOST/technical_docs/` | `GOST_2.709-89.pdf` | `https://files.stroyinf.ru/Data/194/19467.pdf` | Обозначения проводов и контактных соединений | `073f20e82981f927328c659030f7f409da4ed7f50bec5f2bea17ec785e6752d0` |
| ГОСТ 2.710-81 | `GOST/technical_docs/` | `GOST_2.710-81.pdf` | `https://files.stroyinf.ru/Data/223/22360.pdf` | Обозначения буквенно-цифровые | `1c7e20df7a105a778f47eae2d350a160568d34133ca2db94904e59e39b88b42a` |
| ГОСТ 2.721-74 | `GOST/technical_docs/` | `GOST_2.721-74.pdf` | `https://files.stroyinf.ru/Data/361/36155.pdf` | Обозначения условные графические в схемах | `b672c2aeaaa1a583f38430bdf0d741765237a17b6c2d5433d97f01390e44295a` |

## Источники загрузки
- `https://files.stroyinf.ru` — зеркало ГОСТ/ГОСТ Р (PDF напрямую по паттерну `/Data/<id>/<id>.pdf`).
- `https://vnesenie-v-reestr.ru` — зеркало ГОСТ Р (PDF напрямую по паттерну `/kd/uploads/norms/<slug>.pdf`).
- Официальный портал Росстандарта `https://protect.gost.ru/` недоступен из текущей среды (transport errors).

## Ограничения и план
- Все активные ГОСТ/ГОСТ Р стандарты из перечня `skills/engineering_documentation_verification/standards/FILES_STATUS.md` загружены и **размещены** в соответствующие подпапки.
- Не загружены (нет действующих PDF или они paywalled): ISO полные тексты — только библиография сохраняется.
- Загрузка подтверждена для всех перечисленных ниже стандартов: 2.301-68, 2.302-68, 2.303-68, 2.304-81, 2.305-2008, 2.306-68, 2.307-2011, 2.309-73, 2.310-2022, 2.311-68, 2.312-72, 2.701-2008, 2.702-2011, 2.703-2011, 2.704-2011, 2.705-70, 2.708-81, 2.709-89, 2.710-81, 2.721-74.
- Несколько устаревших или отменённых стандартов могут отсутствовать в активном списке; проверять `skills/engineering_documentation_verification/standards/FILES_STATUS.md` за актуальным перечнем.
- ISO полные тексты хранятся только как библиография по причине авторского права.

### Статус национальных замен (ГОСТ Р 2.3xx-2026)

Согласно [21_NORMATIVE_CHANGE_REGISTER.txt](../skills/engineering_documentation_verification/standards/summaries/21_NORMATIVE_CHANGE_REGISTER.txt) от 14.12.2026:
- ГОСТ Р 2.303-2026 (Линии) — **принят** но не введён в действие. Ожидается дата введения.
- ГОСТ Р 2.306-2026 (Обозначения материалов графические) — **принят** но не введён в действие. Ожидается дата введения.
- ГОСТ Р 2.307-2026 (Указание размеров и предельных отклонений) — **принят** но не введён в действие. Ожидается дата введения.

Правило: пока дата введения не подтверждена индивидуальной карточкой на protect.gost.ru, действующими остаются старые редакции:
- ГОСТ 2.303-68 (сохранен в `GOST/drawing_rules/`)
- ГОСТ 2.306-68 (сохранен в `GOST/drawing_rules/`)
- ГОСТ 2.307-2011 (сохранен в `GOST/drawing_rules/`)

Не należy автоматически переходить на новые версии до подтверждения даты введения.

## Правило добавления новых файлов
1. Получить официальный экземпляр из официального источника.
2. Зафиксировать лицензию/условия хранения.
3. Проверить редакцию, статус, поправки, дату применимости.
4. Рассчитать SHA-256 исходного файла.
5. Сохранить неизменённый файл с именем `<designation>_<edition>.pdf` в соответствующий каталог.
6. Добавить запись в реестр: происхождение, лицензия, дата получения, контрольная сумма.