document.addEventListener('DOMContentLoaded', function () {
    const roleSelects = document.querySelectorAll('.admin-table select[name="role"]');
    roleSelects.forEach(select => {
        select.addEventListener('change', function () {
            if (confirm('Change this user\'s role?')) {
                this.form.submit();
            } else {
                this.value = this.options[this.selectedIndex].defaultSelected
                    ? this.options[this.selectedIndex].value
                    : this.dataset.originalValue;
            }
        });
        select.dataset.originalValue = select.value;
    });

    const actionForms = document.querySelectorAll('.admin-table form');
    actionForms.forEach(form => {
        form.addEventListener('submit', function (e) {
            const btn = this.querySelector('button[type="submit"]');
            if (btn && btn.textContent.includes('Deactivate')) {
                if (!confirm('Deactivate this user?')) {
                    e.preventDefault();
                }
            }
        });
    });
});
