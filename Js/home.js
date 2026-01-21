let slideIndex = 0;
showSlides();

function showSlides() {
  let slides = document.getElementsByClassName("mySlides");

  for (let i = 0; i < slides.length; i++) {
    slides[i].classList.remove("active"); // Remove active class from all slides
  }

  slideIndex++;
  if (slideIndex > slides.length) {
    slideIndex = 1; // Loop back to the first slide
  }

  slides[slideIndex - 1].classList.add("active"); // Show the current slide
  setTimeout(showSlides, 3000); // Change image every 3 seconds
}
