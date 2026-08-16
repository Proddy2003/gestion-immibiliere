{{--
    Champs de période pour intégration DANS la barre de filtres d'une liste (P4C) — pas de <form>
    ni de bouton propres, contrairement à partials.periode-selector (réservé aux dashboards, inchangé).
    Variables attendues :
      $periode  : résultat de PeriodeFilter::resoudre(), ou null si aucune période n'est active.
      $uid      : identifiant unique (le nom de la liste, ex. 'biens') pour éviter les collisions d'ID.
--}}
@php
    $modeActuel   = $periode['mode'] ?? '';
    $dateDebutVal = $periode ? $periode['debut']->toDateString() : request('date_debut', '');
    $dateFinVal   = $periode ? $periode['fin']->toDateString() : request('date_fin', '');
@endphp
<div class="col-md-3">
    <select name="periode" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px"
            onchange="if(this.value==='personnalisee'){document.getElementById('datesPersonnalisees-{{ $uid }}').style.display='flex'}else{document.getElementById('datesPersonnalisees-{{ $uid }}').style.display='none';this.form.submit()}">
        <option value="" {{ $modeActuel === '' ? 'selected' : '' }}>Toutes les périodes</option>
        @foreach(\App\Support\PeriodeFilter::options() as $value => $label)
            <option value="{{ $value }}" {{ $modeActuel === $value ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
</div>
<div id="datesPersonnalisees-{{ $uid }}" class="col-md-4 align-items-center gap-2" style="display:{{ $modeActuel === 'personnalisee' ? 'flex' : 'none' }}">
    <input type="date" name="date_debut" class="form-control border-0 rounded-3" style="background:#f3f4f6;font-size:.82rem;height:38px"
           value="{{ $dateDebutVal }}">
    <span style="color:#9ca3af">→</span>
    <input type="date" name="date_fin" class="form-control border-0 rounded-3" style="background:#f3f4f6;font-size:.82rem;height:38px"
           value="{{ $dateFinVal }}">
</div>
@if($periode && ($periode['erreur'] ?? null))
    <div class="col-12">
        <span style="font-size:.78rem;color:#ef4444">
            <i class="bi bi-exclamation-circle-fill me-1"></i>{{ $periode['erreur'] }}
        </span>
    </div>
@endif
