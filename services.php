<?php
$title = 'Services';
$page = 'services';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <img src="images/repairs.jpg" width="1200" height="800" alt="" class="hero-photo" />
    <div class="wrap">
        <h1>Our Services</h1>
        <p>Professional MOT testing, vehicle servicing, diagnostics, tyre works, repairs, and bodywork solutions.</p>
    </div>
</section>
<div class="hazard"></div>

<section class="section">
    <div class="wrap service-rows">
        <div class="split reveal" id="mot">
            <div class="split-photo"><img src="images/mot.jpg" width="1200" height="800" alt="Technicians reading MOT test equipment" loading="lazy" /></div>
            <div class="split-text">
                <h2>MOT Testing</h2>
                <p>DVSA approved MOT testing for all vehicle types with fast turnaround and trusted inspection services.</p>
                <a class="button" href="mot.php">About MOT testing</a>
            </div>
        </div>
        <div class="split reveal" id="repairs">
            <div class="split-photo"><img src="images/repairs.jpg" width="1200" height="800" alt="Technician working under a car bonnet" loading="lazy" /></div>
            <div class="split-text">
                <h2>Vehicle Repairs &amp; Servicing</h2>
                <p>Complete vehicle servicing and repair solutions using modern equipment and experienced technicians.</p>
                <a class="button" href="contact.php">Book this service</a>
            </div>
        </div>
        <div class="split reveal" id="brakes">
            <div class="split-photo"><img src="images/brakes.jpg" width="1200" height="800" alt="Brake disc and exhaust under inspection" loading="lazy" /></div>
            <div class="split-text">
                <h2>Brakes &amp; Exhaust</h2>
                <p>Brake inspections, replacements, exhaust repairs, and complete safety checks for better performance.</p>
                <a class="button" href="contact.php">Book this service</a>
            </div>
        </div>
        <div class="split reveal" id="tyres">
            <div class="split-photo"><img src="images/tyres.jpg" width="1200" height="800" alt="Technician fitting a wheel" loading="lazy" /></div>
            <div class="split-text">
                <h2>Tyre Works</h2>
                <p>Tyre fitting, balancing, puncture repairs, and wheel alignment services for all makes and models.</p>
                <a class="button" href="tyres.php">See tyre services</a>
            </div>
        </div>
        <div class="split reveal" id="electrical">
            <div class="split-photo"><img src="images/electrical.jpg" width="1200" height="800" alt="Technician testing vehicle electrics" loading="lazy" /></div>
            <div class="split-text">
                <h2>Mechanical &amp; Electrical Works</h2>
                <p>Advanced diagnostics and professional mechanical &amp; electrical repair services for all vehicles.</p>
                <a class="button" href="contact.php">Book this service</a>
            </div>
        </div>
        <div class="split reveal" id="bodywork">
            <div class="split-photo"><img src="images/bodywork.jpg" width="1200" height="800" alt="Technician preparing a car body panel" loading="lazy" /></div>
            <div class="split-text">
                <h2>Body Work &amp; Repairs</h2>
                <p>Professional accident repairs, paintwork, dent removal, and body restoration services.</p>
                <a class="button" href="contact.php">Book this service</a>
            </div>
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
<?php require __DIR__ . '/includes/footer.php'; ?>
