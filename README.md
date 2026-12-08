# Portal za stručnu praksu

Web portal koji zamenjuje Google dokumente i tabele u organizaciji stručne prakse: studenti se prijavljuju, formiraju timove, biraju projekte i vode dnevnik prakse, a mentor sve prati na jednom mestu.

## Funkcionalnosti

- Prijava preko GitHub naloga (OAuth), uloge `student` i `mentor`
- Mentor objavljuje projekte; student formira tim i bira slobodan projekat (jedan projekat, jedan tim)
- Tim upisuje link ka GitHub repozitorijumu
- Dnevnik prakse: datum, broj sati, opis aktivnosti i šta je naučeno
- Izvoz dnevnika prakse u PDF (student za sebe, mentor za bilo kog studenta)
- Mentor pregled: projekti, timovi i svi unosi u dnevnik

## Tehnologije

Laravel (PHP 8.3), Blade, Bootstrap 5, MySQL 8, Laravel Socialite, Docker Compose.
Bez SPA sloja (Vue/React).

## Pokretanje (Docker)

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

Aplikacija: http://localhost:8000
MySQL sa host mašine: `127.0.0.1:3307` (korisnik i lozinka iz `.env`).

Korisne komande:

```bash
docker compose exec app php artisan route:list
docker compose exec app php artisan test
docker compose logs -f app
docker compose down
```

## GitHub OAuth

1. GitHub → Settings → Developer settings → OAuth Apps → New OAuth App
2. Homepage URL: `http://localhost:8000`
3. Authorization callback URL: `http://localhost:8000/auth/github/callback`
4. U `.env` upisati:

```dotenv
GITHUB_CLIENT_ID=...
GITHUB_CLIENT_SECRET=...
```

U lokalnom okruženju (`APP_ENV=local`) na stranici za prijavu postoji i razvojna prijava bez GitHub-a. Ruta `POST auth/dev/{user}` van `local` okruženja vraća 404.

## PDF izvoz

Driver se bira u `.env` promenljivom `PDF_DRIVER`:

| Vrednost | Opis |
|---|---|
| `html` | Podrazumevano. Vraća HTML izveštaj (bez dodatnih paketa) |
| `dompdf` | Pravi PDF. Potrebno: `composer require barryvdh/laravel-dompdf` |
| `gotenberg` | Pravi PDF preko Gotenberg servisa. Potrebno: odkomentarisati `gotenberg` servis u `docker-compose.yml` i podesiti `GOTENBERG_URL=http://gotenberg:3000` |

Nakon promene: `docker compose exec app php artisan config:clear`.

## Rute

| Metoda | Putanja | Ime | Uloga |
|---|---|---|---|
| GET | `/login` | `login` | gost |
| GET | `/auth/github/redirect` | `auth.github.redirect` | gost |
| POST | `/logout` | `logout` | prijavljen |
| GET | `/dashboard` | `student.dashboard` | student |
| GET | `/projects` | `projects.index` | student, mentor |
| POST | `/projects/{project}/assign` | `projects.assign` | student |
| GET/POST | `/team` | `teams.show`, `teams.store` | student |
| PUT | `/team/repository` | `teams.repository.update` | student |
| GET/POST | `/logs` | `logs.index`, `logs.store` | student |
| GET | `/pdf/log` | `pdf.log` | student |
| GET | `/mentor` | `mentor.dashboard` | mentor |
| GET | `/mentor/teams` | `mentor.teams.index` | mentor |
| GET | `/mentor/logs` | `mentor.logs.index` | mentor |
| GET | `/pdf/students/{student}` | `pdf.student` | mentor |

## Struktura

```
app/Http/Controllers/    Auth, Student, Projects, Teams, Logs, Mentor, Pdf
app/Services/            Teams, Logs, Projects, Pdf (generatori PDF-a)
app/Contracts/Pdf/       InternshipLogPdfGenerator
resources/views/         layouts, auth, student, projects, teams, logs, mentor, pdf
routes/                  auth, student, projects, teams, logs, mentor, pdf
docker/nginx/            konfiguracija nginx-a
```

## Rad u timu

- Nova funkcionalnost = nova grana (`git checkout -b naziv-funkcionalnosti`), spajanje preko pull request-a u `main`
- `.env` se ne commit-uje; sve nove promenljive dodati u `.env.example`

## Autori

- Pavle Vanić ([@github-korisnik](https://github.com/pavlevanic))
- Aleksa Prljić ([@github-korisnik](https://github.com/Prkii))