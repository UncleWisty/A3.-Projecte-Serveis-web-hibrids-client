<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Auth\Application\Login\LoginCommand;
use App\Auth\Application\Login\LoginHandler;
use App\Auth\Application\Register\RegisterCommand;
use App\Auth\Application\Register\RegisterHandler;
use App\Auth\Domain\AuthException;
use App\Auth\Domain\User;
use App\Auth\Domain\UserId;
use App\Auth\Domain\UserEmail;
use App\Auth\Domain\UserRole;
use App\Http\Request;
use App\Http\ResponseJson;
use App\Infrastructure\Auth\OAuth\GoogleOAuthClient;
use App\Infrastructure\Auth\Token\JwtTokenGenerator;
use App\Infrastructure\Persistence\Doctrine\DoctrineAuthRepository;
use Doctrine\ORM\EntityManagerInterface;

final class AuthController
{
    private GoogleOAuthClient $googleClient;
    private JwtTokenGenerator $jwtGenerator;
    private DoctrineAuthRepository $authRepository;

    public function __construct(
        private readonly Request $request,
        private readonly EntityManagerInterface $em
    ) {
        $oauthConfig = require __DIR__ . '/../../../config/oauth.php';
        $googleCfg   = $oauthConfig['google'];
        $jwtCfg      = $oauthConfig['jwt'];

        $this->googleClient   = new GoogleOAuthClient(
            $googleCfg['client_id'],
            $googleCfg['client_secret'],
            $googleCfg['redirect_uri']
        );
        $this->jwtGenerator   = new JwtTokenGenerator(
            $jwtCfg['secret'],
            $jwtCfg['algo'],
            $jwtCfg['ttl']
        );
        $this->authRepository = new DoctrineAuthRepository($em);
    }

    /**
     * GET /auth/login  — redirect the user to the Google consent screen.
     */
    public function loginWithGoogle(): void
    {
        session_start();
        $state = bin2hex(random_bytes(16));
        $_SESSION['oauth_state'] = $state;

        header('Location: ' . $this->googleClient->getAuthorizationUrl($state), true, 302);
        exit;
    }

    /**
     * GET /auth/callback  — Google redirects here after user consent.
     * Finds-or-creates the local User, issues a JWT, and redirects
     * the browser to the frontend with the token as a query param.
     */
    public function googleCallback(): void
    {
        session_start();

        $code  = $this->request->getQueryParam('code');
        $state = $this->request->getQueryParam('state');

        // CSRF validation
        if ($state === null || $state !== ($_SESSION['oauth_state'] ?? null)) {
            (new ResponseJson(400, ['error' => 'Invalid state parameter']))->send();
            return;
        }
        unset($_SESSION['oauth_state']);

        if ($code === null) {
            (new ResponseJson(400, ['error' => 'Authorization code missing']))->send();
            return;
        }

        $tokens     = $this->googleClient->exchangeCode($code);
        $googleUser = $this->googleClient->getUserInfo($tokens['access_token']);

        $email = new UserEmail($googleUser->email);
        $user  = $this->authRepository->findByEmail($email);

        if ($user === null) {
            $user = new User(
                UserId::generate(),
                $email,
                UserRole::STUDENT,
                null,
                $googleUser->id,
                $googleUser->name
            );
            $this->authRepository->save($user);
        }

        $jwt         = $this->jwtGenerator->generate($user);
        $frontendUrl = $_ENV['FRONTEND_URL'] ?? getenv('FRONTEND_URL') ?? 'http://localhost:8080';

        header('Location: ' . $frontendUrl . '/auth/callback?token=' . urlencode($jwt), true, 302);
        exit;
    }

    /**
     * POST /auth/register  — create a local (password-based) account.
     * Returns a JWT on success.
     */
    public function register(): void
    {
        $body     = $this->request->getBody();
        $email    = trim((string) ($body['email'] ?? ''));
        $password = (string) ($body['password'] ?? '');
        $role     = (string) ($body['role'] ?? 'STUDENT');

        if ($email === '' || $password === '') {
            (new ResponseJson(422, ['error' => 'email and password are required']))->send();
            return;
        }

        $handler = new RegisterHandler($this->authRepository, $this->jwtGenerator);
        $command = new RegisterCommand($email, $password, $role);

        try {
            $result = $handler->handle($command);
            (new ResponseJson(201, [
                'user_id' => $result->userId,
                'email'   => $result->email,
                'token'   => $result->token,
            ]))->send();
        } catch (AuthException $e) {
            (new ResponseJson($e->getCode() ?: 400, ['error' => $e->getMessage()]))->send();
        }
    }

    /**
     * POST /auth/login  — authenticate with email + password, returns JWT.
     */
    public function loginLocal(): void
    {
        $body     = $this->request->getBody();
        $email    = trim((string) ($body['email'] ?? ''));
        $password = (string) ($body['password'] ?? '');

        if ($email === '' || $password === '') {
            (new ResponseJson(422, ['error' => 'email and password are required']))->send();
            return;
        }

        $handler = new LoginHandler($this->authRepository, $this->jwtGenerator);
        $command = new LoginCommand($email, $password);

        try {
            $token = $handler->handle($command);
            (new ResponseJson(200, ['token' => $token]))->send();
        } catch (AuthException) {
            (new ResponseJson(401, ['error' => 'Invalid credentials']))->send();
        }
    }
}
