{{-- Contact page, left column: the message form. ContactController@send handles it. --}}
<section class="contact-card p-3 p-sm-4">
    @if ($wasSent)
        <div class="alert alert-success" role="status">
            Thanks for your message! I'll get back to you by email.
        </div>
    @endif

    @error('contact')
        <div class="alert alert-danger" role="alert">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('contact.send') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label class="form-label" for="contact-name">Name</label>
            <input
                class="form-control @error('name') is-invalid @enderror"
                id="contact-name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                maxlength="100"
                autocomplete="name"
                required
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="contact-email">Email</label>
            <input
                class="form-control @error('email') is-invalid @enderror"
                id="contact-email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                maxlength="255"
                autocomplete="email"
                required
            >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="contact-message">Message</label>
            <textarea
                class="form-control @error('message') is-invalid @enderror"
                id="contact-message"
                name="message"
                rows="6"
                maxlength="5000"
                required
            >{{ old('message') }}</textarea>
            @error('message')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Honeypot: hidden from people (moved off screen, skipped by Tab and screen readers); bots fill it in. --}}
        <div class="contact-honeypot" aria-hidden="true">
            <label for="contact-website">Website</label>
            <input id="contact-website" name="website" type="text" value="" tabindex="-1" autocomplete="off">
        </div>

        <button class="btn btn-primary" type="submit">Send message</button>
    </form>
</section>
