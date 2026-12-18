document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('#primary-nav');

    if (menuButton && navigation) {
        menuButton.addEventListener('click', () => {
            const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!isOpen));
            navigation.classList.toggle('is-open', !isOpen);
        });
    }

    const quiz = document.querySelector('[data-quiz]');
    const timer = quiz?.querySelector('[data-timer]');
    const form = quiz?.querySelector('[data-quiz-form]');

    if (!quiz || !timer || !form) {
        return;
    }

    let remaining = Number.parseInt(quiz.dataset.duration ?? '600', 10);
    const renderTimer = () => {
        const minutes = Math.floor(remaining / 60).toString().padStart(2, '0');
        const seconds = (remaining % 60).toString().padStart(2, '0');
        timer.textContent = `${minutes}:${seconds}`;
    };

    renderTimer();
    const interval = window.setInterval(() => {
        remaining -= 1;
        renderTimer();

        if (remaining <= 0) {
            window.clearInterval(interval);
            form.requestSubmit();
        }
    }, 1000);

    form.addEventListener('submit', () => window.clearInterval(interval), { once: true });
});
