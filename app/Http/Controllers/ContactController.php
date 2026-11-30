<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Mail\ContactMessageMail;
use App\Models\PersonalInfo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ContactController extends Controller
{
    public const string STATUS_SENT = 'sent';

    /**
     * Show the contact form and the profile links.
     */
    public function show(): View
    {
        $personalInfo = PersonalInfo::query()->first();

        return view('contact.index', [
            'personalInfo' => $personalInfo,
            'resumeUrl' => $this->findResumeUrl($personalInfo),
            'seo' => $this->buildSeoTags($personalInfo),
            'wasSent' => session('contactStatus') === self::STATUS_SENT,
        ]);
    }

    /**
     * Email the message to the profile's address. Bot messages are dropped quietly,
     * so the bot can't tell that the honeypot caught it.
     */
    public function send(ContactMessageRequest $request): RedirectResponse
    {
        if ($request->isFromBot()) {
            return $this->redirectWithSuccess();
        }

        $recipientEmail = $this->findRecipientEmail();

        if ($recipientEmail === null) {
            return $this->redirectWithError('The contact form is not set up yet. Please reach out on LinkedIn instead.');
        }

        $mail = new ContactMessageMail(
            senderName: $request->senderName(),
            senderEmail: $request->senderEmail(),
            messageBody: $request->messageBody(),
        );

        try {
            Mail::to($recipientEmail)->send($mail);
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return $this->redirectWithError('Your message could not be sent right now. Please try again later or reach out on LinkedIn.');
        }

        return $this->redirectWithSuccess();
    }

    /**
     * Messages go to the email address stored on the profile.
     */
    private function findRecipientEmail(): ?string
    {
        $personalInfo = PersonalInfo::query()->first();

        if ($personalInfo === null) {
            return null;
        }

        return $personalInfo->email;
    }

    /**
     * The résumé PDF lives in public/; its file name has spaces, so it is URL-encoded.
     */
    private function findResumeUrl(?PersonalInfo $personalInfo): ?string
    {
        if ($personalInfo === null || $personalInfo->resume_path === null) {
            return null;
        }

        return asset(rawurlencode($personalInfo->resume_path));
    }

    /**
     * Values for <x-seo-meta>. The contact page has no photo or JSON-LD of its own.
     *
     * @return array{title: string, description: string, canonicalUrl: string, imageUrl: null, imageAlt: null, structuredData: null}
     */
    private function buildSeoTags(?PersonalInfo $personalInfo): array
    {
        $title = 'Contact';
        $description = 'Send a message through the contact form.';

        if ($personalInfo !== null) {
            $title = 'Contact — '.$personalInfo->fullName();
            $description = 'Get in touch with '.$personalInfo->fullName().', '.$personalInfo->job_title.'.';
        }

        return [
            'title' => $title,
            'description' => $description,
            'canonicalUrl' => route('contact'),
            'imageUrl' => null,
            'imageAlt' => null,
            'structuredData' => null,
        ];
    }

    /**
     * Redirect back to the form after sending, so refreshing the page doesn't send the message again.
     */
    private function redirectWithSuccess(): RedirectResponse
    {
        return redirect()
            ->route('contact')
            ->with('contactStatus', self::STATUS_SENT);
    }

    private function redirectWithError(string $errorMessage): RedirectResponse
    {
        return redirect()
            ->route('contact')
            ->withInput()
            ->withErrors(['contact' => $errorMessage]);
    }
}
