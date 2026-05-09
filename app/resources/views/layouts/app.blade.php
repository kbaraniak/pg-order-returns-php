<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? 'Laravel App' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <nav class="flex flex-wrap items-center gap-2 text-sm">
                <a href="{{ route('home') }}" class="rounded-full bg-slate-100 px-3 py-1.5 font-semibold text-slate-700 hover:bg-slate-200">Start</a>
                <a href="{{ route('orders') }}" class="rounded-full bg-slate-100 px-3 py-1.5 font-semibold text-slate-700 hover:bg-slate-200">Orders</a>
                <a href="{{ route('seller') }}" class="rounded-full bg-slate-100 px-3 py-1.5 font-semibold text-slate-700 hover:bg-slate-200">Seller</a>
                <a href="{{ route('invoices') }}" class="rounded-full bg-slate-100 px-3 py-1.5 font-semibold text-slate-700 hover:bg-slate-200">Invoices</a>
                <a href="{{ route('admin.users') }}" class="rounded-full bg-slate-900 px-3 py-1.5 font-semibold text-white hover:bg-slate-800">Admin</a>
            </nav>
            <div class="flex items-center gap-2 text-xs">
                <span class="rounded-full bg-amber-100 px-3 py-1 font-semibold uppercase tracking-[0.16em] text-amber-900">Role: Admin MVP</span>
                <a href="#" class="rounded-full border border-slate-300 px-3 py-1 font-semibold text-slate-600 hover:bg-slate-100">Logout</a>
            </div>
        </div>
    </header>
    {{ $slot }}
    @livewireScripts
</body>
</html>
