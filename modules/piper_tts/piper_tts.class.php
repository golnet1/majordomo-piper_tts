<?php

require_once dirname(__FILE__) . '/lib/dictionary.php';
require_once dirname(__FILE__) . '/lib/pronunciation.php';

class piper_tts extends module
{
    // Состояние установки движка определяется по журналу попытки, а не по
    // маркеру в /tmp: маркер от незапустившегося скрипта навсегда запирал
    // статус «Установка» и прятал кнопку. Значения — как в sanoTTS.
    const INSTALL_START_TIMEOUT = 45;
    const INSTALL_STALE_TIME = 300;
    const INSTALL_MAX_TIME = 1800;
    const INSTALL_DONE_MARK = '[PiperSetup] Done';
    const INSTALL_FAIL_MARK = '[PiperSetup] FAILED';

    // Версия правил предобработки текста (cleanText/preprocessText). Входит в
    // ключ кэша озвучки: при правке правил старые WAV перестают
    // переиспользоваться. Увеличивайте при изменениях preprocessText/cleanText.
    const TEXT_VERSION = '8';

    // Кнопка «Обновить Piper» показывается только когда обновление реально
    // есть или движок не запускается. Проверка версии на PyPI кэшируется
    // надолго, проверка работоспособности — на пару минут.
    const UPDATE_CHECK_TTL = 21600;   // 6 часов
    const UPDATE_RETRY_TTL = 900;     // 15 минут — если PyPI недоступен
    const HEALTH_TTL = 120;           // 2 минуты

    /** Версия схемы таблиц: при расхождении с настройками — dbInstall(). */
    const DB_VERSION = '2';

    function piper_tts()
    {
        $this->name = 'piper_tts';
        $this->title = 'Piper TTS';
        $this->module_category = '<#LANG_SECTION_APPLICATIONS#>';
        $this->checkInstalled();
    }

    function saveParams($data = 0)
    {
        $p = array();
        if (isset($this->id)) {
            $p['id'] = $this->id;
        }
        if (isset($this->view_mode)) {
            $p['view_mode'] = $this->view_mode;
        }
        if (isset($this->edit_mode)) {
            $p['edit_mode'] = $this->edit_mode;
        }
        if (isset($this->tab)) {
            $p['tab'] = $this->tab;
        }
        return parent::saveParams($p);
    }

    function getParams()
    {
        global $id, $mode, $view_mode, $edit_mode, $tab;
        if (isset($id)) {
            $this->id = $id;
        }
        if (isset($mode)) {
            $this->mode = $mode;
        }
        if (isset($view_mode)) {
            $this->view_mode = $view_mode;
        }
        if (isset($edit_mode)) {
            $this->edit_mode = $edit_mode;
        }
        if (isset($tab)) {
            $this->tab = $tab;
        }
    }

    function getConfig()
    {
        parent::getConfig();
        if (!isset($this->config['PIPER_BIN']) || trim($this->config['PIPER_BIN']) === '') {
            $this->config['PIPER_BIN'] = '/usr/local/bin/piper';
        }
        $root = defined('ROOT') ? rtrim(ROOT, '/') : '';
        // Старые установки держат модели в /opt/piper/voices. На чистой
        // системе каталог движка создаётся в cms/piper (доступен www-data).
        $fallbackModelsDir = ($root !== '' && !is_dir('/opt/piper') && is_dir($root . '/cms/piper/voices'))
            ? $root . '/cms/piper/voices'
            : '';
        if (!isset($this->config['MODELS_DIR']) || trim($this->config['MODELS_DIR']) === '') {
            $this->config['MODELS_DIR'] = $fallbackModelsDir !== '' ? $fallbackModelsDir : '/opt/piper/voices';
        } elseif ($this->config['MODELS_DIR'] === '/opt/piper/voices' && $fallbackModelsDir !== '') {
            // Значение по умолчанию могло сохраниться до установки в cms/piper.
            $this->config['MODELS_DIR'] = $fallbackModelsDir;
            if (strpos((string)$this->config['MODEL'], '/opt/piper/voices/') === 0) {
                $this->config['MODEL'] = $fallbackModelsDir . substr($this->config['MODEL'], strlen('/opt/piper/voices'));
            }
        }
        // Пустая строка возможна: save в update_settings берёт значение через
        // gr(), а у gr() второй аргумент — это тип, не значение по умолчанию,
        // поэтому POST без поля model (голосовой список не загрузился) пишет ''.
        if (!isset($this->config['MODEL']) || trim((string)$this->config['MODEL']) === '') {
            $this->config['MODEL'] = $this->isRemoteMode()
                ? 'ru_RU-irina-medium'
                : $this->config['MODELS_DIR'] . '/ru_RU-irina-medium/ru_RU-irina-medium.onnx';
        }
        // MODEL хранится в форме, удобной текущему режиму: удалённому серверу —
        // имя голоса (он берёт его из списка /voices), локальному Piper — путь
        // к .onnx (голое имя он трактует как относительный путь в своём
        // рабочем каталоге и падает с PermissionError). Форма зависит от
        // PIPER_BIN, а режим может смениться, поэтому приводим её здесь, при
        // каждом чтении: иначе после переключения синтез падает до тех пор,
        // пока пользователь снова не откроет страницу настроек.
        if ($this->isRemoteMode()) {
            if (strpos($this->config['MODEL'], '/') !== false) {
                $this->config['MODEL'] = basename($this->config['MODEL'], '.onnx');
            }
        } else {
            $this->config['MODEL'] = $this->resolveModelPath($this->config['MODEL']);
        }
        if (!isset($this->config['LENGTH_SCALE'])) {
            $this->config['LENGTH_SCALE'] = '0.95';
        }
        if (!isset($this->config['SENTENCE_SILENCE'])) {
            $this->config['SENTENCE_SILENCE'] = '0.15';
        }
        if (!isset($this->config['PAUSE_COMMA'])) {
            $this->config['PAUSE_COMMA'] = '0.10';
        }
        if (!isset($this->config['PAUSE_COLON'])) {
            $this->config['PAUSE_COLON'] = '0.16';
        }
        if (!isset($this->config['PAUSE_DASH'])) {
            $this->config['PAUSE_DASH'] = '0.22';
        }
        if (!isset($this->config['PAUSE_ELLIPSIS'])) {
            $this->config['PAUSE_ELLIPSIS'] = '0.35';
        }
        if (!isset($this->config['LEAD_SILENCE'])) {
            $this->config['LEAD_SILENCE'] = '1.0';
        }
        if (!isset($this->config['USE_CACHE'])) {
            $this->config['USE_CACHE'] = '1';
        }
        $root = defined('ROOT') ? rtrim(ROOT, '/') : '';
        $defaultCacheDir = $root !== '' ? $root . '/cms/cached/voice' : '/var/www/html/cms/cached/voice';
        if (!isset($this->config['CACHE_DIR']) || trim((string)$this->config['CACHE_DIR']) === '') {
            $this->config['CACHE_DIR'] = $defaultCacheDir;
        } elseif ($this->config['CACHE_DIR'] === '/var/www/html/cms/cached/voice' && $root !== '' && $root !== '/var/www/html') {
            // Старое значение по умолчанию было зашито под /var/www/html и на
            // другом ROOT давало ссылку /cms/cached/voice вне каталога сайта.
            $this->config['CACHE_DIR'] = $defaultCacheDir;
        }
        if (!isset($this->config['CACHE_CLEANUP'])) {
            $this->config['CACHE_CLEANUP'] = '0';
        }
        if (!isset($this->config['WS_PORT']) || !preg_match('/^\d+$/', (string)$this->config['WS_PORT'])) {
            $this->config['WS_PORT'] = defined('WEBSOCKETS_PORT') ? (string)WEBSOCKETS_PORT : '8001';
        }
    }

    /**
     * Порт, на котором реально слушает WebSocket-сервер ядра.
     * Источник истины — константа WEBSOCKETS_PORT: сервер занимает именно её,
     * и postToWebSocket() ходит на неё же. Настройка WS_PORT модуля является
     * лишь запасным вариантом на случай, если константа не определена.
     */
    private function getWsPort()
    {
        if (defined('WEBSOCKETS_PORT')) {
            return (int)WEBSOCKETS_PORT;
        }
        $port = (int)$this->config['WS_PORT'];
        return $port > 0 ? $port : 8001;
    }

    private function isWsAlive()
    {
        $errno = 0;
        $errstr = '';
        $fp = @fsockopen('127.0.0.1', $this->getWsPort(), $errno, $errstr, 0.5);
        if ($fp === false) {
            return false;
        }
        fclose($fp);
        return true;
    }

    private function getArch()
    {
        static $arch = null;
        if ($arch === null) {
            $arch = trim((string)shell_exec('uname -m'));
        }
        return $arch;
    }

    private function isArch64()
    {
        return in_array($this->getArch(), array('x86_64', 'amd64', 'aarch64'));
    }

    /** Локализованная строка по ключу LANG_<KEY> с запасным вариантом для CLI/событий. */
    private function t($key, $fallback = '')
    {
        $name = 'LANG_' . $key;
        if (defined($name)) return constant($name);
        return $fallback !== '' ? $fallback : $key;
    }

    private function log($msg)
    {
        if (function_exists('DebMes')) DebMes('piper_tts: ' . $msg, 'piper_tts');
    }

    /** Доступна ли функция (не отключена в disable_functions). */
    private function functionEnabled($name)
    {
        if (!function_exists($name)) return false;
        $disabled = array_map('trim', explode(',', (string)ini_get('disable_functions')));
        return !in_array($name, $disabled, true);
    }

    /** Часть пути к консольному PHP: под mod_php PHP_BINARY — это Apache, не php. */
    private function phpCli()
    {
        if (PHP_SAPI === 'cli' && defined('PHP_BINARY') && PHP_BINARY !== '') {
            return PHP_BINARY;
        }
        $candidates = array(
            '/usr/bin/php', '/usr/local/bin/php',
            '/usr/bin/php8.4', '/usr/bin/php8.3', '/usr/bin/php8.2',
            '/usr/bin/php8.1', '/usr/bin/php8.0', '/usr/bin/php7.4',
        );
        foreach ($candidates as $p) {
            if (is_file($p)) return $p;
        }
        $p = trim((string)@shell_exec('command -v php 2>/dev/null'));
        return $p !== '' ? $p : null;
    }

    private function haveTool($name)
    {
        return trim((string)@shell_exec('command -v ' . escapeshellarg($name) . ' 2>/dev/null')) !== '';
    }

    /** Файл с состоянием последней попытки установки. */
    private static function installStateFile()
    {
        return sys_get_temp_dir() . '/piper_tts-install.json';
    }

    /** Команда ручной установки — показывается, если фоновая не стартовала. */
    private function manualInstallCommand()
    {
        $script = dirname(__FILE__) . '/bin/install.php';
        $php = $this->phpCli();
        if ($php === null) $php = 'php';
        $user = function_exists('posix_geteuid') && function_exists('posix_getpwuid') && ($pw = @posix_getpwuid(posix_geteuid()))
            ? $pw['name'] : 'www-data';
        $args = ' --base=' . escapeshellarg($this->engineBaseDir());
        $modelsDir = isset($this->config['MODELS_DIR']) ? trim((string)$this->config['MODELS_DIR']) : '';
        if ($modelsDir !== '') $args .= ' --models-dir=' . escapeshellarg($modelsDir);
        if (function_exists('posix_geteuid') && posix_geteuid() !== 0 && $this->haveTool('sudo')) {
            return 'sudo -u ' . $user . ' ' . $php . ' ' . $script . $args;
        }
        return $php . ' ' . $script . $args;
    }

    /**
     * Состояние последней попытки установки: none|installing|done|failed
     * плюс текст журнала. Считается по журналу попытки.
     */
    private function installAttempt()
    {
        $info = @json_decode((string)@file_get_contents(self::installStateFile()), true);
        if (!is_array($info) || empty($info['run']) || empty($info['t'])) return array('none', '');
        $run = (string)$info['run'];
        $age = time() - (int)$info['t'];
        $logFile = $run . '/install.log';
        $log = (string)@file_get_contents($logFile);
        $launch = trim((string)@file_get_contents($run . '/launch.log'));

        if (strpos($log, self::INSTALL_DONE_MARK) !== false) return array('done', $log);
        if (strpos($log, self::INSTALL_FAIL_MARK) !== false) return array('failed', $log);

        $manual = "\n\n" . $this->t('PIPER_TTS_MANUAL_RUN', 'Запустите установку в консоли сервера:') .
            "\n\n    " . $this->manualInstallCommand() . "\n";
        if (trim($log) === '') {
            if ($age < self::INSTALL_START_TIMEOUT && $launch === '') return array('installing', '');
            $text = $launch !== ''
                ? $this->t('PIPER_TTS_INSTALL_NOT_STARTED', 'Установщик не стартовал:') . "\n" . $launch
                : $this->t('PIPER_TTS_INSTALL_NOT_STARTED_EMPTY', 'Установщик не стартовал и ничего не вывел.');
            return array('failed', $text . $manual);
        }
        $idle = time() - (int)@filemtime($logFile);
        if ($idle > self::INSTALL_STALE_TIME || $age > self::INSTALL_MAX_TIME) {
            return array('failed', rtrim($log) . "\n\n" .
                $this->t('PIPER_TTS_INSTALL_INTERRUPTED', '[прервано: установщик остановился без завершения — вероятно, его прервал веб-сервер по тайм-ауту]') .
                ($launch !== '' ? "\n" . $launch : '') . $manual);
        }
        return array('installing', $log);
    }

    /** Бинарник движка по умолчанию внутри каталога проекта (веб-установка). */
    private function engineFallbackBin()
    {
        $root = defined('ROOT') ? rtrim(ROOT, '/') : '';
        return $root !== '' ? $root . '/cms/piper/venv/bin/piper' : '';
    }

    /**
     * Каталог движка для автоматической установки. Старые установки живут в
     * /opt/piper; на чистой системе, где /opt недоступен www-data, движок
     * ставится в cms/piper внутри корня MajorDoMo.
     */
    private function engineBaseDir()
    {
        $configured = trim((string)$this->config['PIPER_BIN']);
        if ($configured !== '' && preg_match('#^(.*?)/venv/bin/piper$#', $configured, $m) && is_dir($m[1])) {
            return rtrim($m[1], '/');
        }
        if (is_dir('/opt/piper')) return '/opt/piper';
        $root = defined('ROOT') ? rtrim(ROOT, '/') : '';
        if ($root !== '' && is_dir($root . '/cms') && is_writable($root . '/cms')) {
            return $root . '/cms/piper';
        }
        return '/opt/piper';
    }

    /** Путь к исполняемому файлу piper: настройка, затем /usr/local/bin и cms/piper. */
    private function piperBinary()
    {
        $configured = trim((string)$this->config['PIPER_BIN']);
        if ($configured !== '' && !$this->isRemoteMode() && is_file($configured)) {
            return $configured;
        }
        $candidates = array('/usr/local/bin/piper');
        $fallback = $this->engineFallbackBin();
        if ($fallback !== '') $candidates[] = $fallback;
        foreach ($candidates as $candidate) {
            if (is_file($candidate)) return $candidate;
        }
        $found = trim((string)@shell_exec('command -v piper 2>/dev/null'));
        if ($found !== '') return $found;
        if ($configured !== '' && !$this->isRemoteMode()) return $configured;
        return '/usr/local/bin/piper';
    }

    /**
     * Версия установленного пакета piper-tts.
     *
     * Читается из метаданных venv (быстро, без запуска python) — каталог
     * .../lib/pythonX.Y/site-packages/piper_tts-<версия>.dist-info.
     * Если разобрать не удалось, спрашиваем сам venv. Пустая строка —
     * версию определить не получилось.
     */
    private function piperInstalledVersion()
    {
        static $cached = null;
        if ($cached !== null) return $cached;
        $cached = '';
        $bin = $this->piperBinary();
        if (!is_file($bin)) return $cached;

        $real = (string)@readlink($bin);
        if ($real === '' || $real[0] !== '/' || !is_file($real)) {
            // Относительная или вложенная ссылка — резолвим через систему.
            $real = trim((string)@shell_exec('readlink -f ' . escapeshellarg($bin) . ' 2>/dev/null'));
        }
        if ($real === '') $real = $bin;
        $venv = dirname(dirname($real));

        $dirs = @glob($venv . '/lib/python*/site-packages/piper_tts-*.dist-info', GLOB_ONLYDIR);
        if (is_array($dirs) && count($dirs)) {
            if (preg_match('/piper_tts-(.+?)\.dist-info$/', basename($dirs[0]), $m)) {
                $cached = $m[1];
                return $cached;
            }
        }
        $py = $venv . '/bin/python';
        if (is_file($py)) {
            $v = trim((string)@shell_exec(escapeshellarg($py) . ' -c ' .
                escapeshellarg('import importlib.metadata as m; print(m.version("piper-tts"))') . ' 2>/dev/null'));
            if (preg_match('/^\d+(\.\d+)+/', $v)) $cached = $v;
        }
        return $cached;
    }

    /**
     * Последняя версия piper-tts в PyPI. Результат кэшируется в /tmp,
     * чтобы не дёргать PyPI на каждой отрисовке страницы. Пустая строка —
     * узнать не удалось (тогда обновление не навязываем).
     */
    private function piperLatestVersion()
    {
        $file = sys_get_temp_dir() . '/piper_tts-update.json';
        $data = @json_decode((string)@file_get_contents($file), true);
        if (is_array($data) && isset($data['t'])) {
            $ttl = !empty($data['latest']) ? self::UPDATE_CHECK_TTL : self::UPDATE_RETRY_TTL;
            if ((time() - (int)$data['t']) < $ttl) {
                return isset($data['latest']) ? (string)$data['latest'] : '';
            }
        }

        $latest = '';
        if (function_exists('curl_init')) {
            $ch = curl_init('https://pypi.org/pypi/piper-tts/json');
            curl_setopt_array($ch, array(
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 8,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_USERAGENT => 'MajorDoMo-piper_tts',
            ));
            $body = curl_exec($ch);
            curl_close($ch);
            if (is_string($body) && $body !== '') {
                $json = @json_decode($body, true);
                if (isset($json['info']['version'])) $latest = (string)$json['info']['version'];
            }
        }
        @file_put_contents($file, json_encode(array('t' => time(), 'latest' => $latest)));
        return $latest;
    }

    /**
     * Работоспособность движка: файл piper есть, исполняется и запускается.
     * Результат кэшируется на HEALTH_TTL секунд.
     */
    private function piperHealth()
    {
        static $cached = null;
        if ($cached !== null) return $cached;

        $file = sys_get_temp_dir() . '/piper_tts-health.json';
        $data = @json_decode((string)@file_get_contents($file), true);
        if (is_array($data) && isset($data['t']) && (time() - (int)$data['t']) < self::HEALTH_TTL) {
            $cached = array('ok' => !empty($data['ok']), 'reason' => isset($data['reason']) ? (string)$data['reason'] : '');
            return $cached;
        }

        $bin = $this->piperBinary();
        $res = array('ok' => false, 'reason' => '');
        if (!is_file($bin)) {
            $res['reason'] = $this->t('PIPER_TTS_HEALTH_NO_BIN', 'не найден исполняемый файл piper');
        } elseif (!is_executable($bin)) {
            $res['reason'] = $this->t('PIPER_TTS_HEALTH_NOT_EXEC', 'файл piper не исполняется');
        } elseif (!$this->functionEnabled('shell_exec')) {
            // Проверить запуск невозможно — не считаем движок сломанным.
            $res['ok'] = true;
        } else {
            $out = (string)@shell_exec(escapeshellarg($bin) . ' --help 2>&1');
            if (stripos($out, 'usage: piper') === false) {
                $res['reason'] = $this->t('PIPER_TTS_HEALTH_FAIL', 'движок Piper не запускается');
            } else {
                $res['ok'] = true;
            }
        }
        $cached = $res;
        @file_put_contents($file, json_encode(array(
            't' => time(),
            'ok' => $res['ok'] ? 1 : 0,
            'reason' => $res['reason'],
        )));
        return $cached;
    }

    /**
     * Сводное состояние движка: установленная/доступная версия, признак
     * обновления и работоспособность. Только для локального режима.
     */
    private function piperEngineState()
    {
        $installed = $this->piperInstalledVersion();
        $latest = $this->piperLatestVersion();
        $health = $this->piperHealth();
        return array(
            'installed' => $installed,
            'latest' => $latest,
            'update' => ($installed !== '' && $latest !== '' && version_compare($latest, $installed, '>')),
            'healthy' => $health['ok'],
            'health_reason' => $health['reason'],
        );
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    private function fatal($message)
    {
        while (ob_get_level()) ob_end_clean();
        header('Content-Type: text/html; charset=utf-8');
        echo '<html><body style="font-family:sans-serif;padding:40px">';
        echo '<p style="color:red">' . $this->e($message) . '</p>';
        echo '<script>setTimeout(function(){window.location.href="' . $this->e('?action=piper_tts') . '"},1500);</script>';
        echo '</body></html>';
        exit;
    }

    /**
     * Белый список голоса и качества.
     *
     * Значения приходят из GET и подставляются в пути, которые уходят в mkdir/chown/rm,
     * поэтому произвольная строка недопустима: escapeshellarg защищает только от
     * инъекции в команду, но не от выхода за пределы MODELS_DIR через "..".
     */
    private function sanitizeVoice($voice)
    {
        $allowed = array('irina', 'denis', 'dmitri', 'ruslan', 'natasha', 'luka');
        return in_array($voice, $allowed, true) ? $voice : null;
    }

    private function sanitizeQuality($quality)
    {
        $allowed = array('x_low', 'low', 'medium', 'high', 'x_high');
        return in_array($quality, $allowed, true) ? $quality : null;
    }

    /**
     * Каталог модели внутри MODELS_DIR — вторая линия защиты после белого списка.
     */
    private function resolveModelDir($voice, $quality)
    {
        $base = realpath($this->config['MODELS_DIR']);
        if ($base === false) {
            return null;
        }
        $modelDir = $base . '/ru_RU-' . $voice . '-' . $quality;
        $real = realpath($modelDir);
        if ($real === false) {
            // Каталога ещё нет — проверяем нормализованный путь префиксом.
            if (strpos($modelDir, $base . '/') !== 0) {
                return null;
            }
            return $modelDir;
        }
        return (strpos($real, $base . '/') === 0) ? $real : null;
    }

    function run()
    {
        $out = array();
        if ($this->action == 'admin') {
            $this->admin($out);
        } else {
            $this->usual($out);
        }
        if (isset($this->owner->action)) {
            $out['PARENT_ACTION'] = $this->owner->action;
        }
        if (isset($this->owner->name)) {
            $out['PARENT_NAME'] = $this->owner->name;
        }
        $out['VIEW_MODE'] = $this->view_mode;
        $out['EDIT_MODE'] = $this->edit_mode;
        $out['MODE'] = $this->mode;
        $out['ACTION'] = $this->action;
        $this->data = $out;
        $p = new parser(DIR_TEMPLATES . $this->name . '/' . $this->name . '.html', $this->data, $this);
        $this->result = $p->result;
    }

    /**
     * Голое имя голоса («ru_RU-denis-medium») превращается в путь к файлу модели
     * внутри MODELS_DIR. Всё, что уже содержит «/», возвращается как есть.
     */
    private function resolveModelPath($model)
    {
        $model = trim((string)$model);
        if ($model === '' || strpos($model, '/') !== false) {
            return $model;
        }
        $dir = trim((string)$this->config['MODELS_DIR']);
        if ($dir === '') {
            $dir = '/opt/piper/voices';
        }
        $name = basename($model, '.onnx');
        $candidates = array(
            $dir . '/' . $name . '/' . $name . '.onnx',
            $dir . '/' . $name . '.onnx',
        );
        foreach ($candidates as $candidate) {
            if (is_file($candidate)) return $candidate;
        }
        $found = glob($dir . '/*/' . $name . '.onnx');
        if (is_array($found) && isset($found[0])) {
            return $found[0];
        }
        $found = glob($dir . '/' . $name . '*.onnx');
        if (is_array($found) && isset($found[0])) {
            return $found[0];
        }
        return $model;
    }

    private function isRemoteMode()
    {
        $val = trim($this->config['PIPER_BIN']);
        if ($val === '') return false;
        if ($val[0] === '/' || $val[0] === '.' || strpos($val, '\\') !== false) return false;
        if (!preg_match('/[.:\d]/', $val)) return false;
        return true;
    }

    private function getRemoteAddr()
    {
        $addr = $this->config['PIPER_BIN'];
        if (strpos($addr, ':') === false) {
            $addr .= ':5000';
        }
        return $addr;
    }

    private function fetchRemoteVoices()
    {
        $addr = $this->getRemoteAddr();
        $url = "http://$addr/voices";
        $json = @file_get_contents($url);
        if (!$json) return array();
        $data = json_decode($json, true);
        if (!$data) return array();
        $models = array();
        $current = $this->config['MODEL'];
        foreach ($data as $name => $info) {
            $models[] = array(
                'VALUE' => $this->e($name),
                'TITLE' => $this->e($name),
                'SELECTED' => $name === $current ? 'selected' : '',
            );
        }
        return $models;
    }

    private function scanModels($dir)
    {
        $models = array();
        if (!is_dir($dir)) return $models;
        $files = glob($dir . '/*/*.onnx');
        if (!$files) $files = glob($dir . '/*.onnx');
        sort($files);
        $current = $this->config['MODEL'];
        foreach ($files as $f) {
            $name = basename(dirname($f)) . '/' . basename($f);
            $models[] = array(
                'VALUE' => $this->e($f),
                'TITLE' => $this->e($name),
                'SELECTED' => $f === $current ? 'selected' : '',
            );
        }
        return $models;
    }

    private function getAvailableModels()
    {
        $dir = $this->config['MODELS_DIR'];
        $available = array();

        $voices = array(
            'irina'  => array('quality' => 'medium', 'repo' => 'rhasspy'),
            'denis'  => array('quality' => 'medium', 'repo' => 'rhasspy'),
            'dmitri' => array('quality' => 'medium', 'repo' => 'rhasspy'),
            'ruslan' => array('quality' => 'medium', 'repo' => 'rhasspy'),
            'natasha'=> array('quality' => 'medium', 'repo' => 'rhasspy'),
            'luka'   => array('quality' => 'medium', 'repo' => 'luka'),
        );

        foreach ($voices as $voice => $info) {
            $quality = $info['quality'];
            $modelDir = $dir . '/ru_RU-' . $voice . '-' . $quality;
            $modelFile = $modelDir . '/ru_RU-' . $voice . '-' . $quality . '.onnx';
            $configFile = $modelDir . '/ru_RU-' . $voice . '-' . $quality . '.onnx.json';
            $installed = file_exists($modelFile) && file_exists($configFile);
            $available[] = array(
                'VOICE' => $voice,
                'QUALITY' => $quality,
                'DIR' => $modelDir,
                'INSTALLED' => $installed ? '1' : '0',
            );
        }
        return $available;
    }

    private function getModelBaseUrl($voice, $quality)
    {
        if ($voice === 'luka') {
            return 'https://huggingface.co/superkeka/piper-tts-luka/resolve/main/ru/ru_RU/luka/' . $quality;
        }
        return 'https://huggingface.co/rhasspy/piper-voices/resolve/main/ru/ru_RU/' . $voice . '/' . $quality;
    }

    function admin(&$out)
    {
        if (function_exists('DebMes')) DebMes("piper_tts: admin() called, action=" . $this->action . ", view_mode=" . $this->view_mode . ", GET_cmd=" . gr('cmd') . ", GET_voice=" . gr('voice'), 'piper_tts');
        $this->getConfig();

        if (gr('cmd') == 'check_piper_status') {
            while (ob_get_level()) ob_end_clean();
            header('Content-Type: application/json');
            $arch64 = $this->isArch64();
            if ($this->isRemoteMode()) {
                $addr = $this->getRemoteAddr();
                $ch = curl_init("http://$addr/voices");
                curl_setopt_array($ch, array(
                    CURLOPT_TIMEOUT => 3,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => false,
                ));
                curl_exec($ch);
                $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                $connect = ($http >= 200 && $http < 300) ? 'connected' : 'not_connected';
            } else {
                $connect = is_file($this->piperBinary()) ? 'connected' : 'not_connected';
            }
            list($attempt, ) = $this->installAttempt();
            if ($attempt == 'installing') {
                $install = 'installing';
            } elseif (is_file($this->piperBinary())) {
                $install = 'installed';
            } elseif ($attempt == 'failed') {
                $install = 'failed';
            } else {
                $install = 'not_installed';
            }
            // Кнопка «Обновить Piper» появляется только если вышла новая версия
            // движка или локальный Piper перестал запускаться.
            $update = false;
            $healthy = true;
            if ($install == 'installed' && !$this->isRemoteMode()) {
                $state = $this->piperEngineState();
                $update = $state['update'];
                $healthy = $state['healthy'];
            }
            // Синтез и канал доставки — разные вещи: доступность Piper ничего
            // не говорит о том, дойдёт ли WAV до вкладки браузера.
            echo json_encode(array(
                'connect' => $connect,
                'install' => $install,
                'update' => $update,
                'healthy' => $healthy,
                'arch64' => $arch64,
                'ws' => $this->isWsAlive() ? 'connected' : 'not_connected',
                'ws_port' => $this->getWsPort(),
            ));
            exit;
        }

        if (gr('cmd') == 'install_log') {
            // Текст журнала текущей/последней попытки установки — его читает
            // окно установки, пока идёт фоновая сборка движка.
            while (ob_get_level()) ob_end_clean();
            header('Content-Type: text/plain; charset=utf-8');
            list($attempt, $text) = $this->installAttempt();
            echo $attempt == 'none' ? '' : $text;
            exit;
        }

        if (gr('cmd') == 'install_piper') {
            $this->log('install_piper called');
            $run = $this->runPiperInstall();
            if ($run === null) {
                // Установщик стартовал в фоне — окно прочитает журнал оттуда.
                while (ob_get_level()) ob_end_clean();
                header('Content-Type: application/json');
                echo json_encode(array('ok' => true, 'inline' => false));
                exit;
            }
            // Фон не поднялся — ставим прямо в этом запросе. Ответ отдаём
            // сразу, чтобы браузер не ждал: прогресс окно читает из журнала.
            ignore_user_abort(true);
            @set_time_limit(0);
            if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
            @ini_set('zlib.output_compression', '0');
            while (ob_get_level()) ob_end_clean();
            $early = in_array(PHP_SAPI, array('apache2handler', 'fpm-fcgi', 'litespeed'), true);
            if ($early) {
                $body = json_encode(array('ok' => true, 'inline' => true));
                header('Content-Type: application/json');
                header('Connection: close');
                header('Content-Length: ' . strlen($body));
                echo $body;
                flush();
                if (function_exists('fastcgi_finish_request')) fastcgi_finish_request();
                elseif (function_exists('litespeed_finish_request')) litespeed_finish_request();
            } else {
                header('Content-Type: text/plain; charset=utf-8');
                header('X-Accel-Buffering: no');
                echo "[PiperSetup] installing (" . PHP_SAPI . ")\n";
                flush();
            }
            $this->runInstallInline($run);
            exit;
        }

        if (gr('cmd') == 'install_model') {
            if (function_exists('DebMes')) DebMes("piper_tts: install_model START", 'piper_tts');
            // Вкладка «Модели» скрыта в удалённом режиме, но команда оставалась
            // доступна напрямую из адресной строки.
            if ($this->isRemoteMode()) {
                $this->fatal(LANG_PIPER_TTS_REMOTE_MODE_ERROR);
            }
            $voice = $this->sanitizeVoice(gr('voice'));
            $quality = $this->sanitizeQuality(gr('quality'));
            if ($voice === null || $quality === null) {
                $this->fatal(LANG_PIPER_TTS_INVALID_MODEL);
            }
            $modelDir = $this->resolveModelDir($voice, $quality);
            if ($modelDir === null) {
                $this->fatal(LANG_PIPER_TTS_INVALID_MODEL);
            }
            $parentDir = dirname($modelDir);
            if (!is_dir($parentDir) && !@mkdir($parentDir, 0755, true) && !is_dir($parentDir)) {
                $this->fatal(LANG_PIPER_TTS_MODELS_DIR_NOT_WRITABLE);
            }
            if (!is_writable($parentDir)) {
                $this->fatal(LANG_PIPER_TTS_MODELS_DIR_NOT_WRITABLE);
            }
            if (!is_dir($modelDir) && !@mkdir($modelDir, 0755, true) && !is_dir($modelDir)) {
                $this->fatal(LANG_PIPER_TTS_MODELS_DIR_NOT_WRITABLE);
            }
            $baseUrl = $this->getModelBaseUrl($voice, $quality);
            $files = array(
                'ru_RU-' . $voice . '-' . $quality . '.onnx',
                'ru_RU-' . $voice . '-' . $quality . '.onnx.json',
            );
            set_time_limit(0);
            while (ob_get_level()) ob_end_clean();
            header('Content-Type: text/html; charset=utf-8');
            echo '<html><body style="font-family:sans-serif;padding:40px;text-align:center">';
            echo '<h2>' . sprintf(LANG_PIPER_TTS_DOWNLOADING_MODEL, htmlspecialchars($voice), htmlspecialchars($quality)) . '</h2>';
            echo '<div style="width:100%;background:#e9ecef;border-radius:4px;overflow:hidden;height:30px;margin:20px 0">';
            echo '<div id="b" style="width:0%;height:30px;background:#007bff;color:#fff;line-height:30px;font-size:14px">0%</div></div>';
            echo '<p id="s">' . LANG_PIPER_TTS_STARTING . '</p>';
            flush();

            $fileSizes = array_fill(0, count($files), 0);
            foreach ($files as $i => $f) {
                $ch = curl_init($baseUrl . '/' . $f);
                curl_setopt_array($ch, array(
                    CURLOPT_NOBODY => true,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_TIMEOUT => 10,
                    CURLOPT_HEADERFUNCTION => function($curl, $header) use (&$fileSizes, $i) {
                        if (stripos($header, 'content-length:') === 0) {
                            $fileSizes[$i] = (int)trim(substr($header, 15));
                        }
                        return strlen($header);
                    },
                ));
                curl_exec($ch);
                curl_close($ch);
            }
            $totalBytes = array_sum($fileSizes);
            if ($totalBytes <= 0) $totalBytes = 1;

            $ok = true;
            $cumBytes = 0;
            $lastPct = -1;
            for ($i = 0; $i < count($files); $i++) {
                $url = $baseUrl . '/' . $files[$i];
                $dest = $modelDir . '/' . $files[$i];
                $fp = @fopen($dest, 'w');
                if (!$fp) { $ok = false; break; }
                $ch = curl_init($url);
                curl_setopt_array($ch, array(
                    CURLOPT_FILE => $fp,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_TIMEOUT => 300,
                    CURLOPT_NOPROGRESS => false,
                    CURLOPT_PROGRESSFUNCTION => function($r, $dlSize, $dlNow, $ulSize, $ulNow) use ($totalBytes, $fileSizes, $i, &$cumBytes, &$lastPct) {
                        $fileBytes = $fileSizes[$i] > 0 ? $fileSizes[$i] : $dlSize;
                        $done = $cumBytes + ($fileBytes > 0 && $dlNow <= $fileBytes ? $dlNow : 0);
                        $overall = $totalBytes > 0 ? round($done / $totalBytes * 100) : 0;
                        if ($overall != $lastPct) {
                            $lastPct = $overall;
                            $msg = sprintf(LANG_PIPER_TTS_FILE_PROGRESS, $i+1, count($fileSizes), $overall);
                            echo '<script>document.getElementById("b").style.width="' . $overall . '%";document.getElementById("b").textContent="' . $overall . '%";document.getElementById("s").textContent="' . $msg . '";</script>';
                            flush();
                        }
                    },
                ));
                $res = curl_exec($ch);
                $err = curl_error($ch);
                curl_close($ch);
                fclose($fp);
                if ($res === false || !file_exists($dest) || filesize($dest) == 0) {
                    if (function_exists('DebMes')) DebMes("piper_tts: curl failed: $err", 'piper_tts');
                    $ok = false; break;
                }
                $cumBytes += filesize($dest);
            }
            if (!$ok) {
                exec('rm -rf ' . escapeshellarg($modelDir));
                echo '<p style="color:red">' . LANG_PIPER_TTS_DOWNLOAD_ERROR . '</p>';
                if (function_exists('DebMes')) DebMes("piper_tts: install FAILED", 'piper_tts');
            } else {
                echo '<p style="color:green;font-weight:bold">' . LANG_PIPER_TTS_DONE . '</p>';
                if (function_exists('DebMes')) DebMes("piper_tts: install OK", 'piper_tts');
            }
            echo '<script>setTimeout(function(){window.location.href="' . htmlspecialchars('?action=piper_tts') . '"},1000);</script>';
            echo '</body></html>';
            exit;
        }

        if (gr('cmd') == 'delete_model') {
            if (function_exists('DebMes')) DebMes("piper_tts: delete_model START", 'piper_tts');
            if ($this->isRemoteMode()) {
                $this->fatal(LANG_PIPER_TTS_REMOTE_MODE_ERROR);
            }
            $voice = $this->sanitizeVoice(gr('voice'));
            $quality = $this->sanitizeQuality(gr('quality'));
            if ($voice === null || $quality === null) {
                $this->fatal(LANG_PIPER_TTS_INVALID_MODEL);
            }
            $modelDir = $this->resolveModelDir($voice, $quality);
            if ($modelDir === null) {
                $this->fatal(LANG_PIPER_TTS_INVALID_MODEL);
            }
            if (function_exists('DebMes')) DebMes("piper_tts: deleting $modelDir", 'piper_tts');
            if (is_dir($modelDir)) {
                exec('rm -rf ' . escapeshellarg($modelDir) . ' 2>&1', $rmOut, $rmRet);
                if ($rmRet !== 0) {
                    if (function_exists('DebMes')) DebMes("piper_tts: rm failed ($rmRet): " . implode("\n", $rmOut), 'piper_tts');
                } else {
                    if (function_exists('DebMes')) DebMes("piper_tts: deleted $modelDir", 'piper_tts');
                }
            }
            if ($this->config['MODEL'] === $modelDir . '/ru_RU-' . $voice . '-' . $quality . '.onnx') {
                $this->config['MODEL'] = $this->config['MODELS_DIR'] . '/ru_RU-irina-medium/ru_RU-irina-medium.onnx';
                $this->saveConfig();
                if (function_exists('DebMes')) DebMes("piper_tts: reset active model to irina", 'piper_tts');
            }
            if (function_exists('DebMes')) DebMes("piper_tts: redirect after delete", 'piper_tts');
            $this->redirect('?action=piper_tts');
            exit;
        }

        // --- Словарь произношения (вкладка «Словарь», только из админки) ---
        $cmd = gr('cmd');
        if ($this->action == 'admin' && in_array($cmd, array('rules_list', 'rule_save', 'rule_delete', 'rule_toggle', 'rule_move'), true)) {
            while (ob_get_level()) ob_end_clean();
            header('Content-Type: application/json; charset=utf-8');
            header('Cache-Control: no-cache');
            echo json_encode($this->rulesCommand($cmd), JSON_UNESCAPED_UNICODE);
            exit;
        }

        if ($this->action == 'admin' && $cmd == 'dict_export') {
            while (ob_get_level()) ob_end_clean();
            $body = PiperDictionary::export($this->loadDictRules());
            header('Content-Type: text/plain; charset=utf-8');
            header('Content-Disposition: attachment; filename="piper_dict_' . date('Ymd') . '.txt"');
            header('Content-Length: ' . strlen($body));
            echo $body;
            exit;
        }

        // ▶ в словаре: синтез фразы выбранным голосом (с учётом правил).
        if ($this->action == 'admin' && $cmd == 'test_say') {
            while (ob_get_level()) ob_end_clean();
            header('Content-Type: application/json; charset=utf-8');
            $text = $this->grB64('t64');
            if (trim($text) === '') {
                echo json_encode(array('ok' => false, 'error' => $this->t('PIPER_TTS_ERR_EMPTY_TEXT', 'пустой текст')));
                exit;
            }
            $this->applyTestOverrides();
            $dir = rtrim($this->config['CACHE_DIR'], '/');
            if (!is_dir($dir)) @mkdir($dir, 0777, true);
            // Имя зависит от фразы, правил и параметров синтеза: повторное
            // прослушивание переиспользует файл, а смена словаря/голоса даёт новый.
            $key = md5(implode('|', array(
                $text,
                PiperDictionary::stamp($this->activeDictRules()),
                $this->config['MODEL'],
                $this->config['LENGTH_SCALE'],
                $this->config['SENTENCE_SILENCE'],
                implode(',', $this->getSpeechPauses()),
                $this->getLeadSilence(),
                self::TEXT_VERSION,
            )));
            $path = $dir . '/piper_dict_' . $key . '.wav';
            if (!is_file($path) || filesize($path) == 0) {
                $this->synthesizeToFile($text, $path);
            }
            if (!is_file($path) || filesize($path) == 0) {
                echo json_encode(array('ok' => false, 'error' => $this->t('PIPER_TTS_ERR_SYNTHESIS_FAILED', 'синтез не удался')));
                exit;
            }
            // Отдаём корнево-относительный путь: BASE_URL на сервере может быть
            // настроен на 127.0.0.1, и тогда браузер пользователя его не откроет.
            $url = str_replace(rtrim(ROOT, '/'), '', $path);
            if ($url === '' || $url[0] !== '/') $url = '/' . ltrim($url, '/');
            echo json_encode(array('ok' => true, 'audio' => $url));
            exit;
        }

        // «Разбор» в словаре: какие свои правила сработали и как фраза будет прочитана.
        if ($this->action == 'admin' && $cmd == 'test_explain') {
            while (ob_get_level()) ob_end_clean();
            header('Content-Type: application/json; charset=utf-8');
            header('Cache-Control: no-cache');
            $this->applyTestOverrides();
            echo json_encode($this->explainText($this->grB64('t64')), JSON_UNESCAPED_UNICODE);
            exit;
        }

        $isRemote = $this->isRemoteMode();
        $out['IS_REMOTE'] = $isRemote ? '1' : '';
        $out['PIPER_BIN'] = $this->e($this->config['PIPER_BIN']);

        if ($isRemote) {
            $model = $this->config['MODEL'];
            if (strpos($model, '/') !== false) {
                $base = basename($model, '.onnx');
                $this->config['MODEL'] = $base;
                $this->saveConfig();
            }
            $out['REMOTE_MODELS'] = $this->fetchRemoteVoices();
        } else {
            $out['MODELS_DIR'] = $this->e($this->config['MODELS_DIR']);
            $out['MODELS'] = $this->scanModels($this->config['MODELS_DIR']);
            $out['AVAILABLE_MODELS'] = $this->getAvailableModels();
        }

        $out['LENGTH_SCALE'] = $this->e($this->config['LENGTH_SCALE']);
        $lengthScale = (float)$this->config['LENGTH_SCALE'];
        if ($lengthScale <= 0) $lengthScale = 1.0;
        $out['SPEED'] = number_format(1 / $lengthScale, 2, '.', '');
        $out['SENTENCE_SILENCE'] = $this->e($this->config['SENTENCE_SILENCE']);
        $out['PAUSE_COMMA'] = $this->e($this->config['PAUSE_COMMA']);
        $out['PAUSE_COLON'] = $this->e($this->config['PAUSE_COLON']);
        $out['PAUSE_DASH'] = $this->e($this->config['PAUSE_DASH']);
        $out['PAUSE_ELLIPSIS'] = $this->e($this->config['PAUSE_ELLIPSIS']);
        $out['LEAD_SILENCE'] = $this->e($this->config['LEAD_SILENCE']);
        $out['USE_CACHE'] = $this->config['USE_CACHE'] ? 'checked' : '';
        $out['CACHE_DIR'] = $this->e($this->config['CACHE_DIR']);
        $out['CACHE_CLEANUP'] = $this->config['CACHE_CLEANUP'] ? 'checked' : '';
        $out['WS_PORT'] = $this->e($this->getWsPort());

        $out['ARCH_64'] = $this->isArch64() ? '1' : '';
        $out['WS_ALIVE'] = $this->isWsAlive() ? '1' : '';

        if ($isRemote) {
            $addr = $this->getRemoteAddr();
            $ch = curl_init("http://$addr/voices");
            curl_setopt_array($ch, array(
                CURLOPT_TIMEOUT => 3,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => false,
            ));
            curl_exec($ch);
            $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            $out['CONNECT_STATUS'] = ($http >= 200 && $http < 300) ? '1' : '0';
        } else {
            $out['CONNECT_STATUS'] = is_file($this->piperBinary()) ? '1' : '0';
        }

        list($attempt, ) = $this->installAttempt();
        $installedVersion = '';
        $latestVersion = '';
        $healthReason = '';
        $update = false;
        $healthy = true;
        if ($attempt == 'installing') {
            $out['INSTALL_STATUS'] = '2';
        } elseif (is_file($this->piperBinary())) {
            $out['INSTALL_STATUS'] = '1';
            if (!$isRemote) {
                $state = $this->piperEngineState();
                $installedVersion = $state['installed'];
                $latestVersion = $state['latest'];
                $healthReason = $state['health_reason'];
                $update = $state['update'];
                $healthy = $state['healthy'];
            }
        } elseif ($attempt == 'failed') {
            $out['INSTALL_STATUS'] = '3';
        } else {
            $out['INSTALL_STATUS'] = '0';
        }
        $out['INSTALL_UPDATE'] = !empty($update) ? '1' : '';
        $out['INSTALL_HEALTHY'] = !empty($healthy) ? '1' : '';
        $out['INSTALL_VERSION'] = $this->e($installedVersion);
        $out['INSTALL_LATEST'] = $this->e($latestVersion);
        $out['INSTALL_HEALTH_REASON'] = $this->e($healthReason);
        $out['MANUAL_INSTALL'] = $this->e($this->manualInstallCommand());

        $out['DICT_LANG'] = $this->dictLang();
        $tab = gr('tab');
        if (!$tab) $tab = 'settings';
        $out['TAB'] = $tab;
        $out['TAB_SETTINGS'] = ($tab == 'settings') ? '1' : '0';
        $out['TAB_MODELS'] = ($tab == 'models') ? '1' : '0';
        $out['TAB_DICT'] = ($tab == 'dict') ? '1' : '0';
        if ($tab == 'dict') {
            // Итог импорта (после возврата назад на вкладку).
            $out['IMPORT_DONE'] = gr('imported') !== '' ? '1' : '';
            $out['IMPORT_ADDED'] = (int)gr('imported');
            $out['IMPORT_SKIPPED'] = (int)gr('skipped');
            $out['IMPORT_ERRORS'] = $this->e(base64_decode(strtr((string)gr('ierr'), '-_', '+/')) ?: '');
            $out['IMPORT_FAILED'] = $this->e(base64_decode(strtr((string)gr('ifail'), '-_', '+/')) ?: '');
        }
        $out['TAB_HELP'] = ($tab == 'help') ? '1' : '0';
        $out['VERSION'] = '1.3.0';

        if ($this->view_mode == 'dict_import') {
            $this->redirect('?action=piper_tts&tab=dict&' . $this->importDict());
            exit;
        }

        if ($this->view_mode == 'update_settings') {
            $piperBin = gr('piper_bin', $this->config['PIPER_BIN']);
            $this->config['PIPER_BIN'] = trim($piperBin) !== '' ? $piperBin : '/usr/local/bin/piper';
            $isRemote = $this->isRemoteMode();
            if (!$isRemote) {
                $this->config['MODELS_DIR'] = gr('models_dir', $this->config['MODELS_DIR']);
                if (trim($this->config['MODELS_DIR']) === '') {
                    $this->config['MODELS_DIR'] = '/opt/piper/voices';
                }
            }
            // Пустое поле не затирает выбранный голос (см. getConfig()):
            // иначе в конфиг попадает '', и синтез ломается целиком.
            $model = gr('model');
            if (is_string($model) && $model !== '') {
                $this->config['MODEL'] = $model;
            }
            $this->config['LENGTH_SCALE'] = gr('length_scale', $this->config['LENGTH_SCALE']);
            $this->config['SENTENCE_SILENCE'] = $this->sanitizePause(gr('sentence_silence', $this->config['SENTENCE_SILENCE']), 0.15, 2.0);
            $this->config['PAUSE_COMMA'] = $this->sanitizePause(gr('pause_comma', $this->config['PAUSE_COMMA']), 0.10, 1.5);
            $this->config['PAUSE_COLON'] = $this->sanitizePause(gr('pause_colon', $this->config['PAUSE_COLON']), 0.16, 1.5);
            $this->config['PAUSE_DASH'] = $this->sanitizePause(gr('pause_dash', $this->config['PAUSE_DASH']), 0.22, 2.0);
            $this->config['PAUSE_ELLIPSIS'] = $this->sanitizePause(gr('pause_ellipsis', $this->config['PAUSE_ELLIPSIS']), 0.35, 2.0);
            $this->config['LEAD_SILENCE'] = sprintf('%.1f', max(0.0, min(5.0, (float)gr('lead_silence', $this->config['LEAD_SILENCE']))));
            $this->config['USE_CACHE'] = gr('use_cache', 0) ? 1 : 0;
            $this->config['CACHE_DIR'] = gr('cache_dir', $this->config['CACHE_DIR']);
            $this->config['CACHE_CLEANUP'] = gr('cache_cleanup', 0) ? 1 : 0;
            $this->config['WS_PORT'] = gr('ws_port', $this->config['WS_PORT']);
            $this->saveConfig();
            $this->redirect('?action=piper_tts&tab=' . $tab);
        }
    }

    function usual(&$out)
    {
        $this->admin($out);
    }

    public static function pluralize($n, $forms)
    {
        $n = abs((int)$n) % 100;
        $n1 = $n % 10;
        if ($n > 10 && $n < 20) return $forms[2];
        if ($n1 > 1 && $n1 < 5) return $forms[1];
        if ($n1 == 1) return $forms[0];
        return $forms[2];
    }

    public static function numberToText($n)
    {
        return self::cardinal($n, false);
    }

    /** Количественное числительное прописью; $feminine — женский род (одна, две). */
    private static function cardinal($n, $feminine = false)
    {
        $n = (int)$n;
        if ($n < 0) return 'минус ' . self::cardinal(-$n, $feminine);
        if ($n === 0) return 'ноль';
        $scales = array(
            array(1000000000000000000, array('квинтиллион', 'квинтиллиона', 'квинтиллионов'), false),
            array(1000000000000000, array('квадриллион', 'квадриллиона', 'квадриллионов'), false),
            array(1000000000000, array('триллион', 'триллиона', 'триллионов'), false),
            array(1000000000, array('миллиард', 'миллиарда', 'миллиардов'), false),
            array(1000000, array('миллион', 'миллиона', 'миллионов'), false),
            array(1000, array('тысяча', 'тысячи', 'тысяч'), true),
        );
        $parts = array();
        foreach ($scales as $s) {
            list($scale, $forms, $fem) = $s;
            if ($n >= $scale) {
                $cnt = intdiv($n, $scale);
                $n %= $scale;
                $parts[] = self::triplet($cnt, $fem) . ' ' . self::pluralize($cnt, $forms);
            }
        }
        if ($n > 0) {
            $parts[] = self::triplet($n, $feminine);
        }
        return trim(implode(' ', $parts));
    }

    /** 1..999 прописью; $feminine — женский род. */
    private static function triplet($n, $feminine = false)
    {
        $n = (int)$n % 1000;
        if ($n <= 0) return '';
        $units = $feminine
            ? array('', 'одна', 'две', 'три', 'четыре', 'пять', 'шесть', 'семь', 'восемь', 'девять')
            : array('', 'один', 'два', 'три', 'четыре', 'пять', 'шесть', 'семь', 'восемь', 'девять');
        $teens = array('десять', 'одиннадцать', 'двенадцать', 'тринадцать', 'четырнадцать', 'пятнадцать', 'шестнадцать', 'семнадцать', 'восемнадцать', 'девятнадцать');
        $tens = array('', '', 'двадцать', 'тридцать', 'сорок', 'пятьдесят', 'шестьдесят', 'семьдесят', 'восемьдесят', 'девяносто');
        $hundreds = array('', 'сто', 'двести', 'триста', 'четыреста', 'пятьсот', 'шестьсот', 'семьсот', 'восемьсот', 'девятьсот');
        $result = '';
        if ($n >= 100) {
            $result .= $hundreds[(int)($n / 100)] . ' ';
            $n %= 100;
        }
        if ($n >= 20) {
            $result .= $tens[(int)($n / 10)] . ' ';
            $n %= 10;
        } elseif ($n >= 10) {
            $result .= $teens[$n - 10] . ' ';
            $n = 0;
        }
        if ($n > 0) {
            $result .= $units[$n] . ' ';
        }
        return trim($result);
    }

    /**
     * Число в родительном падеже — для оборотов «от … до …».
     * «8» → «восьми», «11» → «одиннадцати», «2000» → «двух тысяч».
     */
    public static function numberToTextGenitive($n)
    {
        return self::genCardinal($n, false);
    }

    private static function genCardinal($n, $feminine = false)
    {
        $n = (int)$n;
        if ($n === 0) return 'нуля';
        if ($n < 0) return 'минус ' . self::genCardinal(-$n, $feminine);
        $scales = array(
            array(1000000000000000000, array('квинтиллиона', 'квинтиллионов', 'квинтиллионов'), false),
            array(1000000000000000, array('квадриллиона', 'квадриллионов', 'квадриллионов'), false),
            array(1000000000000, array('триллиона', 'триллионов', 'триллионов'), false),
            array(1000000000, array('миллиарда', 'миллиардов', 'миллиардов'), false),
            array(1000000, array('миллиона', 'миллионов', 'миллионов'), false),
            array(1000, array('тысячи', 'тысяч', 'тысяч'), true),
        );
        $parts = array();
        foreach ($scales as $s) {
            list($scale, $forms, $fem) = $s;
            if ($n >= $scale) {
                $cnt = intdiv($n, $scale);
                $n %= $scale;
                $parts[] = self::genCardinal($cnt, $fem) . ' ' . self::pluralize($cnt, $forms);
            }
        }
        if ($n > 0) {
            $parts[] = self::genBelow1000($n, $feminine);
        }
        return trim(implode(' ', $parts));
    }

    /** 1..999 в родительном падеже; $fem — женский род (для «тысяча»). */
    private static function genBelow1000($n, $fem)
    {
        $units = array('', 'одного', 'двух', 'трёх', 'четырёх', 'пяти', 'шести', 'семи', 'восьми', 'девяти');
        if ($fem) $units[1] = 'одной';
        $teens = array('десяти', 'одиннадцати', 'двенадцати', 'тринадцати', 'четырнадцати', 'пятнадцати', 'шестнадцати', 'семнадцати', 'восемнадцати', 'девятнадцати');
        $tens = array('', '', 'двадцати', 'тридцати', 'сорока', 'пятидесяти', 'шестидесяти', 'семидесяти', 'восьмидесяти', 'девяноста');
        $hundreds = array('', 'ста', 'двухсот', 'трёхсот', 'четырёхсот', 'пятисот', 'шестисот', 'семисот', 'восьмисот', 'девятисот');
        $r = '';
        if ($n >= 100) { $r .= $hundreds[(int)($n / 100)] . ' '; $n %= 100; }
        if ($n >= 20) { $r .= $tens[(int)($n / 10)] . ' '; $n %= 10; }
        elseif ($n >= 10) { $r .= $teens[$n - 10] . ' '; $n = 0; }
        if ($n > 0) { $r .= $units[$n] . ' '; }
        return trim($r);
    }

    /** Дробь в родительном падеже: «1,25» → «одной целой двадцати пяти сотых». */
    private static function genitiveDecimal($whole, $frac)
    {
        $digits = strlen($frac);
        $fracInt = (int)$frac;
        $fracText = self::genCardinal($fracInt, true);
        if ($digits <= 1) {
            $forms = array('десятой', 'десятых', 'десятых');
        } elseif ($digits === 2) {
            $forms = array('сотой', 'сотых', 'сотых');
        } else {
            $forms = array('тысячной', 'тысячных', 'тысячных');
        }
        return self::genCardinal((int)$whole, true) . ' ' .
            self::pluralize((int)$whole, array('целой', 'целых', 'целых')) . ' ' .
            $fracText . ' ' . self::pluralize($fracInt, $forms);
    }

    /** Число из оборота «от … до …»: «+8» → «плюс восьми», «-3» → «минус трёх». */
    private static function rangeNumber($s)
    {
        $sign = '';
        if (isset($s[0]) && ($s[0] === '+' || $s[0] === '-' || $s[0] === '−')) {
            $sign = ($s[0] === '+') ? 'плюс ' : 'минус ';
            $s = substr($s, 1);
        }
        if (strpos($s, ',') !== false || strpos($s, '.') !== false) {
            $parts = preg_split('/[.,]/', $s, 2);
            $whole = (int)$parts[0];
            $frac = isset($parts[1]) ? $parts[1] : '';
            if ($frac === '5') {
                if ($whole === 0) return $sign . 'половины';
                if ($whole === 1) return $sign . 'полутора';
                return $sign . self::numberToTextGenitive($whole) . ' с половиной';
            }
            if ($frac !== '') return $sign . self::genitiveDecimal($whole, $frac);
        }
        return $sign . self::numberToTextGenitive((int)$s);
    }

    public static function expandDecimal($str)
    {
        if (!preg_match('/^(\d+)[.,](\d+)$/', $str, $m)) {
            return $str;
        }
        $whole = (int)$m[1];
        $frac = $m[2];
        $fracInt = (int)$frac;
        if ($fracInt === 0) {
            return self::cardinal($whole, false);
        }
        $wholeText = self::cardinal($whole, true);
        $wholeWord = self::pluralize($whole, array('целая', 'целых', 'целых'));
        $digits = strlen($frac);
        $fracText = self::cardinal($fracInt, true);
        if ($digits <= 1) {
            $forms = array('десятая', 'десятых', 'десятых');
        } elseif ($digits === 2) {
            $forms = array('сотая', 'сотых', 'сотых');
        } else {
            $forms = array('тысячная', 'тысячных', 'тысячных');
        }
        return $wholeText . ' ' . $wholeWord . ' ' . $fracText . ' ' . self::pluralize($fracInt, $forms);
    }

    /**
     * Число и единица измерения в правильной форме.
     * Целые — как есть: «5 метров», «1 метр»; дробные — с родительным
     * единственного числа: «1,5 метра», «0,5 метра» → «полметра».
     * $forms: [«метр», «метра», «метров»].
     */
    public static function numberWithUnit($num, $forms, $feminine = false)
    {
        $num = str_replace(',', '.', (string)$num);
        if (strpos($num, '.') !== false) {
            $trimmed = rtrim(rtrim($num, '0'), '.');
            if ($trimmed !== '' && $trimmed !== '-') $num = $trimmed;
        }
        if (strpos($num, '.') === false) {
            $n = (int)$num;
            if ($n === 0) return 'ноль ' . $forms[2];
            return self::cardinal($n, $feminine) . ' ' . self::pluralize($n, $forms);
        }
        $dot = strpos($num, '.');
        $whole = (int)substr($num, 0, $dot);
        $frac = substr($num, $dot + 1);
        if ($frac === '5') {
            if ($whole === 0) return 'пол' . $forms[1];
            if ($whole === 1) return ($feminine ? 'полторы ' : 'полтора ') . $forms[1];
        }
        return self::expandDecimal($num) . ' ' . $forms[1];
    }

    /** Число с единицей в винительном падеже для женского рода: «через 1 с» → «через одну секунду». */
    private static function numberWithUnitAccusative($num, $formsNom, $formsAcc)
    {
        $num = str_replace(',', '.', (string)$num);
        if (strpos($num, '.') !== false) {
            return self::numberWithUnit($num, $formsNom, true);
        }
        $n = (int)$num;
        $n1 = $n % 10; $n100 = $n % 100;
        $unit = ($n1 === 1 && $n100 !== 11) ? $formsAcc[0] : self::pluralize($n, $formsAcc);
        if ($n === 0) return 'ноль ' . $formsAcc[2];
        $words = self::cardinal($n, true);
        if ($n1 === 1 && $n100 !== 11) {
            $words = preg_replace('/одна$/u', 'одну', $words);
        }
        return $words . ' ' . $unit;
    }

    /** Цифры по одной прописью: «007» → «ноль ноль семь», «900» → «девять ноль ноль». */
    private static function digitsToText($digits)
    {
        static $names = array(
            '0' => 'ноль', '1' => 'один', '2' => 'два', '3' => 'три', '4' => 'четыре',
            '5' => 'пять', '6' => 'шесть', '7' => 'семь', '8' => 'восемь', '9' => 'девять',
        );
        $out = array();
        foreach (preg_split('//u', (string)$digits, -1, PREG_SPLIT_NO_EMPTY) as $ch) {
            if (isset($names[$ch])) $out[] = $names[$ch];
        }
        return implode(' ', $out);
    }

    /** Порядковое числительное 1..999: «первое»/«первого», «двадцать шестое»/«двадцать шестого». */
    private static function ordinalWord($n, $neuter = false)
    {
        $n = (int)$n;
        if ($n <= 0) return $neuter ? 'нулевое' : 'нулевого';
        $hundredsCard = array('', 'сто', 'двести', 'триста', 'четыреста', 'пятьсот', 'шестьсот', 'семьсот', 'восемьсот', 'девятьсот');
        $hundredsOrd = $neuter
            ? array('', 'сотое', 'двухсотое', 'трёхсотое', 'четырёхсотое', 'пятисотое', 'шестисотое', 'семисотое', 'восьмисотое', 'девятисотое')
            : array('', 'сотого', 'двухсотого', 'трёхсотого', 'четырёхсотого', 'пятисотого', 'шестисотого', 'семисотого', 'восьмисотого', 'девятисотого');
        $tensCard = array('', '', 'двадцать', 'тридцать', 'сорок', 'пятьдесят', 'шестьдесят', 'семьдесят', 'восемьдесят', 'девяносто');
        $tensOrd = $neuter
            ? array('', '', 'двадцатое', 'тридцатое', 'сороковое', 'пятидесятое', 'шестидесятое', 'семидесятое', 'восьмидесятое', 'девяностое')
            : array('', '', 'двадцатого', 'тридцатого', 'сорокового', 'пятидесятого', 'шестидесятого', 'семидесятого', 'восьмидесятого', 'девяностого');
        $teens = $neuter
            ? array('десятое', 'одиннадцатое', 'двенадцатое', 'тринадцатое', 'четырнадцатое', 'пятнадцатое', 'шестнадцатое', 'семнадцатое', 'восемнадцатое', 'девятнадцатое')
            : array('десятого', 'одиннадцатого', 'двенадцатого', 'тринадцатого', 'четырнадцатого', 'пятнадцатого', 'шестнадцатого', 'семнадцатого', 'восемнадцатого', 'девятнадцатого');
        $units = $neuter
            ? array('', 'первое', 'второе', 'третье', 'четвёртое', 'пятое', 'шестое', 'седьмое', 'восьмое', 'девятое')
            : array('', 'первого', 'второго', 'третьего', 'четвёртого', 'пятого', 'шестого', 'седьмого', 'восьмого', 'девятого');
        if ($n >= 100) {
            $h = intdiv($n, 100);
            $rest = $n % 100;
            if ($rest === 0) return $hundredsOrd[$h];
            return $hundredsCard[$h] . ' ' . self::ordinalWord($rest, $neuter);
        }
        if ($n >= 20) {
            $t = intdiv($n, 10);
            $u = $n % 10;
            if ($u === 0) return $tensOrd[$t];
            return $tensCard[$t] . ' ' . $units[$u];
        }
        if ($n >= 10) return $teens[$n - 10];
        return $units[$n];
    }

    /** Год в родительном падеже: 2026 → «две тысячи двадцать шестого года». */
    private static function yearToText($year)
    {
        $year = (int)$year;
        if ($year < 100) $year += ($year < 50 ? 2000 : 1900);
        if ($year >= 1000) {
            $thousands = intdiv($year, 1000);
            $rest = $year % 1000;
            if ($rest === 0) {
                $special = array(
                    1 => 'тысячного', 2 => 'двухтысячного', 3 => 'трёхтысячного',
                    4 => 'четырёхтысячного', 5 => 'пятитысячного', 6 => 'шеститысячного',
                    7 => 'семитысячного', 8 => 'восьмитысячного', 9 => 'девятитысячного',
                    10 => 'десятитысячного',
                );
                $base = isset($special[$thousands]) ? $special[$thousands] : self::cardinal($thousands, true) . ' тысячного';
                return $base . ' года';
            }
            $thText = $thousands === 1
                ? 'тысяча'
                : self::cardinal($thousands, true) . ' ' . self::pluralize($thousands, array('тысяча', 'тысячи', 'тысяч'));
            return $thText . ' ' . self::ordinalWord($rest, false) . ' года';
        }
        return self::ordinalWord($year, false) . ' года';
    }

    /** Порядковое числительное в предложном падеже: «первом», «двадцать шестом». */
    private static function ordinalPrepositional($n)
    {
        $n = (int)$n;
        if ($n <= 0) return 'нулевом';
        $hundredsCard = array('', 'сто', 'двести', 'триста', 'четыреста', 'пятьсот', 'шестьсот', 'семьсот', 'восемьсот', 'девятьсот');
        $hundredsOrd = array('', 'сотом', 'двухсотом', 'трёхсотом', 'четырёхсотом', 'пятисотом', 'шестисотом', 'семисотом', 'восьмисотом', 'девятисотом');
        $tensCard = array('', '', 'двадцать', 'тридцать', 'сорок', 'пятьдесят', 'шестьдесят', 'семьдесят', 'восемьдесят', 'девяносто');
        $tensOrd = array('', '', 'двадцатом', 'тридцатом', 'сороковом', 'пятидесятом', 'шестидесятом', 'семидесятом', 'восьмидесятом', 'девяностом');
        $teens = array('десятом', 'одиннадцатом', 'двенадцатом', 'тринадцатом', 'четырнадцатом', 'пятнадцатом', 'шестнадцатом', 'семнадцатом', 'восемнадцатом', 'девятнадцатом');
        $units = array('', 'первом', 'втором', 'третьем', 'четвёртом', 'пятом', 'шестом', 'седьмом', 'восьмом', 'девятом');
        if ($n >= 100) {
            $h = intdiv($n, 100); $rest = $n % 100;
            if ($rest === 0) return $hundredsOrd[$h];
            return $hundredsCard[$h] . ' ' . self::ordinalPrepositional($rest);
        }
        if ($n >= 20) {
            $t = intdiv($n, 10); $u = $n % 10;
            if ($u === 0) return $tensOrd[$t];
            return $tensCard[$t] . ' ' . $units[$u];
        }
        if ($n >= 10) return $teens[$n - 10];
        return $units[$n];
    }

    /** Год в предложном падеже: 2026 → «две тысячи двадцать шестом году». */
    private static function yearToTextPrepositional($year)
    {
        $year = (int)$year;
        if ($year >= 1000) {
            $thousands = intdiv($year, 1000);
            $rest = $year % 1000;
            if ($rest === 0) {
                $special = array(
                    1 => 'тысячном', 2 => 'двухтысячном', 3 => 'трёхтысячном',
                    4 => 'четырёхтысячном', 5 => 'пятитысячном', 6 => 'шеститысячном',
                    7 => 'семитысячном', 8 => 'восьмитысячном', 9 => 'девятитысячном',
                    10 => 'десятитысячном',
                );
                $base = isset($special[$thousands]) ? $special[$thousands] : self::cardinal($thousands, true) . ' тысячном';
                return $base . ' году';
            }
            $thText = $thousands === 1
                ? 'тысяча'
                : self::cardinal($thousands, true) . ' ' . self::pluralize($thousands, array('тысяча', 'тысячи', 'тысяч'));
            return $thText . ' ' . self::ordinalPrepositional($rest) . ' году';
        }
        return self::ordinalPrepositional($year) . ' году';
    }

    /** Дата словами: «31.12.2026» → «тридцать первое декабря две тысячи двадцать шестого года». */
    private static function dateToText($day, $month, $year, $genitive = false)
    {
        $day = (int)$day; $month = (int)$month; $year = (int)$year;
        if ($year < 100) $year += ($year < 50 ? 2000 : 1900);
        if (!checkdate($month, $day, $year)) return null;
        $months = array(
            1 => 'января', 2 => 'февраля', 3 => 'марта', 4 => 'апреля',
            5 => 'мая', 6 => 'июня', 7 => 'июля', 8 => 'августа',
            9 => 'сентября', 10 => 'октября', 11 => 'ноября', 12 => 'декабря',
        );
        $dayText = self::ordinalWord($day, !$genitive);
        return $dayText . ' ' . $months[$month] . ' ' . self::yearToText($year);
    }

    /** Время словами: «14:30» → «14 часов 30 минут», «14:00» → «14 часов ровно». */
    private static function timeToText($h, $m, $s = null, $genitive = false)
    {
        $h = (int)$h; $m = (int)$m;
        if ($genitive) {
            $out = self::genCardinal($h) . ' ' . (($h % 10 === 1 && $h % 100 !== 11) ? 'часа' : 'часов');
            if ($m > 0) {
                $out .= ' ' . self::genCardinal($m, true) . ' ' . (($m % 10 === 1 && $m % 100 !== 11) ? 'минуты' : 'минут');
            }
            if ($s !== null && $s !== '') {
                $s = (int)$s;
                if ($s > 0) $out .= ' ' . self::genCardinal($s, true) . ' ' . (($s % 10 === 1 && $s % 100 !== 11) ? 'секунды' : 'секунд');
            }
            return $out;
        }
        $out = self::numberWithUnit($h, array('час', 'часа', 'часов'));
        if ($m === 0) {
            $out .= ' ровно';
        } else {
            $out .= ' ' . self::numberWithUnit($m, array('минута', 'минуты', 'минут'), true);
        }
        if ($s !== null && $s !== '') {
            $s = (int)$s;
            if ($s > 0) $out .= ' ' . self::numberWithUnit($s, array('секунда', 'секунды', 'секунд'), true);
        }
        return $out;
    }

    /** Часовой пояс по смещению ISO: +03:00 → «по москве», Z → «по гринвичу». */
    private static function tzOffsetToText($tz)
    {
        $tz = strtoupper(trim((string)$tz));
        if ($tz === '' || $tz === 'Z') return $tz === 'Z' ? 'по гринвичу' : '';
        if (!preg_match('/^([+-])(\d{2}):?(\d{2})$/', $tz, $m)) return '';
        $sign = $m[1]; $h = (int)$m[2]; $min = (int)$m[3];
        if ($min === 0) {
            $tzPos = array(0 => 'гринвичу', 1 => 'центральноевропейскому', 2 => 'калининграду', 3 => 'москве', 4 => 'самаре', 5 => 'екатеринбургу', 6 => 'омску', 7 => 'красноярску', 8 => 'иркутску', 9 => 'якутску', 10 => 'владивостоку', 11 => 'магадану', 12 => 'камчатке');
            $tzNeg = array(1 => 'азорам', 2 => 'бразилии', 3 => 'аргентине', 4 => 'нью-йорку', 5 => 'чикаго', 6 => 'денверу', 7 => 'лос-анджелесу', 8 => 'анкориджу', 9 => 'гавайям', 10 => 'острову пасхи');
            if ($sign === '+' && isset($tzPos[$h])) return 'по ' . $tzPos[$h];
            if ($sign === '-' && isset($tzNeg[$h])) return 'по ' . $tzNeg[$h];
        }
        $out = ($sign === '+' ? 'плюс ' : 'минус ') . self::numberWithUnit($h, array('час', 'часа', 'часов'));
        if ($min > 0) $out .= ' ' . self::numberWithUnit($min, array('минута', 'минуты', 'минут'));
        return $out;
    }

    /** Версия по частям: 2.0.1 → «2 точка ноль точка 1», 1.02.3 → «1 точка ноль два точка 3». */
    private static function versionToText($version)
    {
        $parts = array();
        foreach (explode('.', (string)$version) as $p) {
            if ($p === '0') $parts[] = 'ноль';
            elseif (strlen($p) > 1 && $p[0] === '0') $parts[] = self::digitsToText($p);
            else $parts[] = self::numberToText((int)$p);
        }
        return implode(' точка ', $parts);
    }

    /** IPv4 словами с явными «точка»: 192.168.1.10 → «192 точка 168 точка 1 точка 10». */
    private static function ipv4ToText($raw)
    {
        $cidr = null; $port = null;
        if (strpos($raw, '/') !== false) {
            list($raw, $cidr) = explode('/', $raw, 2);
        }
        if (strpos($raw, ':') !== false) {
            list($raw, $port) = explode(':', $raw, 2);
        }
        $octets = explode('.', $raw);
        if (count($octets) !== 4) return null;
        $parts = array();
        foreach ($octets as $o) {
            if (!preg_match('/^\d{1,3}$/', $o) || (int)$o > 255) return null;
            if ($o === '0') {
                $parts[] = 'ноль';
            } elseif (strlen($o) > 1 && $o[0] === '0') {
                $parts[] = self::digitsToText($o);
            } else {
                $parts[] = self::numberToText((int)$o);
            }
        }
        $out = implode(' точка ', $parts);
        if ($port !== null && $port !== '') $out .= ', порт ' . self::digitsToText($port);
        if ($cidr !== null && $cidr !== '') $out .= ', маска ' . $cidr;
        return $out;
    }

    /** Защита и нормализация технических записей (даты, время, телефоны, IP, версии, ссылки). */
    private static function protectTechnicalTokens($text, &$store)
    {
        $store = array();
        $put = function ($value) use (&$store) {
            // Только управляющие/private-use символы: не буквы, не цифры и не
            // знаки, которые могут задеть последующие правила.
            $key = "\x01" . str_repeat("\xEE\x80\x80", count($store) + 1) . "\x02";
            $store[$key] = $value;
            return $key;
        };
        $preps = 'до|от|с|со|к|ко|по|после|перед|около';

        $text = preg_replace_callback('~https?://[^\s<>"\']+~u', function ($m) use ($put) {
            return $put($m[0]);
        }, $text);
        $text = preg_replace_callback('~[\w.+-]+@[\w.-]+\.[A-Za-z]{2,}~u', function ($m) use ($put) {
            return $put($m[0]);
        }, $text);

        // ISO-дата и дата-время: 2026-12-31, 2026-12-31T14:30:00+03:00.
        $text = preg_replace_callback('~(?<![\p{L}\p{N}])(?:(' . $preps . ')\s+)?(\d{4})-(\d{2})-(\d{2})(?:[T ](\d{1,2}):(\d{2})(?::(\d{2}))?(Z|[+-]\d{2}:?\d{2})?)?(?![\d])~u', function ($m) use ($put) {
            $date = self::dateToText($m[4], $m[3], $m[2], $m[1] !== '');
            if ($date === null) return $put($m[0]);
            $out = ($m[1] !== '' ? $m[1] . ' ' : '') . $date;
            $hh = isset($m[5]) ? $m[5] : '';
            $mm = isset($m[6]) ? $m[6] : '';
            $ss = isset($m[7]) ? $m[7] : '';
            $tzRaw = isset($m[8]) ? $m[8] : '';
            if ($hh !== '' && $mm !== '') {
                $out .= ', ' . self::timeToText($hh, $mm, $ss !== '' ? $ss : null);
            }
            if ($tzRaw !== '') {
                $tz = self::tzOffsetToText($tzRaw);
                if ($tz !== '') $out .= ' ' . $tz;
            }
            return $put($out);
        }, $text);

        // Год с предлогом: «в 2026 году» → «в две тысячи двадцать шестом году»,
        // «с 2026 года» → «с две тысячи двадцать шестого года».
        $text = preg_replace_callback('~(?<![\p{L}\p{N}])(в|во|о|об)\s+(\d{4})\s+году(?![\p{L}\p{N}])~ui', function ($m) use ($put) {
            return $put($m[1] . ' ' . self::yearToTextPrepositional((int)$m[2]));
        }, $text);
        $text = preg_replace_callback('~(?<![\p{L}\p{N}])(до|от|с|со|после|к|ко)\s+(\d{4})\s+года(?![\p{L}\p{N}])~ui', function ($m) use ($put) {
            return $put($m[1] . ' ' . self::yearToText((int)$m[2]));
        }, $text);

        // IPv4 с необязательными портом/маской — до дат и времени.
        $text = preg_replace_callback('~(?<![\p{L}\p{N}])(?:\d{1,3}\.){3}\d{1,3}(?::\d+)?(?:/\d{1,2})?(?![\p{L}\p{N}])~u', function ($m) use ($put) {
            $txt = self::ipv4ToText($m[0]);
            return $put($txt === null ? $m[0] : $txt);
        }, $text);

        // Даты ДД.ММ.ГГГГ / ДД/ММ/ГГГГ / ДД-ММ-ГГ, в т.ч. после предлогов (до 01/02/2027).
        $text = preg_replace_callback('~(?<![\p{L}\p{N}])(?:(' . $preps . ')\s+)?(?:(\d{1,2})[./-](\d{1,2})[./-](\d{4})|(\d{2})[./-](\d{2})[./-](\d{2}))(?![\d])~u', function ($m) use ($put) {
            if (isset($m[4]) && $m[4] !== '') {
                $d = (int)$m[2]; $mo = (int)$m[3]; $y = (int)$m[4];
            } else {
                $d = (int)$m[5]; $mo = (int)$m[6]; $y = (int)$m[7];
            }
            $date = self::dateToText($d, $mo, $y, $m[1] !== '');
            if ($date === null) {
                // Если это не дата, а код вроде 45-67-89 — пусть его заберёт обработчик кодов.
                return strpos($m[0], '-') !== false ? $m[0] : $put($m[0]);
            }
            return $put(($m[1] !== '' ? $m[1] . ' ' : '') . $date);
        }, $text);

        // Дата с месяцем словом: «1 января 2026 года» → «первое января две тысячи двадцать шестого года».
        $text = preg_replace_callback('~(?<![\p{L}\p{N}])(?:(' . $preps . ')\s+)?(\d{1,2})\s+(января|февраля|марта|апреля|мая|июня|июля|августа|сентября|октября|ноября|декабря)(?:\s+(\d{4}))?(?:\s+года)?(?![\p{L}\p{N}])~ui', function ($m) use ($put) {
            $day = (int)$m[2];
            if ($day < 1 || $day > 31) return $put($m[0]);
            $months = array(
                1 => 'января', 2 => 'февраля', 3 => 'марта', 4 => 'апреля',
                5 => 'мая', 6 => 'июня', 7 => 'июля', 8 => 'августа',
                9 => 'сентября', 10 => 'октября', 11 => 'ноября', 12 => 'декабря',
            );
            $patterns = array(
                1 => '/^январ/ui', 2 => '/^феврал/ui', 3 => '/^март/ui', 4 => '/^апрел/ui',
                5 => '/^ма[йя]/ui', 6 => '/^июн/ui', 7 => '/^июл/ui', 8 => '/^август/ui',
                9 => '/^сентябр/ui', 10 => '/^октябр/ui', 11 => '/^ноябр/ui', 12 => '/^декабр/ui',
            );
            $mo = 0;
            foreach ($patterns as $num => $re) {
                if (preg_match($re, $m[3])) { $mo = $num; break; }
            }
            if ($mo === 0) return $put($m[0]);
            $out = ($m[1] !== '' ? $m[1] . ' ' : '') . self::ordinalWord($day, $m[1] === '') . ' ' . $months[$mo];
            if (!empty($m[4])) $out .= ' ' . self::yearToText((int)$m[4]);
            return $put($out);
        }, $text);

        // Время ЧЧ:ММ(:СС). Не трогаем смещения вида +03:00 и части URL/портов.
        $text = preg_replace_callback('~(?<![\d:+\-])(?:(?<prep>(?<![\p{L}\p{N}])(?:после|до|около|без|к|ко|с|со)\s+))?([01]?\d|2[0-3]):([0-5]\d)(?::([0-5]\d))?(?![\d:])~ui', function ($m) use ($put) {
            $genitive = isset($m['prep']) && trim($m['prep']) !== '';
            $time = self::timeToText($m[2], $m[3], isset($m[4]) && $m[4] !== '' ? $m[4] : null, $genitive);
            return $put((isset($m['prep']) ? $m['prep'] : '') . $time);
        }, $text);

        $text = preg_replace_callback('~\b(?:[0-9a-fA-F]{1,4}:){2,7}[0-9a-fA-F]{1,4}\b~u', function ($m) use ($put) {
            return $put($m[0]);
        }, $text);
        $text = preg_replace_callback('~\b(?:[0-9A-Fa-f]{2}[:-]){5}[0-9A-Fa-f]{2}\b~u', function ($m) use ($put) {
            return $put($m[0]);
        }, $text);

        // Версии: v1.2.3 → «версия 1 точка 2 точка 3», 3.4.5 → «3 точка 4 точка 5».
        $text = preg_replace_callback('~(?<![\p{L}\p{N}])(?:(версия|version)\s*:?\s+)?[vV]\s*(\d+(?:\.\d+){2,})\b~ui', function ($m) use ($put) {
            $prefix = isset($m[1]) && $m[1] !== '' ? $m[1] . ' ' : 'версия ';
            return $put($prefix . self::versionToText($m[2]));
        }, $text);
        $text = preg_replace_callback('~\b(\d+(?:\.\d+){2,})\b~u', function ($m) use ($put) {
            return $put(self::versionToText($m[1]));
        }, $text);

        // Телефон: группы цифр читаются как числа (плюс семь, девятьсот, сто двадцать три...).
        $text = preg_replace_callback('~(?<![\p{L}\p{N}])\+?\d[\d \t().\-]{7,}\d(?![\p{L}\p{N}])~u', function ($m) use ($put) {
            $raw = trim($m[0]);
            $digits = preg_replace('/\D+/u', '', $raw);
            if (strlen($digits) < 10 || strlen($digits) > 15) return $raw;
            if ($raw[0] !== '+') {
                if (strlen($digits) > 11 || !in_array($digits[0], array('7', '8', '9'), true)) return $raw;
                if (!preg_match('/[\s()\-]/', $raw)) return $raw;
            }
            $groups = preg_split('/\D+/u', $raw, -1, PREG_SPLIT_NO_EMPTY);
            $parts = array();
            foreach ($groups as $g) {
                if ($g === '0') $parts[] = 'ноль';
                elseif (strlen($g) > 1 && $g[0] === '0') $parts[] = self::digitsToText($g);
                else $parts[] = self::numberToText((int)$g);
            }
            $out = implode(' ', $parts);
            if ($raw[0] === '+') $out = 'плюс ' . $out;
            return $put($out);
        }, $text);

        // Многозвенные номера через дефис (заказ 123-45-67) — не диапазон.
        $text = preg_replace_callback('~(?<![\p{L}\p{N}])\d+(?:-\d+){2,}(?![\p{L}\p{N}])~u', function ($m) use ($put) {
            $parts = array();
            foreach (explode('-', $m[0]) as $g) {
                if ($g === '0') $parts[] = 'ноль';
                elseif (strlen($g) > 1 && $g[0] === '0') $parts[] = self::digitsToText($g);
                else $parts[] = self::numberToText((int)$g);
            }
            return $put(implode(' ', $parts));
        }, $text);

        return $text;
    }

    private static function restoreTechnicalTokens($text, $store)
    {
        return $store ? strtr($text, $store) : $text;
    }

    /**
     * Пишем «ноль» мягко: в русском фонемайзере espeak конечный «ль» теряет
     * палатализацию, поэтому для локального Piper подменяем слово блоком
     * сырых фонем [[nˈoɭʲ]] (piper-tts 1.9+ понимает [[...]]). Для показа
     * в интерфейсе/справке остаётся обычное слово «ноль».
     */
    public static function speechReady($text)
    {
        $text = (string)$text;
        // Многоточие espeak сам по себе не слышит; при однопроходном синтезе
        // (терминалы, удалённый сервер) разворачиваем его в запятую/точку.
        $text = self::ellipsisForSpeech($text);
        // Ударения, которые русский espeak ставит не туда (или теряет в потоке).
        // U+0301 после гласной espeak понимает и переносит ударение как надо.
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])как\s+дела(?![\p{L}\p{N}])/ui', function ($m) {
            return preg_replace('/(?<![\p{L}\p{N}])дела/iu', 'дела́', $m[0]);
        }, $text);
        $modal = array(
            'могу' => 'могу́', 'можешь' => 'мо́жешь', 'может' => 'мо́жет',
            'можем' => 'мо́жем', 'можете' => 'мо́жете', 'могут' => 'мо́гут',
            'Могу' => 'Могу́', 'Можешь' => 'Мо́жешь', 'Может' => 'Мо́жет',
            'Можем' => 'Мо́жем', 'Можете' => 'Мо́жете', 'Могут' => 'Мо́гут',
        );
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(могу|можешь|может|можем|можете|могут|Могу|Можешь|Может|Можем|Можете|Могут)(?![\p{L}\p{N}])/u', function ($m) use ($modal) {
            return isset($modal[$m[1]]) ? $modal[$m[1]] : $m[1];
        }, $text);
        // «сорок» (число 40) — ударение на первый слог, «со́рок»; espeak говорит «соро́к».
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])сорок(?![\p{L}\p{N}])/ui', function ($m) {
            return preg_match('/^\p{Lu}/u', $m[0]) ? 'Со́рок' : 'со́рок';
        }, $text);
        // Императив «установи́те» (а не будущее «устано́вите»).
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])установи(те)?(?![\p{L}\p{N}])/ui', function ($m) {
            $upper = preg_match('/^\p{Lu}/u', $m[0]) ? true : false;
            $suffix = isset($m[1]) ? $m[1] : '';
            return ($upper ? 'Установи́' : 'установи́') . $suffix;
        }, $text);
        // «в 2026 году» — предложный падеж с ударением на «у»: «году́».
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])году(?![\p{L}\p{N}])/ui', function ($m) {
            return preg_match('/^\p{Lu}/u', $m[0]) ? 'Году́' : 'году́';
        }, $text);
        // «еще» без ё espeak читает как «еще́» с [e] — возвращаем «ещё».
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])еще(?![\p{L}\p{N}])/ui', function ($m) {
            return preg_match('/^\p{Lu}/u', $m[0]) ? 'Ещё' : 'ещё';
        }, $text);
        // «дверь на замке́» — замо́к, а не за́мок; espeak по умолчанию ставит за́мке.
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])на\s+замке(?![\p{L}\p{N}])/ui', function ($m) {
            return preg_replace('/замке/iu', 'замке́', $m[0]);
        }, $text);
        // Слова с внутренним «ь» (льн, льк, льш, рь и т.п.), где espeak теряет
        // палатализацию: подставляем блок сырых фонем [[...]]. В интерфейсе
        // и «Разборе» остаётся обычный текст.
        static $lowerMap = null;
        if ($lowerMap === null) {
            $up = preg_split('//u', 'АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯ', -1, PREG_SPLIT_NO_EMPTY);
            $lo = preg_split('//u', 'абвгдеёжзийклмнопрстуфхцчшщъыьэюя', -1, PREG_SPLIT_NO_EMPTY);
            $lowerMap = (is_array($up) && is_array($lo)) ? array_combine($up, $lo) : array();
        }
        $rawWords = PiperPronunciation::softSignWords();
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])([А-Яа-яЁё]+)(?![\p{L}\p{N}])/u', function ($m) use ($rawWords, $lowerMap) {
            $low = function_exists('mb_strtolower') ? mb_strtolower($m[1], 'UTF-8') : strtr($m[1], $lowerMap);
            return isset($rawWords[$low]) ? '[[' . $rawWords[$low] . ']]' : $m[1];
        }, $text);
        // Конечный «ь» после л/н/п/б/ф/в/к/г/х espeak тоже часто теряет:
        // дописываем к слову отдельный блок ʲ, не разрывая остальные фонемы.
        // После т/д/с/з/м espeak уже ставит ʲ, после ж/ш/ц/ч/щ мягкость не нужна.
        $text = preg_replace('/(?<![\p{L}\p{N}])([А-Яа-яЁё]*[лнпбфвкгх]ь)(?![\p{L}\p{N}])/ui', '$1[[ʲ]]', $text);
        return $text;
    }

    /**
     * Числовая нормализация, которая обязана идти ДО словаря: иначе правило
     * «м/с → метров в секунду» перехватывает «1,5 м/с» и ломает склонение
     * («полтора метра в секунду»), а «UTC → по гринвичу» отрезает знак
     * смещения («UTC+3» → «по гринвичу 3»). Замены без числа (например, просто
     * «м/с») остаются в preprocessText — ПОСЛЕ словаря, чтобы пользователь мог
     * переопределить чтение своим правилом.
     */
    private static function preprocessNumbers($text)
    {
        $store = array();
        $text = self::protectTechnicalTokens($text, $store);

        // PIN/PIN-код: цифры читаем по одной.
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(?:PIN|пин)[-\s]*(?:код)?\s+(\d{4,8})(?![\p{L}\p{N}])/ui', function($m) {
            return 'пин ' . self::digitsToText($m[1]);
        }, $text);

        // Частые термины умного дома — по-русски, чтобы Piper не читал их как английские.
        $terms = array(
            '/(?<![\p{L}\p{N}])Wi-?Fi(?![\p{L}\p{N}])/ui' => 'вай фай',
            '/(?<![\p{L}\p{N}])MQTT(?![\p{L}\p{N}])/ui' => 'эм ку ти ти',
            '/(?<![\p{L}\p{N}])HTTPS(?![\p{L}\p{N}])/ui' => 'эйч ти ти пи эс',
            '/(?<![\p{L}\p{N}])HTTP(?![\p{L}\p{N}])/ui' => 'эйч ти ти пи',
            '/(?<![\p{L}\p{N}])USB(?![\p{L}\p{N}])/ui' => 'ю эс би',
            '/(?<![\p{L}\p{N}])HDMI(?![\p{L}\p{N}])/ui' => 'эйч ди эм ай',
            '/(?<![\p{L}\p{N}])API(?![\p{L}\p{N}])/ui' => 'эй пи ай',
            '/(?<![\p{L}\p{N}])URL(?![\p{L}\p{N}])/ui' => 'урл',
            '/(?<![\p{L}\p{N}])JSON(?![\p{L}\p{N}])/ui' => 'джейсон',
            '/(?<![\p{L}\p{N}])PIN(?![\p{L}\p{N}])/ui' => 'пин',
            '/(?<![\p{L}\p{N}])Zigbee(?![\p{L}\p{N}])/ui' => 'зигби',
            '/(?<![\p{L}\p{N}])Telegram(?![\p{L}\p{N}])/ui' => 'телеграм',
            '/(?<![\p{L}\p{N}])Majordomo(?![\p{L}\p{N}])/ui' => 'мажордомо',
        );
        foreach ($terms as $re => $rep) $text = preg_replace($re, $rep, $text);

        // Пробелы как разделитель тысяч: «1 234,56» → «1234,56», «1 234 567» → «1234567».
        $text = preg_replace_callback('/(?<![\d.,])\d{1,3}(?:[ \x{00A0}\x{202F}]\d{3})+(?![\d])/u', function($m) {
            return preg_replace('/[ \x{00A0}\x{202F}]+/u', '', $m[0]);
        }, $text);

        // «~» перед числом — «примерно»: «~86%» → «примерно 86 процентов».
        $text = preg_replace("/[\x7E\x{FF5E}\x{223C}]\s*(?=[+-]?\d)/u", 'примерно ', $text);

        // Составные единицы: число + единица в правильной форме.
        $text = preg_replace_callback('/(\d+(?:[.,]\d+)?)\s*км\s*\/\s*ч/ui', function($m) {
            return self::numberWithUnit($m[1], array('километр', 'километра', 'километров')) . ' в час';
        }, $text);
        $text = preg_replace_callback('/(\d+(?:[.,]\d+)?)\s*м\s*\/\s*с/ui', function($m) {
            return self::numberWithUnit($m[1], array('метр', 'метра', 'метров')) . ' в секунду';
        }, $text);

        // «около +9°C» — родительный падеж после предлога: «около плюс девяти градусов».
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])около\s+([+-]?)(\d+)\s*°\s*[CСcс]/ui', function($m) {
            $sign = $m[1] === '+' ? 'плюс ' : (($m[1] === '-' || $m[1] === '−') ? 'минус ' : '');
            $n = (int)$m[2];
            return 'около ' . $sign . self::numberToTextGenitive($n) . ' ' . self::pluralize($n, array('градуса', 'градусов', 'градусов'));
        }, $text);

        $text = preg_replace_callback('/(?<![\p{L}\p{N}])([+-])?(\d+(?:[.,]\d+)?)\s*°\s*[CСcс]/u', function($m) {
            $sign = $m[1] === '+' ? 'плюс ' : (($m[1] === '-' || $m[1] === '−') ? 'минус ' : '');
            return $sign . self::numberWithUnit($m[2], array('градус', 'градуса', 'градусов'));
        }, $text);

        $text = preg_replace_callback('/(\d+(?:[.,]\d+)?)\s*%/u', function($m) {
            return self::numberWithUnit($m[1], array('процент', 'процента', 'процентов'));
        }, $text);

        $text = preg_replace_callback('/(\d+(?:[.,]\d+)?)\s*мм\s+рт\.?\s*ст\.?/ui', function($m) {
            return self::numberWithUnit($m[1], array('миллиметр', 'миллиметра', 'миллиметров')) . ' ртутного столба';
        }, $text);

        $text = preg_replace_callback('/(\d+(?:[.,]\d+)?)\s*мм\b/u', function($m) {
            return self::numberWithUnit($m[1], array('миллиметр', 'миллиметра', 'миллиметров'));
        }, $text);

        // Валюта и электрические единицы: «1 234,56 ₽», «220 В», «1,5 кВт», «50 Гц».
        $text = preg_replace_callback('/(\d+(?:[.,]\d+)?)\s*(?:₽|руб\.?)(?![а-яёa-z])/ui', function($m) {
            return self::numberWithUnit($m[1], array('рубль', 'рубля', 'рублей'));
        }, $text);
        $elec = array(
            array('кВт', array('киловатт', 'киловатта', 'киловатт')),
            array('МВт', array('мегаватт', 'мегаватта', 'мегаватт')),
            array('мВт', array('милливатт', 'милливатта', 'милливатт')),
            array('Вт', array('ватт', 'ватта', 'ватт')),
            array('кВ', array('киловольт', 'киловольта', 'киловольт')),
            array('мВ', array('милливольт', 'милливольта', 'милливольт')),
            array('В', array('вольт', 'вольта', 'вольт')),
            array('мА', array('миллиампер', 'миллиампера', 'миллиампер')),
            array('А', array('ампер', 'ампера', 'ампер')),
            array('кГц', array('килогерц', 'килогерца', 'килогерц')),
            array('МГц', array('мегагерц', 'мегагерца', 'мегагерц')),
            array('Гц', array('герц', 'герца', 'герц')),
            array('кОм', array('килоом', 'килоома', 'килоом')),
            array('МОм', array('мегаом', 'мегаома', 'мегаом')),
            array('Ом', array('ом', 'ома', 'ом')),
        );
        foreach ($elec as $u) {
            $unit = $u[0]; $forms = $u[1];
            $text = preg_replace_callback('/(\d+(?:[.,]\d+)?)\s*' . preg_quote($unit, '/') . '(?![а-яёa-zA-Z])/u', function($m) use ($forms) {
                return self::numberWithUnit($m[1], $forms);
            }, $text);
        }

        // Миллисекунды, объём данных и таблетки — с правильным родом.
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(\d+(?:[.,]\d+)?)\s*мс(?![а-яёa-z0-9])/ui', function($m) {
            return self::numberWithUnit($m[1], array('миллисекунда', 'миллисекунды', 'миллисекунд'), true);
        }, $text);
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(\d+(?:[.,]\d+)?)\s*ГБ(?![а-яёa-z0-9])/ui', function($m) {
            return self::numberWithUnit($m[1], array('гигабайт', 'гигабайта', 'гигабайт'));
        }, $text);
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(\d+(?:[.,]\d+)?)\s*МБ(?![а-яёa-z0-9])/ui', function($m) {
            return self::numberWithUnit($m[1], array('мегабайт', 'мегабайта', 'мегабайт'));
        }, $text);
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(\d+(?:[.,]\d+)?)\s*КБ(?![а-яёa-z0-9])/ui', function($m) {
            return self::numberWithUnit($m[1], array('килобайт', 'килобайта', 'килобайт'));
        }, $text);
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(\d+(?:[.,]\d+)?)\s+таблетк(а|и|ок)(?![а-яёa-z0-9])/ui', function($m) {
            $forms = array('таблетка', 'таблетки', 'таблеток');
            // forms подбираем по числу, а падеж исходного слова не важен для числительного
            return self::numberWithUnit($m[1], $forms, true);
        }, $text);

        // Секунды и другие короткие единицы: «23 с» → «23 секунды», но «5 с половиной» не трогаем.
        $notSeconds = 'половин|лишн|копейк|чем|учет|учёт|помощ|прицеп|хвост|небольш|утра|вечера|ночи|дня|начала|конца|момента|целью|другой|одной|двумя|тремя|четырьмя|пяти|шести|семи|восьми|девяти|десяти|него|неё|нее|них|тобой|вами|нами|этим|тем|тех|этих|того|сего';
        // «через 1 с» → «через одну секунду» (винительный падеж женского рода).
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(через|за|спустя)\s+(\d+(?:[.,]\d+)?)\s*(с|сек\.?)(?![а-яёa-z0-9])(?!\s*(?:' . $notSeconds . '))/ui', function($m) {
            return $m[1] . ' ' . self::numberWithUnitAccusative($m[2], array('секунда', 'секунды', 'секунд'), array('секунду', 'секунды', 'секунд')) . (substr($m[3], -1) === '.' ? '.' : '');
        }, $text);
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(\d+(?:[.,]\d+)?)\s*(с|сек\.?)(?![а-яёa-z0-9])(?!\s*(?:' . $notSeconds . '))/ui', function($m) {
            return self::numberWithUnit($m[1], array('секунда', 'секунды', 'секунд'), true) . (substr($m[2], -1) === '.' ? '.' : '');
        }, $text);
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(через|за|спустя)\s+(\d+(?:[.,]\d+)?)\s*мин(\.?)(?![а-яёa-z0-9])/ui', function($m) {
            return $m[1] . ' ' . self::numberWithUnitAccusative($m[2], array('минута', 'минуты', 'минут'), array('минуту', 'минуты', 'минут')) . (isset($m[3]) ? $m[3] : '');
        }, $text);
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(\d+(?:[.,]\d+)?)\s*мин(\.?)(?![а-яёa-z0-9])/ui', function($m) {
            return self::numberWithUnit($m[1], array('минута', 'минуты', 'минут'), true) . (isset($m[2]) ? $m[2] : '');
        }, $text);
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(\d+(?:[.,]\d+)?)\s*кг(?![а-яёa-z0-9])/ui', function($m) {
            return self::numberWithUnit($m[1], array('килограмм', 'килограмма', 'килограммов'));
        }, $text);
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(\d+(?:[.,]\d+)?)\s*см(?![а-яёa-z0-9])/ui', function($m) {
            return self::numberWithUnit($m[1], array('сантиметр', 'сантиметра', 'сантиметров'));
        }, $text);
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(\d+(?:[.,]\d+)?)\s*км(?![а-яёa-z0-9\/])/ui', function($m) {
            return self::numberWithUnit($m[1], array('километр', 'километра', 'километров'));
        }, $text);
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(\d+(?:[.,]\d+)?)\s*мл(?![а-яёa-z0-9])/ui', function($m) {
            return self::numberWithUnit($m[1], array('миллилитр', 'миллилитра', 'миллилитров'));
        }, $text);
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(\d+(?:[.,]\d+)?)\s*м(?![а-яёa-z0-9\/])/ui', function($m) {
            return self::numberWithUnit($m[1], array('метр', 'метра', 'метров'));
        }, $text);
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(\d+(?:[.,]\d+)?)\s*л(?![а-яёa-z0-9])/ui', function($m) {
            return self::numberWithUnit($m[1], array('литр', 'литра', 'литров'));
        }, $text);
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(\d+(?:[.,]\d+)?)\s*ч(\.?)(?![а-яёa-z0-9])/ui', function($m) {
            return self::numberWithUnit($m[1], array('час', 'часа', 'часов')) . (isset($m[2]) ? $m[2] : '');
        }, $text);

        // Смещение UTC: «UTC+3» → «по москве». Именно до словаря.
        $tzPos = array(
            0 => 'гринвичу', 1 => 'центральноевропейскому', 2 => 'калининграду',
            3 => 'москве', 4 => 'самаре', 5 => 'екатеринбургу',
            6 => 'омску', 7 => 'красноярску', 8 => 'иркутску',
            9 => 'якутску', 10 => 'владивостоку', 11 => 'магадану', 12 => 'камчатке',
        );
        $tzNeg = array(
            1 => 'азорам', 2 => 'бразилии', 3 => 'аргентине',
            4 => 'нью-йорку', 5 => 'чикаго', 6 => 'денверу',
            7 => 'лос-анджелесу', 8 => 'анкориджу', 9 => 'гавайям',
            10 => 'острову пасхи',
        );
        $text = preg_replace_callback('/\bUTC([+-]\d{1,2})\b/u', function($m) use ($tzPos, $tzNeg) {
            $offset = (int)$m[1];
            if ($offset >= 0 && isset($tzPos[$offset])) return 'по ' . $tzPos[$offset];
            if ($offset < 0 && isset($tzNeg[-$offset])) return 'по ' . $tzNeg[-$offset];
            return 'UTC' . $m[1];
        }, $text);

        // Ведущие нули и одиночный ноль: «007» → «ноль ноль семь», «0» → «ноль».
        $text = preg_replace_callback('/(?<![\d.,])0\d+(?!\d|[.,]\d)/u', function($m) {
            return self::digitsToText($m[0]);
        }, $text);
        $text = preg_replace('/(?<![\d.,])0(?!\d|[.,]\d)/u', 'ноль', $text);

        return self::restoreTechnicalTokens($text, $store);
    }

    public static function preprocessText($text)
    {
        $store = array();
        $text = self::protectTechnicalTokens($text, $store);

        // Числа и единицы — до словаря (preprocessNumbers). Повторный вызов
        // здесь безвреден: шаблоны уже не совпадают.
        $text = self::preprocessNumbers($text);

        // Без числа: «м/с» → «метров в секунду» (если словарь не задал своё).
        $text = preg_replace('/км\s*\/\s*ч/ui', 'километров в час', $text);
        $text = preg_replace('/м\s*\/\s*с/ui', 'метров в секунду', $text);

        // Знак номера: «№5» → «номер 5».
        $text = preg_replace('/\s*№\s*/u', ' номер ', $text);

        // Тире между числами — это диапазон: «5-10» → «от 5 до 10».
        $text = preg_replace('/(\d+(?:[.,]\d+)?)\s*[-–—]\s*(\d+(?:[.,]\d+)?)/u', 'от ${1} до ${2}', $text);

        // «=»: между числами — «равно», иначе — «равняется». Родственные знаки.
        $text = preg_replace('/(\d+(?:[.,]\d+)?)\s*=\s*(\d+(?:[.,]\d+)?)/u', '${1} равно ${2}', $text);
        $text = preg_replace('/\s*=\s*/u', ' равняется ', $text);
        $text = str_replace(array('≠', '≤', '≥'), array(' не равно ', ' меньше или равно ', ' больше или равно '), $text);

        // «+» и «−» перед числом: «+5» → «плюс 5», «-3» → «минус 3».
        // Буква перед знаком («UTC+3», «UTC-5») не трогается — эти смещения
        // разбираются ниже отдельно.
        // Многоточие между числами — тоже диапазон: «1...3» → «от 1 до 3».
        // Знак числа учитывается, чтобы работало «+8…+11».
        $text = preg_replace('/([+-]?\d+(?:[.,]\d+)?)\s*(?:\.{3}|…)\s*([+-]?\d+(?:[.,]\d+)?)/u', 'от ${1} до ${2}', $text);

        // Числа в обороте «от … до …» — в родительном падеже (после всех диапазонов):
        // «от 8 до 11» → «от восьми до одиннадцати», «от +8 до +11» → «от плюс восьми до плюс одиннадцати».
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])от\s+(?:(плюс|минус)\s+)?([+-]?\d+(?:[.,]\d+)?)\s+до\s+(?:(плюс|минус)\s+)?([+-]?\d+(?:[.,]\d+)?)(\s*°)?/u', function($m) {
            $sa = ($m[1] !== '') ? $m[1] . ' ' : '';
            $sb = ($m[3] !== '') ? $m[3] . ' ' : '';
            $out = 'от ' . $sa . self::rangeNumber($m[2]) . ' до ' . $sb . self::rangeNumber($m[4]);
            if (!empty($m[5])) {
                $v = $m[4];
                if (isset($v[0]) && ($v[0] === '+' || $v[0] === '-' || $v[0] === '−')) $v = substr($v, 1);
                $whole = (int)str_replace(',', '.', $v);
                $out .= ' ' . self::pluralize($whole, array('градус', 'градуса', 'градусов'));
            }
            return $out;
        }, $text);

        $text = preg_replace('/(?<![\p{L}])[+]\s*(?=\d)/u', ' плюс ', $text);
        $text = preg_replace('/(?<![\p{L}\p{N}])[-−]\s*(?=\d)/u', ' минус ', $text);

        // «±» разбираем после минуса, чтобы «плюс-минус» не стал диапазоном.
        $text = str_replace('±', ' плюс-минус ', $text);

        // Одиночный «°» без буквы C: «+7°» → «+7 градусов».
        $text = preg_replace_callback('/(\d+(?:[.,]\d+)?)\s*°/u', function($m) {
            return self::numberWithUnit($m[1], array('градус', 'градуса', 'градусов'));
        }, $text);

        // «C»/«С» сразу после числа (без знака градуса): «23C» → «23 градуса».
        // Пробел не допускаем: «23 с» — это секунды, а не градусы.
        $text = preg_replace_callback('/(\d+(?:[.,]\d+)?)[CС](?![\p{L}\p{N}])/u', function($m) {
            return self::numberWithUnit($m[1], array('градус', 'градуса', 'градусов'));
        }, $text);

        $text = preg_replace_callback('/(?<![\d.,])(\d+)[.,](\d+)(?![\d.,])/u', function($m) {
            return self::expandDecimal($m[1] . '.' . $m[2]);
        }, $text);

        $text = preg_replace('/\bUTC(?![-+])/u', 'по гринвичу', $text);
        $text = preg_replace('/\bGMT\b/u', 'по гринвичу', $text);
        $text = preg_replace('/\bMSK\b/u', 'по москве', $text);
        $text = preg_replace('/\bEDT\b/u', 'по нью-йорку', $text);
        $text = preg_replace('/\bEST\b/u', 'по нью-йорку', $text);
        $text = preg_replace('/\bPDT\b/u', 'по лос-анджелесу', $text);
        $text = preg_replace('/\bPST\b/u', 'по лос-анджелесу', $text);
        $text = preg_replace('/\bCDT\b/u', 'по чикаго', $text);
        $text = preg_replace('/\bCST\b/u', 'по чикаго', $text);
        $text = preg_replace('/\bMDT\b/u', 'по денверу', $text);
        $text = preg_replace('/\bMST\b/u', 'по денверу', $text);
        $text = preg_replace('/\bAKDT\b/u', 'по анкориджу', $text);
        $text = preg_replace('/\bAKST\b/u', 'по анкориджу', $text);
        $text = preg_replace('/\bHADT\b/u', 'по гавайям', $text);
        $text = preg_replace('/\bHAST\b/u', 'по гавайям', $text);
        $text = preg_replace('/\bCET\b/u', 'по центральноевропейскому', $text);
        $text = preg_replace('/\bCEST\b/u', 'по центральноевропейскому', $text);
        $text = preg_replace('/\bEET\b/u', 'по восточноевропейскому', $text);
        $text = preg_replace('/\bEEST\b/u', 'по восточноевропейскому', $text);
        $text = preg_replace('/\bBST\b/u', 'по лондону', $text);
        $text = preg_replace('/\bIST\b/u', 'по индии', $text);
        $text = preg_replace('/\bJST\b/u', 'по токио', $text);
        $text = preg_replace('/\bKST\b/u', 'по сеулу', $text);
        $text = preg_replace('/\bAWST\b/u', 'по перту', $text);
        $text = preg_replace('/\bACST\b/u', 'по дарвину', $text);
        $text = preg_replace('/\bAEST\b/u', 'по сиднею', $text);

        // «темп» — заимствование с твёрдым «т»: espeak читает «тʲэмп», правим на «тэмп».
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])темп(а|у|ом|е|ы|ов|ам|ами|ах)?(?![\p{L}\p{N}])/iu', function ($m) {
            $upper = preg_match('/^\p{Lu}/u', $m[0]) ? true : false;
            $suffix = isset($m[1]) ? $m[1] : '';
            return ($upper ? 'Т' : 'т') . 'эмп' . $suffix;
        }, $text);

        // Оставшиеся одиночные целые числа — словами: espeak путает «7»/«ноль»
        // в цифрах, а слова читает предсказуемо и с правильным ударением.
        $text = preg_replace_callback('/(?<![\p{L}\p{N}])(\d+)(?![\p{L}\p{N}])/u', function($m) {
            return self::numberToText((int)$m[1]);
        }, $text);

        // Убираем задвоенные пробелы и пробелы перед знаком препинания.
        $text = preg_replace('/[ \t]+([,.;:!?])/u', '$1', $text);
        $text = trim(preg_replace('/[ \t]{2,}/u', ' ', $text));

        return self::restoreTechnicalTokens($text, $store);
    }

    /**
     * Очистка текста перед синтезом.
     *
     * Piper строит просодию по пунктуации, поэтому знаки препинания сохраняются:
     * прежняя фильтрация [^\p{L}\p{N}\s] выбрасывала всё, и речь становилась
     * монотонной — без пауз между предложениями и без вопросительной интонации.
     * Удаляются только символы, которые несут для движка никакой информации
     * (кавычки, скобки, служебные знаки, управляющие коды).
     */
    public static function cleanText($message)
    {
        return self::stripText(self::preprocessText($message));
    }

    /**
     * Финальная очистка текста: переводы строк, служебные символы, пробелы.
     * Вынесена из cleanText отдельно, чтобы словарь применялся ПОСЛЕ встроенной
     * нормализации чисел и единиц (см. synthesizeToFile): иначе правило
     * «м/с → метров в секунду» перехватывает «1,5 м/с» и ломает склонение.
     */
    private static function stripText($text)
    {
        $clean = str_replace(array("\r\n", "\r", "\n", "\t"), ' ', (string)$text);
        $clean = preg_replace('/[^\p{L}\p{N}\s.,!?;:\x{2013}\x{2014}\x{2019}\x{201C}\x{201D}\x{2026}()-]/u', ' ', $clean);
        $clean = preg_replace('/\s+/u', ' ', $clean);
        $clean = trim($clean);
        return self::normalizePunctuation($clean);
    }

    /**
     * Приводим знаки препинания к виду, который понимает наш разбор пауз:
     * многоточие оставляем одним символом «…» (его пауза настраивается
     * отдельно), скобки превращаем в паузы-запятые, короткий дефис с
     * пробелами — в тире. Для однопроходного espeak многоточие потом
     * разворачивается в запятую/точку в ellipsisForSpeech().
     */
    private static function normalizePunctuation($text)
    {
        $text = (string)$text;
        // Многоточие — один символ «…»; его пауза задаётся PAUSE_ELLIPSIS.
        $text = preg_replace('/(?:\.{3,}|…)+/u', '…', $text);
        $text = preg_replace('/\s+…/u', '…', $text);
        // Скобки espeak игнорирует — превращаем в паузы-запятые.
        $text = str_replace(array('(', ')'), ', ', $text);
        // Тире с пробелами по краям: espeak понимает «—» как паузу.
        $text = preg_replace('/(?<=\s)[-–—](?=\s)/u', '—', $text);
        // Пробелы перед знаками и дубли запятых после скобок/многоточий.
        for ($i = 0; $i < 2; $i++) {
            $text = preg_replace('/\s+([,.;:!?…])/u', '$1', $text);
            $text = preg_replace('/,\s*,+/u', ',', $text);
            $text = preg_replace('/,\s*([.!?;:…])/u', '$1', $text);
        }
        $text = preg_replace('/…\s*,+\s*/u', '… ', $text);
        $text = preg_replace('/([.!?;:])\s*,+\s*/u', '$1 ', $text);
        $text = preg_replace('/\s*([—–-])\s*,+\s*/u', ' $1 ', $text);
        $text = preg_replace('/([!?])\1+/u', '$1', $text);
        $text = preg_replace('/^[,\s]+/u', '', $text);
        $text = preg_replace('/,\s*$/u', '.', $text);
        return trim(preg_replace('/[ \t]{2,}/u', ' ', $text));
    }

    /** Многоточие для однопроходного синтеза (терминалы, удалённый сервер): «…» → запятая/точка. */
    public static function ellipsisForSpeech($text)
    {
        $text = preg_replace('/(?:\.{3,}|…)+/u', '…', (string)$text);
        return preg_replace_callback('/…(\s*)([^\s]?)/u', function($m) {
            $next = isset($m[2]) ? $m[2] : '';
            if ($next === '') return '.';
            if (preg_match('/^\p{Ll}/u', $next)) return ', ' . $next;
            if (preg_match('/^[?!.,;:]/u', $next)) return $next;
            return '. ' . $next;
        }, $text);
    }

    /** Значение паузы из настроек: непустое число в пределах [0, $max], по умолчанию — $default. */
    private function sanitizePause($value, $default = 0.0, $max = 2.0)
    {
        $v = trim((string)$value);
        if ($v === '' || !is_numeric($v)) $v = $default;
        return sprintf('%.2f', max(0.0, min($max, (float)$v)));
    }

    /** Настраиваемые паузы между сегментами (секунды). */
    private function getSpeechPauses()
    {
        return array(
            'sentence' => (float)$this->sanitizePause(isset($this->config['SENTENCE_SILENCE']) ? $this->config['SENTENCE_SILENCE'] : '0.15', 0.15, 2.0),
            'comma'    => (float)$this->sanitizePause(isset($this->config['PAUSE_COMMA']) ? $this->config['PAUSE_COMMA'] : '0.10', 0.10, 1.5),
            'colon'    => (float)$this->sanitizePause(isset($this->config['PAUSE_COLON']) ? $this->config['PAUSE_COLON'] : '0.16', 0.16, 1.5),
            'dash'     => (float)$this->sanitizePause(isset($this->config['PAUSE_DASH']) ? $this->config['PAUSE_DASH'] : '0.22', 0.22, 2.0),
            'ellipsis' => (float)$this->sanitizePause(isset($this->config['PAUSE_ELLIPSIS']) ? $this->config['PAUSE_ELLIPSIS'] : '0.35', 0.35, 2.0),
        );
    }

    /**
     * Разбивает текст на предложения по знакам конца.
     * Используется только в удалённом режиме, где сервер не умеет sentence_silence.
     */
    private function splitSentences($text)
    {
        $parts = preg_split('/(?<=[.!?…])\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        if (!is_array($parts)) {
            return array($text);
        }
        $parts = array_values(array_filter(array_map('trim', $parts), function($p) {
            return $p !== '';
        }));
        return count($parts) > 0 ? $parts : array($text);
    }

    private function requestRemoteSynthesis($text, $path)
    {
        $addr = $this->getRemoteAddr();
        // Сервер piper1-gpl принимает length_w_scale, а не noise_w: имя noise_w
        // он молча игнорирует, и ширина фонем оставалась на значении по умолчанию.
        $payload = json_encode(array(
            'text' => $text,
            'voice' => $this->config['MODEL'],
            'length_scale' => (float)$this->config['LENGTH_SCALE'],
            'noise_scale' => 0.667,
            'length_w_scale' => 0.8,
        ));
        CreateDir(dirname($path));
        $fp = @fopen($path, 'w');
        if ($fp === false) {
            if (function_exists('DebMes')) DebMes("piper_tts: cannot open $path for writing", 'piper_tts');
            return false;
        }
        $ch = curl_init("http://$addr/");
        curl_setopt_array($ch, array(
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
            CURLOPT_RETURNTRANSFER => false,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT => 120,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_FILE => $fp,
        ));
        $res = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
        fclose($fp);
        if ($res === false && function_exists('DebMes')) {
            DebMes("piper_tts: remote synthesis failed: $err", 'piper_tts');
        }
        return $res !== false && file_exists($path) && filesize($path) > 0;
    }

    /**
     * Удалённый сервер не поддерживает паузу между предложениями (это аргумент
     * его запуска, а не поле JSON-запроса), поэтому пауза собирается локально:
     * предложения синтезируются по отдельности и склеиваются тишиной нужной
     * длины. Наивная отправка sentence_silence в payload не давала ничего.
     */
    private function synthesizeRemoteWithSilence($text, $path)
    {
        $text = self::ellipsisForSpeech($text);
        $silence = (float)$this->config['SENTENCE_SILENCE'];
        $sentences = $this->splitSentences($text);

        if ($silence <= 0 || count($sentences) < 2) {
            return $this->requestRemoteSynthesis($text, $path);
        }

        $workDir = $path . '.parts';
        CreateDir($workDir);
        $parts = array();
        $ok = true;
        foreach ($sentences as $i => $sentence) {
            $partFile = $workDir . '/part' . $i . '.wav';
            if (!$this->requestRemoteSynthesis($sentence, $partFile)) {
                $ok = false;
                break;
            }
            $parts[] = $partFile;
        }

        if (!$ok || count($parts) < 2) {
            $this->removeDir($workDir);
            return $this->requestRemoteSynthesis($text, $path);
        }

        $gap = $workDir . '/gap.wav';
        $samples = (int)round(22050 * $silence);
        exec('ffmpeg -y -f lavfi -i anullsrc=r=22050:cl=mono -t ' .
            escapeshellarg((string)$silence) . ' -c:a pcm_s16le ' . escapeshellarg($gap) . ' 2>/dev/null');
        if (!file_exists($gap)) {
            $this->removeDir($workDir);
            return $this->requestRemoteSynthesis($text, $path);
        }

        $listFile = $workDir . '/concat.txt';
        $lines = '';
        foreach ($parts as $partFile) {
            $lines .= "file '" . str_replace("'", "'\\''", $partFile) . "'\n";
        }
        // Пауза добавляется между предложениями, но не после последнего.
        for ($i = 0; $i < count($parts) - 1; $i++) {
            $lines .= "file '" . str_replace("'", "'\\''", $gap) . "'\n";
        }
        file_put_contents($listFile, $lines);

        exec('ffmpeg -y -f concat -safe 0 -i ' . escapeshellarg($listFile) .
            ' -c copy ' . escapeshellarg($path) . ' 2>/dev/null');
        $this->removeDir($workDir);

        if (file_exists($path) && filesize($path) > 0) {
            return true;
        }
        return $this->requestRemoteSynthesis($text, $path);
    }

    private function removeDir($dir)
    {
        if (!is_dir($dir)) return;
        foreach (glob($dir . '/*') as $f) {
            if (is_file($f)) @unlink($f);
        }
        @rmdir($dir);
    }

    /**
     * Пауза перед началом фразы. Без неё первые миллисекунды WAV теряются на
     * стороне проигрывателя: файл стартует, но начало уже проигнорировано.
     * Настраивается строкой LEAD_SILENCE в таблице settings, 0 отключает.
     */
    private function getLeadSilence()
    {
        if (isset($this->config['LEAD_SILENCE']) && trim((string)$this->config['LEAD_SILENCE']) !== '') {
            return max(0.0, min(5.0, (float)$this->config['LEAD_SILENCE']));
        }
        return 1.0;
    }

    // ------------------------------------------------------------------
    // Словарь произношения (таблица piper_dict, lib/dictionary.php)
    // ------------------------------------------------------------------

    function dbInstall($data = '')
    {
        $data = <<<EOD
 piper_dict: ID int(10) unsigned NOT NULL auto_increment
 piper_dict: LANG varchar(16) NOT NULL DEFAULT 'ru'
 piper_dict: MATCH_TYPE varchar(10) NOT NULL DEFAULT 'word'
 piper_dict: PATTERN varchar(255) NOT NULL DEFAULT ''
 piper_dict: REPLACEMENT varchar(255) NOT NULL DEFAULT ''
 piper_dict: CASE_SENSITIVE int(3) NOT NULL DEFAULT 0
 piper_dict: ACTIVE int(3) NOT NULL DEFAULT 1
 piper_dict: PRIORITY int(10) NOT NULL DEFAULT 0
 piper_dict: NOTE varchar(255) NOT NULL DEFAULT ''
 piper_dict: UPDATED datetime
 piper_dict: INDEX (LANG)
EOD;
        parent::dbInstall($data);
    }

    /**
     * Таблица словаря: модуль мог обновиться без повторной установки — тогда
     * создаём/дополняем её здесь, один раз за запрос. Проверяем и фактически:
     * DB_VERSION мог быть записан старой версией, где таблица называлась иначе
     * (piper_tts_rules), из-за чего правила «пропадали».
     */
    private function ensureDictTable()
    {
        static $done = false;
        if ($done) return true;
        if (!function_exists('SQLSelect')) return false;
        $need = !isset($this->config['DB_VERSION']) || $this->config['DB_VERSION'] !== self::DB_VERSION
            || !$this->dictTableExists('piper_dict');
        if ($need) {
            try {
                $this->dbInstall('');
            } catch (Throwable $e) {
                $this->log('dbInstall: ' . $e->getMessage());
                return false;
            }
            try {
                $this->migrateLegacyDictRules();
            } catch (Throwable $e) {
                $this->log('dict migrate: ' . $e->getMessage());
            }
            try {
                $this->seedDefaultDictRules();
            } catch (Throwable $e) {
                $this->log('dict seed: ' . $e->getMessage());
            }
            $this->config['DB_VERSION'] = self::DB_VERSION;
            if (method_exists($this, 'saveConfig')) $this->saveConfig();
        }
        $done = true;
        return true;
    }

    /** Есть ли таблица. SHOW TABLES не ошибается на отсутствующей, в отличие от SELECT. */
    private function dictTableExists($name)
    {
        try {
            $r = SQLSelect("SHOW TABLES LIKE '" . DBSafe($name) . "'");
        } catch (Throwable $e) {
            return false;
        }
        return !empty($r);
    }

    /**
     * Правила из старой таблицы piper_tts_rules (до переименования в piper_dict,
     * ещё без LANG) переносим, если piper_dict пуста. Старую таблицу не трогаем.
     */
    private function migrateLegacyDictRules()
    {
        if (!$this->dictTableExists('piper_tts_rules') || !$this->dictTableExists('piper_dict')) return;
        try {
            $c = SQLSelectOne('SELECT COUNT(*) AS CNT FROM piper_dict');
        } catch (Throwable $e) {
            return;
        }
        if (!empty($c['CNT'])) return;
        try {
            $rows = SQLSelect('SELECT * FROM piper_tts_rules ORDER BY PRIORITY, ID');
        } catch (Throwable $e) {
            return;
        }
        if (!is_array($rows) || !$rows) return;
        $n = 0;
        foreach ($rows as $r) {
            $rec = array(
                'LANG' => 'ru',
                'MATCH_TYPE' => isset($r['MATCH_TYPE']) ? $r['MATCH_TYPE'] : 'word',
                'PATTERN' => isset($r['PATTERN']) ? $r['PATTERN'] : '',
                'REPLACEMENT' => isset($r['REPLACEMENT']) ? $r['REPLACEMENT'] : '',
                'CASE_SENSITIVE' => (int)(isset($r['CASE_SENSITIVE']) ? $r['CASE_SENSITIVE'] : 0),
                'ACTIVE' => (int)(isset($r['ACTIVE']) ? $r['ACTIVE'] : 1),
                'PRIORITY' => (int)(isset($r['PRIORITY']) ? $r['PRIORITY'] : 0),
                'NOTE' => isset($r['NOTE']) ? $r['NOTE'] : '',
                'UPDATED' => date('Y-m-d H:i:s'),
            );
            SQLInsert('piper_dict', $rec);
            $n++;
        }
        if ($n) $this->log('dict: перенесено из piper_tts_rules: ' . $n);
    }

    /**
     * Примеры правил словаря, создаваемые при первой установке таблицы (только
     * если она пуста). Строка: PATTERN, REPLACEMENT, MATCH_TYPE, CASE_SENSITIVE,
     * ACTIVE, LANG, NOTE — как в экспорте словаря.
     */
    private static function defaultDictRules()
    {
        return array(
            array('км/ч', 'километров в час', 'text', 0, 1, 'ru', ''),
            array('м/с', 'метров в секунду', 'text', 0, 1, 'ru', ''),
            array('UTC', 'по гринвичу', 'word', 0, 1, 'ru', ''),
            array('GMT', 'по гринвичу', 'word', 0, 1, 'ru', ''),
            array('MSK', 'по москве', 'word', 0, 1, 'ru', ''),
            array('EDT', 'по нью-йорку', 'word', 0, 1, 'ru', ''),
            array('EST', 'по нью-йорку', 'word', 0, 1, 'ru', ''),
            array('PDT', 'по лос-анджелесу', 'word', 0, 1, 'ru', ''),
            array('PST', 'по лос-анджелесу', 'word', 0, 1, 'ru', ''),
            array('CDT', 'по чикаго', 'word', 0, 1, 'ru', ''),
            array('CST', 'по чикаго', 'word', 0, 1, 'ru', ''),
            array('MDT', 'по денверу', 'word', 0, 1, 'ru', ''),
            array('MST', 'по денверу', 'word', 0, 1, 'ru', ''),
            array('AKDT', 'по анкориджу', 'word', 0, 1, 'ru', ''),
            array('AKST', 'по анкориджу', 'word', 0, 1, 'ru', ''),
            array('HADT', 'по гавайям', 'word', 0, 1, 'ru', ''),
            array('HAST', 'по гавайям', 'word', 0, 1, 'ru', ''),
            array('CET', 'по центральноевропейскому', 'word', 0, 1, 'ru', ''),
            array('CEST', 'по центральноевропейскому', 'word', 0, 1, 'ru', ''),
            array('EET', 'по восточноевропейскому', 'word', 0, 1, 'ru', ''),
            array('EEST', 'по восточноевропейскому', 'word', 0, 1, 'ru', ''),
            array('BST', 'по лондону', 'word', 0, 1, 'ru', ''),
            array('IST', 'по индии', 'word', 0, 1, 'ru', ''),
            array('JST', 'по токио', 'word', 0, 1, 'ru', ''),
            array('KST', 'по сеулу', 'word', 0, 1, 'ru', ''),
            array('AWST', 'по перту', 'word', 0, 1, 'ru', ''),
            array('ACST', 'по дарвину', 'word', 0, 1, 'ru', ''),
            array('AEST', 'по сиднею', 'word', 0, 1, 'ru', ''),
            array('*', '', 'text', 0, 1, 'ru', ''),
            array('#', '', 'text', 0, 1, 'ru', ''),
            array('@', '', 'text', 0, 1, 'ru', ''),
            array('$', '', 'text', 0, 1, 'ru', ''),
            array('^', '', 'text', 0, 1, 'ru', ''),
            array('&', '', 'text', 0, 1, 'ru', ''),
            array('\\', '', 'text', 0, 1, 'ru', ''),
            array('/', '', 'text', 0, 1, 'ru', ''),
            array('|', '', 'text', 0, 1, 'ru', ''),
            array('_', '', 'text', 0, 1, 'ru', ''),
            array('"', '', 'text', 0, 1, 'ru', ''),
            array('«', '', 'text', 0, 1, 'ru', ''),
            array('»', '', 'text', 0, 1, 'ru', ''),
            array('<', '', 'text', 0, 1, 'ru', ''),
            array('>', '', 'text', 0, 1, 'ru', ''),
            array('[', '', 'text', 0, 1, 'ru', ''),
            array(']', '', 'text', 0, 1, 'ru', ''),
            array('{', '', 'text', 0, 1, 'ru', ''),
            array('}', '', 'text', 0, 1, 'ru', ''),
            array('МСК', 'по москве', 'word', 0, 1, 'ru', ''),
        );
    }

    /**
     * Заполняет пустую таблицу словаря примерами (первая установка). Существующие
     * правила не трогает: при непустой таблице сразу выходит.
     */
    private function seedDefaultDictRules()
    {
        if (!$this->dictTableExists('piper_dict')) return;
        try {
            $c = SQLSelectOne('SELECT COUNT(*) AS CNT FROM piper_dict');
        } catch (Throwable $e) {
            return;
        }
        if (!empty($c['CNT'])) return;
        $now = date('Y-m-d H:i:s');
        $prio = 0;
        $n = 0;
        foreach (self::defaultDictRules() as $r) {
            $rec = array(
                'LANG' => $r[5],
                'MATCH_TYPE' => $r[2],
                'PATTERN' => $r[0],
                'REPLACEMENT' => $r[1],
                'CASE_SENSITIVE' => (int)$r[3],
                'ACTIVE' => (int)$r[4],
                'PRIORITY' => $prio++,
                'NOTE' => $r[6],
                'UPDATED' => $now,
            );
            try {
                SQLInsert('piper_dict', $rec);
                $n++;
            } catch (Throwable $e) {
                $this->log('dict seed: ' . $e->getMessage());
            }
        }
        if ($n) $this->log('dict: добавлено примеров правил: ' . $n);
    }


    /** Языки, для которых есть вкладка словаря. */
    public static function dictRulesLanguages()
    {
        return array('ru');
    }

    /** Язык текущего голоса — префикс имени модели (ru_RU-irina-medium → ru). */
    private function dictLang()
    {
        $b = basename((string)$this->config['MODEL'], '.onnx');
        if (preg_match('/^([a-z]{2,8})[_-]/i', $b, $m)) {
            return strtolower($m[1]);
        }
        return 'ru';
    }

    /** Все правила (для вкладки) или только включённые для языка $lang — по порядку применения. */
    private function loadDictRules($lang = null, $activeOnly = false)
    {
        if (!$this->ensureDictTable()) return array();
        $w = array();
        if ($lang !== null) $w[] = "(LANG='" . DBSafe($lang) . "' OR LANG='')";
        if ($activeOnly) $w[] = 'ACTIVE=1';
        try {
            $rows = SQLSelect('SELECT * FROM piper_dict' . ($w ? ' WHERE ' . implode(' AND ', $w) : '') . ' ORDER BY PRIORITY, ID');
        } catch (Throwable $e) {
            $this->log('dict: ' . $e->getMessage());
            return array();
        }
        return is_array($rows) ? $rows : array();
    }

    /** Включённые правила для языка текущего голоса (на время запроса — из памяти). */
    private $dictCache = null;

    private function activeDictRules()
    {
        if ($this->dictCache === null) {
            $lang = $this->dictLang();
            if (!in_array($lang, self::dictRulesLanguages(), true)) {
                $this->dictCache = array();
            } else {
                $this->dictCache = $this->loadDictRules($lang, true);
            }
        }
        return $this->dictCache;
    }

    /** Правила словаря — перед очисткой и синтезом: ими можно перекрыть чтение. */
    private function applyDictionaryRules($text, &$hits = null)
    {
        $rules = $this->activeDictRules();
        $hits = array();
        return $rules ? PiperDictionary::apply($text, $rules, $hits) : $text;
    }

    /**
     * Значения со страницы настроек для кнопок «Проверить»/«Разбор»: голос и
     * параметры синтеза могут быть ещё не сохранены, но тест должен их учесть.
     */
    private function applyTestOverrides()
    {
        if (($v = gr('model')) !== '') $this->config['MODEL'] = $v;
        if (($v = gr('length_scale')) !== '') $this->config['LENGTH_SCALE'] = $v;
        if (($v = gr('sentence_silence')) !== '') $this->config['SENTENCE_SILENCE'] = $v;
        if (($v = gr('pause_comma')) !== '') $this->config['PAUSE_COMMA'] = $v;
        if (($v = gr('pause_colon')) !== '') $this->config['PAUSE_COLON'] = $v;
        if (($v = gr('pause_dash')) !== '') $this->config['PAUSE_DASH'] = $v;
        if (($v = gr('pause_ellipsis')) !== '') $this->config['PAUSE_ELLIPSIS'] = $v;
        if (($v = gr('lead_silence')) !== '') $this->config['LEAD_SILENCE'] = $v;
    }

    /**
     * «Разбор» фразы для вкладки «Словарь»: какие свои правила сработали и как
     * фраза будет прочитана — с учётом очистки и автозамен чисел и единиц.
     * Возвращает структуру для JSON (piperExplainRender в dictionary.html).
     */
    private function explainText($text)
    {
        $hits = array();
        // Числа и единицы — до словаря (как в synthesizeToFile): иначе правила
        // «м/с → метров в секунду» и «UTC → по гринвичу» перехватывают числа и
        // знак смещения («UTC+3») и ломают их правильное чтение. Остальные
        // правила (диапазоны, знаки, часовые пояса без смещения) — после словаря.
        $base = self::preprocessNumbers($text);
        $after = $this->applyDictionaryRules($base, $hits);
        $byId = array();
        foreach ($this->activeDictRules() as $r) $byId[(int)$r['ID']] = $r;
        $fired = array();
        foreach ($hits as $id => $n) {
            if (!isset($byId[$id])) continue;
            $fired[] = array(
                'id' => (int)$id,
                'pattern' => (string)$byId[$id]['PATTERN'],
                'replacement' => (string)$byId[$id]['REPLACEMENT'],
                'type' => (string)$byId[$id]['MATCH_TYPE'],
                'count' => (int)$n,
            );
        }
        $clean = self::cleanText($after);
        $chunks = array();
        if ($clean !== '') {
            foreach ($this->splitSentences($clean) as $c) {
                $chunks[] = array('text' => $c);
            }
        }
        return array(
            'ok' => true,
            'original' => (string)$text,
            'base' => $base,
            'user' => $after,
            'rules' => $fired,
            'chunks' => $chunks,
        );
    }

    private function dictRuleRow($r)
    {
        return array(
            'id' => (int)$r['ID'],
            'lang' => (string)$r['LANG'],
            'type' => (string)$r['MATCH_TYPE'],
            'pattern' => (string)$r['PATTERN'],
            'replacement' => (string)$r['REPLACEMENT'],
            'cs' => (int)$r['CASE_SENSITIVE'] === 1,
            'active' => (int)$r['ACTIVE'] === 1,
            'note' => (string)$r['NOTE'],
            'valid' => PiperDictionary::validate($r['MATCH_TYPE'], $r['PATTERN'], $r['REPLACEMENT']) === null,
        );
    }

    /** Разбор текста из запроса в base64url (адресная строка ломает UTF-8). */
    private function grB64($name)
    {
        $v = strtr((string)gr($name, ''), '-_', '+/');
        $pad = strlen($v) % 4;
        if ($pad) $v .= str_repeat('=', 4 - $pad);
        $d = base64_decode($v, true);
        return $d === false ? '' : $d;
    }

    /** Поле формы в base64url → UTF-8 текст; не base64 — пустая строка. */
    private static function grText($name)
    {
        $v = (string)gr($name);
        if ($v === '') return '';
        if (!preg_match('/^[A-Za-z0-9_-]+$/', $v)) return '';
        $d = base64_decode(strtr($v, '-_', '+/'), true);
        return ($d !== false && preg_match('//u', $d)) ? $d : '';
    }

    /** Команды JSON вкладки «Словарь» (AJAX из шаблона dictionary.html). */
    private function rulesCommand($cmd)
    {
        if (!$this->ensureDictTable()) return array('ok' => false, 'error' => $this->t('PIPER_TTS_ERR_NO_DICT_TABLE', 'нет таблицы piper_dict'));
        $id = (int)gr('id');
        $rec = $id > 0 ? SQLSelectOne('SELECT * FROM piper_dict WHERE ID=' . $id) : array();
        if ($id > 0 && !$rec && $cmd != 'rules_list' && $cmd != 'rule_save') return array('ok' => false, 'error' => $this->t('PIPER_TTS_ERR_RULE_NOT_FOUND', 'правило не найдено'));
        switch ($cmd) {
            case 'rule_save':
                $type = (string)gr('type');
                if (!in_array($type, PiperDictionary::types(), true)) $type = 'word';
                list($pattern, $replacement) = PiperDictionary::normalize($type, self::grText('p'), self::grText('r'));
                $err = PiperDictionary::validate($type, $pattern, $replacement);
                if ($err !== null) return array('ok' => false, 'error' => $err);
                $lang = (string)gr('lang');
                if (!in_array($lang, self::dictRulesLanguages(), true)) $lang = 'ru';
                $dup = SQLSelectOne("SELECT ID FROM piper_dict WHERE LANG='" . DBSafe($lang) . "' AND MATCH_TYPE='" . DBSafe($type) .
                    "' AND BINARY PATTERN='" . DBSafe($pattern) . "' AND ID<>" . $id);
                if ($dup) return array('ok' => false, 'error' => $this->t('PIPER_TTS_ERR_RULE_EXISTS', 'такое правило уже есть'));
                $r = $rec ? $rec : array();
                $r['LANG'] = $lang;
                $r['MATCH_TYPE'] = $type;
                $r['PATTERN'] = $pattern;
                $r['REPLACEMENT'] = $replacement;
                $r['CASE_SENSITIVE'] = gr('cs') ? 1 : 0;
                $r['NOTE'] = PiperDictionary::clean(self::grText('n'));
                $r['UPDATED'] = date('Y-m-d H:i:s');
                if ($rec) {
                    SQLUpdate('piper_dict', $r);
                } else {
                    $max = SQLSelectOne('SELECT MAX(PRIORITY) AS M FROM piper_dict');
                    $r['PRIORITY'] = (isset($max['M']) ? (int)$max['M'] : 0) + 10;
                    $r['ACTIVE'] = 1;
                    $r['ID'] = SQLInsert('piper_dict', $r);
                }
                break;
            case 'rule_delete':
                SQLExec('DELETE FROM piper_dict WHERE ID=' . $id);
                break;
            case 'rule_toggle':
                $rec['ACTIVE'] = gr('active') ? 1 : 0;
                SQLUpdate('piper_dict', $rec);
                break;
            case 'rule_move':
                // Порядок применения: меняемся местами с соседом сверху/снизу.
                $all = $this->loadDictRules();
                foreach ($all as $k => $r) {
                    $all[$k]['PRIORITY'] = ($k + 1) * 10;
                }
                foreach ($all as $k => $r) {
                    if ((int)$r['ID'] !== $id) continue;
                    $j = gr('dir') === 'up' ? $k - 1 : $k + 1;
                    if (isset($all[$j])) {
                        $t = $all[$k]['PRIORITY'];
                        $all[$k]['PRIORITY'] = $all[$j]['PRIORITY'];
                        $all[$j]['PRIORITY'] = $t;
                    }
                    break;
                }
                foreach ($all as $r) SQLExec('UPDATE piper_dict SET PRIORITY=' . (int)$r['PRIORITY'] . ' WHERE ID=' . (int)$r['ID']);
                break;
        }
        $rules = array();
        foreach ($this->loadDictRules() as $r) $rules[] = $this->dictRuleRow($r);
        return array('ok' => true, 'rules' => $rules);
    }

    /** Импорт файла словаря (форма вкладки «Словарь»): строка параметров для возврата. */
    private function importDict()
    {
        $b64 = function ($s) { return rtrim(strtr(base64_encode($s), '+/', '-_'), '='); };
        $f = isset($_FILES['dict_file']) ? $_FILES['dict_file'] : null;
        if (!$f || !empty($f['error']) || !is_uploaded_file($f['tmp_name'])) {
            return 'imported=0&ifail=' . $b64($this->t('PIPER_TTS_ERR_FILE_NOT_RECEIVED', 'файл не получен'));
        }
        if ($f['size'] > 2 * 1048576) return 'imported=0&ifail=' . $b64($this->t('PIPER_TTS_ERR_FILE_TOO_BIG', 'файл больше 2 МБ'));
        if (!$this->ensureDictTable()) return 'imported=0&ifail=' . $b64($this->t('PIPER_TTS_ERR_NO_DICT_TABLE', 'нет таблицы piper_dict'));
        list($rules, $errors) = PiperDictionary::parse((string)file_get_contents($f['tmp_name']), $this->dictLang());
        if (gr('import_mode') === 'replace') {
            if (!$rules) return 'imported=0&ifail=' . $b64($this->t('PIPER_TTS_ERR_NO_RULES_REPLACE', 'в файле нет правил — замена отменена'));
            SQLExec('DELETE FROM piper_dict');
        }
        $have = array();
        foreach ($this->loadDictRules() as $r) $have[$r['LANG'] . "\x1F" . $r['MATCH_TYPE'] . "\x1F" . $r['PATTERN']] = true;
        $max = SQLSelectOne('SELECT MAX(PRIORITY) AS M FROM piper_dict');
        $prio = isset($max['M']) ? (int)$max['M'] : 0;
        $added = 0;
        $skipped = 0;
        foreach ($rules as $r) {
            $k = $r['LANG'] . "\x1F" . $r['MATCH_TYPE'] . "\x1F" . $r['PATTERN'];
            if (isset($have[$k])) { $skipped++; continue; }
            $have[$k] = true;
            $prio += 10;
            $r['PRIORITY'] = $prio;
            $r['UPDATED'] = date('Y-m-d H:i:s');
            SQLInsert('piper_dict', $r);
            $added++;
        }
        $this->log("dict import: added $added, skipped $skipped, errors " . count($errors));
        return 'imported=' . $added . '&skipped=' . $skipped . ($errors ? '&ierr=' . $b64(implode("\n", array_slice($errors, 0, 20))) : '');
    }

    /** Запуск локального Piper для одного фрагмента текста. */
    private function runPiperLocal($text, $outPath, $sentenceSilence = null, &$error = '')
    {
        $bin = method_exists($this, 'piperBinary') ? $this->piperBinary() : $this->config['PIPER_BIN'];
        $model = $this->config['MODEL'];
        $ls = $this->config['LENGTH_SCALE'];
        $ss = $sentenceSilence !== null ? $sentenceSilence : $this->config['SENTENCE_SILENCE'];
        if (!is_file($model)) {
            $this->log('model file not found: ' . $model . ' (MODELS_DIR=' . $this->config['MODELS_DIR'] . ')');
        }
        $cmd = 'printf %s ' . escapeshellarg($text) . ' | ' .
            escapeshellarg($bin) .
            ' --model ' . escapeshellarg($model) .
            ' --length-scale ' . escapeshellarg($ls) .
            ' --sentence-silence ' . escapeshellarg($ss) .
            ' --noise-scale 0.667 --noise-w 0.8' .
            ' --output-file ' . escapeshellarg($outPath);
        $out = array();
        exec($cmd . ' 2>&1', $out, $ret);
        $error = trim(implode(' ', $out));
        return ($ret === 0 && file_exists($outPath) && filesize($outPath) > 0);
    }

    /**
     * Интонация по знаку в конце предложения: Piper/espeak почти не меняет
     * мелодику от ?/!, поэтому поднимаем тон в конце вопроса и чуть выше/громче
     * делаем восклицание (rubberband с сохранением формант).
     */
    private function applyIntonationToWav($wav, $kind)
    {
        if (!$this->haveTool('ffmpeg') || !$this->haveTool('ffprobe')) return false;
        $dur = (float)trim((string)@shell_exec('ffprobe -v error -show_entries format=duration -of csv=p=0 ' . escapeshellarg($wav) . ' 2>/dev/null'));
        if ($dur <= 0.05) return false;
        $rate = (int)trim((string)@shell_exec('ffprobe -v error -select_streams a:0 -show_entries stream=sample_rate -of csv=p=0 ' . escapeshellarg($wav) . ' 2>/dev/null'));
        if ($rate <= 0) $rate = 22050;
        $tmp = $wav . '.inton.wav';
        if ($kind === 'question') {
            $tail = min(0.85, max(0.35, $dur * 0.5));
            $start = $dur - $tail;
            if ($start < 0.12) {
                $filter = '[0:a]rubberband=pitch=1.05:formant=preserved[out]';
            } else {
                $filter = '[0:a]atrim=start=0:end=' . sprintf('%.3f', $start) . ',asetpts=PTS-STARTPTS[head];' .
                    '[0:a]atrim=start=' . sprintf('%.3f', $start) . ',asetpts=PTS-STARTPTS,rubberband=pitch=1.08:formant=preserved[tail];' .
                    '[head][tail]acrossfade=d=0.035:c1=tri:c2=tri[out]';
            }
        } else {
            $filter = '[0:a]rubberband=pitch=1.06:formant=preserved,volume=1.15[out]';
        }
        $cmd = 'ffmpeg -y -i ' . escapeshellarg($wav) . ' -filter_complex ' . escapeshellarg($filter) .
            ' -map "[out]" -ar ' . $rate . ' -ac 1 -f wav -c:a pcm_s16le ' . escapeshellarg($tmp) . ' 2>&1';
        $out = array();
        exec($cmd, $out, $ret);
        if ($ret === 0 && file_exists($tmp) && filesize($tmp) > 0 && @rename($tmp, $wav)) {
            return true;
        }
        @unlink($tmp);
        return false;
    }

    /** Интент сегмента по знаку в конце (для ?/! — лёгкий подъём/громкость). */
    private static function segmentIntent($text)
    {
        $t = rtrim((string)$text);
        if ($t === '') return '';
        $last = substr($t, -1);
        if ($last === '?' || preg_match('/\?[.!…]*$/u', $t)) return 'question';
        if ($last === '!' || preg_match('/![.!…]*$/u', $t)) return 'exclaim';
        return '';
    }

    /**
     * Текст → сегменты по границам предложений и внутренним паузам.
     * Каждый сегмент синтезируется отдельно, а паузы между ними берутся из
     * настроек (кому-то нравится длиннее после запятой, кому-то после тире).
     */
    private function splitSpeechSegments($text)
    {
        $text = trim((string)$text);
        if ($text === '') return array();
        $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
        if (!is_array($chars)) return array(array('text' => $text, 'pause' => 'sentence', 'intent' => self::segmentIntent($text)));

        // 1. Делим на предложения: после . ! ? и после многоточия.
        $sentences = array();
        $buf = '';
        $n = count($chars);
        for ($i = 0; $i < $n; $i++) {
            $ch = $chars[$i];
            $buf .= $ch;
            $boundary = false;
            if ($ch === '?' || $ch === '!') {
                while ($i + 1 < $n && ($chars[$i + 1] === '?' || $chars[$i + 1] === '!')) {
                    $i++;
                    $buf .= $chars[$i];
                }
                $next = ($i + 1 < $n) ? $chars[$i + 1] : '';
                $boundary = ($next === '' || preg_match('/\s/u', $next));
            } elseif ($ch === '.') {
                $next = ($i + 1 < $n) ? $chars[$i + 1] : '';
                $boundary = ($next === '' || preg_match('/\s/u', $next));
            } elseif ($ch === '…') {
                $boundary = true;
            }
            if ($boundary) {
                $s = trim($buf);
                if ($s !== '') $sentences[] = $s;
                $buf = '';
            }
        }
        $s = trim($buf);
        if ($s !== '') $sentences[] = $s;

        // 2. Внутри предложения режем по запятым/тире/двоеточиям/многоточию.
        $segments = array();
        foreach ($sentences as $sentence) {
            $chars = preg_split('//u', $sentence, -1, PREG_SPLIT_NO_EMPTY);
            if (!is_array($chars)) $chars = array($sentence);
            $buf = '';
            $n = count($chars);
            for ($i = 0; $i < $n; $i++) {
                $ch = $chars[$i];
                $pause = '';
                if ($ch === ',') $pause = 'comma';
                elseif ($ch === ';' || $ch === ':') $pause = 'colon';
                elseif ($ch === '—' || $ch === '–') $pause = 'dash';
                elseif ($ch === '…') $pause = 'ellipsis';
                if ($pause !== '') {
                    $segText = trim($buf);
                    if ($segText !== '') {
                        $segments[] = array('text' => $segText, 'pause' => $pause, 'intent' => self::segmentIntent($segText));
                    }
                    $buf = '';
                    continue;
                }
                $buf .= $ch;
            }
            $segText = trim($buf);
            if ($segText !== '') {
                $intent = self::segmentIntent($segText);
                $isEllipsis = (bool)preg_match('/…+$/u', $segText);
                $pause = $isEllipsis ? 'ellipsis' : 'sentence';
                if ($isEllipsis) $segText = trim(preg_replace('/…+$/u', '', $segText));
                if ($segText !== '') {
                    $segments[] = array('text' => $segText, 'pause' => $pause, 'intent' => $intent);
                }
            }
        }
        return $segments;
    }

    /**
     * Обрезает тишину по краям WAV (16-bit PCM mono), оставляя небольшой запас.
     * Piper добавляет ~0.2 с тишины в начало каждого фрагмента; без обрезки
     * паузы между сегментами суммировались бы с этой тишиной и не совпадали
     * с ползунками.
     */
    private function trimWavSilence($wav, $threshold = 0.004, $padStart = 0.02, $padEnd = 0.04)
    {
        if (!is_file($wav)) return false;
        $data = @file_get_contents($wav);
        if ($data === false || strlen($data) < 44 || substr($data, 0, 4) !== 'RIFF' || substr($data, 8, 4) !== 'WAVE') return false;
        $len = strlen($data);
        $pos = 12;
        $fmt = null;
        $dataOffset = 0;
        $dataSize = 0;
        while ($pos + 8 <= $len) {
            $id = substr($data, $pos, 4);
            $sizeArr = unpack('V', substr($data, $pos + 4, 4));
            $size = $sizeArr[1];
            $chunkStart = $pos + 8;
            if ($chunkStart + $size > $len) $size = $len - $chunkStart;
            if ($id === 'fmt ') {
                $fmt = substr($data, $chunkStart, $size);
            } elseif ($id === 'data') {
                $dataOffset = $chunkStart;
                $dataSize = $size;
                break;
            }
            $pos = $chunkStart + $size + ($size & 1);
        }
        if ($fmt === null || $dataOffset <= 0 || $dataSize < 4) return false;
        $fv = unpack('vformat/vchannels/Vrate/Vbyterate/valign/vbits', substr($fmt, 0, 16));
        if ($fv['format'] !== 1 || $fv['channels'] !== 1 || $fv['bits'] !== 16) return false;
        $sr = (int)$fv['rate'];
        $samples = intdiv($dataSize, 2);
        if ($samples <= 0) return false;
        $pcm = substr($data, $dataOffset, $dataSize);
        $vals = unpack('v*', $pcm);
        $thr = $threshold * 32768;
        $first = -1;
        $last = -1;
        for ($i = 1; $i <= $samples; $i++) {
            $v = $vals[$i];
            if ($v >= 32768) $v -= 65536;
            if (abs($v) > $thr) {
                if ($first < 0) $first = $i - 1;
                $last = $i - 1;
            }
        }
        if ($first < 0 || $last < 0) return false;
        $start = max(0, $first - (int)round($padStart * $sr));
        $end = min($samples, $last + 1 + (int)round($padEnd * $sr));
        if ($start <= 0 && $end >= $samples) return true;
        $newPcm = substr($pcm, $start * 2, ($end - $start) * 2);
        if ($newPcm === false || $newPcm === '') return false;
        $fmtChunk = 'fmt ' . pack('V', strlen($fmt)) . $fmt . ((strlen($fmt) & 1) ? "\0" : '');
        $dataChunk = 'data' . pack('V', strlen($newPcm)) . $newPcm . ((strlen($newPcm) & 1) ? "\0" : '');
        $riff = 'RIFF' . pack('V', 4 + strlen($fmtChunk) + strlen($dataChunk)) . 'WAVE' . $fmtChunk . $dataChunk;
        return @file_put_contents($wav, $riff) !== false;
    }

    /** Локальный синтез: сегменты по клаузам, настраиваемые паузы и интонация ?/!. */
    private function synthesizeLocalWithIntonation($clean, $outPath)
    {
        $segments = $this->splitSpeechSegments($clean);
        if (!$segments || !$this->haveTool('ffmpeg') || !$this->haveTool('ffprobe')) {
            return $this->runPiperLocal(self::speechReady($clean), $outPath, null);
        }
        $workDir = $outPath . '.segs';
        if (!@mkdir($workDir, 0777, true) && !is_dir($workDir)) {
            return $this->runPiperLocal(self::speechReady($clean), $outPath, null);
        }
        $ok = true;
        $parts = array();
        foreach ($segments as $i => $seg) {
            $part = $workDir . '/part' . $i . '.wav';
            if (!$this->runPiperLocal(self::speechReady($seg['text']), $part, 0)) {
                $ok = false;
                break;
            }
            $this->trimWavSilence($part);
            if ($seg['intent'] !== '') $this->applyIntonationToWav($part, $seg['intent']);
            $parts[] = array('file' => $part, 'pause' => $seg['pause']);
        }
        if (!$ok || !$parts) {
            $this->removeDir($workDir);
            return $this->runPiperLocal(self::speechReady($clean), $outPath, null);
        }
        if (count($parts) === 1) {
            if (!@rename($parts[0]['file'], $outPath)) @copy($parts[0]['file'], $outPath);
            $this->removeDir($workDir);
            return file_exists($outPath) && filesize($outPath) > 0;
        }
        $rate = 22050;
        $probe = @shell_exec('ffprobe -v error -select_streams a:0 -show_entries stream=sample_rate -of csv=p=0 ' . escapeshellarg($parts[0]['file']) . ' 2>/dev/null');
        if (is_string($probe) && (int)trim($probe) > 0) $rate = (int)trim($probe);
        $pauses = $this->getSpeechPauses();
        $gapFiles = array();
        $lines = '';
        foreach ($parts as $i => $part) {
            $lines .= "file '" . str_replace("'", "'\\''", $part['file']) . "'\n";
            if ($i >= count($parts) - 1) continue;
            $ptype = $part['pause'];
            $secs = isset($pauses[$ptype]) ? $pauses[$ptype] : $pauses['sentence'];
            if ($secs <= 0.005) continue;
            $key = sprintf('%.2f', $secs);
            if (!isset($gapFiles[$key])) {
                $gap = $workDir . '/gap_' . str_replace('.', '_', $key) . '.wav';
                exec('ffmpeg -y -f lavfi -i anullsrc=r=' . $rate . ':cl=mono -t ' . escapeshellarg($key) .
                    ' -c:a pcm_s16le ' . escapeshellarg($gap) . ' 2>/dev/null');
                $gapFiles[$key] = (file_exists($gap) && filesize($gap) > 0) ? $gap : '';
            }
            if ($gapFiles[$key] !== '') {
                $lines .= "file '" . str_replace("'", "'\\''", $gapFiles[$key]) . "'\n";
            }
        }
        $list = $workDir . '/concat.txt';
        file_put_contents($list, $lines);
        $out = array();
        exec('ffmpeg -y -f concat -safe 0 -i ' . escapeshellarg($list) . ' -c copy ' . escapeshellarg($outPath) . ' 2>/dev/null', $out, $ret);
        $this->removeDir($workDir);
        if ($ret === 0 && file_exists($outPath) && filesize($outPath) > 0) return true;
        return $this->runPiperLocal(self::speechReady($clean), $outPath, null);
    }

    private function synthesizeToFile($message, $path)
    {
        // Порядок: числовая нормализация → словарь → остальная нормализация
        // и очистка. Числа с единицами и смещения UTC нормализуются ДО словаря:
        // иначе правило «м/с → метров в секунду» перехватывает «1,5 м/с» и
        // ломает склонение («полтора метра в секунду»), а «UTC → по гринвичу»
        // отрезает знак смещения. Само правило «м/с» остаётся в словаре и
        // работает для «м/с» без числа.
        $message = self::preprocessNumbers($message);
        $message = $this->applyDictionaryRules($message);
        $clean = self::cleanText($message);
        if ($clean === '') {
            return;
        }

        if ($this->isRemoteMode()) {
            $ok = $this->synthesizeRemoteWithSilence($clean, $path);
        } else {
            $ok = $this->synthesizeLocalWithIntonation($clean, $path);
        }

        if (!$ok) {
            if (function_exists('DebMes')) DebMes("piper_tts: synthesis failed for: $path", 'piper_tts');
            return;
        }

        // Расширение .tmp ffmpeg не распознаёт: «Error initializing the muxer».
        // Из-за этого шаг молча пропускался, в кэш попадал сырой выход Piper
        // с пиком 0.0 dB — клиппинг срезал атаку первого слога, и начало фразы
        // звучало как съеденное. Формат задаём явно, поломку больше не глотаем.
        $tmpPath = $path . '.tmp.wav';
        $filters = array('loudnorm=I=-16:LRA=7:TP=-1.5');
        $lead = $this->getLeadSilence();
        if ($lead > 0) {
            $filters[] = 'adelay=' . (int)round($lead * 1000);
        }
        // loudnorm считает внутри на 192 кГц и без -ar протаскивает эту частоту
        // в результат: файл вырастает в десять раз. Возвращаем частоту исходника,
        // потому что у голосов разных классов она разная (16 и 22.05 кГц).
        $srcRate = 22050;
        $probe = @shell_exec('ffprobe -v error -select_streams a:0 -show_entries stream=sample_rate' .
            ' -of csv=p=0 ' . escapeshellarg($path) . ' 2>/dev/null');
        if (is_string($probe) && (int)trim($probe) > 0) {
            $srcRate = (int)trim($probe);
        }
        exec('ffmpeg -y -i ' . escapeshellarg($path) .
            ' -af ' . escapeshellarg(implode(',', $filters)) .
            ' -ar ' . $srcRate . ' -f wav -c:a pcm_s16le ' .
            escapeshellarg($tmpPath) . ' 2>&1', $ffOut, $ffRet);
        if ($ffRet === 0 && file_exists($tmpPath) && filesize($tmpPath) > 0) {
            rename($tmpPath, $path);
        } else {
            @unlink($tmpPath);
            if (function_exists('DebMes')) {
                DebMes("piper_tts: post-processing failed for: $path (ffmpeg rc=$ffRet) " .
                    trim(implode(' ', $ffOut)), 'piper_tts');
            }
        }
    }

    private function cacheKeyPart($value)
    {
        $value = (string)$value;
        return strlen($value) . ':' . $value;
    }

    private function getCacheKey($message)
    {
        // Ключ обязан зависеть от всех параметров синтеза: иначе после смены
        // голоса или скорости на повторе той же фразы отдаётся WAV,
        // синтезированный со старыми настройками.
        // Каждое поле с префиксом длины — конкатенация однозначна для любых
        // строк, поэтому склейка разных полей не даёт коллизий.
        return $this->cacheKeyPart($message)
            . $this->cacheKeyPart($this->config['MODEL'])
            . $this->cacheKeyPart($this->config['LENGTH_SCALE'])
            . $this->cacheKeyPart($this->config['SENTENCE_SILENCE'])
            . $this->cacheKeyPart('pauses=' . implode(',', $this->getSpeechPauses()))
            . $this->cacheKeyPart($this->getLeadSilence())
            . $this->cacheKeyPart('dict=' . PiperDictionary::stamp($this->activeDictRules()))
            . $this->cacheKeyPart('text=' . self::TEXT_VERSION);
    }

    function processSubscription($event, &$details)
    {
        $this->getConfig();

        $message = '';
        if (isset($details['MESSAGE'])) {
            $message = $details['MESSAGE'];
        } elseif (isset($details['message'])) {
            $message = $details['message'];
        }

        if (empty($message)) {
            return;
        }

        $destination = '';
        if (isset($details['destination'])) {
            $destination = $details['destination'];
        }

        $cacheDir = $this->config['CACHE_DIR'];
        $useCache = (int)$this->config['USE_CACHE'] === 1;
        $md5 = md5($this->getCacheKey($message));
        $wavFile = $cacheDir . '/piper_tts_' . $md5 . '.wav';

        CreateDir($cacheDir);

        if (!$useCache || !file_exists($wavFile)) {
            $this->synthesizeToFile($message, $wavFile);
        } elseif ((int)$this->config['CACHE_CLEANUP'] === 1) {
            @touch($wavFile);
        }

        if ((int)$this->config['CACHE_CLEANUP'] === 1) {
            $this->cleanupCache();
        }

        if (!file_exists($wavFile)) {
            if (function_exists('DebMes')) DebMes("piper_tts: wav not found after synthesis", 'piper_tts');
            return;
        }

        // CACHE_DIR — это путь в файловой системе, а DOCUMENT_ROOT в CLI-контексте
        // существует, но пуст, из-за чего в браузер уходил абсолютный путь ФС.
        // Опорой служит ROOT ядра (он равен DOC_ROOT в конфигурации MajorDomo).
        $root = defined('ROOT') ? rtrim(ROOT, '/') : '';
        if ($root !== '' && strpos($wavFile, $root . '/') === 0) {
            $webPath = substr($wavFile, strlen($root));
        } else {
            $docRoot = isset($_SERVER['DOCUMENT_ROOT']) && $_SERVER['DOCUMENT_ROOT'] !== ''
                ? rtrim($_SERVER['DOCUMENT_ROOT'], '/')
                : '/var/www/html';
            $webPath = str_replace($docRoot, '', $wavFile);
        }
        $webPath = str_replace('\\', '/', $webPath);
        $url = '/' . ltrim($webPath, '/');

        if ($event == 'SAYTO' && $destination !== '') {
            $level = isset($details['level']) ? $details['level'] : (isset($details['IMPORTANCE']) ? $details['IMPORTANCE'] : 0);
            processSubscriptionsSafe('SAY_CACHED_READY', array(
                'level'    => $level,
                'filename' => $wavFile,
                'event'    => 'SAYTO',
                'destination' => $destination,
                'message'  => $message,
            ));
            if (function_exists('DebMes')) {
                DebMes("piper_tts: SAY_CACHED_READY sent dest=$destination url=$url", 'piper_tts');
            }
            return;
        }

        $result = postToWebSocket("PIPER_TTS", array(
            'COMMAND' => 'PlayAudio',
            'URL' => $url,
        ), "PostEvent");

        if (function_exists('DebMes')) {
            DebMes("piper_tts: postToWebSocket result=" . ($result === false ? 'false' : 'ok') .
                " ws_port=" . $this->getWsPort() . " url=$url", 'piper_tts');
        }
    }

    private function cleanupCache()
    {
        $dir = $this->config['CACHE_DIR'];
        if (!is_dir($dir)) return;
        $maxAge = 864000; // 10 days
        $now = time();
        foreach (glob($dir . '/piper_tts_*.wav') as $f) {
            if ($now - filemtime($f) > $maxAge) {
                @unlink($f);
            }
        }
    }

    /**
     * Запуск установки движка. Фон — как в sanoTTS: каждая попытка получает
     * свой каталог с job.json, журналом и launch.log, а состояние читается из
     * этих файлов. Возвращает null, если установщик стартовал в фоне, или путь
     * к каталогу попытки — тогда установку нужно выполнить прямо в запросе.
     */
    private function runPiperInstall()
    {
        list($attempt, ) = $this->installAttempt();
        if ($attempt == 'installing') return null;

        // Сбрасываем кэш проверки движка, чтобы после установки/обновления
        // версия и работоспособность перепроверились заново.
        @unlink(sys_get_temp_dir() . '/piper_tts-health.json');
        @unlink(sys_get_temp_dir() . '/piper_tts-update.json');

        // Файлы с фиксированными именами в /tmp могли остаться от прошлых
        // запусков с владельцем root, и запись из-под www-data тогда молча
        // не удавалась. Свой каталог на попытку это исключает.
        $run = sys_get_temp_dir() . '/piper_tts_install_' . date('Ymd_His') . '_' . getmypid();
        if (!@mkdir($run, 0777)) {
            $this->log("cannot create $run");
            return null;
        }
        @chmod($run, 0777);

        $base = $this->engineBaseDir();
        $modelsDir = trim((string)$this->config['MODELS_DIR']);
        if ($modelsDir === '') $modelsDir = $base . '/voices';
        if ($modelsDir === '/opt/piper/voices' && $base !== '/opt/piper' && !is_dir('/opt/piper/voices')) {
            // Значение по умолчанию ещё не сохранялось пользователем: кладём
            // голоса рядом с движком, куда www-data точно имеет доступ.
            $modelsDir = $base . '/voices';
        }
        $voice = 'irina-medium';
        $log = $run . '/install.log';
        $job = array('base' => $base, 'models_dir' => $modelsDir, 'voice' => $voice, 'log' => $log);
        file_put_contents($run . '/job.json', json_encode($job));
        file_put_contents(self::installStateFile(), json_encode(array('t' => time(), 'run' => $run, 'base' => $base)));

        $php = $this->phpCli();
        $script = dirname(__FILE__) . '/bin/install.php';
        if ($php !== null && $this->functionEnabled('exec')) {
            @unlink($log);
            exec(escapeshellarg($php) . ' ' . escapeshellarg($script) . ' --job=' . escapeshellarg($run . '/job.json') .
                ' < /dev/null > ' . escapeshellarg($run . '/launch.log') . ' 2>&1 &');
            // Убеждаемся, что процесс стартовал; нет — ставим прямо здесь.
            for ($i = 0; $i < 30; $i++) {
                clearstatcache();
                if (@filesize($log) > 0) {
                    $this->log("install started in background: $run (base=$base, php=$php)");
                    return null;
                }
                usleep(100000);
            }
            $this->log("background install did not start (" . trim((string)@file_get_contents($run . '/launch.log')) . "), running inline");
            @file_put_contents($run . '/launch.log', '');
        }
        $this->log("install inline: $run (base=$base)");
        return $run;
    }

    /** Установка внутри текущего запроса: установщик пишет в свой журнал. */
    private function runInstallInline($run)
    {
        $php = $this->phpCli();
        $script = dirname(__FILE__) . '/bin/install.php';
        if ($php === null || !$this->functionEnabled('exec')) {
            $this->log('cannot run inline install (no php cli or exec disabled)');
            file_put_contents($run . '/install.log', "\n[PiperSetup] FAILED: " . $this->t('PIPER_TTS_LOG_NO_CLI', 'нет консольного PHP или exec отключён') . "\n", FILE_APPEND);
            return false;
        }
        exec(escapeshellarg($php) . ' ' . escapeshellarg($script) . ' --job=' . escapeshellarg($run . '/job.json') .
            ' < /dev/null > ' . escapeshellarg($run . '/launch.log') . ' 2>&1', $out, $rc);
        return $rc === 0;
    }

    function install($data = '')
    {
        $log = function ($msg) {
            if (function_exists('DebMes')) DebMes("piper_tts: $msg", 'piper_tts');
        };

        subscribeToEvent($this->name, 'SAY', '', 110);
        subscribeToEvent($this->name, 'SAYTO', '', 110);
        // SAYREPLY не нужен: sayReply() сам вызывает sayTo() или say(), а затем
        // шлёт SAYREPLY. Обе подписки обрабатывали одну и ту же фразу, и
        // браузерный плеер произносил ответ дважды. Снимаем и у прежних версий.
        unsubscribeFromEvent($this->name, 'SAYREPLY');

        // --- Общий modules/prepend.php (загрузчик) ---
        $loaderPath = ROOT . 'modules/prepend.php';
        $htaccessPath = ROOT . '.htaccess';

        if (!file_exists($loaderPath)) {
            // На PHP 8.1+ mysqli по умолчанию работает в режиме MYSQLI_REPORT_STRICT
            // и бросает mysqli_sql_exception, поэтому проверка "if (!$link)" больше
            // не срабатывает: без try/catch падение БД превращается в фатальную
            // ошибку на каждом HTTP-запросе.
            $loaderContent = <<<'PHP'
<?php
if (PHP_SAPI === 'cli') return;

$configFile = __DIR__ . '/../config.php';
if (!file_exists($configFile)) return;
include_once $configFile;

$link = null;
try {
    $link = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    if (!$link) return;

    $result = mysqli_query($link, "SELECT NAME FROM project_modules WHERE HIDDEN=0");
    if (!$result) return;

    while ($row = mysqli_fetch_assoc($result)) {
        $prepend = __DIR__ . '/' . $row['NAME'] . '/prepend.php';
        if (file_exists($prepend)) {
            include_once $prepend;
        }
    }
} catch (Throwable $e) {
    return;
} finally {
    if ($link instanceof mysqli) {
        @mysqli_close($link);
    }
}
PHP;
            if (@file_put_contents($loaderPath, $loaderContent) === false) {
                $log('install: failed to write modules/prepend.php');
            } else {
                $log('install: created modules/prepend.php');
            }
        }

        // --- .htaccess ---
        if (file_exists($htaccessPath)) {
            $htContent = @file_get_contents($htaccessPath);
            if ($htContent === false) {
                $log('install: cannot read .htaccess');
            } else {
                // Удалить старую прямую строку Piper, если осталась
                $oldPiper = 'php_value auto_prepend_file ' . ROOT . 'modules/piper_tts/prepend.php';
                $htContent = str_replace(array($oldPiper . "\r\n", $oldPiper . "\n", $oldPiper), '', $htContent);

                // Добавить строку с общим загрузчиком, если её нет
                $line = 'php_value auto_prepend_file ' . $loaderPath;
                if (strpos($htContent, 'modules/prepend.php') === false) {
                    $htContent = $line . "\n" . $htContent;
                    if (@file_put_contents($htaccessPath, $htContent) === false) {
                        $log('install: failed to write .htaccess');
                    } else {
                        $log('install: added auto_prepend_file to .htaccess');
                    }
                } elseif (@file_put_contents($htaccessPath, $htContent) === false) {
                    $log('install: failed to write .htaccess');
                }
            }
        }

        parent::install();
    }

    function uninstall()
    {
        unsubscribeFromEvent($this->name, 'SAY');
        unsubscribeFromEvent($this->name, 'SAYTO');
        unsubscribeFromEvent($this->name, 'SAYREPLY');

        if (function_exists('SQLDropTable')) @SQLDropTable('piper_dict');

        $loaderPath = ROOT . 'modules/prepend.php';
        $htaccessPath = ROOT . '.htaccess';

        // Проверить, установлен ли Vosk (тоже использует общий загрузчик)
        $voskStillInstalled = false;
        try {
            $res = SQLSelect("SELECT ID FROM project_modules WHERE NAME='vosk' AND HIDDEN=0");
            if (is_array($res) && count($res) > 0) {
                $voskStillInstalled = true;
            }
        } catch (Throwable $e) {
            // При недоступной БД считаем, что Vosk ещё стоит, и ничего не удаляем:
            // это безопаснее, чем снести загрузчик, который может быть нужен.
            $voskStillInstalled = true;
        }

        if (!$voskStillInstalled) {
            if (file_exists($htaccessPath)) {
                $htContent = file_get_contents($htaccessPath);
                $line = 'php_value auto_prepend_file ' . $loaderPath;
                $htContent = str_replace(array($line . "\r\n", $line . "\n", $line), '', $htContent);
                $htContent = preg_replace('/\n{3,}/', "\n\n", $htContent);
                file_put_contents($htaccessPath, $htContent);
            }
            if (file_exists($loaderPath)) {
                @unlink($loaderPath);
            }
        }

        parent::uninstall();
    }
}
