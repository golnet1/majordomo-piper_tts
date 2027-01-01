<?php
/**
 * Установщик движка Piper для MajorDoMo.
 *
 * Запускается кнопкой «Установить Piper» в фоне (--job=<файл>) и вручную:
 *
 *     sudo -u www-data php modules/piper_tts/bin/install.php
 *
 * Движок ставится из колеса piper-tts с PyPI в отдельное окружение
 * (venv) — без git clone и без сборки: для Linux aarch64/x86_64 есть
 * готовые manylinux-колёса, поэтому установка не зависит от стабильности
 * github.com и занимает пару минут вместо десяти.
 *
 * Журнал ведётся построчно; последняя строка — «[PiperSetup] Done» или
 * «[PiperSetup] FAILED: причина». По ней модуль определяет результат.
 */
if (PHP_SAPI !== 'cli') {
    header('HTTP/1.0 403 Forbidden');
    exit;
}

$opt = getopt('', array('job:', 'base:', 'models-dir:', 'voice:', 'help'));
if (isset($opt['help'])) {
    echo "php install.php [--job=FILE] [--base=DIR] [--models-dir=DIR] [--voice=NAME]\n";
    echo "  --job       файл задания (JSON), создаётся модулем при фоновом запуске\n";
    echo "  --base      каталог движка, по умолчанию /opt/piper\n";
    echo "  --models-dir каталог голосов, по умолчанию /opt/piper/voices\n";
    echo "  --voice      голос по умолчанию, по умолчанию irina-medium\n";
    exit(0);
}

$base = isset($opt['base']) ? rtrim($opt['base'], '/') : '/opt/piper';
$modelsDir = isset($opt['models-dir']) ? rtrim($opt['models-dir'], '/') : $base . '/voices';
$voice = isset($opt['voice']) ? $opt['voice'] : 'irina-medium';
$logFile = null;
$job = array();

if (isset($opt['job'])) {
    $job = @json_decode((string)@file_get_contents($opt['job']), true);
    if (!is_array($job)) {
        fwrite(STDERR, "bad job file: {$opt['job']}\n");
        exit(2);
    }
    if (!empty($job['base'])) $base = rtrim($job['base'], '/');
    if (!empty($job['models_dir'])) $modelsDir = rtrim($job['models_dir'], '/');
    if (!empty($job['voice'])) $voice = $job['voice'];
    if (!empty($job['log'])) $logFile = $job['log'];
}
if ($logFile === null) {
    $logFile = sys_get_temp_dir() . '/piper_tts_install_' . date('Ymd_His') . '.log';
}

$LOG = @fopen($logFile, 'a');
if ($LOG === false) {
    fwrite(STDERR, "cannot open log: $logFile\n");
    exit(2);
}

function piperSay($msg)
{
    global $LOG;
    $line = '[PiperSetup] ' . $msg . "\n";
    @fwrite($LOG, $line);
    @fflush($LOG);
    echo $line;
}

/**
 * Запуск команды с трансляцией вывода (stdout+stderr) в журнал.
 * Возвращает код возврата.
 */
function piperRun($cmd)
{
    global $LOG;
    @fwrite($LOG, "\$ " . $cmd . "\n");
    @fflush($LOG);

    // stderr сливаем в stdout внутри команды и читаем один поток — так вывод
    // не теряется и не возникает взаимной блокировки на двух трубах.
    $descriptors = array(
        0 => array('file', '/dev/null', 'r'),
        1 => array('pipe', 'w'),
    );
    $proc = @proc_open($cmd . ' 2>&1', $descriptors, $pipes, null, null);
    if (!is_resource($proc)) {
        piperSay('не удалось запустить команду');
        return 127;
    }
    stream_set_blocking($pipes[1], false);
    while (!feof($pipes[1])) {
        $chunk = @fread($pipes[1], 8192);
        if ($chunk !== false && $chunk !== '') {
            @fwrite($LOG, $chunk);
            @fflush($LOG);
        } else {
            usleep(50000);
        }
    }
    @fclose($pipes[1]);
    $rc = @proc_close($proc);
    return $rc < 0 ? 0 : $rc;
}

function piperNeedTool($tool)
{
    $path = @trim((string)@shell_exec('command -v ' . escapeshellarg($tool) . ' 2>/dev/null'));
    return $path;
}

/** Загрузка файла с повторами и докачкой (-C -). */
function piperDownload($url, $dest)
{
    @mkdir(dirname($dest), 0755, true);
    $tmp = $dest . '.part';
    $rc = piperRun('curl -fSL --retry 3 --retry-delay 2 --connect-timeout 20 -C - -o ' .
        escapeshellarg($tmp) . ' ' . escapeshellarg($url));
    if ($rc !== 0 || !is_file($tmp) || filesize($tmp) === 0) {
        @unlink($tmp);
        return false;
    }
    @rename($tmp, $dest);
    return true;
}

$isWindows = (DIRECTORY_SEPARATOR === '\\');
$isRoot = function_exists('posix_geteuid') && posix_geteuid() === 0;

// sudo нужен только для установки системных пакетов; спрашивать пароль из
// фонового веб-запроса нельзя, поэтому проверяем неинтерактивный доступ.
$sudoApt = '';
if (!$isRoot && piperNeedTool('sudo') !== '') {
    $probe = @proc_open('sudo -n true', array(1 => array('file', '/dev/null', 'w'), 2 => array('file', '/dev/null', 'w')), $probePipes);
    if (is_resource($probe)) {
        $probeRc = @proc_close($probe);
        if ($probeRc === 0) $sudoApt = 'sudo -n ';
    }
}

try {
    if ($isWindows) {
        throw new Exception('установка движка поддерживается только на Linux');
    }

    $runUser = function_exists('posix_geteuid') && function_exists('posix_getpwuid') && ($pw = @posix_getpwuid(posix_geteuid()))
        ? $pw['name'] : get_current_user();
    piperSay('start ' . date('Y-m-d H:i:s'));
    piperSay('user=' . $runUser . ' arch=' . @trim((string)@shell_exec('uname -m')) . ' base=' . $base);

    if (piperNeedTool('apt-get') === '' && piperNeedTool('curl') === '') {
        throw new Exception('не найдены apt-get/curl — установите вручную');
    }

    piperSay('установка системных зависимостей...');
    if (piperNeedTool('apt-get') !== '' && ($isRoot || $sudoApt !== '')) {
        $apt = $isRoot ? '' : $sudoApt;
        piperRun($apt . 'env DEBIAN_FRONTEND=noninteractive apt-get update -qq');
        $rc = piperRun($apt . 'env DEBIAN_FRONTEND=noninteractive apt-get install -y -qq ' .
            'curl ca-certificates python3 python3-venv');
        if ($rc !== 0) {
            piperSay('apt-get завершился с кодом ' . $rc . ' — продолжаем, если инструменты уже есть');
        }
    } elseif (piperNeedTool('apt-get') !== '') {
        piperSay('нет прав на установку системных пакетов — проверяю уже установленные');
    }

    $python = piperNeedTool('python3');
    if ($python === '') {
        throw new Exception('не найден python3 (нужен Python 3.9+)');
    }
    $pyOk = trim((string)@shell_exec(escapeshellarg($python) . ' -c ' .
        '"import sys; print(1 if sys.version_info >= (3, 9) else 0)" 2>/dev/null'));
    if ($pyOk !== '1') {
        // piper-tts требует Python >= 3.9. Ищем подходящую версию рядом.
        foreach (array('python3.13', 'python3.12', 'python3.11', 'python3.10', 'python3.9') as $cand) {
            $path = piperNeedTool($cand);
            if ($path === '') continue;
            $ok = trim((string)@shell_exec(escapeshellarg($path) . ' -c ' .
                '"import sys; print(1 if sys.version_info >= (3, 9) else 0)" 2>/dev/null'));
            if ($ok === '1') { $python = $path; $pyOk = '1'; break; }
        }
    }
    if ($pyOk !== '1') {
        $cur = trim((string)@shell_exec(escapeshellarg($python) . ' --version 2>&1'));
        throw new Exception('piper-tts требует Python 3.9+, найден: ' . ($cur !== '' ? $cur : $python) .
            '. Установите python3.9+ и python3-venv, затем повторите установку.');
    }

    // Каталог движка мог остаться от прежней установки с владельцем root.
    // Права существующих системных каталогов молча не меняем: если каталог
    // недоступен для записи, честно останавливаемся и показываем команду.
    $baseExisted = is_dir($base);
    if (!$baseExisted) {
        if (!@mkdir($base, 0755, true) && !is_dir($base)) {
            throw new Exception('не удалось создать каталог ' . $base . ' — выберите доступный для записи каталог или создайте его вручную');
        }
    }
    if (!is_writable($base)) {
        throw new Exception('каталог ' . $base . ' недоступен для записи (владелец: ' .
            (is_dir($base) ? @fileowner($base) : 'нет') . ', права: ' .
            (is_dir($base) ? @decoct(@fileperms($base) & 0777) : 'нет') .
            '). Создайте каталог от имени пользователя веб-сервера или укажите другой --base');
    }

    $venv = $base . '/venv';
    $venvPy = $venv . '/bin/python';

    if (!is_file($venvPy)) {
        piperSay('создание виртуального окружения...');
        $tmpBase = (is_dir('/var/tmp') && is_writable('/var/tmp')) ? '/var/tmp' : sys_get_temp_dir();
        $rc = piperRun('env TMPDIR=' . escapeshellarg($tmpBase) . ' ' . escapeshellarg($python) . ' -m venv ' . escapeshellarg($venv));
        if ($rc !== 0 || !is_file($venvPy)) {
            throw new Exception('не удалось создать venv (код ' . $rc . '). Нужен пакет python3-venv');
        }
    }

    piperSay('установка piper-tts из PyPI (это может занять несколько минут)...');
    $tmpBase = (is_dir('/var/tmp') && is_writable('/var/tmp')) ? '/var/tmp' : sys_get_temp_dir();
    $pipCache = $tmpBase . '/pipcache-' . getmypid();
    $env = 'env TMPDIR=' . escapeshellarg($tmpBase) . ' PIP_CACHE_DIR=' . escapeshellarg($pipCache);
    piperRun($env . ' ' . escapeshellarg($venvPy) . ' -m pip install --upgrade pip -q');
    $rc = piperRun($env . ' ' . escapeshellarg($venvPy) . ' -m pip install --upgrade piper-tts');
    if ($rc !== 0) {
        throw new Exception('pip install piper-tts завершился с кодом ' . $rc);
    }

    $piperBin = $venv . '/bin/piper';
    if (!is_file($piperBin)) {
        throw new Exception('после установки не найден ' . $piperBin);
    }

    // Ссылка в /usr/local/bin удобна, но не обязательна: модуль умеет брать
    // бинарник из <base>/venv/bin/piper. Без root права системных каталогов
    // не трогаем.
    piperSay('ссылка /usr/local/bin/piper...');
    if (is_writable('/usr/local/bin')) {
        piperRun('ln -sf ' . escapeshellarg($piperBin) . ' /usr/local/bin/piper 2>/dev/null');
        piperSay('  ссылка /usr/local/bin/piper обновлена');
    } else {
        piperSay('  /usr/local/bin недоступен для записи — модуль будет использовать ' . $piperBin);
    }

    // Голос — необязательная часть: движок уже установлен и работоспособен,
    // а голоса можно догрузить во вкладке «Модели». Сбой загрузки голоса
    // не должен помечать всю установку как неудачную.
    piperSay('голос по умолчанию: ' . $voice);
    if (!is_dir($modelsDir)) {
        @mkdir($modelsDir, 0755, true);
    }
    if (!is_writable($modelsDir)) {
        piperSay('  каталог голосов ' . $modelsDir . ' недоступен для записи — ' .
            'голос можно поставить позже во вкладке «Модели».');
    } else {
        $vParts = explode('-', $voice, 2);
        $vName = $vParts[0];
        $vQuality = (isset($vParts[1]) && $vParts[1] !== '') ? $vParts[1] : 'medium';
        $vBase = 'ru_RU-' . $vName . '-' . $vQuality;
        $voiceDir = $modelsDir . '/' . $vBase;
        @mkdir($voiceDir, 0755, true);
        // Структура на Hugging Face: .../ru/ru_RU/<голос>/<качество>/ru_RU-<голос>-<качество>.onnx
        if ($vName === 'luka') {
            $modelBase = 'https://huggingface.co/superkeka/piper-tts-luka/resolve/main/ru/ru_RU/luka/' . $vQuality;
        } else {
            $modelBase = 'https://huggingface.co/rhasspy/piper-voices/resolve/main/ru/ru_RU/' .
                $vName . '/' . $vQuality;
        }
        $files = array($vBase . '.onnx', $vBase . '.onnx.json');
        $needDownload = false;
        foreach ($files as $f) {
            if (!is_file($voiceDir . '/' . $f) || filesize($voiceDir . '/' . $f) === 0) {
                $needDownload = true;
                break;
            }
        }
        if (!$needDownload) {
            piperSay('  голос ' . $vBase . ' уже загружен, пропускаю.');
        } else {
            foreach ($files as $f) {
                piperSay('  загрузка ' . $f);
                if (!piperDownload($modelBase . '/' . $f, $voiceDir . '/' . $f)) {
                    piperSay('  не удалось загрузить ' . $f . ' — голос можно поставить позже во вкладке «Модели».');
                }
            }
        }
    }

    // При установке от root свежесозданный каталог движка передаём www-data,
    // чтобы веб-модуль мог обновлять движок и голоса. Существующие каталоги
    // и пользовательские пути права не меняем.
    if ($isRoot && !$baseExisted && function_exists('posix_getpwnam') && @posix_getpwnam('www-data')) {
        piperRun('chown -R www-data:www-data ' . escapeshellarg($base) . ' 2>/dev/null || true');
    }

    piperSay('Done');
    @fclose($LOG);
    exit(0);
} catch (Throwable $e) {
    piperSay('FAILED: ' . $e->getMessage());
    @fclose($LOG);
    exit(1);
}
