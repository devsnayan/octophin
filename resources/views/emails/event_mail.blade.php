@component('mail::message')
<h1>Dear {{ $mail->name }},</h1><br>

<p>{{ $mail->mail_body }}</p>

With Thanks & Regards,<br>
Most. Israt Jahan<br>
Assistant Office Secretary<br>
Octophin.
@endcomponent