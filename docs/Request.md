# Core\Request Class Documentation

## Overview
Object-oriented wrapper for HTTP request data. Encapsulates PHP superglobals ($_GET, $_POST, $_FILES, $_SERVER, $_COOKIE) into a clean, testable API.

## Instantiation
```php
$request = Core\Request::capture();
```
Factory method that captures current request superglobals. Private constructor enforces single capture per request.

---

## Methods Reference

### `method(): string`
Returns HTTP method: `'GET'`, `'POST'`, `'PUT'`, `'DELETE'`, `'PATCH'`, etc.

### `uri(): string`
Returns request URI path **without query string**.
- `/news/article?foo=bar` → `/news/article`

### `get(string $key, $default = null)`
Access `$_GET` parameter with optional default.
```php
$page = $request->get('page', 1);
```

### `post(string $key, $default = null)`
Access `$_POST` parameter with optional default.
```php
$name = $request->post('name');
```

### `input(string $key, $default = null)`
Unified access: checks `$_POST` first, then `$_GET`, then default.
```php
$email = $request->input('email'); // POST['email'] ?? GET['email'] ?? null
```

### `all(): array`
Returns merged `$_GET + $_POST` array.
```php
$data = $request->all();
```

### `file(string $key)`
Returns `$_FILES[$key]` array or `null`.
Array structure: `['name', 'type', 'tmp_name', 'error', 'size']`

### `hasFile(string $key): bool`
Safe file upload check — returns `true` only if file exists **and** upload succeeded (`UPLOAD_ERR_OK`).
```php
if ($request->hasFile('avatar')) {
    $file = $request->file('avatar');
    move_uploaded_file($file['tmp_name'], $destination);
}
```

### `cookie(string $key, $default = null)`
Access `$_COOKIE` with optional default.

### `header(string $key, $default = null)`
Access HTTP headers via `$_SERVER` (normalized).
- `'Content-Type'` → `$_SERVER['HTTP_CONTENT_TYPE']`
- `'X-Custom-Header'` → `$_SERVER['HTTP_X_CUSTOM_HEADER']`
```php
$accept = $request->header('Accept', 'text/html');
```

### `bearerToken(): ?string`
Extracts Bearer token from `Authorization` header.
- `'Authorization: Bearer abc123'` → `'abc123'`
- Returns `null` if missing or not Bearer.

### `ip(): string`
Returns client IP (`$_SERVER['REMOTE_ADDR']`) or `'unknown'`.

### `userAgent(): string`
Returns `User-Agent` header or empty string.

### `isAjax(): bool`
Checks `X-Requested-With: XMLHttpRequest` header.

### `isJson(): bool`
Checks if `Content-Type` contains `application/json`.

### `json(): array`
Parses raw JSON body from `php://input`. Caches result.
```php
$data = $request->json(); // ['key' => 'value', ...]
```

### `old(string $key, $default = null)`
Retrieves flashed input from session (`Session::get("old.$key")`).
Useful for repopulating forms after validation redirect.

### `flash(): void`
Flashes current input (`$request->all()`) to session as `'old'`.
Call before redirecting back on validation failure.

---

## Typical Usage in Entry Point (public/index.php)

```php
require BASE_PATH . '/core/Autoloader.php';

$request = Core\Request::capture();

$method = $request->method();
$uri    = $request->uri();

if ($request->isJson()) {
    $payload = $request->json();
}

$name = $request->input('name', 'Guest');
```

---

## Testing Benefits
Since `Request` is a plain object with captured data, you can instantiate it directly in tests:
```php
$request = new Core\Request([
    'get'    => ['page' => '2'],
    'post'   => ['name' => 'Test'],
    'server' => ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/test'],
    'files'  => [],
    'cookies' => [],
]);
```
(Requires making constructor public or adding a test factory)