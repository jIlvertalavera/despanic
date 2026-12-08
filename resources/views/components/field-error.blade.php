@props(['name'])

@error($name)
    <p data-server-error-for="{{ $name }}"
       role="alert"
       class="mt-1.5 flex items-center gap-1.5 text-xs font-semibold"
       style="color: #B91C1C;">
        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>{{ $message }}</span>
    </p>
@enderror
