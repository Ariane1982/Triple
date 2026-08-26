document.addEventListener(
    "DOMContentLoaded",
    function () {

        /* =================================================
           HERO SLIDER
        ================================================= */

        const slides =
            document.querySelectorAll(".slide");

        const nextButton =
            document.getElementById("heroNext");

        const prevButton =
            document.getElementById("heroPrev");

        const dots =
            document.querySelectorAll(".hero-dot");

        let currentSlide = 0;

        let sliderTimer;


        function showSlide(index) {

            if (index >= slides.length) {
                index = 0;
            }

            if (index < 0) {
                index = slides.length - 1;
            }


            slides.forEach(
                function (slide) {

                    slide.classList.remove(
                        "active"
                    );

                }
            );


            dots.forEach(
                function (dot) {

                    dot.classList.remove(
                        "active"
                    );

                }
            );


            slides[index].classList.add(
                "active"
            );


            if (dots[index]) {

                dots[index].classList.add(
                    "active"
                );

            }


            currentSlide = index;

        }


        function nextSlide() {

            showSlide(
                currentSlide + 1
            );

            restartTimer();

        }


        function previousSlide() {

            showSlide(
                currentSlide - 1
            );

            restartTimer();

        }


        nextButton.addEventListener(
            "click",
            function (event) {

                event.preventDefault();

                nextSlide();

            }
        );


        prevButton.addEventListener(
            "click",
            function (event) {

                event.preventDefault();

                previousSlide();

            }
        );


        dots.forEach(
            function (dot) {

                dot.addEventListener(
                    "click",
                    function () {

                        const index =
                            Number(
                                dot.getAttribute(
                                    "data-slide"
                                )
                            );

                        showSlide(index);

                        restartTimer();

                    }
                );

            }
        );


        function startTimer() {

            sliderTimer =
                setInterval(
                    function () {

                        showSlide(
                            currentSlide + 1
                        );

                    },
                    5000
                );

        }


        function restartTimer() {

            clearInterval(
                sliderTimer
            );

            startTimer();

        }


        showSlide(0);

        startTimer();



        /* =================================================
           NAVBAR SCROLL
        ================================================= */

        const navbar =
            document.getElementById("navbar");


        window.addEventListener(
            "scroll",
            function () {

                if (window.scrollY > 80) {

                    navbar.classList.add(
                        "scrolled"
                    );

                } else {

                    navbar.classList.remove(
                        "scrolled"
                    );

                }

            }
        );



        /* =================================================
           MOBILE MENU
        ================================================= */

        const menuButton =
            document.getElementById("menuBtn");

        const navLinks =
            document.getElementById("navLinks");


        menuButton.addEventListener(
            "click",
            function () {

                navLinks.classList.toggle(
                    "mobile-open"
                );


                const icon =
                    menuButton.querySelector(
                        "i"
                    );


                if (
                    navLinks.classList.contains(
                        "mobile-open"
                    )
                ) {

                    icon.classList.remove(
                        "fa-bars"
                    );

                    icon.classList.add(
                        "fa-xmark"
                    );

                } else {

                    icon.classList.remove(
                        "fa-xmark"
                    );

                    icon.classList.add(
                        "fa-bars"
                    );

                }

            }
        );



        /* =================================================
           CLOSE MOBILE MENU
        ================================================= */

        navLinks
            .querySelectorAll("a")
            .forEach(
                function (link) {

                    link.addEventListener(
                        "click",
                        function () {

                            navLinks.classList.remove(
                                "mobile-open"
                            );


                            const icon =
                                menuButton.querySelector(
                                    "i"
                                );


                            icon.classList.remove(
                                "fa-xmark"
                            );


                            icon.classList.add(
                                "fa-bars"
                            );

                        }
                    );

                }
            );

    }
);