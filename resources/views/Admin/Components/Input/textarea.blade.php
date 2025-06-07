<div class="form-group">
    <label>{{ $label }}</label>
    <textarea name="{{ $name }}" class="form-control" id="" cols="30" rows="5">{{ $value }}</textarea>
    @error($name)
    <div class="invalid-feedback d-block">
        {{$message}}
    </div>
    @enderror
</div>