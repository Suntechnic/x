# X архитектура

Весь код сайта располагается в `local`. Дополнительные папки X архитектуры, находящиеся в local/ помимом стандартных папок Битрикс:
local/
  .logs/                # логи, опционально, по умолчанию
  .README/              # документация проекта
  components/           # стандартная папка битрикс с компонентами
    x/                  # подмодуль https://github.com/Suntechnic/xComponents.git
  gadgets/              # стандартная папка битрикс
    x/                  # подмодуль https://github.com/Suntechnic/xGadgets.git
  pages/                # публичные страинцы проекта, за исключением главной
  options/              # настройки проекта, для классов Bxx\Settings и App\Settings
  secrets/              # файлы с секретами для Bxx\Settings\SecretProvider, опционально, по умолчанию
  js/                   # стандартная папка битрикс для js-extension собираемых с помощью bitrix-cli
    app/                # js-extension проекта
    x/                  # подомодуль https://github.com/Suntechnic/xExtensions.git
  php_interface/        # стандартная папка битрикс
    init/               # папка из которой все php файлы подключаются в лексикографическом порядке файлом init.php
    vendor/             # пакеты composer ставим в `local/php_interface/`
    composer.json       # автозагрузку обеспечивает comnposer
    lib/                # папка с классами приложения
      Api/              # файлы контроллеров используемые через маршруты в `local/routes/api.php`,
      App/              # основный классы приложения реализующие всю бизнес-логику
      Bxx/              # классы Bxx, подмодуль https://github.com/Suntechnic/xBxx.git
    tests/              # тесты проекта
      App/              # тесты бизнеслогики проекта
      Bxx/              # подмодуль https://github.com/Suntechnic/xTests.git

## Патерны разработки

### Подмодули

К каталогу как подмодулю относятся как минимум `local/components/x`, `local/gadgets/x`, `local/js/x`, `local/modules/x/module`, `local/php_interface/lib/Bxx` и `local/php_interface/tests/Bxx`, а также каталоги `.dev/tools`, `.github/instructions` и `.github/prompts`.
Не редактировать файлы внутри подмодулей. Изменения в проекте следует вносить в соответствующие переопределения или в проектный код вне подмодуля. Если патч действительно относится к общей библиотеке, сначала изменить отдельный репозиторий подмодуля и лишь затем обновить коммит подмодуля в основном проекте.

### Front-end

Front-end строится преимщественно на компонентах vue. Однако реактивные компоненты применяются только там где не требуется индексирование поисковиками:

- отображение персональной информации для пользователей:
  - профиль
  - состав корзины
  - персональные скидки и лимит
  - формы регистрации и логина
  - т.п.
- функциональность не требуюащая инедксации:
  - формы обратной связи
  - онлайн калькуляторы
  - формы оформления заказа
- анимации, эффекты, слайдеры

Загрузка компонентов Vue выполняется через [x.vue.loader](https://raw.githubusercontent.com/Suntechnic/xExtensions/fa42f78cd8c3f748bbe2e92a0abb5d7643cef802/vue/loader/README.md).
Общение компонентов с back-end происходит через x.vue.mixins.bx.api из https://github.com/Suntechnic/xExtensions.git

### Back-end

При прочих равных следуюет выбирать тонкие компоненты x и реализовывать нужную фукнциональность в \App с вызовом функций в result_modifier.php компонента.
Контроеллы \Api тонкие и не должны использовать API Bitrix напрямую, а только через классы приложения \App или \Bxx

### Шаблон сайта

Базовые общие файлы размещаются в `local/templates/.default/`: `header.php`, `footer.php`, `head.php`, `foot.php`, общие include-файлы и переопределения шаблонов компонентов.
Конкретный шаблон сайта, например `local/templates/general/`, содержит только уникальную разметку и переопределения этого шаблона.

Шаблон конкретного имени переиспользует базу `.default` так:

- В начале `header.php` подключает базовый header:
  `include(\Bitrix\Main\Application::getDocumentRoot().'/local/templates/.default/header.php');`
- В конце `footer.php` подключает базовый footer:
  `include(\Bitrix\Main\Application::getDocumentRoot().'/local/templates/.default/footer.php');`
- Общие включения внутри конкретного шаблона подключаются через константу `DEFAULT_TEMPLATE_PATH`, например:
  `include(DEFAULT_TEMPLATE_PATH.'/includes/im.php');`
- Переопределения шаблона компонента размещаются по тому же адресу, что и в базовом шаблоне:
  `local/templates/<ИмяШаблона>/components/<namespace>/<component>/<template>/`.
- 'local/templates/.default/head.php' содрежит секцию head страницы.
- 'local/templates/.default/foot.php' выполняет действия которые необходимо выполнить после генерации, наприме установить дефолтные значения метатегов, если они не установлены раньше.

Новые общие элементы должны добавляться в `local/templates/.default/`, а не дублироваться в каждом конкретном шаблоне. Изменения уникальной разметки конкретного шаблона вносятся только в `local/templates/<ИмяШаблона>/`.

### Параметры приложения

Параметры приложения должны выноситься в файлы параметров в `local/options/` и читаться с помощью \App\Settings.
