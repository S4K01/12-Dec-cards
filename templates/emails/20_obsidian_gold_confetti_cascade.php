<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
$serifEn = "'Playfair Display',Georgia,serif";
$fontBody = $lang === 'ar' ? "'Cairo','Tajawal',Tahoma,sans-serif" : "'Plus Jakarta Sans','Segoe UI',Arial,sans-serif";
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800&family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .conf-card{width:100%!important;}
  .conf-pad{padding:24px 16px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <table role="presentation" width="600" data-card-shell="1" class="conf-card" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:1.5px solid <?= $esc($palette['accent']) ?>;border-radius:14px;overflow:hidden;">
        <!-- Celebratory Cascade of Metallic Gold Confetti Diamonds & Stars Drifting from Top Edge -->
        <tr>
          <td style="padding:0;background-image:radial-gradient(ellipse at 50% 0%,rgba(241,198,90,0.22),transparent 70%);">
            <svg width="100%" height="70" viewBox="0 0 600 70" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="display:block;">
              <polygon points="48,14 54,22 48,30 42,22" fill="<?= $esc($palette['accent']) ?>" opacity="0.88"/>
              <polygon points="122,8 125,15 132,18 125,21 122,28 119,21 112,18 119,15" fill="#FFF1C2" opacity="0.9"/>
              <polygon points="210,24 215,30 210,36 205,30" fill="<?= $esc($palette['accent']) ?>" opacity="0.72"/>
              <polygon points="300,10 304,18 312,22 304,26 300,34 296,26 288,22 296,18" fill="<?= $esc($palette['accent']) ?>"/>
              <polygon points="392,26 398,32 392,38 386,32" fill="#FFF1C2" opacity="0.76"/>
              <polygon points="480,10 483,16 490,19 483,22 480,28 477,22 470,19 477,16" fill="<?= $esc($palette['accent']) ?>" opacity="0.9"/>
              <polygon points="552,18 558,26 552,34 546,26" fill="<?= $esc($palette['accent']) ?>" opacity="0.82"/>
              <circle cx="88" cy="48" r="2.2" fill="#FFF1C2" opacity="0.65"/>
              <circle cx="176" cy="54" r="1.8" fill="<?= $esc($palette['accent']) ?>" opacity="0.55"/>
              <circle cx="436" cy="52" r="2.2" fill="<?= $esc($palette['accent']) ?>" opacity="0.65"/>
              <circle cx="520" cy="46" r="1.8" fill="#FFF1C2" opacity="0.55"/>
            </svg>
          </td>
        </tr>

        <tr>
          <td class="conf-pad" data-align-slot="1" style="padding:8px 34px 32px 34px;text-align:center;">

            <?php if ($show['header']): ?>
<div style="font-size:12px;font-weight:800;letter-spacing:3.2px;color:<?= $esc($palette['accent']) ?>;">
              <?= $joinFields(['{{brand_mark}}' => 'brand_mark', '{{edition_tag}}' => 'edition_tag'], ' ') ?>
            </div>
            <div style="font-size:12px;color:#E2DFD5;margin-top:5px;margin-bottom:18px;"><?= $joinFields(['{{university}}' => 'university', '{{college}}' => 'college'], ' &bull; ') ?></div>
<?php endif; ?>

            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-bottom:8px;"<?= $edit('sub_headline') ?>><?= $esc($tokens['{{sub_headline}}']) ?></div>
            <h1 style="margin:0 0 20px 0;font-family:<?= $lang === 'ar' ? $fontBody : $serifEn ?>;font-size:29px;line-height:1.36;color:<?= $esc($palette['text']) ?>;font-weight:800;"<?= $edit('headline') ?>>
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>

            <!-- Centered Gold-Framed Announcement Block -->
            <?php if ($show['plaque']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border:2px solid <?= $esc($palette['accent']) ?>;border-radius:10px;margin-bottom:22px;">
              <tr>
                <td style="padding:20px 18px;">
                  <div style="font-size:10px;letter-spacing:2.4px;color:<?= $esc($palette['accent']) ?>;font-weight:800;"<?= $edit('dedication_label') ?>><?= $esc($tokens['{{dedication_label}}']) ?></div>
                  <div style="font-size:23px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin-top:6px;"<?= $edit('greeting') ?>><?= $esc($tokens['{{student_name}}']) ?></div>
                  <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:5px;"><?= $joinFields(['{{department}}' => 'department', '{{honors_tier}}' => 'honors_tier'], ' &bull; ') ?></div>
                </td>
              </tr>
            </table>
<?php endif; ?>

            <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 24px 0;font-size:15px;line-height:1.9;color:<?= $esc($palette['text']) ?>;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- 3-Column Celebratory Date Lockup -->
            <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(241,198,90,0.45);"<?= $edit('date_day') ?>><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:10px 6px;border-<?= $esc($align_end) ?>:1px solid rgba(241,198,90,0.45);">
                  <div style="font-size:10px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:36px;font-weight:800;color:<?= $esc($palette['text']) ?>;line-height:1.05;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:12px 6px;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"<?= $edit('date_time') ?>><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>
<?php endif; ?>

            <?php if ($show['venue']): ?>
<div style="font-size:14px;font-weight:700;color:<?= $esc($palette['text']) ?>;"<?= $edit('venue') ?>><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:4px;margin-bottom:22px;"><?= $joinFields(['{{doors_open}}' => 'doors_open', '{{seat_label}}' => 'seat_label'], ' &bull; ') ?></div>
<?php endif; ?>

            <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:13px 32px;background-color:<?= $esc($palette['accent']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:13px;font-weight:800;text-decoration:none;border-radius:999px;">
              <?= $esc($tokens['{{cta_label}}']) ?>
            </a><?php endif; ?>

            <?php if ($show['footer']): ?>
<div style="margin-top:22px;font-size:12px;color:<?= $esc($palette['accent']) ?>;"<?= $edit('signature') ?>><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:5px;font-size:11px;opacity:0.75;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
<?php endif; ?>
            <?= $tracking_pixel ?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
