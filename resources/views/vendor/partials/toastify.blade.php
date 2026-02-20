@if (session()->has('success'))
    <script>
        showToast("success", "{{ session('success') }}");
    </script>
@endif

@if (session()->has('error'))
    <script>
        showToast("error", "{{ session('error') }}");
    </script>
@endif

@if (session()->has('warning'))
    <script>
        showToast("warning", "{{ session('warning') }}");
    </script>
@endif

@if (session()->has('info'))
    <script>
        showToast("info", "{{ session('info') }}");
    </script>
@endif
