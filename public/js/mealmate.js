/* MealMate — interaksi kecil di sisi browser */
(function () {
    'use strict';

    const rupiah = (n) => 'Rp' + Math.round(n || 0).toLocaleString('id-ID');

    document.addEventListener('DOMContentLoaded', () => {
        // Toast notifikasi flash message
        document.querySelectorAll('.toast').forEach((el) => bootstrap.Toast.getOrCreateInstance(el, { delay: 4500 }).show());

        // Bootstrap tooltip
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));

        // Topbar diberi garis saat halaman di-scroll
        const topbar = document.querySelector('.app-topbar');
        if (topbar) {
            const onScroll = () => topbar.classList.toggle('scrolled', window.scrollY > 4);
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        }

        initConfirm();
        initIngredients();
        initImagePreview();
        initPlannerModal();
        initAutoSubmit();
    });

    /** Form dengan data-confirm akan meminta konfirmasi lewat modal. */
    function initConfirm() {
        const modalEl = document.getElementById('confirmModal');
        if (!modalEl) return;
        const modal = new bootstrap.Modal(modalEl);
        let pendingForm = null;

        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (!form.matches('form[data-confirm]') || form.dataset.confirmed) return;
            e.preventDefault();
            pendingForm = form;
            modalEl.querySelector('[data-confirm-text]').textContent = form.dataset.confirm;
            modal.show();
        });

        modalEl.querySelector('[data-confirm-yes]').addEventListener('click', () => {
            if (!pendingForm) return;
            pendingForm.dataset.confirmed = '1';
            modal.hide();
            pendingForm.requestSubmit ? pendingForm.requestSubmit() : pendingForm.submit();
        });
    }

    /** Tambah / hapus baris bahan pada form resep + hitung total biaya. */
    function initIngredients() {
        const list = document.getElementById('ingredientList');
        const template = document.getElementById('ingredientTemplate');
        if (!list || !template) return;

        let index = list.querySelectorAll('.ingredient-row').length;
        const totalEl = document.getElementById('ingredientTotal');
        const servingsEl = document.querySelector('[name="servings"]');
        const perServingEl = document.getElementById('perServing');

        const recalc = () => {
            let total = 0;
            list.querySelectorAll('[data-price]').forEach((input) => (total += parseInt(input.value || 0, 10)));
            if (totalEl) totalEl.textContent = rupiah(total);
            if (perServingEl) perServingEl.textContent = rupiah(total / Math.max(parseInt(servingsEl?.value || 1, 10), 1));
            list.querySelectorAll('[data-remove-row]').forEach((btn) => (btn.disabled = list.children.length <= 1));
        };

        const addRow = (focus = true) => {
            const html = template.innerHTML.replaceAll('__INDEX__', index++);
            list.insertAdjacentHTML('beforeend', html);
            if (focus) list.lastElementChild.querySelector('input')?.focus();
            recalc();
        };

        document.getElementById('addIngredient')?.addEventListener('click', () => addRow());
        list.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-remove-row]');
            if (!btn) return;
            btn.closest('.ingredient-row').remove();
            recalc();
        });
        list.addEventListener('input', recalc);
        servingsEl?.addEventListener('input', recalc);

        if (!list.children.length) addRow(false);
        recalc();
    }

    /** Preview foto sebelum diunggah. */
    function initImagePreview() {
        const input = document.getElementById('imageInput');
        const preview = document.getElementById('imagePreview');
        if (!input || !preview) return;

        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) return;
            const url = URL.createObjectURL(file);
            preview.innerHTML = `<img src="${url}" alt="Preview">`;
            const remove = document.getElementById('removeImage');
            if (remove) remove.checked = false;
        });
    }

    /** Tombol "+ Tambah" di slot meal planner mengisi otomatis tanggal & waktu makan. */
    function initPlannerModal() {
        const modalEl = document.getElementById('addPlanModal');
        if (!modalEl) return;

        modalEl.addEventListener('show.bs.modal', (e) => {
            const trigger = e.relatedTarget;
            if (!trigger) return;
            if (trigger.dataset.date) modalEl.querySelector('[name="plan_date"]').value = trigger.dataset.date;
            if (trigger.dataset.mealType) modalEl.querySelector('[name="meal_type"]').value = trigger.dataset.mealType;
        });

        const recipeSelect = modalEl.querySelector('[name="recipe_id"]');
        const servings = modalEl.querySelector('[name="servings"]');
        const estimate = modalEl.querySelector('[data-estimate]');

        const update = () => {
            const opt = recipeSelect.selectedOptions[0];
            if (!opt || !opt.dataset.cost) {
                estimate.textContent = '-';
                return;
            }
            const cost = parseInt(opt.dataset.cost, 10) * (parseInt(servings.value || 1, 10) / Math.max(parseInt(opt.dataset.servings, 10), 1));
            estimate.textContent = rupiah(cost);
        };

        recipeSelect.addEventListener('change', () => {
            const opt = recipeSelect.selectedOptions[0];
            if (opt?.dataset.servings) servings.value = opt.dataset.servings;
            update();
        });
        servings.addEventListener('input', update);
        update();

        if (modalEl.dataset.open === '1') new bootstrap.Modal(modalEl).show();
    }

    /** Select filter yang langsung submit ketika diganti. */
    function initAutoSubmit() {
        document.querySelectorAll('[data-autosubmit]').forEach((el) => el.addEventListener('change', () => el.form.submit()));
    }
})();
