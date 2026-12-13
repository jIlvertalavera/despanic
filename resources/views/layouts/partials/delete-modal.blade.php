<div id="dp-delete-modal"
     class="fixed inset-0 z-[100] hidden items-center justify-center p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="dp-delete-modal-title">

    {{-- Fondo oscuro difuminado --}}
    <div id="dp-delete-backdrop"
         class="fixed inset-0 bg-slate-950/50 backdrop-blur-[2px] opacity-0 transition-opacity duration-200"></div>

    {{-- Tarjeta centrada del modal --}}
    <div id="dp-delete-panel"
         class="relative w-full max-w-md rounded-2xl bg-white border border-slate-200/90 shadow-2xl px-7 py-8 text-center transform scale-95 opacity-0 transition-all duration-200">

        {{-- Ícono superior centrado --}}
        <div class="w-14 h-14 mx-auto rounded-2xl bg-red-50 border border-red-200/90 text-red-600 flex items-center justify-center">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </div>

        {{-- Título y descripción --}}
        <h3 id="dp-delete-modal-title" class="text-xl font-extrabold tracking-tight text-slate-900 mt-5">
            ¿Estás seguro de eliminar?
        </h3>

        <p id="dp-delete-modal-desc" class="text-sm text-slate-500 mt-2.5 leading-relaxed max-w-xs mx-auto">
            Esta acción no se puede deshacer. Se eliminará el registro permanentemente del sistema.
        </p>

        {{-- Etiqueta discreta del registro (solo si existe) --}}
        <div id="dp-delete-target-box" class="hidden mt-4">
            <span id="dp-delete-target-label"
                  class="inline-block max-w-full truncate px-3 py-1 rounded-lg bg-slate-100 border border-slate-200/80 dp-mono text-xs font-semibold text-slate-700"></span>
        </div>

        {{-- Botones centrados --}}
        <div class="mt-7 flex items-center justify-center gap-3">
            <button type="button"
                    id="dp-delete-cancel-btn"
                    data-dp-delete-close
                    class="min-w-[126px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-slate-900 hover:bg-slate-800 transition disabled:opacity-60 disabled:cursor-not-allowed">
                Cancelar
            </button>

            <button type="button"
                    id="dp-delete-confirm-btn"
                    class="min-w-[138px] inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-red-600 hover:bg-red-700 shadow-xs transition disabled:opacity-60 disabled:cursor-not-allowed">
                <svg id="dp-delete-spinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                <span id="dp-delete-confirm-text">Sí, eliminar</span>
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal       = document.getElementById('dp-delete-modal');
        const backdrop    = document.getElementById('dp-delete-backdrop');
        const panel       = document.getElementById('dp-delete-panel');
        const titleEl     = document.getElementById('dp-delete-modal-title');
        const descEl      = document.getElementById('dp-delete-modal-desc');
        const targetBox   = document.getElementById('dp-delete-target-box');
        const targetLabel = document.getElementById('dp-delete-target-label');
        const confirmBtn  = document.getElementById('dp-delete-confirm-btn');
        const cancelBtn   = document.getElementById('dp-delete-cancel-btn');
        const spinner     = document.getElementById('dp-delete-spinner');
        const confirmText = document.getElementById('dp-delete-confirm-text');

        if (!modal) return;

        let activeForm = null;
        let isSubmitting = false;

        const openModal = (form) => {
            activeForm = form;
            isSubmitting = false;

            const customTitle = form.dataset.confirmTitle || '¿Estás seguro de eliminar?';
            const customText  = form.dataset.confirmText  || 'Esta acción no se puede deshacer. Se eliminará el registro permanentemente del sistema.';
            const itemLabel   = form.dataset.itemLabel || form.dataset.pilonNumber || '';

            titleEl.textContent = customTitle;
            descEl.textContent  = customText;

            if (itemLabel) {
                targetLabel.textContent = itemLabel;
                targetBox.classList.remove('hidden');
            } else {
                targetBox.classList.add('hidden');
            }

            confirmBtn.disabled = false;
            cancelBtn.disabled  = false;
            spinner.classList.add('hidden');
            confirmText.textContent = 'Sí, eliminar';

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            requestAnimationFrame(() => {
                backdrop.classList.remove('opacity-0');
                panel.classList.remove('scale-95', 'opacity-0');
                panel.classList.add('scale-100', 'opacity-100');
            });
        };

        const closeModal = () => {
            if (isSubmitting) return;
            backdrop.classList.add('opacity-0');
            panel.classList.remove('scale-100', 'opacity-100');
            panel.classList.add('scale-95', 'opacity-0');

            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                activeForm = null;
            }, 180);
        };

        document.addEventListener('submit', (e) => {
            const form = e.target;
            const isDeleteForm = form
                && (form.classList.contains('dp-delete-form')
                    || form.classList.contains('form-eliminar')
                    || !!form.querySelector('input[name="_method"][value="DELETE"]'));

            if (!isDeleteForm) return;
            if (form.dataset.dpConfirmed === 'true') return;

            e.preventDefault();
            e.stopImmediatePropagation();
            openModal(form);
        }, true);

        confirmBtn.addEventListener('click', () => {
            if (!activeForm || isSubmitting) return;
            isSubmitting = true;
            confirmBtn.disabled = true;
            cancelBtn.disabled  = true;
            spinner.classList.remove('hidden');
            confirmText.textContent = 'Eliminando...';

            activeForm.dataset.dpConfirmed = 'true';
            activeForm.submit();
        });

        modal.querySelectorAll('[data-dp-delete-close]').forEach((btn) => {
            btn.addEventListener('click', closeModal);
        });

        backdrop.addEventListener('click', closeModal);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    });
</script>
