<?php

use App\Mail\ContactMessageMail;
use App\Models\PersonalInfo;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;

/**
 * A valid form submission, with optional overrides.
 *
 * @param  array<string, string>  $overrides
 * @return array<string, string>
 */
function validContactMessage(array $overrides = []): array
{
    $message = [
        'name' => 'Grace Hopper',
        'email' => 'grace@example.com',
        'message' => 'Hello! I would like to talk about a role on our team.',
        'website' => '',
    ];

    return array_merge($message, $overrides);
}

test('the navbar links to the contact page', function () {
    $response = $this->get(route('home'));

    $response->assertSee('href="'.route('contact').'"', false);
});

test('the contact page shows the form and the other links', function () {
    PersonalInfo::factory()->create([
        'github_url' => 'https://github.com/example',
        'linkedin_url' => 'https://www.linkedin.com/in/example',
        'resume_path' => 'ISRAEL CYABUKOMBE RESUME.pdf',
    ]);

    $response = $this->get(route('contact'));

    $response->assertOk()
        ->assertSee('action="'.route('contact.send').'"', false)
        ->assertSee('name="name"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="message"', false)
        ->assertSee('href="https://www.linkedin.com/in/example"', false)
        ->assertSee('href="https://github.com/example"', false)
        ->assertSee('href="'.asset('ISRAEL%20CYABUKOMBE%20RESUME.pdf').'"', false);
});

test('the contact page never shows the profile email address', function () {
    PersonalInfo::factory()->create(['email' => 'owner@example.com']);

    $response = $this->get(route('contact'));

    $response->assertDontSee('owner@example.com')
        ->assertDontSee('mailto:', false);
});

test('the contact page hides links that are not set', function () {
    PersonalInfo::factory()->create([
        'github_url' => null,
        'linkedin_url' => null,
        'resume_path' => null,
    ]);

    $response = $this->get(route('contact'));

    $response->assertOk()
        ->assertDontSee('class="contact-link"', false);
});

test('the contact page has its own title and canonical URL', function () {
    PersonalInfo::factory()->create(['first_name' => 'Ada', 'last_name' => 'Lovelace']);

    $response = $this->get(route('contact'));

    $response->assertSee('<title>Contact — Ada Lovelace</title>', false)
        ->assertSee('<link rel="canonical" href="'.route('contact').'">', false);
});

test('the contact page still loads before the database is seeded', function () {
    $response = $this->get(route('contact'));

    $response->assertOk()
        ->assertSee('Contact coming soon')
        ->assertDontSee('<form', false);
});

test('a valid message is emailed to the profile address with the visitor as reply-to', function () {
    Mail::fake();
    PersonalInfo::factory()->create(['email' => 'owner@example.com']);

    $response = $this->post(route('contact.send'), validContactMessage());

    $response->assertRedirect(route('contact'))
        ->assertSessionHas('contactStatus', 'sent');

    Mail::assertSent(ContactMessageMail::class, function (ContactMessageMail $mail): bool {
        return $mail->hasTo('owner@example.com')
            && $mail->hasReplyTo('grace@example.com', 'Grace Hopper')
            && $mail->messageBody === 'Hello! I would like to talk about a role on our team.';
    });
});

test('the page thanks the visitor after sending', function () {
    Mail::fake();
    PersonalInfo::factory()->create();

    $response = $this->followingRedirects()->post(route('contact.send'), validContactMessage());

    $response->assertSee('Thanks for your message!');
});

test('the form rejects invalid input and keeps what was typed', function (array $invalidFields, string $fieldWithError, string $keptField) {
    Mail::fake();
    PersonalInfo::factory()->create();

    $response = $this->from(route('contact'))
        ->post(route('contact.send'), validContactMessage($invalidFields));

    $response->assertRedirect(route('contact'))
        ->assertSessionHasErrors($fieldWithError)
        ->assertSessionHasInput($keptField);

    Mail::assertNothingSent();
})->with([
    'missing name' => [['name' => ''], 'name', 'email'],
    'missing email' => [['email' => ''], 'email', 'name'],
    'invalid email' => [['email' => 'not-an-email'], 'email', 'name'],
    'missing message' => [['message' => ''], 'message', 'name'],
    'message too short' => [['message' => 'Hi'], 'message', 'name'],
    'message too long' => [['message' => str_repeat('a', 5001)], 'message', 'name'],
]);

test('a filled-in honeypot is treated as a bot: nothing is sent, but it looks like success', function () {
    Mail::fake();
    PersonalInfo::factory()->create();

    $response = $this->post(route('contact.send'), validContactMessage(['website' => 'https://spam.example']));

    $response->assertRedirect(route('contact'))
        ->assertSessionHas('contactStatus', 'sent');

    Mail::assertNothingSent();
});

test('the form allows 5 submissions per 10 minutes, then answers 429', function () {
    Mail::fake();
    PersonalInfo::factory()->create();

    for ($attempt = 1; $attempt <= 5; $attempt++) {
        $this->post(route('contact.send'), validContactMessage())->assertRedirect(route('contact'));
    }

    $this->post(route('contact.send'), validContactMessage())->assertTooManyRequests();

    Mail::assertSentCount(5);
});

test('the visitor sees an error and keeps their text when the mail server fails', function () {
    PersonalInfo::factory()->create();
    Mail::shouldReceive('to')->andThrow(new TransportException('Mail server is down'));

    $response = $this->post(route('contact.send'), validContactMessage());

    $response->assertRedirect(route('contact'))
        ->assertSessionHasErrors('contact')
        ->assertSessionHasInput('message');
});

test('nothing is sent before the database is seeded', function () {
    Mail::fake();

    $response = $this->post(route('contact.send'), validContactMessage());

    $response->assertSessionHasErrors('contact');
    Mail::assertNothingSent();
});

test('the email shows the visitor details and message as plain text', function () {
    $mail = new ContactMessageMail(
        senderName: "Liam O'Brien",
        senderEmail: 'liam@example.com',
        messageBody: 'Are you open to <b>new</b> roles?',
    );

    $mail->assertHasSubject("Portfolio contact from Liam O'Brien")
        ->assertSeeInText("Name:  Liam O'Brien")
        ->assertSeeInText('Email: liam@example.com')
        ->assertSeeInText('Are you open to <b>new</b> roles?');
});
