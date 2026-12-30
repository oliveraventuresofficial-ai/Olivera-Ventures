# Olivera Ventures website

## Files
- `public_html/index.html`: website
- `public_html/enquiry.php`: enquiry backend
- `config.php`: settings aur passwords
- `schema.sql`: enquiries ka database aur uski history (backup) table

## Website chalana
`public_html/index.html` ko browser mein kholein. Live karne ke liye ise hosting ke `public_html` folder mein upload karein.
Fonts Google Fonts se aate hain, isliye internet chahiye.

## Enquiry backend (PHP)
1. `public_html/` ki files hosting ke `public_html` mein aur `config.php` usse ek folder upar rakhein.
2. `config.php` mein database, `mail_from` aur WhatsApp ki details bharein. PHP mein mbstring, pdo_mysql, curl chahiye.
3. WhatsApp: Meta par WhatsApp Cloud API app banayein, sender number jodein aur `new_enquiry` template approve karwayein.
   Body: `New enquiry from {{1}}, mobile {{2}}. Loan: {{3}}, amount: {{4}}, city: {{5}}. Please follow up.`
   Sender number `wa_to` se alag hona chahiye. Permanent access token use karein. Meta charge le sakta hai.
4. Test enquiry bhej kar database, email (spam folder bhi) aur WhatsApp check karein. Errors hosting ke error log mein milenge.

## Database setup
1. Hosting panel mein MySQL database banayein.
2. phpMyAdmin mein database select karke `schema.sql` import karein.

## Backup
`enquiries_backup` sirf edit/delete hui rows ki history hai. Database kharab hone par ye bhi chali jayegi,
isliye roz alag file mein backup lein:

    mysqldump --single-transaction --triggers -u USER -p DB_NAME > backup-YYYY-MM-DD.sql

Restore (pehle khaali test database par try karein):

    mysql -u USER -p DB_NAME < backup-YYYY-MM-DD.sql

Backup mein customers ka personal data hota hai: ise `public_html` ya public GitHub repo mein na rakhein.

## Badlav kahan karein (`index.html`)
Phone `919891376111`, email `oliveraventuresofficial@gmail.com` aur loan cards search karke badlein.
