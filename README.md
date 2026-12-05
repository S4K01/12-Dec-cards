# 12/DEC — Static Graduation Invitation Studio (Email + WhatsApp)

One simple page. No database, no login, no security walls, no student names.

- **25 Pure-Typographic Luxury Card Designs** (Pre-Ceremony Invitation + Post-Ceremony Memories, Arabic RTL & English LTR)
- **Email Mode (`studentsEmails.php`)**: Edit `studentsEmails.php` (one email per line) and send the exact same static card via **Mailpit Sandbox (`http://localhost:8026`)**, **Gmail (16-char App Password)**, or **Brevo HTTPS API (Port 443)**.
- **WhatsApp Mode (`studentsPhones.php` + PNG Export)**: Download the selected card as a crisp high-res `.png` image for the batch WhatsApp group, copy the caption, or click through `studentsPhones.php` via free `wa.me` quick-send links (plus optional official Meta WhatsApp Cloud API).

## Run with Docker (2 tiny containers, zero database)
```powershell
docker compose up -d --build
```
- Studio UI: `http://localhost:8081`
- Mailpit Test Inbox: `http://localhost:8026`

## Run without Docker (PHP 8.2+ built-in server)
```powershell
php -S localhost:8081 -t public
```
