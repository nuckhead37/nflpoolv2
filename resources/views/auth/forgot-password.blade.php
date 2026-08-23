@include('partials/header')

<div class="login-container">
    <h2>Forgot Password?</h2>

    <p>Enter your email address and we'll send you instructions to reset your password.</p>

    @if(session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif

    @if($errors->any())
        <p class="validation-error">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <input
            type="email"
            name="email"
            placeholder="Email address"
            value="{{ old('email') }}"
            required
        >

        <button type="submit">Send Reset Link</button>
    </form>

    <a href="{{ route('login') }}" class="forgot-password">
        Back to Login
    </a>
</div>

@include('partials/footer')