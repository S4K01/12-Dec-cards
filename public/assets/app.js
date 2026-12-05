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
      step2_title: 'تعديل الرسالة الثابتة والمعاينة الحية',
      dev_desktop: 'كمبيوتر (640px)',
      dev_mobile: 'موبايل (375px)',
      btn_png: 'تحميل البطاقة كصورة PNG',
      btn_reset: 'إعادة للافتراضي',
      lbl_subject: 'عنوان الإيميل الثابت (يصل لجميع الطلاب بنفس العنوان)',
      lbl_headline: 'العنوان الرئيسي على البطاقة',
      lbl_subhead: 'العنوان الفرعي',
      lbl_greeting: 'التحية العامة على البطاقة (بدل اسم الطالب)',
      lbl_message: 'نص الدعوة أو رسالة الشكر الثابتة',
      lbl_day: 'اليوم',
      lbl_month: 'الشهر',
      lbl_daynum: 'الرقم',
      lbl_year: 'السنة',
      lbl_time: 'الوقت',
      lbl_venue: 'المكان / القاعة',
      lbl_doors: 'فتح الأبواب',
      lbl_link: 'رابط التفاصيل / ألبوم الذكريات',
      lbl_sig: 'التوقيع',
      c_bg: 'الخلفية',
      c_gold: 'الذهبي',
      c_card: 'البطاقة',
      c_text: 'النص',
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
      step2_title: 'Edit Static Card Text & Live Preview',
      dev_desktop: 'Desktop (640px)',
      dev_mobile: 'Mobile (375px)',
      btn_png: 'Download Card as PNG',
      btn_reset: 'Reset Defaults',
      lbl_subject: 'Static Email Subject (Exact Subject Sent to Everyone)',
      lbl_headline: 'Card Main Headline',
      lbl_subhead: 'Sub-Headline',
      lbl_greeting: 'General Greeting on Card (Instead of Student Name)',
      lbl_message: 'Static Invitation / Thank-You Message',
      lbl_day: 'Day',
      lbl_month: 'Month',
      lbl_daynum: 'Day #',
      lbl_year: 'Year',
      lbl_time: 'Time',
      lbl_venue: 'Venue / Hall',
      lbl_doors: 'Doors Open',
      lbl_link: 'Details / Memories Gallery Link',
      lbl_sig: 'Signature',
      c_bg: 'Outer BG',
      c_gold: 'Gold Accent',
      c_card: 'Inner Card',
      c_text: 'Text',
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

  let state = {
    slug: (boot.designs && boot.designs[0] ? boot.designs[0].slug : '01_royal_plum_gold_glitter'),
    phase: 'pre_ceremony',
    lang: 'ar',
    emails: boot.emails || [],
    phones: boot.phones || [],
    mail: boot.mail || {},
    waMeta: boot.whatsapp_meta || {},
    stopRequested: false,
    userEditedFields: false,
  };

  let previewTimer = null;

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

  function collectCustomFields() {
    if (!state.userEditedFields) return {};
    return {
      subject: document.getElementById('fSubject').value,
      headline: document.getElementById('fHeadline').value,
      sub_headline: document.getElementById('fSubHeadline').value,
      greeting: document.getElementById('fGreeting').value,
      message: document.getElementById('fMessage').value,
      date_day: document.getElementById('fDay').value,
      date_month: document.getElementById('fMonth').value,
      date_day_num: document.getElementById('fDayNum').value,
      date_year: document.getElementById('fYear').value,
      date_time: document.getElementById('fTime').value,
      venue: document.getElementById('fVenue').value,
      doors_open: document.getElementById('fDoors').value,
      memories_link: document.getElementById('fMemories').value,
      signature: document.getElementById('fSignature').value,
      primary_color: document.getElementById('fCPrimary').value,
      accent_color: document.getElementById('fCAccent').value,
      surface_color: document.getElementById('fCSurface').value,
      text_color: document.getElementById('fCText').value,
    };
  }

  function populateFieldsFromDefaults(d) {
    if (!d) return;
    document.getElementById('fSubject').value = d.subject || '';
    document.getElementById('fHeadline').value = d.headline || '';
    document.getElementById('fSubHeadline').value = d.sub_headline || '';
    document.getElementById('fGreeting').value = d.greeting || '';
    document.getElementById('fMessage').value = d.message || '';
    document.getElementById('fDay').value = d.date_day || '';
    document.getElementById('fMonth').value = d.date_month || '';
    document.getElementById('fDayNum').value = d.date_day_num || '';
    document.getElementById('fYear').value = d.date_year || '';
    document.getElementById('fTime').value = d.date_time || '';
    document.getElementById('fVenue').value = d.venue || '';
    document.getElementById('fDoors').value = d.doors_open || '';
    document.getElementById('fMemories').value = d.memories_link || '';
    document.getElementById('fSignature').value = d.signature || '';
    if (d.palette) {
      document.getElementById('fCPrimary').value = d.palette.primary || '#210524';
      document.getElementById('fCAccent').value = d.palette.accent || '#D4AF37';
      document.getElementById('fCSurface').value = d.palette.surface || '#2E0933';
      document.getElementById('fCText').value = d.palette.text || '#FAF4E8';
    }
  }

  async function refreshPreview(resetInputs = false) {
    if (resetInputs) state.userEditedFields = false;
    const res = await api('preview', {
      slug: state.slug,
      phase: state.phase,
      lang: state.lang,
      custom: collectCustomFields(),
    });
    if (!res.ok) return;
    if (resetInputs) populateFieldsFromDefaults(res.defaults);
    document.getElementById('liveSubjectText').textContent = res.subject || '';
    document.getElementById('cardPreviewFrame').srcdoc = res.html || '';
    document.getElementById('waCaptionBox').value = res.whatsapp_text || '';
    renderWaQuickList();
  }

  function schedulePreview() {
    state.userEditedFields = true;
    clearTimeout(previewTimer);
    previewTimer = setTimeout(() => refreshPreview(false), 220);
  }

  async function downloadCardPng() {
    const iframe = document.getElementById('cardPreviewFrame');
    if (!iframe || !iframe.contentDocument || typeof window.html2canvas !== 'function') {
      toast('Preview is still loading, please try again in 1 second', true);
      return;
    }
    try {
      toast(state.lang === 'ar' ? 'جاري تجهيز صورة البطاقة عالية الجودة...' : 'Rendering high-res PNG card...');
      const doc = iframe.contentDocument;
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
        refreshPreview(true);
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

    // Live editing inputs
    [
      'fSubject', 'fHeadline', 'fSubHeadline', 'fGreeting', 'fMessage',
      'fDay', 'fMonth', 'fDayNum', 'fYear', 'fTime', 'fVenue', 'fDoors',
      'fMemories', 'fSignature', 'fCPrimary', 'fCAccent', 'fCSurface', 'fCText',
    ].forEach((id) => {
      document.getElementById(id)?.addEventListener('input', schedulePreview);
    });

    document.getElementById('resetCardBtn')?.addEventListener('click', () => refreshPreview(true));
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
