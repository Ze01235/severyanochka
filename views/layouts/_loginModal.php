<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use app\models\LoginForm;
use app\models\RegisterForm;
use yii\widgets\MaskedInput;

?>

<div id="loginModal" class="modal hidden fixed z-1000 left-0 top-0 w-full h-full bg-[#FCD5BACC]">
    <div class="modal-content bg-[#fefefe] mx-auto my-[5%] shadow-[8px_16px_32px_0px_#FF663333] w-[450px] rounded-lg shadow-lg max-h-[90vh] overflow-y-auto">
        <div class="flex justify-end">
            <div class="bg-[#F3F2F1] rounded p-2">
                <span class="close text-3xl cursor-pointer color" onclick="closeLoginModal()"><img
                            src="<?= \yii\helpers\Url::to('@web/images/x-dark.png') ?>" alt="Закрыть"></span>
            </div>
        </div>
        <div class="px-15 py-5">
            <div class="flex justify-center items-center mb-5">
                <h2 id="modal-title" class="font-bold text-xl">Вход</h2>
            </div>
            <div id="login-message" class="my-3 p-2 rounded" style="display: none;"></div>

            <div id="login-form-container">
                <?php $loginForm = ActiveForm::begin([
                    'id' => 'login-form',
                    'action' => ['auth/login'],
                    'options' => ['class' => 'form-horizontal'],
                ]); ?>

                <?= $loginForm->field($loginModel, 'phone', [
                    'template' => "{label}\n{input}\n{error}",
                    'options' => ['class' => 'form-group'],
                ])->widget(MaskedInput::class, [
                    'mask' => '+7 999 999-99-99',
                    'options' => ['class' => 'form-control w-full p-3 rounded border !border-[#70C05B]'],
                ])->label('Телефон') ?>

                <?= $loginForm->field($loginModel, 'password', [
                    'template' => "{label}\n{input}\n{error}",
                    'options' => ['class' => 'form-group']
                ])->passwordInput([
                    'class' => 'form-control w-full p-3 rounded border !border-[#70C05B]',
                ])->label('Пароль') ?>

                <div class="form-group" style="margin-top: 20px;">
                    <?= Html::submitButton('Вход', [
                        'class' => 'bg-[#FF663333] text-[#FF6633] text-xl w-full py-3 cursor-pointer rounded',
                    ]) ?>
                </div>
                <?php ActiveForm::end(); ?>

                <div class="flex justify-between items-center mt-5">
                    <button type="button" onclick="showRegisterForm()"
                            class="bg-white border border-[#70C05B] text-sm rounded py-2 px-5 text-[#70C05B] hover:text-[#5DA84B] cursor-pointer">
                        Регистрация
                    </button>
                    <p class="text-[#606060] text-sm pe-2">Нет аккаунта?</p>
                </div>
            </div>

            <div id="register-form-container" style="display: none;">
                <?php $registerForm = ActiveForm::begin([
                    'id' => 'register-form',
                    'action' => ['auth/register'],
                    'options' => ['class' => 'form-horizontal'],
                ]); ?>

                <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                    <?= $registerForm->field($registerModel, 'first_name', [
                        'template' => "{label}\n{input}\n{error}",
                        'options' => ['class' => 'form-group', 'style' => 'flex: 1']
                    ])->textInput([
                        'class' => 'form-control w-full p-3 rounded border !border-[#70C05B]',
                    ])->label('Имя') ?>

                    <?= $registerForm->field($registerModel, 'last_name', [
                        'template' => "{label}\n{input}\n{error}",
                        'options' => ['class' => 'form-group', 'style' => 'flex: 1']
                    ])->textInput([
                        'class' => 'form-control w-full p-3 rounded border !border-[#70C05B]',
                    ])->label('Фамилия') ?>
                </div>

                <?= $registerForm->field($registerModel, 'patronymic', [
                    'template' => "{label}\n{input}\n{error}",
                    'options' => ['class' => 'form-group']
                ])->textInput([
                    'class' => 'form-control w-full p-3 rounded border !border-[#70C05B]',
                ])->label('Отчество') ?>

                <?= $registerForm->field($registerModel, 'email', [
                    'template' => "{label}\n{input}\n{error}",
                    'options' => ['class' => 'form-group']
                ])->input('email', [
                    'class' => 'form-control w-full p-3 rounded border !border-[#70C05B]',
                ])->label('Email') ?>

                <?= $registerForm->field($registerModel, 'phone', [
                    'template' => "{label}\n{input}\n{error}",
                    'options' => ['class' => 'form-group']
                ])->widget(MaskedInput::class, [
                    'mask' => '+7 999 999-99-99',
                    'options' => ['class' => 'form-control w-full p-3 rounded border !border-[#70C05B]'],
                ])->label('Телефон') ?>

                <?= $registerForm->field($registerModel, 'address', [
                    'template' => "{label}\n{input}\n{error}",
                    'options' => ['class' => 'form-group']
                ])->textInput([
                    'class' => 'form-control w-full p-3 rounded border !border-[#70C05B]',
                ])->label('Адрес') ?>

                <?= $registerForm->field($registerModel, 'password', [
                    'template' => "{label}\n{input}\n{error}",
                    'options' => ['class' => 'form-group']
                ])->passwordInput([
                    'class' => 'form-control w-full p-3 rounded border !border-[#70C05B]',
                ])->label('Пароль') ?>

                <?= $registerForm->field($registerModel, 'password_repeat', [
                    'template' => "{label}\n{input}\n{error}",
                    'options' => ['class' => 'form-group']
                ])->passwordInput([
                    'class' => 'form-control w-full p-3 rounded border !border-[#70C05B]',
                ])->label('Повторите пароль') ?>

                <div class="form-group" style="margin-top: 20px;">
                    <?= Html::submitButton('Зарегистрироваться', [
                        'class' => 'bg-[#FF663333] text-[#FF6633] text-xl w-full py-3 cursor-pointer rounded',
                    ]) ?>
                </div>

                <?php ActiveForm::end(); ?>
                <div class="flex justify-between items-center mt-5">
                    <button type="button" onclick="showLoginForm()"
                            class="bg-white border border-[#70C05B] text-sm rounded py-2 px-5 text-[#70C05B] hover:text-[#5DA84B] cursor-pointer">
                        Войти
                    </button>
                    <p class="text-[#606060] text-sm pe-2">Уже есть аккаунт?</p>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function openLoginModal() {
        document.getElementById('loginModal').style.display = 'block';
        showLoginForm();
    }

    function closeLoginModal() {
        document.getElementById('loginModal').style.display = 'none';
        document.getElementById('login-message').style.display = 'none';
        document.getElementById('login-message').innerHTML = '';
        resetFormErrors();
    }

    function showLoginForm() {
        const loginContainer = document.getElementById('login-form-container');
        const registerContainer = document.getElementById('register-form-container');
        const modalTitle = document.getElementById('modal-title');
        const messageDiv = document.getElementById('login-message');

        messageDiv.style.display = 'none';
        messageDiv.innerHTML = '';
        resetFormErrors();

        loginContainer.style.display = 'block';
        registerContainer.style.display = 'none';

        modalTitle.textContent = 'Вход';

        const firstInput = loginContainer.querySelector('input');
        if (firstInput) {
            firstInput.focus();
        }
    }

    function showRegisterForm() {
        const loginContainer = document.getElementById('login-form-container');
        const registerContainer = document.getElementById('register-form-container');
        const modalTitle = document.getElementById('modal-title');
        const messageDiv = document.getElementById('login-message');

        messageDiv.style.display = 'none';
        messageDiv.innerHTML = '';
        resetFormErrors();

        loginContainer.style.display = 'none';
        registerContainer.style.display = 'block';

        modalTitle.textContent = 'Регистрация';

        const firstInput = registerContainer.querySelector('input');
        if (firstInput) {
            firstInput.focus();
        }
    }

    function resetFormErrors() {
        const inputs = document.querySelectorAll('#login-form input, #register-form input');
        inputs.forEach(input => {
            input.style.borderColor = '';
        });

        const errorMessages = document.querySelectorAll('.help-block-error');
        errorMessages.forEach(error => {
            error.style.display = 'none';
        });
    }

    window.onclick = function (event) {
        const modal = document.getElementById('loginModal');
        if (event.target == modal) {
            closeLoginModal();
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const loginForm = document.getElementById('login-form');
        const registerForm = document.getElementById('register-form');
        const messageDiv = document.getElementById('login-message');

        if (loginForm) {
            loginForm.addEventListener('submit', function (e) {
                e.preventDefault();
                submitForm(this, 'login');
            });
        }

        if (registerForm) {
            registerForm.addEventListener('submit', function (e) {
                e.preventDefault();
                submitForm(this, 'register');
            });
        }

        function submitForm(form, type) {
            const formData = new FormData(form);
            resetFormErrors();

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        messageDiv.style.display = 'block';
                        messageDiv.style.backgroundColor = '#d4edda';
                        messageDiv.style.color = '#155724';
                        messageDiv.style.border = '1px solid #c3e6cb';
                        messageDiv.innerHTML = data.message || (type === 'login' ? 'Успешная авторизация! Перенаправление...' : 'Регистрация успешна! Вы будете автоматически авторизованы...');

                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        messageDiv.style.display = 'block';
                        messageDiv.style.backgroundColor = '#f8d7da';
                        messageDiv.style.color = '#721c24';
                        messageDiv.style.border = '1px solid #f5c6cb';

                        if (data.errors) {
                            messageDiv.innerHTML = data.errors;
                        } else if (data.message) {
                            messageDiv.innerHTML = data.message;
                        } else {
                            messageDiv.innerHTML = 'Ошибка при отправке формы';
                        }

                        if (data.validation) {
                            for (const field in data.validation) {
                                const inputName = type === 'login' ? `LoginForm[${field}]` : `RegisterForm[${field}]`;
                                const input = form.querySelector(`[name="${inputName}"]`);
                                if (input) {
                                    input.style.borderColor = '#dc3545';
                                }
                            }
                        }
                    }
                })
                .catch(error => {
                    messageDiv.style.display = 'block';
                    messageDiv.style.backgroundColor = '#f8d7da';
                    messageDiv.style.color = '#721c24';
                    messageDiv.style.border = '1px solid #f5c6cb';
                    messageDiv.innerHTML = 'Ошибка сети. Попробуйте еще раз.';
                });
        }
    });
</script>

<style>
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
        font-size: 14px;
    }

    .error {
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
    }

    .help-block {
        color: #6c757d;
        font-size: 12px;
        margin-top: 5px;
    }

    .modal-content {
        animation: modalopen 0.3s;
    }

    @keyframes modalopen {
        from {
            opacity: 0;
            transform: translateY(-50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>