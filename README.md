# Portal za stručnu praksu

Web portal koji zamenjuje Google dokumente i tabele u organizaciji stručne prakse: studenti se prijavljuju, formiraju timove, biraju projekte i vode dnevnik prakse, a mentor sve prati na jednom mestu.

## Funkcionalnosti

- Prijava preko GitHub naloga (OAuth); uloge `student` i `mentor`; pri prvoj prijavi korisnik dopunjava profil (ime i prezime ćirilicom, broj indeksa, e-adresa)
- Mentor objavljuje projekte (opis, težina, stack, MVP, bonus, maksimalan broj članova, dodatne informacije)
- Student bira projekat i time formira tim, a zatim dodaje kolege (do maksimalnog broja članova); jedan projekat, jedan tim
- Tim upisuje link ka GitHub repozitorijumu; mentor na početnoj strani vidi poslednje commit-ove izabranog tima
- Dnevnik prakse: datum, broj sati, opis aktivnosti i (opciono) šta je naučeno; pomoć za unos ćirilicom
- Izvoz dnevnika u PDF po obrascu PMF-a (student za sebe, mentor za bilo kog studenta)
- Pregled studenata za mentora: projekat, status dnevnika (U toku / Završen), e-adresa, PDF
- Termini i prisustvo: mentor pravi termine i čekira prisutne, a student vidi svoje prisustvo; prijava QR kodom ili kodom sa ekrana tokom termina

## Tehnologije

Laravel (PHP 8.3), Blade, Bootstrap 5 (CDN), MySQL 8, Laravel Socialite, Gotenberg / dompdf, Docker Compose. Bez SPA sloja (Vue/React).

Bootstrap i biblioteke za QR kod se učitavaju sa CDN-a, pa je potrebna internet veza.

## Preduslovi

- Docker i Docker Compose (Docker Desktop). Na Windows-u raditi unutar WSL-a (Ubuntu) i klonirati projekat u WSL fajl sistem (`~/projects`), ne u `/mnt/c`
- Git
- GitHub nalog (za OAuth aplikaciju)

## Pokretanje

### 1. Preuzimanje i `.env`

```bash
git clone https://github.com/pavlevanic/portal-praksa portal-praksa
cd portal-praksa
cp .env.example .env
```

### 2. GitHub OAuth aplikacija

Bez ovoga prijava ne radi.

1. GitHub → **Settings → Developer settings → OAuth Apps → New OAuth App**
2. **Homepage URL:** `http://localhost:8000`
3. **Authorization callback URL** (u novijem prikazu može pisati *Redirect URI*): `http://localhost:8000/auth/github/callback`
4. Posle kreiranja kopirati **Client ID**, a za **Client secret** kliknuti *Generate a new client secret*. Secret se vidi samo jednom.
5. Upisati u `.env`:

```dotenv
GITHUB_CLIENT_ID=...
GITHUB_CLIENT_SECRET=...
```

Adresa u OAuth aplikaciji mora da se **tačno poklapa** sa `GITHUB_REDIRECT_URI` i `APP_URL` u `.env` (isti port 8000, `localhost` a ne `127.0.0.1`). Svaki programer može da napravi sopstvenu OAuth aplikaciju.

### 3. Podizanje i instalacija

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app chmod -R 777 storage bootstrap/cache
docker compose exec app php artisan migrate
```

Aplikacija: http://localhost:8000
MySQL sa host mašine: `127.0.0.1:3307` (korisnik i lozinka iz `.env`).

### 4. Prvi mentor

Svako ko se prijavi postaje student. Postavi svoj GitHub ID u `MENTOR_GITHUB_IDS` (vidi odeljak *Uloge*), pa se prijavi. Nalog dobija ulogu mentora.

### Svakodnevno korišćenje

```bash
docker compose up -d                              # pokretanje
docker compose down                               # zaustavljanje (podaci u bazi ostaju)
docker compose down -v                            # zaustavljanje i BRISANJE baze
docker compose logs -f app                        # logovi aplikacije
docker compose exec app php artisan migrate       # posle git pull, ako ima novih migracija
docker compose exec app composer install          # posle git pull, ako se promenio composer.json
```

Posle izmene `.env` ili konfiguracije:

```bash
docker compose exec app php artisan config:clear
docker compose exec app php artisan route:clear
docker compose exec app php artisan view:clear
```

## Podešavanje `.env`

| Promenljiva | Opis |
|---|---|
| `APP_ENV` | `local` uključuje razvojnu prijavu bez GitHub-a; na serveru staviti `production` |
| `APP_URL` | `http://localhost:8000` (mora odgovarati OAuth aplikaciji) |
| `APP_TIMEZONE` | `Europe/Belgrade` (vremena termina) |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_ROOT_PASSWORD` | Podaci za MySQL kontejner (`DB_HOST=mysql`, `DB_PORT=3306`) |
| `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET`, `GITHUB_REDIRECT_URI` | GitHub OAuth prijava |
| `MENTOR_GITHUB_IDS` | Numerički GitHub ID-jevi mentora, odvojeni zarezom |
| `GITHUB_API_TOKEN` | Opciono: token za prikaz commit-ova (veći limit zahteva) |
| `PDF_DRIVER` | `auto`, `gotenberg`, `dompdf` ili `html` |
| `GOTENBERG_URL` | `http://gotenberg:3000` |
| `PRACTICE_*` | Podaci iz obrasca dnevnika (vidi odeljak *PDF izvoz*) |

Razvojni nalozi (samo za `APP_ENV=local`): na stranici za prijavu se ispod GitHub dugmeta prikazuju nalozi iz baze. Probni nalozi se prave ovako:

```bash
docker compose exec app php artisan tinker --execute="App\Models\User::create(['name'=>'Test Mentor','email'=>'mentor@test.rs','github_id'=>'9001','github_username'=>'test-mentor','role'=>'mentor']); App\Models\User::create(['name'=>'Test Student','email'=>'student@test.rs','github_id'=>'9002','github_username'=>'test-student','role'=>'student']);"
```

Ruta za razvojnu prijavu (`POST auth/dev/{user}`) van `local` okruženja vraća 404.

## Uloge

Svako ko se prijavi preko GitHub-a postaje **student**. Mentori se određuju u `.env` listom numeričkih GitHub ID-jeva (odvojenih zarezom):

```dotenv
MENTOR_GITHUB_IDS=12345678,87654321
```

ID se vidi na `https://api.github.com/users/<github-korisnicko-ime>` (polje `id`). Koristi se ID, a ne korisničko ime, jer korisničko ime može da se promeni i preuzme neko drugi. Nalog postaje mentor pri sledećoj prijavi (posle izmene: `php artisan config:clear`).

Skidanje uloge mentora (nakon uklanjanja ID-ja iz `.env`):

```bash
docker compose exec app php artisan tinker --execute="App\Models\User::where('github_username', 'KORISNIK')->update(['role' => 'student']);"
```

## PDF izvoz dnevnika

Izgled prati obrazac PMF-a (Letter format, Times New Roman 12 pt, zaglavlje sa grbom, numerisani dani, napomena i potpisi). Logo je u `public/images/pmf-logo.png`.

Driver se bira promenljivom `PDF_DRIVER`:

| Vrednost | Opis |
|---|---|
| `auto` | **Preporučeno.** Pokušava Gotenberg, a ako nije dostupan pravi PDF preko dompdf-a |
| `gotenberg` | PDF preko Gotenberg servisa (Chromium). Najtačniji izgled |
| `dompdf` | PDF direktno iz PHP-a, bez dodatnog servisa. Izgled je približan (drugi font za ćirilicu, pa se prelomi stranica mogu razlikovati) |
| `html` | Ne pravi PDF, već vraća HTML stranu |

### Gotenberg

Servis `gotenberg` je definisan u `docker-compose.yml` i podiže se sa ostalim kontejnerima. Provera:

```bash
docker compose ps
docker compose exec app php -r "echo file_get_contents('http://gotenberg:3000/health');"
```

Odgovor mora da sadrži `"status":"up"`. Da bi izgled bio kao u obrascu, kontejner treba da ima font Liberation Serif:

```bash
docker compose exec gotenberg fc-list | grep -i liberation
```

Ako želiš da radi bez Gotenberga, u `.env` stavi `PDF_DRIVER=dompdf` (dompdf se instalira preko `composer install`).

### Podaci iz obrasca

Podrazumevane vrednosti su u `config/portal.php`, a menjaju se u `.env` (vrednosti sa razmacima u navodnicima):

```dotenv
PRACTICE_STUDY_YEAR="I година МАС"
PRACTICE_SCHOOL_YEAR="2026./2027."
PRACTICE_STUDY_PROGRAM="Информатика"
PRACTICE_CENTER="W3 Lab digital solutions d.o.o."
PRACTICE_CENTER_SHORT="W3 Lab"
PRACTICE_SUPERVISOR="Владимир Вучковић"
PRACTICE_MENTOR="др Марко Смилић, доцент"
PRACTICE_REQUIRED_DAYS=15
```

`PRACTICE_REQUIRED_DAYS` je broj unosa posle kog je dnevnik "Završen" na mentorskom pregledu.

## Commit-ovi tima (GitHub API)

Na početnoj strani mentora bira se tim, a u trećoj koloni se prikazuje poslednjih 10 commit-ova repozitorijuma tog tima (link koji je tim upisao na stranici *Moj tim*).

- Radi samo za **javne** repozitorijume. Privatan repozitorijum se prikazuje kao nepronađen.
- Funkcioniše i bez tokena, ali GitHub tada dozvoljava samo 60 zahteva na sat po IP adresi. Sa tokenom je limit 5000 na sat.
- Rezultati se keširaju 5 minuta.

Pravljenje tokena:

1. GitHub → **Settings → Developer settings → Personal access tokens → Fine-grained tokens → Generate new token**
2. Naziv `portal-praksa-commits`, rok važenja do kraja prakse
3. **Repository access:** *Public repositories (read-only)*. Dozvole nisu potrebne.
4. Upisati u `.env` (token se nikad ne commit-uje):

```dotenv
GITHUB_API_TOKEN=github_pat_...
```

```bash
docker compose exec app php artisan config:clear
docker compose exec app php artisan cache:clear
```

## Termini i prisustvo

- **Mentor** pravi termine (*Termini*) i na stranici *Prisustvo* čekira prisutne studente.
- **Student** u *Prisustvo* vidi na koliko je termina bio prisutan.
- **Prijava QR kodom:** mentor na stranici prisustva klikne *Otvori prijavu*. Prikazuju se QR kod i šestocifreni kod koji važe od početka do kraja termina (mentor ih može ranije da zatvori). Student skenira QR kod u stranici *Prisustvo* ili običnom kamerom telefona, ili ukuca kod ručno.

Uslovi za QR prijavu:

- QR kod sadrži adresu na kojoj je mentor otvorio aplikaciju. Ako je to `localhost:8000`, telefon studenta ne može da je otvori. Za pravu upotrebu aplikacija mora da bude dostupna na adresi koju telefoni vide (server ili tunel), a mentor je otvara baš na toj adresi.
- Skener unutar stranice traži `https` (ili `localhost`). Na običnoj `http` adresi ostaje unos koda ručno ili skeniranje kamerom telefona.

## Stranice

Za svaku ulogu (potpuna lista: `docker compose exec app php artisan route:list`):

| Uloga | Putanje |
|---|---|
| Svi | `/login`, `/profile` (klik na ime u navigaciji), `/projects`, `/projects/{id}` |
| Student | `/dashboard`, `/team`, `/logs`, `/logs/{id}/edit`, `/meetings`, `/prisustvo/{token}`, `/pdf/log` |
| Mentor | `/mentor`, `/mentor/projects/create`, `/mentor/projects/{id}/edit`, `/mentor/teams`, `/mentor/logs`, `/mentor/meetings`, `/mentor/meetings/{id}/attendance`, `/pdf/students/{id}` |

## Struktura

```
app/Http/Controllers/    Auth, Profile, Student, Projects, Teams, Logs, Mentor, Pdf
app/Http/Middleware/     EnsureUserHasRole, EnsureProfileIsComplete
app/Services/            Auth, Teams, Logs, Projects, Meetings, GitHub, Pdf
app/Support/             Cyrillic (transliteracija)
config/portal.php        PDF driver, podaci iz obrasca, mentori
resources/views/         layouts, auth, profile, student, projects, teams, logs, mentor, pdf
routes/                  auth, profile, student, projects, teams, logs, mentor, pdf
docker/nginx/            konfiguracija nginx-a
```

## Česti problemi

| Problem | Rešenje |
|---|---|
| GitHub posle prijave vraća na pogrešan port ili 404 | `APP_URL`, `GITHUB_REDIRECT_URI` i callback u OAuth aplikaciji moraju imati isti port (8000). Zatim `config:clear` |
| `Permission denied` ili `tempnam()` greška u `storage` | `docker compose exec app chmod -R 777 storage bootstrap/cache` |
| Fajlovi iz `artisan make:*` ostaju vlasništvo root-a i ne mogu da se sačuvaju | `sudo chown -R $USER:$USER .`; generisati sa `docker compose exec --user $(id -u):$(id -g) app php artisan make:...` |
| `Unknown column` posle `git pull` | `docker compose exec app php artisan migrate` |
| `Route [...] not defined` ili izmena se ne vidi | `route:clear`, `view:clear`, `config:clear` |
| `localhost:8000` se ne otvara u Windows browseru | Probati `http://127.0.0.1:8000`; proveriti da je port 8000 prosleđen (u Cursoru panel *Ports*) |
| PDF vraća grešku ili izgleda drugačije | Proveriti Gotenberg (odeljak *PDF izvoz*) i `storage/logs/laravel.log`; privremeno `PDF_DRIVER=dompdf` |
| Greška da tabela `cache` ne postoji | U `.env` staviti `CACHE_STORE=file` |
| Commit-ovi tima se ne prikazuju | Repozitorijum mora biti javan, a link oblika `https://github.com/korisnik/repozitorijum` |
| Skener QR koda ne dobija kameru | Potreban je `https` ili `localhost`; koristiti kod ručno |

## Autori

- Pavle Vanić ([@pavlevanic](https://github.com/pavlevanic))
- Aleksa Prljić ([@Prkii](https://github.com/Prkii))