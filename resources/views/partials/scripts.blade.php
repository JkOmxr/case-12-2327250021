<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
{{-- Alert dari session flash & error validasi --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        @if (session('success')) TM.toast('success', @json(session('success'))); @endif
        @if (session('info')) TM.toast('info', @json(session('info'))); @endif
        @if (session('warning')) TM.alert('warning', 'Perhatian', @json(session('warning'))); @endif
        @if (session('error')) TM.alert('error', 'Terjadi masalah', @json(session('error'))); @endif
        @if ($errors->any()) TM.alert('error', 'Periksa kembali isian kamu', @json($errors->all())); @endif
    });
</script>
