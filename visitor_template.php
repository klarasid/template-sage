<?php
/**
 * Bootcamp theme: visitor counter (check-in kiosk).
 * lib/contents/visitor.inc.php requires this file, captures its output as $main_content
 * and then hands over to $main_template_path.
 */

require_once __DIR__ . '/parts/helpers.php';

$main_template_path = __DIR__ . '/login_template.inc.php';

// set default language
if (isset($_GET['select_lang'])) {
    $select_lang = trim(strip_tags($_GET['select_lang']));
    $cookieOptions = [
        'path' => SWB,
        'domain' => '',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax',
    ];
    if (isset($_COOKIE['select_lang'])) {
        @setcookie('select_lang', $select_lang, ['expires' => time() - 14400] + $cookieOptions);
    }
    @setcookie('select_lang', $select_lang, ['expires' => time() + 14400] + $cookieOptions);
    $sysconf['default_lang'] = $select_lang;
} elseif (isset($_COOKIE['select_lang'])) {
    $sysconf['default_lang'] = trim(strip_tags($_COOKIE['select_lang']));
}

$visitorRoom = isset($_GET['room']) ? '&room=' . urlencode(simbio_security::xssFree($_GET['room'])) : '';
$visitorConfig = [
    'url' => 'index.php?p=visitor' . $visitorRoom,
    'csrfName' => \Volnix\CSRF\CSRF::getTokenName(),
    'csrfToken' => \Volnix\CSRF\CSRF::getToken(),
    'defaultImage' => './images/persons/photo.png',
    'speech' => !empty($sysconf['template']['visitor_log_voice']),
    'lang' => str_replace('_', '-', $sysconf['default_lang']),
    'fallbackQuote' => ['content' => __('Reading gives us someplace to go when we have to stay where we are.'), 'author' => 'Mason Cooley'],
    'messages' => [
        'empty' => __('Please fill your member ID or name.'),
        'error' => __('Error while inserting counter data to database.'),
        'wait' => __('Please Wait ...'),
    ],
];
?>
<section class="bc-visitor" id="bc-visitor" data-visitor>
    <div class="bc-visitor-panel">
        <span class="bc-section-kicker"><?= __('Visitor Counter'); ?></span>
        <h1><?= bc_e(__('Welcome to ') . $sysconf['library_name']); ?></h1>
        <p class="bc-visitor-lead"><?= __('Please fill your member ID or name.'); ?></p>

        <form class="bc-visitor-form" data-visitor-form novalidate>
            <div class="bc-field">
                <label for="bc-visitor-member"><?= __('Member ID'); ?></label>
                <input id="bc-visitor-member" type="text" autocomplete="off" autofocus placeholder="<?= bc_e(__('Enter your member ID')); ?>" data-visitor-member>
            </div>
            <div class="bc-field">
                <label for="bc-visitor-institution"><?= __('Institution'); ?></label>
                <input id="bc-visitor-institution" type="text" autocomplete="off" placeholder="<?= bc_e(__('Enter your institution')); ?>" data-visitor-institution>
                <small><?= bc_e(__('Enough fill your member ID if you are member of ') . $sysconf['library_name']); ?></small>
            </div>
            <button type="submit" class="bc-button bc-button--block" data-visitor-submit><?= __('Check In'); ?></button>
        </form>
        <a class="bc-visitor-home" href="index.php">&larr; <?= bc_e($sysconf['library_name']); ?></a>
    </div>

    <div class="bc-visitor-stage">
        <div class="bc-visitor-result" data-visitor-result role="status" aria-live="polite" hidden>
            <img src="<?= bc_e($visitorConfig['defaultImage']); ?>" alt="" data-visitor-photo>
            <div class="bc-visitor-message" data-visitor-message></div>
        </div>
        <blockquote class="bc-visitor-quote" data-visitor-quote>
            <p data-visitor-quote-text></p>
            <footer data-visitor-quote-author></footer>
        </blockquote>
    </div>
</section>

<script>
    (function () {
        var config = <?= json_encode($visitorConfig, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        var root = document.querySelector('[data-visitor]');
        var form = root.querySelector('[data-visitor-form]');
        var member = root.querySelector('[data-visitor-member]');
        var institution = root.querySelector('[data-visitor-institution]');
        var submit = root.querySelector('[data-visitor-submit]');
        var result = root.querySelector('[data-visitor-result]');
        var photo = root.querySelector('[data-visitor-photo]');
        var message = root.querySelector('[data-visitor-message]');
        var quote = root.querySelector('[data-visitor-quote]');
        var quoteText = root.querySelector('[data-visitor-quote-text]');
        var quoteAuthor = root.querySelector('[data-visitor-quote-author]');
        var resetTimer = null;

        function decode(html) {
            return new DOMParser().parseFromString(String(html || ''), 'text/html').body.textContent || '';
        }

        function showQuote(data) {
            quoteText.textContent = decode(data.content);
            quoteAuthor.textContent = decode(data.author);
            quote.hidden = false;
            result.hidden = true;
        }

        function loadQuote() {
            fetch('https://slims.web.id/kutipan/')
                .then(function (response) { return response.json(); })
                .then(showQuote)
                .catch(function () { showQuote(config.fallbackQuote); });
        }

        function speak(text) {
            if (!config.speech || !window.speechSynthesis) {
                return;
            }
            var utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = config.lang;
            window.speechSynthesis.cancel();
            window.speechSynthesis.speak(utterance);
        }

        function showResult(html, image, isError) {
            message.innerHTML = html;
            message.classList.toggle('is-error', !!isError);
            photo.src = image || config.defaultImage;
            result.hidden = false;
            quote.hidden = true;
            clearTimeout(resetTimer);
            resetTimer = setTimeout(loadQuote, 6000);
        }

        function reset() {
            member.value = '';
            institution.value = '';
            submit.disabled = false;
            member.focus();
        }

        photo.addEventListener('error', function () { photo.src = config.defaultImage; });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (member.value.trim() === '') {
                showResult(config.messages.empty, null, true);
                member.focus();
                return;
            }

            var data = new FormData();
            data.append('memberID', member.value.trim());
            data.append('institution', institution.value.trim());
            data.append('counter', 1);
            data.append(config.csrfName, config.csrfToken);
            submit.disabled = true;

            fetch(config.url, { method: 'POST', body: data, credentials: 'same-origin', headers: { 'X-Response-With': 'application/json' } })
                .then(function (response) { return response.json(); })
                .then(function (res) {
                    if (res.new_token) {
                        config.csrfToken = res.new_token;
                    }
                    showResult(res.message, './images/persons/' + res.image, false);
                    speak(decode(res.message));
                })
                .catch(function () {
                    showResult(config.messages.error, null, true);
                })
                .then(reset);
        });

        loadQuote();
        member.focus();
    }());
</script>
