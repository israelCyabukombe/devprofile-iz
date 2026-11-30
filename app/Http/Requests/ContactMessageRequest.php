<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * A message sent from the contact form.
 *
 * The form has a hidden "website" field (a honeypot). People never see it, so they leave it empty;
 * spam bots fill in every field they find. A filled-in honeypot means the message came from a bot.
 */
class ContactMessageRequest extends FormRequest
{
    public const string HONEYPOT_FIELD = 'website';

    /**
     * Anyone may send a message; there are no accounts on this site.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            self::HONEYPOT_FIELD => ['nullable', 'string'],
        ];
    }

    /**
     * True when the hidden honeypot field was filled in, which only bots do.
     */
    public function isFromBot(): bool
    {
        return $this->filled(self::HONEYPOT_FIELD);
    }

    public function senderName(): string
    {
        return $this->string('name')->trim()->toString();
    }

    public function senderEmail(): string
    {
        return $this->string('email')->trim()->toString();
    }

    public function messageBody(): string
    {
        return $this->string('message')->trim()->toString();
    }
}
