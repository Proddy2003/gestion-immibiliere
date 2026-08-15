<div class="row g-4">

    {{-- ── Colonne principale ── --}}
    <div class="col-lg-8">

        {{-- Infos générales --}}
        <div class="p-4 rounded-3 mb-4" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
            <h5 class="fw-bold mb-4" style="font-size:.95rem;color:#1f2937">
                <i class="bi bi-info-circle-fill me-2" style="color:#1a6fc4"></i>Informations générales
            </h5>
            <div class="row g-3">
                @if($isAgent ?? false)
                    <div class="col-12">
                        <label class="form-label">Propriétaire</label>
                        <select name="user_id" class="form-select">
                            <option value="">— Sélectionner —</option>
                            @foreach($proprietaires ?? [] as $p)
                                <option value="{{ $p->id }}" {{ old('user_id', $bien->user_id ?? '') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nom_complet }} — {{ $p->email }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-12">
                    <label class="form-label">Nom du bien <span class="text-danger">*</span></label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                           value="{{ old('nom', $bien->nom ?? '') }}" placeholder="Ex: Appartement F3 Moderne" required />
                    @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Type <span class="text-danger">*</span></label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                        @foreach(['appartement'=>'Appartement','villa'=>'Villa','terrain'=>'Terrain','commerce'=>'Commerce','bureau'=>'Bureau'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('type', $bien->type ?? '') === $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                    @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Opération <span class="text-danger">*</span></label>
                    <select name="operation" class="form-select @error('operation') is-invalid @enderror" required>
                        <option value="location" {{ old('operation', $bien->operation ?? '') === 'location' ? 'selected' : '' }}>Location</option>
                        <option value="vente"    {{ old('operation', $bien->operation ?? '') === 'vente'    ? 'selected' : '' }}>Vente</option>
                    </select>
                    @error('operation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Prix (FCFA) <span class="text-danger">*</span></label>
                    <input type="number" name="prix" class="form-control @error('prix') is-invalid @enderror"
                           value="{{ old('prix', $bien->prix ?? '') }}" placeholder="350000" min="0" required />
                    @error('prix')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                @if($isAgent ?? false)
                    <div class="col-md-4">
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-select">
                            @foreach(['libre'=>'Libre','occupe'=>'Occupé','sous_compromis'=>'Sous compromis','vendu_loue'=>'Vendu/Loué'] as $v=>$l)
                                <option value="{{ $v }}" {{ old('statut', $bien->statut ?? 'libre') === $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"
                              placeholder="Décrivez le bien...">{{ old('description', $bien->description ?? '') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Localisation --}}
        <div class="p-4 rounded-3 mb-4" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
            <h5 class="fw-bold mb-4" style="font-size:.95rem;color:#1f2937">
                <i class="bi bi-geo-alt-fill me-2" style="color:#17a876"></i>Localisation
            </h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Ville <span class="text-danger">*</span></label>
                    <input type="text" name="ville" class="form-control @error('ville') is-invalid @enderror"
                           value="{{ old('ville', $bien->ville ?? '') }}" placeholder="Dakar" required />
                    @error('ville')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Quartier</label>
                    <input type="text" name="quartier" class="form-control"
                           value="{{ old('quartier', $bien->quartier ?? '') }}" placeholder="Plateau" />
                </div>
                <div class="col-12">
                    <label class="form-label">Adresse</label>
                    <input type="text" name="adresse" class="form-control"
                           value="{{ old('adresse', $bien->adresse ?? '') }}" placeholder="Rue 10, Villa 5" />
                </div>
            </div>
        </div>

        {{-- Caractéristiques --}}
        <div class="p-4 rounded-3 mb-4" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
            <h5 class="fw-bold mb-4" style="font-size:.95rem;color:#1f2937">
                <i class="bi bi-list-check me-2" style="color:#6c5ce7"></i>Caractéristiques
            </h5>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Surface (m²)</label>
                    <input type="number" name="surface" class="form-control"
                           value="{{ old('surface', $bien->surface ?? '') }}" placeholder="85" min="0" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">Chambres</label>
                    <input type="number" name="chambres" class="form-control"
                           value="{{ old('chambres', $bien->chambres ?? '') }}" placeholder="3" min="0" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">Salles de bain</label>
                    <input type="number" name="salles_bain" class="form-control"
                           value="{{ old('salles_bain', $bien->salles_bain ?? '') }}" placeholder="2" min="0" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">Étage</label>
                    <input type="number" name="etage" class="form-control"
                           value="{{ old('etage', $bien->etage ?? '') }}" placeholder="0=RDC" min="0" />
                </div>
                <div class="col-12">
                    <div class="d-flex flex-wrap gap-4">
                        @foreach(['parking'=>'Parking','climatisation'=>'Climatisation','meuble'=>'Meublé'] as $f=>$l)
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="{{ $f }}" id="{{ $f }}"
                                    {{ old($f, $bien->$f ?? false) ? 'checked' : '' }} />
                                <label class="form-check-label fw-semibold" for="{{ $f }}" style="font-size:.875rem">{{ $l }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Colonne droite ── --}}
    <div class="col-lg-4">

        {{-- Publication --}}
        @if($isAgent ?? false)
            <div class="p-4 rounded-3 mb-4" style="background:#fff;border:1.5px solid #e5e7eb">
                <h5 class="fw-bold mb-3" style="font-size:.95rem;color:#1f2937">
                    <i class="bi bi-eye-fill me-2" style="color:#17a876"></i>Publication
                </h5>
                <div class="d-flex flex-column gap-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="valide" id="valide"
                            {{ old('valide', $bien->valide ?? false) ? 'checked' : '' }} />
                        <label class="form-check-label fw-semibold" for="valide" style="font-size:.875rem">Validé</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="actif" id="actif"
                            {{ old('actif', $bien->actif ?? true) ? 'checked' : '' }} />
                        <label class="form-check-label fw-semibold" for="actif" style="font-size:.875rem">Actif (visible)</label>
                    </div>
                </div>
            </div>
        @endif

        {{-- Photos --}}
        <div class="p-4 rounded-3 mb-4" style="background:#fff;border:1.5px solid #e5e7eb">
            <h5 class="fw-bold mb-3" style="font-size:.95rem;color:#1f2937">
                <i class="bi bi-images me-2" style="color:#6c5ce7"></i>Photos
            </h5>
            @if(isset($bien) && $bien->images->isNotEmpty())
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach($bien->images as $img)
                        <div class="position-relative">
                            <img src="{{ asset('storage/'.$img->chemin) }}" class="rounded-2"
                                 style="width:72px;height:72px;object-fit:cover" alt="" />
                        </div>
                    @endforeach
                </div>
            @endif
            <div class="upload-zone" id="uploadZone" onclick="document.getElementById('imagesInput').click()" style="cursor:pointer">
                <i class="bi bi-cloud-upload" style="font-size:1.75rem;color:#9ca3af;display:block;margin-bottom:.5rem"></i>
                <p class="mb-1 fw-semibold" style="font-size:.875rem;color:#374151">Cliquez pour ajouter des photos</p>
                <p class="mb-0" style="font-size:.72rem;color:#9ca3af">PNG, JPG — max 5MB</p>
                <input type="file" name="images[]" id="imagesInput" class="d-none" multiple accept="image/*"
                       onchange="previewImgs(this)" />
            </div>
            <div id="imgPreview" class="d-flex flex-wrap gap-2 mt-2"></div>
        </div>

        {{-- Boutons --}}
        <button type="submit" class="btn w-100 rounded-3 fw-bold py-2 mb-2"
                style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.9rem;box-shadow:0 4px 12px rgba(26,111,196,.35);transition:all .2s"
                onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">
            <i class="bi bi-check-lg me-2"></i>
            {{ isset($bien) ? 'Enregistrer les modifications' : 'Créer le bien' }}
        </button>
        <a href="{{ ($isAgent??false) ? route('agent.biens.index') : route('proprietaire.biens.index') }}"
           class="btn w-100 rounded-3 fw-semibold py-2"
           style="background:#f3f4f6;color:#6b7280;border:none">Annuler</a>
    </div>
</div>

@push('scripts')
    <script>
        function previewImgs(input) {
            const preview = document.getElementById('imgPreview');
            preview.innerHTML = '';
            Array.from(input.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.innerHTML += `<img src="${e.target.result}" style="width:72px;height:72px;object-fit:cover;border-radius:.4rem" />`;
                };
                reader.readAsDataURL(file);
            });
        }
    </script>
@endpush
