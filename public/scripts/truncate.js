(function() {
    function ensureButton(element) {
        const next = element.nextElementSibling;
        if (next && next.classList && next.classList.contains('truncate-toggle')) {
            return next;
        }

        const btn = document.createElement('button');
        btn.className = 'truncate-toggle';
        btn.textContent = 'Читать дальше';

        let collapsedHeight = getComputedStyle(element).maxHeight;

        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const isExpanded = element.classList.contains('expanded');

            if (isExpanded) {
                // Сворачивание – плавно
                element.style.maxHeight = collapsedHeight;
                element.classList.remove('expanded');
                btn.textContent = 'Читать дальше';
            } else {
                // Разворачивание – плавно, без самозакрытия
                if (!collapsedHeight || collapsedHeight === 'none') {
                    collapsedHeight = getComputedStyle(element).maxHeight;
                }
                // Ставим текущую свёрнутую высоту
                element.style.maxHeight = collapsedHeight;
                // Принудительная перерисовка
                void element.offsetHeight;
                // Узнаём полную высоту
                element.style.maxHeight = 'none';
                const fullHeight = element.scrollHeight;
                // Возвращаем свёрнутую для старта анимации
                element.style.maxHeight = collapsedHeight;
                void element.offsetHeight;
                // Анимируем до полной высоты
                element.style.maxHeight = fullHeight + 'px';
                element.classList.add('expanded');
                btn.textContent = 'Свернуть';
                // НЕ сбрасываем инлайн-стиль, чтобы не схлопнулось
            }
        });

        element.insertAdjacentElement('afterend', btn);
        return btn;
    }

    function initTruncate() {
        const elements = document.querySelectorAll('.truncate-mobile, .truncate-tablet, .truncate-desktop');

        elements.forEach(el => {
            const maxH = getComputedStyle(el).maxHeight;
            const needButton = (maxH !== 'none');

            if (needButton) {
                ensureButton(el);
            } else {
                const next = el.nextElementSibling;
                if (next && next.classList && next.classList.contains('truncate-toggle')) {
                    next.remove();
                }
                el.classList.remove('expanded');
                el.style.maxHeight = '';
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTruncate);
    } else {
        initTruncate();
    }

    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(initTruncate, 150);
    });
})();