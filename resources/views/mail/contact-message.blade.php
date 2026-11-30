{{--
    Plain-text email. {!! !!} prints the visitor's text unescaped on purpose: a text email has no HTML,
    so escaping would only turn "O'Brien" into "O&#039;Brien".
--}}
New message from the contact form on your portfolio site.

Name:  {!! $senderName !!}
Email: {!! $senderEmail !!}

{!! $messageBody !!}

---
Reply to this email to answer {!! $senderName !!} directly.
