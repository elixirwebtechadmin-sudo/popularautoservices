(function () {
    var root = document.documentElement;
    var toggle = document.getElementById('navToggle');
    var nav = document.getElementById('siteNav');

    function setMenu(open) {
        nav.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            setMenu(toggle.getAttribute('aria-expanded') !== 'true');
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && nav.classList.contains('is-open')) { setMenu(false); toggle.focus(); }
        });
        document.addEventListener('click', function (e) {
            if (!nav.contains(e.target) && !toggle.contains(e.target)) { setMenu(false); }
        });
    }

    var items = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        root.classList.add('js');
        var seen = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) { entry.target.classList.add('is-in'); seen.unobserve(entry.target); }
            });
        }, { rootMargin: '0px 0px -6% 0px' });
        items.forEach(function (el) { seen.observe(el); });
    }

    // The site has no email sending yet, so tell people how to reach the garage.
    var form = document.getElementById('contactForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var note = document.getElementById('formNote');
            note.hidden = false;
            note.focus();
        });
    }
})();
