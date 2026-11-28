<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## exemple de prompt pour les tests

**agent: Claude Opus 5.5**

**critère visé :** à l'inscription, le compte reçoit le rôle ordinaire member, le rôle ne peut pas être choisi dans le formulaire, et un reCAPTCHA absent ou refusé ne crée aucun compte.

**exemple d'un des commits :** tests unitaires de JeuPolicy :proprietaire, autre compte et responsable

**Prompt utilisé :**
voici mon projet Laravel et la théorie du chapitre 10. Écris les tests unitaires fonctionnels de l'inscription dans `tests/Feature/InscriptionTest.php` en suivant la structure Préparer / Agir / Vérifier. siimule la reponse de Google reCAPTCHA avec `Http::fake()` pour ne jamais contacter internet. vérifie le cas qui réussit et les refus : captcha refusé, captcha absent, confirmations différentes, et une tentative d'envoyer `role=manager` dans le formulaire. Pour chaque refus, vérifie aussi qu'aucun compte n'a été créé.

**verifications effectuées :**
- j'ai relu chaque assertion avant de lancer les tests.
- j'ai exécuté `php artisan test tests/Feature/InscriptionTest.php` : 2 tests ont échoué.
La base enregistrait le role `joueur` au lieu de `member`. L'ancienne migration `create_users_table` définissait déjà la colonne `role` avec `joueur` par défaut, donc la migration du chapitre 9 ne faisait rien.
- j'ai corrigé la cause avec une nouvelle migration qui change la valeur par défaut et convertit les comptes existants
- j'ai relancé la suite complète ( les 49 tests) en local et dans GitHub Actions : tt est vert.


## Interface Vue (SPA)

Une partie de l'interface est construite avec Vue. Elle utilise l'API REST (`/api/jeux`) pour afficher la liste des jeux et le détail d'un jeu.

- **Adresse :** http://localhost:8080/app
- **Pages :** `/app` (liste des jeux) et `/app/jeux/{id}` (détail d'un jeu)
- **États gérés :** chargement, liste vide et erreur (par exemple, un jeu introuvable)
- Toutes les adresses `/app/...` renvoient la vue `spa.blade.php` : la page fonctionne aussi après un refresh

### Compiler l'interface

```bash
docker compose run --rm node npm install
docker compose run --rm node npm run build
```

Les fichiers compilés sont générés dans `public/build/` (non versionné).
Le code source se trouve dans `resources/js/vue/`.

### Intégration continue

Le workflow GitHub Actions (`.github/workflows/ci.yml`) compile l'interface Vue (`npm ci && npm run build`) en plus d'exécuter les suites de tests Laravel Unit et Feature.



