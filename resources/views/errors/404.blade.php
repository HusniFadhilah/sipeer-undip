@extends('errors::layout')

@section('code', '404')
@section('title', __('app.err_404_title'))

@section('illustration', asset('images/error-404.png'))

@section('message')
{{ __('app.err_404_msg') }}
@endsection

@section('actions')
<a href="{{ url('/') }}" class="btn-primary">
    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
        <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5v-5h3v5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354z" />
    </svg>
    {{ __('app.error_home') }}
</a>
<a href="javascript:history.back()" class="btn-secondary">
    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
    </svg>
    {{ __('app.error_back') }}
</a>
@endsection

@section('meta')
{{ __('app.error_system') }}
@endsection
