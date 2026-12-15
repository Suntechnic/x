(function () {
    function initHomeSliders () {
        if (!window.BX || !BX.X || !BX.X.Swiper) return;

        var SwiperClass = BX.X.Swiper;
        var modules = [];

        if (SwiperClass.modules) {
            if (SwiperClass.modules.Autoplay) modules.push(SwiperClass.modules.Autoplay);
            if (SwiperClass.modules.Navigation) modules.push(SwiperClass.modules.Navigation);
            if (SwiperClass.modules.Pagination) modules.push(SwiperClass.modules.Pagination);
        }

        document.querySelectorAll('.js-home-slider').forEach(function (elSlider) {
            if (elSlider.dataset.sliderInit === 'Y') return;
            elSlider.dataset.sliderInit = 'Y';

            var slidesCount = elSlider.querySelectorAll('.swiper-slide').length;
            if (slidesCount <= 1) return;

            new SwiperClass(elSlider, {
                modules: modules,
                loop: true,
                speed: 500,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false
                },
                navigation: {
                    prevEl: elSlider.querySelector('.js-home-slider-prev'),
                    nextEl: elSlider.querySelector('.js-home-slider-next')
                },
                pagination: {
                    el: elSlider.querySelector('.js-home-slider-pagination'),
                    clickable: true
                }
            });
        });
    }

    if (window.BX && typeof BX.ready === 'function') {
        BX.ready(initHomeSliders);
    } else {
        document.addEventListener('DOMContentLoaded', initHomeSliders);
    }
})();
