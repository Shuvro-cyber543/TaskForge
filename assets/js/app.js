document.addEventListener('DOMContentLoaded', function () {
    // Confirm delete
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function (e) {
            if (!confirm(this.dataset.confirm || 'Are you sure?')) {
                e.preventDefault();
            }
        });
    });

    // Auto dismiss alerts
    setTimeout(() => {
        document.querySelectorAll('.alert-dismissible').forEach(a => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(a);
            if (bsAlert) bsAlert.close();
        });
    }, 4000);
});
