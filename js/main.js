document.addEventListener('DOMContentLoaded', function () {
    var navbar = document.getElementById('mainNavbar');
    var scrollTopButton = document.querySelector('.scroll-top');
    var navCollapse = document.getElementById('mainNav');

    function updateNavbar() {
        var scrollY = window.scrollY || document.documentElement.scrollTop || 0;
        if (!navbar) {
            return;
        }

        if (scrollY > 40) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }

        if (scrollTopButton) {
            scrollTopButton.classList.toggle('show', scrollY > 500);
        }
    }

    updateNavbar();
    window.addEventListener('scroll', updateNavbar, { passive: true });
    window.addEventListener('load', updateNavbar);

    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (event) {
            var target = this.getAttribute('href');
            if (!target || target === '#') {
                event.preventDefault();
                return;
            }

            var element = document.querySelector(target);
            if (!element) {
                return;
            }

            event.preventDefault();
            var offset = navbar ? navbar.offsetHeight : 72;
            var top = element.getBoundingClientRect().top + window.pageYOffset - offset;
            window.scrollTo({ top: top, behavior: 'smooth' });
        });
    });

    if (navCollapse) {
        navCollapse.addEventListener('show.bs.collapse', function () {
            if (navbar) {
                navbar.classList.add('scrolled');
            }
        });

        navCollapse.addEventListener('hidden.bs.collapse', function () {
            var scrollY = window.scrollY || document.documentElement.scrollTop || 0;
            if (navbar && scrollY < 40) {
                navbar.classList.remove('scrolled');
            }
        });

        window.addEventListener('scroll', function () {
            if (!navCollapse.classList.contains('show')) {
                return;
            }

            if (typeof bootstrap !== 'undefined' && bootstrap.Collapse) {
                var instance = bootstrap.Collapse.getInstance(navCollapse);
                if (!instance) {
                    instance = new bootstrap.Collapse(navCollapse, { toggle: false });
                }
                instance.hide();
            }
        }, { passive: true });
    }

    if (scrollTopButton) {
        scrollTopButton.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 900,
            once: true,
            offset: 80
        });

        window.addEventListener('load', function () {
            if (typeof AOS.refresh === 'function') {
                AOS.refresh();
            }
        });
    }
});
