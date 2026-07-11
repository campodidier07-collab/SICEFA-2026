@push('head')
    <!-- select2-4.1.0-rc.0 -->
    <link rel="stylesheet" href="{{ asset('libs/select2-4.1.0-rc.0/dist/css/select2.min.css') }}">
    {{-- plugin select2-bootstrap-5-theme-1.3.0 --}}
    <link rel="stylesheet" href="{{ asset('libs/select2-4.1.0-rc.0/plugins/select2-bootstrap-5-theme-1.3.0/select2-bootstrap-5-theme.min.css') }}">
@endpush

@push('scripts')
    <!-- select2-4.1.0-rc.0 -->
    <script src="{{ asset('libs/select2-4.1.0-rc.0/dist/js/select2.min.js') }}"></script>
@endpush
