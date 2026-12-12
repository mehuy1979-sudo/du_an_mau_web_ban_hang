// Toast popup: tự hiện khi tải trang, tự ẩn sau 10 giây
// (rê chuột vào thì tạm dừng, rời ra đếm ngược tiếp)
// Không phụ thuộc Bootstrap JS: nếu CDN lỗi/bị chặn thì vẫn tự hiện và tự đóng.
document.addEventListener('DOMContentLoaded', function () {
    const LIFETIME = 10000;

    // Đặt toast ngay dưới thanh menu/navbar (navbar sticky ở client, topbar sticky ở admin)
    // để không đè lên và không bị thanh đó che khuất.
    const positionToasts = function () {
        const bar = document.querySelector('nav.navbar') || document.querySelector('.admin-topbar');
        const offset = bar ? bar.getBoundingClientRect().height : 0;
        const top = Math.max(offset + 12, 12);
        document.documentElement.style.setProperty('--toast-top', top + 'px');
    };

    positionToasts();
    window.addEventListener('resize', positionToasts);

    // Mỗi thông báo được render thành một container riêng. Nếu trang có nhiều hơn
    // một thông báo thì các container chồng lên nhau (cùng position: fixed), nên
    // gom hết toast về container đầu tiên để chúng xếp dọc, không đè nhau.
    const containers = document.querySelectorAll('.app-toast-container');
    if (containers.length > 1) {
        const first = containers[0];
        for (let i = 1; i < containers.length; i++) {
            containers[i].querySelectorAll('.app-toast').forEach(function (toast) {
                first.appendChild(toast);
            });
            containers[i].remove();
        }
    }

    const removeToast = function (el) {
        el.remove();
        const container = document.querySelector('.app-toast-container');
        if (container && !container.querySelector('.app-toast')) {
            container.remove();
        }
    };

    document.querySelectorAll('.app-toast').forEach(function (el) {
        const delay = el.getAttribute('data-bs-delay');
        const lifetime = delay ? parseInt(delay, 10) : LIFETIME;
        const bar = el.querySelector('.toast-progress');
        const hasBootstrap = typeof bootstrap !== 'undefined' && bootstrap.Toast;

        let remaining = lifetime;
        let startedAt = Date.now();
        let timer = null;

        // Ẩn toast: dùng Bootstrap nếu có (để chạy hiệu ứng mờ dần), nếu không thì
        // ẩn trực tiếp — trước đây thiếu nhánh này nên toast có thể treo mãi.
        const hide = function () {
            if (hasBootstrap) {
                bootstrap.Toast.getOrCreateInstance(el, { autohide: false }).hide();
            } else {
                el.style.transition = 'opacity .2s ease';
                el.style.opacity = '0';
                setTimeout(function () { removeToast(el); }, 200);
            }
        };

        const start = function () {
            startedAt = Date.now();
            timer = setTimeout(hide, remaining);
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

        if (hasBootstrap) {
            bootstrap.Toast.getOrCreateInstance(el, {
                autohide: false // tự quản lý để hỗ trợ tạm dừng
            }).show();
        }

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

        // Nút đóng hoạt động kể cả khi không có Bootstrap JS.
        const closeBtn = el.querySelector('[data-bs-dismiss="toast"]');
        if (closeBtn) {
            closeBtn.addEventListener('click', function (event) {
                event.preventDefault();
                clearTimeout(timer);
                timer = null;
                hide();
            });
        }

        // Khi toast biến mất (Bootstrap phát sự kiện) thì dọn container.
        el.addEventListener('hidden.bs.toast', function () {
            clearTimeout(timer);
            removeToast(el);
        });
    });
});
