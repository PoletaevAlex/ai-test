<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

// use App\Exceptions\VerifyEmailException;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * @mixin Auth
 */
class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected string $loginErrorMessage;

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->loginErrorMessage = __('auth.failed');
    }

    /**
     * Attempt to log the user into the application.
     */
    protected function attemptLogin(Request $request): bool
    {
        /**
         * Авторизация по логину
         * Если строка не является почтой по умолчанию считаем ее логином
         */
        $dataLogin = $this->credentials($request);
        if (!filter_var($dataLogin['email'], FILTER_VALIDATE_EMAIL)) {
            $dataLogin['login'] = $dataLogin['email'];
            unset($dataLogin['email']);
        }

        $token = $this->guard()->attempt($dataLogin);

        if (! $token) {
            return false;
        }

        $user = $this->guard()->user();
        if ($user instanceof MustVerifyEmail && ! $user->hasVerifiedEmail()) {
            return false;
        }

        if ($user->is_block) {
            $this->loginErrorMessage = __('auth.blocked');
            return false;
        }

        $this->guard()->setToken($token);

        return true;
    }

    /**
     * Send the response after the user was authenticated.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function sendLoginResponse(Request $request)
    {
        $this->clearLoginAttempts($request);

        $token = (string) $this->guard()->getToken();
        $expiration = $this->guard()->getPayload()->get('exp');

        return response()->json([
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $expiration - time(),
        ]);
    }

    /**
     * Get the failed login response instance.
     *
     * @throw ValidationException
     * @return void
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        $user = $this->guard()->user();

        throw ValidationException::withMessages([
            $this->username() => [$this->loginErrorMessage],
        ]);
    }

    /**
     * Log the user out of the application.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        $this->guard()->logout();

        return response()->json(null, 204);
    }
}
