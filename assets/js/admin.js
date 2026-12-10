// Admin: mở/đóng sidebar trên màn hình nhỏ
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.querySelector('.admin-sidebar');
    const toggle = document.querySelector('[data-admin-toggle]');
    if (!sidebar || !toggle) return;

    let scrim = null;

    const close = function () {
        sidebar.classList.remove('is-open');
        if (scrim) {
            scrim.remove();
            scrim = null;
        }
    };

    const open = function () {
        sidebar.classList.add('is-open');
        scrim = document.createElement('div');
        scrim.className = 'admin-scrim';
        scrim.addEventListener('click', close);
        document.body.appendChild(scrim);
    };

    toggle.addEventListener('click', function () {
        if (sidebar.classList.contains('is-open')) {
            close();
        } else {
            open();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') close();
    });
});
