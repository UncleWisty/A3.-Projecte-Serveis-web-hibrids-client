# School App Deployment

## Services

- Frontend: http://localhost:8080
- Backend API: http://localhost:8000/api
- MySQL: localhost:3307

## OAuth Client

- client_id: school-spa-client
- client_secret: school-spa-secret
- token endpoint: http://localhost:8000/api/oauth/token
- grant_type: client_credentials

## Start

```bash
docker compose up -d --build
```

## Stop

```bash
docker compose down
```

## Reset Database

```bash
docker compose down -v
docker compose up -d --build
```

## Quick Token Test

```bash
curl -X POST http://localhost:8000/api/oauth/token \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "grant_type=client_credentials&client_id=school-spa-client&client_secret=school-spa-secret"
```

## API Protected Endpoint Test

```bash
TOKEN=$(curl -s -X POST http://localhost:8000/api/oauth/token \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "grant_type=client_credentials&client_id=school-spa-client&client_secret=school-spa-secret" | jq -r '.access_token')

curl http://localhost:8000/api/teachers -H "Authorization: Bearer ${TOKEN}"
```
