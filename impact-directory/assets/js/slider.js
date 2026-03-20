jQuery(function($){
    const slider = $('#bdp-adv-slider');
    if (!slider.length) return;

    const items = [];
    slider.find('.bdp-item-source').each(function() {
        items.push({
            title: $(this).data('title'),
            img: $(this).data('img'),
            excerpt: $(this).data('excerpt'),
            category: $(this).data('category'),
            link: $(this).data('link')
        });
    });

    if (items.length < 5) {
        // Clone items if less than 5 to maintain the circular 5-item layout
        const originalLength = items.length;
        while (items.length < 5) {
            for (let i = 0; i < originalLength; i++) {
                items.push(items[i]);
            }
        }
    }

    let currentIndex = 0; // The index of the center item
    const track = slider.find('.bdp-slider-track');

    function renderSlider() {
        track.empty();
        
        // We want to show 5 items: [i-2, i-1, i, i+1, i+2]
        const indices = [
            (currentIndex - 2 + items.length) % items.length,
            (currentIndex - 1 + items.length) % items.length,
            currentIndex,
            (currentIndex + 1) % items.length,
            (currentIndex + 2) % items.length
        ];

        const classes = ['side-left-2', 'side-left-1', 'center-item', 'side-right-1', 'side-right-2'];

        indices.forEach((idx, i) => {
            const item = items[idx];
            const isCenter = (i === 2);
            
            let html = `
                <div class="bdp-slider-item ${classes[i]}">
                    <div class="bdp-item-cat">${item.category}</div>
                    <div class="bdp-item-img-wrap">
                        <a href="${item.link}">
                            <img src="${item.img}" alt="${item.title}">
                        </a>
                    </div>
            `;

            if (isCenter) {
                html += `
                    <div class="bdp-item-info">
                        <h3 class="bdp-item-title">
                            <a href="${item.link}">${item.title}</a>
                        </h3>
                        <div class="bdp-item-excerpt">${item.excerpt}</div>
                    </div>
                `;
            }

            html += `</div>`;
            track.append(html);
        });

        // Trigger animations after the slide animation (1s) starts to finish
        setTimeout(() => {
            $('.center-item .bdp-item-info').addClass('fade-up-active');
        }, 800);
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % items.length;
        renderSlider();
    }

    function prevSlide() {
        currentIndex = (currentIndex - 1 + items.length) % items.length;
        renderSlider();
    }

    slider.find('.bdp-adv-next').on('click', nextSlide);
    slider.find('.bdp-adv-prev').on('click', prevSlide);

    // Draggable / Swipe Logic
    let isDragging = false;
    let startX = 0;
    const threshold = 50;
    const sliderContainer = slider.find('.bdp-slider-container');

    sliderContainer.on('mousedown touchstart', function(e) {
        isDragging = true;
        startX = (e.type === 'touchstart') ? e.originalEvent.touches[0].pageX : e.pageX;
        $(this).css('cursor', 'grabbing');
    });

    $(document).on('mouseup touchend', function(e) {
        if (!isDragging) return;
        isDragging = false;
        sliderContainer.css('cursor', 'grab');

        let endX = (e.type === 'touchend') ? e.originalEvent.changedTouches[0].pageX : e.pageX;
        if (typeof endX === 'undefined' && e.type === 'touchend') {
            endX = e.originalEvent.touches[0] ? e.originalEvent.touches[0].pageX : startX;
        }

        let diff = startX - endX;

        if (Math.abs(diff) > threshold) {
            if (diff > 0) {
                nextSlide();
            } else {
                prevSlide();
            }
        }
    });

    // Style helper for grab cursor
    sliderContainer.css('cursor', 'grab');

    // Initial render
    renderSlider();

    // Optional: Auto-slide
    let autoSlide = setInterval(nextSlide, 5000);
    slider.on('mouseenter', () => clearInterval(autoSlide));
    slider.on('mouseleave', () => autoSlide = setInterval(nextSlide, 10000));
});
