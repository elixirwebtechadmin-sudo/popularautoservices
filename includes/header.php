<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#b00017" />
    <title><?= htmlspecialchars($title) ?> - Popular Auto Services</title>
    <meta name="description" content="MOT testing, servicing, repairs, tyres and bodywork in East Kilbride." />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght%40400;500;600;700;800&amp;display=swap" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="css/theme.css?v=1" />
</head>
<body>
    <a class="skip" href="#main">Skip to content</a>
    <header class="site-header">
        <div class="wrap header-bar">
            <a class="site-logo" href="index.php">
                <img src="images/logo.png?v=3" width="155" height="64" alt="Popular Auto Services" />
            </a>
            <button class="nav-toggle" id="navToggle" type="button" aria-label="Menu" aria-controls="siteNav" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <nav class="site-nav" id="siteNav" aria-label="Main">
                <a class="nav-link <?= $page === 'index' ? 'is-active' : '' ?>" href="index.php">Home</a>
                <a class="nav-link <?= $page === 'about' ? 'is-active' : '' ?>" href="about.php">About</a>
                <a class="nav-link <?= $page === 'mot' ? 'is-active' : '' ?>" href="mot.php">MOT</a>
                <a class="nav-link <?= $page === 'services' ? 'is-active' : '' ?>" href="services.php">Services</a>
                <a class="nav-link <?= $page === 'tyres' ? 'is-active' : '' ?>" href="tyres.php">Tyres</a>
                <a class="nav-link <?= $page === 'contact' ? 'is-active' : '' ?>" href="contact.php">Contact</a>
                <a class="button button-yellow" href="tel:+447973489539"><i class="fa-solid fa-phone" aria-hidden="true"></i> Call us</a>
            </nav>
        </div>
    </header>

    <main id="main">
