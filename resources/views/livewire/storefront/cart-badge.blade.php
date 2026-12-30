<a data-cart-target href="{{ route('cart') }}" class="relative rounded-md p-2 text-slate-500 hover:bg-slate-100 hover:text-brand-700" aria-label="Cart">
    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.94-4.751 2.427-7.313.075-.394-.226-.75-.626-.75H5.106M7.5 14.25 5.106 5.25M7.5 14.25 5.106 5.25m0 0L4.72 3.836M16.5 18.75a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm-9 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" /></svg>

    @if ($count > 0)
        <span class="absolute -right-1 -top-1 flex h-4 min-w-[1.125rem] items-center justify-center rounded-full bg-brand-700 px-1 text-[10px] font-semibold text-white">
            {{ $count }}
        </span>
    @endif
</a>
