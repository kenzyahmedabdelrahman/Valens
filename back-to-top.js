// Listen for scroll events on the whole window
window.addEventListener('scroll', function() {
    checkScroll();
});

function checkScroll() {
    let btn = document.getElementById('back-top');
    
    // the button appears after scrolling down 300 pixel
    if (window.scrollY > 300) {
        btn.classList.add('visible'); // to make the class appear
    } else {
        btn.classList.remove('visible'); // disappear the class
    }
}

function scrollToTop() {
    // go back to top smoothly
    window.scrollTo({ top: 0, behavior: 'smooth' });
}