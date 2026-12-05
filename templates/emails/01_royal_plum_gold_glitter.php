<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var array $show @var array $style @var callable $esc @var callable $edit @var callable $join @var callable $joinFields */
$serifEn = "'Playfair Display','Cinzel',Georgia,'Times New Roman',serif";
$fontBody = $lang === 'ar' ? "'Amiri','Cairo','Tajawal',Tahoma,Arial,sans-serif" : $serifEn;
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;600;700;800&family=Cinzel:wght@600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .plum-outer{width:100%!important;padding:10px!important;}
  .plum-inner{padding:26px 18px!important;}
  .plum-title{font-size:24px!important;}
  .plum-daynum{font-size:32px!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:<?= $esc($palette['outer_bg']) ?>;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['outer_bg']) ?>;background-image:radial-gradient(rgba(212,175,55,0.28) 1px,transparent 1px),radial-gradient(rgba(247,226,164,0.22) 1.5px,transparent 1.5px);background-size:28px 28px,44px 44px;background-position:0 0,14px 18px;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Dense Gold Glitter Shimmer Particle Outer Frame -->
      <table role="presentation" width="620" data-card-shell="1" class="plum-outer" cellspacing="0" cellpadding="0" border="0" style="max-width:620px;width:100%;background-color:<?= $esc($palette['primary']) ?>;background-image:radial-gradient(circle at 12% 14%,rgba(247,226,164,0.38) 0 1.4px,transparent 2px),radial-gradient(circle at 86% 18%,rgba(212,175,55,0.45) 0 1.6px,transparent 2px),radial-gradient(circle at 22% 88%,rgba(247,226,164,0.34) 0 1.3px,transparent 2px),radial-gradient(circle at 78% 82%,rgba(212,175,55,0.42) 0 1.5px,transparent 2px),linear-gradient(135deg,rgba(212,175,55,0.16) 0%,transparent 35%,transparent 65%,rgba(212,175,55,0.16) 100%);border:2px solid <?= $esc($palette['accent']) ?>;padding:16px;border-radius:14px;">
        <tr>
          <td>
            <!-- Double Metallic Gold Hairline Inner Card -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border:1px solid <?= $esc($palette['accent']) ?>;outline:1px solid rgba(212,175,55,0.35);outline-offset:-7px;border-radius:8px;">
              <tr>
                <td class="plum-inner" data-align-slot="1" style="padding:38px 36px;text-align:center;">

                  <?php if ($show['header']): ?>
<div style="font-size:11px;letter-spacing:3.5px;text-transform:uppercase;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('university') ?>>
                    <?= $esc($tokens['{{university}}']) ?>
                  </div>
                  <div style="font-size:12px;color:<?= $esc($palette['text']) ?>;opacity:0.82;margin-top:5px;"<?= $edit('college') ?>>
                    <?= $esc($tokens['{{college}}']) ?>
                  </div>

                  <!-- Pure Typographic Diamond Rule -->
                  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:20px auto 18px auto;">
                    <tr>
                      <td style="width:38%;border-bottom:1px solid rgba(212,175,55,0.45);height:8px;"></td>
                      <td style="width:24%;text-align:center;font-family:<?= $serifEn ?>;font-size:15px;font-weight:800;letter-spacing:3px;color:<?= $esc($palette['accent']) ?>;">
                        <span dir="ltr"<?= $edit('brand_mark') ?>><?= $esc($tokens['{{brand_mark}}']) ?></span>
                      </td>
                      <td style="width:38%;border-bottom:1px solid rgba(212,175,55,0.45);height:8px;"></td>
                    </tr>
                  </table>
<?php endif; ?>

                  <div style="font-size:12px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;margin-bottom:8px;"<?= $edit('sub_headline') ?>>
                    <?= $esc($tokens['{{sub_headline}}']) ?>
                  </div>
                  <h1 class="plum-title" style="margin:0 0 18px 0;font-family:<?= $fontBody ?>;font-size:30px;line-height:1.35;color:<?= $esc($palette['text']) ?>;font-weight:800;"<?= $edit('headline') ?>>
                    <?= $esc($tokens['{{headline}}']) ?>
                  </h1>

                  <!-- Regal Graduate Dedication Plaque -->
                  <?php if ($show['plaque']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:rgba(19,2,21,0.55);border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:22px;">
                    <tr>
                      <td style="padding:18px 16px;">
                        <div style="font-size:11px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('dedication_label') ?>>
                          <?= $esc($tokens['{{dedication_label}}']) ?>
                        </div>
                        <div style="font-size:24px;font-weight:800;color:<?= $esc($palette['text']) ?>;margin-top:6px;"<?= $edit('greeting') ?>>
                          <?= $esc($tokens['{{student_name}}']) ?>
                        </div>
                        <div style="font-size:13px;color:<?= $esc($palette['accent']) ?>;margin-top:6px;">
                          <?= $joinFields(['{{department}}' => 'department', '{{honors_tier}}' => 'honors_tier'], ' &bull; ') ?>
                        </div>
                        <div style="font-size:11px;opacity:0.78;margin-top:4px;"<?= $edit('batch_label') ?>><?= $esc($tokens['{{batch_label}}']) ?></div>
                      </td>
                    </tr>
                  </table>
<?php endif; ?>

                  <p data-card-body="1" data-align-slot="1"<?= $edit('message') ?> style="margin:0 0 26px 0;font-size:15px;line-height:1.9;color:<?= $esc($palette['text']) ?>;opacity:0.94;">
                    <?= $esc($tokens['{{custom_note}}']) ?>
                  </p>

                  <!-- Signature Structured 3-Column Date Lockup -->
                  <?php if ($show['date']): ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;margin-bottom:24px;">
                    <tr>
                      <td width="30%" style="padding:14px 8px;text-align:center;font-size:12px;font-weight:700;letter-spacing:1.5px;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(212,175,55,0.45);vertical-align:middle;"<?= $edit('date_day') ?>>
                        <?= $esc($tokens['{{ceremony_day}}']) ?>
                      </td>
                      <td width="40%" style="padding:12px 8px;text-align:center;vertical-align:middle;border-<?= $esc($align_end) ?>:1px solid rgba(212,175,55,0.45);">
                        <div style="font-size:11px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('date_month') ?>><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                        <div class="plum-daynum" style="font-family:<?= $serifEn ?>;font-size:38px;font-weight:800;line-height:1.08;color:<?= $esc($palette['text']) ?>;margin:3px 0;"<?= $edit('date_day_num') ?>><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                        <div style="font-size:12px;letter-spacing:2.5px;color:<?= $esc($palette['accent']) ?>;font-weight:700;"<?= $edit('date_year') ?>><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                      </td>
                      <td width="30%" style="padding:14px 8px;text-align:center;font-size:12px;font-weight:700;letter-spacing:1.2px;color:<?= $esc($palette['accent']) ?>;vertical-align:middle;"<?= $edit('date_time') ?>>
                        <?= $esc($tokens['{{ceremony_time}}']) ?>
                      </td>
                    </tr>
                  </table>
<?php endif; ?>

                  <!-- Centered Venue Footer -->
                  <?php if ($show['venue']): ?>
<div style="font-size:14px;font-weight:700;color:<?= $esc($palette['text']) ?>;margin-bottom:4px;"<?= $edit('venue') ?>><?= $esc($tokens['{{venue}}']) ?></div>
                  <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-bottom:24px;"><?= $joinFields(['{{doors_open}}' => 'doors_open', '{{seat_label}}' => 'seat_label'], ' &bull; ') ?></div>
<?php endif; ?>

                  <?php if ($show['cta'] && $tokens['{{cta_label}}'] !== ''): ?><a<?= $edit('cta_label') ?> href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:13px 32px;border:1px solid <?= $esc($palette['accent']) ?>;background-color:<?= $esc($palette['accent']) ?>;color:<?= $esc($palette['cta_text']) ?>;font-size:13px;font-weight:800;text-decoration:none;letter-spacing:1px;border-radius:4px;">
                    <?= $esc($tokens['{{cta_label}}']) ?>
                  </a><?php endif; ?>

                  <?php if ($show['footer']): ?>
<div style="margin-top:24px;padding-top:16px;border-top:1px solid rgba(212,175,55,0.28);font-size:12px;color:<?= $esc($palette['accent']) ?>;font-weight:600;"<?= $edit('signature') ?>>
                    <?= $esc($tokens['{{signature}}']) ?>
                  </div>
                  <div style="margin-top:6px;font-size:11px;opacity:0.72;"<?= $edit('footer_note') ?>><?= $esc($tokens['{{footer_note}}']) ?></div>
<?php endif; ?>
                  <?= $tracking_pixel ?>
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
