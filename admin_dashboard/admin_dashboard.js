
document.addEventListener("DOMContentLoaded", function () {

    const body = document.body;
    const header = document.querySelector("body.bg-light > header");

   
    const progress = document.createElement("div");
    progress.className = "th-scroll-progress";
    document.body.appendChild(progress);

   
    function updateScroll() {
        const scrollTop = window.scrollY;
        const scrollHeight =
            document.documentElement.scrollHeight - window.innerHeight;

        const percentage = scrollHeight > 0
            ? (scrollTop / scrollHeight) * 100
            : 0;

        progress.style.width = percentage + "%";

        if (header) {
            header.classList.toggle("is-scrolled", scrollTop > 10);
        }
    }

    window.addEventListener("scroll", updateScroll, {
        passive: true
    });

    updateScroll();

    // Scroll reveal animations
    const revealElements = document.querySelectorAll(
        ".card-oc, .stat-card, .stat, .panel"
    );

    const reduceMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;

    if ("IntersectionObserver" in window && !reduceMotion) {

        revealElements.forEach(function (element) {
            element.classList.add("th-reveal");
        });

        body.classList.add("th-reveal-ready");

        const observer = new IntersectionObserver(function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {
                    entry.target.classList.add("th-visible");
                    observer.unobserve(entry.target);
                }

            });

        }, {
            threshold: 0.12,
            rootMargin: "0px 0px -35px 0px"
        });

        revealElements.forEach(function (element) {
            observer.observe(element);
        });

    }

});
