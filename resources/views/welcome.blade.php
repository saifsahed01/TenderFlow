<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TenderFlow — B2B Tender POS & Serialized ERP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

    {{-- Top Navigation --}}
    <header class="bg-white/90 backdrop-blur border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold text-sm shadow-sm">
                    TF
                </div>
                <span class="font-bold text-lg tracking-tight text-gray-900">TenderFlow</span>
            </div>

            <nav class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 transition">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 shadow-sm transition">
                            Register
                        </a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-white to-gray-50 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-20 lg:py-28 text-center">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold tracking-wide uppercase mb-6">
                B2B Tender POS &amp; Serialized Inventory ERP
            </span>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-900 max-w-4xl mx-auto leading-tight">
                From Quotation to Serialized Delivery—<span class="text-indigo-600">Every Unit, Cost, and Ledger in Sync.</span>
            </h1>

            <p class="mt-6 text-lg text-gray-600 max-w-2xl mx-auto">
                Manage tender quotations, challans, final bills, serial-level inventory, landed-cost procurement, and dual-sided accounting ledgers in one unified workspace.
            </p>

            <div class="mt-10 flex flex-wrap justify-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="px-6 py-3 rounded-lg bg-indigo-600 text-white font-semibold shadow-sm hover:bg-indigo-700 transition">
                        Open Executive Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-6 py-3 rounded-lg bg-indigo-600 text-white font-semibold shadow-sm hover:bg-indigo-700 transition">
                        Sign in to Workspace
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-6 py-3 rounded-lg bg-white text-gray-800 font-semibold border border-gray-300 hover:bg-gray-100 transition">
                            Create Account
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </section>

    {{-- Core Modules Grid --}}
    <section class="max-w-7xl mx-auto px-6 py-16">
        <div class="text-center mb-12">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Built for End-to-End Tender Operations</h2>
            <p class="mt-2 text-sm text-gray-600">Four integrated modules powering accurate stock, costing, and financial control.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold mb-4">
                    01
                </div>
                <h3 class="font-semibold text-gray-900">Tri-Document POS</h3>
                <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                    Generate sequential Quotations, Challans, and Final Bills with versioning, VAT/tax controls, and PDF serial manifests.
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold mb-4">
                    02
                </div>
                <h3 class="font-semibold text-gray-900">Serialized Inventory</h3>
                <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                    Track every physical unit through soft-reserve, dispatch, and sold states with instant warranty and serial lifecycle lookup.
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center font-bold mb-4">
                    03
                </div>
                <h3 class="font-semibold text-gray-900">Procurement &amp; Ledgers</h3>
                <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                    Detect stock deficits, allocate landed costs into WAC, and reconcile running balances across Vendor and Client ledgers.
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center font-bold mb-4">
                    04
                </div>
                <h3 class="font-semibold text-gray-900">BI, RBAC &amp; Audit Trail</h3>
                <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                    Monitor project profitability, product velocity, role-restricted access, and automated before/after system audit logs.
                </p>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-t border-gray-200 bg-white">
        <div class="max-w-7xl mx-auto px-6 py-6 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-gray-500">
            <span>&copy; {{ date('Y') }} TenderFlow ERP. All rights reserved.</span>
            <span>CSE470 Project &bull; Laravel &bull; Tailwind CSS &bull; MySQL</span>
        </div>
    </footer>

</body>
</html>