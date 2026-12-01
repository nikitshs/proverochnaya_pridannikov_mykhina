

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const selectElements = document.querySelectorAll('.status-form select[name="status_id"]');
for (let elem of selectElements) {
    elem.addEventListener('change', function () {
        this.form.submit();
    });
}
