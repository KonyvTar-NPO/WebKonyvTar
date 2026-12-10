<?php

namespace App\Services;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use App\Support\ApiObject;

/**
 * Thin client for the KönyvTár REST API (api/v1).
 *
 * - Sends the Sanctum token stored in the session as a Bearer token.
 * - Turns API errors into the exceptions Laravel already knows how to render
 *   (401 -> redirect to login, 403/404 -> error pages, 422 -> form errors).
 * - Turns JSON into objects so Blade views can keep using $book->title etc.
 */
class KonyvtarApi
{
    /* ------------------------------------------------------------------ */
    /*  HTTP                                                               */
    /* ------------------------------------------------------------------ */

    public function get(string $path, array $query = []): array
    {
        return $this->send('GET', $path, $query);
    }

    public function post(string $path, array $data = []): array
    {
        return $this->send('POST', $path, $data);
    }

    public function put(string $path, array $data = []): array
    {
        return $this->send('PUT', $path, $data);
    }

    public function patch(string $path, array $data = []): array
    {
        return $this->send('PATCH', $path, $data);
    }

    public function delete(string $path, array $data = []): array
    {
        return $this->send('DELETE', $path, $data);
    }

    private function client(): PendingRequest
    {
        $client = Http::baseUrl(rtrim((string) config('services.konyvtar_api.url'), '/'))
            ->acceptJson()
            ->timeout(10);

        $token = $this->token();

        return $token ? $client->withToken($token) : $client;
    }

    private function send(string $method, string $path, array $data = []): array
    {
        $options = $method === 'GET' ? ['query' => $data] : ['json' => $data];

        try {
            $response = $this->client()->send($method, ltrim($path, '/'), $options);
        } catch (ConnectionException) {
            abort(503, 'A KönyvTár szolgáltatás jelenleg nem érhető el.');
        }

        return $this->handle($response);
    }

    private function handle(Response $response): array
    {
        if ($response->successful()) {
            return $response->json() ?? [];
        }

        $status = $response->status();
        $message = $response->json('message');
        $hadToken = $this->token() !== null;

        // Not logged in yet (login, OTP, ...): a rejected request is a form error.
        if (! $hadToken && in_array($status, [401, 403], true)) {
            throw ValidationException::withMessages([
                'email' => $message ?: 'Hibás e-mail cím vagy jelszó.',
            ]);
        }

        switch ($status) {
            case 401:
                // Token expired or revoked: drop it, the auth middleware sends the user to log in.
                $this->forgetSession();
                throw new AuthenticationException();

            case 403:
                abort(403, (string) $message);

            case 404:
                abort(404);

            case 422:
                throw ValidationException::withMessages(
                    $response->json('errors') ?: ['email' => $message ?: 'Érvénytelen adatok.']
                );

            case 429:
                throw ValidationException::withMessages([
                    'email' => 'Túl sok próbálkozás. Próbáld újra később.',
                ]);
        }

        $response->throw();

        return [];
    }

    /* ------------------------------------------------------------------ */
    /*  Response helpers                                                   */
    /* ------------------------------------------------------------------ */

    /** Recursively turn API arrays into ApiObjects (lists stay arrays). */
    public function toObject(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        $converted = array_map(fn ($v) => $this->toObject($v), $value);

        return array_is_list($converted) ? $converted : new ApiObject($converted);
    }

    /** One resource: unwraps {"data": {...}} if present. */
    /** One resource: unwraps {"data": {...}} if present. */
    public function item(array $json): object
    {
        $item = $this->toObject($json['data'] ?? $json);

        return $item instanceof ApiObject ? $item : new ApiObject((array) $item);
    }

    /** A list of resources (current page only). */
    public function items(array $json): Collection
    {
        return collect($this->toObject($json['data'] ?? $json));
    }

    /** Every item of a list endpoint, following the API's pagination. */
    public function all(string $path, array $query = []): Collection
    {
        $items = collect();
        $page = 1;

        do {
            $json = $this->get($path, $query + ['page' => $page]);
            $items = $items->concat($this->items($json));
            $last = (int) ($json['meta']['last_page'] ?? $json['last_page'] ?? 1);
            $page++;
        } while ($page <= $last && $page <= 50);

        return $items->values();
    }

    /** Build a paginator so {{ $books->links() }} keeps working. */
    public function paginate(array $json, Request $request): LengthAwarePaginator
    {
        $meta = $json['meta'] ?? $json;
        $items = $this->items($json);

        return new LengthAwarePaginator(
            $items,
            (int) ($meta['total'] ?? $items->count()),
            (int) ($meta['per_page'] ?? max($items->count(), 1)),
            (int) ($meta['current_page'] ?? 1),
            ['path' => $request->url(), 'query' => $request->query()],
        );
    }

    /* ------------------------------------------------------------------ */
    /*  Session (token + current user)                                     */
    /* ------------------------------------------------------------------ */

    public function token(): ?string
    {
        return session('api_token');
    }

    /** The cached API user as an array, or null when logged out. */
    public function user(): ?array
    {
        return session('api_user');
    }

    public function hasToken(array $json): bool
    {
        $data = $json['data'] ?? $json;

        return ! empty($data['token'] ?? $data['access_token'] ?? $json['token'] ?? null);
    }

    /** Store the token and user from a login/register/otp response. */
    public function startSession(array $json): void
    {
        $data = $json['data'] ?? $json;
        $token = $data['token'] ?? $data['access_token'] ?? $json['token'] ?? null;

        if (! $token) {
            throw new \RuntimeException('Az API nem adott vissza tokent.');
        }

        session()->regenerate();
        session(['api_token' => $token]);

        $user = $data['user'] ?? null;

        if (is_array($user)) {
            session(['api_user' => $user]);
        } else {
            $this->refreshUser();
        }
    }

    /** Re-read the user from auth/me and update the cached copy. */
    public function refreshUser(): object
    {
        $json = $this->get('auth/me');
        $user = $json['data'] ?? $json['user'] ?? $json;

        session(['api_user' => $user]);

        return $this->toObject($user);
    }

    public function forgetSession(): void
    {
        session()->forget(['api_token', 'api_user']);
    }

    /** Revoke the token on the API (best effort) and wipe the local session. */
    public function endSession(): void
    {
        try {
            $this->post('auth/logout');
        } catch (\Throwable) {
            // token already invalid or API down: we still log out locally
        }

        session()->invalidate();
        session()->regenerateToken();
    }
}
