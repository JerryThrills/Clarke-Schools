(function ($) {
    "use strict";

    $(function () {
        /* -----------------------------------------
           Remove the full-screen loader immediately.
           CSS keeps it accessible until the DOM is ready.
        ----------------------------------------- */
        const $spinner = $('#spinner');
        if ($spinner.length) {
            $spinner.removeClass('show');
        }

        /* -----------------------------------------
           Back to top
        ----------------------------------------- */
        
document.addEventListener("DOMContentLoaded", function () {
    const backToTop = document.getElementById("backToTop");

    if (!backToTop) return;

    // Avoid adding duplicate handlers if this code is initialised again.
    if (backToTop.dataset.initialized === "true") return;
    backToTop.dataset.initialized = "true";

    backToTop.addEventListener("click", function (event) {
        event.preventDefault();

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

        // Remove the persistent focus/hover-like state after activation.
        backToTop.blur();
    });

    // Show or hide the button based on the current scroll position.
    function updateBackToTop() {
        if (window.scrollY > 300) {
            backToTop.classList.add("active");
        } else {
            backToTop.classList.remove("active");
        }
    }

    window.addEventListener("scroll", updateBackToTop, {
        passive: true
    });

    // Set the correct state immediately on page load.
    updateBackToTop();
});


        /* -----------------------------------------
           Testimonial carousel
        ----------------------------------------- */
        const $testimonial = $('.testimonial-carousel');
        if ($testimonial.length && $.fn.owlCarousel) {
            $testimonial.owlCarousel({
                autoplay: true,
                autoplayHoverPause: true,
                autoplayTimeout: 5500,
                smartSpeed: 700,
                center: true,
                dots: true,
                loop: true,
                margin: 30,
                responsive: {
                    0: { items: 1, margin: 12 },
                    576: { items: 1, margin: 18 },
                    768: { items: 2, margin: 24 },
                    992: { items: 2, margin: 30 },
                    1200: { items: 3, margin: 30 }
                }
            });
        }

        /* -----------------------------------------
           Team carousel
        ----------------------------------------- */
        const $team = $('.team-carousel');
        if ($team.length && $.fn.owlCarousel) {
            $team.owlCarousel({
                autoplay: true,
                autoplayHoverPause: true,
                autoplayTimeout: 5000,
                smartSpeed: 700,
                loop: true,
                margin: 24,
                nav: true,
                dots: true,
                navText: [
                    '<i class="fas fa-chevron-left" aria-hidden="true"></i>',
                    '<i class="fas fa-chevron-right" aria-hidden="true"></i>'
                ],
                responsive: {
                    0: { items: 1, margin: 12 },
                    576: { items: 2, margin: 18 },
                    992: { items: 3, margin: 24 },
                    1200: { items: 4, margin: 24 }
                }
            });
        }

        /* -----------------------------------------
           Modal video
        ----------------------------------------- */
        let videoSrc = '';
        $('.btn-play').on('click', function () {
            videoSrc = $(this).data('src') || '';
        });

        $('#videoModal').on('shown.bs.modal', function () {
            if (videoSrc) {
                $('#video').attr('src', videoSrc + (videoSrc.indexOf('?') === -1 ? '?' : '&') + 'autoplay=1&modestbranding=1');
            }
        });

        $('#videoModal').on('hidden.bs.modal', function () {
            $('#video').attr('src', '');
        });

        /* -----------------------------------------
           CJS hero slider
        ----------------------------------------- */
        const $heroSlides = $('.cjs-hero-slide');
        if ($heroSlides.length > 1) {
            let current = 0;
            let timer = null;
            const interval = 6000;

            const showSlide = function (index) {
                $heroSlides.removeClass('active').attr('aria-hidden', 'true');
                $heroSlides.eq(index).addClass('active').attr('aria-hidden', 'false');
            };

            const start = function () {
                if (timer) window.clearInterval(timer);
                timer = window.setInterval(function () {
                    current = (current + 1) % $heroSlides.length;
                    showSlide(current);
                }, interval);
            };

            $heroSlides.attr('aria-hidden', 'true');
            showSlide(0);

            // Preload additional hero backgrounds after the first paint.
            window.setTimeout(function () {
                $heroSlides.each(function (i) {
                    if (i === 0) return;
                    const bg = $(this).css('background-image');
                    const match = bg && bg.match(/url\(["']?(.*?)["']?\)/);
                    if (match && match[1]) {
                        const image = new Image();
                        image.src = match[1];
                    }
                });
            }, 1200);

            document.addEventListener('visibilitychange', function () {
                if (document.hidden) {
                    if (timer) window.clearInterval(timer);
                    timer = null;
                } else {
                    start();
                }
            });

            start();
        } else if ($heroSlides.length === 1) {
            $heroSlides.addClass('active').attr('aria-hidden', 'false');
        }

        /* -----------------------------------------
           Interactive timetable filter
        ----------------------------------------- */
        const $timetableFilter = $('#yearGroupFilter');
        if ($timetableFilter.length) {
            $timetableFilter.on('change', function () {
                const selected = $(this).val();

                $('.cjs-interactive-timetable tbody tr, .cjs-mobile-timetable-card').each(function () {
                    const group = $(this).data('year-group');
                    const show = selected === 'all' || group === selected;
                    $(this).toggle(show);
                });
            });
        }
    });
})(jQuery);
