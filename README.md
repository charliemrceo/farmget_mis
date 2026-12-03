# Farmget MIS API

## Run locally

1. Start Apache and MySQL in XAMPP and create a MySQL database named `farmget_mis`.
2. Set `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` to match your local database.
3. Run:

   ```sh
   composer install
   php artisan config:clear
   php artisan migrate
   php artisan serve
   ```

4. In Postman, use `http://127.0.0.1:8000/api` as the base URL. Send JSON requests with `Accept: application/json` and `Content-Type: application/json`.

If you change database settings or `.env`, clear Laravel's configuration cache before running migrations or starting the server.

## Authentication

`POST /register` is public. Example JSON:

```json
{
  "name": "Test Farmer",
  "phone": "0700000000",
  "password": "password123",
  "password_confirmation": "password123",
  "location": "Kampala"
}
```

`POST /login` is public. Send `phone` and `password`; copy the returned `token`.

For protected requests, select **Bearer Token** in Postman's Authorization tab and paste the token. Alternatively, send `Authorization: Bearer <token>`. `GET /user` returns the signed-in user and `POST /logout` revokes the current token.

## Protected endpoints

All resource endpoints below require a bearer token. Use JSON bodies for `POST`, `PUT`, and `PATCH`.

| Resource | Collection | Item |
|---|---|---|
| Roles | `GET, POST /roles` | `GET, PUT, PATCH, DELETE /roles/{id}` |
| Users | `GET, POST /users` | `GET, PUT, PATCH, DELETE /users/{id}` |
| Produces | `GET, POST /produces` | `GET, PUT, PATCH, DELETE /produces/{id}` |
| Farmers | `GET, POST /farmers` | `GET, PUT, PATCH, DELETE /farmers/{id}` |
| Crops | `GET, POST /crops` | `GET, PUT, PATCH, DELETE /crops/{id}` |
| Varieties | `GET, POST /varieties` | `GET, PUT, PATCH, DELETE /varieties/{id}` |

The earlier `/create-*`, `/read-*`, `/update-*`, and `/delete-*` role, user, produce, and farmer URLs are also supported for compatibility. Updates on those URLs accept `POST`, `PUT`, or `PATCH`.

### Example produce request

`POST /produces`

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

### Example farmer request

`POST /farmers`

```json
{
  "name": "Test Farmer",
  "variety": "Roma",
  "unit": "kg",
  "phone": "0700000000",
  "location": "Kampala",
  "quantity": 25
}
```

Validation errors return `422` with field-specific messages. Missing records return `404`; protected endpoints without a valid token return `401`.
