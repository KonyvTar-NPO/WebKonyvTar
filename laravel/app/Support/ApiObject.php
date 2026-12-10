<?php

namespace App\Support;

use Illuminate\Contracts\Routing\UrlRoutable;
use JsonSerializable;

class ApiObject implements UrlRoutable, JsonSerializable
{
    public function __construct(private array $attributes = [])
    {
    }

    public function __get($key)
    {
        return $this->attributes[$key] ?? null;
    }

    public function __set($key, $value): void
    {
        $this->attributes[$key] = $value;
    }

    public function __isset($key): bool
    {
        return isset($this->attributes[$key]);
    }

    // Lets route('books.show', $book) use the id, like an Eloquent model
    public function getRouteKey()
    {
        return $this->attributes['id'] ?? $this->attributes['isbn'] ?? null;
    }

    public function getRouteKeyName(): string
    {
        return 'isbn';
    }

    public function resolveRouteBinding($value, $field = null)
    {
        return null;
    }

    public function resolveChildRouteBinding($childType, $value, $field)
    {
        return null;
    }

    public function jsonSerialize(): array
    {
        return $this->attributes;
    }
}
