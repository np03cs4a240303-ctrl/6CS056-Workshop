
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

    <h2>Create Account</h2>

    <form method="POST" action="/register">
        @csrf

        <div>
            <label>Name:</label>
            <input type="text" name="name"
                   value="{{ old('name') }}" required>
            @error('name')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Email:</label>
            <input type="email" name="email"
                   value="{{ old('email') }}" required>
            @error('email')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Password:</label>
            <input type="password" name="password" required>
            @error('password')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Confirm Password:</label>
            <input type="password"
                   name="password_confirmation" required>
        </div>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account?
        <a href="/login">Login here</a>
    </p>

</body>
</html>
