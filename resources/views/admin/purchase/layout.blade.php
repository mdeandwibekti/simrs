<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Purchase Management') | SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: #ccfbf1;
            color: #0f766e;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800">
<div class="min-h-screen flex">

    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col fixed inset-y-0 left-0 z-30">
        <div class="px-6 py-6 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold text-xl">
                    S
                </div>
                <div>
                    <h1 class="font-extrabold text-slate-800 tracking-tight">SIMRS</h1>
                    <p class="text-xs text-slate-400">Hospital Management</p>
                </div>
            </div>
        </div>

        <div class="px-5 pt-6 pb-2">
            <p class="text-[10px] font-bold tracking-[.15em] text-slate-400 uppercase">Purchase Management</p>
        </div>

        <nav class="px-4 space-y-1">
            <a href="{{ route('admin.purchase.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.purchase.dashboard') ? 'active' : '' }}">
                <span>▦</span> Dashboard
            </a>

            <a href="{{ route('admin.purchase.suppliers.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.purchase.suppliers.*') ? 'active' : '' }}">
                <span>♙</span> Data Supplier
            </a>

            <a href="{{ route('admin.purchase.orders.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.purchase.orders.*') ? 'active' : '' }}">
                <span>▤</span> Purchase Order
            </a>

            <a href="{{ route('admin.purchase.receipts.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.purchase.receipts.*') ? 'active' : '' }}">
                <span>⇩</span> Penerimaan Barang
            </a>
        </nav>

        <div class="mt-auto p-4 border-t border-slate-100">
            <a href="{{ route('admin.back-office') }}"
               class="sidebar-link">
                <span>←</span> Kembali ke Back Office
            </a>
            <p class="text-[10px] text-slate-400 px-3 mt-3">SIMRS · Purchase Module</p>
        </div>
    </aside>

    <main class="flex-1 min-w-0 ml-64">
        <header class="h-20 bg-white border-b border-slate-200 px-8 flex items-center justify-between">
            <div>
                <p class="text-xs text-slate-400">Back Office / Purchase</p>
                <h2 class="text-lg font-bold text-slate-800">@yield('page-title', 'Purchase Management')</h2>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-sm font-semibold text-slate-700">{{ auth()->user()->name ?? 'Administrator' }}</p>
                    <p class="text-xs text-slate-400">Administrator</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
            </div>
        </header>

        <div class="p-8">
            @if(session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    <p class="font-bold mb-2">Terdapat kesalahan:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
@stack('scripts')
</body>
</html>
