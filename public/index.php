<?php
declare(strict_types=1);

/**
 * 12/DEC Static Invitation Studio — Single-Page App & JSON API
 * Zero database, zero login, zero student names — just 25 luxury cards,
 * Pre/Post ceremony switch, studentsEmails.php (Gmail/Brevo/Mailpit),
 * and WhatsApp PNG export + studentsPhones.php.
 */

$rootDir = dirname(__DIR__);
require_once $rootDir . '/src/Mail/MimeBuilder.php';
require_once $rootDir . '/src/Mail/SmtpTransport.php';
require_once $rootDir . '/src/Mail/HttpApiTransport.php';
require_once $rootDir . '/src/StaticCardRenderer.php';
require_once $rootDir . '/src/SimpleMailer.php';

$baseConfig = require $rootDir . '/config.php';
$dataDir = $rootDir . '/data';
$settingsFile = $dataDir . '/settings.json';
$emailsFile = $rootDir . '/studentsEmails.php';
$phonesFile = $rootDir . '/studentsPhones.php';

if (!is_dir($dataDir)) {
    @mkdir($dataDir, 0775, true);
}

$loadSettings = static function () use ($baseConfig, $settingsFile): array {
    $mail = $baseConfig['mail'];
    $wa   = $baseConfig['whatsapp_meta'];
    if (is_file($settingsFile)) {
        $saved = json_decode((string) file_get_contents($settingsFile), true);
        if (is_array($saved)) {
            if (!empty($saved['mail']) && is_array($saved['mail'])) {
                $mail = array_merge($mail, $saved['mail']);
            }
            if (!empty($saved['whatsapp_meta']) && is_array($saved['whatsapp_meta'])) {
                $wa = array_merge($wa, $saved['whatsapp_meta']);
            }
        }
    }
    return ['mail' => $mail, 'whatsapp_meta' => $wa];
};

$loadList = static function (string $filePath, bool $isEmail): array {
    if (!is_file($filePath)) {
        return [];
    }
    $raw = require $filePath;
    if (!is_array($raw)) {
        return [];
    }
    $out = [];
    foreach ($raw as $item) {
        $val = trim((string) $item);
        if ($val === '') {
            continue;
        }
        if ($isEmail) {
            if (filter_var($val, FILTER_VALIDATE_EMAIL)) {
                $out[strtolower($val)] = $val;
            }
        } else {
            $clean = preg_replace('/\D+/', '', $val) ?? '';
            if (strlen($clean) >= 10) {
                $out[$clean] = $clean;
            }
        }
    }
    return array_values($out);
};

$writePhpArrayFile = static function (string $filePath, string $headerComment, array $items): bool {
    $lines = ["<?php", $headerComment, "return ["];
    foreach ($items as $item) {
        $lines[] = "    '" . str_replace(["\\", "'"], ["\\\\", "\\'"], $item) . "',";
    }
    $lines[] = "];";
    $lines[] = "";
    return file_put_contents($filePath, implode("\n", $lines)) !== false;
};

$jsonOut = static function (array $payload, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
};

$readJsonBody = static function (): array {
    $raw = (string) file_get_contents('php://input');
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
};

$renderer = new \App\StaticCardRenderer($baseConfig, $rootDir . '/templates/emails');
$mailer   = new \App\SimpleMailer();

// ---------------------------------------------------------------------------
// JSON API Endpoints (?action=...)
// ---------------------------------------------------------------------------
$action = (string) ($_GET['action'] ?? '');

if ($action !== '') {
    $body = $readJsonBody();

    if ($action === 'preview') {
        $slug   = (string) ($body['slug'] ?? '01_royal_plum_gold_glitter');
        $phase  = (string) ($body['phase'] ?? 'pre_ceremony');
        $lang   = (string) ($body['lang'] ?? 'ar');
        $custom = is_array($body['custom'] ?? null) ? $body['custom'] : [];
        $res    = $renderer->render($slug, $phase, $lang, $custom);
        $jsonOut(['ok' => true] + $res);
    }

    if ($action === 'lists') {
        $jsonOut([
            'ok'     => true,
            'emails' => $loadList($emailsFile, true),
            'phones' => $loadList($phonesFile, false),
        ]);
    }

    if ($action === 'save-emails') {
        $rawText = (string) ($body['raw'] ?? '');
        $parts = preg_split('/[\r\n,;]+/', $rawText) ?: [];
        $clean = [];
        $invalid = [];
        foreach ($parts as $p) {
            $e = trim($p);
            if ($e === '') {
                continue;
            }
            if (filter_var($e, FILTER_VALIDATE_EMAIL)) {
                $clean[strtolower($e)] = $e;
            } else {
                $invalid[] = $e;
            }
        }
        $list = array_values($clean);
        $ok = $writePhpArrayFile(
            $emailsFile,
            "/**\n * 12/DEC Student Emails List (auto-saved from studio UI).\n * Pure list of email addresses — no student names required.\n */",
            $list
        );
        $jsonOut([
            'ok'      => $ok,
            'emails'  => $list,
            'invalid' => $invalid,
        ]);
    }

    if ($action === 'save-phones') {
        $rawText = (string) ($body['raw'] ?? '');
        $parts = preg_split('/[\r\n,;]+/', $rawText) ?: [];
        $clean = [];
        $invalid = [];
        foreach ($parts as $p) {
            $d = preg_replace('/\D+/', '', trim($p)) ?? '';
            if ($d === '') {
                continue;
            }
            // Auto-normalize Egyptian local 01XXXXXXXXX -> 201XXXXXXXXX
            if (strlen($d) === 11 && str_starts_with($d, '01')) {
                $d = '20' . substr($d, 1);
            }
            if (strlen($d) >= 10 && strlen($d) <= 15) {
                $clean[$d] = $d;
            } else {
                $invalid[] = trim($p);
            }
        }
        $list = array_values($clean);
        $ok = $writePhpArrayFile(
            $phonesFile,
            "/**\n * 12/DEC Student WhatsApp Phone Numbers (auto-saved from studio UI).\n * Country code included (e.g. 201001234567 for Egypt).\n */",
            $list
        );
        $jsonOut([
            'ok'      => $ok,
            'phones'  => $list,
            'invalid' => $invalid,
        ]);
    }

    if ($action === 'save-mail') {
        $current = $loadSettings();
        $m = $current['mail'];
        $in = is_array($body['mail'] ?? null) ? $body['mail'] : $body;
        $m['preset']       = (string) ($in['preset'] ?? $m['preset']);
        $m['driver']       = (string) ($in['driver'] ?? 'smtp');
        $m['host']         = trim((string) ($in['host'] ?? 'mailpit'));
        $m['port']         = max(1, (int) ($in['port'] ?? 1025));
        $m['encryption']   = (string) ($in['encryption'] ?? 'none');
        $m['username']     = trim((string) ($in['username'] ?? ''));
        if (isset($in['password']) && trim((string) $in['password']) !== '') {
            $m['password'] = trim((string) $in['password']);
        }
        $m['from_address'] = trim((string) ($in['from_address'] ?? $m['from_address']));
        $m['from_name_ar'] = trim((string) ($in['from_name_ar'] ?? $m['from_name_ar']));
        $m['from_name_en'] = trim((string) ($in['from_name_en'] ?? $m['from_name_en']));
        $m['delay_ms']     = max(0, min(10000, (int) ($in['delay_ms'] ?? 600)));

        $current['mail'] = $m;
        file_put_contents($settingsFile, json_encode($current, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $safeMail = $m;
        $safeMail['has_password'] = $m['password'] !== '';
        $safeMail['password'] = '';
        $jsonOut(['ok' => true, 'mail' => $safeMail]);
    }

    if ($action === 'save-wa-meta') {
        $current = $loadSettings();
        $w = $current['whatsapp_meta'];
        $w['phone_number_id'] = trim((string) ($body['phone_number_id'] ?? ''));
        if (isset($body['access_token']) && trim((string) $body['access_token']) !== '') {
            $w['access_token'] = trim((string) $body['access_token']);
        }
        $w['template_name'] = trim((string) ($body['template_name'] ?? 'hello_world'));
        $w['template_lang'] = trim((string) ($body['template_lang'] ?? 'en_US'));
        $current['whatsapp_meta'] = $w;
        file_put_contents($settingsFile, json_encode($current, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $jsonOut(['ok' => true]);
    }

    if ($action === 'send-one') {
        $toEmail = trim((string) ($body['email'] ?? ''));
        $slug    = (string) ($body['slug'] ?? '01_royal_plum_gold_glitter');
        $phase   = (string) ($body['phase'] ?? 'pre_ceremony');
        $lang    = (string) ($body['lang'] ?? 'ar');
        $custom  = is_array($body['custom'] ?? null) ? $body['custom'] : [];

        $settings = $loadSettings();
        $rendered = $renderer->render($slug, $phase, $lang, $custom);
        $res = $mailer->sendEmail(
            $settings['mail'],
            $toEmail,
            $rendered['subject'],
            $rendered['html'],
            $rendered['text'],
            $lang
        );
        $jsonOut($res, $res['ok'] ? 200 : 502);
    }

    if ($action === 'send-wa-one') {
        $phone       = trim((string) ($body['phone'] ?? ''));
        $text        = (string) ($body['text'] ?? '');
        $useTemplate = !empty($body['use_template']);
        $settings    = $loadSettings();
        $res         = $mailer->sendWhatsAppMeta($settings['whatsapp_meta'], $phone, $text, $useTemplate);
        $jsonOut($res, $res['ok'] ? 200 : 502);
    }

    $jsonOut(['ok' => false, 'error' => 'unknown_action'], 404);
}

// ---------------------------------------------------------------------------
// Single-Page UI Render
// ---------------------------------------------------------------------------
$designs  = $renderer->allDesigns();
$emails   = $loadList($emailsFile, true);
$phones   = $loadList($phonesFile, false);
$settings = $loadSettings();
$safeMail = $settings['mail'];
$safeMail['has_password'] = ($safeMail['password'] ?? '') !== '';
$safeMail['password'] = '';
$safeWa = $settings['whatsapp_meta'];
$safeWa['has_token'] = ($safeWa['access_token'] ?? '') !== '';
$safeWa['access_token'] = '';

$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>12/DEC — Static Graduation Invitation Studio (Email + WhatsApp)</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/app.css?v=20261204">
</head>
<body>
<script id="studioBootstrap" type="application/json"><?= json_encode([
    'designs'       => array_map(static fn(array $d): array => [
        'slug'        => $d['slug'],
        'number'      => $d['number'],
        'name_ar'     => $d['name_ar'],
        'name_en'     => $d['name_en'],
        'style_ar'    => $d['style_ar'] ?? '',
        'style_en'    => $d['style_en'] ?? '',
        'style_group' => $d['style_group'] ?? 'dark_luxury',
        'category'    => $d['category'] ?? 'pre_ceremony',
        'palette'     => $d['palette'] ?? [],
    ], $designs),
    'emails'        => $emails,
    'phones'        => $phones,
    'mail'          => $safeMail,
    'whatsapp_meta' => $safeWa,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>

<header class="topbar">
  <div class="container topbar-inner">
    <div class="brand">
      <span class="brand-pill"><bdi dir="ltr">12/DEC</bdi></span>
      <div>
        <strong data-i18n="app_title">استوديو بطاقات التخرج — إرسال موحّد</strong>
        <small data-i18n="app_sub">25 تصميم فاخر • رسالة ثابتة بدون أسماء طلاب • بريد إلكتروني + واتساب</small>
      </div>
    </div>

    <div class="topbar-controls">
      <div class="seg-group" role="group" aria-label="Ceremony Phase">
        <button type="button" class="seg-btn is-active js-phase" data-phase="pre_ceremony" data-i18n="phase_pre">قبل الحفل (دعوة)</button>
        <button type="button" class="seg-btn js-phase" data-phase="post_ceremony" data-i18n="phase_post">بعد الحفل (شكر وذكريات)</button>
      </div>

      <div class="seg-group" role="group" aria-label="Language">
        <button type="button" class="seg-btn is-active js-lang" data-lang="ar">العربية</button>
        <button type="button" class="seg-btn js-lang" data-lang="en">English</button>
      </div>

      <button type="button" class="btn-ghost" id="themeToggleBtn" title="Dark / Light">&#9728;</button>
      <a href="http://localhost:8026" target="_blank" rel="noopener" class="btn-outline">Mailpit (:8026)</a>
    </div>
  </div>
</header>

<main class="container main-stack">
  <div id="toastBanner" class="toast" hidden></div>

  <!-- STEP 1: CHOOSE FROM 25 PURE-TYPOGRAPHIC DESIGNS -->
  <section class="card-panel">
    <div class="section-head">
      <div>
        <span class="step-badge">1</span>
        <h2 data-i18n="step1_title">اختر تصميم البطاقة (25 تصميم فاخر)</h2>
      </div>
      <div class="filter-controls">
        <input type="search" id="designSearch" placeholder="ابحث عن تصميم أو رقم..." data-i18n-placeholder="search_ph">
        <button type="button" class="pill-btn is-active js-filter" data-filter="all" data-i18n="f_all">الكل (25)</button>
        <button type="button" class="pill-btn js-filter" data-filter="dark_luxury" data-i18n="f_dark">داكن فاخر</button>
        <button type="button" class="pill-btn js-filter" data-filter="ivory_classic" data-i18n="f_ivory">عاجي كلاسيك</button>
        <button type="button" class="pill-btn js-filter" data-filter="botanical_ribbon" data-i18n="f_botanical">زخارف وشرائط</button>
      </div>
    </div>

    <div class="designs-grid" id="designsGrid">
      <?php foreach ($designs as $idx => $d):
        $pal = $d['palette'] ?? [];
        $num = str_pad((string) $d['number'], 2, '0', STR_PAD_LEFT);
        $c1 = (string) ($pal['primary'] ?? '#210524');
        $c2 = (string) ($pal['accent'] ?? '#D4AF37');
        $c3 = (string) ($pal['surface'] ?? '#2E0933');
        $c4 = (string) ($pal['text'] ?? '#FAF4E8');
      ?>
      <button type="button"
              class="design-tile <?= $idx === 0 ? 'is-active' : '' ?>"
              data-slug="<?= $e($d['slug']) ?>"
              data-group="<?= $e((string) ($d['style_group'] ?? 'dark_luxury')) ?>"
              data-search="<?= $e(mb_strtolower($num . ' ' . $d['name_ar'] . ' ' . $d['name_en'])) ?>">
        <span class="mini-card" style="--mc1:<?= $e($c1) ?>;--mc2:<?= $e($c2) ?>;--mc3:<?= $e($c3) ?>;--mc4:<?= $e($c4) ?>;">
          <span class="mini-inner">
            <span class="mini-num">#<?= $e($num) ?></span>
            <span class="mini-brand"><bdi dir="ltr">12/DEC</bdi></span>
            <strong class="mini-name" data-ar="<?= $e($d['name_ar']) ?>" data-en="<?= $e($d['name_en']) ?>"><?= $e($d['name_ar']) ?></strong>
            <span class="mini-rule"></span>
            <span class="mini-date">12 DEC 2026</span>
          </span>
        </span>
        <span class="tile-foot">
          <span class="tile-title" data-ar="#<?= $e($num) ?> — <?= $e($d['name_ar']) ?>" data-en="#<?= $e($num) ?> — <?= $e($d['name_en']) ?>">#<?= $e($num) ?> — <?= $e($d['name_ar']) ?></span>
          <span class="swatches"><i style="background:<?= $e($c1) ?>"></i><i style="background:<?= $e($c2) ?>"></i><i style="background:<?= $e($c3) ?>"></i></span>
        </span>
      </button>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- STEP 2: EDIT STATIC CARD MESSAGE & LIVE PREVIEW -->
  <section class="card-panel">
    <div class="section-head">
      <div>
        <span class="step-badge">2</span>
        <h2 data-i18n="step2_title">تعديل الرسالة الثابتة والمعاينة الحية</h2>
      </div>
      <div class="btn-row">
        <button type="button" class="pill-btn is-active js-device" data-width="640px" data-i18n="dev_desktop">كمبيوتر (640px)</button>
        <button type="button" class="pill-btn js-device" data-width="375px" data-i18n="dev_mobile">موبايل (375px)</button>
        <button type="button" class="btn-emerald" id="downloadPngTopBtn" data-i18n="btn_png">تحميل البطاقة كصورة PNG</button>
        <button type="button" class="btn-ghost" id="resetCardBtn" data-i18n="btn_reset">إعادة للافتراضي</button>
      </div>
    </div>

    <div class="studio-split">
      <div class="editor-col">
        <div class="field">
          <label for="fSubject" data-i18n="lbl_subject">عنوان الإيميل الثابت (يصل لجميع الطلاب بنفس العنوان)</label>
          <input type="text" id="fSubject">
        </div>
        <div class="field-2">
          <div class="field">
            <label for="fHeadline" data-i18n="lbl_headline">العنوان الرئيسي على البطاقة</label>
            <input type="text" id="fHeadline">
          </div>
          <div class="field">
            <label for="fSubHeadline" data-i18n="lbl_subhead">العنوان الفرعي</label>
            <input type="text" id="fSubHeadline">
          </div>
        </div>
        <div class="field">
          <label for="fGreeting" data-i18n="lbl_greeting">التحية العامة على البطاقة (بدل اسم الطالب)</label>
          <input type="text" id="fGreeting">
        </div>
        <div class="field">
          <label for="fMessage" data-i18n="lbl_message">نص الدعوة أو رسالة الشكر الثابتة</label>
          <textarea id="fMessage" rows="3"></textarea>
        </div>

        <div class="field-5">
          <div class="field"><label for="fDay" data-i18n="lbl_day">اليوم</label><input type="text" id="fDay"></div>
          <div class="field"><label for="fMonth" data-i18n="lbl_month">الشهر</label><input type="text" id="fMonth"></div>
          <div class="field"><label for="fDayNum" data-i18n="lbl_daynum">الرقم</label><input type="text" id="fDayNum"></div>
          <div class="field"><label for="fYear" data-i18n="lbl_year">السنة</label><input type="text" id="fYear"></div>
          <div class="field"><label for="fTime" data-i18n="lbl_time">الوقت</label><input type="text" id="fTime"></div>
        </div>

        <div class="field-2">
          <div class="field"><label for="fVenue" data-i18n="lbl_venue">المكان / القاعة</label><input type="text" id="fVenue"></div>
          <div class="field"><label for="fDoors" data-i18n="lbl_doors">فتح الأبواب</label><input type="text" id="fDoors"></div>
        </div>
        <div class="field-2">
          <div class="field"><label for="fMemories" data-i18n="lbl_link">رابط التفاصيل / ألبوم الذكريات</label><input type="url" id="fMemories"></div>
          <div class="field"><label for="fSignature" data-i18n="lbl_sig">التوقيع</label><input type="text" id="fSignature"></div>
        </div>

        <div class="color-row">
          <div class="field"><label for="fCPrimary" data-i18n="c_bg">الخلفية</label><input type="color" id="fCPrimary" value="#210524"></div>
          <div class="field"><label for="fCAccent" data-i18n="c_gold">الذهبي</label><input type="color" id="fCAccent" value="#D4AF37"></div>
          <div class="field"><label for="fCSurface" data-i18n="c_card">البطاقة</label><input type="color" id="fCSurface" value="#2E0933"></div>
          <div class="field"><label for="fCText" data-i18n="c_text">النص</label><input type="color" id="fCText" value="#FAF4E8"></div>
        </div>
      </div>

      <div class="preview-col">
        <div class="preview-chrome">
          <div class="chrome-dots"><i></i><i></i><i></i></div>
          <div class="preview-subj"><strong data-i18n="preview_subj">الموضوع:</strong> <span id="liveSubjectText">—</span></div>
        </div>
        <div class="iframe-wrap">
          <iframe id="cardPreviewFrame" title="Live Invitation Preview"></iframe>
        </div>
      </div>
    </div>
  </section>

  <!-- STEP 3: OPTION C — SEND VIA EMAIL (studentsEmails.php) OR WHATSAPP (studentsPhones.php + PNG) -->
  <section class="card-panel">
    <div class="section-head">
      <div>
        <span class="step-badge">3</span>
        <h2 data-i18n="step3_title">طريقة الإرسال: بريد إلكتروني (Gmail / Mailpit) أو واتساب</h2>
      </div>
      <div class="seg-group">
        <button type="button" class="seg-btn is-active js-channel" data-ch="email">
          &#9993; <span data-i18n="ch_email">إرسال بالإيميل</span> (<span id="emailCountPill"><?= count($emails) ?></span>)
        </button>
        <button type="button" class="seg-btn js-channel" data-ch="whatsapp">
          &#128172; <span data-i18n="ch_wa">إرسال بواتساب + PNG</span> (<span id="phoneCountPill"><?= count($phones) ?></span>)
        </button>
      </div>
    </div>

    <!-- CHANNEL A: EMAIL (studentsEmails.php) -->
    <div id="channelEmail" class="channel-grid">
      <div class="sub-box">
        <div class="sub-box-head">
          <h3 data-i18n="em_file_title">قائمة الإيميلات من ملف <code>studentsEmails.php</code></h3>
          <button type="button" class="btn-ghost-sm" id="reloadEmailsBtn" data-i18n="btn_reload">إعادة قراءة الملف</button>
        </div>
        <p class="muted" data-i18n="em_file_hint">يمكنك تعديل ملف <code>studentsEmails.php</code> مباشرة أو لصق كل الإيميلات هنا (إيميل واحد في كل سطر) والضغط على حفظ.</p>
        <textarea id="emailsTextarea" rows="7" class="mono-area" dir="ltr"><?= $e(implode("\n", $emails)) ?></textarea>
        <div class="btn-row">
          <button type="button" class="btn-outline" id="saveEmailsBtn" data-i18n="btn_save_emails">حفظ في studentsEmails.php</button>
          <span class="muted" id="emailsCountNote"><?= count($emails) ?> emails ready</span>
        </div>

        <hr class="sep">

        <h3 data-i18n="em_test_title">1. تجربة سريعة على إيميلك أولاً</h3>
        <div class="inline-row">
          <input type="email" id="testEmailInput" placeholder="yourname@gmail.com" dir="ltr">
          <button type="button" class="btn-outline" id="sendTestBtn" data-i18n="btn_send_test">إرسال تجربة</button>
        </div>

        <hr class="sep">

        <h3 data-i18n="em_blast_title">2. إرسال البطاقة الثابتة لجميع الطلاب في <code>studentsEmails.php</code></h3>
        <div class="btn-row">
          <button type="button" class="btn-gold" id="sendAllEmailsBtn" data-i18n="btn_send_all">إرسال للجميع الآن</button>
          <button type="button" class="btn-danger" id="stopSendingBtn" hidden data-i18n="btn_stop">إيقاف</button>
        </div>
        <div id="sendProgressWrap" class="progress-wrap" hidden>
          <div class="progress-track"><div id="sendProgressBar" class="progress-bar"></div></div>
          <div id="sendProgressText" class="muted">0 / 0</div>
        </div>
        <div id="sendLogBox" class="log-box" hidden></div>
      </div>

      <div class="sub-box">
        <div class="sub-box-head">
          <h3 data-i18n="smtp_title">إعدادات البريد (Mailpit للتجربة / Gmail للإرسال الفعلي)</h3>
        </div>
        <div class="preset-row">
          <button type="button" class="pill-btn js-mail-preset" data-preset="mailpit">Mailpit Sandbox (:8026)</button>
          <button type="button" class="pill-btn js-mail-preset" data-preset="gmail">Gmail (App Password)</button>
          <button type="button" class="pill-btn js-mail-preset" data-preset="brevo">Brevo HTTPS API (443)</button>
        </div>

        <div class="gmail-tip" id="gmailTipBox">
          <strong data-i18n="gmail_tip_title">كيف ترسل من Gmail؟</strong>
          <span data-i18n="gmail_tip_body">فعّل التحقق بخطوتين في حساب Google ثم أنشئ App Password من 16 حرف (myaccount.google.com/apppasswords) وضعه في خانة كلمة المرور أدناه. (الحد اليومي لحساب Gmail العادي ~500 إيميل/يوم).</span>
        </div>

        <form id="mailConfigForm" class="form-stack">
          <div class="field-2">
            <div class="field">
              <label for="mDriver">Driver</label>
              <select id="mDriver" name="driver">
                <option value="smtp">SMTP (Mailpit / Gmail)</option>
                <option value="brevo_api">Brevo HTTPS API (Port 443)</option>
              </select>
            </div>
            <div class="field">
              <label for="mEncryption">Encryption</label>
              <select id="mEncryption" name="encryption">
                <option value="none">None (Mailpit)</option>
                <option value="tls">STARTTLS (587 — Gmail)</option>
                <option value="ssl">SSL (465)</option>
                <option value="https">HTTPS API (443)</option>
              </select>
            </div>
          </div>
          <div class="field-2">
            <div class="field"><label for="mHost">Host / Endpoint</label><input type="text" id="mHost" name="host" dir="ltr"></div>
            <div class="field"><label for="mPort">Port</label><input type="number" id="mPort" name="port" dir="ltr"></div>
          </div>
          <div class="field-2">
            <div class="field"><label for="mUser" data-i18n="lbl_muser">بريد Gmail (Username)</label><input type="text" id="mUser" name="username" dir="ltr" placeholder="yourname@gmail.com"></div>
            <div class="field"><label for="mPass" data-i18n="lbl_mpass">App Password / API Key</label><input type="password" id="mPass" name="password" dir="ltr" placeholder="••••••••"></div>
          </div>
          <div class="field-2">
            <div class="field"><label for="mFrom" data-i18n="lbl_mfrom">البريد المُرسل (From Email)</label><input type="email" id="mFrom" name="from_address" dir="ltr" required></div>
            <div class="field"><label for="mDelay" data-i18n="lbl_mdelay">فاصل بين كل إيميل (ms)</label><input type="number" id="mDelay" name="delay_ms" min="0" max="10000" dir="ltr"></div>
          </div>
          <button type="submit" class="btn-gold" data-i18n="btn_save_mail">حفظ إعدادات الإرسال</button>
        </form>
      </div>
    </div>

    <!-- CHANNEL B: WHATSAPP (PNG EXPORT + studentsPhones.php + OPTIONAL META API) -->
    <div id="channelWhatsApp" class="channel-grid" hidden>
      <div class="sub-box">
        <div class="sub-box-head">
          <h3 data-i18n="wa_card_title">1. تحميل البطاقة كصورة PNG ونسخ رسالة الواتساب</h3>
        </div>
        <p class="muted" data-i18n="wa_card_hint">حمّل البطاقة المختارة كصورة عالية الجودة (PNG) لإرسالها مباشرة في جروب الدفعة أو للطلاب على واتساب — مجاناً 100% وبدون أي خطر حظر.</p>
        <div class="btn-row">
          <button type="button" class="btn-emerald" id="downloadPngBtn" data-i18n="btn_png">تحميل البطاقة كصورة PNG</button>
          <button type="button" class="btn-outline" id="copyWaTextBtn" data-i18n="btn_copy_wa">نسخ نص رسالة واتساب</button>
        </div>
        <div class="field" style="margin-top:0.9rem;">
          <label for="waCaptionBox" data-i18n="lbl_wa_caption">نص رسالة الواتساب (قابل للتعديل)</label>
          <textarea id="waCaptionBox" rows="8"></textarea>
        </div>

        <details class="meta-details">
          <summary data-i18n="wa_meta_summary">متقدم (اختياري): الإرسال التلقائي بضغطة زر عبر Meta WhatsApp Cloud API الرسمي</summary>
          <div class="meta-inner">
            <p class="muted" data-i18n="wa_meta_hint">يتطلب حساب Meta Business ورقم واتساب مخصص ورسوم بسيطة لكل رسالة من Meta. بدون هذا الخيار يمكنك الإرسال مجاناً من القائمة على اليسار.</p>
            <form id="waMetaForm" class="form-stack">
              <div class="field-2">
                <div class="field"><label for="waPhoneId">Meta Phone Number ID</label><input type="text" id="waPhoneId" dir="ltr"></div>
                <div class="field"><label for="waToken">Permanent Access Token</label><input type="password" id="waToken" dir="ltr" placeholder="EAA..."></div>
              </div>
              <div class="btn-row">
                <button type="submit" class="btn-outline" data-i18n="btn_save_meta">حفظ إعدادات Meta API</button>
                <button type="button" class="btn-emerald" id="sendAllWaMetaBtn" data-i18n="btn_send_wa_meta">إرسال تلقائي لجميع الأرقام (Meta API)</button>
              </div>
            </form>
            <div id="waMetaLog" class="log-box" hidden></div>
          </div>
        </details>
      </div>

      <div class="sub-box">
        <div class="sub-box-head">
          <h3 data-i18n="wa_file_title">2. قائمة الأرقام من ملف <code>studentsPhones.php</code></h3>
          <div class="btn-row">
            <button type="button" class="btn-ghost-sm" id="resetWaChecksBtn" data-i18n="btn_reset_chk">تصفير علامات التم</button>
            <button type="button" class="btn-ghost-sm" id="reloadPhonesBtn" data-i18n="btn_reload">إعادة قراءة الملف</button>
          </div>
        </div>
        <p class="muted" data-i18n="wa_file_hint">أضف أرقام الطلاب بكود الدولة (مصر: 2010xxxxxxxx — الأرقام المصرية التي تبدأ بـ 01 تُحوّل تلقائياً إلى 201).</p>
        <textarea id="phonesTextarea" rows="4" class="mono-area" dir="ltr"><?= $e(implode("\n", $phones)) ?></textarea>
        <div class="btn-row" style="margin-bottom:0.9rem;">
          <button type="button" class="btn-outline" id="savePhonesBtn" data-i18n="btn_save_phones">حفظ في studentsPhones.php</button>
          <span class="muted" id="phonesCountNote"><?= count($phones) ?> numbers</span>
        </div>

        <div id="waQuickList" class="wa-list"></div>
      </div>
    </div>
  </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js" defer></script>
<script src="assets/app.js?v=20261204" defer></script>
</body>
</html>
