// ============================================
// СЛАЙДШОУ ДЛЯ ГЛАВНОЙ СТРАНИЦЫ
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    const sliderWrapper = document.getElementById('mainSlider');
    const slides = document.querySelectorAll('.slide');
    const prevBtn = document.getElementById('prevSlide');
    const nextBtn = document.getElementById('nextSlide');
    const dotsContainer = document.getElementById('sliderDots');
    
    if (!sliderWrapper || slides.length === 0) return;
    
    let currentIndex = 0;
    let autoPlayInterval;
    const autoPlayDelay = 5000; // 5 секунд
    
    // Создаём индикаторы (точки)
    function createDots() {
        dotsContainer.innerHTML = '';
        for (let i = 0; i < slides.length; i++) {
            const dot = document.createElement('div');
            dot.classList.add('slider-dot');
            if (i === currentIndex) dot.classList.add('active');
            dot.addEventListener('click', () => goToSlide(i));
            dotsContainer.appendChild(dot);
        }
    }
    
    // Переход к определённому слайду
    function goToSlide(index) {
        if (index < 0) index = 0;
        if (index >= slides.length) index = slides.length - 1;
        
        currentIndex = index;
        const offset = -currentIndex * 100;
        sliderWrapper.style.transform = `translateX(${offset}%)`;
        
        // Обновляем активную точку
        document.querySelectorAll('.slider-dot').forEach((dot, i) => {
            dot.classList.toggle('active', i === currentIndex);
        });
        
        // Добавляем анимацию для изображения
        const currentSlide = slides[currentIndex];
        const img = currentSlide.querySelector('img');
        if (img) {
            img.style.animation = 'none';
            setTimeout(() => {
                img.style.animation = 'scaleIn 0.5s ease-out';
            }, 10);
        }
    }
    
    // Следующий слайд
    function nextSlide() {
        if (currentIndex >= slides.length - 1) {
            goToSlide(0);
        } else {
            goToSlide(currentIndex + 1);
        }
        resetAutoPlay();
    }
    
    // Предыдущий слайд
    function prevSlide() {
        if (currentIndex <= 0) {
            goToSlide(slides.length - 1);
        } else {
            goToSlide(currentIndex - 1);
        }
        resetAutoPlay();
    }
    
    // Автоматическое переключение
    function startAutoPlay() {
        autoPlayInterval = setInterval(() => {
            nextSlide();
        }, autoPlayDelay);
    }
    
    function resetAutoPlay() {
        clearInterval(autoPlayInterval);
        startAutoPlay();
    }
    
    function stopAutoPlay() {
        clearInterval(autoPlayInterval);
    }
    
    // Навешиваем обработчики
    prevBtn.addEventListener('click', prevSlide);
    nextBtn.addEventListener('click', nextSlide);
    
    // Пауза при наведении
    sliderWrapper.addEventListener('mouseenter', stopAutoPlay);
    sliderWrapper.addEventListener('mouseleave', startAutoPlay);
    
    // Клавиши влево/вправо
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            prevSlide();
        } else if (e.key === 'ArrowRight') {
            nextSlide();
        }
    });
    
    // Инициализация
    createDots();
    goToSlide(0);
    startAutoPlay();
});