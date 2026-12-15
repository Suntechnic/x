# XML экспорта Sprint.Migration

- В `BxxContentNews20010101010020_files/iblock_elements.xml` три привязки `IBLOCK_SECTION` переведены со старого формата `<value>Новости|1|</value>` на формат с атрибутом. В `BxxContentSliders20010101020020_files/iblock_elements.xml` аналогично исправлены три привязки `Главная страница|1|`.
- Sprint.Migration 6.0.6 ожидает `<value section_depth_level="1">Новости</value>` (и `section_code`, если у раздела задан код). Проверка в `lib/exchange/helpers/iblockexchangehelper.php::readValueIblockSection()` срабатывает до поиска раздела. Заголовок `exchangeVersion="2"` одинаков и не защищает от этой несовместимости.
