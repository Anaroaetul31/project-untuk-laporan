<div class="flex flex-col gap-6">
    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white">Proposal Teknis</h3>
            @if($proposal)
            <a href="{{ route('proposal-teknis.downloadPdf', $proposal->id) }}?type=pelanggan" target="_blank" class="px-4 py-2 bg-primary-100 dark:bg-primary-800 text-primary-900 dark:text-white rounded-xl text-[13px] font-semibold hover:bg-primary-200 dark:hover:bg-primary-700 transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download Proposal
            </a>
            @endif
        </div>

        @if(!$proposal)
        <p class="text-[13px] text-primary-400 text-center py-6">Data proposal teknis tidak ditemukan.</p>
        @else
        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-[14px] mb-6">
            <div>
                <dt class="text-xs font-bold text-primary-400 uppercase mb-1">Tanggal Dibuat</dt>
                <dd class="text-primary-700 dark:text-primary-300">{{ \Carbon\Carbon::parse($proposal->tanggal_dibuat)->translatedFormat('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-bold text-primary-400 uppercase mb-1">Masa Berlaku</dt>
                <dd class="text-primary-700 dark:text-primary-300">{{ $proposal->masa_berlaku }} Hari</dd>
            </div>
            <div>
                <dt class="text-xs font-bold text-primary-400 uppercase mb-1">Status Proposal</dt>
                <dd class="text-primary-700 dark:text-primary-300">{{ $proposal->status }}</dd>
            </div>
        </dl>

        <div class="flex items-center gap-3 pt-4 border-t border-primary-100 dark:border-primary-800">
            <button type="button" onclick="konfirmasiApproveProposal()" class="px-6 py-2.5 bg-accent text-white rounded-xl font-semibold shadow-md hover:bg-opacity-90 transition-all flex items-center gap-2 text-[14px]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Setujui Proposal
            </button>
            <button type="button" onclick="konfirmasiNegosiasiUlang()" class="px-6 py-2.5 bg-primary-100 dark:bg-primary-800 text-primary-900 dark:text-white rounded-xl font-semibold hover:bg-primary-200 dark:hover:bg-primary-700 transition-all text-[14px]">
                Forecasting Ulang
            </button>
            <button type="button" onclick="konfirmasiTunda()" class="px-6 py-2.5 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 rounded-xl font-semibold hover:bg-red-100 dark:hover:bg-red-900/40 transition-all text-[14px]">
                Tunda
            </button>
        </div>

        <form id="approveProposalForm" action="{{ route('calon_pelanggan_corporate.approveProposal', $pelanggan->id) }}" method="POST" class="hidden">
            @csrf
        </form>
        <form id="negosiasiUlangForm" action="{{ route('calon_pelanggan_corporate.negosiasiUlang', $pelanggan->id) }}" method="POST" class="hidden">
            @csrf
        </form>
        <form id="tundaForm" action="{{ route('calon_pelanggan_corporate.tunda', $pelanggan->id) }}" method="POST" class="hidden">
            @csrf
        </form>
        @endif
    </div>
</div>
