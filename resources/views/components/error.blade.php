@props(['name'])
@error($name)
    <p id="{{ $name }}-error" class="mt-1.5 text-sm font-semibold text-brick">{{ $message }}</p>
@enderror
