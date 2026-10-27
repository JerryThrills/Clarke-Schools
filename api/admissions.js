
document.addEventListener("DOMContentLoaded", function () {

  const revealImages = document.querySelectorAll(
    ".cjs-uniform-images .cjs-life-reveal"
  );

  const observer = new IntersectionObserver(
    (entries, observer) => {

      entries.forEach((entry) => {

        if (entry.isIntersecting) {

          entry.target.classList.add("cjs-life-visible");

          // Stop observing once the animation has happened
          observer.unobserve(entry.target);
        }

      });

    },
    {
      threshold: 0.18,
      rootMargin: "0px 0px -80px 0px"
    }
  );

  revealImages.forEach((image) => {
    observer.observe(image);
  });

});
