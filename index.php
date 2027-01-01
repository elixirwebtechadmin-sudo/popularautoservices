<?php
$title = 'Home';
$page = 'index';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <img src="images/hero.jpg" width="1366" height="836" alt="" class="hero-photo" />
    <div class="wrap">
        <div class="hero-text">
            <h1>The most reliable MOT testing, servicing &amp; repairs in East Kilbride</h1>
            <p>MOT centre is your trusted local garage for MOT tests, car servicing, diagnostics, and repairs.</p>
            <p>Fast turnaround, honest pricing, and friendly service you can rely on.</p>
            <div class="button-row">
                <a class="button button-yellow" href="contact.php">Book your visit</a>
                <a class="button button-ghost" href="services.php">View services</a>
            </div>
        </div>
    </div>
</section>
<div class="hazard"></div>

<section class="section">
    <div class="wrap">
        <ol class="steps">
            <li class="step reveal">
                <div class="step-top"><img src="images/icon1.png" width="53" height="57" alt="" /></div>
                <h3>Schedule your visit</h3>
                <p>Call us or book online to choose a time that suits you. We can help you with MOTs, servicing, and repairs.</p>
            </li>
            <li class="step reveal">
                <div class="step-top"><img src="images/icon2.png" width="76" height="58" alt="" /></div>
                <h3>Inspection &amp; Repair</h3>
                <p>Our qualified experts carry out your MOT using proper diagnostics and rules.</p>
            </li>
            <li class="step reveal">
                <div class="step-top"><img src="images/icon3.png" width="64" height="55" alt="" /></div>
                <h3>Your Vehicle is Ready</h3>
                <p>Drive away with your vehicle in confidence knowing it is road safe, legal under MOT test.</p>
            </li>
        </ol>
    </div>
</section>

<section class="section section-tint">
    <div class="wrap">
        <div class="section-head"><h2>Services</h2></div>
        <div class="cards">
            <a class="card-link reveal" href="services.php#mot">
                <img src="images/mot.jpg" width="1200" height="800" alt="" loading="lazy" />
                <span>MOT Testing</span>
            </a>
            <a class="card-link reveal" href="services.php#repairs">
                <img src="images/repairs.jpg" width="1200" height="800" alt="" loading="lazy" />
                <span>Vehicle Repairs &amp; Servicing</span>
            </a>
            <a class="card-link reveal" href="services.php#brakes">
                <img src="images/brakes.jpg" width="1200" height="800" alt="" loading="lazy" />
                <span>Brakes &amp; Exhaust</span>
            </a>
            <a class="card-link reveal" href="services.php#tyres">
                <img src="images/tyres.jpg" width="1200" height="800" alt="" loading="lazy" />
                <span>Tyre Works</span>
            </a>
            <a class="card-link reveal" href="services.php#electrical">
                <img src="images/electrical.jpg" width="1200" height="800" alt="" loading="lazy" />
                <span>Mechanical &amp; Electrical Works</span>
            </a>
            <a class="card-link reveal" href="services.php#bodywork">
                <img src="images/bodywork.jpg" width="1200" height="800" alt="" loading="lazy" />
                <span>Body Work &amp; Repairs</span>
            </a>
        </div>
        <div class="cards-more"><a class="button" href="services.php">View all services</a></div>
    </div>
</section>

<section class="section">
    <div class="wrap split reveal">
        <div class="split-photo"><img src="images/ws2.jpg" width="1200" height="840" alt="Workshop with vehicle lifts" loading="lazy" /></div>
        <div class="split-text">
            <h2>Why Choose <span>Popular Auto Services East Kilbride</span> For Your MOT?</h2>
            <p>At Popular Auto Services, we have a 2500 sq.ft, 10 bay Mechanical &amp; MOT workshop complete with a 2 oven Bodyshop capable of accommodating vehicles up to Tractor Unit Size at our Paisley business.</p>
            <p>We are known for fair pricing, quick turnaround times, and friendly customer service. Whether you need an MOT, routine servicing, or repairs, you can rely on us to get the job done.</p>
            <ul class="ticks">
                <li>DVSA approved MOT testing station</li>
                <li>Qualified &amp; Experienced Technicians</li>
                <li>Dedicated Customer Service</li>
                <li>Competitive Pricing</li>
            </ul>
        </div>
    </div>
</section>

<section class="section section-tint">
    <div class="wrap">
        <div class="section-head"><h2>Additional Services</h2></div>
        <ul class="tiles">
            <li>Oil &amp; Filter Change</li>
            <li>Air Conditioning Recharge <small>R134A Gas / R1234YF Gas</small></li>
            <li>Shock Absorbers</li>
            <li>Hunter Tracker Wheel Alignment</li>
            <li>ADAS Dynamic Calibration</li>
            <li>Sensor Check</li>
        </ul>
    </div>
</section>

<section class="tyre-banner">
    <img src="images/tyres.jpg" width="1200" height="800" alt="" class="hero-photo" loading="lazy" />
    <div class="wrap">
        <h2>Extensive Range of <span>Affordable Tyres</span></h2>
        <a class="button button-yellow" href="tyres.php">View tyre services</a>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="section-head"><h2>Client Speaks</h2></div>
        <div class="reviews" tabindex="0" role="region" aria-label="Client reviews">
            <blockquote class="review">
                <div class="stars" role="img" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p>Excellent, speedy and good value every time. 1st rate service all round. The MOT was done quickly and efficiently, and all the staff were very polite and attentive.</p>
            </blockquote>
            <blockquote class="review">
                <div class="stars" role="img" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p>Friendly customer service and quick turnaround. Highly professional team and very reasonable pricing.</p>
            </blockquote>
            <blockquote class="review">
                <div class="stars" role="img" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p>Best MOT centre experience ever. Staff were knowledgeable, polite, and completed everything on time.</p>
            </blockquote>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
