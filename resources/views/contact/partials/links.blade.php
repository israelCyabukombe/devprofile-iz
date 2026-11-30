{{-- Contact page, right column: other ways to reach me. Each link only shows when it is set. --}}
<section class="contact-card p-3 p-sm-4">
    <h2 class="h5 fw-bold mb-3">Other ways to reach me</h2>

    <div class="d-flex flex-column gap-3">
        @if ($personalInfo->linkedin_url)
            <x-contact-link :href="$personalInfo->linkedin_url" label="LinkedIn" hint="Message me on LinkedIn">
                <x-slot:icon><x-icons.linkedin /></x-slot:icon>
            </x-contact-link>
        @endif

        @if ($personalInfo->github_url)
            <x-contact-link :href="$personalInfo->github_url" label="GitHub" hint="See my code">
                <x-slot:icon><x-icons.github /></x-slot:icon>
            </x-contact-link>
        @endif

        @if ($resumeUrl)
            <x-contact-link :href="$resumeUrl" label="Résumé" hint="Download the PDF">
                <x-slot:icon><x-icons.file-text /></x-slot:icon>
            </x-contact-link>
        @endif
    </div>
</section>
