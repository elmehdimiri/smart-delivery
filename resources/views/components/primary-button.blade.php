<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-xl border border-transparent bg-slate-950 px-4 py-2.5 text-sm font-black text-white shadow-lg shadow-slate-200/80 transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 active:bg-slate-900']) }}>
    {{ $slot }}
</button>
