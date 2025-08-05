
# SuperApp – User Registration & Login

A modern authentication starter built with **Laravel 12** (API mode), **Vue 3**, **Pinia**, **Zod**, and **TailwindCSS**.  
Includes JWT authentication, multi-step registration, validation, Docker setup, and a beautiful UI.

---

## Features

- Multi-step registration with real-time field validation (Zod)
- Secure JWT login (token managed with Pinia)
- Success modal after signup
- Beautiful dark UI (TailwindCSS)
- Persistent MySQL DB via Docker
- Easy setup with Docker Compose
- State management via Pinia
- All API endpoints documented

---

## Quick Start

### 1. Clone the repository

```bash
git clone https://github.com/edmartabon/SuperApp.git
cd superapp
```

---

### 2. Start Backend (Laravel, MySQL, phpMyAdmin via Docker)

```bash
docker-compose up -d --build
```

- Laravel: [http://localhost](http://localhost)
- phpMyAdmin: [http://localhost:8081](http://localhost:8081) (`laravel`/`secret`)
- MySQL: Port `3306` (credentials in `docker-compose.yml`)

---

### 3. Install Composer dependencies

```bash
docker exec -it app composer install
```

---

### 4. Configure .env and generate Laravel key

```bash
cp .env.example .env
docker exec -it app php artisan key:generate
```

---

### 5. Run Laravel migrations

```bash
docker exec -it app php artisan migrate
```

---

### 6. Setup Frontend

```bash
yarn install
```

---

### 7. Run Frontend Dev Server

```bash
yarn dev
```

- Open [http://localhost:5173](http://localhost:5173) (or your Vite port)

---

## Project Structure (Frontend)

```
src/
  components/
    Auth/
      SuccessModal.vue
  pages/
    Home.vue
    Login.vue
    Register.vue
    Secure.vue
    Landing.vue
  stores/
    profile.js
  schemas/
    loginSchema.js
    registerSchema.js
```

---

## API Endpoints

- `POST /api/login` — Login, returns JWT + user
- `POST /api/register` — Register new user
- `GET /api/user` — Get current authenticated user (use JWT token)

---

## Environment Variables

- **Laravel**: `.env` for DB/JWT configs (see `.env.example`)
- **Frontend**: Update API base URL if needed in your code or `.env`

---

## Usage Flow

- Go to `/` – see modern landing page
- Click **Sign Up** for multi-step registration (with field-level Zod validation)
- On success, see confirmation modal, then auto-redirect to login
- Login with JWT (token stored securely with Pinia)
- Access authenticated pages (`/secure`, etc.)

---

## Security & Best Practices

- All sensitive info (token, user) managed via Pinia and localStorage
- **JWT** is used in `Authorization: Bearer ...` headers for secure API requests
- **CSRF** not required for pure API requests, but keep `Accept: application/json`
- Input validation on both frontend (Zod) and backend (Laravel FormRequest)
- Password rules enforced on both ends

---

## Troubleshooting

- **White screen?** — Check Vite and Laravel logs; likely frontend or API config
- **API 405/401/419 errors?** — Check CORS and JWT setup, and API route registration
- **phpMyAdmin** won’t start? — Port 8081 in use; change to another in `docker-compose.yml`


