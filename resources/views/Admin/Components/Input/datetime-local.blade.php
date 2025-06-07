<div class="form-group">
    <label>{{ $label }}</label>
    <input type="datetime-local" class="form-control" name="{{ $name }}" value="{{ $value }}">
    @error($name)
    <div class="invalid-feedback d-block">
        {{$message}}
    </div>
    @enderror
</div>