<div class="form-group">
    <label>{{ $label }}</label>
    <input type="password" class="form-control" name="{{ $name }}" placeholder="{{ $placeholder }}" value="{{ $value }}">
    @error($name)
    <div class="invalid-feedback d-block">
        {{$message}}
    </div>
    @enderror
</div>