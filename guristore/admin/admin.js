document.addEventListener('DOMContentLoaded', () => {
    const images = document.querySelectorAll('.slider-image');
    let currentIndex = 0;

    function changeImage() {
        images.forEach((image) => {
            image.style.opacity = 0;
        });
        images[currentIndex].style.opacity = 1;
        currentIndex = (currentIndex + 1) % images.length;
    }
    setInterval(changeImage, 3000);
    changeImage();
});