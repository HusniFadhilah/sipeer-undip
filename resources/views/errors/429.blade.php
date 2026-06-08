@extends('errors::layout')

@section('code', '429')
@section('title', 'Terlalu Banyak Permintaan')

@section('illustration', "asset('images/error-404.png')")

@section('message')
Anda telah melakukan terlalu banyak permintaan dalam waktu singkat. Mohon tunggu sebentar sebelum mencoba lagi untuk menjaga keamanan sistem.
@endsection

@section('actions')
<a href="javascript:setTimeout(()=>window.location.reload(), 5000); this.textContent='Tunggu 5 detik...'; this.style.opacity='.6'; void 0" class="btn-primary" id="retry-btn">
    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
        <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z" />
        <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466" />
    </svg>
    Coba Lagi
</a>
<a href="{{ url('/') }}" class="btn-secondary">
    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
        <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5v-5h3v5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354z" />
    </svg>
    Beranda
</a>
@endsection

@push('styles')
<style>
    .error-message {
        background: #fef2f2;
        border-left: 4px solid #ef4444;
        padding: 14px 18px;
        border-radius: 10px;
        color: #b91c1c;
        text-align: left;
    }

</style>
@endpush
