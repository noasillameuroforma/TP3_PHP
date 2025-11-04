# TP3 — Énoncé guidé (Destinations terminé)

## Ce qui est déjà fait
- Connexion PDO (`src/Database.php`)
- Table `destinations` (via `/migrate.php`)
- Repository complet : `src/Repositories/DestinationRepository.php`
- API complète : `public/api/destinations/*` (CRUD + recherche + pagination + tri whitelist + filtres country/city)

## Ce que vous devez faire
- Reproduire la même architecture pour : packages, customers, bookings, payments, reviews
- Créer leurs tables (compléter `public/migrate.php`)
- Écrire leurs repositories et endpoints (copier le modèle des destinations)

## Aide pour la recherche & tri
- Query params : `search, sort, dir, page, per_page` (+ filtres spécifiques)
- Whitelist `sort` (ex: `['id','name','created_at']`) et `dir` (ASC|DESC)
- `LIMIT ? OFFSET ?` pour la pagination (avec paramètres préparés)
