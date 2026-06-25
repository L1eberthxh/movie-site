
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: #000;
            font-family: Tahoma, Verdana, sans-serif;
        }
        .login-container {
            background: #111;
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #333;
            width: 350px;
            max-width: 400px;
            text-align: center;
        }
        h2 {
            margin-bottom: 25px;
            color: white;
        }
        .input-group {
            margin-bottom: 20px;
            background-color: color: #888;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #333;
            background: #222;
        }
        input {
            width: 95%;
            padding: 8px;
            border: none;
            border-radius: 4px;
            background: #222;
            font-size: 16px;
            background-color: transparent;
            color: #888;
        }
        .input-group:focus-within {
            border-color: #ffffff; outline: none;
        }
        input:focus {
        outline: none;
        border: none;
        }

        .login-btn {
            width: 65%;
            padding: 15px;
            box-shadow: 0 0 5px #ff8d8d;
            background-image: linear-gradient(to right, red 0%, #ff8d8d 51%, #380202 100%);
            transition: 0.5s;
            background-size: 200% auto;
            color: #fff;
            border: none;
            border-radius: 28px;
            font-size: 16px;
            cursor: pointer;
            margin-bottom: 20px;
        }
        .login-btn:hover {
            background-position: right center;
            box-shadow: 0 0 20px #ff8d8d;
        }
        .forgot-password {
            display: block;
            color: #e63946;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .forgot-password:hover {
            color: red;
            text-shadow: 0 0 70px rgb(255, 0, 81), 0 0 70px rgb(255, 7, 36);
        }
         .error {
            color: red;
            font-size: 10px;
            margin-left: 10px;
        }

        .error-input {
            border: 1px solid red;
            background-color: white;
        }

        .modal-overlay {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.85);
    z-index: 10000;
    align-items: center;
    justify-content: center;
}
.modal-overlay.active { display: flex !important; }

.modal-content {
    background: #111;
    padding: 30px;
    border-radius: 12px;
    border: 1px solid #333; 
    text-align: center;
    width: 350px;
}
    </style>
</head>
<body>
    <form method="post" action="login.php" id="loginForm">
    <div class="login-container">
        <h2>Вход</h2>
        <div class="input-group">
            <input type="text" id="username" name="username" placeholder="Email or username" >
            <span class="error" id="usernameError"></span>
        </div>
        <div class="input-group">
            <input type="password" id="password" name="password" placeholder="Password" >
            <span class="error" id="passwordError"></span>
        </div>
        <button class="login-btn">Войти</button></a>
        <a href="reg_form.php" class="forgot-password">Нету аккаунта? Зарегистрируйтесь!</a>
    </div>
</form>


    </div>
</div>
<div id="errorModal" class="modal-overlay">
    <div class="modal-content">
        <h3 style="color: #e63946; margin-top: 0;">ОШИБКА ВХОДА</h3>
        <p style="color: #fff; margin: 20px 0;">Неверное имя пользователя или пароль.</p>
        <button onclick="closeErrorModal()" style="background: #e63946; color: #fff; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold;">ОК</button>
    </div>
</div>
<script src="../validate.js"></script>
<script src="../script.js"></script>
</body>
</html>
