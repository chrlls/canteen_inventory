<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Canteen Inventory — Manage products, suppliers and stock.">
    <title>@yield('title', 'Canteen Inventory')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Apply saved theme before first paint to avoid flash --}}
    <script>
        (function () {
            try {
                if (localStorage.getItem('theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>
</head>
<body>

{{-- ===== NAVBAR ===== --}}
<header class="navbar">
    <div class="navbar-inner">

        {{-- Brand --}}
        <a href="{{ route('products.index') }}" class="brand">
            <div class="brand-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
            </div>
            <div>
                <div class="brand-name">Canteen Inventory</div>
                <div class="brand-sub">Products · Suppliers · Stock</div>
            </div>
        </a>

        {{-- Nav --}}
        <nav class="nav-links">
            <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 109.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1114.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
                Products
            </a>
            <a href="{{ route('suppliers.index') }}" class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677" />
                </svg>
                Suppliers
            </a>
            <a href="{{ route('stock_entries.create') }}" class="nav-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Stock Entry
            </a>

            {{-- Theme toggle: sun (light) ↔ crescent moon (dark) --}}
            <button
                id="theme-toggle"
                class="theme-toggle"
                type="button"
                title="Toggle theme"
                aria-label="Toggle theme"
            >
                <span class="theme-toggle-sr">Toggle theme</span>

                {{-- Sun icon (visible in light mode) — user's expand SVG --}}
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true"
                    fill="currentColor"
                    class="tt-icon tt-sun"
                    viewBox="0 0 32 32"
                >
                    <clipPath id="theme-toggle__expand__cutout">
                        <path d="M0-11h25a1 1 0 0017 13v30H0Z" />
                    </clipPath>
                    <g clip-path="url(#theme-toggle__expand__cutout)">
                        <circle cx="16" cy="16" r="8.4" />
                        <path d="M18.3 3.2c0 1.3-1 2.3-2.3 2.3s-2.3-1-2.3-2.3S14.7.9 16 .9s2.3 1 2.3 2.3zm-4.6 25.6c0-1.3 1-2.3 2.3-2.3s2.3 1 2.3 2.3-1 2.3-2.3 2.3-2.3-1-2.3-2.3zm15.1-10.5c-1.3 0-2.3-1-2.3-2.3s1-2.3 2.3-2.3 2.3 1 2.3 2.3-1 2.3-2.3 2.3zM3.2 13.7c1.3 0 2.3 1 2.3 2.3s-1 2.3-2.3 2.3S.9 17.3.9 16s1-2.3 2.3-2.3zm5.8-7C9 7.9 7.9 9 6.7 9S4.4 8 4.4 6.7s1-2.3 2.3-2.3S9 5.4 9 6.7zm16.3 21c-1.3 0-2.3-1-2.3-2.3s1-2.3 2.3-2.3 2.3 1 2.3 2.3-1 2.3-2.3 2.3zm2.4-21c0 1.3-1 2.3-2.3 2.3S23 7.9 23 6.7s1-2.3 2.3-2.3 2.4 1 2.4 2.3zM6.7 23C8 23 9 24 9 25.3s-1 2.3-2.3 2.3-2.3-1-2.3-2.3 1-2.3 2.3-2.3z" />
                    </g>
                </svg>

                {{-- Crescent moon (visible in dark mode) --}}
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true"
                    fill="currentColor"
                    class="tt-icon tt-moon"
                    viewBox="0 0 20 20"
                >
                    <path fill-rule="evenodd" d="M7.455 2.004a.75.75 0 01.26.77 7 7 0 009.958 7.967.75.75 0 011.067.853A8.5 8.5 0 116.647 1.921a.75.75 0 01.808.083z" clip-rule="evenodd" />
                </svg>
            </button>
        </nav>

    </div>
</header>

{{-- ===== MAIN ===== --}}
<main class="page-main">

    {{-- Flash data for toast system --}}
    <script>
        window.__flash = {
            success: @json(session('success')),
            errors: @json($errors->all())
        };
    </script>

    @yield('content')
</main>

{{-- ===== FOOTER ===== --}}
<footer class="app-footer">
    &copy; {{ date('Y') }} Canteen Inventory &mdash; Built with Laravel
</footer>

{{-- ===== TOAST CONTAINER ===== --}}
<div class="toast-container" id="toast-container" role="region" aria-live="polite" aria-label="Notifications"></div>

{{-- ===== THEME TOGGLE SCRIPT ===== --}}
<script>
    (function () {
        var btn  = document.getElementById('theme-toggle');
        var html = document.documentElement;

        // Sync button toggled state with current html class on load
        if (html.classList.contains('dark')) {
            btn.classList.add('theme-toggle--toggled');
        }

        btn.addEventListener('click', function () {
            var isDark = html.classList.toggle('dark');
            btn.classList.toggle('theme-toggle--toggled', isDark);
            try {
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
            } catch (e) {}
        });
    })();
</script>

{{-- ===== TOAST SCRIPT ===== --}}
<script>
(function () {
    var DURATION = 4500; // ms before auto-dismiss

    var successIconSVG = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
    var errorIconSVG   = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>';
    var closeIconSVG   = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>';

    function showToast(message, type) {
        var container = document.getElementById('toast-container');
        if (!container) return;

        var toast = document.createElement('div');
        toast.className = 'toast toast-' + type;
        toast.setAttribute('role', 'alert');

        /* Icon */
        var icon = document.createElement('div');
        icon.className = 'toast-icon';
        icon.innerHTML = type === 'success' ? successIconSVG : errorIconSVG;

        /* Body */
        var body = document.createElement('div');
        body.className = 'toast-body';
        body.textContent = message;

        /* Close button */
        var close = document.createElement('button');
        close.className = 'toast-close';
        close.setAttribute('aria-label', 'Dismiss');
        close.innerHTML = closeIconSVG;
        close.addEventListener('click', function () { dismiss(toast); });

        /* Progress bar */
        var progress = document.createElement('div');
        progress.className = 'toast-progress';
        progress.style.animationDuration = DURATION + 'ms';

        toast.appendChild(icon);
        toast.appendChild(body);
        toast.appendChild(close);
        toast.appendChild(progress);
        container.appendChild(toast);

        /* Auto-dismiss */
        var timer = setTimeout(function () { dismiss(toast); }, DURATION);

        /* Pause progress on hover */
        toast.addEventListener('mouseenter', function () {
            clearTimeout(timer);
            progress.style.animationPlayState = 'paused';
        });
        toast.addEventListener('mouseleave', function () {
            var remaining = parseFloat(getComputedStyle(progress).width) /
                            parseFloat(getComputedStyle(toast).width) * DURATION;
            progress.style.animationPlayState = 'running';
            timer = setTimeout(function () { dismiss(toast); }, remaining);
        });
    }

    function dismiss(toast) {
        toast.classList.add('toast-leaving');
        toast.addEventListener('animationend', function () {
            if (toast.parentNode) toast.parentNode.removeChild(toast);
        }, { once: true });
    }

    /* Fire toasts from Laravel flash data */
    document.addEventListener('DOMContentLoaded', function () {
        var flash = window.__flash || {};
        if (flash.success) {
            showToast(flash.success, 'success');
        }
        if (flash.errors && flash.errors.length) {
            flash.errors.forEach(function (msg) {
                showToast(msg, 'error');
            });
        }
    });

    /* Expose globally so Blade views can trigger toasts too */
    window.showToast = showToast;
})();
</script>

{{-- ===== CUSTOM SELECT SCRIPT ===== --}}
<script>
(function () {
    function buildArrowSVG() {
        var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('class', 'cs-arrow');
        svg.setAttribute('viewBox', '0 0 20 20');
        svg.setAttribute('fill', 'none');
        var path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('stroke', 'currentColor');
        path.setAttribute('stroke-linecap', 'round');
        path.setAttribute('stroke-linejoin', 'round');
        path.setAttribute('stroke-width', '1.5');
        path.setAttribute('d', 'M6 8l4 4 4-4');
        svg.appendChild(path);
        return svg;
    }

    function initSelect(select) {
        if (select.dataset.csEnhanced) return;
        select.dataset.csEnhanced = '1';
        select.style.display = 'none';

        /* --- wrap --- */
        var wrap = document.createElement('div');
        wrap.className = 'cs-wrap';
        select.parentNode.insertBefore(wrap, select);
        wrap.appendChild(select);

        /* --- trigger --- */
        var trigger = document.createElement('div');
        trigger.className = 'cs-trigger';
        trigger.setAttribute('tabindex', '0');
        trigger.setAttribute('role', 'combobox');
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        var label = document.createElement('span');
        label.className = 'cs-trigger-text';
        trigger.appendChild(label);
        trigger.appendChild(buildArrowSVG());
        wrap.insertBefore(trigger, select);

        /* --- dropdown --- */
        var dropdown = document.createElement('div');
        dropdown.className = 'cs-dropdown';
        dropdown.setAttribute('role', 'listbox');
        wrap.appendChild(dropdown);

        /* build / rebuild options list */
        function renderOptions() {
            dropdown.innerHTML = '';
            Array.from(select.options).forEach(function (opt, i) {
                var item = document.createElement('div');
                item.className = 'cs-option' +
                    (opt.value === '' ? ' cs-placeholder-opt' : '') +
                    (select.selectedIndex === i ? ' cs-selected' : '');
                item.setAttribute('role', 'option');
                item.textContent = opt.text;
                item.dataset.index = i;
                item.addEventListener('mousedown', function (e) {
                    e.preventDefault(); // prevent blur before click registers
                    select.selectedIndex = i;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    syncLabel();
                    close();
                });
                dropdown.appendChild(item);
            });
        }

        function syncLabel() {
            var cur = select.options[select.selectedIndex];
            var isPlaceholder = !cur || cur.value === '';
            label.textContent = cur ? cur.text : '';
            label.className = 'cs-trigger-text' + (isPlaceholder ? ' cs-placeholder' : '');
            /* highlight selected row */
            dropdown.querySelectorAll('.cs-option').forEach(function (el, i) {
                el.classList.toggle('cs-selected', i === select.selectedIndex);
            });
        }

        function open() {
            /* close any other open dropdowns first */
            document.querySelectorAll('.cs-trigger.open').forEach(function (t) {
                if (t !== trigger) {
                    t.classList.remove('open');
                    t.nextElementSibling && t.nextElementSibling.classList.remove('open');
                    t.setAttribute('aria-expanded', 'false');
                }
            });
            trigger.classList.add('open');
            dropdown.classList.add('open');
            trigger.setAttribute('aria-expanded', 'true');
            /* scroll selected into view */
            var sel = dropdown.querySelector('.cs-selected');
            if (sel) sel.scrollIntoView({ block: 'nearest' });
        }

        function close() {
            trigger.classList.remove('open');
            dropdown.classList.remove('open');
            trigger.setAttribute('aria-expanded', 'false');
        }

        /* click trigger */
        trigger.addEventListener('click', function () {
            dropdown.classList.contains('open') ? close() : open();
        });

        /* keyboard */
        trigger.addEventListener('keydown', function (e) {
            var idx = select.selectedIndex;
            var total = select.options.length;
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                dropdown.classList.contains('open') ? close() : open();
            } else if (e.key === 'Escape') {
                close();
            } else if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (idx < total - 1) { select.selectedIndex = idx + 1; syncLabel(); }
                if (!dropdown.classList.contains('open')) open();
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (idx > 0) { select.selectedIndex = idx - 1; syncLabel(); }
            }
        });

        /* close on outside click */
        document.addEventListener('click', function (e) {
            if (!wrap.contains(e.target)) close();
        });

        renderOptions();
        syncLabel();

        /* keep in sync if native select changes elsewhere */
        select.addEventListener('change', syncLabel);
    }

    function initAll() {
        document.querySelectorAll('.form-select').forEach(initSelect);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }
})();
</script>

</body>
</html>