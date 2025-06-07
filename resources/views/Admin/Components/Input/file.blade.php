<div class="form-group">
    <label>{{ $label }}</label>
    <input type="file" class="form-control" name="{{ $name }}">
    @error($name)
    <div class="invalid-feedback d-block">
        {{$message}}
    </div>
    @enderror
</div>