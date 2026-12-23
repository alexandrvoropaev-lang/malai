(function() {
    const popupContainer = document.getElementById('cobraPopupContainer');
    const popupContent = document.getElementById('cobraPopupContent');
    const popupClose = document.getElementById('cobraPopupClose');
    const popup = popupContainer.querySelector('.cobra-popup');
    
    let scrollPosition = 0;

    // Открытие попапа
    document.querySelectorAll('.cobra-popup-trigger').forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            if (popupContainer.classList.contains('active')) return;
            
            const popupId = this.getAttribute('data-popup');
            const sourceContent = document.getElementById(popupId);
            
            if (sourceContent) {
                scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
                
                // Блокируем прокрутку
                document.documentElement.style.overflow = 'hidden';
                document.body.style.overflow = 'hidden';
                
                popupContent.innerHTML = '';
                const clone = sourceContent.cloneNode(true);
                clone.removeAttribute('id');
                clone.classList.remove('cobra-popup-data');
                
                while (clone.firstChild) {
                    let node = clone.firstChild;
                    if (node.nodeType === 1) {
                        if (node.tagName === 'H2') {
                            node.classList.add('cobra-popup-title');
                        } else if (node.tagName === 'IMG') {
                            node.classList.add('cobra-popup-image');
                        }
                    }
                    popupContent.appendChild(node);
                }
                
                popupContainer.classList.add('active');
            }
        });
    });

    // Закрытие – исправленная версия
    function closePopup() {
        window.scrollTo(0, scrollPosition);
        
        document.documentElement.style.overflow = '';
        document.body.style.overflow = '';
        
        popupContainer.classList.remove('active');
        
        requestAnimationFrame(() => {
            if (window.pageYOffset !== scrollPosition) {
                window.scrollTo(0, scrollPosition);
            }
        });
    }

    popupClose.addEventListener('click', closePopup);
    popupContainer.addEventListener('click', function(e) {
        if (e.target === popupContainer) {
            closePopup();
        }
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && popupContainer.classList.contains('active')) {
            closePopup();
        }
    });
    popup.addEventListener('click', function(e) {
        e.stopPropagation();
    });
})();