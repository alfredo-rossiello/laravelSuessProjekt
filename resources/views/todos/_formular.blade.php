<label for="titel">Titel</label>
{{-- Titelfeld; old() behält die Eingabe nach einem auftretenden Fehler --}}
<input type="text" id="titel" name="titel" value="{{ old('titel', $eintrag->titel ?? '') }}" required> 
@error('titel') <p class="fehler">{{ $message }}</p> @enderror 

<label for="beschreibung">Beschreibung (optional)</label>
{{-- Mehrzeiliges Beschreibungsfeld --}}
<textarea id="beschreibung" name="beschreibung" rows="4">{{ old('beschreibung', $eintrag->beschreibung ?? '') }}</textarea> 
@error('beschreibung') <p class="fehler">{{ $message }}</p> @enderror
