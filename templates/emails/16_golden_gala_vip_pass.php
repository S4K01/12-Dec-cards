<?php
/** @var string $lang @var string $dir @var string $align_start @var string $align_end @var array $palette @var array $tokens @var string $tracking_pixel @var callable $esc */
$serifEn = "'Cinzel','Playfair Display',Georgia,serif";
$fontBody = $lang === 'ar' ? "'Cairo','Tajawal',Tahoma,sans-serif" : "'Plus Jakarta Sans','Segoe UI',Arial,sans-serif";
?>
<!DOCTYPE html>
<html lang="<?= $esc($lang) ?>" dir="<?= $esc($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($tokens['{{headline}}']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800&family=Cinzel:wght@700;800&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
@media only screen and (max-width:620px){
  .vip-pass{width:100%!important;}
  .vip-pad{padding:22px 16px!important;}
  .vip-col{display:block!important;width:100%!important;border:0!important;padding:10px 0!important;}
}
</style>
</head>
<body style="margin:0;padding:0;background-color:#050507;font-family:<?= $fontBody ?>;color:<?= $esc($palette['text']) ?>;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#050507;">
  <tr>
    <td align="center" style="padding:36px 14px;">
      <!-- Luxury VIP Invitation Card in Jet Black & Metallic Gold Foil Header Bar (Zero QR) -->
      <table role="presentation" width="610" class="vip-pass" cellspacing="0" cellpadding="0" border="0" style="max-width:610px;width:100%;background-color:<?= $esc($palette['primary']) ?>;border:2px solid <?= $esc($palette['accent']) ?>;border-radius:16px;overflow:hidden;">
        <!-- Metallic Gold Foil Header Bar -->
        <tr>
          <td style="padding:18px 28px;background:linear-gradient(135deg,#F7E2A4 0%,#D4AF37 52%,#A67C1B 100%);background-color:<?= $esc($palette['accent']) ?>;color:#0D0D10;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td style="text-align:<?= $esc($align_start) ?>;font-family:<?= $serifEn ?>;font-size:18px;font-weight:800;letter-spacing:2.5px;">
                  &#9733; <span dir="ltr"><?= $esc($tokens['{{brand_mark}}']) ?></span> VIP KEEPSAKE
                </td>
                <td style="text-align:<?= $esc($align_end) ?>;font-size:11px;font-weight:800;letter-spacing:1.2px;">
                  <?= $esc($tokens['{{batch_label}}']) ?>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <!-- Decorative Notched Ticket-Style Divider -->
        <tr>
          <td style="padding:0;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td width="16" style="height:20px;background-color:#050507;border-radius:0 99px 99px 0;">&nbsp;</td>
                <td style="border-bottom:2px dashed rgba(240,199,94,0.45);height:10px;">&nbsp;</td>
                <td width="16" style="height:20px;background-color:#050507;border-radius:99px 0 0 99px;">&nbsp;</td>
              </tr>
            </table>
          </td>
        </tr>

        <tr>
          <td class="vip-pad" style="padding:20px 32px 30px 32px;text-align:<?= $esc($align_start) ?>;">
            <div style="font-size:11px;letter-spacing:2px;color:<?= $esc($palette['accent']) ?>;font-weight:700;">
              <?= $esc($tokens['{{university}}']) ?> &bull; <?= $esc($tokens['{{college}}']) ?>
            </div>
            <h1 style="margin:10px 0 8px 0;font-size:27px;line-height:1.35;color:#FFFFFF;font-weight:800;">
              <?= $esc($tokens['{{headline}}']) ?>
            </h1>
            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-bottom:20px;"><?= $esc($tokens['{{sub_headline}}']) ?></div>

            <!-- Structured Guest & Schedule Block -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:<?= $esc($palette['surface']) ?>;border:1px solid rgba(240,199,94,0.48);border-radius:10px;margin-bottom:20px;">
              <tr>
                <td class="vip-col" width="60%" style="padding:16px 18px;border-<?= $esc($align_end) ?>:1px dashed rgba(240,199,94,0.35);vertical-align:top;">
                  <div style="font-size:10px;letter-spacing:1.6px;color:<?= $esc($palette['accent']) ?>;"><?= $lang === 'ar' ? 'ضيوف الحفل' : 'GALA HONOREES' ?></div>
                  <div style="font-size:21px;font-weight:800;color:#FFFFFF;margin-top:4px;"><?= $esc($tokens['{{student_name}}']) ?></div>
                  <div style="font-size:12px;color:#E2E8F0;margin-top:5px;"><?= $esc($tokens['{{department}}']) ?></div>
                </td>
                <td class="vip-col" width="40%" style="padding:16px 18px;vertical-align:top;">
                  <div style="font-size:10px;letter-spacing:1.6px;color:<?= $esc($palette['accent']) ?>;"><?= $lang === 'ar' ? 'القاعة والدفعة' : 'HALL & CLASS' ?></div>
                  <div style="font-size:14px;font-weight:800;color:#FFFFFF;margin-top:4px;"><?= $esc($tokens['{{seat_label}}']) ?></div>
                  <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-top:4px;"><?= $esc($tokens['{{honors_tier}}']) ?></div>
                </td>
              </tr>
            </table>

            <p style="margin:0 0 22px 0;font-size:14px;line-height:1.88;color:#EFEAE0;">
              <?= $esc($tokens['{{custom_note}}']) ?>
            </p>

            <!-- 3-Column Gold VIP Date Lockup -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid <?= $esc($palette['accent']) ?>;border-bottom:1px solid <?= $esc($palette['accent']) ?>;background-color:#121217;margin-bottom:22px;">
              <tr>
                <td width="32%" style="padding:12px 6px;text-align:center;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;border-<?= $esc($align_end) ?>:1px solid rgba(240,199,94,0.4);"><?= $esc($tokens['{{ceremony_day}}']) ?></td>
                <td width="36%" style="padding:10px 6px;text-align:center;border-<?= $esc($align_end) ?>:1px solid rgba(240,199,94,0.4);">
                  <div style="font-size:10px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_month}}']) ?></div>
                  <div style="font-family:<?= $serifEn ?>;font-size:34px;font-weight:800;color:#FFFFFF;line-height:1.05;"><?= $esc($tokens['{{ceremony_day_num}}']) ?></div>
                  <div style="font-size:11px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_year}}']) ?></div>
                </td>
                <td width="32%" style="padding:12px 6px;text-align:center;font-size:12px;font-weight:700;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{ceremony_time}}']) ?></td>
              </tr>
            </table>

            <div style="font-size:13px;font-weight:700;color:#FFFFFF;margin-bottom:4px;"><?= $esc($tokens['{{venue}}']) ?></div>
            <div style="font-size:12px;color:<?= $esc($palette['accent']) ?>;margin-bottom:22px;"><?= $esc($tokens['{{doors_open}}']) ?> &bull; <?= $esc($tokens['{{dress_code}}']) ?></div>

            <div style="text-align:center;">
              <a href="<?= $esc($tokens['{{memories_link}}']) ?>" style="display:inline-block;padding:13px 30px;background-color:<?= $esc($palette['accent']) ?>;color:#0D0D10;font-size:13px;font-weight:800;text-decoration:none;border-radius:8px;">
                <?= $esc($tokens['{{cta_label}}']) ?>
              </a>
            </div>
          </td>
        </tr>

        <tr>
          <td style="padding:14px 28px;background-color:#08080A;border-top:1px dashed rgba(240,199,94,0.35);text-align:center;font-size:11px;color:#C8C2B4;">
            <div><?= $esc($tokens['{{signature}}']) ?></div>
            <div style="margin-top:4px;color:<?= $esc($palette['accent']) ?>;"><?= $esc($tokens['{{footer_note}}']) ?></div>
            <?= $tracking_pixel ?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
