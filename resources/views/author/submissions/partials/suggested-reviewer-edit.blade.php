<div class="reviewer-block submission-section md-card" style="margin-bottom: 1rem; position: relative;">
    <div class="section-header" style="margin-bottom: 0.5rem;">
        <span class="material-icons">person</span>
        <h3 style="font-size: 1.1rem; margin: 0;">Reviewer #{{ $idx + 1 }}</h3>
        @if($editable)
        <button type="button" class="btn btn-outline remove-reviewer-btn" style="margin-left:auto;" title="Remove Reviewer">
            <span class="material-icons">close</span>
        </button>
        @endif
    </div>
    @if(!empty($reviewer->id))
        <input type="hidden" name="suggested_reviewers[{{ $idx }}][id]" value="{{ $reviewer->id }}">
    @endif
    <div class="form-row">
        <div class="form-col">
            <label class="form-label">First Name</label>
            <input type="text" name="suggested_reviewers[{{ $idx }}][firstname]" class="form-input" value="{{ old('suggested_reviewers.'.$idx.'.firstname', $reviewer->firstname ?? '') }}" placeholder="First Name" @if(!$editable) disabled @endif>
        </div>
        <div class="form-col">
            <label class="form-label">Last Name</label>
            <input type="text" name="suggested_reviewers[{{ $idx }}][lastname]" class="form-input" value="{{ old('suggested_reviewers.'.$idx.'.lastname', $reviewer->lastname ?? '') }}" placeholder="Last Name" @if(!$editable) disabled @endif>
        </div>
    </div>
    <div class="form-row">
        <div class="form-col">
            <label class="form-label">Email</label>
            <input type="email" name="suggested_reviewers[{{ $idx }}][email]" class="form-input" value="{{ old('suggested_reviewers.'.$idx.'.email', $reviewer->email ?? '') }}" placeholder="Email" @if(!$editable) disabled @endif>
        </div>
        <div class="form-col">
            <label class="form-label">Affiliation</label>
            <input type="text" name="suggested_reviewers[{{ $idx }}][affiliation]" class="form-input" value="{{ old('suggested_reviewers.'.$idx.'.affiliation', $reviewer->affiliation ?? '') }}" placeholder="Affiliation" @if(!$editable) disabled @endif>
        </div>
    </div>
    <div class="form-group">
        <label class="form-label">Notes</label>
        <input type="text" name="suggested_reviewers[{{ $idx }}][notes]" class="form-input" value="{{ old('suggested_reviewers.'.$idx.'.notes', $reviewer->notes ?? '') }}" placeholder="Notes (optional)" @if(!$editable) disabled @endif>
    </div>
</div> 