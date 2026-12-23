# Большой словарь Риты

Около 167 тысяч лемм русского языка со всеми формами — раздел L памяти Риты
([Rita/docs/19-DATABASE.md](../docs/19-DATABASE.md), раздел 4.4).

**Источник:** словарь [OpenCorpora](http://opencorpora.org) (ревизия 417150), сборка пакета `pymorphy3-dicts-ru`.
**Лицензия данных:** [CC BY-SA 3.0](https://creativecommons.org/licenses/by-sa/3.0/) — при распространении указывать
источник; производный словарь распространяется на тех же условиях.

Файлы собирает `Rita/tools/lex-import.py`; руками не правятся. Отфильтрованы мат и грубая лексика, ошибки и
искажения, сокращения, фамилии, отчества, жаргон. Исправить слово — в `Rita/kb` (свой словарь важнее большого) или
в фильтре выгрузки, затем пересобрать:

```bash
python3 -m venv /tmp/oc && /tmp/oc/bin/pip install pymorphy3 pymorphy3-dicts-ru
```

```bash
/tmp/oc/bin/python -I Rita/tools/lex-import.py Rita/lex
```
