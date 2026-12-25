@extends('layouts.app')

@section('title', 'Pemetaan Kompetensi: ' . $career->name . ' - Admin ICL ITATS')

@section('content')
<div class="space-y-6">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400">
        <a href="{{ route('admin.careers') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Manajemen Karier</a>
        <x-ui.icon name="chevron-right" class="w-3.5 h-3.5" />
        <span class="font-semibold text-slate-900 dark:text-slate-100">{{ $career->name }}</span>
    </nav>

    <x-ui.page-header
        :context="'Matriks Pemetaan Kurikulum | v' . $career->version . '.0'"
        :title="'Pemetaan Kompetensi: ' . $career->name"
        subtitle="Pilih kompetensi wajib untuk karier ini dan atur target level (1.0 sampai 5.0), tingkat prioritas, serta bobot penilaian."
    />

    <form action="{{ route('admin.careers.mappings.sync', $career->id) }}" method="POST" data-prevent-double-submit class="surface-card p-5 sm:p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse min-w-[740px]">
                <thead>
                    <tr class="border-b border-[var(--border-subtle)] text-xs font-semibold text-slate-600 dark:text-slate-400">
                        <th class="py-3 pr-3">Aktif</th>
                        <th class="py-3 px-3">Kompetensi</th>
                        <th class="py-3 px-3">Target Level</th>
                        <th class="py-3 px-3">Prioritas</th>
                        <th class="py-3 pl-3">Bobot</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-subtle)]">
                    @foreach($allCompetencies as $comp)
                        @php $existing = $mapped->get($comp->id); @endphp
                        <tr>
                            <td class="py-3 pr-3">
                                <input type="checkbox" name="mappings[{{ $comp->id }}][enabled]" value="1" {{ $existing ? 'checked' : '' }} aria-label="Aktifkan {{ $comp->name }}" class="w-5 h-5 rounded border-slate-400 text-blue-700"/>
                            </td>
                            <td class="py-3 px-3">
                                <strong class="text-slate-900 dark:text-slate-100 block">{{ $comp->name }}</strong>
                                <span class="text-xs text-slate-600 dark:text-slate-400">{{ $comp->domain }}</span>
                            </td>
                            <td class="py-3 px-3 w-32">
                                <input type="number" step="0.5" min="1" max="5" name="mappings[{{ $comp->id }}][required_level]" value="{{ $existing ? (float) $existing->pivot->required_level : 4.0 }}" aria-label="Target level {{ $comp->name }}" class="form-input num-tabular text-xs min-h-10"/>
                            </td>
                            <td class="py-3 px-3 w-40">
                                <select name="mappings[{{ $comp->id }}][priority]" aria-label="Prioritas {{ $comp->name }}" class="form-input text-xs min-h-10">
                                    @php $prio = $existing ? $existing->pivot->priority : 'medium'; @endphp
                                    <option value="high" {{ $prio === 'high' ? 'selected' : '' }}>Tinggi</option>
                                    <option value="medium" {{ $prio === 'medium' ? 'selected' : '' }}>Sedang</option>
                                    <option value="low" {{ $prio === 'low' ? 'selected' : '' }}>Rendah</option>
                                </select>
                            </td>
                            <td class="py-3 pl-3 w-28">
                                <input type="number" step="0.1" min="0.1" max="5" name="mappings[{{ $comp->id }}][weight]" value="{{ $existing ? (float) $existing->pivot->weight : 1.0 }}" aria-label="Bobot {{ $comp->name }}" class="form-input num-tabular text-xs min-h-10"/>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pt-4 border-t border-[var(--border-subtle)] flex justify-between gap-3">
            <a href="{{ route('admin.careers') }}" class="btn-secondary">Kembali</a>
            <button type="submit" class="btn-primary">Simpan Matriks Pemetaan</button>
        </div>
    </form>
</div>
@endsection
