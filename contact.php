<?php
$title = 'Contact';
$page = 'contact';
require __DIR__ . '/includes/contact-form.php';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <img src="images/about.jpg" width="1200" height="800" alt="" class="hero-photo" />
    <div class="wrap">
        <h1>Contact Us</h1>
        <p>Get in touch with Popular Auto Services for MOT testing, repairs, servicing, and vehicle diagnostics.</p>
    </div>
</section>
<div class="hazard"></div>

<section class="section section-tint">
    <div class="wrap contact-grid">
        <div class="panel" id="message">
            <h2>Send Us A Message</h2>
            <?php if ($formStatus === 'sent'): ?>
            <p class="form-note" role="status">Thank you. Your message has been sent and we will get back to you.</p>
            <?php elseif ($formStatus !== ''): ?>
            <p class="form-note" role="alert"><?= htmlspecialchars($formStatus) ?></p>
            <?php endif; ?>
            <form id="contactForm" method="post" action="contact.php#message">
                <div class="hp" aria-hidden="true"><label for="cWebsite">Leave this empty</label><input id="cWebsite" name="website" type="text" tabindex="-1" autocomplete="off" /></div>
                <div class="field">
                    <label for="cName">Your Name</label>
                    <input id="cName" name="name" maxlength="150" value="<?= old('name') ?>" type="text" autocomplete="name" required />
                </div>
                <div class="field">
                    <label for="cEmail">Email Address</label>
                    <input id="cEmail" name="email" maxlength="150" value="<?= old('email') ?>" type="email" autocomplete="email" required />
                </div>
                <div class="field">
                    <label for="cPhone">Phone Number</label>
                    <input id="cPhone" name="phone" maxlength="150" value="<?= old('phone') ?>" type="tel" autocomplete="tel" required />
                </div>
                <div class="field">
                    <label for="cSubject">Subject</label>
                    <input id="cSubject" name="subject" maxlength="150" value="<?= old('subject') ?>" type="text" required />
                </div>
                <div class="field">
                    <label for="cMessage">Your Message</label>
                    <textarea id="cMessage" name="message" maxlength="5000" required><?= old('message') ?></textarea>
                </div>
                <button class="button" type="submit">Send message</button>
            </form>
        </div>
        <div class="panel panel-red">
            <h2>Contact Information</h2>
            <ul class="info">
                <li>
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    <div><h3>Address</h3><p>13 Dixon Pl, East Kilbride<br />Glasgow G74 5JF, United Kingdom</p></div>
                </li>
                <li>
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    <div><h3>Phone</h3><p><a href="tel:+447973489539">+44 7973489539</a></p></div>
                </li>
                <li>
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                    <div><h3>Email</h3><p><a href="mailto:popularautoservices@gmail.com">popularautoservices<wbr />@gmail.com</a></p></div>
                </li>
                <li>
                    <i class="fa-regular fa-clock" aria-hidden="true"></i>
                    <div><h3>Business Hours</h3><p>Mon - Fri: 8am - 5pm<br />Sat - Sun: Closed</p></div>
                </li>
                
            </ul>
            <div class="socials">
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
                <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
                <a href="#" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></a>
                <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
