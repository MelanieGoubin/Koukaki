document.addEventListener("DOMContentLoaded", () => {

    const clouds = document.querySelectorAll(".cloud");

    const observer = new IntersectionObserver((entries) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {
                entry.target.classList.add("move");
                console.log ("on entre dans les nuages")
            } else {
                entry.target.classList.remove("move");
                 console.log ("on sort dans les nuages")
            }

        });

    }, {
        threshold: 0.3
    });

    clouds.forEach(cloud => observer.observe(cloud));

});