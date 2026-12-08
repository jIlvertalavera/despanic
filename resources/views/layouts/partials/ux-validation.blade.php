<style>
    .dp-input-invalid {
        border-color: #DC2626 !important;
        background-color: #FEF2F2 !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important;
    }

    .dp-input-valid {
        border-color: #284B39 !important;
        box-shadow: 0 0 0 3px rgba(40, 75, 57, 0.10) !important;
    }

    .dp-inline-error {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        margin-top: 0.375rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: #B91C1C;
        animation: dpFadeIn 0.18s ease-out;
    }

    .dp-char-counter {
        margin-top: 0.25rem;
        text-align: right;
        font-size: 0.7rem;
        font-weight: 600;
        color: #6B5B28;
    }

    .dp-char-counter.is-limit {
        color: #B91C1C;
    }

    @keyframes dpFadeIn {
        from { opacity: 0; transform: translateY(-2px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes dpShake {
        0%, 100% { transform: translateX(0); }
        25%      { transform: translateX(-4px); }
        75%      { transform: translateX(4px); }
    }

    .dp-shake {
        animation: dpShake 0.25s ease-in-out;
    }

    .dp-spinner {
        display: inline-block;
        width: 14px;
        height: 14px;
        border: 2px solid rgba(252, 248, 236, 0.35);
        border-top-color: #FCF8EC;
        border-radius: 50%;
        animation: dpSpin 0.65s linear infinite;
        vertical-align: middle;
        margin-right: 6px;
    }

    @keyframes dpSpin {
        to { transform: rotate(360deg); }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const ERROR_ICON = `
        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>`;

    const escapeCss = (str) => {
        if (window.CSS && typeof window.CSS.escape === 'function') {
            return window.CSS.escape(str);
        }
        return String(str).replace(/([ #;?%&,.+*~':"!^$[\]()=>|/@])/g, '\\$1');
    };

    const getLabel = (el) => {
        if (el.dataset.label) return el.dataset.label;
        if (el.id) {
            const label = document.querySelector(`label[for="${escapeCss(el.id)}"]`);
            if (label) return label.textContent.replace('*', '').trim();
        }
        const wrapperLabel = el.closest('div')?.querySelector('label');
        if (wrapperLabel) return wrapperLabel.textContent.replace('*', '').trim();
        return el.name || 'este campo';
    };

    const getTodayISO = () => {
        const now = new Date();
        const offset = now.getTimezoneOffset() * 60000;
        return new Date(now - offset).toISOString().split('T')[0];
    };

    const clearFieldError = (el) => {
        el.classList.remove('dp-input-invalid', 'dp-shake');
        el.removeAttribute('aria-invalid');

        const parent = el.parentElement;
        if (!parent) return;

        parent.querySelectorAll('.dp-inline-error').forEach((n) => n.remove());
        if (el.name) {
            parent.querySelectorAll(`[data-server-error-for="${escapeCss(el.name)}"]`).forEach((n) => n.remove());
        }
    };

    const showFieldError = (el, message) => {
        clearFieldError(el);
        el.classList.remove('dp-input-valid');
        el.classList.add('dp-input-invalid');
        el.setAttribute('aria-invalid', 'true');

        const p = document.createElement('p');
        p.className = 'dp-inline-error';
        p.setAttribute('role', 'alert');
        p.innerHTML = `${ERROR_ICON}<span></span>`;
        p.querySelector('span').textContent = message;

        el.insertAdjacentElement('afterend', p);
    };

    const validateField = (el, markValid = true) => {
        if (el.disabled || el.readOnly || ['hidden', 'submit', 'button', 'reset'].includes(el.type)) {
            return true;
        }

        const label = getLabel(el);
        const isCheckbox = el.type === 'checkbox';
        const val = isCheckbox ? (el.checked ? '1' : '') : (el.value ?? '').trim();
        let error = '';

        if (el.hasAttribute('required')) {
            if (isCheckbox && !el.checked) {
                error = `Debes marcar ${label} para continuar.`;
            } else if (!isCheckbox && val === '') {
                error = el.tagName === 'SELECT'
                    ? `Debes seleccionar una opción en ${label}.`
                    : `El campo ${label} es obligatorio.`;
            }
        }

        if (!error && !isCheckbox && val !== '') {
            if (el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                error = `Ingresa un correo electrónico válido en ${label}.`;
            } else if (el.type === 'number') {
                const num = Number(val);
                if (Number.isNaN(num)) {
                    error = `${label} debe ser un valor numérico válido.`;
                } else if (el.min !== '' && num < Number(el.min)) {
                    error = `${label} debe ser mayor o igual a ${el.min}.`;
                } else if (el.max !== '' && num > Number(el.max)) {
                    error = `${label} no puede superar ${el.max}.`;
                }
            } else if (el.minLength > 0 && val.length < el.minLength) {
                error = `${label} debe tener al menos ${el.minLength} caracteres.`;
            } else if (el.maxLength > 0 && val.length > el.maxLength) {
                error = `${label} no puede exceder ${el.maxLength} caracteres.`;
            } else if (el.pattern && !(new RegExp(`^(?:${el.pattern})$`).test(val))) {
                error = el.dataset.patternMsg || `El formato de ${label} no es válido.`;
            }

            if (!error && el.type === 'date') {
                const today = getTodayISO();
                if (el.hasAttribute('data-max-today') && val > today) {
                    error = `${label} no puede ser una fecha futura.`;
                }
                if (!error && el.hasAttribute('data-min-today') && val < today) {
                    error = `${label} no puede ser una fecha anterior a hoy.`;
                }
            }

            if (!error && el.dataset.lteField) {
                const form = el.closest('form');
                const other = form?.querySelector(`[name="${escapeCss(el.dataset.lteField)}"]`);
                if (other && other.value !== '' && !Number.isNaN(Number(val)) && !Number.isNaN(Number(other.value))) {
                    if (Number(val) > Number(other.value)) {
                        error = el.dataset.lteMsg || `${label} no puede ser mayor que ${getLabel(other)}.`;
                    }
                }
            }

            if (!error && el.dataset.gteField) {
                const form = el.closest('form');
                const other = form?.querySelector(`[name="${escapeCss(el.dataset.gteField)}"]`);
                if (other && other.value !== '' && !Number.isNaN(Number(val)) && !Number.isNaN(Number(other.value))) {
                    if (Number(val) < Number(other.value)) {
                        error = el.dataset.gteMsg || `${label} no puede ser menor que ${getLabel(other)}.`;
                    }
                }
            }

            if (!error && el.dataset.afterField) {
                const form = el.closest('form');
                const other = form?.querySelector(`[name="${escapeCss(el.dataset.afterField)}"]`);
                if (other && other.value !== '' && val < other.value) {
                    error = el.dataset.afterMsg || `${label} no puede ser anterior a ${getLabel(other)}.`;
                }
            }
        }

        if (error) {
            showFieldError(el, error);
            return false;
        }

        clearFieldError(el);
        if (markValid && !isCheckbox && val !== '') {
            el.classList.add('dp-input-valid');
        } else {
            el.classList.remove('dp-input-valid');
        }
        return true;
    };

    const focusField = (fieldNameOrEl) => {
        const el = typeof fieldNameOrEl === 'string'
            ? document.querySelector(`[name="${escapeCss(fieldNameOrEl)}"]`)
            : fieldNameOrEl;

        if (!el) return;
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        setTimeout(() => {
            el.focus({ preventScroll: true });
            el.classList.add('dp-shake');
            setTimeout(() => el.classList.remove('dp-shake'), 300);
        }, 180);
    };

    window.DespanicUX = { focusField, validateField, clearFieldError, showFieldError };

    window.addEventListener('pageshow', () => {
        document.querySelectorAll('button[data-original-html]').forEach((btn) => {
            btn.disabled = false;
            btn.classList.remove('opacity-75', 'cursor-not-allowed');
            btn.innerHTML = btn.dataset.originalHtml;
        });
    });

    document.querySelectorAll('form').forEach((form) => {
        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        const isDelete = form.classList.contains('form-eliminar')
            || Boolean(form.querySelector('input[name="_method"][value="DELETE"]'));
        const isLogout = (form.getAttribute('action') || '').includes('logout');

        if (isDelete) {
            form.addEventListener('submit', (e) => {
                if (form.dataset.confirmed === 'true' || typeof Swal === 'undefined') {
                    return;
                }
                e.preventDefault();
                Swal.fire({
                    title: form.dataset.confirmTitle || '¿Eliminar este registro?',
                    text: form.dataset.confirmText || 'Esta acción no se puede deshacer y afectará el historial de trazabilidad.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#991B1B',
                    cancelButtonColor: '#284B39',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    background: '#FCF8EC',
                    color: '#181A18',
                    iconColor: '#C59B27',
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.dataset.confirmed = 'true';
                        form.submit();
                    }
                });
            });
            return;
        }

        if (method === 'GET' || isLogout || form.hasAttribute('data-no-ux')) {
            return;
        }

        form.setAttribute('novalidate', 'novalidate');
        const fields = form.querySelectorAll('input, select, textarea');

        fields.forEach((field) => {
            if (field.type === 'number' && field.min !== '' && Number(field.min) >= 0) {
                field.addEventListener('keydown', (e) => {
                    if (['-', 'e', 'E', '+'].includes(e.key)) {
                        e.preventDefault();
                    }
                });
            }

            if (field.maxLength > 0 && field.hasAttribute('data-counter')) {
                const counter = document.createElement('div');
                counter.className = 'dp-char-counter';
                const updateCounter = () => {
                    const len = field.value.length;
                    counter.textContent = `${len} / ${field.maxLength}`;
                    counter.classList.toggle('is-limit', len >= field.maxLength);
                };
                field.insertAdjacentElement('afterend', counter);
                field.addEventListener('input', updateCounter);
                updateCounter();
            }

            field.addEventListener('blur', () => validateField(field, true));

            const liveEvent = (field.tagName === 'SELECT' || field.type === 'date' || field.type === 'checkbox')
                ? 'change'
                : 'input';

            field.addEventListener(liveEvent, () => {
                if (
                    field.classList.contains('dp-input-invalid') ||
                    field.dataset.lteField ||
                    field.dataset.gteField ||
                    field.dataset.afterField
                ) {
                    validateField(field, true);
                }

                if (field.name) {
                    const sel = `[data-lte-field="${escapeCss(field.name)}"], [data-gte-field="${escapeCss(field.name)}"], [data-after-field="${escapeCss(field.name)}"]`;
                    form.querySelectorAll(sel).forEach((dep) => {
                        if (dep.value !== '') validateField(dep, true);
                    });
                }
            });
        });

        form.addEventListener('submit', (e) => {
            let firstInvalid = null;
            let invalidCount = 0;

            fields.forEach((field) => {
                const ok = validateField(field, true);
                if (!ok) {
                    invalidCount++;
                    if (!firstInvalid) firstInvalid = field;
                }
            });

            if (firstInvalid) {
                e.preventDefault();
                focusField(firstInvalid);

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'warning',
                        title: invalidCount === 1
                            ? 'Completa correctamente el campo marcado.'
                            : `Revisa los ${invalidCount} campos marcados en rojo.`,
                        showConfirmButton: false,
                        timer: 3500,
                        timerProgressBar: true,
                        background: '#FCF8EC',
                        color: '#284B39',
                        iconColor: '#C59B27',
                    });
                }
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]:not([disabled])');
            if (submitBtn) {
                submitBtn.dataset.originalHtml = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
                const loadingText = submitBtn.dataset.loadingText || 'Guardando...';
                submitBtn.innerHTML = `<span class="dp-spinner"></span>${loadingText}`;
            }
        });
    });

    const serverErrorNodes = document.querySelectorAll('[data-server-error-for]');
    if (serverErrorNodes.length > 0) {
        let firstServerInput = null;
        serverErrorNodes.forEach((node) => {
            const name = node.getAttribute('data-server-error-for');
            const input = document.querySelector(`[name="${escapeCss(name)}"]`);
            if (input) {
                input.classList.add('dp-input-invalid');
                input.setAttribute('aria-invalid', 'true');
                if (!firstServerInput) firstServerInput = input;
            }
        });
        if (firstServerInput) {
            focusField(firstServerInput);
        }
    }

    if (typeof Swal !== 'undefined') {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            background: '#FCF8EC',
            color: '#284B39',
        });

        @if (session('success'))
            Toast.fire({
                icon: 'success',
                iconColor: '#284B39',
                title: @json(session('success')),
            });
        @endif

        @if (session('warning'))
            Toast.fire({
                icon: 'warning',
                iconColor: '#C59B27',
                title: @json(session('warning')),
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'No se pudo completar la acción',
                text: @json(session('error')),
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#284B39',
                background: '#FCF8EC',
                color: '#181A18',
            });
        @endif

        @if ($errors->any())
            Toast.fire({
                icon: 'warning',
                iconColor: '#C59B27',
                title: 'Hay {{ $errors->count() }} {{ $errors->count() === 1 ? "campo" : "campos" }} por corregir.',
            });
        @endif
    }
});
</script>
