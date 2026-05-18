<h1>Hello, {{ $user->name }}</h1>
<p>Please click the link below to verify your email:</p>
<a href="{{ url('/email/verify/'.$user->id) }}">Verify Email</a>
