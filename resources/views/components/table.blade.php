@props([
    'headers' => []
])

<div class="w-full overflow-x-auto pb-2">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50/90 border-b border-slate-200/80">
                @foreach($headers as $header)
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">
                        {!! $header !!}
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
            {{ $slot }}
        </tbody>
    </table>
</div>

