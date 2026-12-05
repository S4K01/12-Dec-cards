/**
 * 12/DEC Static Graduation Invitation Studio Controller
 * - 25 Pure-Typographic Luxury Designs (Pre / Post Ceremony, AR / EN)
 * - Live Preview + 2x High-Res PNG Export for WhatsApp
 * - Email Blast reading studentsEmails.php (Mailpit / Gmail App Password / Brevo API)
 * - WhatsApp Quick-Send reading studentsPhones.php + Optional Official Meta Cloud API
 */
(function () {
  'use strict';

  const boot = JSON.parse(document.getElementById('studioBootstrap')?.textContent || '{}');

  const I18N = {
    ar: {
      app_title: 'استوديو بطاقات التخرج — إرسال موحّد',
      app_sub: '25 تصميم فاخر • رسالة ثابتة بدون أسماء طلاب • بريد إلكتروني + واتساب',
      phase_pre: 'قبل الحفل (دعوة)',
      phase_post: 'بعد الحفل (شكر وذكريات)',
      step1_title: 'اختر تصميم البطاقة (25 تصميم فاخر)',
      search_ph: 'ابحث عن تصميم أو رقم...',
      f_all: 'الكل (25)',
      f_dark: 'داكن فاخر',
      f_ivory: 'عاجي كلاسيك',
      f_botanical: 'زخارف وشرائط',
      step2_title: 'تعديل جميع عناصر البطاقة والمعاينة الحية',
      dev_desktop: 'كمبيوتر (640px)',
      dev_mobile: 'موبايل (375px)',
      btn_png: 'تحميل البطاقة كصورة PNG',
      btn_reset: 'إعادة للافتراضي',
      tab_content: 'النصوص والإهداء',
      tab_identity: 'الرأس والهوية',
      tab_details: 'الموعد والزر',
      tab_design: 'الألوان والعناصر',
      editor_click_tip: 'تلميح: اضغط على أي نص داخل معاينة البطاقة للانتقال مباشرة إلى خانته وتعديله. يمكنك مسح أي خانة لإخفائها.',
      lbl_subject: 'عنوان الإيميل الثابت (يصل لجميع الطلاب بنفس العنوان)',
      lbl_headline: 'العنوان الرئيسي على البطاقة',
      lbl_subhead: 'العنوان الفرعي',
      lbl_dedication: 'عبارة الترحيب فوق الاسم (داخل اللوحة)',
      lbl_greeting: 'التحية العامة على البطاقة (بدل اسم الطالب)',
      lbl_department: 'القسم / التخصص (في اللوحة)',
      lbl_honors: 'وصف المناسبة / المرتبة',
      lbl_message: 'نص الدعوة أو رسالة الشكر الثابتة',
      lbl_hallbox: 'عنوان خانة القاعة (لتصميم بطاقة VIP #16)',
      lbl_brand: 'شعار / رمز البطاقة (مثل 12/DEC)',
      lbl_edition: 'وسم الإصدار (مثل VIP KEEPSAKE / EDITION)',
      lbl_classyear: 'سنة التخرج (داخل الميدالية/الرأس)',
      lbl_code: 'شارة / كود البطاقة (تصميم #09)',
      lbl_university: 'اسم الجامعة / الجهة المنظمة',
      lbl_college: 'اسم الكلية / المؤسسة',
      lbl_batch: 'اسم الدفعة / الوسم',
      lbl_day: 'اليوم',
      lbl_month: 'الشهر',
      lbl_daynum: 'الرقم',
      lbl_year: 'السنة',
      lbl_time: 'الوقت',
      lbl_venue: 'المكان / القاعة',
      lbl_doors: 'فتح الأبواب',
      lbl_seat: 'ملاحظة الحضور / القاعة',
      lbl_dress: 'الزي الرسمي (Dress Code)',
      lbl_cta: 'نص الزر على البطاقة (امسحه لإخفائه)',
      lbl_link: 'رابط الزر / ألبوم الذكريات',
      lbl_sig: 'التوقيع',
      lbl_footer: 'ملاحظة التذييل أسفل البطاقة',
      sec_colors: 'ألوان البطاقة',
      c_outer: 'خلفية الإيميل',
      c_bg: 'إطار البطاقة',
      c_gold: 'اللون الذهبي',
      c_card: 'سطح البطاقة',
      c_text: 'النص الرئيسي',
      c_cta_txt: 'نص الزر',
      sec_typo: 'الخط والتنسيق',
      lbl_font: 'نوع الخط',
      opt_default: 'افتراضي التصميم',
      lbl_align: 'المحاذاة',
      opt_center: 'توسيط (Center)',
      opt_start: 'بداية السطر (Start)',
      lbl_radius: 'تدوير الحواف',
      opt_sharp: 'حادة (0px)',
      opt_classic: 'كلاسيك (8px)',
      opt_soft: 'ناعمة (18px)',
      lbl_title_sz: 'حجم العنوان الرئيسي',
      lbl_body_sz: 'حجم نص الرسالة',
      sec_sections: 'إظهار / إخفاء أقسام البطاقة',
      tog_header: 'الرأس والجامعة',
      tog_plaque: 'لوحة الإهداء والترحيب',
      tog_date: 'بلوك التاريخ والوقت',
      tog_venue: 'المكان وفتح الأبواب',
      tog_cta: 'زر التفاصيل / الرابط',
      tog_footer: 'التوقيع والتذييل',
      preview_subj: 'الموضوع:',
      step3_title: 'طريقة الإرسال: بريد إلكتروني (Gmail / Mailpit) أو واتساب',
      ch_email: 'إرسال بالإيميل',
      ch_wa: 'إرسال بواتساب + PNG',
      em_file_title: 'قائمة الإيميلات من ملف studentsEmails.php',
      em_file_hint: 'يمكنك تعديل ملف studentsEmails.php مباشرة أو لصق كل الإيميلات هنا (إيميل واحد في كل سطر) والضغط على حفظ.',
      btn_reload: 'إعادة قراءة الملف',
      btn_save_emails: 'حفظ في studentsEmails.php',
      em_test_title: '1. تجربة سريعة على إيميلك أولاً',
      btn_send_test: 'إرسال تجربة',
      em_blast_title: '2. إرسال البطاقة الثابتة لجميع الطلاب في studentsEmails.php',
      btn_send_all: 'إرسال للجميع الآن',
      btn_stop: 'إيقاف',
      smtp_title: 'إعدادات البريد (Mailpit للتجربة / Gmail للإرسال الفعلي)',
      gmail_tip_title: 'كيف ترسل من Gmail؟',
      gmail_tip_body: 'فعّل التحقق بخطوتين في حساب Google ثم أنشئ App Password من 16 حرف (myaccount.google.com/apppasswords) وضعه في خانة كلمة المرور أدناه. (الحد اليومي لحساب Gmail العادي ~500 إيميل/يوم).',
      lbl_muser: 'بريد Gmail (Username)',
      lbl_mpass: 'App Password / API Key',
      lbl_mfrom: 'البريد المُرسل (From Email)',
      lbl_mdelay: 'فاصل بين كل إيميل (ms)',
      btn_save_mail: 'حفظ إعدادات الإرسال',
      wa_card_title: '1. تحميل البطاقة كصورة PNG ونسخ رسالة الواتساب',
      wa_card_hint: 'حمّل البطاقة المختارة كصورة عالية الجودة (PNG) لإرسالها مباشرة في جروب الدفعة أو للطلاب على واتساب — مجاناً 100% وبدون أي خطر حظر.',
      btn_copy_wa: 'نسخ نص رسالة واتساب',
      lbl_wa_caption: 'نص رسالة الواتساب (قابل للتعديل)',
      wa_meta_summary: 'متقدم (اختياري): الإرسال التلقائي بضغطة زر عبر Meta WhatsApp Cloud API الرسمي',
      wa_meta_hint: 'يتطلب حساب Meta Business ورقم واتساب مخصص ورسوم بسيطة لكل رسالة من Meta. بدون هذا الخيار يمكنك الإرسال مجاناً من القائمة المجاورة.',
      btn_save_meta: 'حفظ إعدادات Meta API',
      btn_send_wa_meta: 'إرسال تلقائي لجميع الأرقام (Meta API)',
      wa_file_title: '2. قائمة الأرقام من ملف studentsPhones.php',
      wa_file_hint: 'أضف أرقام الطلاب بكود الدولة (مصر: 2010xxxxxxxx — الأرقام المصرية التي تبدأ بـ 01 تُحوّل تلقائياً إلى 201).',
      btn_reset_chk: 'تصفير علامات التم',
      btn_save_phones: 'حفظ في studentsPhones.php',
      open_wa: 'فتح في واتساب',
      opened_mark: 'تم الفتح ✓',
    },
    en: {
      app_title: '12/DEC Static Graduation Invitation Studio',
      app_sub: '25 Luxury Card Designs • One Static Message (No Student Names) • Email + WhatsApp',
      phase_pre: 'Pre-Ceremony (Invite)',
      phase_post: 'Post-Ceremony (Recap)',
      step1_title: 'Choose Card Design (25 Luxury Themes)',
      search_ph: 'Search design by name or #...',
      f_all: 'All (25)',
      f_dark: 'Dark Luxury',
      f_ivory: 'Ivory & Classic',
      f_botanical: 'Botanical & Ribbon',
      step2_title: 'Edit Every Card Element & Live Preview',
      dev_desktop: 'Desktop (640px)',
      dev_mobile: 'Mobile (375px)',
      btn_png: 'Download Card as PNG',
      btn_reset: 'Reset Defaults',
      tab_content: 'Content & Text',
      tab_identity: 'Header & Identity',
      tab_details: 'Date, Venue & CTA',
      tab_design: 'Colors & Elements',
      editor_click_tip: 'Tip: Click any text inside the live card preview to jump straight to its input. Clear any field to hide it.',
      lbl_subject: 'Static Email Subject (Exact Subject Sent to Everyone)',
      lbl_headline: 'Card Main Headline',
      lbl_subhead: 'Sub-Headline',
      lbl_dedication: 'Dedication Eyebrow (Above Greeting)',
      lbl_greeting: 'General Greeting on Card (Instead of Student Name)',
      lbl_department: 'Department / Major (In Plaque)',
      lbl_honors: 'Event Subtitle / Honors Line',
      lbl_message: 'Static Invitation / Thank-You Message',
      lbl_hallbox: 'Hall Box Label (VIP Pass #16)',
      lbl_brand: 'Brand / Monogram Mark (e.g. 12/DEC)',
      lbl_edition: 'Edition Tag (e.g. VIP KEEPSAKE / EDITION)',
      lbl_classyear: 'Class Year (Medallion / Header)',
      lbl_code: 'Badge / Code Label (Design #09)',
      lbl_university: 'University / Organization Name',
      lbl_college: 'College / Faculty Name',
      lbl_batch: 'Batch / Class Label',
      lbl_day: 'Day',
      lbl_month: 'Month',
      lbl_daynum: 'Day #',
      lbl_year: 'Year',
      lbl_time: 'Time',
      lbl_venue: 'Venue / Hall',
      lbl_doors: 'Doors Open',
      lbl_seat: 'Seating / Hall Note',
      lbl_dress: 'Dress Code',
      lbl_cta: 'Button Label (Clear to Hide Button)',
      lbl_link: 'Button URL / Memories Gallery Link',
      lbl_sig: 'Signature',
      lbl_footer: 'Footer Note (Bottom of Card)',
      sec_colors: 'Card Colors',
      c_outer: 'Email Backdrop',
      c_bg: 'Card Frame',
      c_gold: 'Accent / Gold',
      c_card: 'Card Surface',
      c_text: 'Main Text',
      c_cta_txt: 'Button Text',
      sec_typo: 'Typography & Layout',
      lbl_font: 'Font Family',
      opt_default: 'Design Default',
      lbl_align: 'Text Alignment',
      opt_center: 'Centered',
      opt_start: 'Start Aligned',
      lbl_radius: 'Corner Radius',
      opt_sharp: 'Sharp (0px)',
      opt_classic: 'Classic (8px)',
      opt_soft: 'Soft (18px)',
      lbl_title_sz: 'Headline Size',
      lbl_body_sz: 'Body Text Size',
      sec_sections: 'Show / Hide Card Sections',
      tog_header: 'Header & University',
      tog_plaque: 'Dedication Plaque',
      tog_date: 'Date & Time Block',
      tog_venue: 'Venue & Doors Open',
      tog_cta: 'CTA Button / Link',
      tog_footer: 'Signature & Footer',
      preview_subj: 'Subject:',
      step3_title: 'Choose Channel: Email (Gmail / Mailpit) or WhatsApp',
      ch_email: 'Send via Email',
      ch_wa: 'Send via WhatsApp + PNG',
      em_file_title: 'Emails Loaded from studentsEmails.php',
      em_file_hint: 'Edit studentsEmails.php directly in your editor, or paste emails below (one per line) and click Save.',
      btn_reload: 'Reload File',
      btn_save_emails: 'Save to studentsEmails.php',
      em_test_title: '1. Quick Test Send to Yourself First',
      btn_send_test: 'Send Test',
      em_blast_title: '2. Send Static Card to ALL Emails in studentsEmails.php',
      btn_send_all: 'Send to All Now',
      btn_stop: 'Stop',
      smtp_title: 'Mail Transport (Mailpit Sandbox / Real Gmail App Password)',
      gmail_tip_title: 'How to send from Gmail?',
      gmail_tip_body: 'Enable 2-Step Verification on your Google Account, create a 16-char App Password (myaccount.google.com/apppasswords), and paste it below. Free @gmail.com limit is ~500 emails/day.',
      lbl_muser: 'Gmail Address (Username)',
      lbl_mpass: 'App Password / API Key',
      lbl_mfrom: 'From Email',
      lbl_mdelay: 'Delay Between Emails (ms)',
      btn_save_mail: 'Save Mail Settings',
      wa_card_title: '1. Download Card as PNG & Copy WhatsApp Caption',
      wa_card_hint: 'Download the chosen card as a crisp high-res PNG image to post straight to your Class WhatsApp Group or send privately — 100% free with zero ban risk.',
      btn_copy_wa: 'Copy WhatsApp Caption',
      lbl_wa_caption: 'WhatsApp Caption (Editable)',
      wa_meta_summary: 'Advanced (Optional): Official Meta WhatsApp Cloud API Auto-Send',
      wa_meta_hint: 'Requires Meta Business Account + dedicated number + small Meta fee per message. Without this, use the free quick-send list beside it.',
      btn_save_meta: 'Save Meta API Settings',
      btn_send_wa_meta: 'Auto-Send Text to All Numbers (Meta API)',
      wa_file_title: '2. Phone Numbers from studentsPhones.php',
      wa_file_hint: 'Add numbers with country code (Egypt: 2010xxxxxxxx — local 01 numbers auto-convert to 201).',
      btn_reset_chk: 'Reset Checkmarks',
      btn_save_phones: 'Save to studentsPhones.php',
      open_wa: 'Open WhatsApp',
      opened_mark: 'Opened ✓',
    },
  };

  const FIELD_MAP = {
    subject:          { id: 'fSubject',         tab: 'content',  type: 'text' },
    headline:         { id: 'fHeadline',        tab: 'content',  type: 'text' },
    sub_headline:     { id: 'fSubHeadline',     tab: 'content',  type: 'text' },
    dedication_label: { id: 'fDedicationLabel', tab: 'content',  type: 'text' },
    greeting:         { id: 'fGreeting',        tab: 'content',  type: 'text' },
    department:       { id: 'fDepartment',      tab: 'content',  type: 'text' },
    honors_tier:      { id: 'fHonorsTier',      tab: 'content',  type: 'text' },
    message:          { id: 'fMessage',         tab: 'content',  type: 'text' },
    hall_box_label:   { id: 'fHallBoxLabel',    tab: 'content',  type: 'text' },

    brand_mark:       { id: 'fBrandMark',       tab: 'identity', type: 'text' },
    edition_tag:      { id: 'fEditionTag',      tab: 'identity', type: 'text' },
    class_year:       { id: 'fClassYear',       tab: 'identity', type: 'text' },
    student_code:     { id: 'fStudentCode',     tab: 'identity', type: 'text' },
    university:       { id: 'fUniversity',      tab: 'identity', type: 'text' },
    college:          { id: 'fCollege',         tab: 'identity', type: 'text' },
    batch_label:      { id: 'fBatchLabel',      tab: 'identity', type: 'text' },

    date_day:         { id: 'fDay',             tab: 'details',  type: 'text' },
    date_month:       { id: 'fMonth',           tab: 'details',  type: 'text' },
    date_day_num:     { id: 'fDayNum',          tab: 'details',  type: 'text' },
    date_year:        { id: 'fYear',            tab: 'details',  type: 'text' },
    date_time:        { id: 'fTime',            tab: 'details',  type: 'text' },
    venue:            { id: 'fVenue',           tab: 'details',  type: 'text' },
    doors_open:       { id: 'fDoors',           tab: 'details',  type: 'text' },
    seat_label:       { id: 'fSeatLabel',       tab: 'details',  type: 'text' },
    dress_code:       { id: 'fDressCode',       tab: 'details',  type: 'text' },
    cta_label:        { id: 'fCtaLabel',        tab: 'details',  type: 'text' },
    memories_link:    { id: 'fMemories',        tab: 'details',  type: 'text' },
    signature:        { id: 'fSignature',       tab: 'details',  type: 'text' },
    footer_note:      { id: 'fFooterNote',      tab: 'details',  type: 'text' },

    outer_bg_color:   { id: 'fCOuterBg',        tab: 'design',   type: 'color',  palKey: 'outer_bg' },
    primary_color:    { id: 'fCPrimary',        tab: 'design',   type: 'color',  palKey: 'primary' },
    surface_color:    { id: 'fCSurface',        tab: 'design',   type: 'color',  palKey: 'surface' },
    accent_color:     { id: 'fCAccent',         tab: 'design',   type: 'color',  palKey: 'accent' },
    text_color:       { id: 'fCText',           tab: 'design',   type: 'color',  palKey: 'text' },
    cta_text_color:   { id: 'fCCtaText',        tab: 'design',   type: 'color',  palKey: 'cta_text' },

    font_family:      { id: 'fFontFamily',      tab: 'design',   type: 'select', styleKey: 'font_family' },
    card_align:       { id: 'fCardAlign',       tab: 'design',   type: 'select', styleKey: 'card_align' },
    card_radius:      { id: 'fCardRadius',      tab: 'design',   type: 'select', styleKey: 'card_radius' },
    title_size:       { id: 'fTitleSize',       tab: 'design',   type: 'range',  styleKey: 'title_size', minNonZero: 18, valId: 'titleSizeVal' },
    body_size:        { id: 'fBodySize',        tab: 'design',   type: 'range',  styleKey: 'body_size',  minNonZero: 11, valId: 'bodySizeVal' },

    show_header:      { id: 'tShowHeader',      tab: 'design',   type: 'bool',   showKey: 'header' },
    show_plaque:      { id: 'tShowPlaque',      tab: 'design',   type: 'bool',   showKey: 'plaque' },
    show_date:        { id: 'tShowDate',        tab: 'design',   type: 'bool',   showKey: 'date' },
    show_venue:       { id: 'tShowVenue',       tab: 'design',   type: 'bool',   showKey: 'venue' },
    show_cta:         { id: 'tShowCta',         tab: 'design',   type: 'bool',   showKey: 'cta' },
    show_footer:      { id: 'tShowFooter',      tab: 'design',   type: 'bool',   showKey: 'footer' },
  };

  let state = {
    slug: (boot.designs && boot.designs[0] ? boot.designs[0].slug : '01_royal_plum_gold_glitter'),
    phase: 'pre_ceremony',
    lang: 'ar',
    emails: boot.emails || [],
    phones: boot.phones || [],
    mail: boot.mail || {},
    waMeta: boot.whatsapp_meta || {},
    stopRequested: false,
    dirtyFields: new Set(),
  };

  let previewTimer = null;
  let previewReqSeq = 0;
  let lastPreviewScrollTop = 0;

  function toast(msg, isErr = false) {
    const el = document.getElementById('toastBanner');
    if (!el) return;
    el.textContent = msg;
    el.classList.toggle('is-err', Boolean(isErr));
    el.hidden = false;
    clearTimeout(el._t);
    el._t = setTimeout(() => { el.hidden = true; }, 4000);
  }

  async function api(action, body = null) {
    const opts = body !== null
      ? { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) }
      : { method: 'GET' };
    const res = await fetch('?action=' + encodeURIComponent(action), opts);
    return res.json();
  }

  function applyUiLang(lang) {
    state.lang = lang;
    document.documentElement.lang = lang;
    document.documentElement.dir = lang === 'ar' ? 'rtl' : 'ltr';
    const dict = I18N[lang] || I18N.ar;
    document.querySelectorAll('[data-i18n]').forEach((el) => {
      const k = el.getAttribute('data-i18n');
      if (dict[k]) el.textContent = dict[k];
    });
    document.querySelectorAll('[data-i18n-placeholder]').forEach((el) => {
      const k = el.getAttribute('data-i18n-placeholder');
      if (dict[k]) el.placeholder = dict[k];
    });
    document.querySelectorAll('.mini-name, .tile-title').forEach((el) => {
      const txt = el.getAttribute('data-' + lang);
      if (txt) el.textContent = txt;
    });
    renderWaQuickList();
  }

  function switchEditorTab(tabName) {
    document.querySelectorAll('.js-ed-tab').forEach((btn) => {
      btn.classList.toggle('is-active', btn.getAttribute('data-tab') === tabName);
    });
    document.querySelectorAll('.ed-pane').forEach((pane) => {
      pane.hidden = pane.getAttribute('data-pane') !== tabName;
    });
  }

  function updateRangeLabel(cfg, rawVal) {
    if (!cfg || !cfg.valId) return;
    const out = document.getElementById(cfg.valId);
    if (!out) return;
    const n = Number(rawVal) || 0;
    if (n <= 0) {
      out.textContent = 'Auto';
    } else {
      const clamped = cfg.minNonZero ? Math.max(cfg.minNonZero, n) : n;
      out.textContent = clamped + 'px';
    }
  }

  function focusEditorField(fieldKey) {
    const cfg = FIELD_MAP[fieldKey];
    if (!cfg) return;
    switchEditorTab(cfg.tab);
    const el = document.getElementById(cfg.id);
    if (!el) return;
    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    el.focus({ preventScroll: true });
    if (typeof el.select === 'function' && (el.tagName === 'TEXTAREA' || (el.tagName === 'INPUT' && (el.type === 'text' || el.type === 'url')))) {
      el.select();
    }
    el.classList.remove('is-flash-focus');
    void el.offsetWidth;
    el.classList.add('is-flash-focus');
    clearTimeout(el._flashT);
    el._flashT = setTimeout(() => el.classList.remove('is-flash-focus'), 1150);
  }

  function collectCustomFields() {
    if (state.dirtyFields.size === 0) return {};
    const out = {};
    state.dirtyFields.forEach((key) => {
      const cfg = FIELD_MAP[key];
      if (!cfg) return;
      const el = document.getElementById(cfg.id);
      if (!el) return;
      if (cfg.type === 'bool') {
        out[key] = Boolean(el.checked);
      } else if (cfg.type === 'range') {
        const n = Number(el.value) || 0;
        out[key] = n > 0 && cfg.minNonZero ? Math.max(cfg.minNonZero, n) : n;
      } else {
        out[key] = el.value;
      }
    });
    return out;
  }

  function populateFieldsFromDefaults(d, forceAll = false) {
    if (!d) return;
    Object.entries(FIELD_MAP).forEach(([key, cfg]) => {
      if (!forceAll && state.dirtyFields.has(key)) return;
      const el = document.getElementById(cfg.id);
      if (!el) return;

      if (cfg.type === 'color') {
        const val = d.palette && d.palette[cfg.palKey] ? d.palette[cfg.palKey] : el.value;
        if (/^#[0-9a-f]{6}$/i.test(val)) el.value = val;
      } else if (cfg.type === 'bool') {
        el.checked = d.show && typeof d.show[cfg.showKey] === 'boolean' ? d.show[cfg.showKey] : true;
      } else if (cfg.type === 'select') {
        const val = d.style && d.style[cfg.styleKey] !== undefined ? String(d.style[cfg.styleKey]) : 'default';
        el.value = val;
      } else if (cfg.type === 'range') {
        const val = d.style && d.style[cfg.styleKey] !== undefined ? Number(d.style[cfg.styleKey]) : 0;
        el.value = String(val);
        updateRangeLabel(cfg, val);
      } else {
        el.value = d[key] !== undefined && d[key] !== null ? String(d[key]) : '';
      }
    });
  }

  function wirePreviewClickToEdit(iframe) {
    try {
      const doc = iframe.contentDocument;
      if (!doc || !doc.head || !doc.body) return;

      if (!doc.getElementById('studioEditOverlayStyle')) {
        const st = doc.createElement('style');
        st.id = 'studioEditOverlayStyle';
        st.textContent = [
          'html:not(.is-exporting) [data-edit-field]{cursor:pointer!important;outline:1.5px dashed transparent;outline-offset:2px;border-radius:3px;transition:outline-color .15s ease,background-color .15s ease;}',
          'html:not(.is-exporting) [data-edit-field]:hover{outline-color:rgba(212,175,55,.95)!important;background-color:rgba(212,175,55,.15)!important;}',
        ].join('');
        doc.head.appendChild(st);
      }

      doc.addEventListener('click', (ev) => {
        const target = ev.target && ev.target.closest ? ev.target.closest('[data-edit-field]') : null;
        if (target) {
          ev.preventDefault();
          ev.stopPropagation();
          const fieldKey = target.getAttribute('data-edit-field');
          if (fieldKey) focusEditorField(fieldKey);
          return;
        }
        const anchor = ev.target && ev.target.closest ? ev.target.closest('a') : null;
        if (anchor) ev.preventDefault();
      });

      if (lastPreviewScrollTop > 0 && iframe.contentWindow) {
        iframe.contentWindow.scrollTo(0, lastPreviewScrollTop);
      }
    } catch {
      // Ignore cross-frame access issues if any
    }
  }

  async function refreshPreview(mode = 'keep') {
    const isReset = mode === true || mode === 'reset';
    const isSync = mode === 'sync';
    if (isReset) {
      state.dirtyFields.clear();
      lastPreviewScrollTop = 0;
    }

    const iframe = document.getElementById('cardPreviewFrame');
    if (!isReset && !isSync && iframe && iframe.contentWindow) {
      try {
        lastPreviewScrollTop = iframe.contentWindow.scrollY || 0;
      } catch {
        lastPreviewScrollTop = 0;
      }
    }

    const seq = ++previewReqSeq;
    const res = await api('preview', {
      slug: state.slug,
      phase: state.phase,
      lang: state.lang,
      custom: collectCustomFields(),
    });
    if (!res.ok || seq !== previewReqSeq) return;
    if (isReset) {
      populateFieldsFromDefaults(res.defaults, true);
    } else if (isSync) {
      populateFieldsFromDefaults(res.defaults, false);
    }
    document.getElementById('liveSubjectText').textContent = res.subject || '';
    if (iframe) iframe.srcdoc = res.html || '';
    document.getElementById('waCaptionBox').value = res.whatsapp_text || '';
    renderWaQuickList();
  }

  function schedulePreview(fieldKey) {
    if (fieldKey) state.dirtyFields.add(fieldKey);
    clearTimeout(previewTimer);
    previewTimer = setTimeout(() => refreshPreview('keep'), 180);
  }

  async function downloadCardPng() {
    const iframe = document.getElementById('cardPreviewFrame');
    if (!iframe || !iframe.contentDocument || typeof window.html2canvas !== 'function') {
      toast('Preview is still loading, please try again in 1 second', true);
      return;
    }
    const doc = iframe.contentDocument;
    try {
      toast(state.lang === 'ar' ? 'جاري تجهيز صورة البطاقة عالية الجودة...' : 'Rendering high-res PNG card...');
      doc.documentElement.classList.add('is-exporting');
      const target = doc.querySelector('table table') || doc.body;
      const canvas = await window.html2canvas(target, {
        scale: 2,
        useCORS: true,
        backgroundColor: null,
        windowWidth: 660,
      });
      const link = document.createElement('a');
      link.download = `12DEC_${state.slug}_${state.phase}_${state.lang}.png`;
      link.href = canvas.toDataURL('image/png');
      link.click();
      toast(state.lang === 'ar' ? 'تم تحميل البطاقة كصورة PNG بنجاح!' : 'Card PNG downloaded!');
    } catch (err) {
      toast('PNG export error: ' + err.message, true);
    } finally {
      doc.documentElement.classList.remove('is-exporting');
    }
  }

  function getWaCheckedMap() {
    try {
      return JSON.parse(localStorage.getItem('dec12_wa_sent') || '{}');
    } catch {
      return {};
    }
  }

  function markWaPhoneSent(phone) {
    const map = getWaCheckedMap();
    map[phone] = true;
    localStorage.setItem('dec12_wa_sent', JSON.stringify(map));
  }

  function renderWaQuickList() {
    const box = document.getElementById('waQuickList');
    if (!box) return;
    const dict = I18N[state.lang] || I18N.ar;
    const checked = getWaCheckedMap();
    const caption = document.getElementById('waCaptionBox')?.value || '';
    if (!state.phones.length) {
      box.innerHTML = `<p class="muted">No phone numbers in studentsPhones.php yet.</p>`;
      return;
    }
    box.innerHTML = state.phones.map((phone) => {
      const isSent = Boolean(checked[phone]);
      const url = `https://wa.me/${encodeURIComponent(phone)}?text=${encodeURIComponent(caption)}`;
      return `
        <div class="wa-row ${isSent ? 'is-sent' : ''}" data-phone="${phone}">
          <div>
            <span class="wa-phone" dir="ltr">+${phone}</span>
            ${isSent ? `<span class="wa-status"> • ${dict.opened_mark}</span>` : ''}
          </div>
          <a href="${url}" target="_blank" rel="noopener" class="btn-emerald js-wa-open" data-phone="${phone}">${dict.open_wa}</a>
        </div>
      `;
    }).join('');

    box.querySelectorAll('.js-wa-open').forEach((a) => {
      a.addEventListener('click', () => {
        const p = a.getAttribute('data-phone');
        if (p) {
          markWaPhoneSent(p);
          setTimeout(renderWaQuickList, 100);
        }
      });
    });
  }

  function populateMailForm(m) {
    document.getElementById('mDriver').value = m.driver || 'smtp';
    document.getElementById('mEncryption').value = m.encryption || 'none';
    document.getElementById('mHost').value = m.host || 'mailpit';
    document.getElementById('mPort').value = m.port || 1025;
    document.getElementById('mUser').value = m.username || '';
    document.getElementById('mPass').value = '';
    document.getElementById('mPass').placeholder = m.has_password ? '•••••••• (saved)' : 'App Password / API Key';
    document.getElementById('mFrom').value = m.from_address || 'invitations@example.test';
    document.getElementById('mDelay').value = m.delay_ms ?? 600;
  }

  function updateCountDisplays() {
    document.getElementById('emailCountPill').textContent = String(state.emails.length);
    document.getElementById('emailsCountNote').textContent = `${state.emails.length} emails ready in studentsEmails.php`;
    document.getElementById('phoneCountPill').textContent = String(state.phones.length);
    document.getElementById('phonesCountNote').textContent = `${state.phones.length} numbers in studentsPhones.php`;
  }

  document.addEventListener('DOMContentLoaded', () => {
    populateMailForm(state.mail);
    document.getElementById('waPhoneId').value = state.waMeta.phone_number_id || '';
    if (state.waMeta.has_token) {
      document.getElementById('waToken').placeholder = '•••••••• (saved)';
    }

    // Theme toggle
    const savedTheme = localStorage.getItem('dec12_simple_theme');
    if (savedTheme === 'light' || savedTheme === 'dark') {
      document.documentElement.setAttribute('data-theme', savedTheme);
    }
    document.getElementById('themeToggleBtn')?.addEventListener('click', () => {
      const next = document.documentElement.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
      document.documentElement.setAttribute('data-theme', next);
      localStorage.setItem('dec12_simple_theme', next);
    });

    // Phase toggle (Pre vs Post Ceremony)
    document.querySelectorAll('.js-phase').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.js-phase').forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        state.phase = btn.getAttribute('data-phase') || 'pre_ceremony';
        refreshPreview(true);
      });
    });

    // Language toggle (AR vs EN)
    document.querySelectorAll('.js-lang').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.js-lang').forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        applyUiLang(btn.getAttribute('data-lang') || 'ar');
        refreshPreview(true);
      });
    });

    // Channel switch (Email vs WhatsApp)
    document.querySelectorAll('.js-channel').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.js-channel').forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        const ch = btn.getAttribute('data-ch');
        document.getElementById('channelEmail').hidden = ch !== 'email';
        document.getElementById('channelWhatsApp').hidden = ch !== 'whatsapp';
      });
    });

    // 25 Design Tiles click + filter
    document.querySelectorAll('#designsGrid .design-tile').forEach((tile) => {
      tile.addEventListener('click', () => {
        document.querySelectorAll('#designsGrid .design-tile').forEach((t) => t.classList.remove('is-active'));
        tile.classList.add('is-active');
        state.slug = tile.getAttribute('data-slug') || state.slug;
        lastPreviewScrollTop = 0;
        refreshPreview('sync');
      });
    });

    let activeFilter = 'all';
    function filterTiles() {
      const q = (document.getElementById('designSearch')?.value || '').trim().toLowerCase();
      document.querySelectorAll('#designsGrid .design-tile').forEach((tile) => {
        const gOk = activeFilter === 'all' || tile.getAttribute('data-group') === activeFilter;
        const qOk = q === '' || (tile.getAttribute('data-search') || '').includes(q);
        tile.hidden = !(gOk && qOk);
      });
    }
    document.getElementById('designSearch')?.addEventListener('input', filterTiles);
    document.querySelectorAll('.js-filter').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.js-filter').forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        activeFilter = btn.getAttribute('data-filter') || 'all';
        filterTiles();
      });
    });

    // Device toggle
    document.querySelectorAll('.js-device').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.js-device').forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        document.getElementById('cardPreviewFrame').style.width = btn.getAttribute('data-width') || '640px';
      });
    });

    // Step 2 Editor Tabs
    document.querySelectorAll('.js-ed-tab').forEach((btn) => {
      btn.addEventListener('click', () => {
        const tab = btn.getAttribute('data-tab');
        if (tab) switchEditorTab(tab);
      });
    });

    // Live Preview Click-to-Edit
    const previewFrame = document.getElementById('cardPreviewFrame');
    previewFrame?.addEventListener('load', () => wirePreviewClickToEdit(previewFrame));

    // Live editing inputs for every customizable card element
    Object.entries(FIELD_MAP).forEach(([key, cfg]) => {
      const el = document.getElementById(cfg.id);
      if (!el) return;
      if (cfg.type === 'bool' || cfg.type === 'select') {
        el.addEventListener('change', () => schedulePreview(key));
      } else if (cfg.type === 'range') {
        el.addEventListener('input', () => {
          updateRangeLabel(cfg, el.value);
          schedulePreview(key);
        });
      } else {
        el.addEventListener('input', () => schedulePreview(key));
      }
    });

    document.getElementById('resetCardBtn')?.addEventListener('click', () => {
      refreshPreview('reset');
      toast(state.lang === 'ar' ? 'تمت إعادة البطاقة إلى الإعدادات الافتراضية' : 'Card reset to design defaults');
    });
    document.getElementById('downloadPngTopBtn')?.addEventListener('click', downloadCardPng);
    document.getElementById('downloadPngBtn')?.addEventListener('click', downloadCardPng);

    document.getElementById('waCaptionBox')?.addEventListener('input', renderWaQuickList);
    document.getElementById('copyWaTextBtn')?.addEventListener('click', async () => {
      const txt = document.getElementById('waCaptionBox').value;
      await navigator.clipboard.writeText(txt);
      toast(state.lang === 'ar' ? 'تم نسخ رسالة الواتساب!' : 'WhatsApp caption copied!');
    });

    document.getElementById('resetWaChecksBtn')?.addEventListener('click', () => {
      localStorage.removeItem('dec12_wa_sent');
      renderWaQuickList();
      toast('WhatsApp checkmarks cleared');
    });

    // Mail Presets
    const PRESETS = {
      mailpit: { driver: 'smtp', host: 'mailpit', port: 1025, encryption: 'none', delay_ms: 200 },
      gmail: { driver: 'smtp', host: 'smtp.gmail.com', port: 587, encryption: 'tls', delay_ms: 1200 },
      brevo: { driver: 'brevo_api', host: 'https://api.brevo.com/v3/smtp/email', port: 443, encryption: 'https', delay_ms: 400 },
    };
    document.querySelectorAll('.js-mail-preset').forEach((btn) => {
      btn.addEventListener('click', () => {
        const key = btn.getAttribute('data-preset');
        const p = PRESETS[key];
        if (!p) return;
        document.getElementById('mDriver').value = p.driver;
        document.getElementById('mHost').value = p.host;
        document.getElementById('mPort').value = p.port;
        document.getElementById('mEncryption').value = p.encryption;
        document.getElementById('mDelay').value = p.delay_ms;
        toast('Preset loaded: ' + key.toUpperCase() + ' — click Save Mail Settings');
      });
    });

    document.getElementById('mailConfigForm')?.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const payload = Object.fromEntries(new FormData(ev.target).entries());
      const res = await api('save-mail', { mail: payload });
      if (res.ok) {
        state.mail = res.mail;
        populateMailForm(state.mail);
        toast(state.lang === 'ar' ? 'تم حفظ إعدادات البريد بنجاح!' : 'Mail settings saved!');
      } else {
        toast('Failed to save mail settings', true);
      }
    });

    // Reload & Save studentsEmails.php / studentsPhones.php
    async function reloadLists() {
      const res = await api('lists');
      if (!res.ok) return;
      state.emails = res.emails || [];
      state.phones = res.phones || [];
      document.getElementById('emailsTextarea').value = state.emails.join('\n');
      document.getElementById('phonesTextarea').value = state.phones.join('\n');
      updateCountDisplays();
      renderWaQuickList();
      toast('Reloaded from studentsEmails.php & studentsPhones.php');
    }
    document.getElementById('reloadEmailsBtn')?.addEventListener('click', reloadLists);
    document.getElementById('reloadPhonesBtn')?.addEventListener('click', reloadLists);

    document.getElementById('saveEmailsBtn')?.addEventListener('click', async () => {
      const res = await api('save-emails', { raw: document.getElementById('emailsTextarea').value });
      if (res.ok) {
        state.emails = res.emails || [];
        document.getElementById('emailsTextarea').value = state.emails.join('\n');
        updateCountDisplays();
        const warn = (res.invalid || []).length ? ` (skipped ${res.invalid.length} invalid)` : '';
        toast(`Saved ${state.emails.length} emails to studentsEmails.php${warn}`);
      } else {
        toast('Could not write studentsEmails.php', true);
      }
    });

    document.getElementById('savePhonesBtn')?.addEventListener('click', async () => {
      const res = await api('save-phones', { raw: document.getElementById('phonesTextarea').value });
      if (res.ok) {
        state.phones = res.phones || [];
        document.getElementById('phonesTextarea').value = state.phones.join('\n');
        updateCountDisplays();
        renderWaQuickList();
        toast(`Saved ${state.phones.length} phone numbers to studentsPhones.php`);
      } else {
        toast('Could not write studentsPhones.php', true);
      }
    });

    // Test Send 1 Email
    document.getElementById('sendTestBtn')?.addEventListener('click', async () => {
      const email = document.getElementById('testEmailInput').value.trim();
      if (!email) {
        toast('Enter your email address first', true);
        return;
      }
      const res = await api('send-one', {
        email,
        slug: state.slug,
        phase: state.phase,
        lang: state.lang,
        custom: collectCustomFields(),
      });
      if (res.ok) {
        toast(`Test email sent to ${email}!`);
      } else {
        toast(`Failed: ${res.message || 'SMTP error'}`, true);
      }
    });

    // Send Static Card to ALL Emails in studentsEmails.php
    const stopBtn = document.getElementById('stopSendingBtn');
    stopBtn?.addEventListener('click', () => { state.stopRequested = true; });

    document.getElementById('sendAllEmailsBtn')?.addEventListener('click', async () => {
      // Refresh list from studentsEmails.php first so file edits are always honored!
      const fresh = await api('lists');
      if (fresh.ok) {
        state.emails = fresh.emails || [];
        document.getElementById('emailsTextarea').value = state.emails.join('\n');
        updateCountDisplays();
      }
      if (!state.emails.length) {
        toast('No valid emails in studentsEmails.php', true);
        return;
      }
      const total = state.emails.length;
      if (!confirm(`Send this static card (${state.phase}) to all ${total} emails in studentsEmails.php via ${state.mail.host || 'mailpit'}?`)) {
        return;
      }

      state.stopRequested = false;
      const sendBtn = document.getElementById('sendAllEmailsBtn');
      const progWrap = document.getElementById('sendProgressWrap');
      const progBar = document.getElementById('sendProgressBar');
      const progText = document.getElementById('sendProgressText');
      const logBox = document.getElementById('sendLogBox');

      sendBtn.disabled = true;
      stopBtn.hidden = false;
      progWrap.hidden = false;
      logBox.hidden = false;
      logBox.innerHTML = '';

      let okCount = 0;
      let failCount = 0;
      const custom = collectCustomFields();
      const delayMs = Number(state.mail.delay_ms ?? 600);

      for (let i = 0; i < total; i++) {
        if (state.stopRequested) {
          logBox.innerHTML += `<div class="log-err">⏹ Stopped by user at ${i}/${total}</div>`;
          break;
        }
        const targetEmail = state.emails[i];
        progText.textContent = `Sending ${i + 1} / ${total} (${targetEmail})...`;
        const res = await api('send-one', {
          email: targetEmail,
          slug: state.slug,
          phase: state.phase,
          lang: state.lang,
          custom,
        });
        if (res.ok) {
          okCount++;
          logBox.innerHTML += `<div class="log-ok">✓ [${i + 1}/${total}] ${targetEmail}</div>`;
        } else {
          failCount++;
          logBox.innerHTML += `<div class="log-err">✗ [${i + 1}/${total}] ${targetEmail} — ${res.message || 'Failed'}</div>`;
        }
        logBox.scrollTop = logBox.scrollHeight;
        progBar.style.width = `${Math.round(((i + 1) / total) * 100)}%`;
        if (delayMs > 0 && i < total - 1 && !state.stopRequested) {
          await new Promise((r) => setTimeout(r, delayMs));
        }
      }

      progText.textContent = `Done: ${okCount} sent, ${failCount} failed (out of ${total})`;
      sendBtn.disabled = false;
      stopBtn.hidden = true;
      toast(`Finished: ${okCount} sent, ${failCount} failed`, failCount > 0);
    });

    // Optional Meta WhatsApp Cloud API
    document.getElementById('waMetaForm')?.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const res = await api('save-wa-meta', {
        phone_number_id: document.getElementById('waPhoneId').value,
        access_token: document.getElementById('waToken').value,
      });
      if (res.ok) toast('Meta WhatsApp API settings saved');
    });

    document.getElementById('sendAllWaMetaBtn')?.addEventListener('click', async () => {
      if (!state.phones.length) {
        toast('No phone numbers in studentsPhones.php', true);
        return;
      }
      const logBox = document.getElementById('waMetaLog');
      logBox.hidden = false;
      logBox.innerHTML = '';
      const text = document.getElementById('waCaptionBox').value;
      for (let i = 0; i < state.phones.length; i++) {
        const phone = state.phones[i];
        const res = await api('send-wa-one', { phone, text });
        logBox.innerHTML += res.ok
          ? `<div class="log-ok">✓ +${phone}</div>`
          : `<div class="log-err">✗ +${phone} — ${res.message || 'Error'}</div>`;
      }
    });

    applyUiLang('ar');
    updateCountDisplays();
    refreshPreview(true);
  });
})();
