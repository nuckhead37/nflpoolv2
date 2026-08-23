@include('partials/header')

<div class="login-container">
    <h2>Reset Password</h2>

    @if($errors->any())
        <p class="validation-error">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <input
            type="email"
            name="email"
            placeholder="Email address"
            value="{{ old('email', $email) }}"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="New password"
            required
        >

        <input
            type="password"
            name="password_confirmation"
            placeholder="Confirm new password"
            required
        >

        <button type="submit">Reset Password</button>
    </form>

    <a href="{{ route('login') }}" class="forgot-password">
        Back to Login
    </a>
</div>

@include('partials/footer')