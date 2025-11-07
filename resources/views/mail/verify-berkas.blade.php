@component('mail::message')

# {{ $messageBody }}

Hai **{{ $name }}**,

Kami dengan hormat ingin menginformasikan hasil seleksi Berkas Penerimaan Peserta Didik Baru (PPDB) MAN 1 PATI.
@component('mail::subcopy')
@switch($status)
    @case('4')
        Kami dengan bangga mengumumkan bahwa Anda telah **LOLOS** Verifikasi Berkas PPDB  MAN 1 PATI. 
    @break
    @default
        Kami mohon maaf, Anda **TIDAK LOLOS** Verifikasi Berkas PPDB MAN 1 PATI.
@endswitch
@endcomponent

Terima kasih atas partisipasi Anda dalam proses seleksi ini. Kami mendoakan yang terbaik untuk masa depan Anda.

Hormat kami,  
**Panitia PPDB MAN 1 PATI**  
**{{ config('app.name') }}**

@endcomponent
