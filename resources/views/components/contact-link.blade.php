{{-- One "other ways to reach me" link on the contact page: an icon, a label and a short hint. --}}
@props(['href', 'label', 'hint'])

<a
    class="contact-link"
    href="{{ $href }}"
    target="_blank"
    rel="noopener noreferrer"
>
    <span class="contact-link-icon">{{ $icon }}</span>
    <span>
        <span class="contact-link-label">{{ $label }}</span>
        <span class="contact-link-hint">{{ $hint }}</span>
    </span>
</a>
