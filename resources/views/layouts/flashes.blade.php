{{-- One-time messages set with ->with('success', ...) or ->with('error', ...) --}}
@if (session('success'))
    <div class="notice notice-success" role="status">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="notice notice-error" role="alert">{{ session('error') }}</div>
@endif
@if (session('status'))
    <div class="notice notice-success" role="status">{{ session('status') }}</div>
@endif
