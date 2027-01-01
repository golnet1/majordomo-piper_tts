<?php

$dictionary = array(
    'PIPER_TTS_TITLE' => 'Piper TTS',
    'PIPER_TTS_PIPER' => 'Piper (local path or IP:port)',
    'PIPER_TTS_MODEL' => 'Model (.onnx)',
    'PIPER_TTS_MODELS_DIR' => 'Models directory',
    'PIPER_TTS_LENGTH_SCALE' => 'Speed',
    'PIPER_TTS_SENTENCE_SILENCE' => 'Sentence silence',
    'PIPER_TTS_PAUSE_COMMA' => 'Pause after comma, s',
    'PIPER_TTS_PAUSE_COLON' => 'Pause after colon/semicolon, s',
    'PIPER_TTS_PAUSE_DASH' => 'Pause after dash, s',
    'PIPER_TTS_PAUSE_ELLIPSIS' => 'Pause after ellipsis, s',
    'PIPER_TTS_LEAD_SILENCE' => 'Lead silence, s',
    'PIPER_TTS_USE_CACHE' => 'Save cache (repeated phrases are not re-synthesized)',
    'PIPER_TTS_CACHE_DIR' => 'Cache directory',
    'PIPER_TTS_WS_PORT' => 'WebSocket port (for sending audio to browser)',
    'PIPER_TTS_MODEL_MANAGEMENT' => 'Model Management',
    'PIPER_TTS_VOICE' => 'Voice',
    'PIPER_TTS_QUALITY' => 'Quality',
    'PIPER_TTS_STATUS' => 'Status',
    'PIPER_TTS_INSTALL' => 'Install',
    'PIPER_TTS_DELETE' => 'Delete',
    'PIPER_TTS_CONFIRM_INSTALL' => 'Download model %s (%s)? (~60MB)',
    'PIPER_TTS_CONFIRM_DELETE' => 'Delete model %s (%s)?',
    'PIPER_TTS_INSTALLED_TRUE' => 'Installed',
    'PIPER_TTS_INSTALLED_FALSE' => 'Not installed',
    'PIPER_TTS_INSTALLED_PENDING' => 'Installing',
    'PIPER_TTS_INSTALLED_FAILED' => 'Install failed',
    'PIPER_TTS_INSTALL_LOG' => 'Install log',
    'PIPER_TTS_COPY_LOG' => 'Copy',
    'PIPER_TTS_COPIED' => 'Copied',
    'PIPER_TTS_COPY_FAILED' => 'Copy failed',
    'PIPER_TTS_UPDATE_PIPER' => 'Update Piper',
    'PIPER_TTS_CONFIRM_INSTALL_PIPER' => 'Install/update the Piper engine? This may take a few minutes.',
    'PIPER_TTS_MANUAL_HINT' => 'Installation failed. Run it manually in the server console:',
    'PIPER_TTS_CONNECTED' => 'Connected',
    'PIPER_TTS_DISCONNECTED' => 'Not connected',
    'PIPER_TTS_INSTALL_PIPER' => 'Install Piper',
    'PIPER_TTS_INSTALLED_VERSION' => 'Installed',
    'PIPER_TTS_DOWNLOADING_MODEL' => 'Downloading model %s (%s)',
    'PIPER_TTS_STARTING' => 'Starting...',
    'PIPER_TTS_DOWNLOAD_ERROR' => 'Download error',
    'PIPER_TTS_INVALID_MODEL' => 'Invalid voice or quality name',
    'PIPER_TTS_MODELS_DIR_NOT_WRITABLE' => 'Models directory is not writable',
    'PIPER_TTS_REMOTE_MODE_ERROR' => 'Command unavailable: module runs in remote mode',
    'PIPER_TTS_WS_STATUS' => 'Browser delivery channel',
    'PIPER_TTS_WS_CONNECTED' => 'WebSocket running',
    'PIPER_TTS_WS_DISCONNECTED' => 'WebSocket not running',
    'PIPER_TTS_DONE' => 'Done!',
    'PIPER_TTS_FILE_PROGRESS' => 'File %d of %d (%d%%)',
    'PIPER_TTS_CACHE_CLEANUP' => 'Delete rarely used phrases (10 days)',
    'PIPER_TTS_HELP' => 'Help',
    'PIPER_TTS_SETTINGS' => 'Settings',
    'PIPER_TTS_FILTER' => 'Filter...',
    'PIPER_TTS_ALL' => 'All',
    'PIPER_TTS_DICT_TAB' => 'Dictionary',
    'PIPER_TTS_DICT_INTRO' => 'Your own reading dictionary: how to pronounce words, abbreviations, device and room names. Rules are applied top-down before synthesis, so they can override the built-in reading too (e.g. "Wi-Fi").',
    'PIPER_TTS_DICT_WHAT' => 'What',
    'PIPER_TTS_DICT_HOW' => 'Read as',
    'PIPER_TTS_DICT_TYPE' => 'Type',
    'PIPER_TTS_DICT_TYPE_WORD' => 'Word or phrase',
    'PIPER_TTS_DICT_TYPE_TEXT' => 'Any text',
    'PIPER_TTS_DICT_TYPE_REGEX' => 'Regular expression',
    'PIPER_TTS_DICT_CASE' => 'Case sensitive',
    'PIPER_TTS_DICT_NOTE' => 'Note',
    'PIPER_TTS_DICT_ADD' => 'Add',
    'PIPER_TTS_DICT_SAVE' => 'Save',
    'PIPER_TTS_DICT_CANCEL' => 'Cancel',
    'PIPER_TTS_DICT_EDIT' => 'Edit',
    'PIPER_TTS_DICT_DELETE' => 'Delete',
    'PIPER_TTS_DICT_CONFIRM_DELETE' => 'Delete the rule "%s"?',
    'PIPER_TTS_DICT_EMPTY' => 'No custom rules yet.',
    'PIPER_TTS_DICT_ON' => 'On',
    'PIPER_TTS_DICT_UP' => 'Up',
    'PIPER_TTS_DICT_DOWN' => 'Down',
    'PIPER_TTS_DICT_PLAY' => 'Play',
    'PIPER_TTS_DICT_PLAY_HOW' => 'Play how it will be read',
    'PIPER_TTS_DICT_INVALID' => 'Rule has an error — not applied',
    'PIPER_TTS_DICT_HELP' => '<b>Word or phrase</b> — matches a whole word: "MQTT" → "em cue tee tee". A trailing asterisk covers all word forms: "portfel*" → "p+ortfel*"; "*" in the replacement is the ending of the matched word. <b>Any text</b> — also inside words and for symbols: "№" → "number ". <b>Regular expression</b> — PCRE without delimiters, use $1, $2 in the replacement. Stress in the replacement uses "+" before the stressed vowel. Case is ignored unless checked, and a capitalized first letter of the match is carried over to the replacement.',
    'PIPER_TTS_DICT_TRY' => 'Test the dictionary',
    'PIPER_TTS_DICT_TRY_HINT' => 'The phrase is voiced by the voice selected in settings, with dictionary rules applied. "Explain" shows which rules matched and how the phrase will be read.',
    'PIPER_TTS_EXPLAIN' => 'Explain',
    'PIPER_TTS_EXPLAIN_RULES' => 'Own rules',
    'PIPER_TTS_EXPLAIN_NONE' => 'none matched',
    'PIPER_TTS_EXPLAIN_AFTER' => 'After own rules',
    'PIPER_TTS_EXPLAIN_READ' => 'Will be read as',
    'PIPER_TTS_TEST' => 'Test',
    'PIPER_TTS_TEST_BTN' => 'Test',
    'PIPER_TTS_TEST_HINT' => 'The voice and parameters are taken from this page — saving is optional. "Test" plays the phrase here in the admin, with the dictionary applied; while it plays the button changes to "Stop". "Explain" shows which rules matched and how the phrase will be read.',
    'PIPER_TTS_IO_TITLE' => 'Import and export',
    'PIPER_TTS_EXPORT_BTN' => 'Export to file',
    'PIPER_TTS_IMPORT_BTN' => 'Import',
    'PIPER_TTS_IMPORT_ADD' => 'Add to existing (skip duplicates)',
    'PIPER_TTS_IMPORT_REPLACE' => 'Replace all rules',
    'PIPER_TTS_IMPORT_CONFIRM_REPLACE' => 'All current rules will be deleted and replaced by the file contents. Continue?',
    'PIPER_TTS_IMPORT_HINT' => 'A text file (UTF-8 or Windows-1251), one rule per line. Use the "Export" button output or a simple "what = read as" list — such lines become "Word or phrase" rules. Lines starting with # are skipped.',
    'PIPER_TTS_IMPORT_RESULT' => 'Import: added %a, skipped (already present) %s.',
    'PIPER_TTS_IMPORT_ERRORS' => 'Lines with errors (not imported):',
    'PIPER_TTS_IMPORT_FAILED' => 'Import failed',
    'PIPER_TTS_TEST_FAIL' => 'Synthesis failed',
    'PIPER_TTS_ABOUT' => 'About module',
    'PIPER_TTS_CLOSE' => 'Close',
    'PIPER_TTS_ABOUT_TITLE' => 'About Piper TTS module',
    'PIPER_TTS_ABOUT_DESC1' => 'The <strong>Piper TTS</strong> module for the <strong>Majordomo</strong> smart home system.',
    'PIPER_TTS_ABOUT_DESC2' => 'Provides Russian speech synthesis based on the neural network engine <strong>Piper</strong> (VITS/ONNX). Supports local execution and connection to a remote Piper HTTP API. Includes a pronunciation dictionary (the “Dictionary” tab) and text normalization: numbers in words, units of measure with Russian endings, ranges “from … to …”, time zones and abbreviations.',
    'PIPER_TTS_ABOUT_DOC_PREFIX' => 'Documentation in the',
    'PIPER_TTS_ABOUT_KB' => 'Knowledge Base',
    'PIPER_TTS_ABOUT_DISCUSSION_PREFIX' => 'Module discussion in',
    'PIPER_TTS_ABOUT_PROJECT_PREFIX' => 'Project on',
    'PIPER_TTS_ABOUT_SUPPORT' => 'Support the development of the module:',
    'PIPER_TTS_ABOUT_INTERNAL_ACCOUNT' => 'Internal account in',
    'PIPER_TTS_ABOUT_AUTHOR' => 'Author:',
    'PIPER_TTS_ABOUT_AUTHOR_NAME' => 'Oleg Malov',
    'PIPER_TTS_TEST_PHRASE' => 'On 31.12.2027 it is +21°C at home, while outside it is -18°C and a snowstorm; check that the door is locked! The bedroom, alarm clock and fridge — check once more: server 192.168.1.10:8080, ping 12 ms, 15 GB free... All set? Install v4.1.7 by February 1: the price is 3 450,75 ₽, and in 2027 there is a 15% discount! Call +7 900 123-45-67 after 18:00 if you can; the meeting is 2027-12-31T18:30:00+03:00, door code 45-67-89 — Wi-Fi password: eight characters!',
    'PIPER_TTS_DICT_TRY_PHRASE' => 'Smart home: in the kitchen 23°C, humidity 45%.',
    'PIPER_TTS_DICT_ERR_TYPE' => 'Unknown rule type',
    'PIPER_TTS_DICT_ERR_EMPTY' => 'Empty “What” field',
    'PIPER_TTS_DICT_ERR_LENGTH' => 'No longer than %d characters',
    'PIPER_TTS_DICT_ERR_STAR' => '“*” is allowed only at the end of a word',
    'PIPER_TTS_DICT_ERR_START' => 'A word must start with a letter or digit (use “Any text” for symbols)',
    'PIPER_TTS_DICT_ERR_ACCENT' => '“+” must be placed directly before a stressed vowel: d+oma, +Yandex',
    'PIPER_TTS_DICT_ERR_REGEX' => 'Invalid regular expression',
    'PIPER_TTS_DICT_ERR_EMPTY_MATCH' => 'The expression matches an empty string',
    'PIPER_TTS_DICT_ERR_LINE' => 'line %d: ',
    'PIPER_TTS_DICT_ERR_NO_SEP' => 'no separator (TAB or =)',
    'PIPER_TTS_DICT_EXPORT_HEADER' => '# Piper: pronunciation dictionary',
    'PIPER_TTS_DICT_EXPORT_COLUMNS' => '# what<TAB>read as<TAB>type (word|text|regex)<TAB>case (0|1)<TAB>on (0|1)<TAB>language (ru, empty — all)<TAB>note',
    'PIPER_TTS_DICT_EXPORT_HINT' => '# Two first fields are enough: “word<TAB>replacement” — a word, case-insensitive, Russian.',
    'PIPER_TTS_ERR_EMPTY_TEXT' => 'Empty text',
    'PIPER_TTS_ERR_SYNTHESIS_FAILED' => 'Synthesis failed',
    'PIPER_TTS_ERR_NO_DICT_TABLE' => 'Dictionary table piper_dict is missing',
    'PIPER_TTS_ERR_RULE_NOT_FOUND' => 'Rule not found',
    'PIPER_TTS_ERR_RULE_EXISTS' => 'Such rule already exists',
    'PIPER_TTS_ERR_FILE_NOT_RECEIVED' => 'File was not received',
    'PIPER_TTS_ERR_FILE_TOO_BIG' => 'File is larger than 2 MB',
    'PIPER_TTS_ERR_NO_RULES_REPLACE' => 'The file has no rules — replacement cancelled',
    'PIPER_TTS_HEALTH_NO_BIN' => 'piper executable not found',
    'PIPER_TTS_HEALTH_NOT_EXEC' => 'piper file is not executable',
    'PIPER_TTS_HEALTH_FAIL' => 'Piper engine does not start',
    'PIPER_TTS_MANUAL_RUN' => 'Run the installation in the server console:',
    'PIPER_TTS_INSTALL_NOT_STARTED' => 'Installer did not start:',
    'PIPER_TTS_INSTALL_NOT_STARTED_EMPTY' => 'Installer did not start and printed nothing.',
    'PIPER_TTS_INSTALL_INTERRUPTED' => '[interrupted: installer stopped without finishing — probably killed by the web server timeout]',
    'PIPER_TTS_LOG_NO_CLI' => 'No console PHP or exec is disabled',
    'PIPER_TTS_HELP_H_0' => 'Settings reference',
    'PIPER_TTS_HELP_H_1' => 'Pronunciation dictionary',
    'PIPER_TTS_HELP_H_2' => 'Text normalization',
    'PIPER_TTS_HELP_H_3' => 'System requirements and 32/64-bit systems',
    'PIPER_TTS_HELP_H_4' => 'Remote Piper installation (<code>piper-tts[http]</code>)',
    'PIPER_TTS_HELP_H_5' => 'Manual installation of local Piper',
    'PIPER_TTS_HELP_H_6' => 'Troubleshooting',
    'PIPER_TTS_HELP_COMMON_TITLE' => 'General',
    'PIPER_TTS_HELP_COMMON_BODY' => '<p><strong>Piper TTS</strong> is a speech synthesis module for MajorDoMo. It uses Piper (a neural network TTS engine) to convert text into speech. It supports running Piper locally on the server and connecting to a remote Piper HTTP API.</p>
            <p>The module header shows colored status indicators:</p>
            <ul>
                <li><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#28a745;margin-right:3px;vertical-align:middle;"></span> <strong>green</strong> — the component is working;</li>
                <li><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#dc3545;margin-right:3px;vertical-align:middle;"></span> <strong>red</strong> — the component is unavailable.</li>
            </ul>
            <ul>
                <li><strong>Connected / Not connected</strong> — in local mode it checks the configured Piper binary (default <code>/usr/local/bin/piper</code>); in remote mode it checks whether the HTTP API is available at the specified address.</li>
                <li><strong>Installed / Installing / Not installed</strong> — Piper status on the server. Shown only on 64-bit systems in local mode.</li>
            </ul>',
    'PIPER_TTS_HELP_PIPER_TITLE' => 'Piper (local path or IP:port)',
    'PIPER_TTS_HELP_PIPER_BODY' => '<dl class="dl-horizontal">
                <dt>Purpose</dt>
                <dd>Specifies how the module starts Piper: locally via a binary or via the HTTP API on a remote server.</dd>

                <dt>Local mode</dt>
                <dd>Enter the path to the Piper executable, for example <code>/usr/local/bin/piper</code>. If the field is left empty, <code>/usr/local/bin/piper</code> is used automatically.</dd>

                <dt>Remote mode</dt>
                <dd>Enter the IP address or hostname of the Piper HTTP API server, for example <code>192.168.1.100:5000</code> or <code>piper.local</code>. If the port is omitted, <code>5000</code> is used by default. In this mode the module sends POST requests to <code>http://address:port/</code> with the parameters <code>text</code>, <code>voice</code> and <code>length_scale</code>.</dd>

                <dt>How the mode is detected</dt>
                <dd>If the value contains <code>/</code>, <code>.</code> or <code>\\</code>, it is treated as a local path. If it contains only digits, dots and colons (looks like IP:port), it is treated as a remote address.</dd>

                <dt>What changes in the interface</dt>
                <dd>In remote mode the “Models directory” field, “Model management” section and “Install Piper” button are hidden, because the Piper HTTP API does not support these operations.</dd>
            </dl>',
    'PIPER_TTS_HELP_MODELS_DIR_TITLE' => 'Models directory',
    'PIPER_TTS_HELP_MODELS_DIR_BODY' => '<dl class="dl-horizontal">
                <dt>Purpose</dt>
                <dd>Path to the folder where voice models are stored (<code>.onnx</code> and <code>.onnx.json</code>).</dd>

                <dt>Default value</dt>
                <dd>If the field is empty, <code>/opt/piper/voices</code> is used.</dd>

                <dt>Layout</dt>
                <dd>Models must be placed in subdirectories: <code>{models_dir}/ru_RU-{voice}-{quality}/ru_RU-{voice}-{quality}.onnx</code>. For example: <code>/opt/piper/voices/ru_RU-irina-medium/ru_RU-irina-medium.onnx</code>.</dd>

                <dt>Note</dt>
                <dd>This field is shown only in local mode. In remote mode the models are stored on the remote server.</dd>
            </dl>',
    'PIPER_TTS_HELP_MODEL_TITLE' => 'Model (.onnx)',
    'PIPER_TTS_HELP_MODEL_BODY' => '<dl class="dl-horizontal">
                <dt>Purpose</dt>
                <dd>Selects the voice model for speech synthesis.</dd>

                <dt>Local mode</dt>
                <dd>The dropdown list is filled from <code>.onnx</code> files found in the “Models directory”. The model name is shown as <code>voice / quality</code>, and the value is the full path to the <code>.onnx</code> file.</dd>

                <dt>Remote mode</dt>
                <dd>The voice list is loaded via the HTTP API (<code>GET /voices</code>). The value is the model name (for example <code>ru_RU-irina-medium</code>), passed in the <code>voice</code> parameter during synthesis.</dd>

                <dt>Recommended model</dt>
                <dd><strong>irina / medium</strong> — Russian female voice, good quality with moderate resource usage (~200 MB RAM). For low-end devices use <strong>irina / low</strong>.</dd>
            </dl>',
    'PIPER_TTS_HELP_SPEED_TITLE' => 'Speed (×)',
    'PIPER_TTS_HELP_SPEED_BODY' => '<dl class="dl-horizontal">
                <dt>Purpose</dt>
                <dd>Controls speech speed as a multiplier: values below 1.00× are slower, values above 1.00× are faster.</dd>

                <dt>Range</dt>
                <dd>from <strong>0.67×</strong> (slow) to <strong>2.00×</strong> (fast). Default is about <strong>1.05×</strong> (Piper <code>length_scale</code> 0.95).</dd>

                <dt>Examples</dt>
                <dd><code>0.67×</code> — slow, measured speech;<br><code>1.00×</code> — normal;<br><code>1.50×</code> — fast;<br><code>2.00×</code> — very fast.</dd>

                <dt>How it works</dt>
                <dd>The slider shows the speed multiplier; the module converts it to Piper <code>length_scale = 1 / speed</code> and passes <code>--length-scale</code> (locally) or <code>length_scale</code> in the HTTP request (remotely).</dd>
            </dl>',
    'PIPER_TTS_HELP_SILENCE_TITLE' => 'Sentence silence and punctuation pauses',
    'PIPER_TTS_HELP_SILENCE_BODY' => '<dl class="dl-horizontal">
                <dt>Purpose</dt>
                <dd>Pause (in seconds) between sentences, plus separate pauses after commas, colons/semicolons, dashes and ellipses. Each segment is synthesized separately, edge silence is trimmed, and pauses are inserted by the sliders — handy for tuning speech to your ear.</dd>

                <dt>Range</dt>
                <dd>between sentences — from <strong>0</strong> to <strong>2.00</strong> s (default <strong>0.15</strong>);
                after a comma — up to <strong>1.50</strong> s (<strong>0.10</strong>);
                after a colon/semicolon — up to <strong>1.50</strong> s (<strong>0.16</strong>);
                after a dash — up to <strong>2.00</strong> s (<strong>0.22</strong>);
                after an ellipsis — up to <strong>2.00</strong> s (<strong>0.35</strong>).</dd>

                <dt>How it works</dt>
                <dd>The text is split into sentences and clauses by punctuation, each segment is synthesized separately, then joined with the configured pause. In remote mode and terminals, sentence pauses are available.</dd>
            </dl>',
    'PIPER_TTS_HELP_LEAD_TITLE' => 'Lead silence',
    'PIPER_TTS_HELP_LEAD_BODY' => '<dl class="dl-horizontal">
                <dt>Purpose</dt>
                <dd>Adds silence (in seconds) before the start of each phrase. It protects the beginning: some players “eat” the first hundreds of milliseconds and the first syllable sounds clipped.</dd>

                <dt>Range</dt>
                <dd>from <strong>0</strong> (disabled) to <strong>3</strong> seconds. Default is <strong>1.0</strong>.</dd>

                <dt>How it works</dt>
                <dd>Silence is added during post-processing (ffmpeg) after synthesis and does not participate in loudness normalization, so it does not affect phrase volume. <code>0</code> — disabled.</dd>
            </dl>',
    'PIPER_TTS_HELP_TEST_TITLE' => 'Test',
    'PIPER_TTS_HELP_TEST_BODY' => '<dl class="dl-horizontal">
                <dt>Purpose</dt>
                <dd>Quick pronunciation test right in the settings — saving the settings is not required. Voice, speed and pauses are taken from the fields above on the same page.</dd>

                <dt>Phrase</dt>
                <dd>Text for the test. It is convenient to paste a phrase with numbers, units, time zones and symbols to see how the module reads it.</dd>

                <dt>Test</dt>
                <dd>Plays the phrase in the browser (in the admin panel) with the selected voice and dictionary rules. Nothing is sent to smart home devices.</dd>

                <dt>Explain</dt>
                <dd>Shows which dictionary rules matched, the text after them and the final reading — after normalization of numbers, units and time zones.</dd>
            </dl>',
    'PIPER_TTS_HELP_CACHE_TITLE' => 'Cache',
    'PIPER_TTS_HELP_CACHE_BODY' => '<dl class="dl-horizontal">
                <dt>Save cache</dt>
                <dd>If enabled, every synthesized phrase is saved to a file. When the same phrase is requested again, the audio is taken from the cache instead of being synthesized again. It significantly speeds up repeated phrases (for example, temperature or time).</dd>

                <dt>Delete rarely used phrases</dt>
                <dd>If enabled, the module automatically deletes cache files that have not been accessed for more than 10 days. Useful for saving disk space and removing outdated entries (for example, weather forecasts).</dd>

                <dt>Cache directory</dt>
                <dd>Path to the folder with cached audio files. Default is <code>&lt;MajorDoMo root&gt;/cms/cached/voice</code>. Make sure there is enough free disk space (at least ~1 GB).</dd>
            </dl>',
    'PIPER_TTS_HELP_WS_TITLE' => 'WebSocket port',
    'PIPER_TTS_HELP_WS_BODY' => '<dl class="dl-horizontal">
                <dt>Purpose</dt>
                <dd>Port of the WebSocket server that delivers synthesized audio to the browser for playback. If no port is specified, WebSocket is not started and sound is played via the AJAX player.</dd>

                <dt>Recommendations</dt>
                <dd>Usually <strong>8090</strong>. Make sure the port is not used by another service and is open in the firewall. For SPA panels (mboard_pro) use WebSocket, because the AJAX player may not work correctly in dynamic interfaces.</dd>

                <dt>Connecting the player</dt>
                <dd>On regular MajorDoMo pages the player script is connected automatically. On SPA panels add this before <code>&lt;/body&gt;</code> in <code>index.html</code>:<br>
                <code>&lt;script src="/templates/piper_tts/js/piper_tts.js"&gt;&lt;/script&gt;</code></dd>
            </dl>',
    'PIPER_TTS_HELP_MODELS_TITLE' => 'Model management',
    'PIPER_TTS_HELP_MODELS_BODY' => '<p>This section is available only in local mode. It lets you install or delete Piper voice models.</p>
            <dl class="dl-horizontal">
                <dt>Install</dt>
                <dd>Click “Install” for the selected model. The module downloads <code>.onnx</code> and <code>.onnx.json</code> from Hugging Face into the “Models directory”. Progress is shown in a modal window.</dd>

                <dt>Delete</dt>
                <dd>Click “Delete” — the model files are removed from disk.</dd>

                <dt>Available voices</dt>
                <dd>The list is predefined: <strong>irina</strong>, <strong>denis</strong>, <strong>dmitri</strong>, <strong>ruslan</strong>, <strong>natasha</strong>, <strong>luka</strong>. All are available in <strong>medium</strong> quality.</dd>
            </dl>',
    'PIPER_TTS_HELP_DICT_INTRO_TITLE' => 'About the dictionary',
    'PIPER_TTS_HELP_DICT_INTRO_BODY' => '<p>The <strong>“Dictionary”</strong> tab defines custom reading order: how to pronounce words, abbreviations, device, room and brand names. Rules are applied to the text before synthesis from top to bottom, so they can also override built-in reading (for example, “Wi-Fi”).</p>
            <p>On first installation the table is filled with examples: units of measure (<code>km/h</code>, <code>m/s</code>), time zones (<code>UTC</code>, <code>GMT</code>, <code>MSK</code>, <code>EDT</code>…, <code>AEST</code>), <code>МСК</code> and service symbols (<code>* # @ $ ^ &amp; \\ / | _ " « » &lt; &gt; [ ] { }</code>) that are simply removed from the text. Examples can be edited and deleted.</p>
            <p>Examples are created only once, when the table is empty. If rules already exist, the module does not touch them.</p>',
    'PIPER_TTS_HELP_DICT_RULES_TITLE' => 'Rule types',
    'PIPER_TTS_HELP_DICT_RULES_BODY' => '<dl class="dl-horizontal">
                <dt>Word or phrase</dt>
                <dd>Matches a whole word: <code>MQTT</code> → “em cue tee tee”. A trailing asterisk covers all word forms: <code>portfel*</code> → “p+ortfel*” (portfel, portfelya, portfelyami…); “*” in the replacement inserts the ending of the matched word.</dd>

                <dt>Any text</dt>
                <dd>Matches inside words and individual symbols: <code>№</code> → “number ”.</dd>

                <dt>Regular expression</dt>
                <dd>PCRE without delimiters; <code>$1</code>, <code>$2</code> are available in the replacement: <code>\\bESP(\\d+)</code> → “e es pi $1”.</dd>

                <dt>Stress</dt>
                <dd>In the replacement use “+” before the stressed vowel (<code>d+oma</code>) or one capital vowel (<code>domA</code>).</dd>

                <dt>Case</dt>
                <dd>Without the “Case sensitive” checkbox, case is ignored and the capital first letter of the found word is carried over to the replacement. The <span class="glyphicon glyphicon-volume-up"></span> button plays how the replacement will sound.</dd>
            </dl>',
    'PIPER_TTS_HELP_DICT_ORDER_TITLE' => 'Order and priority',
    'PIPER_TTS_HELP_DICT_ORDER_BODY' => '<p>The phrase is processed in steps:</p>
            <ol>
                <li><strong>Numbers and units</strong> — “~” → “about”, “1.5 m/s” → “one and a half meters per second”, “+3°C” → “plus 3 degrees”, offsets “UTC+3” → “Moscow time”.</li>
                <li><strong>Your dictionary</strong> — all rules of the “Dictionary” tab in order.</li>
                <li><strong>Other normalization and cleanup</strong> — ranges, symbols, time zones without offsets, removal of service symbols.</li>
            </ol>
            <p>Numbers are processed <b>before</b> the dictionary. Therefore the rule “m/s → meters per second” does not break the correct declension of a number in “1.5 m/s”, and the rule “UTC → Greenwich time” does not cut the offset sign in “UTC+3”. At the same time such rules still work for abbreviations without numbers (“strong wind, m/s”).</p>
            <p>Rules are applied from top to bottom — use the ↑/↓ arrows to change the order. The “On” checkbox temporarily disables a rule, and the <span class="glyphicon glyphicon-volume-up"></span> button plays a rule example.</p>',
    'PIPER_TTS_HELP_DICT_IO_TITLE' => 'Import and export',
    'PIPER_TTS_HELP_DICT_IO_BODY' => '<p>The <strong>“Export to file”</strong> button downloads all rules (columns: what, read as, type, case, on, language, note).</p>
            <p><strong>Import</strong> accepts a text file (UTF-8 or Windows-1251): either the export produced by the “Export” button or a simple “what = read as” list — such lines become “Word or phrase” rules. Lines starting with <code>#</code> are skipped.</p>
            <p>The <strong>“Add to existing”</strong> mode skips rules that already exist, while the <strong>“Replace all rules”</strong> mode clears the dictionary first.</p>',
    'PIPER_TTS_HELP_NORM_UNITS_TITLE' => 'Numbers and units',
    'PIPER_TTS_HELP_NORM_UNITS_BODY' => '<table class="table table-bordered" style="width:auto">
                <tr><td><code>+9°C</code></td><td>plus 9 degrees (Russian: «плюс 9 градусов»)</td></tr>
                <tr><td><code>1,5 м/с</code></td><td>one and a half meters per second («полтора метра в секунду»)</td></tr>
                <tr><td><code>90 км/ч</code></td><td>90 kilometers per hour («90 километров в час»)</td></tr>
                <tr><td><code>86%</code></td><td>86 percent («86 процентов»)</td></tr>
                <tr><td><code>745 мм рт.ст.</code></td><td>745 millimeters of mercury («745 миллиметров ртутного столба»)</td></tr>
                <tr><td><code>~86%</code></td><td>about 86 percent («примерно 86 процентов»)</td></tr>
            </table>
            <p>Numbers with a unit get the correct form (1 meter — 2 meters — 5 meters). Whole numbers remain digits — Piper reads them itself; decimal fractions (“1.5”) are expanded into words.</p>',
    'PIPER_TTS_HELP_NORM_RANGE_TITLE' => 'Ranges and symbols',
    'PIPER_TTS_HELP_NORM_RANGE_BODY' => '<table class="table table-bordered" style="width:auto">
                <tr><td><code>+8…+11°</code></td><td>from plus eight to plus eleven degrees («от плюс восьми до плюс одиннадцати градусов»)</td></tr>
                <tr><td><code>5-10</code></td><td>from five to ten («от пяти до десяти»)</td></tr>
                <tr><td><code>№5</code></td><td>number 5 («номер 5»)</td></tr>
                <tr><td><code>2 = 2</code></td><td>2 equals 2 («2 равно 2»)</td></tr>
                <tr><td><code>a = b</code></td><td>a equals b («a равняется b»)</td></tr>
            </table>
            <p>A dash between numbers and between words is read as “from … to …”; an ellipsis “…” and “...” too. The symbols <code>≠</code>, <code>≤</code>, <code>≥</code>, <code>±</code> are read as “not equal”, “less than or equal”, “greater than or equal”, “plus-minus”. Numbers inside “from … to …” are put in the genitive case (from one to three).</p>',
    'PIPER_TTS_HELP_NORM_TZ_TITLE' => 'Time zones',
    'PIPER_TTS_HELP_NORM_TZ_BODY' => '<p>Offsets are read by city: <code>UTC+3</code> → “Moscow time”, <code>UTC-5</code> → “Chicago time”.</p>
            <p>Abbreviations without offsets (<code>UTC</code>, <code>GMT</code>, <code>MSK</code>, <code>EDT</code>, <code>EST</code>, <code>PDT</code>, <code>PST</code>, <code>CET</code>, <code>CEST</code>, <code>EET</code>, <code>EEST</code>, <code>BST</code>, <code>IST</code>, <code>JST</code>, <code>KST</code>, <code>AWST</code>, <code>ACST</code>, <code>AEST</code>, etc.) are read as “… time”. They can be changed or extended with your own rules on the “Dictionary” tab (for example, <code>МСК</code> → “Moscow time”).</p>',
    'PIPER_TTS_HELP_ARCH_TITLE' => 'Architecture',
    'PIPER_TTS_HELP_ARCH_BODY' => '<p>Local Piper (binary or pip package) can be installed <b>only on 64-bit</b> systems: <code>x86_64</code>, <code>amd64</code>, <code>aarch64</code>.</p>
            <p>The MajorDoMo module itself can be installed on any architecture, including 32-bit: <code>armv7l</code>, <code>i686</code>.</p>
            <p>On 32-bit systems the “Install Piper” button and the “Model management” section are hidden automatically.</p>
            <p><strong>Recommendation for 32-bit systems:</strong> use remote mode — install Piper on a separate 64-bit server (or PC) and connect to it over HTTP. Remote Piper can also run on the same server in a Docker container.</p>',
    'PIPER_TTS_HELP_OS_TITLE' => 'OS and dependencies',
    'PIPER_TTS_HELP_OS_BODY' => '<table class="table table-bordered" style="width:auto">
                <tr><td><b>OS</b></td><td>Linux (Debian 11+, Ubuntu 22.04+, Raspberry Pi OS Bookworm)</td></tr>
                <tr><td><b>PHP</b></td><td>7.4+ (functions <code>exec</code>, <code>proc_open</code>, <code>shell_exec</code> are required)</td></tr>
                <tr><td><b>FFmpeg</b></td><td>Optional, for loudness normalization (loudnorm) of synthesized audio</td></tr>
                <tr><td><b>libespeak-ng1</b></td><td>Required for Piper (phoneme analyzer)</td></tr>
                <tr><td><b>Memory</b></td><td><b>medium</b> models (~60 MB) require ~200 MB of free RAM during synthesis. <b>low</b> models — ~100 MB.</td></tr>
                <tr><td><b>Disk</b></td><td>~100 MB for the module and libraries, ~60 MB per medium model, ~500 MB+ for cache.</td></tr>
            </table>',
    'PIPER_TTS_HELP_REMOTE_INSTALL_TITLE' => 'Installation and startup',
    'PIPER_TTS_HELP_REMOTE_INSTALL_BODY' => '<p>Run these commands on the server that will act as the TTS engine (Linux x86_64 / aarch64):</p>
            <pre style="background:#e9ecef;padding:10px;border-radius:3px;font-size:12px">
# Install system dependencies
apt update && apt install -y curl wget git libespeak-ng1 libstdc++6 python3-venv python3-dev

# Create a virtual environment and install Piper with HTTP support
python3 -m venv /opt/piper/venv
/opt/piper/venv/bin/pip install --upgrade pip
/opt/piper/venv/bin/pip install piper-tts[http]

# Download the Russian voice Irina (medium)
/opt/piper/venv/bin/python3 -m piper.download_voices ru_RU-irina-medium

# Start the HTTP server (port 5000)
/opt/piper/venv/bin/python3 -m piper.http_server -m ru_RU-irina-medium --host 0.0.0.0 --port 5000
            </pre>',
    'PIPER_TTS_HELP_REMOTE_SERVICE_TITLE' => 'Systemd service',
    'PIPER_TTS_HELP_REMOTE_SERVICE_BODY' => '<p>To start automatically at boot, create a systemd unit:</p>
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

# Check status
journalctl -u piper -n 20 --no-pager

# Check API
curl http://localhost:5000/voices
            </pre>',
    'PIPER_TTS_HELP_REMOTE_MODELS_TITLE' => 'Installing additional voices',
    'PIPER_TTS_HELP_REMOTE_MODELS_BODY' => '<p>To install other voices (for example, the male voice Denis):</p>
            <pre style="background:#e9ecef;padding:10px;border-radius:3px;font-size:12px">
# Install the voice
/opt/piper/venv/bin/python3 -m piper.download_voices ru_RU-denis-medium

# Restart the server (auto-select mode from installed models)
systemctl restart piper
            </pre>
            <p>The voice <strong>denis</strong> becomes available on the server. The MajorDoMo module gets the updated list via <code>GET /voices</code> after restart.</p>',
    'PIPER_TTS_HELP_REMOTE_REQS_TITLE' => 'Remote server requirements',
    'PIPER_TTS_HELP_REMOTE_REQS_BODY' => '<ul>
                <li>Any 64-bit Linux OS (Debian, Ubuntu, etc.)</li>
                <li>Python 3.9+</li>
                <li>~300 MB of free RAM per medium model</li>
                <li>Port 5000 (or any other) must be open for the MajorDoMo server</li>
                <li>For low-end devices (Raspberry Pi 3, Orange Pi) <strong>low</strong> quality models are recommended</li>
            </ul>',
    'PIPER_TTS_HELP_LOCAL_MANUAL_TITLE' => 'If automatic installation did not work',
    'PIPER_TTS_HELP_LOCAL_MANUAL_BODY' => '<p>Automatic installation (the <b>Install Piper</b> button) may fail on Raspberry Pi, older OS versions, when pip is missing or when the build fails. In such cases install Piper manually:</p>
            <pre style="background:#e9ecef;padding:10px;border-radius:3px;font-size:12px">
apt update && apt install -y curl wget git libespeak-ng1 libstdc++6 python3-venv python3-dev

git clone https://github.com/OHF-voice/piper1-gpl.git /opt/piper/piper1-gpl
cd /opt/piper/piper1-gpl
python3 -m venv .venv
.venv/bin/pip install --upgrade pip
.venv/bin/pip install .
ln -sf /opt/piper/piper1-gpl/.venv/bin/piper /usr/local/bin/piper

# Download the Russian voice Irina (medium)
mkdir -p /opt/piper/voices/ru_RU-irina-medium
curl -fSL -o /opt/piper/voices/ru_RU-irina-medium/ru_RU-irina-medium.onnx \\
  "https://huggingface.co/rhasspy/piper-voices/resolve/main/ru/ru_RU/irina/medium/ru_RU-irina-medium.onnx"
curl -fSL -o /opt/piper/voices/ru_RU-irina-medium/ru_RU-irina-medium.onnx.json \\
  "https://huggingface.co/rhasspy/piper-voices/resolve/main/ru/ru_RU/irina/medium/ru_RU-irina-medium.onnx.json"
chown -R www-data:www-data /opt/piper/voices

# Check
echo "Hello, world!" | /usr/local/bin/piper \\
  -m /opt/piper/voices/ru_RU-irina-medium/ru_RU-irina-medium.onnx \\
  -c /opt/piper/voices/ru_RU-irina-medium/ru_RU-irina-medium.onnx.json \\
  -f /tmp/test.wav && play /tmp/test.wav
            </pre>
            <p>If <code>sox</code> (play) is not installed: <code>apt install -y sox</code>.</p>',
    'PIPER_TTS_HELP_LOCAL_VOICE_TITLE' => 'Installing other voices manually',
    'PIPER_TTS_HELP_LOCAL_VOICE_BODY' => '<p>Download a model from Hugging Face and place it in a subdirectory of the models directory. URL format:</p>
            <pre>https://huggingface.co/rhasspy/piper-voices/resolve/main/ru/ru_RU/{voice}/{quality}/ru_RU-{voice}-{quality}.onnx
https://huggingface.co/rhasspy/piper-voices/resolve/main/ru/ru_RU/{voice}/{quality}/ru_RU-{voice}-{quality}.onnx.json</pre>
            <p>Example for the voice <b>denis / medium</b>:</p>
            <pre style="background:#e9ecef;padding:10px;border-radius:3px;font-size:12px">
mkdir -p /opt/piper/voices/ru_RU-denis-medium
curl -fSL -o /opt/piper/voices/ru_RU-denis-medium/ru_RU-denis-medium.onnx \\
  "https://huggingface.co/rhasspy/piper-voices/resolve/main/ru/ru_RU/denis/medium/ru_RU-denis-medium.onnx"
curl -fSL -o /opt/piper/voices/ru_RU-denis-medium/ru_RU-denis-medium.onnx.json \\
  "https://huggingface.co/rhasspy/piper-voices/resolve/main/ru/ru_RU/denis/medium/ru_RU-denis-medium.onnx.json"
chown -R www-data:www-data /opt/piper/voices
            </pre>',
    'PIPER_TTS_HELP_HTACCESS_TITLE' => 'Script <code>&lt;script src="...piper_tts.js"&gt;</code> is not inserted into pages',
    'PIPER_TTS_HELP_HTACCESS_BODY' => '<p><strong>Reason:</strong> for the WebSocket player to work in the browser, the module must add a line to every page:</p>
            <pre style="background:#e9ecef;padding:10px;border-radius:3px;font-size:12px">&lt;script src="/templates/piper_tts/js/piper_tts.js"&gt;&lt;/script&gt;</pre>
            <p>This is done by <code>prepend.php</code> — it runs automatically before every PHP script and outputs this tag. To make PHP load <code>prepend.php</code>, module installation adds a directive to <code>.htaccess</code>:</p>
            <pre style="background:#e9ecef;padding:10px;border-radius:3px;font-size:12px">php_value auto_prepend_file /var/www/html/modules/prepend.php</pre>
            <p><strong>Case 1: AllowOverride None</strong><br>
            On many Apache servers the virtual host configuration contains <code>AllowOverride None</code>. In this case Apache <strong>ignores</strong> <code>.htaccess</code>, the <code>php_value</code> directive has no effect, PHP does not load <code>prepend.php</code>, and the script tag does not appear on pages.</p>
            <p><strong>Case 2: Apache uses PHP-FPM (mod_proxy_fcgi)</strong><br>
            If Apache uses <code>mod_proxy_fcgi</code> + PHP-FPM instead of <code>mod_php</code>, the <code>php_value</code> directive in <code>.htaccess</code> <strong>causes 500 Internal Server Error</strong> on all PHP pages because the <code>mod_php</code> module is not loaded.</p>
            <p><strong>Symptom:</strong> in the Apache log (<code>/var/log/apache2/error.log</code>): <code>Invalid command \'php_value\', perhaps misspelled or defined by a module not included in the server configuration</code>.</p>
            <p><strong>Solution:</strong></p>
            <ol>
                <li>If Apache uses <code>mod_php</code> — add <code>AllowOverride All</code> for the site root in the virtual host config and restart Apache.</li>
                <li>If Apache uses <strong>PHP-FPM</strong> — remove the <code>php_value</code> line from <code>.htaccess</code> (it could have been added by installing Vosk or Piper). Instead add the directive to the FPM pool <code>php.ini</code> (usually <code>/etc/php/VERSION/fpm/php.ini</code>):<br>
                <code>auto_prepend_file = /var/www/html/modules/prepend.php</code></li>
                <li>Restart PHP-FPM: <code>systemctl restart php8.3-fpm</code> (replace the PHP version with yours).</li>
                <li>Check: open any MajorDoMo page and view the source — there should be a line <code>&lt;script src="/templates/piper_tts/js/piper_tts.js"&gt;&lt;/script&gt;</code>.</li>
            </ol>
            <p><strong>Note:</strong> Starting from version 1.0.4, the Vosk and Piper modules use a shared loader <code>modules/prepend.php</code>, which includes individual <code>prepend.php</code> files from each active module. Therefore the line in <code>.htaccess</code> or <code>php.ini</code> must point to <code>/var/www/html/modules/prepend.php</code>, not to <code>modules/piper_tts/prepend.php</code>.</p>
            <hr>
            <p><strong>Case 3: nginx + Apache (two web servers)</strong><br>
            On some servers Apache runs on an internal port (for example 81), while nginx receives external requests on port 80. Nginx may pass PHP requests directly to PHP-FPM, bypassing Apache, and use a <strong>different PHP version</strong>.</p>
            <p><strong>Symptom:</strong> the script is inserted on the test page <code>test.php</code> through Apache (port 81), but is missing on MajorDoMo pages through nginx (port 80).</p>
            <p><strong>Solution:</strong></p>
            <ol>
                <li>Check which PHP version nginx uses — it is usually specified in <code>/etc/nginx/sites-enabled/default</code> in the <code>fastcgi_pass</code> directive:<br>
                <code>fastcgi_pass unix:/run/php/php8.4-fpm.sock;</code> — this means <strong>PHP 8.4</strong> is used.</li>
                <li>Check and, if needed, add <code>auto_prepend_file</code> to the <code>php.ini</code> of that version:<br>
                <code>grep auto_prepend_file /etc/php/8.4/fpm/php.ini</code></li>
                <li>If the directive is empty — set it:<br>
                <code>auto_prepend_file = /var/www/html/modules/prepend.php</code></li>
                <li>Restart the corresponding PHP-FPM:<br>
                <code>systemctl restart php8.4-fpm</code></li>
            </ol>
            <p><strong>Important:</strong> if Apache uses PHP 8.3 and nginx uses PHP 8.4, the directive must be set in BOTH <code>php.ini</code> files:
            <code>/etc/php/8.3/fpm/php.ini</code> and <code>/etc/php/8.4/fpm/php.ini</code>.</p>',
    'PIPER_TTS_HELP_PREPEND_HOWTO_TITLE' => 'How to check that the script is inserted',
    'PIPER_TTS_HELP_PREPEND_HOWTO_BODY' => '<p><strong>prepend.php</strong> inserts an inline script into the page rather than a direct <code>&lt;script src="..."&gt;</code> tag:</p>
            <pre style="background:#e9ecef;padding:10px;border-radius:3px;font-size:12px">&lt;script&gt;if(window.top===window.self){var s=document.createElement("script");s.src="/templates/piper_tts/js/piper_tts.js?TIMESTAMP";document.body.appendChild(s)}&lt;/script&gt;</pre>
            <p>Therefore in the page source look for <strong>piper_tts.js</strong>, not for <code>&lt;script src="/templates/piper_tts/js/piper_tts.js"&gt;</code> — there is no such tag in the HTML, the script is loaded dynamically via <code>document.createElement</code>.</p>
            <p>The <strong>TIMESTAMP</strong> parameter is <code>filemtime(prepend.php)</code> — it changes whenever the file is edited, forcing the browser cache to reset.</p>
            <p>The check <code>window.top===window.self</code> prevents inserting the script into frames (admin panel, embedded panels). The script is not inserted at all on pages under <code>/admin/</code> and <code>/popup/</code>.</p>',
    'PIPER_TTS_HELP_WS_HIDDEN_TITLE' => 'Background tab — WS disconnects',
    'PIPER_TTS_HELP_WS_HIDDEN_BODY' => '<p>When a browser tab goes to the background (<code>document.hidden</code>), the WebSocket player automatically <strong>closes the connection</strong>. When the tab becomes visible again (<code>visible</code>), the connection is restored.</p>
            <p>This is done so that TTS notifications are not played simultaneously in all open tabs. If a tab is inactive, the <code>PIPER_TTS</code> event will not arrive via WS and the sound will not play. The active tab is the only recipient.</p>
            <p>The player does not use <code>localStorage</code>, <code>flock</code> or <code>claim_job</code> — only the <code>visibilitychange</code> event. This is more reliable and simpler.</p>',
    'PIPER_TTS_STOP_BTN' => 'Stop',
);

foreach ($dictionary as $k => $v) {
    if (!defined('LANG_' . $k)) {
        define('LANG_' . $k, $v);
    }
}
