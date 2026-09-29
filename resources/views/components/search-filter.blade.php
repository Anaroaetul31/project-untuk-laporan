@props([
    'action' => '',
    'placeholder' => 'Cari data...',
    'searchName' => 'search',
    'filterName' => 'status',
    'filterLabel' => 'Filter Status',
    'allLabel' => 'Semua Status',
    'options' => [],
    'searchId' => null,
    'filterId' => null,
    'oninput' => null,
    'onchange' => null
])

<!-- Filter and Search Component -->
<div class="mb-6">
    <form action="{{ $action }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3">
        @foreach(request()->except([$searchName, $filterName, 'page']) as $k => $v)
            @if(is_string($v) || is_numeric($v))
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endif
        @endforeach

        <!-- Search (Single Unified Search) -->
        <div class="w-full sm:flex-1 relative group">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 group-focus-within:text-emerald-500 transition-colors pointer-events-none">
                <i class="fa-solid fa-search text-[13px]"></i>
            </span>
            <input type="search" 
                   @if($searchId) id="{{ $searchId }}" @endif
                   name="{{ $searchName }}" 
                   value="{{ request($searchName) }}" 
                   @if($oninput) oninput="{{ $oninput }}" @endif
                   onsearch="if(this.value=='') { @if($oninput) {{ $oninput }}; @endif this.form.submit(); }" 
                   placeholder="{{ $placeholder }}" 
                   class="w-full pl-10 pr-3.5 py-2.5 bg-white border border-slate-200/80 rounded-xl text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all hover:border-slate-300 shadow-sm placeholder:text-slate-400">
        </div>

        @if(isset($filterSlot))
            {{ $filterSlot }}
        @elseif(!empty($options))
            <!-- Status / Category Filter -->
            <div class="w-full sm:w-56 relative group shrink-0">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                    <i class="fa-solid fa-circle-half-stroke text-[13px]"></i>
                </span>
                <select @if($filterId) id="{{ $filterId }}" @endif
                        name="{{ $filterName }}" 
                        onchange="{{ $onchange ?: 'this.form.submit()' }}" 
                        class="w-full pl-10 pr-8 py-2.5 bg-white border border-slate-200/80 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all hover:border-slate-300 shadow-sm appearance-none cursor-pointer">
                    <option value="" disabled {{ request($filterName) !== null && request($filterName) !== '' ? '' : 'selected' }} hidden>{{ $filterLabel }}</option>
                    <option value="">{{ $allLabel ?: 'Semua Status' }}</option>
                    @foreach($options as $val => $label)
                        <option value="{{ $val }}" {{ (string)request($filterName) === (string)$val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <span class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 pointer-events-none">
                    <i class="fa-solid fa-chevron-down text-[10px]"></i>
                </span>
            </div>
        @endif

        <!-- Hidden submit button to allow 'Enter' key submission -->
        <button type="submit" class="hidden"></button>
    </form>
</div>
