# 🔌 API Documentation - ERP Khamphay
## ເອກະສານ API Documentation

**Version:** 1.0
**Base URL:** `https://erp.kpg.com/api`
**Date:** January 12, 2026
**Author:** Claude Sonnet 4.5

---

## 📖 Table of Contents

1. [Overview](#overview)
2. [Authentication](#authentication)
3. [Rate Limiting](#rate-limiting)
4. [Error Handling](#error-handling)
5. [Endpoints](#endpoints)
   - [Authentication](#authentication-endpoints)
   - [User Management](#user-management)
   - [Settings](#settings-api)
   - [Location Data](#location-data-api)
   - [Quick Create](#quick-create-api)
6. [Request Examples](#request-examples)
7. [Response Examples](#response-examples)
8. [Best Practices](#best-practices)

---

## Overview

The ERP Khamphay API is a RESTful API that provides programmatic access to the ERP system. The API uses Laravel Sanctum for authentication and returns JSON responses.

### Key Features

- ✅ RESTful architecture
- ✅ Token-based authentication (Sanctum)
- ✅ JSON request/response format
- ✅ Rate limiting protection
- ✅ Comprehensive error handling
- ✅ CORS support

### Supported Content Types

- Request: `application/json`
- Response: `application/json`

---

## Authentication

The API uses Laravel Sanctum for token-based authentication. There are two authentication methods:

### 1. API Token Authentication (Sanctum)

For external API clients and mobile apps.

```
Authorization: Bearer {your-api-token}
```

### 2. Session Authentication (Web)

For internal web application AJAX requests (uses CSRF token).

```
X-CSRF-TOKEN: {csrf-token}
```

### Obtaining an API Token

To obtain an API token, use the `/api/login` endpoint:

```bash
curl -X POST https://erp.kpg.com/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "your-password"
  }'
```

**Response:**
```json
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "user@example.com",
    "role": "admin"
  },
  "token": "1|ABC123XYZ...",
  "message": "Login successful"
}
```

Save the `token` value and include it in subsequent requests:

```bash
curl -X GET https://erp.kpg.com/api/user \
  -H "Authorization: Bearer 1|ABC123XYZ..." \
  -H "Accept: application/json"
```

---

## Rate Limiting

API requests are rate-limited to prevent abuse.

### Default Limits

- **Authenticated requests:** 60 requests per minute
- **Unauthenticated requests:** 10 requests per minute

### Rate Limit Headers

```
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
Retry-After: 60
```

When rate limit is exceeded:

```
HTTP/1.1 429 Too Many Requests
```

```json
{
  "message": "Too Many Requests",
  "retry_after": 60
}
```

---

## Error Handling

### Standard Error Response

```json
{
  "message": "Error description",
  "errors": {
    "field_name": [
      "Error message 1",
      "Error message 2"
    ]
  }
}
```

### HTTP Status Codes

| Code | Description | Meaning |
|------|-------------|---------|
| 200 | OK | Request succeeded |
| 201 | Created | Resource created successfully |
| 400 | Bad Request | Invalid request data |
| 401 | Unauthorized | Authentication required |
| 403 | Forbidden | Insufficient permissions |
| 404 | Not Found | Resource not found |
| 422 | Unprocessable Entity | Validation failed |
| 429 | Too Many Requests | Rate limit exceeded |
| 500 | Internal Server Error | Server error |

### Common Error Examples

**Validation Error (422):**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": [
      "The email field is required."
    ],
    "password": [
      "The password must be at least 8 characters."
    ]
  }
}
```

**Authentication Error (401):**
```json
{
  "message": "Unauthenticated."
}
```

**Authorization Error (403):**
```json
{
  "message": "This action is unauthorized."
}
```

---

## Endpoints

## Authentication Endpoints

### POST /api/login

Authenticate a user and receive an API token.

**Authentication:** None (public endpoint)

**Request Body:**
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Validation Rules:**
- `email`: required, valid email address
- `password`: required

**Success Response (200 OK):**
```json
{
  "user": {
    "id": 1,
    "first_name": "John",
    "last_name": "Doe",
    "email": "user@example.com",
    "phone": "020-1234-5678",
    "role": "admin",
    "is_active": true,
    "roles": [
      {
        "id": 1,
        "name": "admin",
        "display_name": "Administrator"
      }
    ],
    "permissions": [
      {
        "id": 1,
        "name": "users.view"
      }
    ]
  },
  "token": "1|ABC123XYZ456...",
  "message": "Login successful"
}
```

**Error Response (422 Unprocessable Entity):**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": [
      "The provided credentials are incorrect."
    ]
  }
}
```

**Example:**
```bash
curl -X POST https://erp.kpg.com/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "admin@kpg.com",
    "password": "SecurePassword123!"
  }'
```

---

### POST /api/register

Register a new user account.

**Authentication:** None (public endpoint, may be disabled in production)

**Request Body:**
```json
{
  "first_name": "Jane",
  "last_name": "Smith",
  "email": "jane@example.com",
  "password": "SecurePass123!",
  "password_confirmation": "SecurePass123!",
  "phone": "020-9876-5432",
  "role": "employee"
}
```

**Validation Rules:**
- `first_name`: required, string, max 255 characters
- `last_name`: required, string, max 255 characters
- `email`: required, valid email, unique, max 255 characters
- `password`: required, min 8 characters, confirmed
- `phone`: optional, string, max 255 characters
- `role`: required, one of: admin, manager, employee, viewer

**Success Response (201 Created):**
```json
{
  "user": {
    "id": 2,
    "first_name": "Jane",
    "last_name": "Smith",
    "email": "jane@example.com",
    "phone": "020-9876-5432",
    "role": "employee",
    "employee_id": "EMP000002",
    "roles": [...],
    "permissions": [...]
  },
  "token": "2|XYZ789ABC...",
  "message": "Registration successful"
}
```

---

### POST /api/logout

Logout and revoke the current API token.

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response (200 OK):**
```json
{
  "message": "Logged out successfully"
}
```

**Example:**
```bash
curl -X POST https://erp.kpg.com/api/logout \
  -H "Authorization: Bearer 1|ABC123XYZ..." \
  -H "Accept: application/json"
```

---

### GET /api/user

Get the authenticated user's profile.

**Authentication:** Required (Bearer token)

**Success Response (200 OK):**
```json
{
  "user": {
    "id": 1,
    "first_name": "John",
    "last_name": "Doe",
    "email": "user@example.com",
    "phone": "020-1234-5678",
    "role": "admin",
    "is_active": true,
    "two_factor_enabled": true,
    "roles": [...],
    "permissions": [...]
  }
}
```

**Example:**
```bash
curl -X GET https://erp.kpg.com/api/user \
  -H "Authorization: Bearer 1|ABC123XYZ..." \
  -H "Accept: application/json"
```

---

## Settings API

### GET /api/settings

Get all system settings.

**Authentication:** Required (Sanctum token)

**Success Response (200 OK):**
```json
{
  "settings": [
    {
      "id": 1,
      "key": "app.name",
      "value": "ERP Khamphay",
      "group": "general",
      "type": "string",
      "description": "Application name",
      "created_at": "2026-01-01T00:00:00Z",
      "updated_at": "2026-01-01T00:00:00Z"
    },
    {
      "id": 2,
      "key": "app.locale",
      "value": "lo",
      "group": "general",
      "type": "string",
      "description": "Default language"
    }
  ]
}
```

**Example:**
```bash
curl -X GET https://erp.kpg.com/api/settings \
  -H "Authorization: Bearer 1|ABC123XYZ..." \
  -H "Accept: application/json"
```

---

### GET /api/settings/group/{group}

Get settings by group.

**Authentication:** Required (Sanctum token)

**Parameters:**
- `group` (path): Settings group name (e.g., `general`, `email`, `security`)

**Success Response (200 OK):**
```json
{
  "settings": [
    {
      "id": 1,
      "key": "app.name",
      "value": "ERP Khamphay",
      "group": "general",
      "type": "string"
    },
    {
      "id": 2,
      "key": "app.locale",
      "value": "lo",
      "group": "general",
      "type": "string"
    }
  ]
}
```

**Example:**
```bash
curl -X GET https://erp.kpg.com/api/settings/group/general \
  -H "Authorization: Bearer 1|ABC123XYZ..." \
  -H "Accept: application/json"
```

---

### PUT /api/settings/bulk

Update multiple settings at once.

**Authentication:** Required (Sanctum token)
**Permission:** `settings.edit`

**Request Body:**
```json
{
  "settings": [
    {
      "key": "app.name",
      "value": "New App Name"
    },
    {
      "key": "app.locale",
      "value": "en"
    }
  ]
}
```

**Success Response (200 OK):**
```json
{
  "message": "Settings updated successfully",
  "updated": 2
}
```

**Example:**
```bash
curl -X PUT https://erp.kpg.com/api/settings/bulk \
  -H "Authorization: Bearer 1|ABC123XYZ..." \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "settings": [
      {"key": "app.locale", "value": "en"}
    ]
  }'
```

---

### PUT /api/settings/{key}

Update a single setting by key.

**Authentication:** Required (Sanctum token)
**Permission:** `settings.edit`

**Parameters:**
- `key` (path): Setting key (e.g., `app.name`)

**Request Body:**
```json
{
  "value": "New Value"
}
```

**Success Response (200 OK):**
```json
{
  "message": "Setting updated successfully",
  "setting": {
    "id": 1,
    "key": "app.name",
    "value": "New Value",
    "group": "general",
    "type": "string"
  }
}
```

**Example:**
```bash
curl -X PUT https://erp.kpg.com/api/settings/app.name \
  -H "Authorization: Bearer 1|ABC123XYZ..." \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"value": "ERP System - Updated"}'
```

---

## Location Data API

These endpoints provide location data (provinces, districts) and do not require authentication.

### GET /api/provinces

Get all provinces in Laos.

**Authentication:** None (public endpoint)

**Success Response (200 OK):**
```json
{
  "provinces": [
    {
      "id": 1,
      "name_en": "Vientiane Capital",
      "name_lo": "ນະຄອນຫຼວງວຽງຈັນ",
      "code": "VT"
    },
    {
      "id": 2,
      "name_en": "Luang Prabang",
      "name_lo": "ຫຼວງພະບາງ",
      "code": "LP"
    }
  ]
}
```

**Example:**
```bash
curl -X GET https://erp.kpg.com/api/provinces \
  -H "Accept: application/json"
```

---

### GET /api/districts

Get all districts, optionally filtered by province.

**Authentication:** None (public endpoint)

**Query Parameters:**
- `province_id` (optional): Filter districts by province ID

**Success Response (200 OK):**
```json
{
  "districts": [
    {
      "id": 1,
      "province_id": 1,
      "name_en": "Chanthabuly",
      "name_lo": "ຈັນທະບູລີ",
      "code": "CH"
    },
    {
      "id": 2,
      "province_id": 1,
      "name_en": "Xaysetha",
      "name_lo": "ໄຊເສດຖາ",
      "code": "XS"
    }
  ]
}
```

**Example (all districts):**
```bash
curl -X GET https://erp.kpg.com/api/districts \
  -H "Accept: application/json"
```

**Example (filtered by province):**
```bash
curl -X GET "https://erp.kpg.com/api/districts?province_id=1" \
  -H "Accept: application/json"
```

---

## Quick Create API

These endpoints allow quick creation of reference data (job titles, departments, etc.) via API.

**Authentication:** Required (Session-based, for web app use)

### POST /api/job-titles

Create a new job title.

**Request Body:**
```json
{
  "title_lo": "ຜູ້ຈັດການ",
  "title_en": "Manager",
  "description": "Department manager"
}
```

**Validation Rules:**
- `title_lo`: required, string, max 255 characters
- `title_en`: optional, string, max 255 characters
- `description`: optional, string

**Success Response (201 Created):**
```json
{
  "message": "Job title created successfully",
  "job_title": {
    "id": 5,
    "title_lo": "ຜູ້ຈັດການ",
    "title_en": "Manager",
    "description": "Department manager",
    "created_at": "2026-01-12T10:00:00Z"
  }
}
```

---

### POST /api/employment-types

Create a new employment type.

**Request Body:**
```json
{
  "name_lo": "ພະນັກງານເຕັມເວລາ",
  "name_en": "Full-time",
  "description": "Full-time employee"
}
```

**Success Response (201 Created):**
```json
{
  "message": "Employment type created successfully",
  "employment_type": {
    "id": 3,
    "name_lo": "ພະນັກງານເຕັມເວລາ",
    "name_en": "Full-time",
    "description": "Full-time employee"
  }
}
```

---

### POST /api/departments

Create a new department.

**Request Body:**
```json
{
  "name_lo": "ພະແນກຊັບພະຍາກອນມະນຸດ",
  "name_en": "Human Resources",
  "code": "HR",
  "description": "HR department"
}
```

**Validation Rules:**
- `name_lo`: required, string, max 255 characters
- `name_en`: optional, string, max 255 characters
- `code`: required, string, max 10 characters, unique
- `description`: optional, string

**Success Response (201 Created):**
```json
{
  "message": "Department created successfully",
  "department": {
    "id": 10,
    "name_lo": "ພະແນກຊັບພະຍາກອນມະນຸດ",
    "name_en": "Human Resources",
    "code": "HR",
    "description": "HR department"
  }
}
```

---

## Request Examples

### JavaScript (Fetch API)

```javascript
// Login
async function login() {
  const response = await fetch('https://erp.kpg.com/api/login', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json'
    },
    body: JSON.stringify({
      email: 'user@example.com',
      password: 'password123'
    })
  });

  const data = await response.json();

  if (response.ok) {
    localStorage.setItem('api_token', data.token);
    return data;
  } else {
    throw new Error(data.message);
  }
}

// Get user profile
async function getUser() {
  const token = localStorage.getItem('api_token');

  const response = await fetch('https://erp.kpg.com/api/user', {
    headers: {
      'Authorization': `Bearer ${token}`,
      'Accept': 'application/json'
    }
  });

  return response.json();
}

// Update settings
async function updateSettings(settings) {
  const token = localStorage.getItem('api_token');

  const response = await fetch('https://erp.kpg.com/api/settings/bulk', {
    method: 'PUT',
    headers: {
      'Authorization': `Bearer ${token}`,
      'Content-Type': 'application/json',
      'Accept': 'application/json'
    },
    body: JSON.stringify({ settings })
  });

  return response.json();
}
```

---

### Python (Requests)

```python
import requests

# Login
def login(email, password):
    response = requests.post(
        'https://erp.kpg.com/api/login',
        json={'email': email, 'password': password},
        headers={'Accept': 'application/json'}
    )
    response.raise_for_status()
    data = response.json()
    return data['token']

# Get user profile
def get_user(token):
    response = requests.get(
        'https://erp.kpg.com/api/user',
        headers={
            'Authorization': f'Bearer {token}',
            'Accept': 'application/json'
        }
    )
    response.raise_for_status()
    return response.json()

# Get settings by group
def get_settings(token, group):
    response = requests.get(
        f'https://erp.kpg.com/api/settings/group/{group}',
        headers={
            'Authorization': f'Bearer {token}',
            'Accept': 'application/json'
        }
    )
    response.raise_for_status()
    return response.json()

# Example usage
token = login('admin@kpg.com', 'SecurePassword123!')
user = get_user(token)
print(f"Logged in as: {user['user']['email']}")

settings = get_settings(token, 'general')
print(f"General settings: {settings}")
```

---

### PHP (Guzzle)

```php
<?php

use GuzzleHttp\Client;

$client = new Client([
    'base_uri' => 'https://erp.kpg.com/api/',
    'headers' => [
        'Accept' => 'application/json',
    ]
]);

// Login
$response = $client->post('login', [
    'json' => [
        'email' => 'user@example.com',
        'password' => 'password123'
    ]
]);

$data = json_decode($response->getBody(), true);
$token = $data['token'];

// Get user profile
$response = $client->get('user', [
    'headers' => [
        'Authorization' => "Bearer $token"
    ]
]);

$user = json_decode($response->getBody(), true);

// Update setting
$response = $client->put('settings/app.name', [
    'headers' => [
        'Authorization' => "Bearer $token"
    ],
    'json' => [
        'value' => 'New App Name'
    ]
]);
```

---

### cURL Examples

```bash
# Login
curl -X POST https://erp.kpg.com/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"email":"user@example.com","password":"password123"}'

# Save token
TOKEN="1|ABC123XYZ..."

# Get user profile
curl -X GET https://erp.kpg.com/api/user \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"

# Get provinces
curl -X GET https://erp.kpg.com/api/provinces \
  -H "Accept: application/json"

# Get districts for province 1
curl -X GET "https://erp.kpg.com/api/districts?province_id=1" \
  -H "Accept: application/json"

# Update setting
curl -X PUT https://erp.kpg.com/api/settings/app.locale \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"value":"en"}'

# Logout
curl -X POST https://erp.kpg.com/api/logout \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"
```

---

## Response Examples

### Success Response (200 OK)

```json
{
  "data": {
    "id": 1,
    "name": "Resource Name"
  },
  "message": "Operation successful"
}
```

### Created Response (201 Created)

```json
{
  "data": {
    "id": 5,
    "name": "New Resource"
  },
  "message": "Resource created successfully"
}
```

### Validation Error (422 Unprocessable Entity)

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": [
      "The email field is required."
    ],
    "password": [
      "The password must be at least 8 characters."
    ]
  }
}
```

### Unauthorized (401)

```json
{
  "message": "Unauthenticated."
}
```

### Forbidden (403)

```json
{
  "message": "This action is unauthorized."
}
```

### Not Found (404)

```json
{
  "message": "Resource not found."
}
```

### Rate Limit Exceeded (429)

```json
{
  "message": "Too Many Requests",
  "retry_after": 60
}
```

### Server Error (500)

```json
{
  "message": "Server Error",
  "error": "An unexpected error occurred."
}
```

---

## Best Practices

### 1. Always Use HTTPS

Never send API requests over unencrypted HTTP. Always use HTTPS to protect sensitive data.

```javascript
// ❌ BAD
const response = await fetch('http://erp.kpg.com/api/login', ...);

// ✅ GOOD
const response = await fetch('https://erp.kpg.com/api/login', ...);
```

---

### 2. Store Tokens Securely

- **Browser:** Use `localStorage` or `sessionStorage` (not cookies for tokens)
- **Mobile:** Use secure storage (Keychain on iOS, KeyStore on Android)
- **Server:** Use environment variables or secure vaults

```javascript
// Store token after login
localStorage.setItem('api_token', data.token);

// Retrieve token for requests
const token = localStorage.getItem('api_token');

// Remove token on logout
localStorage.removeItem('api_token');
```

---

### 3. Handle Errors Gracefully

Always check response status and handle errors appropriately.

```javascript
async function makeApiCall() {
  try {
    const response = await fetch('https://erp.kpg.com/api/user', {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json'
      }
    });

    if (!response.ok) {
      if (response.status === 401) {
        // Token expired, redirect to login
        window.location.href = '/login';
      } else if (response.status === 429) {
        // Rate limit exceeded
        alert('Too many requests. Please try again later.');
      } else {
        throw new Error(`API error: ${response.status}`);
      }
    }

    return await response.json();
  } catch (error) {
    console.error('API call failed:', error);
    throw error;
  }
}
```

---

### 4. Respect Rate Limits

Check rate limit headers and implement backoff strategy.

```javascript
async function apiCallWithRetry(url, options, maxRetries = 3) {
  for (let i = 0; i < maxRetries; i++) {
    const response = await fetch(url, options);

    if (response.status === 429) {
      const retryAfter = response.headers.get('Retry-After') || 60;
      await new Promise(resolve => setTimeout(resolve, retryAfter * 1000));
      continue;
    }

    return response;
  }

  throw new Error('Max retries exceeded');
}
```

---

### 5. Use Accept Header

Always include `Accept: application/json` to ensure JSON responses.

```bash
curl -H "Accept: application/json" https://erp.kpg.com/api/user
```

---

### 6. Validate Input Before Sending

Validate data client-side before making API calls to reduce unnecessary requests.

```javascript
function validateEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

async function login(email, password) {
  // Validate before API call
  if (!validateEmail(email)) {
    throw new Error('Invalid email format');
  }

  if (password.length < 8) {
    throw new Error('Password must be at least 8 characters');
  }

  // Make API call
  const response = await fetch('https://erp.kpg.com/api/login', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json'
    },
    body: JSON.stringify({ email, password })
  });

  return response.json();
}
```

---

### 7. Implement Token Refresh

Implement automatic token refresh when tokens expire.

```javascript
let token = localStorage.getItem('api_token');
let tokenExpiry = localStorage.getItem('token_expiry');

async function refreshToken() {
  // Implement token refresh logic
  const response = await fetch('https://erp.kpg.com/api/refresh', {
    method: 'POST',
    headers: {
      'Authorization': `Bearer ${token}`,
      'Accept': 'application/json'
    }
  });

  if (response.ok) {
    const data = await response.json();
    token = data.token;
    localStorage.setItem('api_token', token);
    localStorage.setItem('token_expiry', data.expires_at);
  }
}

async function apiCall(url, options) {
  // Check if token is expired
  if (Date.now() > tokenExpiry) {
    await refreshToken();
  }

  // Make API call with fresh token
  return fetch(url, {
    ...options,
    headers: {
      ...options.headers,
      'Authorization': `Bearer ${token}`
    }
  });
}
```

---

### 8. Log API Errors

Log API errors for debugging and monitoring.

```javascript
async function apiCall(url, options) {
  try {
    const response = await fetch(url, options);

    if (!response.ok) {
      // Log error details
      console.error('API Error:', {
        url,
        status: response.status,
        statusText: response.statusText,
        timestamp: new Date().toISOString()
      });

      // Send to monitoring service (optional)
      // sendToMonitoring({ url, status: response.status, ... });
    }

    return response;
  } catch (error) {
    console.error('Network Error:', error);
    throw error;
  }
}
```

---

## Security Considerations

### 1. Never Expose Tokens

- Don't commit tokens to version control
- Don't log tokens in console or logs
- Don't send tokens in URL parameters

### 2. Implement CORS Properly

Configure CORS to allow only trusted domains.

### 3. Use Strong Passwords

Enforce strong password requirements (min 10 characters, complexity).

### 4. Enable 2FA

Use two-factor authentication for sensitive accounts.

### 5. Rotate Tokens Regularly

Implement token expiration and refresh mechanism.

---

## Testing the API

### Postman Collection

You can test the API using Postman. Import the following collection:

**Environment Variables:**
```
base_url: https://erp.kpg.com/api
token: (obtained after login)
```

### Test Checklist

- [ ] Login with valid credentials
- [ ] Login with invalid credentials (should fail)
- [ ] Get user profile with valid token
- [ ] Get user profile without token (should fail)
- [ ] Logout and verify token is revoked
- [ ] Test rate limiting (make 100 requests quickly)
- [ ] Get provinces without authentication
- [ ] Get districts filtered by province
- [ ] Create job title (authenticated)
- [ ] Update settings (authenticated)

---

## Versioning

The API is currently at version 1.0. Future breaking changes will use version prefixes:

- Current: `https://erp.kpg.com/api/...`
- Future v2: `https://erp.kpg.com/api/v2/...`

---

## Support

For API support, contact:

- **Email:** api-support@kpg.com
- **Documentation:** https://erp.kpg.com/docs
- **Status Page:** https://status.erp.kpg.com

---

## Changelog

### Version 1.0 (2026-01-12)
- Initial API release
- Authentication endpoints
- Settings API
- Location data API
- Quick create API
- Rate limiting implemented
- Documentation created

---

**Document Version:** 1.0
**Last Updated:** January 12, 2026
**Maintained By:** ERP Khamphay Development Team

🤖 *Generated with [Claude Code](https://claude.com/claude-code)*
