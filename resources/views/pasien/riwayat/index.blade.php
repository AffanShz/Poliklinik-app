<x-layouts.app title="Riwayat Pendaftaran Poli">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Riwayat Pendaftaran Poli
        </h2>

        <a href="{{ route('pasien.daftar') }}" class="inline-flex items-center gap-2 px-5 py-2.5
                  bg-primary hover:bg-primary/90
                  text-white text-sm font-semibold
                  rounded-xl transition">
            <i class="fas fa-plus text-xs"></i>
            Daftar Poli
        </a>
    </div>

    {{-- Card --}}
    <div class="card bg-base-100 shadow-md rounded-2 border">
        <div class="card-body p-0">

            <div class="overflow-x-auto">
                <table class="table w-full">

                    {{-- Table Head --}}
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Nama Poli</th>
                            <th class="px-6 py-4">Nama Dokter</th>
                            <th class="px-6 py-4">Jadwal</th>
                            <th class="px-6 py-4">No. Antrian</th>
                            <th class="px-6 py-4">Status Pemeriksaan</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    {{-- Table Body --}}
                    <tbody class="text-sm text-slate-700">
                        @forelse($riwayats as $index => $riwayat)
                        @php
                            $sudahDiperiksa = $riwayat->periksa->isNotEmpty();
                        @endphp
                        <tr class="border-t border-slate-100 hover:bg-slate-50 transition">

                            <td class="px-6 py-4 text-slate-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $riwayat->jadwal?->dokter?->poli?->nama_poli ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-700">
                                {{ $riwayat->jadwal?->dokter?->nama ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                @if($riwayat->jadwal)
                                    <div class="font-medium text-slate-800">
                                        {{ $riwayat->jadwal->hari }},
                                        {{ \Carbon\Carbon::parse($riwayat->jadwal->jam_mulai)->format('H:i') }}–{{ \Carbon\Carbon::parse($riwayat->jadwal->jam_selesai)->format('H:i') }}
                                    </div>
                                    <div class="text-xs text-slate-400">
                                        Daftar: {{ $riwayat->created_at?->format('d/m/Y H:i') }}
                                    </div>
                                @else
                                    -
                                @endif
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $riwayat->no_antrian }}
                            </td>

                            <td class="px-6 py-4">
                                @if($sudahDiperiksa)
                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                        Sudah Diperiksa
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">
                                        Belum Diperiksa
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                @if($sudahDiperiksa)
                                    <a href="{{ route('pasien.riwayat.show', $riwayat->id) }}"
                                       class="inline-flex items-center gap-1 px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold rounded-lg transition">
                                        <i class="fas fa-eye text-xs"></i>
                                        Detail
                                    </a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400">
                                <i class="fas fa-inbox text-3xl mb-3 block"></i>
                                Belum ada riwayat pendaftaran poli
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</x-layouts.app>
