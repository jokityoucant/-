document.addEventListener('DOMContentLoaded', () => {

    // 1. просто плавныц скроилик
    const menuLinks = document.querySelectorAll('.header-line .large-btn[href*="#"]');

    menuLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            if (!href.includes('#')) return;

            const targetId = href.substring(href.indexOf('#'));
            const targetElement = document.querySelector(targetId);

            if (targetElement) {
                e.preventDefault();
                const headerLine = document.querySelector('.header-line');
                const headerHeight = headerLine ? headerLine.offsetHeight : 0;
                const elementPosition = targetElement.getBoundingClientRect().top + window.scrollY;
                const offsetPosition = elementPosition - headerHeight - 15;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // 2. живоское удаление (AJAX)
    const deleteForms = document.querySelectorAll('.forum-delete-form');

    deleteForms.forEach(form => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();

            if (!confirm('Вы уверены, что хотите удалить эту тему?')) return;

            const formData = new FormData(form);
            formData.append('delete_thread', '1');

            const threadElement = form.closest('.forum-thread');
            if (!threadElement) return;

            fetch('index.php', {
                method: 'POST',
                body: formData
            })
                .then(response => {
                    if (response.ok) {
                        threadElement.style.transition = 'all 0.4s ease';
                        threadElement.style.opacity = '0';
                        threadElement.style.transform = 'translateX(30px)';

                        setTimeout(() => {
                            const categoryBlock = threadElement.closest('.forum-category');
                            threadElement.remove();

                            if (categoryBlock && !categoryBlock.querySelector('.forum-thread')) {
                                window.location.reload();
                            }
                        }, 400);
                    } else {
                        alert('Не удалось удалить тему. Ошибка сервера.');
                    }
                })
                .catch(error => {
                    console.error('Ошибка:', error);
                    alert('Произошла ошибка при отправке запроса.');
                });
        });
    });

    // 3. плавная анимациия
    const animatedCards = document.querySelectorAll('.feature-card, .rank');

    if (animatedCards.length > 0) {
        // Задаем стартовые стили скрытия
        animatedCards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1)';
        });

        const cardObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const card = entry.target;
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                    setTimeout(() => {
                        card.style.transform = '';
                    }, 600);

                    observer.unobserve(card);
                }
            });
        }, {
            root: null,
            rootMargin: '0px 0px -10% 0px'
        });

        animatedCards.forEach(card => cardObserver.observe(card));
    }
});

// 4. окношка оплаты
const modal = document.getElementById('payment-modal');
const buyButtons = document.querySelectorAll('.rank button');
const closeBtn = document.querySelector('.modal-close');
const methodCards = document.querySelectorAll('.method-card');
const cardInput = document.getElementById('card-mask');

const rankNameSpan = document.getElementById('selected-rank-name');
const rankPriceSpan = document.getElementById('selected-rank-price');
const hiddenInput = document.getElementById('hidden-rank-input');

// открытие окношки
buyButtons.forEach(button => {
    button.addEventListener('click', () => {
        const rankCard = button.closest('.rank');
        if (!rankCard) return;

        const rankName = rankCard.querySelector('h2').innerText;
        const rankPrice = rankCard.querySelector('p').innerText.replace(' ₽', '');

        //модальное окно
        rankNameSpan.innerText = rankName;
        rankPriceSpan.innerText = rankPrice;
        hiddenInput.value = rankName;

        // окно
        modal.classList.add('active');
    });
});

// крестик
closeBtn.addEventListener('click', () => {
    modal.classList.remove('active');
});

// Закрытие окношка
modal.addEventListener('click', (e) => {
    if (e.target === modal) {
        modal.classList.remove('active');
    }
});

// выбрать платеж
methodCards.forEach(card => {
    card.addEventListener('click', () => {
        // убираем активный класс у всех карт в окне
        methodCards.forEach(c => c.classList.remove('active'));
        // добавляем текущей кликнутой карте
        card.classList.add('active');

        // активируем скрытый radio-чекбокс
        const radio = card.querySelector('input[type="radio"]');
        if (radio) radio.checked = true;
    });
});

// ввод номера карты
cardInput.addEventListener('input', (e) => {
    let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
    let matches = value.match(/\d{4,16}/g);
    let match = matches && matches[0] || '';
    let parts = [];

    for (let i = 0, len = match.length; i < len; i += 4) {
        parts.push(match.substring(i, i + 4));
    }

    if (parts.length > 0) {
        e.target.value = parts.join(' ');
    } else {
        e.target.value = value;
    }
});

// имитация отправки формы на платежный шлюз
const checkoutForm = document.getElementById('checkout-form');
checkoutForm.addEventListener('submit', (e) => {
    e.preventDefault();
    alert(`Запрос отправлен! Обработка платежа за привилегию "${hiddenInput.value}" для игрока "${checkoutForm.player_nickname.value}".`);
    modal.classList.remove('active');
    checkoutForm.reset();
    methodCards.forEach(c => c.classList.remove('active'));
    methodCards[0].classList.add('active'); // Сбрасываем на первую карту
});

