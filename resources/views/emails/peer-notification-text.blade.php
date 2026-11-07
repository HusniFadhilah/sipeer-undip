{{ $headerText }}

{{ $badgeText }}
{{ $greetingText }}

{{ $emailBodyText }}

@if($responseUrl && $responseType !== 'none')
{{ $responseQuestion ?: __('app.newsletter_response_email_prompt') }}
@if($responseType === 'yes_no')
{{ __('app.newsletter_response_yes') }}: {{ $responseUrl }}?choice=yes
{{ __('app.newsletter_response_no') }}: {{ $responseUrl }}?choice=no
@elseif($responseType === 'options')
@foreach($responseOptions as $option)
{{ $option }}: {{ $responseUrl }}?choice={{ rawurlencode($option) }}
@endforeach
@else
{{ __('app.newsletter_response_button') }}: {{ $responseUrl }}
@endif
@endif

{{ $footerText }}
