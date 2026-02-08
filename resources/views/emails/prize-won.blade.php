<!doctype html>
<html>
  <body style="font-family: Arial, sans-serif; color: #111;">
    <h2>Congratulations, {{ $user->email }}!</h2>
    <p>You won: <strong>{{ $prize->name }}</strong></p>
    <p>Spin ID: {{ $spin->id }}</p>
    <p>Status: {{ $spin->status }}</p>
    <p>We have applied your prize where possible. If action is required, our team will contact you.</p>
  </body>
</html>
