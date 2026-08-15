<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Mail\SendOTPMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class ForgotPasswordController extends Controller
{
    // ==========================================
    // 1. TAMPILKAN FORM LUPA PASSWORD (INPUT EMAIL)
    // ==========================================
    public function showEmailForm()
    {
        return view('auth.forgot-password');
    }

    // ==========================================
    // 2. GENERATE OTP & KIRIM EMAIL
    // ==========================================
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:user,email',
        ], [
            'email.exists' => 'Email ini tidak terdaftar di sistem kami.'
        ]);

        $user = User::where('email', $request->email)->first();

        // Generate 6 digit OTP
        $otp = strval(rand(100000, 999999));
        
        // Save OTP code and set expiry to 15 minutes
        $user->otp_code = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(15);
        $user->save();

        $htmlContent = view('emails.otp', ['otpCode' => $otp, 'userName' => $user->nama])->render();

        $sent = false;
        $errorMsg = '';

        // Try Brevo HTTP API first (extremely fast, no queue worker required)
        $apiKey = env ('MAIL_PASSWORD');
        if ($apiKey && str_starts_with($apiKey, 'xsmtpsib-')) {
            try {
                $response = Http::withHeaders([
                    'api-key' => $apiKey,
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])->post('https://api.brevo.com/v3/smtp/email', [
                    'sender' => [
                        'name' => config('mail.from.name', 'KPHL BUKIT BARISAN'),
                        'email' => config('mail.from.address', 'rahmadinaisra2@gmail.com')
                    ],
                    'to' => [
                        [
                            'email' => $user->email,
                            'name' => $user->nama
                        ]
                    ],
                    'subject' => 'Kode OTP Lupa Password Anda',
                    'htmlContent' => $htmlContent
                ]);

                if ($response->successful()) {
                    $sent = true;
                } else {
                    $errorMsg = 'Brevo API response: ' . $response->body();
                }
            } catch (\Exception $e) {
                $errorMsg = 'Brevo API error: ' . $e->getMessage();
            }
        }

        // Fallback to standard SMTP if Brevo API fails or is not configured
        if (!$sent) {
            // Bypass SSL verification for local development (resolves OpenSSL certificate verify failed on Windows)
            config([
                'mail.mailers.smtp.stream' => [
                    'ssl' => [
                        'allow_self_signed' => true,
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                    ]
                ]
            ]);

            try {
                Mail::send('emails.otp', ['otpCode' => $otp, 'userName' => $user->nama], function ($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Kode OTP Lupa Password Anda');
                });
                $sent = true;
            } catch (\Exception $e) {
                $errorMsg = 'SMTP error: ' . $e->getMessage();
            }
        }

        if (!$sent) {
            return back()->withErrors(['email' => 'Gagal mengirim email: ' . $errorMsg]);
        }

        // Store email temporarily in session to proceed with verification
        session(['otp_email' => $user->email]);

        return redirect()->route('forgot.otp')
            ->with('success', 'Kode OTP telah dikirim ke email Anda.');
    }

    // ==========================================
    // 3. TAMPILKAN FORM OTP
    // ==========================================
    public function showOtpForm()
    {
        if (!session()->has('otp_email')) {
            return redirect()->route('forgot.password');
        }
        return view('auth.verify-otp');
    }

    // ==========================================
    // 4. VERIFIKASI OTP
    // ==========================================
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $email = session('otp_email');
        if (!$email) {
            return redirect()->route('forgot.password');
        }

        $user = User::where('email', $email)->first();

        if (!$user || $user->otp_code !== $request->otp) {
            return back()->withErrors(['otp' => 'Kode OTP salah.'])->withInput();
        }

        if (Carbon::now()->isAfter($user->otp_expires_at)) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kadaluarsa. Silakan minta kode baru.'])->withInput();
        }

        // Set session that the user is authorized to reset password
        session(['reset_verified_email' => $email]);
        session()->forget('otp_email');

        return redirect()->route('forgot.reset')
            ->with('success', 'OTP valid! Silakan ubah password Anda.');
    }

    // ==========================================
    // 5. TAMPILKAN FORM RESET PASSWORD
    // ==========================================
    public function showResetForm()
    {
        if (!session()->has('reset_verified_email')) {
            return redirect()->route('forgot.password');
        }
        return view('auth.reset-password');
    }

    // ==========================================
    // 6. RESET PASSWORD
    // ==========================================
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $email = session('reset_verified_email');
        if (!$email) {
            return redirect()->route('forgot.password');
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('forgot.password');
        }

        // Update password and clear OTP fields
        $user->password = Hash::make($request->password);
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->save();

        // Clear session variables
        session()->forget('reset_verified_email');

        return redirect()->route('login')
            ->with('success', 'Password berhasil diubah. Silakan login dengan password baru.');
    }
}
