# Vue + Vuetify + PHP (Composer) starter

Ez a minta projekt egy modern frontend + backend induló váz:

- Frontend: Vue 3 (Vite) + Vuetify
- Backend: PHP 8 + Slim 4 (Composer)
- Backend tesztelés: PHPUnit (Composer script)

## Struktúra

- `frontend/` - Vue + Vuetify alkalmazás
- `backend/` - PHP API (Slim)

## Frontend indítás

```bash
cd frontend
copy .env.example .env
npm install
npm run dev
```

## Backend indítás

```bash
cd backend
composer install
composer serve
```

Ezután a backend fut: `http://localhost:8000`

Health endpoint:

`http://localhost:8000/api/health`

Felvételi pontszámítás endpoint:

`POST http://localhost:8000/api/admission-score`

## Backend tesztek futtatása

```bash
cd backend
composer test
```

A backendben az API health válasz OOP service rétegen megy át:

- `App\Application\HealthService`
- `App\Domain\HealthStatus`
- `App\Application\Clock\ClockInterface` + `SystemClock`

## Teszt fixture adatok helye

A feladathoz kapott minta bemenetek ide kerültek:

- `backend/tests/Fixtures/HomeworkInputFixtures.php`

Ezeket unit/integration tesztekben lehet használni központi fixture forrásként.

## Felvételi pontszámítás logika

A jelenlegi implementáció:

- ellenőrzi a kötelező tárgyakat (magyar, történelem, matematika),
- hibát ad 20% alatti bármelyik érettségi esetén,
- alappontot számol szak követelmény alapján,
- ELTE IK Programtervező: kötelező matematika, választható biológia/fizika/informatika/kémia,
- PPKE BTK Anglisztika: kötelező angol emelt szinten, választható francia/német/olasz/orosz/spanyol/történelem,
- többletpontot számol emelt szint és nyelvvizsga alapján (max 100),
- azonos nyelvből több nyelvvizsga esetén csak a magasabb pontérték kerül beszámításra.

## Frontend-Backend kapcsolat

A frontend az API alap URL-jét innen olvassa:

- `frontend/.env`
- változó: `VITE_API_BASE_URL`

Példa:

```env
VITE_API_BASE_URL=http://localhost:8000
```
