// ===== 1. АВТООБНОВЛЕНИЕ СЧЁТЧИКА (каждые 5 секунд) =====
function updateVisitorCount() {
    fetch('/api/visitor-count.php')
        .then(response => response.json())
        .then(data => {
            const counter = document.getElementById('visitorCount');
            if (counter && data.count !== undefined) {
                // Анимация: сначала уменьшаем, потом увеличиваем
                counter.style.transform = 'scale(0.8)';
                setTimeout(() => {
                    counter.textContent = data.count;
                    counter.style.transform = 'scale(1)';
                }, 150);
            }
        })
        .catch(() => {}); // тихо игнорируем ошибки
}

// Запускаем обновление каждые 5 секунд
setInterval(updateVisitorCount, 5000);

// ===== 2. ВАЛИДАЦИЯ РЕГИСТРАЦИИ (без перезагрузки) =====
// Этот код срабатывает на странице register.php
const registerForm = document.getElementById('registerForm');
if (registerForm) {
    registerForm.addEventListener('submit', function(e) {
        e.preventDefault(); // НЕ отправляем форму сразу
        let isValid = true;

        // Очистить старые ошибки
        document.querySelectorAll('.error-message').forEach(el => el.remove());
        document.querySelectorAll('.error').forEach(el => el.classList.remove('error'));

        // ФИО: только кириллица, дефис, пробел
        const fullName = document.getElementById('full_name');
        if (!/^[А-Яа-яЁё\s\-]+$/.test(fullName.value.trim())) {
            showError(fullName, 'ФИО: только кириллица, дефис и пробелы');
            isValid = false;
        }

        // Логин: только латиница
        const login = document.getElementById('login');
        if (!/^[A-Za-z]+$/.test(login.value.trim())) {
            showError(login, 'Логин: только латинские буквы');
            isValid = false;
        }

        // Email: валидный формат
        const email = document.getElementById('email');
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
            showError(email, 'Введите корректный email');
            isValid = false;
        }

        // Пароль: не пустой
        const password = document.getElementById('password');
        if (password.value.length < 1) {
            showError(password, 'Введите пароль');
            isValid = false;
        }

        // Повтор пароля: совпадает
        const password2 = document.getElementById('password2');
        if (password2.value !== password.value) {
            showError(password2, 'Пароли не совпадают');
            isValid = false;
        }

        // Согласие: отмечено
        const consent = document.getElementById('consent');
        if (!consent.checked) {
            showError(consent, 'Необходимо согласие на обработку данных');
            isValid = false;
        }

        if (isValid) {
            // Проверка уникальности логина на сервере (без перезагрузки)
            fetch('/api/check-login.php?login=' + encodeURIComponent(login.value))
                .then(res => res.json())
                .then(data => {
                    if (data.exists) {
                        showError(login, 'Этот логин уже занят');
                    } else {
                        registerForm.submit(); // Всё ок — отправляем
                    }
                });
        }
    });
}

function showError(input, message) {
    input.classList.add('error');
    const div = document.createElement('div');
    div.className = 'error-message';
    div.textContent = message;
    input.parentNode.appendChild(div);
}