<h2>Welcome {{ $employee->name }}</h2>

<p>Your profile has been created successfully.</p>

<p><strong>Login Details:</strong></p>

<p>Email: {{ $employee->email }}</p>
<p>Password: 12345678</p>

<p>Login here:</p>
<p>
    <a href="{{ url('/login') }}">Click to Login</a>
</p>


<p>Thank you!</p>