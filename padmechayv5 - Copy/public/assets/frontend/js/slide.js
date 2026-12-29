let slideIndex = 1;
let slideIndexBanner = 1;
showSlides(slideIndex);
showSlidesBanner(slideIndexBanner);
setInterval(function() {
    plusSlides(1);
    plusSlidesBanner(1);
}, 3000);


function plusSlides(n) {
    showSlides(slideIndex += n);
}
function currentSlide(n) {
    showSlides(slideIndex = n);
}
function showSlides(n) {
    let i;
    let slides = document.getElementsByClassName('mySlides');
    let dots = document.getElementsByClassName("dot");
    if (n > slides.length) { slideIndex = 1; }
    if (n < 1) { slideIndex = slides.length; }
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
    }
    for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" PamphletThumbSelected", "");
    }
    // slides[slideIndex - 1].style.display = "block";
    // dots[slideIndex - 1].className += " PamphletThumbSelected";
}


function plusSlidesBanner(n) {
    showSlidesBanner(slideIndexBanner += n);
}
function showSlidesBanner(n) {
    let i;
    let slides = document.getElementsByClassName('mySlidesBanner');
    if (n > slides.length) { slideIndexBanner = 1; }
    if (n < 1) { slideIndexBanner = slides.length; }
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
    }
    slides[slideIndexBanner - 1].style.display = "block";
}

