# Holocron: archivio Star Wars

**Holocron** è un archivio a tema Star Wars con film, personaggi, specie e pianeti. Il progetto è composto da due parti: un sito pubblico in React e un backoffice con API REST in Laravel.

Progetto didattico realizzato per il corso Boolean. Star Wars è un marchio di Lucasfilm Ltd.: questo progetto non è affiliato né approvato da Lucasfilm o Disney.

## Struttura del repository

```
star-wars-app/
├── backend/    Backoffice e API REST (Laravel)
└── frontend/   Sito pubblico (React + Vite)
```

## Cosa fa

- **Sito pubblico (`frontend`)**: home con l'accesso alle quattro sezioni e il numero di elementi presenti in ciascuna; elenco e pagina di dettaglio per film, personaggi, specie e pianeti; collegamenti tra le schede, come i personaggi di un film o gli abitanti di un pianeta; pagina 404 per gli indirizzi sbagliati.
- **Backoffice (`backend`)**: area protetta da login, in cui creare, modificare ed eliminare film, personaggi, specie e pianeti, con upload delle immagini.
- **API REST (`backend`)**: endpoint in sola lettura per `films`, `people`, `species` e `planets`, usati dal sito pubblico.

## Database

| Tabella | Contenuto | Relazioni |
| --- | --- | --- |
| `planets` | nome, clima, terreno, popolazione, immagine | un pianeta ha molti personaggi |
| `species` | nome, lingua, immagine | una specie ha molti personaggi |
| `people` | nome, altezza, peso, capelli, occhi, anno di nascita, genere, immagine | appartiene a un pianeta e a una specie (opzionali) |
| `films` | titolo, episodio, data di uscita, regista, sinossi, immagine | molti-a-molti con i personaggi (tabella `film_person`) |

I dati iniziali arrivano dai file JSON in formato SWAPI (la Star Wars API) inclusi nel seeder.

## Tecnologie

- **Backend**: PHP 8.2+, Laravel, Laravel Breeze per il login, MySQL, Blade, Bootstrap, Vite.
- **Frontend**: React 19, Vite, React Router, Bootstrap 5 e Bootstrap Icons.

## Avvio rapido

Servono PHP 8.2+, Composer, Node.js, npm e MySQL.

### 1. Backend (Laravel)

```bash
cd backend
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Crea un database vuoto chiamato `star_wars_app` e imposta le credenziali MySQL nel file `.env`. Poi:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve    # backoffice e API su http://localhost:8000
npm run dev          # in un secondo terminale, per Vite
```

Il seeder crea anche un utente di test per lo sviluppo locale: le sue credenziali sono descritte in `backend/README.md`, e vanno cambiate prima di qualsiasi altro uso.

### 2. Frontend (React)

Con il backend in esecuzione:

```bash
cd frontend
npm install
cp .env.example .env
npm run dev          # il sito si apre su http://localhost:5173
```

Il file `.env.example` del frontend contiene gli indirizzi delle API (`VITE_API_URL`, `VITE_STORAGE_URL`, `VITE_BACKOFFICE_URL`), che di default puntano a `http://localhost:8000`.

## File `.env`

I file `.env` contengono configurazioni locali e non vanno mai committati: il `.gitignore` li esclude già. Nel repository sono presenti solo gli esempi `backend/.env.example` e `frontend/.env.example`.

## Autore

Andrea Loda, progetto didattico per il corso Boolean.
