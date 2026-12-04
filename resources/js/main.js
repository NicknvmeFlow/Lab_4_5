import * as bootstrap from 'bootstrap';
import $ from 'jquery';

window.$ = window.jQuery = $;

// Кнопка «Загрузить» из вёрстки предыдущей лабораторной работы.
const downloadToastElement = document.getElementById('downloadToast');
const downloadButton = document.querySelector('.js-download');

if (downloadToastElement && downloadButton) {
    const downloadToast = new bootstrap.Toast(downloadToastElement, { delay: 1500 });
    downloadButton.addEventListener('click', () => downloadToast.show());
}

// Мгновенная проверка формы теннисистки.
const playerForm = document.querySelector('#playerForm');

if (playerForm) {
    const fields = {
        name: playerForm.querySelector('#name'),
        country: playerForm.querySelector('#country'),
        birthDate: playerForm.querySelector('#birth_date'),
        titleStart: playerForm.querySelector('#title_start'),
        titleEnd: playerForm.querySelector('#title_end'),
        biography: playerForm.querySelector('#biography'),
        image: playerForm.querySelector('#image'),
    };

    const touched = new Set();

    const existingNamesElement = document.getElementById('existingPlayerNames');
    let existingNames = [];

    if (existingNamesElement) {
        try {
            existingNames = JSON.parse(existingNamesElement.textContent || '[]');
        } catch (error) {
            existingNames = [];
        }
    }

    const normalizeText = value => value
        .trim()
        .replace(/\s+/g, ' ')
        .toLowerCase();

    const capitalizeName = value => value.replace(
        /(^\s*|[\s\-'])(\p{L})/gu,
        (match, separator, letter) => separator + letter.toUpperCase()
    );

    function autoCapitalizeName() {
        const field = fields.name;

        if (!field || field.value === '') return;

        const original = field.value;
        const capitalized = capitalizeName(original);

        if (capitalized === original) return;

        const caret = field.selectionStart ?? original.length;
        const caretShift = capitalizeName(original.slice(0, caret)).length - caret;

        field.value = capitalized;

        if (field.selectionStart !== null) {
            const position = caret + caretShift;
            field.setSelectionRange(position, position);
        }
    }

    const isDuplicateName = value => {
        const normalized = normalizeText(value);

        return existingNames.some(name => normalizeText(String(name)) === normalized);
    };

    const countWords = value => (
        value.match(/[\p{L}\p{N}]+(?:[-'][\p{L}\p{N}]+)*/gu) || []
    ).length;

    const today = new Date();
    const todayISO = [
        today.getFullYear(),
        String(today.getMonth() + 1).padStart(2, '0'),
        String(today.getDate()).padStart(2, '0'),
    ].join('-');

    const parseISODate = value => {
        const [year, month, day] = value.split('-').map(Number);

        return new Date(year, month - 1, day);
    };

    const formatISODate = date => [
        date.getFullYear(),
        String(date.getMonth() + 1).padStart(2, '0'),
        String(date.getDate()).padStart(2, '0'),
    ].join('-');

    const addYearsISO = (value, years) => {
        const date = parseISODate(value);
        date.setFullYear(date.getFullYear() + years);

        return formatISODate(date);
    };

    const addDaysISO = (value, days) => {
        const date = parseISODate(value);
        date.setDate(date.getDate() + days);

        return formatISODate(date);
    };

    fields.birthDate.max = todayISO;

    function setError(field, message) {
        const errorElement = playerForm.querySelector(
            `[data-error-for="${field.name}"]`
        );

        field.classList.toggle('is-invalid', Boolean(message));

        if (touched.has(field)) {
            field.classList.toggle(
                'is-valid',
                !message && field.value.trim() !== ''
            );
        }

        if (errorElement) {
            errorElement.textContent = message;
        }
    }

    function validateField(field) {
        if (!field) return true;

        const value = field.value.trim();
        let message = '';

        switch (field.name) {
            case 'name': {
                const namePattern = /^[\p{L}\p{M}]+(?:[\s.'-]+[\p{L}\p{M}]+)*$/u;
                const words = value.split(/\s+/).filter(Boolean);

                if (!value) {
                    message = 'Введите имя и фамилию.';
                } else if (!namePattern.test(value)) {
                    message = 'Используйте только буквы, пробелы, дефисы, апострофы и точки.';
                } else if (words.length < 2) {
                    message = 'Укажите имя и фамилию.';
                } else if (words[0].length < 2 || words[words.length - 1].length < 2) {
                    message = 'Имя и фамилия должны содержать минимум по 2 символа.';
                } else if (isDuplicateName(value)) {
                    message = 'Такая теннисистка уже есть.';
                }
                break;
            }

            case 'country':
                if (!value) {
                    message = 'Укажите страну.';
                }
                break;

            case 'birth_date':
                if (!value) {
                    message = 'Укажите дату рождения.';
                } else if (value > todayISO) {
                    message = 'Дата рождения не может быть в будущем.';
                }
                break;

            case 'title_start':
                if (!value) {
                    message = 'Укажите дату начала титула.';
                } else if (
                    fields.birthDate.value &&
                    value < addYearsISO(fields.birthDate.value, 14)
                ) {
                    message = 'Начало титула должно быть не раньше чем через 14 лет после даты рождения.';
                } else if (value > todayISO) {
                    message = 'Дата начала титула не может быть в будущем.';
                }
                break;

            case 'title_end':
                if (
                    value &&
                    fields.titleStart.value &&
                    value <= fields.titleStart.value
                ) {
                    message = 'Окончание титула должно быть позже начала титула.';
                } else if (value && value > todayISO) {
                    message = 'Дата окончания титула не может быть в будущем.';
                }
                break;

            case 'biography': {
                const wordCount = countWords(value);

                if (!value) {
                    message = 'Добавьте биографию.';
                } else if (/[\u0000-\u0008\u000B\u000C\u000E-\u001F\u007F]/.test(value)) {
                    message = 'Биография содержит недопустимые управляющие символы.';
                } else if (wordCount < 10) {
                    message = 'Биография должна содержать минимум 10 слов.';
                } else if (wordCount > 200) {
                    message = 'Биография должна содержать не более 200 слов.';
                }
                break;
            }

            case 'image':
                if (field.required && field.files.length === 0) {
                    message = 'Выберите изображение.';
                } else if (field.files.length > 0) {
                    const file = field.files[0];
                    const allowedTypes = [
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                        'image/gif',
                    ];

                    if (!allowedTypes.includes(file.type)) {
                        message = 'Выберите изображение JPG, PNG, WEBP или GIF.';
                    } else if (file.size > 2 * 1024 * 1024) {
                        message = 'Размер изображения не должен превышать 2 МБ.';
                    }
                }
                break;
        }

        setError(field, message);

        return !message;
    }

    function validateRelatedDates() {
        if (touched.has(fields.titleStart)) {
            validateField(fields.titleStart);
        }

        if (touched.has(fields.titleEnd)) {
            validateField(fields.titleEnd);
        }
    }

    function updateDateLimits() {
        fields.titleStart.min = fields.birthDate.value
            ? addYearsISO(fields.birthDate.value, 14)
            : '';
        fields.titleEnd.min = fields.titleStart.value
            ? addDaysISO(fields.titleStart.value, 1)
            : '';
    }

    Object.values(fields).forEach(field => {
        if (!field) return;

        if (field.classList.contains('is-invalid')) {
            touched.add(field);
        }

        const handler = () => {
            touched.add(field);

            if (field === fields.name) {
                autoCapitalizeName();
            }

            validateField(field);

            if (field === fields.birthDate || field === fields.titleStart) {
                validateRelatedDates();
                updateDateLimits();
            }
        };

        const events = field.type === 'file' ? ['change'] : ['input', 'change'];

        events.forEach(eventName => field.addEventListener(eventName, handler));

        field.addEventListener('blur', () => {
            touched.add(field);

            if (field === fields.name) {
                autoCapitalizeName();
            }

            validateField(field);
        });
    });

    playerForm.addEventListener('submit', event => {
        let isValid = true;

        autoCapitalizeName();

        Object.values(fields).forEach(field => {
            if (!field) return;

            touched.add(field);

            if (!validateField(field)) {
                isValid = false;
            }
        });

        if (!isValid) {
            event.preventDefault();

            const firstInvalid = playerForm.querySelector('.is-invalid');

            if (firstInvalid) {
                firstInvalid.focus();
            }
        }
    });

    updateDateLimits();
}

// Мгновенная проверка форм авторизации и комментариев.
function setupSimpleValidation(form, rules) {
    if (!form) return;

    const fields = Array.from(form.querySelectorAll('input, textarea'))
        .filter(field => rules[field.name]);

    function setError(field, message) {
        const errorElement = form.querySelector(`[data-error-for="${field.name}"]`);

        field.classList.toggle('is-invalid', Boolean(message));

        if (errorElement) {
            errorElement.textContent = message;
        }
    }

    function validate(field) {
        if (!field) return true;

        const message = rules[field.name](field.value.trim(), form) || '';

        setError(field, message);

        return !message;
    }

    fields.forEach(field => {
        const handler = () => {
            validate(field);

            if (field.name === 'password') {
                validate(form.querySelector('[name="password_confirmation"]'));
            }
        };

        field.addEventListener('input', handler);
        field.addEventListener('change', handler);
        field.addEventListener('blur', handler);
    });

    form.addEventListener('submit', event => {
        let isValid = true;

        fields.forEach(field => {
            if (!validate(field)) {
                isValid = false;
            }
        });

        if (!isValid) {
            event.preventDefault();

            const firstInvalid = form.querySelector('.is-invalid');

            if (firstInvalid) {
                firstInvalid.focus();
            }
        }
    });
}

const requiredText = message => value => (value === '' ? message : '');

const emailText = value => {
    if (value === '') return 'Введите e-mail.';
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) return 'Введите корректный e-mail.';

    return '';
};

const passwordText = (value, form) => {
    if (value === '') return 'Введите пароль.';

    const min = Number(form.dataset.passwordMin || 0);

    if (min && value.length < min) {
        return `Пароль должен содержать минимум ${min} символов.`;
    }

    return '';
};

const confirmationText = (value, form) => {
    if (value === '') return 'Подтвердите пароль.';

    const password = form.querySelector('[name="password"]');

    if (password && value !== password.value.trim()) return 'Пароли не совпадают.';

    return '';
};

setupSimpleValidation(document.getElementById('loginForm'), {
    email: emailText,
    password: requiredText('Введите пароль.'),
});

setupSimpleValidation(document.getElementById('registerForm'), {
    name: value => {
        if (value === '') return 'Введите имя.';
        if (value.length < 2) return 'Имя должно содержать минимум 2 символа.';

        return '';
    },
    username: value => {
        if (value === '') return 'Придумайте имя пользователя.';
        if (!/^[A-Za-z0-9_-]+$/.test(value)) {
            return 'Только латинские буквы, цифры, дефис и подчёркивание.';
        }

        return '';
    },
    email: emailText,
    password: passwordText,
    password_confirmation: confirmationText,
});

setupSimpleValidation(document.getElementById('forgotPasswordForm'), {
    email: emailText,
});

setupSimpleValidation(document.getElementById('resetPasswordForm'), {
    email: emailText,
    password: passwordText,
    password_confirmation: confirmationText,
});

setupSimpleValidation(document.getElementById('confirmPasswordForm'), {
    password: requiredText('Введите пароль.'),
});

setupSimpleValidation(document.getElementById('commentForm'), {
    body: requiredText('Введите текст комментария.'),
});

// Подтверждение удаления теннисистки через Bootstrap Modal.
const deleteModalElement = document.getElementById('deletePlayerModal');

if (deleteModalElement) {
    const deleteModal = new bootstrap.Modal(deleteModalElement);
    const deletePlayerName = document.getElementById('deletePlayerName');
    const confirmDeleteButton = document.getElementById('confirmPlayerDelete');

    let currentDeleteForm = null;

    $(document).on('submit', '.js-delete-form', function (event) {
        event.preventDefault();

        currentDeleteForm = this;
        deletePlayerName.textContent = this.dataset.playerName || '';

        deleteModal.show();
    });

    confirmDeleteButton?.addEventListener('click', () => {
        if (currentDeleteForm) {
            currentDeleteForm.submit();
        }
    });

    deleteModalElement.addEventListener('hidden.bs.modal', () => {
        currentDeleteForm = null;
    });
}
