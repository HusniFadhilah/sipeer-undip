@if(($responseUrl || $responsePreview) && $responseType !== 'none')
            <div style="margin-top:24px;padding:20px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc;">
                <p style="margin:0 0 12px;font-size:13px;font-weight:700;color:#334155;">
                    {{ $responseQuestion ?: __('app.newsletter_response_email_prompt') }}
                </p>
                @if($responseType === 'yes_no')
                    <a href="{{ $responseUrl ? $responseUrl . '?choice=yes' : '#response-preview' }}" style="display:inline-block;margin:0 8px 6px 0;padding:9px 18px;border-radius:6px;background:#15803d;color:#fff;text-decoration:none;font-weight:700;">{{ __('app.newsletter_response_yes') }}</a>
                    <a href="{{ $responseUrl ? $responseUrl . '?choice=no' : '#response-preview' }}" style="display:inline-block;margin:0 8px 6px 0;padding:9px 18px;border-radius:6px;background:#dc2626;color:#fff;text-decoration:none;font-weight:700;">{{ __('app.newsletter_response_no') }}</a>
                @elseif($responseType === 'options')
                    @foreach($responseOptions as $option)
                        <a href="{{ $responseUrl ? $responseUrl . '?choice=' . rawurlencode($option) : '#response-preview' }}" style="display:inline-block;margin:0 8px 6px 0;padding:9px 14px;border-radius:6px;background:#F37021;color:#fff;text-decoration:none;font-weight:700;">{{ $option }}</a>
                    @endforeach
                @else
                    <a href="{{ $responseUrl ?: '#response-preview' }}" style="display:inline-block;padding:10px 18px;border-radius:6px;background:#F37021;color:#fff;text-decoration:none;font-weight:700;">{{ __('app.newsletter_response_button') }}</a>
                @endif
            </div>
        @endif
