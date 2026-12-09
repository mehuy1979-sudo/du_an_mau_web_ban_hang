// Toast popup: tự hiện khi tải trang, tự ẩn sau 10 giây
// (rê chuột vào thì tạm dừng, rời ra đếm ngược tiếp)
document.addEventListener('DOMContentLoaded', function () {
    const LIFETIME = 10000;

    // Đặt toast ngay dưới thanh menu để không đè lên navbar
    const positionToasts = function () {
        const navbar = document.querySelector('nav.navbar');
        const offset = navbar ? navbar.getBoundingClientRect().bottom : 0;
        // Khi cuộn trang, navbar có thể ra khỏi màn hình -> không để toast âm
        const top = Math.max(offset + 12, 12);
        document.documentElement.style.setProperty('--toast-top', top + 'px');
    };

    positionToasts();
    window.addEventListener('resize', positionToasts);
    window.addEventListener('scroll', positionToasts);

    document.querySelectorAll('.app-toast').forEach(function (el) {
        const text = el.getAttribute('data-bs-delay');
        const lifetime = text ? parseInt(text, 10) : LIFETIME;

        const toast = bootstrap.Toast.getOrCreateInstance(el, {
            autohide: false // tự quản lý để hỗ trợ tạm dừng
        });
        toast.show();

        const bar = el.querySelector('.toast-progress');
        let remaining = lifetime;
        let startedAt = Date.now();
        let timer = null;

        const start = function () {
            startedAt = Date.now();
            timer = setTimeout(function () {
                toast.hide();
            }, remaining);
        };

        const pause = function () {
            clearTimeout(timer);
            timer = null;
            remaining -= Date.now() - startedAt;
            if (remaining < 0) {
                remaining = 0;
            }
        };

        const resume = function () {
            if (timer === null) {
                start();
            }
        };

        start();

        el.addEventListener('mouseenter', function () {
            pause();
            if (bar) {
                bar.style.animationPlayState = 'paused';
            }
        });

        el.addEventListener('mouseleave', function () {
            resume();
            if (bar) {
                bar.style.animationPlayState = 'running';
            }
        });

        // Khi toast biến mất thì dọn container để không chặn tương tác trang
        el.addEventListener('hidden.bs.toast', function () {
            clearTimeout(timer);
            const container = el.closest('.toast-container');
            if (!container) {
                return;
            }
            el.remove();
            if (!container.querySelector('.app-toast')) {
                container.remove();
            }
        });
    });
});
