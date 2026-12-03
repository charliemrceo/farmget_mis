# Farmget MIS API

This document describes the API for the Vue frontend and Postman. The API returns JSON.

## Base URL and headers

When running Laravel locally with `php artisan serve`, use:

```text
http://127.0.0.1:8001/api
```

Send these headers for JSON requests:

```text
Accept: application/json
Content-Type: application/json
```

All endpoints require authentication except `POST /register` and `POST /login`. For protected endpoints, send the access token as a bearer token:

```text
Authorization: Bearer <token>
```

## Axios setup in Vue

Install Axios if the Vue project does not already have it:

```sh
npm install axios
```

Set the API base URL in the Vue project's `.env`:

```env
VITE_API_BASE_URL=http://127.0.0.1:8000/api
```

Create `src/services/api.js`:

```js
import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL,
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
})

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('auth_token')

  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }

  return config
})

export default api
```

Restart the Vue development server after changing its `.env`. Store the `token` returned by login and remove it after logout:

```js
import api from '@/services/api'

export async function login(phone, password) {
  const { data } = await api.post('/login', { phone, password })
  localStorage.setItem('auth_token', data.token)
  return data
}

export async function logout() {
  try {
    await api.post('/logout')
  } finally {
    localStorage.removeItem('auth_token')
  }
}
```

For applications with stronger client-side security requirements, consider keeping tokens in memory rather than `localStorage` and review the authentication/storage design for your deployment.

## Authentication

### Register

`POST /register` — public; returns `201 Created`.

```json
{
  "name": "Amina Farmer",
  "phone": "0700000000",
  "password": "password123",
  "password_confirmation": "password123",
  "location": "Kampala",
  "role_id": 1
}
```

`role_id` and `location` are optional; when provided, `role_id` must exist. `password_confirmation` must match `password`. Registration creates the user but does not issue a token; call login next.

Response shape:

```json
{
  "message": "Registration successful",
  "user": {
    "id": 1,
    "name": "Amina Farmer",
    "phone": "0700000000",
    "location": "Kampala",
    "role_id": 1,
    "role": {
      "id": 1,
      "name": "farmer",
      "description": null
    }
  }
}
```

### Login

`POST /login` — public; returns `200 OK`.

```json
{
  "phone": "0700000000",
  "password": "password123"
}
```

Response includes the bearer token:

```json
{
  "message": "Login successful",
  "token": "1|token-value",
  "user": {
    "id": 1,
    "name": "Amina Farmer",
    "phone": "0700000000",
    "role_id": 1,
    "role": {
      "id": 1,
      "name": "farmer",
      "description": null
    }
  },
  "token_type": "Bearer"
}
```

### Current user and logout

| Method | Endpoint | Purpose |
|---|---|---|
| `GET` | `/user` | Return the authenticated user and their role. |
| `POST` | `/logout` | Revoke the current bearer token. Remove the saved token in the frontend after logout. |

## CRUD resources

All resource endpoints below require a bearer token. The standard routes use these methods:

| Action | Method | URL |
|---|---|---|
| List | `GET` | `/{resource}` |
| Create | `POST` | `/{resource}` |
| Read one | `GET` | `/{resource}/{id}` |
| Update | `PUT` or `PATCH` | `/{resource}/{id}` |
| Delete | `DELETE` | `/{resource}/{id}` |

For partial updates, use `PATCH` and include only fields to change. `PUT` also accepts partial fields in the current implementation.

### Roles

Resource: `/roles`

| Field | Create | Update | Rules |
|---|---|---|---|
| `name` | Required | Optional | String, maximum 255 characters, unique. |
| `description` | Optional | Optional | String, maximum 1000 characters; can be `null`. |

Example create/update body:

```json
{
  "name": "farmer",
  "description": "Farm produce supplier"
}
```

List response: `{ "roles": [...] }`. Create/read/update responses contain a `role` object. Delete returns `{ "message": "Role deleted successfully" }`.

### Users

Resource: `/users`

| Field | Create | Update | Rules |
|---|---|---|---|
| `name` | Required | Optional | String, maximum 255 characters. |
| `phone` | Required | Optional | String, maximum 15 characters, unique. |
| `password` | Required | Optional | String, minimum 4 characters; include matching `password_confirmation`. |
| `role_id` | Optional | Optional | Existing role ID or `null`. |
| `location` | Optional | Optional | String, maximum 255 characters; can be `null`. |
| `is_active` | Optional | Optional | Boolean. |

Example create body:

```json
{
  "name": "Amina Farmer",
  "phone": "0700000000",
  "password": "password123",
  "password_confirmation": "password123",
  "role_id": 1,
  "location": "Kampala",
  "is_active": true
}
```

List response: `{ "users": [...] }`. Create/read/update responses contain a `user` object with its role. Passwords are not returned.

### Produces

Resource: `/produces`

| Field | Create | Update | Rules |
|---|---|---|---|
| `name` | Required | Optional | String, maximum 255 characters. |
| `crop` | Required | Optional | String, maximum 255 characters. |
| `quantity` | Required | Optional | Numeric, at least 0. |
| `variety` | Required | Optional | String, maximum 255 characters. |
| `unit` | Required | Optional | String, maximum 50 characters. |
| `price_per_unit` | Required | Optional | Numeric, at least 0. |

Example create/update body:

```json
{
  "name": "Tomatoes",
  "crop": "Tomato",
  "quantity": 25,
  "variety": "Roma",
  "unit": "kg",
  "price_per_unit": 1500
}
```

List response: `{ "produces": [...] }`. Create and update responses contain the produce in `data`; read-one contains it in `produce`.

### Farmers

Resource: `/farmers`

| Field | Create | Update | Rules |
|---|---|---|---|
| `name` | Required | Optional | String, maximum 255 characters. |
| `variety` | Optional | Optional | String, maximum 255 characters; can be `null`. |
| `unit` | Required | Optional | String, maximum 30 characters. |
| `phone` | Required | Optional | String, maximum 10 characters. |
| `location` | Optional | Optional | String, maximum 255 characters; can be `null`. |
| `quantity` | Required | Optional | Numeric, at least 0. |
| `role_id` | Optional | Optional | Existing role ID or `null`. |

Example create/update body:

```json
{
  "name": "Amina Farmer",
  "variety": "Roma",
  "unit": "kg",
  "phone": "0700000000",
  "location": "Kampala",
  "quantity": 25,
  "role_id": 1
}
```

List response: `{ "farmers": [...] }`. Create/read/update responses contain a `farmer` object with its role.

### Crops and varieties

Resources: `/crops` and `/varieties`.

Both use the standard CRUD routes. Create/update fields:

| Field | Create | Update | Rules |
|---|---|---|---|
| `name` | Required | Optional | String, maximum 255 characters, unique within its resource. |
| `description` | Optional | Optional | String, maximum 1000 characters; can be `null`. |

Example:

```json
{
  "name": "Maize",
  "description": "Maize crop"
}
```

The list responses are `{ "crops": [...] }` and `{ "varieties": [...] }`. Create/read/update responses contain the resource object using the singular key (`crop` or `variety`). Delete returns a success message.

## Legacy endpoint aliases

These authenticated aliases are retained for existing clients. New Vue code should use the REST-style routes above.

| Action | Role | User | Produce | Farmer |
|---|---|---|---|---|
| Create | `POST /create-role` | `POST /create-user` | `POST /create-produce` | `POST /create-addFarmer` |
| List | `GET /read-roles` | `GET /read-users` | `GET /read-produces` | `GET /read-addFarmers` |
| Read one | `GET /read-role/{id}` | `GET /read-user/{id}` | `GET /read-produce/{id}` | `GET /read-addFarmer/{id}` |
| Update | `POST`, `PUT`, or `PATCH /update-role/{id}` | `POST`, `PUT`, or `PATCH /update-user/{id}` | `POST`, `PUT`, or `PATCH /update-produce/{id}` | `POST`, `PUT`, or `PATCH /update-addFarmer/{id}` |
| Delete | `DELETE /delete-role/{id}` | `DELETE /delete-user/{id}` | `DELETE /delete-produce/{id}` | `DELETE /delete-addFarmer/{id}` |

## Status codes and Axios errors

| Status | Meaning |
|---|---|
| `200` | Request succeeded. |
| `201` | Resource created (or registration completed). |
| `401` | Missing/invalid token, or login credentials are incorrect. |
| `403` | Account is inactive. |
| `404` | Requested resource was not found. |
| `422` | Request validation failed. |

Laravel validation errors are returned as JSON with field-specific messages:

```json
{
  "message": "The phone field is required.",
  "errors": {
    "phone": ["The phone field is required."]
  }
}
```

In Vue, handle Axios errors like this:

```js
try {
  const { data } = await api.post('/produces', {
    name: 'Tomatoes',
    crop: 'Tomato',
    quantity: 25,
    variety: 'Roma',
    unit: 'kg',
    price_per_unit: 1500,
  })
  console.log(data)
} catch (error) {
  if (error.response?.status === 422) {
    const fieldErrors = error.response.data.errors
    console.error(fieldErrors)
  } else if (error.response?.status === 401) {
    localStorage.removeItem('auth_token')
    // Redirect to the login page in the Vue app.
  } else {
    console.error(error.response?.data ?? error.message)
  }
}
```
