@component('mail::message')
# Welcome {{ $info->name }},
Your registration is successfull. Please complete your profile for approval your account.

Greetings from,<br>
{{ config('app.name') }}
@endcomponent
