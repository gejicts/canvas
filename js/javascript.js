const slider = document.querySelector('.slider');
const slides = document.querySelectorAll('.slide');
const arrowLeft = document.querySelector('.slider-arrow-left');
const arrowRight = document.querySelector('.slider-arrow-right');

let currentSlide = 0;
let slideWidth;
let numSlides;

function updateSlideWidth() {
  slideWidth = document.documentElement.clientWidth; 
  numSlides = slides.length;
  slider.style.width = `${slideWidth * numSlides}px`;
  slides.forEach(slide => slide.style.width = `${slideWidth}px`);
  goToSlide(currentSlide);
}

function goToSlide(slideNumber) {
  currentSlide = slideNumber;
  slider.style.transform = `translateX(-${slideWidth * currentSlide}px)`;
}

function nextSlide() {
  currentSlide = (currentSlide + 1) % numSlides;
  goToSlide(currentSlide);
}

function prevSlide() {
  currentSlide = (currentSlide - 1 + numSlides) % numSlides;
  goToSlide(currentSlide);
}

arrowRight.addEventListener('click', nextSlide);
arrowLeft.addEventListener('click', prevSlide);

setInterval(nextSlide, 6000);

window.addEventListener('resize', updateSlideWidth); 
updateSlideWidth();


