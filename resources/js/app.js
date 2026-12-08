function initLiveSearchForms() {
    document.querySelectorAll('input[data-live-search-form]').forEach((input) => {
        let timer;

        input.addEventListener('input', () => {
            const value = input.value.trim();
            if (value.length === 1) {
                return;
            }

            clearTimeout(timer);
            timer = setTimeout(() => {
                const form = document.getElementById(input.dataset.liveSearchForm);
                if (form) {
                    form.requestSubmit();
                }
            }, 400);
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initLiveSearchForms();

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', function (e) {
            if (!confirm(this.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });
});
