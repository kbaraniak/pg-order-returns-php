@blaze
@props(['count' => 0, 'orders' => []])

<div class="min-h-screen bg-slate-100 px-4 py-6 text-slate-900 sm:px-6 lg:px-8">
    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6">
        <header class="rounded-3xl bg-slate-950 px-6 py-5 text-white shadow-xl ring-1 ring-slate-800 sm:px-8">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-slate-400">Livewire orders</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight sm:text-4xl">Order Management</h1>
            <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-300 sm:text-base">
                Material-style workspace for testing the counter and order log. No glass blur, just clear hierarchy and solid surfaces.
            </p>
        </header>

        <section class="grid gap-6 lg:grid-cols-[1fr_0.9fr]">
            <div class="rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-200 sm:p-8">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl bg-slate-50 p-4 shadow-sm ring-1 ring-slate-200">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Counter</p>
                        <p class="mt-2 text-4xl font-black text-slate-950">{{ $count }}</p>
                    </div>
                    <div class="rounded-2xl bg-emerald-50 p-4 shadow-sm ring-1 ring-emerald-200">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-700">Status</p>
                        <p class="mt-2 text-lg font-bold text-emerald-950">Livewire active</p>
                    </div>
                    <div class="rounded-2xl bg-amber-50 p-4 shadow-sm ring-1 ring-amber-200">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">Style</p>
                        <p class="mt-2 text-lg font-bold text-amber-950">Material UI</p>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <button wire:click="increment" class="rounded-full bg-slate-950 px-6 py-3 text-sm font-bold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-slate-800">
                        + Add order
                    </button>
                    <button wire:click="decrement" class="rounded-full bg-slate-200 px-6 py-3 text-sm font-bold text-slate-900 shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-300">
                        - Remove order
                    </button>
                    <button wire:click="resetOrders" class="rounded-full bg-rose-600 px-6 py-3 text-sm font-bold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-rose-700">
                        Reset all
                    </button>
                </div>

                <div class="mt-6 rounded-3xl bg-sky-50 p-4 ring-1 ring-sky-200">
                    <p class="text-sm leading-6 text-sky-900">
                        <span class="font-bold">Livewire note:</span> state is updated instantly without page refresh. This view is now a thin wrapper over a Blaze component.
                    </p>
                </div>
            </div>

            <aside class="rounded-3xl bg-slate-900 p-6 text-white shadow-xl ring-1 ring-slate-800 sm:p-8">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-2xl font-black tracking-tight">Order log</h2>
                    <span class="rounded-full bg-slate-800 px-3 py-1 text-xs font-black uppercase tracking-[0.2em] text-slate-300">
                        {{ count($orders) }} items
                    </span>
                </div>

                <div class="mt-5 space-y-3">
                    @if (count($orders) > 0)
                        @foreach ($orders as $order)
                            <div class="rounded-2xl bg-slate-800 p-4 shadow-sm ring-1 ring-slate-700">
                                <div class="flex items-start gap-4">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-400 font-black text-slate-950 shadow-md">
                                        #{{ $order['id'] }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="font-semibold text-white">{{ $order['message'] }}</p>
                                        <p class="mt-1 text-sm text-slate-400">{{ $order['timestamp'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="rounded-2xl bg-slate-800 p-6 text-center shadow-sm ring-1 ring-slate-700">
                            <p class="text-slate-300">No orders yet. Click add order to get started.</p>
                        </div>
                    @endif
                </div>
            </aside>
        </section>
    </div>
</div>
