@component('mail::message')
# 🎉 Welcome to CareerVibe!

Hi {{ $userName ?? 'there' }},

{{ $messageBody }}

We’re excited to have you as part of our community. CareerVibe connects talented professionals like you with top
employers across the country.

@component('mail::button', ['url' => config('app.url')])
Visit CareerVibe
@endcomponent

If you have any questions, feel free to reply to this email.

Thanks for joining,
**The CareerVibe Team**
{{ config('app.name') }}
@endcomponent