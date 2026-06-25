function showModal(e) {
    e.preventDefault();
    document.getElementById('customModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('customModal').style.display = 'none';
}

window.onclick = function(event) {
    var modal = document.getElementById('customModal');
    if (event.target == modal) closeModal();
}

function showContactModal(e) {
    e.preventDefault();
    const modal = document.getElementById('contactModal');
    if (modal) modal.classList.add('active');
}

function closeContactModal() {
    const modal = document.getElementById('contactModal');
    if (modal) modal.classList.remove('active');
}

// Универсальное закрытие при клике на темный фон
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.classList.remove('active');
    }
}

function openDeleteModal(movieId) {
    // Находим модалку и скрытое поле для ID
    const modal = document.getElementById('deleteFavoriteModal');
    const input = document.getElementById('modalMovieId');
    
    // Записываем ID фильма в форму
    input.value = movieId;
    
    // Показываем окно
    modal.classList.add('active');
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteFavoriteModal');
    modal.classList.remove('active');
}

// Убедись, что общий обработчик клика вне окна закрывает и это окно тоже
window.onclick = function(event) {
    const delModal = document.getElementById('deleteFavoriteModal');
    if (event.target == delModal) {
        closeDeleteModal();
    }
    // ... твои другие проверки для модалок ...
}

function closeSuccessModal() {
    document.getElementById('successModal').classList.remove('active');
    // Убираем параметр из ссылки, чтобы окно не вылезало при обновлении страницы
    window.history.replaceState({}, document.title, window.location.pathname);
}

// Автоматический показ окна, если в ссылке есть ?deleted=1
window.onload = function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('deleted')) {
        document.getElementById('successModal').classList.add('active');
    }
}

window.addEventListener('load', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    
    if (status) {
        const modal = document.getElementById('addSuccessModal');
        const modalText = modal.querySelector('.modal-text');
        const modalTitle = modal.querySelector('.modal-title');

        if (status === 'exists') {
            modalTitle.innerText = "УЖЕ В СПИСКЕ";
            modalTitle.style.color = "#ffffff"; 
            modalText.innerText = "Этот фильм уже был добавлен в ваш список ранее.";
        } else {
            modalTitle.innerText = "ДОБАВЛЕНО!";
            
            modalText.innerText = "Фильм успешно добавлен в ваш список избранного.";
        }

        modal.classList.add('active');
    }
});

function closeAddModal() {
    document.getElementById('addSuccessModal').classList.remove('active');
    // Убираем ?status=... из URL
    const newUrl = window.location.pathname + window.location.search.replace(/&?status=[^&]*/, '');
    window.history.replaceState({}, document.title, newUrl);
}

function showAboutModal(e) {
    e.preventDefault();
    document.getElementById('aboutModal').classList.add('active');
}

function closeAboutModal() {
    document.getElementById('aboutModal').classList.remove('active');
}

// Обнови общий обработчик клика вне окна:
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.classList.remove('active');
    }
}

function closeErrorModal() {
    document.getElementById('errorModal').classList.remove('active');
    // Чистим URL
    window.history.replaceState({}, document.title, window.location.pathname);
}

// Проверка при загрузке
window.addEventListener('load', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('error')) {
        const modal = document.getElementById('errorModal');
        if (modal) modal.classList.add('active');
    }
});

function closeErrorModal() {
    document.getElementById('errorModal').classList.remove('active');
    window.history.replaceState({}, document.title, window.location.pathname);
}

window.onclick = function(event) {
    // Если кликнули по фону любого модального окна
    if (event.target.classList.contains('modal-overlay')) {
        closeModal();          // для аккаунта
        closeContactModal();   // для контактов
        closeDeleteModal();    // для избранного
    }
}