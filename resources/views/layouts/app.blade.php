<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Inter', sans-serif;
        }
        [x-cloak] { display: none !important; }
        .fade-in { animation: fadeIn 0.3s ease-out; }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        aside {
            width: 256px !important;
            flex-shrink: 0 !important;
            transition: none !important;
        }

        /* ===== TOAST NOTIFICATION SYSTEM ===== */
        #toast-container {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            pointer-events: none;
        }

        .toast-item {
            pointer-events: all;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            min-width: 320px;
            max-width: 420px;
            padding: 1rem 1.25rem;
            border-radius: 1rem;
            box-shadow: 0 20px 60px -10px rgba(0,0,0,0.25), 0 4px 16px -4px rgba(0,0,0,0.12);
            backdrop-filter: blur(8px);
            transform: translateX(110%);
            opacity: 0;
            transition: transform 0.45s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.35s ease;
            position: relative;
            overflow: hidden;
        }

        .toast-item.show {
            transform: translateX(0);
            opacity: 1;
        }

        .toast-item.hide {
            transform: translateX(110%);
            opacity: 0;
        }

        .toast-item::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: currentColor;
            animation: toastProgress 4s linear forwards;
            opacity: 0.4;
        }

        @keyframes toastProgress {
            from { width: 100%; }
            to { width: 0%; }
        }

        .toast-success {
            background: linear-gradient(135deg, rgba(240, 253, 244, 0.98) 0%, rgba(220, 252, 231, 0.98) 100%);
            border: 1px solid rgba(134, 239, 172, 0.6);
            color: #166534;
        }

        .toast-error {
            background: linear-gradient(135deg, rgba(254, 242, 242, 0.98) 0%, rgba(254, 226, 226, 0.98) 100%);
            border: 1px solid rgba(252, 165, 165, 0.6);
            color: #991b1b;
        }

        .toast-warning {
            background: linear-gradient(135deg, rgba(255, 251, 235, 0.98) 0%, rgba(254, 243, 199, 0.98) 100%);
            border: 1px solid rgba(252, 211, 77, 0.6);
            color: #92400e;
        }

        .toast-icon {
            flex-shrink: 0;
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toast-success .toast-icon {
            background: rgba(34, 197, 94, 0.15);
            color: #16a34a;
        }

        .toast-error .toast-icon {
            background: rgba(239, 68, 68, 0.15);
            color: #dc2626;
        }

        .toast-warning .toast-icon {
            background: rgba(245, 158, 11, 0.15);
            color: #d97706;
        }

        .toast-body {
            flex: 1;
            min-width: 0;
        }

        .toast-title {
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 0.15rem;
            opacity: 0.7;
        }

        .toast-message {
            font-size: 0.875rem;
            font-weight: 600;
            line-height: 1.4;
            word-break: break-word;
        }

        .toast-close {
            flex-shrink: 0;
            background: none;
            border: none;
            cursor: pointer;
            opacity: 0.5;
            transition: opacity 0.2s;
            padding: 0.1rem;
            color: inherit;
        }

        .toast-close:hover {
            opacity: 1;
        }
    </style>
</head>

<body class="flex bg-gray-100 min-h-screen">

    <!-- SIDEBAR -->
    @php
        $user = auth()->user();
    @endphp

    @if($user)
        @if($user->role->role_name === 'Admin')
            @include('layouts.sidebar')

        @elseif($user->role->role_name === 'Kepala KPHL')
            @include('kphl.sidebar_kphl')

        @elseif($user->role->role_name === 'Penyuluh')
            @include('penyuluh.sidebar_penyuluh')

        @elseif($user->role->role_name === 'Kelompok Usaha')
            @include('kelompok.sidebar_kelompok')

        @elseif($user->role->role_name === 'Seksi')
            @include('seksi.sidebar_seksi')

        @elseif($user->role->role_name === 'Lembaga')
            @include('lembaga.sidebar_lembaga')
        @endif
    @endif


    <!-- MAIN -->
    <div id="mainAppWrapper" class="flex-1 flex flex-col min-w-0 transition-all duration-300">

        <!-- TOPBAR -->
        @if(!View::hasSection('hide_topbar'))
            @include('layouts.topbar')
        @endif


        <!-- CONTENT -->
        <div class="p-8 flex-1 fade-in">
            @yield('content')
        </div>

    </div>

    <!-- ===== TOAST NOTIFICATION CONTAINER ===== -->
    <div id="toast-container"></div>

    @stack('scripts')

    <script>
    // ===== GLOBAL TOAST SYSTEM =====
    function showToast(type, title, message, duration = 4000) {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast-item toast-${type}`;

        const icons = {
            success: `<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>`,
            error: `<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`,
            warning: `<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`
        };

        toast.innerHTML = `
            <div class="toast-icon">${icons[type] || icons.success}</div>
            <div class="toast-body">
                <div class="toast-title">${title}</div>
                <div class="toast-message">${message}</div>
            </div>
            <button class="toast-close" onclick="dismissToast(this.closest('.toast-item'))">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        `;

        container.appendChild(toast);
        // Trigger entrance animation
        requestAnimationFrame(() => {
            requestAnimationFrame(() => toast.classList.add('show'));
        });

        // Auto dismiss
        const timer = setTimeout(() => dismissToast(toast), duration);
        toast._dismissTimer = timer;

        return toast;
    }

    function dismissToast(toast) {
        if (!toast || !toast.parentNode) return;
        clearTimeout(toast._dismissTimer);
        toast.classList.remove('show');
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 450);
    }

    // Auto-show session messages from server
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            showToast('success', 'Berhasil', @json(session('success')));
        @endif

        @if(session('error'))
            showToast('error', 'Gagal', @json(session('error')));
        @endif

        @if($errors->any())
            const errMessages = @json($errors->all());
            const errText = errMessages.join('<br>');
            showToast('error', 'Data tidak valid', errText, 6000);
        @endif
    });
    </script>

</body>
</html>