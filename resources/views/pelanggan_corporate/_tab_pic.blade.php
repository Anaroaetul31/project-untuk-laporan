<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @foreach(['main' => 'Main PIC', 'finance' => 'Finance PIC', 'teknis' => 'Teknis PIC'] as $jenis => $label)
    @php $pic = $pics_by_jenis->get($jenis); @endphp
    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
        <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">{{ $label }}</h3>
        @if($pic)
        <dl class="flex flex-col gap-3 text-[14px]">
            <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Nama</dt><dd class="text-primary-900 dark:text-white font-semibold">{{ $pic->nama }}</dd></div>
            <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Bagian</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pic->bagian ?? '-' }}</dd></div>
            <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Jabatan</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pic->jabatan ?? '-' }}</dd></div>
            <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Email</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pic->email ?? '-' }}</dd></div>
            <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Kontak</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pic->kontak ?? '-' }}</dd></div>
        </dl>
        @else
        <p class="text-[13px] text-primary-400">Belum ada data {{ $label }}.</p>
        @endif
    </div>
    @endforeach
</div>
