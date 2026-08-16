@extends('layouts.dashboard')
@section('title', isset($bien) ? 'Modifier' : 'Ajouter un bien')
@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('proprietaire.biens.index') }}" class="btn rounded-3 p-0 d-flex align-items-center justify-content-center"
           style="background:#f3f4f6;border:none;color:#374151;width:36px;height:36px">
            <i class="bi bi-arrow-left"></i></a>
        <h1 class="fw-bold mb-0" style="font-size:1.4rem;color:#1f2937">
            {{ isset($bien) ? 'Modifier — '.$bien->nom : 'Ajouter un bien' }}</h1>
    </div>
    <form action="{{ isset($bien) ? route('proprietaire.biens.update',$bien) : route('proprietaire.biens.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf @if(isset($bien)) @method('PUT') @endif
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="p-4 rounded-3 mb-4" style="background:#fff;border:1.5px solid #e5e7eb">
                    <h5 class="fw-bold mb-4" style="font-size:.95rem;color:#1f2937">
                        <i class="bi bi-info-circle-fill me-2" style="color:#1a6fc4"></i>Informations</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nom du bien <span class="text-danger">*</span></label>
                            <input type="text" name="nom" class="form-control" value="{{ old('nom',$bien->nom??'') }}" required />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                @foreach(['appartement'=>'Appartement','villa'=>'Villa','terrain'=>'Terrain','commerce'=>'Commerce','bureau'=>'Bureau'] as $v=>$l)
                                    <option value="{{ $v }}" {{ old('type',$bien->type??'') === $v ? 'selected' : '' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Opération <span class="text-danger">*</span></label>
                            <select name="operation" class="form-select" required>
                                <option value="location" {{ old('operation',$bien->operation??'') === 'location' ? 'selected' : '' }}>Location</option>
                                <option value="vente"    {{ old('operation',$bien->operation??'') === 'vente'    ? 'selected' : '' }}>Vente</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Prix (FCFA) <span class="text-danger">*</span></label>
                            <input type="number" name="prix" class="form-control" value="{{ old('prix',$bien->prix??'') }}" required min="0" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ville <span class="text-danger">*</span></label>
                            <input type="text" name="ville" class="form-control" value="{{ old('ville',$bien->ville??'') }}" required />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Quartier</label>
                            <input type="text" name="quartier" class="form-control" value="{{ old('quartier',$bien->quartier??'') }}" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Surface (m²)</label>
                            <input type="number" name="surface" class="form-control" value="{{ old('surface',$bien->surface??'') }}" min="0" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Chambres</label>
                            <input type="number" name="chambres" class="form-control" value="{{ old('chambres',$bien->chambres??'') }}" min="0" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Salles de bain</label>
                            <input type="number" name="salles_bain" class="form-control" value="{{ old('salles_bain',$bien->salles_bain??'') }}" min="0" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Étage</label>
                            <input type="number" name="etage" class="form-control" value="{{ old('etage',$bien->etage??'') }}" min="0" />
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description',$bien->description??'') }}</textarea>
                        </div>
                        <div class="col-12">
                            <div class="d-flex gap-4">
                                @foreach(['parking'=>'Parking','climatisation'=>'Climatisation','meuble'=>'Meublé'] as $f=>$l)
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="{{ $f }}" id="{{ $f }}"
                                            {{ old($f,$bien->$f??false) ? 'checked' : '' }} />
                                        <label class="form-check-label fw-semibold" for="{{ $f }}" style="font-size:.875rem">{{ $l }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-4 rounded-3 mb-4" style="background:#fff;border:1.5px solid #e5e7eb">
                    <h5 class="fw-bold mb-3" style="font-size:.95rem;color:#1f2937">
                        <i class="bi bi-images me-2" style="color:#6c5ce7"></i>Photos</h5>
                    @if(isset($bien) && $bien->images->isNotEmpty())
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach($bien->images as $img)
                                <div class="position-relative">
                                    <img src="{{ asset('storage/'.$img->chemin) }}" class="rounded-2"
                                         style="width:60px;height:60px;object-fit:cover;{{ $img->principale ? 'outline:2px solid #17a876;outline-offset:1px' : '' }}" />
                                    <form action="{{ route('proprietaire.biens.images.destroy', $img) }}" method="POST"
                                          onsubmit="return confirm('Supprimer cette photo ?')"
                                          style="position:absolute;top:-6px;right:-6px">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                style="width:20px;height:20px;border-radius:50%;background:#ef4444;color:#fff;border:2px solid #fff;font-size:.65rem;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;padding:0">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                    @if(!$img->principale)
                                        <form action="{{ route('proprietaire.biens.images.principale', $img) }}" method="POST"
                                              title="Définir comme photo principale"
                                              style="position:absolute;bottom:-6px;left:-6px">
                                            @csrf
                                            <button type="submit"
                                                    style="width:20px;height:20px;border-radius:50%;background:#fff;color:#e08c1a;border:1.5px solid #e5e7eb;font-size:.65rem;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;padding:0">
                                                <i class="bi bi-star"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span title="Photo principale"
                                              style="position:absolute;bottom:-6px;left:-6px;width:20px;height:20px;border-radius:50%;background:#17a876;color:#fff;font-size:.65rem;line-height:1;display:flex;align-items:center;justify-content:center">
                                            <i class="bi bi-star-fill"></i>
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <div class="upload-zone" onclick="document.getElementById('imgs').click()" style="cursor:pointer">
                        <i class="bi bi-cloud-upload" style="font-size:1.5rem;color:#9ca3af;display:block;margin-bottom:.4rem"></i>
                        <p class="mb-0 fw-semibold" style="font-size:.855rem;color:#374151">Cliquez pour ajouter des photos</p>
                        <input type="file" name="images[]" id="imgs" class="d-none" multiple accept="image/*"
                               onchange="Array.from(this.files).forEach(f=>{const r=new FileReader();r.onload=e=>{document.getElementById('prev').innerHTML+=`<img src='${e.target.result}' style='width:60px;height:60px;object-fit:cover;border-radius:.4rem'>`};r.readAsDataURL(f)})" />
                    </div>
                    <div id="prev" class="d-flex flex-wrap gap-2 mt-2"></div>
                </div>
                <button type="submit" class="btn w-100 rounded-3 fw-bold py-2"
                        style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.9rem">
                    <i class="bi bi-check-lg me-2"></i>{{ isset($bien) ? 'Enregistrer' : 'Créer le bien' }}</button>
                <a href="{{ route('proprietaire.biens.index') }}" class="btn w-100 rounded-3 fw-semibold py-2 mt-2"
                   style="background:#f3f4f6;color:#6b7280;border:none">Annuler</a>
            </div>
        </div>
    </form>
@endsection
