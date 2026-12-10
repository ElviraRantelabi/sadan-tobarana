document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-slider]").forEach((slider) => {
        // DETECT SLIDER CONTAINER
        const container = slider.closest(
            ".destination-image, " + ".weaving-image, " + ".culture-carousel",
        );

        if (!container) return;

        const slides = slider.querySelectorAll(".slide");

        // SLIDER INDICATORS
        const dots = container.querySelectorAll(
            ".slider-indicators .dot, " +
                ".weaving-slider-indicators .dot, " +
                ".culture-indicators .dot",
        );

        // PREVIOUS BUTTON
        const prevButton = container.querySelector(
            ".slider-btn.prev, " +
                ".weaving-slider-btn.prev, " +
                ".culture-slider-btn.prev",
        );

        // NEXT BUTTON
        const nextButton = container.querySelector(
            ".slider-btn.next, " +
                ".weaving-slider-btn.next, " +
                ".culture-slider-btn.next",
        );

        if (slides.length === 0) return;

        let currentIndex = 0;

        // SHOW SLIDE

        function showSlide(index) {
            currentIndex = (index + slides.length) % slides.length;

            // UPDATE SLIDES
            slides.forEach((slide, i) => {
                slide.classList.toggle("active", i === currentIndex);
            });

            // UPDATE INDICATORS
            dots.forEach((dot, i) => {
                dot.classList.toggle("active", i === currentIndex);
            });
        }

        // PREVIOUS BUTTON

        prevButton?.addEventListener("click", () => {
            showSlide(currentIndex - 1);
        });

        // NEXT BUTTON

        nextButton?.addEventListener("click", () => {
            showSlide(currentIndex + 1);
        });

        // INDICATOR CLICK

        dots.forEach((dot, index) => {
            dot.addEventListener("click", () => {
                showSlide(index);
            });
        });

        // INITIAL SLIDE

        showSlide(0);
    });
});
