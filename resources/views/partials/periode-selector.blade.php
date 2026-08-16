{{-- Sélecteur de période commun (P2B) — GET pour persister au rafraîchissement --}}
<div class="p-3 rounded-3 mb-4" style="background:#fff;border:1.5px solid #e5e7eb">
    <form method="GET" action="{{ url()->current() }}" id="periodeForm" class="d-flex flex-wrap align-items-center gap-2">
        <label class="fw-semibold mb-0" style="font-size:.82rem;color:#374151;white-space:nowrap">
            <i class="bi bi-calendar-range me-1" style="color:#1a6fc4"></i>Période :
        </label>
        <select name="periode" class="form-select form-select-sm rounded-3" style="width:auto"
                onchange="if(this.value==='personnalisee'){document.getElementById('datesPersonnalisees').style.display='flex'}else{document.getElementById('periodeForm').submit()}">
            @foreach(\App\Support\PeriodeFilter::options() as $value => $label)
                <option value="{{ $value }}" {{ $periode['mode'] === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>

        <div id="datesPersonnalisees" class="align-items-center gap-2" style="display:{{ $periode['mode'] === 'personnalisee' ? 'flex' : 'none' }}">
            <input type="date" name="date_debut" class="form-control form-control-sm rounded-3" style="width:auto"
                   value="{{ request('date_debut', $periode['debut']->toDateString()) }}">
            <span style="color:#9ca3af">→</span>
            <input type="date" name="date_fin" class="form-control form-control-sm rounded-3" style="width:auto"
                   value="{{ request('date_fin', $periode['fin']->toDateString()) }}">
            <button type="submit" class="btn btn-sm rounded-3 fw-semibold" style="background:#1a6fc4;color:#fff;border:none">
                Appliquer
            </button>
        </div>

        <span style="font-size:.78rem;color:#9ca3af;white-space:nowrap">
            {{ $periode['debut']->format('d/m/Y') }} → {{ $periode['fin']->format('d/m/Y') }}
        </span>

        @if($periode['erreur'])
            <span style="font-size:.78rem;color:#ef4444;white-space:nowrap">
                <i class="bi bi-exclamation-circle-fill me-1"></i>{{ $periode['erreur'] }}
            </span>
        @endif
    </form>
</div>
