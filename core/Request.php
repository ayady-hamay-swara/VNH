<?php

namespace Core;

/**
 * Request - Object-oriented wrapper for HTTP request data
 */
class Request
{
    private array $get;
    private array $post;
    private array $files;
    private array $server;
    private array $cookies;
    private string $method;
    private string $uri;
    private ?string $content = null;
    
    private function __construct()
    {
        $this->get = $_GET;
        $this->post = $_POST;
        $this->files = $_FILES;
        $this->server = $_SERVER;
        $this->cookies = $_COOKIE;
        $this->method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $this->uri = $this->parseUri();
    }
    
    public static function capture(): self
    {
        return new self();
    }
    
    private function parseUri(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        
        // Remove query string
        if (($pos = strpos($uri, '?')) !== false) {
            $uri = substr($uri, 0, $pos); // this will remove the query string from the URI
        }
        
        return $uri;
    }
    
    public function method(): string
    {
        return $this->method;
    }
    
    public function uri(): string
    {
        return $this->uri;
    }
    
    public function get(string $key, $default = null)
    {
        return $this->get[$key] ?? $default; // safe, returns null if missing
    }
    
    public function post(string $key, $default = null)
    {
        return $this->post[$key] ?? $default; // safe, returns null if missing
    }
    
    public function input(string $key, $default = null)
    {
        return $this->post($key) ?? $this->get($key) ?? $default;
    }
    
    public function all(): array
    {
        return array_merge($this->get, $this->post);
    }
    
    public function file(string $key)
    {
        return $this->files[$key] ?? null;
    }
    
    public function hasFile(string $key): bool
    {
        return isset($this->files[$key]) && $this->files[$key]['error'] === UPLOAD_ERR_OK;
    }
    
    public function cookie(string $key, $default = null)
    {
        return $this->cookies[$key] ?? $default;
    }
    
    public function header(string $key, $default = null)
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $key));
        return $this->server[$key] ?? $default;
    }
    
    public function bearerToken(): ?string
    {
        $header = $this->header('Authorization');
        if ($header && str_starts_with($header, 'Bearer ')) {
            return substr($header, 7);
        }
        return null;
    }
    
    public function ip(): string
    {
        return $this->server['REMOTE_ADDR'] ?? 'unknown';
    }
    
    public function userAgent(): string
    {
        return $this->server['HTTP_USER_AGENT'] ?? '';
    }
    
    public function isAjax(): bool
    {
        return $this->header('X-Requested-With') === 'XMLHttpRequest';
    }
    
    public function isJson(): bool
    {
        return str_contains($this->header('Content-Type'), 'application/json');
    }
    
    public function json(): array
    {
        if ($this->content === null) {
            $this->content = file_get_contents('php://input');
        }
        return json_decode($this->content, true) ?? [];
    }
}