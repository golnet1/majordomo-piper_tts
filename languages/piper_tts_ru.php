<?php

$dictionary = array(
    'PIPER_TTS_TITLE' => 'Piper TTS',
    'PIPER_TTS_PIPER' => 'Piper (локальный путь или IP:порт)',
    'PIPER_TTS_MODEL' => 'Модель (.onnx)',
    'PIPER_TTS_MODELS_DIR' => 'Директория моделей',
    'PIPER_TTS_LENGTH_SCALE' => 'Скорость',
    'PIPER_TTS_SENTENCE_SILENCE' => 'Пауза между предложениями',
    'PIPER_TTS_PAUSE_COMMA' => 'Пауза после запятой, с',
    'PIPER_TTS_PAUSE_COLON' => 'Пауза после двоеточия и точки с запятой, с',
    'PIPER_TTS_PAUSE_DASH' => 'Пауза после тире, с',
    'PIPER_TTS_PAUSE_ELLIPSIS' => 'Пауза после многоточия, с',
    'PIPER_TTS_LEAD_SILENCE' => 'Тишина в начале фразы, с',
    'PIPER_TTS_USE_CACHE' => 'Сохранять кэш (повторные фразы не синтезируются)',
    'PIPER_TTS_CACHE_DIR' => 'Директория кэша',
    'PIPER_TTS_WS_PORT' => 'Порт WebSocket (для отправки аудио в браузер)',
    'PIPER_TTS_MODEL_MANAGEMENT' => 'Управление моделями',
    'PIPER_TTS_VOICE' => 'Голос',
    'PIPER_TTS_QUALITY' => 'Качество',
    'PIPER_TTS_STATUS' => 'Статус',
    'PIPER_TTS_INSTALL' => 'Установить',
    'PIPER_TTS_DELETE' => 'Удалить',
    'PIPER_TTS_CONFIRM_INSTALL' => 'Скачать модель %s (%s)? (~60MB)',
    'PIPER_TTS_CONFIRM_DELETE' => 'Удалить модель %s (%s)?',
    'PIPER_TTS_INSTALLED_TRUE' => 'Установлено',
    'PIPER_TTS_INSTALLED_FALSE' => 'Не установлено',
    'PIPER_TTS_INSTALLED_PENDING' => 'Установка',
    'PIPER_TTS_INSTALLED_FAILED' => 'Ошибка установки',
    'PIPER_TTS_INSTALL_LOG' => 'Журнал установки',
    'PIPER_TTS_COPY_LOG' => 'Копировать',
    'PIPER_TTS_COPIED' => 'Скопировано',
    'PIPER_TTS_COPY_FAILED' => 'Не удалось скопировать',
    'PIPER_TTS_UPDATE_PIPER' => 'Обновить Piper',
    'PIPER_TTS_CONFIRM_INSTALL_PIPER' => 'Установить/обновить движок Piper? Это может занять несколько минут.',
    'PIPER_TTS_MANUAL_HINT' => 'Установка не удалась. Запустите её вручную в консоли сервера:',
    'PIPER_TTS_CONNECTED' => 'Подключен',
    'PIPER_TTS_DISCONNECTED' => 'Не подключен',
    'PIPER_TTS_INSTALL_PIPER' => 'Установить Piper',
    'PIPER_TTS_INSTALLED_VERSION' => 'Установлено',
    'PIPER_TTS_DOWNLOADING_MODEL' => 'Загрузка модели %s (%s)',
    'PIPER_TTS_STARTING' => 'Начинаем...',
    'PIPER_TTS_DOWNLOAD_ERROR' => 'Ошибка загрузки',
    'PIPER_TTS_MODELS_DIR_NOT_WRITABLE' => 'Директория моделей недоступна для записи',
    'PIPER_TTS_INVALID_MODEL' => 'Недопустимое имя голоса или качества модели',
    'PIPER_TTS_REMOTE_MODE_ERROR' => 'Команда недоступна: модуль работает в удалённом режиме',
    'PIPER_TTS_WS_STATUS' => 'Канал доставки в браузер',
    'PIPER_TTS_WS_CONNECTED' => 'WebSocket поднят',
    'PIPER_TTS_WS_DISCONNECTED' => 'WebSocket не запущен',
    'PIPER_TTS_DONE' => 'Готово!',
    'PIPER_TTS_FILE_PROGRESS' => 'Файл %d из %d (%d%%)',
    'PIPER_TTS_CACHE_CLEANUP' => 'Удалять редкоиспользуемые фразы (10 дней)',
    'PIPER_TTS_HELP' => 'Помощь',
    'PIPER_TTS_SETTINGS' => 'Настройки',
    'PIPER_TTS_FILTER' => 'Фильтр...',
    'PIPER_TTS_ALL' => 'Все',
    'PIPER_TTS_DICT_TAB' => 'Словарь',
    'PIPER_TTS_DICT_INTRO' => 'Свой словарь чтения: как произносить слова, сокращения, названия устройств и комнат. Правила применяются к тексту по порядку сверху вниз перед синтезом, поэтому ими можно поменять и встроенное чтение (например, «Wi-Fi»).',
    'PIPER_TTS_DICT_WHAT' => 'Что',
    'PIPER_TTS_DICT_HOW' => 'Как читать',
    'PIPER_TTS_DICT_TYPE' => 'Тип',
    'PIPER_TTS_DICT_TYPE_WORD' => 'Слово или фраза',
    'PIPER_TTS_DICT_TYPE_TEXT' => 'Любой текст',
    'PIPER_TTS_DICT_TYPE_REGEX' => 'Регулярное выражение',
    'PIPER_TTS_DICT_CASE' => 'Учитывать регистр',
    'PIPER_TTS_DICT_NOTE' => 'Комментарий',
    'PIPER_TTS_DICT_ADD' => 'Добавить',
    'PIPER_TTS_DICT_SAVE' => 'Сохранить',
    'PIPER_TTS_DICT_CANCEL' => 'Отмена',
    'PIPER_TTS_DICT_EDIT' => 'Изменить',
    'PIPER_TTS_DICT_DELETE' => 'Удалить',
    'PIPER_TTS_DICT_CONFIRM_DELETE' => 'Удалить правило «%s»?',
    'PIPER_TTS_DICT_EMPTY' => 'Своих правил пока нет.',
    'PIPER_TTS_DICT_ON' => 'Вкл.',
    'PIPER_TTS_DICT_UP' => 'Выше',
    'PIPER_TTS_DICT_DOWN' => 'Ниже',
    'PIPER_TTS_DICT_PLAY' => 'Прослушать',
    'PIPER_TTS_DICT_PLAY_HOW' => 'Прослушать, как будет прочитано',
    'PIPER_TTS_DICT_INVALID' => 'Правило с ошибкой — не применяется',
    'PIPER_TTS_DICT_HELP' => '<b>Слово или фраза</b> — совпадает целое слово: «MQTT» → «эм ку ти ти». Звёздочка в конце — все формы слова: «портфел*» → «п+ортфел*» (портфель, портфеля, портфелями…); «*» в замене — окончание найденного слова. <b>Любой текст</b> — и внутри слов, и знаки: «№» → «номер ». <b>Регулярное выражение</b> — PCRE без ограничителей, в замене $1, $2: «\\bESP(\\d+)» → «и эс пи $1». Ударение в замене — «+» перед гласной (д+ома) или заглавной гласной (домА). Регистр без галочки не важен, а заглавная первая буква найденного слова переносится на замену.',
    'PIPER_TTS_DICT_TRY' => 'Проверка словаря',
    'PIPER_TTS_DICT_TRY_HINT' => 'Фраза озвучивается выбранным в настройках голосом с учётом правил словаря. «Разбор» показывает, какие правила сработали и как фраза будет прочитана.',
    'PIPER_TTS_EXPLAIN' => 'Разбор',
    'PIPER_TTS_EXPLAIN_RULES' => 'Свои правила',
    'PIPER_TTS_EXPLAIN_NONE' => 'не сработали',
    'PIPER_TTS_EXPLAIN_AFTER' => 'После своих правил',
    'PIPER_TTS_EXPLAIN_READ' => 'Как будет прочитано',
    'PIPER_TTS_TEST' => 'Проверка',
    'PIPER_TTS_TEST_BTN' => 'Проверить',
    'PIPER_TTS_TEST_HINT' => 'Голос и параметры берутся со страницы — сохранять не обязательно. «Проверить» озвучивает фразу здесь, в админке, с учётом словаря; пока звук играет, кнопка меняется на «Остановить». «Разбор» показывает, какие правила сработали и как фраза будет прочитана.',
    'PIPER_TTS_IO_TITLE' => 'Импорт и экспорт',
    'PIPER_TTS_EXPORT_BTN' => 'Экспорт в файл',
    'PIPER_TTS_IMPORT_BTN' => 'Импортировать',
    'PIPER_TTS_IMPORT_ADD' => 'Добавить к имеющимся (совпадающие пропустить)',
    'PIPER_TTS_IMPORT_REPLACE' => 'Заменить все правила',
    'PIPER_TTS_IMPORT_CONFIRM_REPLACE' => 'Все текущие правила будут удалены и заменены правилами из файла. Продолжить?',
    'PIPER_TTS_IMPORT_HINT' => 'Текстовый файл (UTF-8 или Windows-1251), по правилу на строку. Подойдёт выгрузка кнопкой «Экспорт» или простой список «что = как читать» — такие строки станут правилами типа «Слово или фраза». Строки, начинающиеся с #, пропускаются.',
    'PIPER_TTS_IMPORT_RESULT' => 'Импорт: добавлено %a, пропущено (уже есть) %s.',
    'PIPER_TTS_IMPORT_ERRORS' => 'Строки с ошибками (не импортированы):',
    'PIPER_TTS_IMPORT_FAILED' => 'Импорт не выполнен',
    'PIPER_TTS_TEST_FAIL' => 'Синтез не удался',
    'PIPER_TTS_ABOUT' => 'О модуле',
    'PIPER_TTS_CLOSE' => 'Закрыть',
    'PIPER_TTS_ABOUT_TITLE' => 'О модуле Piper TTS',
    'PIPER_TTS_ABOUT_DESC1' => 'Модуль <strong>Piper TTS</strong> для системы умного дома <strong>Majordomo</strong>.',
    'PIPER_TTS_ABOUT_DESC2' => 'Обеспечивает синтез русской речи на основе нейросетевого движка <strong>Piper</strong> (VITS/ONNX). Поддерживает локальный запуск и подключение к удалённому HTTP API Piper. Включает свой словарь произношения (вкладка «Словарь») и нормализацию текста: числа прописью, единицы измерения с русскими окончаниями, диапазоны «от … до …», часовые пояса, аббревиатуры.',
    'PIPER_TTS_ABOUT_DOC_PREFIX' => 'Документация в',
    'PIPER_TTS_ABOUT_KB' => 'Базе знаний',
    'PIPER_TTS_ABOUT_DISCUSSION_PREFIX' => 'Обсуждение модуля в',
    'PIPER_TTS_ABOUT_PROJECT_PREFIX' => 'Проект в',
    'PIPER_TTS_ABOUT_SUPPORT' => 'Поддержать разработку и развитие модуля:',
    'PIPER_TTS_ABOUT_INTERNAL_ACCOUNT' => 'Внутренний счет в',
    'PIPER_TTS_ABOUT_AUTHOR' => 'Автор:',
    'PIPER_TTS_ABOUT_AUTHOR_NAME' => 'Олег Малов',
    'PIPER_TTS_TEST_PHRASE' => '31.12.2027 дома +21°C, а на улице -18°C и метель; проверь дверь на замке! Спальня, будильник и холодильник — проверь ещё раз: сервер 192.168.1.10:8080, пинг 12 мс, свободно 15 ГБ... Всё готово? Установите v4.1.7 до 1 февраля: цена 3 450,75 ₽, а в 2027 году скидка 15%! Позвони +7 900 123-45-67 после 18:00, если можешь; встреча 2027-12-31T18:30:00+03:00, код 45-67-89 — Wi-Fi пароль: восемь символов!',
    'PIPER_TTS_DICT_TRY_PHRASE' => 'Умный дом: на кухне 23°C, влажность 45%.',
    'PIPER_TTS_DICT_ERR_TYPE' => 'неизвестный тип правила',
    'PIPER_TTS_DICT_ERR_EMPTY' => 'пустое «Что»',
    'PIPER_TTS_DICT_ERR_LENGTH' => 'не длиннее %d символов',
    'PIPER_TTS_DICT_ERR_STAR' => '«*» — только в конце слова',
    'PIPER_TTS_DICT_ERR_START' => 'слово должно начинаться с буквы или цифры (для знаков — тип «Любой текст»)',
    'PIPER_TTS_DICT_ERR_ACCENT' => '«+» ставится прямо перед ударной гласной: д+ома, +Яндекс',
    'PIPER_TTS_DICT_ERR_REGEX' => 'ошибка в регулярном выражении',
    'PIPER_TTS_DICT_ERR_EMPTY_MATCH' => 'выражение совпадает с пустой строкой',
    'PIPER_TTS_DICT_ERR_LINE' => 'строка %d: ',
    'PIPER_TTS_DICT_ERR_NO_SEP' => 'нет разделителя (TAB или =)',
    'PIPER_TTS_DICT_EXPORT_HEADER' => '# Piper: словарь произношения',
    'PIPER_TTS_DICT_EXPORT_COLUMNS' => '# что<TAB>как читать<TAB>тип (word|text|regex)<TAB>регистр (0|1)<TAB>вкл (0|1)<TAB>язык (ru, пусто — все)<TAB>комментарий',
    'PIPER_TTS_DICT_EXPORT_HINT' => '# Достаточно двух первых полей: «слово<TAB>замена» — слово, без учёта регистра, для русского.',
    'PIPER_TTS_ERR_EMPTY_TEXT' => 'пустой текст',
    'PIPER_TTS_ERR_SYNTHESIS_FAILED' => 'синтез не удался',
    'PIPER_TTS_ERR_NO_DICT_TABLE' => 'нет таблицы piper_dict',
    'PIPER_TTS_ERR_RULE_NOT_FOUND' => 'правило не найдено',
    'PIPER_TTS_ERR_RULE_EXISTS' => 'такое правило уже есть',
    'PIPER_TTS_ERR_FILE_NOT_RECEIVED' => 'файл не получен',
    'PIPER_TTS_ERR_FILE_TOO_BIG' => 'файл больше 2 МБ',
    'PIPER_TTS_ERR_NO_RULES_REPLACE' => 'в файле нет правил — замена отменена',
    'PIPER_TTS_HEALTH_NO_BIN' => 'не найден исполняемый файл piper',
    'PIPER_TTS_HEALTH_NOT_EXEC' => 'файл piper не исполняется',
    'PIPER_TTS_HEALTH_FAIL' => 'движок Piper не запускается',
    'PIPER_TTS_MANUAL_RUN' => 'Запустите установку в консоли сервера:',
    'PIPER_TTS_INSTALL_NOT_STARTED' => 'Установщик не стартовал:',
    'PIPER_TTS_INSTALL_NOT_STARTED_EMPTY' => 'Установщик не стартовал и ничего не вывел.',
    'PIPER_TTS_INSTALL_INTERRUPTED' => '[прервано: установщик остановился без завершения — вероятно, его прервал веб-сервер по тайм-ауту]',
    'PIPER_TTS_LOG_NO_CLI' => 'нет консольного PHP или exec отключён',
    'PIPER_TTS_HELP_H_0' => 'Описание настроек',
    'PIPER_TTS_HELP_H_1' => 'Словарь произношения',
    'PIPER_TTS_HELP_H_2' => 'Нормализация текста',
    'PIPER_TTS_HELP_H_3' => 'Системные требования и 32/64-битные системы',
    'PIPER_TTS_HELP_H_4' => 'Установка удалённого Piper (<code>piper-tts[http]</code>)',
    'PIPER_TTS_HELP_H_5' => 'Ручная установка локального Piper',
    'PIPER_TTS_HELP_H_6' => 'Возможные проблемы',
    'PIPER_TTS_HELP_COMMON_TITLE' => 'Общее',
    'PIPER_TTS_HELP_COMMON_BODY' => '<p><strong>Piper TTS</strong> — модуль синтеза русской речи для MajorDoMo. Использует Piper (движок TTS на основе нейросетей) для преобразования текста в речь. Поддерживает локальный запуск Piper на сервере и подключение к удалённому HTTP API Piper.</p>
            <p>В заголовке модуля отображаются цветные индикаторы состояния:</p>
            <ul>
                <li><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#28a745;margin-right:3px;vertical-align:middle;"></span> <strong>зелёный</strong> — компонент работает;</li>
                <li><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#dc3545;margin-right:3px;vertical-align:middle;"></span> <strong>красный</strong> — компонент недоступен.</li>
            </ul>
            <ul>
                <li><strong>Подключен / Не подключен</strong> — в локальном режиме проверяет наличие <code>/usr/local/bin/piper</code>; в удалённом — доступность HTTP API по указанному адресу.</li>
                <li><strong>Установлено / Установка / Не установлено</strong> — статус Piper на сервере. Отображается только на 64-битных системах в локальном режиме.</li>
            </ul>',
    'PIPER_TTS_HELP_PIPER_TITLE' => 'Piper (локальный путь или IP:порт)',
    'PIPER_TTS_HELP_PIPER_BODY' => '<dl class="dl-horizontal">
                <dt>Назначение</dt>
                <dd>Указывает, как модуль будет запускать Piper: локально через бинарник или через HTTP API на удалённом сервере.</dd>

                <dt>Локальный режим</dt>
                <dd>Введите путь к исполняемому файлу Piper, например <code>/usr/local/bin/piper</code>. Если поле оставить пустым, подставится <code>/usr/local/bin/piper</code> автоматически.</dd>

                <dt>Удалённый режим</dt>
                <dd>Введите IP-адрес или hostname сервера с HTTP API Piper, например <code>192.168.1.100:5000</code> или <code>piper.local</code>. Если порт не указан, по умолчанию используется <code>5000</code>. В этом режиме модуль отправляет POST-запросы на <code>http://адрес:порт/</code> с параметрами <code>text</code>, <code>voice</code> и <code>length_scale</code>.</dd>

                <dt>Как определяется режим</dt>
                <dd>Если значение поля содержит <code>/</code>, <code>.</code> или <code>\\</code> — считается локальным путём. Если содержит только цифры, точки и двоеточия (похоже на IP:port) — считается удалённым адресом.</dd>

                <dt>Что меняется в интерфейсе</dt>
                <dd>В удалённом режиме скрываются поля «Директория моделей», «Управление моделями» и кнопка «Установить Piper», так как HTTP API Piper не поддерживает эти операции.</dd>
            </dl>',
    'PIPER_TTS_HELP_MODELS_DIR_TITLE' => 'Директория моделей',
    'PIPER_TTS_HELP_MODELS_DIR_BODY' => '<dl class="dl-horizontal">
                <dt>Назначение</dt>
                <dd>Путь к папке, где хранятся голосовые модели (<code>.onnx</code> и <code>.onnx.json</code>).</dd>

                <dt>Значение по умолчанию</dt>
                <dd>Если поле пустое — подставляется <code>/opt/piper/voices</code>.</dd>

                <dt>Структура</dt>
                <dd>Модели должны быть разложены по подкаталогам: <code>{models_dir}/ru_RU-{voice}-{quality}/ru_RU-{voice}-{quality}.onnx</code>. Например: <code>/opt/piper/voices/ru_RU-irina-medium/ru_RU-irina-medium.onnx</code>.</dd>

                <dt>Примечание</dt>
                <dd>Поле отображается только в локальном режиме. В удалённом режиме модели хранятся на удалённом сервере.</dd>
            </dl>',
    'PIPER_TTS_HELP_MODEL_TITLE' => 'Модель (.onnx)',
    'PIPER_TTS_HELP_MODEL_BODY' => '<dl class="dl-horizontal">
                <dt>Назначение</dt>
                <dd>Выбор голосовой модели для синтеза речи.</dd>

                <dt>Локальный режим</dt>
                <dd>Выпадающий список заполняется на основе файлов <code>.onnx</code>, найденных в «Директории моделей». Название модели отображается как <code>голос / качество</code>, значение — полный путь к <code>.onnx</code> файлу.</dd>

                <dt>Удалённый режим</dt>
                <dd>Список голосов загружается через HTTP API (<code>GET /voices</code>). Значение — имя модели (например <code>ru_RU-irina-medium</code>), которое передаётся в параметре <code>voice</code> при синтезе.</dd>

                <dt>Рекомендуемая модель</dt>
                <dd><strong>irina / medium</strong> — русский женский голос, хорошее качество при умеренном потреблении ресурсов (~200 МБ ОЗУ). Для слабых устройств — <strong>irina / low</strong>.</dd>
            </dl>',
    'PIPER_TTS_HELP_SPEED_TITLE' => 'Скорость (×)',
    'PIPER_TTS_HELP_SPEED_BODY' => '<dl class="dl-horizontal">
                <dt>Назначение</dt>
                <dd>Регулирует скорость речи как множитель: значения меньше 1.00× — медленнее, больше 1.00× — быстрее.</dd>

                <dt>Диапазон</dt>
                <dd>от <strong>0.67×</strong> (медленно) до <strong>2.00×</strong> (быстро). По умолчанию около <strong>1.05×</strong> (Piper <code>length_scale</code> 0.95).</dd>

                <dt>Примеры</dt>
                <dd><code>0.67×</code> — медленная, размеренная речь;<br><code>1.00×</code> — обычный темп;<br><code>1.50×</code> — ускоренное чтение;<br><code>2.00×</code> — очень быстро.</dd>

                <dt>Как работает</dt>
                <dd>Ползунок показывает множитель скорости; модуль переводит его в <code>length_scale = 1 / speed</code> и передаёт в Piper как <code>--length-scale</code> (локально) или <code>length_scale</code> в HTTP-запросе (удалённо).</dd>
            </dl>',
    'PIPER_TTS_HELP_SILENCE_TITLE' => 'Пауза между предложениями и паузы после знаков',
    'PIPER_TTS_HELP_SILENCE_BODY' => '<dl class="dl-horizontal">
                <dt>Назначение</dt>
                <dd>Пауза (в секундах) между предложениями, а также отдельные паузы после запятых, двоеточий/точек с запятой, тире и многоточий. Каждый сегмент синтезируется отдельно, тишина по краям обрезается, а паузы вставляются по ползункам — удобно подстроить речь под свой слух.</dd>

                <dt>Диапазон</dt>
                <dd>между предложениями — от <strong>0</strong> до <strong>2.00</strong> с (по умолчанию <strong>0.15</strong>);
                после запятой — до <strong>1.50</strong> с (<strong>0.10</strong>);
                после двоеточия и точки с запятой — до <strong>1.50</strong> с (<strong>0.16</strong>);
                после тире — до <strong>2.00</strong> с (<strong>0.22</strong>);
                после многоточия — до <strong>2.00</strong> с (<strong>0.35</strong>).</dd>

                <dt>Как работает</dt>
                <dd>Текст разбивается на предложения и клаузы по знакам, каждый сегмент синтезируется отдельно, затем склеивается с указанной паузой. В удалённом режиме и терминалах доступны паузы между предложениями.</dd>
            </dl>',
    'PIPER_TTS_HELP_LEAD_TITLE' => 'Тишина в начале фразы',
    'PIPER_TTS_HELP_LEAD_BODY' => '<dl class="dl-horizontal">
                <dt>Назначение</dt>
                <dd>Добавляет тишину (в секундах) перед началом каждой фразы. Защищает начало: часть плееров «съедает» первые сотни миллисекунд, и первый слог звучит как обрезанный.</dd>

                <dt>Диапазон</dt>
                <dd>от <strong>0</strong> (выключено) до <strong>3</strong> секунд. По умолчанию <strong>1.0</strong>.</dd>

                <dt>Как работает</dt>
                <dd>Тишина добавляется на постобработке (ffmpeg) уже после синтеза и не участвует в выравнивании громкости, поэтому на громкость фразы не влияет. <code>0</code> — выключено.</dd>
            </dl>',
    'PIPER_TTS_HELP_TEST_TITLE' => 'Проверка',
    'PIPER_TTS_HELP_TEST_BODY' => '<dl class="dl-horizontal">
                <dt>Назначение</dt>
                <dd>Быстрая проверка произношения прямо в настройках — сохранять настройки не обязательно. Голос, скорость и пауза берутся из полей выше на этой же странице.</dd>

                <dt>Фраза</dt>
                <dd>Текст для проверки. Удобно вставить фразу с числами, единицами, часовыми поясами и знаками, чтобы увидеть, как модуль её прочитает.</dd>

                <dt>Проверить</dt>
                <dd>Озвучивает фразу в браузере (в админке) выбранным голосом с учётом словаря. Ничего на устройства умного дома не отправляется.</dd>

                <dt>Разбор</dt>
                <dd>Показывает, какие правила словаря сработали, текст после них и итоговое чтение — уже после нормализации чисел, единиц и часовых поясов.</dd>
            </dl>',
    'PIPER_TTS_HELP_CACHE_TITLE' => 'Кэш',
    'PIPER_TTS_HELP_CACHE_BODY' => '<dl class="dl-horizontal">
                <dt>Сохранять кэш</dt>
                <dd>Если включено, каждая синтезированная фраза сохраняется в файл. При повторном запросе той же фразы звук берётся из кэша, а не синтезируется заново. Значительно ускоряет повторяющиеся фразы (например, температура, время).</dd>

                <dt>Удалять редкоиспользуемые фразы</dt>
                <dd>Если включено, модуль автоматически удаляет файлы кэша, к которым не было обращений более 10 дней. Полезно для экономии места на диске и удаления устаревших записей (например, прогнозов погоды).</dd>

                <dt>Директория кэша</dt>
                <dd>Путь к папке с кэшированными аудиофайлами. По умолчанию <code>&lt;корень MajorDoMo&gt;/cms/cached/voice</code>. Убедитесь, что на диске достаточно места (хотя бы ~1 ГБ).</dd>
            </dl>',
    'PIPER_TTS_HELP_WS_TITLE' => 'WebSocket port',
    'PIPER_TTS_HELP_WS_BODY' => '<dl class="dl-horizontal">
                <dt>Назначение</dt>
                <dd>Порт WebSocket-сервера, который передаёт синтезированное аудио в браузер для воспроизведения. Если порт не указан — WebSocket не запускается, и звук воспроизводится через плеер AJAX.</dd>

                <dt>Рекомендации</dt>
                <dd>Обычно <strong>8090</strong>. Убедитесь, что порт не занят другим сервисом, и что он открыт в файрволе. Для SPA-панелей (mboard_pro) используйте WebSocket, так как AJAX-плеер может не работать корректно в динамических интерфейсах.</dd>

                <dt>Подключение плеера</dt>
                <dd>На обычных страницах MajorDoMo скрипт плеера подключается автоматически. На SPA-панелях добавьте в <code>index.html</code> перед <code>&lt;/body&gt;</code>:<br>
                <code>&lt;script src="/templates/piper_tts/js/piper_tts.js"&gt;&lt;/script&gt;</code></dd>
            </dl>',
    'PIPER_TTS_HELP_MODELS_TITLE' => 'Управление моделями',
    'PIPER_TTS_HELP_MODELS_BODY' => '<p>Раздел доступен только в локальном режиме. Позволяет установить или удалить голосовые модели для Piper.</p>
            <dl class="dl-horizontal">
                <dt>Установка</dt>
                <dd>Нажмите «Установить» для выбранной модели. Модуль скачает <code>.onnx</code> и <code>.onnx.json</code> с Hugging Face в «Директорию моделей». Прогресc отображается модальным окном.</dd>

                <dt>Удаление</dt>
                <dd>Нажмите «Удалить» — файлы модели будут стёрты с диска.</dd>

                <dt>Доступные голоса</dt>
                <dd>Список предопределён: <strong>irina</strong>, <strong>denis</strong>, <strong>dmitri</strong>, <strong>ruslan</strong>, <strong>luka</strong>. Все доступны в качестве <strong>medium</strong>.</dd>
            </dl>',
    'PIPER_TTS_HELP_DICT_INTRO_TITLE' => 'О словаре',
    'PIPER_TTS_HELP_DICT_INTRO_BODY' => '<p>Вкладка <strong>«Словарь»</strong> задаёт свой порядок чтения: как произносить слова, сокращения, названия устройств, комнат и брендов. Правила применяются к тексту перед синтезом по порядку сверху вниз, поэтому ими можно поменять и встроенное чтение (например, «Wi-Fi»).</p>
            <p>При первой установке таблица заполняется примерами: единицы измерения (<code>км/ч</code>, <code>м/с</code>), часовые пояса (<code>UTC</code>, <code>GMT</code>, <code>MSK</code>, <code>EDT</code>…, <code>AEST</code>), <code>МСК</code> и служебные знаки (<code>* # @ $ ^ &amp; \\ / | _ " « » &lt; &gt; [ ] { }</code>), которые просто вырезаются из текста. Примеры можно править и удалять.</p>
            <p>Примеры создаются только один раз, при пустой таблице. Если правила уже есть, модуль их не трогает.</p>',
    'PIPER_TTS_HELP_DICT_RULES_TITLE' => 'Типы правил',
    'PIPER_TTS_HELP_DICT_RULES_BODY' => '<dl class="dl-horizontal">
                <dt>Слово или фраза</dt>
                <dd>Совпадает целое слово: <code>MQTT</code> → «эм ку ти ти». Звёздочка в конце — все формы слова: <code>портфел*</code> → «п+ортфел*» (портфель, портфеля, портфелями…); «*» в замене подставляет окончание найденного слова.</dd>

                <dt>Любой текст</dt>
                <dd>Совпадает и внутри слов, и для отдельных знаков: <code>№</code> → «номер ».</dd>

                <dt>Регулярное выражение</dt>
                <dd>PCRE без ограничителей; в замене доступны <code>$1</code>, <code>$2</code>: <code>\\bESP(\\d+)</code> → «и эс пи $1».</dd>

                <dt>Ударение</dt>
                <dd>В замене — «+» перед ударной гласной (<code>д+ома</code>) или одна заглавная гласная (<code>домА</code>).</dd>

                <dt>Регистр</dt>
                <dd>Без галочки «Учитывать регистр» регистр не важен, а заглавная первая буква найденного слова переносится на замену. Кнопка <span class="glyphicon glyphicon-volume-up"></span> проигрывает, как прозвучит замена.</dd>
            </dl>',
    'PIPER_TTS_HELP_DICT_ORDER_TITLE' => 'Порядок и приоритет',
    'PIPER_TTS_HELP_DICT_ORDER_BODY' => '<p>Фраза обрабатывается по шагам:</p>
            <ol>
                <li><strong>Числа и единицы</strong> — «~» → «примерно», «1,5 м/с» → «полтора метра в секунду», «+3°C» → «плюс 3 градуса», смещения «UTC+3» → «по москве».</li>
                <li><strong>Ваш словарь</strong> — все правила вкладки «Словарь» по порядку.</li>
                <li><strong>Остальная нормализация и очистка</strong> — диапазоны, знаки, часовые пояса без смещения, удаление служебных символов.</li>
            </ol>
            <p>Числа обрабатываются <b>раньше</b> словаря. Поэтому правило «м/с → метров в секунду» не мешает правильному склонению числа в «1,5 м/с», а правило «UTC → по гринвичу» не отрезает знак смещения в «UTC+3». При этом такие правила продолжают работать для сокращений без числа («сильный ветер, м/с»).</p>
            <p>Правила применяются сверху вниз — стрелками ↑/↓ можно менять порядок. Переключатель «Вкл.» временно отключает правило, а кнопка <span class="glyphicon glyphicon-volume-up"></span> проигрывает пример правила.</p>',
    'PIPER_TTS_HELP_DICT_IO_TITLE' => 'Импорт и экспорт',
    'PIPER_TTS_HELP_DICT_IO_BODY' => '<p>Кнопка <strong>«Экспорт в файл»</strong> выгружает все правила (колонки: что, как читать, тип, регистр, вкл, язык, комментарий).</p>
            <p><strong>Импорт</strong> принимает текстовый файл (UTF-8 или Windows-1251): подойдёт выгрузка кнопкой «Экспорт» или простой список «что = как читать» — такие строки станут правилами типа «Слово или фраза». Строки, начинающиеся с <code>#</code>, пропускаются.</p>
            <p>Режим <strong>«Добавить к имеющимся»</strong> пропускает уже существующие правила, режим <strong>«Заменить все правила»</strong> сначала очищает словарь.</p>',
    'PIPER_TTS_HELP_NORM_UNITS_TITLE' => 'Числа и единицы',
    'PIPER_TTS_HELP_NORM_UNITS_BODY' => '<table class="table table-bordered" style="width:auto">
                <tr><td><code>+9°C</code></td><td>плюс 9 градусов</td></tr>
                <tr><td><code>1,5 м/с</code></td><td>полтора метра в секунду</td></tr>
                <tr><td><code>90 км/ч</code></td><td>90 километров в час</td></tr>
                <tr><td><code>86%</code></td><td>86 процентов</td></tr>
                <tr><td><code>745 мм рт.ст.</code></td><td>745 миллиметров ртутного столба</td></tr>
                <tr><td><code>~86%</code></td><td>примерно 86 процентов</td></tr>
            </table>
            <p>Числа с единицей получают правильную форму (1 метр — 2 метра — 5 метров). Целые числа остаются цифрами — их читает сам Piper; десятичные дроби («1,5») раскрываются словами.</p>',
    'PIPER_TTS_HELP_NORM_RANGE_TITLE' => 'Диапазоны и знаки',
    'PIPER_TTS_HELP_NORM_RANGE_BODY' => '<table class="table table-bordered" style="width:auto">
                <tr><td><code>+8…+11°</code></td><td>от плюс восьми до плюс одиннадцати градусов</td></tr>
                <tr><td><code>5-10</code></td><td>от пяти до десяти</td></tr>
                <tr><td><code>№5</code></td><td>номер 5</td></tr>
                <tr><td><code>2 = 2</code></td><td>2 равно 2</td></tr>
                <tr><td><code>a = b</code></td><td>a равняется b</td></tr>
            </table>
            <p>Тире между числами и между словами читается как «от … до …»; многоточие «…» и «...» — тоже. Знаки <code>≠</code>, <code>≤</code>, <code>≥</code>, <code>±</code> читаются как «не равно», «меньше или равно», «больше или равно», «плюс-минус». Числа внутри «от … до …» ставятся в родительный падеж (от одного до трёх).</p>',
    'PIPER_TTS_HELP_NORM_TZ_TITLE' => 'Часовые пояса',
    'PIPER_TTS_HELP_NORM_TZ_BODY' => '<p>Смещения читаются по городу: <code>UTC+3</code> → «по москве», <code>UTC-5</code> → «по чикаго».</p>
            <p>Аббревиатуры без смещения (<code>UTC</code>, <code>GMT</code>, <code>MSK</code>, <code>EDT</code>, <code>EST</code>, <code>PDT</code>, <code>PST</code>, <code>CET</code>, <code>CEST</code>, <code>EET</code>, <code>EEST</code>, <code>BST</code>, <code>IST</code>, <code>JST</code>, <code>KST</code>, <code>AWST</code>, <code>ACST</code>, <code>AEST</code> и др.) читаются как «по …». Их можно изменить или дополнить своими правилами на вкладке «Словарь» (например, <code>МСК</code> → «по москве»).</p>',
    'PIPER_TTS_HELP_ARCH_TITLE' => 'Архитектура',
    'PIPER_TTS_HELP_ARCH_BODY' => '<p>Локальный Piper (бинарник или pip-пакет) устанавливается <b>только на 64-битных</b> системах: <code>x86_64</code>, <code>amd64</code>, <code>aarch64</code>.</p>
            <p>Сам модуль MajorDoMo устанавливается на любую архитектуру, включая 32-битные: <code>armv7l</code>, <code>i686</code>.</p>
            <p>На 32-битных системах кнопка «Установить Piper» и раздел «Управление моделями» автоматически скрыты.</p>
            <p><strong>Рекомендация для 32-битных систем:</strong> используйте удалённый режим — установите Piper на отдельный 64-битный сервер (или ПК) и подключитесь к нему по HTTP. Также удалённый Piper можно запустить на том же сервере в Docker-контейнере.</p>',
    'PIPER_TTS_HELP_OS_TITLE' => 'ОС и зависимости',
    'PIPER_TTS_HELP_OS_BODY' => '<table class="table table-bordered" style="width:auto">
                <tr><td><b>ОС</b></td><td>Linux (Debian 11+, Ubuntu 22.04+, Raspberry Pi OS Bookworm)</td></tr>
                <tr><td><b>PHP</b></td><td>7.4+ (требуются функции <code>exec</code>, <code>proc_open</code>, <code>shell_exec</code>)</td></tr>
                <tr><td><b>FFmpeg</b></td><td>Опционально, для нормализации громкости (loudnorm) синтезированного аудио</td></tr>
                <tr><td><b>libespeak-ng1</b></td><td>Необходима для Piper (фонемный анализатор)</td></tr>
                <tr><td><b>Память</b></td><td>Модели <b>medium</b> (~60 МБ) требуют ~200 МБ свободной ОЗУ при синтезе. Модели <b>low</b> — ~100 МБ.</td></tr>
                <tr><td><b>Диск</b></td><td>~100 МБ для модуля и библиотек, ~60 МБ на каждую medium-модель, ~500 МБ+ для кэша.</td></tr>
            </table>',
    'PIPER_TTS_HELP_REMOTE_INSTALL_TITLE' => 'Установка и запуск',
    'PIPER_TTS_HELP_REMOTE_INSTALL_BODY' => '<p>Выполните эти команды на сервере, который будет работать как TTS-движок (Linux x86_64 / aarch64):</p>
            <pre style="background:#e9ecef;padding:10px;border-radius:3px;font-size:12px">
# Установка системных зависимостей
apt update && apt install -y curl wget git libespeak-ng1 libstdc++6 python3-venv python3-dev

# Создание виртуального окружения и установка Piper с поддержкой HTTP
python3 -m venv /opt/piper/venv
/opt/piper/venv/bin/pip install --upgrade pip
/opt/piper/venv/bin/pip install piper-tts[http]

# Скачивание русского голоса Ирина (medium)
/opt/piper/venv/bin/python3 -m piper.download_voices ru_RU-irina-medium

# Запуск HTTP-сервера (порт 5000)
/opt/piper/venv/bin/python3 -m piper.http_server -m ru_RU-irina-medium --host 0.0.0.0 --port 5000
            </pre>',
    'PIPER_TTS_HELP_REMOTE_SERVICE_TITLE' => 'Systemd-сервис',
    'PIPER_TTS_HELP_REMOTE_SERVICE_BODY' => '<p>Для автоматического запуска при загрузке системы создайте systemd unit:</p>
            <pre style="background:#e9ecef;padding:10px;border-radius:3px;font-size:12px">
cat > /etc/systemd/system/piper.service << \'EOF\'
[Unit]
Description=Piper TTS HTTP Server
After=network.target

[Service]
Type=simple
ExecStart=/opt/piper/venv/bin/python3 -m piper.http_server -m ru_RU-irina-medium --host 0.0.0.0 --port 5000
Restart=always
User=root

[Install]
WantedBy=multi-user.target
EOF
systemctl daemon-reload && systemctl enable --now piper

# Проверка статуса
journalctl -u piper -n 20 --no-pager

# Проверка API
curl http://localhost:5000/voices
            </pre>',
    'PIPER_TTS_HELP_REMOTE_MODELS_TITLE' => 'Установка дополнительных голосов',
    'PIPER_TTS_HELP_REMOTE_MODELS_BODY' => '<p>Чтобы установить другие голоса (например, мужской голос Денис):</p>
            <pre style="background:#e9ecef;padding:10px;border-radius:3px;font-size:12px">
# Установить голос
/opt/piper/venv/bin/python3 -m piper.download_voices ru_RU-denis-medium

# Перезапустить сервер (режим с автовыбором модели из установленных)
systemctl restart piper
            </pre>
            <p>На сервере будет доступен голос <strong>denis</strong>. Модуль MajorDoMo получит обновлённый список через <code>GET /voices</code> после перезапуска.</p>',
    'PIPER_TTS_HELP_REMOTE_REQS_TITLE' => 'Системные требования для удалённого сервера',
    'PIPER_TTS_HELP_REMOTE_REQS_BODY' => '<ul>
                <li>Любая 64-битная ОС Linux (Debian, Ubuntu и т.д.)</li>
                <li>Python 3.9+</li>
                <li>~300 МБ свободной ОЗУ на одну модель medium</li>
                <li>Порт 5000 (или любой другой) должен быть открыт для MajorDoMo-сервера</li>
                <li>Для слабых устройств (Raspberry Pi 3, Orange Pi) рекомендуется модель качества <strong>low</strong></li>
            </ul>',
    'PIPER_TTS_HELP_LOCAL_MANUAL_TITLE' => 'Если автоматическая установка не сработала',
    'PIPER_TTS_HELP_LOCAL_MANUAL_BODY' => '<p>Автоматическая установка (кнопка <b>Установить Piper</b>) может не сработать на Raspberry Pi, устаревших версиях ОС, при отсутствии pip или ошибках сборки. В таких случаях установите Piper вручную:</p>
            <pre style="background:#e9ecef;padding:10px;border-radius:3px;font-size:12px">
apt update && apt install -y curl wget git libespeak-ng1 libstdc++6 python3-venv python3-dev

git clone https://github.com/OHF-voice/piper1-gpl.git /opt/piper/piper1-gpl
cd /opt/piper/piper1-gpl
python3 -m venv .venv
.venv/bin/pip install --upgrade pip
.venv/bin/pip install .
ln -sf /opt/piper/piper1-gpl/.venv/bin/piper /usr/local/bin/piper

# Скачать русский голос Ирина (medium)
mkdir -p /opt/piper/voices/ru_RU-irina-medium
curl -fSL -o /opt/piper/voices/ru_RU-irina-medium/ru_RU-irina-medium.onnx \\
  "https://huggingface.co/rhasspy/piper-voices/resolve/main/ru/ru_RU/irina/medium/ru_RU-irina-medium.onnx"
curl -fSL -o /opt/piper/voices/ru_RU-irina-medium/ru_RU-irina-medium.onnx.json \\
  "https://huggingface.co/rhasspy/piper-voices/resolve/main/ru/ru_RU/irina/medium/ru_RU-irina-medium.onnx.json"
chown -R www-data:www-data /opt/piper/voices

# Проверка
echo "Привет, мир!" | /usr/local/bin/piper \\
  -m /opt/piper/voices/ru_RU-irina-medium/ru_RU-irina-medium.onnx \\
  -c /opt/piper/voices/ru_RU-irina-medium/ru_RU-irina-medium.onnx.json \\
  -f /tmp/test.wav && play /tmp/test.wav
            </pre>
            <p>Если <code>sox</code> (play) не установлен: <code>apt install -y sox</code>.</p>',
    'PIPER_TTS_HELP_LOCAL_VOICE_TITLE' => 'Установка других голосов вручную',
    'PIPER_TTS_HELP_LOCAL_VOICE_BODY' => '<p>Скачайте модель с Hugging Face и положите в подкаталог директории моделей. Формат URL:</p>
            <pre>https://huggingface.co/rhasspy/piper-voices/resolve/main/ru/ru_RU/{voice}/{quality}/ru_RU-{voice}-{quality}.onnx
https://huggingface.co/rhasspy/piper-voices/resolve/main/ru/ru_RU/{voice}/{quality}/ru_RU-{voice}-{quality}.onnx.json</pre>
            <p>Пример для голоса <b>denis / medium</b>:</p>
            <pre style="background:#e9ecef;padding:10px;border-radius:3px;font-size:12px">
mkdir -p /opt/piper/voices/ru_RU-denis-medium
curl -fSL -o /opt/piper/voices/ru_RU-denis-medium/ru_RU-denis-medium.onnx \\
  "https://huggingface.co/rhasspy/piper-voices/resolve/main/ru/ru_RU/denis/medium/ru_RU-denis-medium.onnx"
curl -fSL -o /opt/piper/voices/ru_RU-denis-medium/ru_RU-denis-medium.onnx.json \\
  "https://huggingface.co/rhasspy/piper-voices/resolve/main/ru/ru_RU/denis/medium/ru_RU-denis-medium.onnx.json"
chown -R www-data:www-data /opt/piper/voices
            </pre>',
    'PIPER_TTS_HELP_HTACCESS_TITLE' => 'Не вставляется <code>&lt;script src="...piper_tts.js"&gt;</code> на страницы',
    'PIPER_TTS_HELP_HTACCESS_BODY' => '<p><strong>Причина:</strong> Для работы WebSocket-плеера в браузере модуль должен добавить на каждую страницу строку:</p>
            <pre style="background:#e9ecef;padding:10px;border-radius:3px;font-size:12px">&lt;script src="/templates/piper_tts/js/piper_tts.js"&gt;&lt;/script&gt;</pre>
            <p>Это делает файл <code>prepend.php</code> — он автоматически выполняется перед каждым PHP-скриптом и выводит этот тег. Чтобы PHP подгружал <code>prepend.php</code>, при установке модуля в <code>.htaccess</code> добавляется директива:</p>
            <pre style="background:#e9ecef;padding:10px;border-radius:3px;font-size:12px">php_value auto_prepend_file /var/www/html/modules/prepend.php</pre>
            <p><strong>Случай 1: AllowOverride None</strong><br>
            На многих серверах Apache в конфигурации виртуального хоста стоит <code>AllowOverride None</code>. В этом случае Apache <strong>игнорирует</strong> <code>.htaccess</code>, директива <code>php_value</code> не срабатывает, PHP не загружает <code>prepend.php</code>, и тег со скриптом не появляется на страницах.</p>
            <p><strong>Случай 2: Apache использует PHP-FPM (mod_proxy_fcgi)</strong><br>
            Если вместо <code>mod_php</code> Apache использует <code>mod_proxy_fcgi</code> + PHP-FPM, то директива <code>php_value</code> в <code>.htaccess</code> <strong>вызывает 500 Internal Server Error</strong> на всех PHP-страницах, так как модуль <code>mod_php</code> не загружен.</p>
            <p><strong>Признак:</strong> в логе Apache (<code>/var/log/apache2/error.log</code>): <code>Invalid command \'php_value\', perhaps misspelled or defined by a module not included in the server configuration</code>.</p>
            <p><strong>Решение:</strong></p>
            <ol>
                <li>Если Apache использует <code>mod_php</code> — пропишите <code>AllowOverride All</code> для корня сайта в конфиге виртуального хоста и перезагрузите Apache.</li>
                <li>Если Apache использует <strong>PHP-FPM</strong> — удалите строку <code>php_value</code> из <code>.htaccess</code> (при установке Vosk или Piper она могла добавиться). Вместо этого пропишите директиву в <code>php.ini</code> пула FPM (обычно <code>/etc/php/ВЕРСИЯ/fpm/php.ini</code>):<br>
                <code>auto_prepend_file = /var/www/html/modules/prepend.php</code></li>
                <li>Перезапустите PHP-FPM: <code>systemctl restart php8.3-fpm</code> (замените версию PHP на вашу).</li>
                <li>Проверьте: откройте любую страницу MajorDoMo и посмотрите в исходном коде — должна быть строка <code>&lt;script src="/templates/piper_tts/js/piper_tts.js"&gt;&lt;/script&gt;</code>.</li>
            </ol>
            <p><strong>Примечание:</strong> Начиная с версии 1.0.4 модули Vosk и Piper используют общий загрузчик <code>modules/prepend.php</code>, который подключает индивидуальные <code>prepend.php</code> из каждого активного модуля. Поэтому строка в <code>.htaccess</code> или <code>php.ini</code> должна указывать на <code>/var/www/html/modules/prepend.php</code>, а не на <code>modules/piper_tts/prepend.php</code>.</p>
            <hr>
            <p><strong>Случай 3: nginx + Apache (два веб-сервера)</strong><br>
            На некоторых серверах Apache стоит на внутреннем порту (например, 81), а снаружи запросы принимает nginx на порту 80. Nginx может передавать PHP-запросы напрямую в PHP-FPM, минуя Apache, и при этом использовать <strong>другую версию PHP</strong>.</p>
            <p><strong>Признак:</strong> скрипт вставляется на тестовой странице <code>test.php</code> через Apache (порт 81), но отсутствует на страницах MajorDoMo через nginx (порт 80).</p>
            <p><strong>Решение:</strong></p>
            <ol>
                <li>Проверьте, какая версия PHP используется nginx — обычно она указана в <code>/etc/nginx/sites-enabled/default</code> в директиве <code>fastcgi_pass</code>:<br>
                <code>fastcgi_pass unix:/run/php/php8.4-fpm.sock;</code> — значит используется <strong>PHP 8.4</strong>.</li>
                <li>Проверьте и при необходимости добавьте <code>auto_prepend_file</code> в <code>php.ini</code> этой версии:<br>
                <code>grep auto_prepend_file /etc/php/8.4/fpm/php.ini</code></li>
                <li>Если директива пустая — установите:<br>
                <code>auto_prepend_file = /var/www/html/modules/prepend.php</code></li>
                <li>Перезапустите соответствующий PHP-FPM:<br>
                <code>systemctl restart php8.4-fpm</code></li>
            </ol>
            <p><strong>Важно:</strong> Если Apache использует PHP 8.3, а nginx — PHP 8.4, директиву нужно прописать в ОБОИХ <code>php.ini</code>:
            <code>/etc/php/8.3/fpm/php.ini</code> и <code>/etc/php/8.4/fpm/php.ini</code>.</p>',
    'PIPER_TTS_HELP_PREPEND_HOWTO_TITLE' => 'Как проверить, что скрипт вставляется',
    'PIPER_TTS_HELP_PREPEND_HOWTO_BODY' => '<p><strong>prepend.php</strong> вставляет на страницу инлайн-скрипт, а не прямой тег <code>&lt;script src="..."&gt;</code>:</p>
            <pre style="background:#e9ecef;padding:10px;border-radius:3px;font-size:12px">&lt;script&gt;if(window.top===window.self){var s=document.createElement("script");s.src="/templates/piper_tts/js/piper_tts.js?TIMESTAMP";document.body.appendChild(s)}&lt;/script&gt;</pre>
            <p>Поэтому в исходном коде страницы ищите <strong>piper_tts.js</strong>, а не <code>&lt;script src="/templates/piper_tts/js/piper_tts.js"&gt;</code> — такого тега в HTML нет, скрипт грузится динамически через <code>document.createElement</code>.</p>
            <p>Параметр <strong>TIMESTAMP</strong> — это <code>filemtime(prepend.php)</code> — меняется при каждом редактировании файла, форсируя сброс кэша браузера.</p>
            <p>Проверка <code>window.top===window.self</code> предотвращает вставку скрипта во фреймы (админка, встраиваемые панели). На страницах <code>/admin/</code> и <code>/popup/</code> скрипт не вставляется вовсе.</p>',
    'PIPER_TTS_HELP_WS_HIDDEN_TITLE' => 'Фоновая вкладка — WS отключается',
    'PIPER_TTS_HELP_WS_HIDDEN_BODY' => '<p>Когда вкладка браузера уходит в фон (<code>document.hidden</code>), WebSocket-плеер автоматически <strong>закрывает соединение</strong>. При возврате на вкладку (<code>visible</code>) соединение восстанавливается.</p>
            <p>Это сделано, чтобы TTS-уведомления не воспроизводились одновременно на всех открытых вкладках. Если вкладка неактивна, событие <code>PIPER_TTS</code> через WS не придёт, и звук не проиграется. Активная вкладка — единственный получатель.</p>
            <p>Плеер не использует <code>localStorage</code>, <code>flock</code> или <code>claim_job</code> — только событие <code>visibilitychange</code>. Это надёжнее и проще.</p>',
    'PIPER_TTS_STOP_BTN' => 'Остановить',
);

foreach ($dictionary as $k => $v) {
    if (!defined('LANG_' . $k)) {
        define('LANG_' . $k, $v);
    }
}
