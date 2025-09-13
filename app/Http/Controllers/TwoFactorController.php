<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\ImagickImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class TwoFactorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show 2FA setup page
     */
    public function show()
    {
        $user = Auth::user();

        // Generate secret if not exists
        if (!$user->two_factor_secret) {
            $user->two_factor_secret = $this->generateSecret();
            $user->save();
        }

        $qrCodeUrl = $this->getQrCodeUrl($user);
        $backupCodes = $user->two_factor_recovery_codes ? json_decode($user->two_factor_recovery_codes) : [];

        return view('auth.two-factor', compact('user', 'qrCodeUrl', 'backupCodes'));
    }

    /**
     * Enable 2FA
     */
    public function enable(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
            'password' => 'required|string',
        ]);

        $user = Auth::user();

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'The provided password is incorrect.']);
        }

        // Verify TOTP code
        if (!$this->verifyCode($user->two_factor_secret, $request->code)) {
            return back()->withErrors(['code' => 'The provided two factor authentication code is invalid.']);
        }

        // Enable 2FA
        $user->two_factor_enabled = true;
        $user->two_factor_recovery_codes = json_encode($this->generateRecoveryCodes());
        $user->save();

        return redirect()->route('two-factor.show')
            ->with('success', 'Two factor authentication has been enabled successfully.');
    }

    /**
     * Disable 2FA
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = Auth::user();

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'The provided password is incorrect.']);
        }

        // Disable 2FA
        $user->two_factor_enabled = false;
        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = null;
        $user->save();

        return redirect()->route('two-factor.show')
            ->with('success', 'Two factor authentication has been disabled.');
    }

    /**
     * Regenerate recovery codes
     */
    public function regenerateRecoveryCodes(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = Auth::user();

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'The provided password is incorrect.']);
        }

        if (!$user->two_factor_enabled) {
            return back()->withErrors(['error' => 'Two factor authentication is not enabled.']);
        }

        // Generate new recovery codes
        $user->two_factor_recovery_codes = json_encode($this->generateRecoveryCodes());
        $user->save();

        return redirect()->route('two-factor.show')
            ->with('success', 'Recovery codes have been regenerated.');
    }

    /**
     * Show 2FA challenge page
     */
    public function challenge()
    {
        if (!session('2fa_required')) {
            return redirect()->route('dashboard');
        }

        return view('auth.two-factor-challenge');
    }

    /**
     * Verify 2FA challenge
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        if (!session('2fa_required') || !session('2fa_user_id')) {
            return redirect()->route('login');
        }

        $user = \App\Models\User::find(session('2fa_user_id'));

        if (!$user) {
            return redirect()->route('login');
        }

        $code = $request->code;
        $isValid = false;

        // Check if it's a TOTP code
        if (strlen($code) === 6 && is_numeric($code)) {
            $isValid = $this->verifyCode($user->two_factor_secret, $code);
        }
        // Check if it's a recovery code
        elseif (strlen($code) === 10) {
            $isValid = $this->verifyRecoveryCode($user, $code);
        }

        if (!$isValid) {
            return back()->withErrors(['code' => 'The provided two factor authentication code is invalid.']);
        }

        // Complete login
        Auth::login($user);
        session()->forget(['2fa_required', '2fa_user_id']);

        return redirect()->intended('dashboard');
    }

    /**
     * Generate a random secret
     */
    private function generateSecret()
    {
        return \Str::random(32);
    }

    /**
     * Generate QR code URL
     */
    private function getQrCodeUrl($user)
    {
        $appName = config('app.name', 'EventSphere');
        $secret = $user->two_factor_secret;
        $email = $user->email;

        $url = "otpauth://totp/{$appName}:{$email}?secret={$secret}&issuer={$appName}";

        // Generate QR code as base64 image
        try {
            $renderer = new ImageRenderer(
                new RendererStyle(200),
                new ImagickImageBackEnd()
            );
            $writer = new Writer($renderer);
            $qrCode = $writer->writeString($url);

            return 'data:image/png;base64,' . base64_encode($qrCode);
        } catch (\Exception $e) {
            // Fallback to Google Charts API
            return "https://chart.googleapis.com/chart?chs=200x200&chld=M|0&cht=qr&chl=" . urlencode($url);
        }
    }

    /**
     * Verify TOTP code
     */
    private function verifyCode($secret, $code)
    {
        // Simple TOTP implementation (in production, use a proper library like pragmarx/google2fa)
        $timeSlice = floor(time() / 30);

        // Check current time slice and adjacent ones for clock drift
        for ($i = -1; $i <= 1; $i++) {
            $calculatedCode = $this->generateCode($secret, $timeSlice + $i);
            if (hash_equals($calculatedCode, $code)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Generate TOTP code
     */
    private function generateCode($secret, $timeSlice)
    {
        $key = base32_decode($secret);
        $time = pack('N*', 0) . pack('N*', $timeSlice);
        $hm = hash_hmac('sha1', $time, $key, true);
        $offset = ord(substr($hm, -1)) & 0x0F;
        $hashpart = substr($hm, $offset, 4);
        $value = unpack('N', $hashpart);
        $value = $value[1];
        $value = $value & 0x7FFFFFFF;
        $modulo = pow(10, 6);
        return str_pad($value % $modulo, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Generate recovery codes
     */
    private function generateRecoveryCodes()
    {
        $codes = [];
        for ($i = 0; $i < 8; $i++) {
            $codes[] = \Str::random(10);
        }
        return $codes;
    }

    /**
     * Verify recovery code
     */
    private function verifyRecoveryCode($user, $code)
    {
        $recoveryCodes = json_decode($user->two_factor_recovery_codes, true) ?? [];

        if (in_array($code, $recoveryCodes)) {
            // Remove used recovery code
            $recoveryCodes = array_diff($recoveryCodes, [$code]);
            $user->two_factor_recovery_codes = json_encode(array_values($recoveryCodes));
            $user->save();

            return true;
        }

        return false;
    }
}

// Helper function for base32 decoding (simplified)
if (!function_exists('base32_decode')) {
    function base32_decode($input) {
        // Simplified base32 decode - in production use a proper library
        return base64_decode(strtr($input, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567', 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdef'));
    }
}
