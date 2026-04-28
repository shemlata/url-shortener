Hello {{ $user['name'] ?? 'User' }}

<p>You have been invited to join.</p>

<p><strong>Email:</strong> {{ $user['email'] }}</p>

<p>Click below to complete your registration:</p>

<a href="{{ $link }}"
   style="padding:10px 15px;background:#28a745;color:white;text-decoration:none;border-radius:5px;">
   Register Now
</a>

<br><br>

<p>Or copy this link:</p>
<p>{{ $link }}</p>