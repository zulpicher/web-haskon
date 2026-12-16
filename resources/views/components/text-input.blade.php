@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-300 bg-white text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20 rounded-xl shadow-2xs transition duration-150 placeholder:text-slate-400 text-sm px-3.5 py-2.5']) }}>
