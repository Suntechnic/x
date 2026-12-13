При сборке модулей сохранять `.dependencies.php`, а для `x.module` также `.agents.php`, `.config.php`, `.handlers.php`, `.options.php`, `.settings.php`, `lang/ru/.options.php` и `composer/vendor/`. Это рабочие файлы. Без `CHANGELOG.md` вкладка истории версий скрывается (`local/modules/x.module/options_page.php:47`).

Полная сборка Bitrix: корневой каталог архива `.last_version/`, в `install/version.php` двойные кавычки. Источник: https://dev.1c-bitrix.ru/learning/course/index.php?COURSE_ID=101&LESSON_ID=3216
