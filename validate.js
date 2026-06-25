function clearErrors() {
    document.querySelectorAll('.error').forEach(el => el.textContent = '');
    document.querySelectorAll('.error-input').forEach(el => el.classList.remove('error-input'));
}

function showError(fieldId, errorElementId, message) {
    document.getElementById(errorElementId).textContent = message;
    document.getElementById(fieldId).classList.add('error-input');
}

document.getElementById('registerForm')?.addEventListener('submit', function(e) {
    clearErrors();

    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;

    let isValid = true;

    if (username === '') {
        showError('username', 'usernameError', 'Имя пользователя не может быть пустым');
        isValid = false;
    } else if (username.length < 3) {
        showError('username', 'usernameError', 'Имя должно содержать минимум 3 символа');
        isValid = false;
    }

    if (password === '') {
        showError('password', 'passwordError', 'Пароль не может быть пустым');
        isValid = false;
    } else if (password.length < 6) {
        showError('password', 'passwordError', 'Пароль должен быть не менее 6 символов');
        isValid = false;
    }

    if (!isValid) {
        e.preventDefault();
    }
});


document.getElementById('loginForm')?.addEventListener('submit', function(e) {
    clearErrors();

    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;

    let isValid = true;

    if (username === '') {
        showError('username', 'usernameError', 'Введите имя пользователя');
        isValid = false;
    }

    if (password === '') {
        showError('username', 'usernameError', 'Введите пароль');
        isValid = false;
    }

    if (!isValid) {
        e.preventDefault();
    }
});
