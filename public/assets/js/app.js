document.addEventListener('DOMContentLoaded', () => {
    // 1. Dark Mode Persistence
    const themeToggle = document.getElementById('theme-toggle');
    const savedTheme = localStorage.getItem('wm_theme');
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-mode');
    }
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            const isDark = document.body.classList.contains('dark-mode');
            localStorage.setItem('wm_theme', isDark ? 'dark' : 'light');
        });
    }

    // 2. Mobile Navigation Drawer
    const menuBtn = document.getElementById('mobile-menu-btn');
    const navLinks = document.getElementById('nav-links');
    if (menuBtn && navLinks) {
        menuBtn.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });
    }

    // 3. Toast Helper
    const toast = document.getElementById('wm-toast');
    let toastTimer = null;
    function showToast(message) {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 3000);
    }

    // 4. AJAX Add to Cart
    document.querySelectorAll('.js-add-cart-form').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                });
                const data = await res.json();
                if (data.ok) {
                    const badge = document.getElementById('cart-count-badge');
                    if (badge) badge.textContent = data.cartCount;
                    showToast(data.message || 'تمت الإضافة إلى السلة');
                } else {
                    showToast(data.message || 'تعذرت الإضافة');
                }
            } catch {
                form.submit();
            }
        });
    });

    // 5. AJAX Compare Toggle
    document.querySelectorAll('.js-compare-form').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                });
                const data = await res.json();
                const badge = document.getElementById('compare-count-badge');
                if (badge && typeof data.count !== 'undefined') {
                    badge.textContent = data.count;
                }
                showToast(data.message || 'تم تحديث المقارنة');
            } catch {
                form.submit();
            }
        });
    });
});
