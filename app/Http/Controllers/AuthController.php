<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ciudadano;
use App\Models\EmailVerification;
use App\Models\Bitacora;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Mostrar formulario de registro
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Registrar nuevo ciudadano
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidoP' => 'required|string|max:255',
            'apellidoM' => 'nullable|string|max:255',
            'correo' => 'required|email|unique:users,correo',
            'password' => ['required', 'confirmed', Password::min(8)],
            'zona_id' => 'nullable|exists:zonas,id',
        ]);

        $user = User::create([
            'nombre' => $validated['nombre'],
            'apellidoP' => $validated['apellidoP'],
            'apellidoM' => $validated['apellidoM'] ?? null,
            'correo' => $validated['correo'],
            'password' => Hash::make($validated['password']),
            'tipo_usuario' => 'ciudadano',
        ]);

        // Crear registro de ciudadano
        Ciudadano::create([
            'user_id' => $user->id,
            'zona_id' => $validated['zona_id'] ?? null,
        ]);

        // Registrar en bitácora
        Bitacora::registroUsuario($user);

        // Generar y enviar código de verificación
        $verification = EmailVerification::generarCodigo($user->correo);
        $this->enviarCodigoVerificacion($user, $verification);

        // Guardar email en sesión para verificación
        session(['verification_email' => $user->correo]);

        return redirect()->route('verificar.form')
            ->with('success', 'Registro exitoso. Por favor verifica tu correo electrónico.');
    }

    /**
     * Mostrar formulario de verificación
     */
    public function showVerifyForm()
    {
        $email = session('verification_email');
        if (!$email) {
            return redirect()->route('login');
        }
        return view('auth.verify', compact('email'));
    }

    /**
     * Verificar código de email
     */
    public function verify(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|size:6',
        ]);

        $email = session('verification_email');
        if (!$email) {
            return redirect()->route('login')
                ->with('error', 'Sesión de verificación expirada.');
        }

        $verification = EmailVerification::verificar($email, $request->codigo);

        if (!$verification) {
            return back()->with('error', 'Código inválido o expirado.');
        }

        // Marcar email como verificado
        $user = User::where('correo', $email)->first();
        $user->email_verified_at = now();
        $user->save();

        // Limpiar sesión
        session()->forget('verification_email');

        // Login automático
        Auth::login($user);
        Bitacora::login($user);

        return redirect()->route('dashboard')
            ->with('success', '¡Email verificado correctamente!');
    }

    /**
     * Reenviar código de verificación
     */
    public function resendCode(Request $request)
    {
        $email = session('verification_email') ?? $request->email;
        
        if (!$email) {
            return back()->with('error', 'No se encontró email para verificar.');
        }

        $user = User::where('correo', $email)->first();
        if (!$user) {
            return back()->with('error', 'Usuario no encontrado.');
        }

        $verification = EmailVerification::generarCodigo($email);
        $this->enviarCodigoVerificacion($user, $verification);

        return back()->with('success', 'Se ha enviado un nuevo código a tu correo.');
    }

    /**
     * Mostrar formulario de login
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Iniciar sesión
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'correo' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('correo', $credentials['correo'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('correo'))
                ->with('error', 'Credenciales incorrectas.');
        }

        if (!$user->activo) {
            return back()->with('error', 'Tu cuenta ha sido desactivada.');
        }

        if (!$user->email_verified_at) {
            session(['verification_email' => $user->correo]);
            $verification = EmailVerification::generarCodigo($user->correo);
            $this->enviarCodigoVerificacion($user, $verification);
            
            return redirect()->route('verificar.form')
                ->with('warning', 'Por favor verifica tu correo antes de continuar.');
        }

        Auth::login($user, $request->filled('remember'));
        Bitacora::login($user);

        $request->session()->regenerate();

        return redirect()->intended($this->redirectTo($user));
    }

    /**
     * Cerrar sesión
     */
    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            Bitacora::logout($user);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Sesión cerrada correctamente.');
    }

    /**
     * Enviar código de verificación por email
     */
    protected function enviarCodigoVerificacion(User $user, EmailVerification $verification)
    {
        // Usar el servicio de email con APIs gratuitas
        EmailService::enviarCodigoVerificacion($user, $verification);
    }

    /**
     * Redirección según tipo de usuario
     */
    protected function redirectTo(User $user): string
    {
        return match($user->tipo_usuario) {
            'admin' => route('admin.dashboard'),
            'moderador' => route('moderacion.index'),
            default => route('dashboard'),
        };
    }
}
