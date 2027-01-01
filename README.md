# Popular Auto Services - PHP version for cPanel

This branch is for Linux/cPanel hosting (PHP 7.0 or later). The `main` branch
holds the ASP.NET version, which needs Windows hosting. Do not merge the two.

## Upload to cPanel
1. In cPanel, open File Manager and go to `public_html`. Back up anything already there.
2. Settings (top right): tick "Show Hidden Files", so you can see `.htaccess`.
3. Upload the files from this branch so that `index.php` sits directly in `public_html`.
4. Open your domain and send a test message from the Contact page.

## Where to change things
- Phone, address, hours, menu: `includes/header.php`, `includes/footer.php`, `contact.php`
- Page text: `index.php`, `about.php`, `mot.php`, `services.php`, `tyres.php`
- Colours and layout: `css/theme.css` (then raise `?v=` in `includes/header.php`)
- Contact form recipient and sender: `includes/contact-form.php`

If form messages do not arrive, create an address on your own domain in
cPanel > Email Accounts and set it as `$contactFrom` in `includes/contact-form.php`.
