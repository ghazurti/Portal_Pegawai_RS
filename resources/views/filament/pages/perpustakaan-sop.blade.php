<x-filament-panels::page>
    {{-- TAB UTAMA: SOP & REGULASI vs SK & BERKAS RUANGAN --}}
    <x-filament::section>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <x-filament::button
                    size="md"
                    icon="heroicon-o-document-text"
                    :color="$bagianTab === 'sop' ? 'primary' : 'gray'"
                    wire:click="$set('bagianTab', 'sop')"
                >
                    SOP &amp; Regulasi RS ({{ $totalTersedia }})
                </x-filament::button>
                <x-filament::button
                    size="md"
                    icon="heroicon-o-building-office"
                    :color="$bagianTab === 'berkas_ruangan' ? 'primary' : 'gray'"
                    wire:click="$set('bagianTab', 'berkas_ruangan')"
                >
                    SK &amp; Berkas Ruangan{{ $unitAktif ? ': ' . $unitAktif->nama : '' }} ({{ $totalBerkasRuangan }})
                </x-filament::button>
            </div>

            @if ($bisaUploadRuangan)
                <x-filament::button
                    tag="a"
                    :href="$urlKelolaRuangan"
                    size="sm"
                    color="warning"
                    icon="heroicon-o-arrow-up-tray"
                >
                    Upload / Kelola Berkas Ruangan
                </x-filament::button>
            @endif
        </div>
    </x-filament::section>

    @if ($bagianTab === 'sop')
        {{-- BAGIAN 1: SOP, SK & PEDOMAN RS --}}
        <x-filament::section>
            <div class="flex flex-wrap items-center gap-2 border-b border-gray-200 pb-3 dark:border-gray-700">
                <x-filament::button
                    size="sm"
                    :color="$cakupanTab === 'semua_tampil' ? 'primary' : 'gray'"
                    wire:click="$set('cakupanTab', 'semua_tampil')"
                >
                    Semua Dokumen ({{ $totalTersedia }})
                </x-filament::button>
                <x-filament::button
                    size="sm"
                    :color="$cakupanTab === 'umum' ? 'primary' : 'gray'"
                    wire:click="$set('cakupanTab', 'umum')"
                >
                    Dokumen RS Umum ({{ $totalUmum }})
                </x-filament::button>
                <x-filament::button
                    size="sm"
                    :color="$cakupanTab === 'ruangan' ? 'primary' : 'gray'"
                    wire:click="$set('cakupanTab', 'ruangan')"
                >
                    Khusus Ruangan Saya: {{ $namaUnitUser }} ({{ $totalRuangan }})
                </x-filament::button>
            </div>

            <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="text-sm text-gray-700 dark:text-gray-300">
                    Total dapat diakses: <strong>{{ $totalTersedia }}</strong> |
                    Sudah dibaca: <strong>{{ $totalSudahBaca }}</strong>
                </div>
                @if ($cakupanTab !== 'semua_tampil' || $cari !== '' || $kategoriId !== '' || $pokja !== '' || $statusBaca !== '')
                    <x-filament::button size="xs" color="gray" wire:click="resetFilter">
                        Reset Filter
                    </x-filament::button>
                @endif
            </div>

            <div class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-4">
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700 dark:text-gray-300">Cari Judul / Nomor</label>
                    <input
                        type="text"
                        wire:model.live.debounce.500ms="cari"
                        placeholder="Contoh: Cuci Tangan atau SOP-MRMIK"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700 dark:text-gray-300">Kategori</label>
                    <select
                        wire:model.live="kategoriId"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700 dark:text-gray-300">Pokja Akreditasi</label>
                    <select
                        wire:model.live="pokja"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >
                        <option value="">Semua Pokja</option>
                        @foreach ($pokjaList as $pk)
                            <option value="{{ $pk }}">{{ $pk }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700 dark:text-gray-300">Status Baca</label>
                    <select
                        wire:model.live="statusBaca"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >
                        <option value="">Semua Status</option>
                        <option value="belum">Belum Dibaca</option>
                        <option value="sudah">Sudah Dibaca</option>
                    </select>
                </div>
            </div>
        </x-filament::section>

        @if ($dokumens->isEmpty())
            <x-filament::section>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Tidak ada dokumen SOP/SK berlaku pada tab/filter ini untuk unit {{ $namaUnitUser }}. Coba pindah ke tab Semua Dokumen atau klik Reset Filter.
                </p>
            </x-filament::section>
        @else
            <div class="grid grid-cols-1 gap-4">
                @foreach ($dokumens as $dok)
                    @php
                        $baca = $bacaMap->get($dok->versi_aktif_id);
                    @endphp
                    <x-filament::section>
                        <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-filament::badge color="primary">
                                        {{ $dok->kategoriDokumen?->nama ?: 'Dokumen' }}
                                    </x-filament::badge>
                                    @if ($dok->pokja_akreditasi)
                                        <x-filament::badge color="gray">
                                            Pokja {{ $dok->pokja_akreditasi }}
                                        </x-filament::badge>
                                    @endif
                                    <x-filament::badge :color="$dok->cakupan_akses === 'semua' ? 'info' : 'warning'">
                                        {{ $dok->cakupan_akses === 'semua' ? 'Dokumen RS (Semua Pegawai)' : 'Khusus Unit' }}
                                    </x-filament::badge>
                                    <span class="text-xs font-mono text-gray-500 dark:text-gray-400">
                                        {{ $dok->nomor_dokumen }} ({{ $dok->versiAktif?->nomor_versi ?: 'v1.0' }})
                                    </span>
                                </div>

                                <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                                    {{ $dok->judul }}
                                </h3>

                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                    Terbit: {{ $dok->tgl_terbit?->format('d-m-Y') ?: '-' }}
                                    | Unit Pemilik: {{ $dok->unitPemilik?->nama ?: 'Rumah Sakit' }}
                                    @if ($dok->tgl_review)
                                        | Review Berikutnya: {{ $dok->tgl_review->format('d-m-Y') }}
                                    @endif
                                </p>

                                @if ($dok->ringkasan)
                                    <p class="pt-1 text-sm text-gray-700 dark:text-gray-300">
                                        {{ $dok->ringkasan }}
                                    </p>
                                @endif
                            </div>

                            <div class="flex shrink-0 flex-wrap items-center gap-2">
                                {{ ($this->previewSopAction)(['dokumenId' => $dok->id]) }}

                                <x-filament::button
                                    tag="a"
                                    :href="route('file.dokumen-versi', $dok->versi_aktif_id)"
                                    target="_blank"
                                    size="sm"
                                    color="gray"
                                >
                                    Buka / Unduh
                                </x-filament::button>

                                @if ($baca)
                                    <x-filament::badge color="success">
                                        Sudah Dibaca ({{ $baca->dibaca_pada?->format('d-m-Y H:i') }})
                                    </x-filament::badge>
                                @else
                                    <x-filament::button
                                        size="sm"
                                        color="gray"
                                        wire:click="tandaiSudahDibaca({{ $dok->id }})"
                                    >
                                        Tandai Sudah Dibaca
                                    </x-filament::button>
                                @endif
                            </div>
                        </div>
                    </x-filament::section>
                @endforeach
            </div>
        @endif
    @else
        {{-- BAGIAN 2: SK & BERKAS RUANGAN --}}
        <x-filament::section>
            <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                @if ($unitsPilihan->isNotEmpty())
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-700 dark:text-gray-300">Pilih Unit / Ruangan</label>
                        <select
                            wire:model.live="selectedUnitId"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                        >
                            @foreach ($unitsPilihan as $uOpt)
                                <option value="{{ $uOpt->id }}">{{ $uOpt->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700 dark:text-gray-300">Cari SK / Berkas Ruangan</label>
                    <input
                        type="text"
                        wire:model.live.debounce.500ms="cariRuangan"
                        placeholder="Contoh: SK Ruangan, Jadwal, Uraian Tugas..."
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    />
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700 dark:text-gray-300">Jenis Berkas Ruangan</label>
                    <select
                        wire:model.live="jenisRuanganId"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >
                        <option value="">Semua Jenis Berkas</option>
                        @foreach ($jenisBerkasRuangans as $jbr)
                            <option value="{{ $jbr->id }}">{{ $jbr->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-sm text-gray-700 dark:text-gray-300">
                <div>
                    Unit aktif: <strong>{{ $unitAktif?->nama ?: 'Belum ada unit' }}</strong> |
                    Dokumen tersedia: <strong>{{ $totalBerkasRuangan }}</strong>
                </div>
                @if ($cariRuangan !== '' || $jenisRuanganId !== '')
                    <x-filament::button size="xs" color="gray" wire:click="resetFilterRuangan">
                        Reset Filter
                    </x-filament::button>
                @endif
            </div>
        </x-filament::section>

        @if (! $unitAktif)
            <x-filament::section>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Akun Anda belum terhubung ke Unit / Ruangan tertentu. Hubungi Subbag Kepegawaian untuk melengkapi unit kerja Anda.
                </p>
            </x-filament::section>
        @elseif ($berkasRuangans->isEmpty())
            <x-filament::section>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Belum ada file SK atau Berkas Ruangan yang diunggah untuk <strong>{{ $unitAktif->nama }}</strong> pada filter ini.
                </p>
            </x-filament::section>
        @else
            <div class="grid grid-cols-1 gap-4">
                @foreach ($berkasRuangans as $berkas)
                    <x-filament::section>
                        <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-filament::badge color="primary">
                                        {{ $berkas->jenisBerkasRuangan?->nama ?: 'Berkas Ruangan' }}
                                    </x-filament::badge>
                                    <x-filament::badge :color="$berkas->warnaStatusEfektif()">
                                        {{ $berkas->labelStatusEfektif() }}
                                    </x-filament::badge>
                                    @if ($berkas->nomor_dokumen)
                                        <span class="text-xs font-mono text-gray-500 dark:text-gray-400">
                                            No: {{ $berkas->nomor_dokumen }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                                    {{ $berkas->judul_dokumen ?: ($berkas->jenisBerkasRuangan?->nama ?: $berkas->nama_file_asli) }}
                                </h3>

                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                    Unit: {{ $berkas->unit?->nama ?: '-' }}
                                    @if ($berkas->tgl_terbit)
                                        | Terbit: {{ $berkas->tgl_terbit->format('d-m-Y') }}
                                    @endif
                                    @if ($berkas->tgl_berlaku_sampai)
                                        | Berlaku s.d.: {{ $berkas->tgl_berlaku_sampai->format('d-m-Y') }}
                                    @endif
                                    | Diunggah: {{ $berkas->updated_at?->format('d-m-Y') ?: '-' }}
                                </p>
                            </div>

                            <div class="flex shrink-0 flex-wrap items-center gap-2">
                                {{ ($this->previewBerkasRuanganAction)(['berkasId' => $berkas->id]) }}

                                <x-filament::button
                                    tag="a"
                                    :href="route('file.berkas-ruangan', $berkas->id)"
                                    target="_blank"
                                    size="sm"
                                    color="gray"
                                >
                                    Buka / Unduh
                                </x-filament::button>
                            </div>
                        </div>
                    </x-filament::section>
                @endforeach
            </div>
        @endif
    @endif

    <x-filament-actions::modals />
</x-filament-panels::page>
