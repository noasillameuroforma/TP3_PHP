# TP3 — Agence de voyages (Destinations fonctionnel, reste en TODO)

## Démarrage
1) Créez la base :
```sql
CREATE DATABASE tp_travel_agency CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
2) Ouvrez `config.php` et mettez vos accès MySQL.
3) Lancez un serveur local :
```bash
php -S localhost:8000 -t public
```
4) Allez sur `http://localhost:8000/migrate.php` → crée la table `destinations`.
5) Testez les endpoints Destinations.

## Endpoints Destinations
- `GET /api/destinations?search=&country=&city=&sort=name&dir=ASC&page=1&per_page=20`
- `GET /api/destinations/show.php?id=ID`
- `POST /api/destinations/create.php`  body JSON:
  ```json
  { "name": "Bali", "country": "Indonesia", "city": "Ubud", "description": "Jungle & temples" }
  ```
- `PUT  /api/destinations/update.php?id=ID` body JSON (champs partiels possibles):
  ```json
  { "city": "Denpasar" }
  ```
- `DELETE /api/destinations/delete.php?id=ID`

## À faire (étudiants)
Implémenter `packages`, `customers`, `bookings`, `payments`, `reviews` en copiant la structure de `destinations`.
