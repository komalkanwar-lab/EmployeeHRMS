<!DOCTYPE html>
<html>
<head>
    <title>Password Reset</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px;">
    <div style="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100 max-width: 600px; margin: 0 auto;">
        <h2 style="color: #333; text-align: center; margin-bottom: 20px;">Password Reset Request</h2>
        <p style="color: #555; line-height: 1.6;">Hello,</p>
        <p style="color: #555; line-height: 1.6;">We received a request to reset the password for your account associated with this email address. If you made this request, please click the button below to reset your password:</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('password.reset', ['token' => $token, 'email' => $email]) }}" style="background-color: #4f46e5; color: #fff; text-decoration: none; padding: 12px 24px; border-radius: 8px; font-weight: bold; display: inline-block;">Reset Password</a>
        </div>
        
        <p style="color: #555; line-height: 1.6;">If you did not request a password reset, no further action is required.</p>
        <p style="color: #777; font-size: 0.9em; margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;">
            If you're having trouble clicking the "Reset Password" button, copy and paste the URL below into your web browser:<br>
            <a href="{{ route('password.reset', ['token' => $token, 'email' => $email]) }}" style="color: #4f46e5; word-break: break-all;">{{ route('password.reset', ['token' => $token, 'email' => $email]) }}</a>
        </p>
    </div>
</body>
</html>
