# Montagnardes 2030 — développement du thème WordPress

Environnement de développement local basé sur Docker Compose pour travailler sur le
thème WordPress **Montagnardes 2030**.

## Stack

| Service      | Image                    | URL locale                |
| ------------ | ------------------------ | ------------------------- |
| WordPress    | `wordpress:php8.2-apache` | http://localhost:8080     |
| Base de données | `mariadb:11.4`         | (interne, port 3306)      |
| WP-CLI       | `wordpress:cli-php8.2`   | — (conteneur à la demande) |
| phpMyAdmin   | `phpmyadmin:latest`      | http://localhost:8081     |

## Prérequis

- [Docker](https://docs.docker.com/get-docker/) et Docker Compose v2 (`docker-compose version`).

## Démarrage rapide

```bash
# 1. Configurer l'environnement (déjà fait : copier si absent)
cp -n .env.example .env

# 2. Lancer la stack (premier lancement : télécharge les images + installe WordPress)
docker-compose up -d

# 3. Vérifier le statut
docker-compose ps
```

Le site est ensuite accessible sur **http://localhost:8080** (suivre l'installation
WordPress classique à la première visite : langue, titre du site, compte admin).

> Au premier démarrage, WordPress copie son code (`wp-admin`, `wp-includes`) dans un
> volume nommé persistant. `wp-content` est monté depuis le dossier local pour éditer
> le thème directement avec ton éditeur.

## Commandes utiles

```bash
docker-compose up -d              # démarrer en arrière-plan
docker-compose down               # arrêter (les données BDD et le core restent)
docker-compose down -v            # arrêter ET supprimer les volumes (réinitialisation complète)
docker-compose logs -f wordpress  # suivre les logs WordPress
docker-compose ps                 # statut des conteneurs
```

### WP-CLI

```bash
docker-compose run --rm cli wp core version
docker-compose run --rm cli wp plugin list
docker-compose run --rm cli wp theme activate montagnardes2030
docker-compose run --rm cli wp search-replace 'https://ancien-site.tld' 'http://localhost:8080'
```

> Prend en charge la même base que WordPress ; opérable seulement après un premier
> `docker-compose up -d` (pour que le core soit installé).

## Structure du thème

```
wp-content/themes/montagnardes2030/
├── style.css      # en-tête du thème (dont licence) + design tokens CSS
├── functions.php  # configuration et enqueue des assets
├── header.php / footer.php / index.php
├── theme.json     # réglages globaux (palette, typographies)
├── parts/         # gabarits de blocs (header, footer)
├── templates/     # gabarits de pages
├── assets/        # polices locales (OFL), images, JS
├── LICENSE        # texte intégral de la GNU GPL v2
└── readme.txt     # métadonnées, changelog et licences des ressources tierces
```

## Licence

Le thème **montagnardes2030** est distribué sous licence
[GPL-2.0-or-later](https://www.gnu.org/licenses/gpl-2.0.html) — le texte
intégral est dans `wp-content/themes/montagnardes2030/LICENSE`. Les polices
embarquées (Delicious Handrawn, Barlow) sont sous licence SIL Open Font
License 1.1 (fichiers `OFL.txt` inclus dans chaque dossier de police).
Thème parent : Twenty Twenty-Four (GPL-2.0-or-later).

## Importer le site existant (fichier `.wpress`)

Une sauvegarde All-in-One WP Migration est présente à la racine
(`montagnardes2030-org-*.wpress`). Pour restaurer le site complet en local :

1. Installer le plugin **All-in-One WP Migration** :
   ```bash
   docker-compose run --rm cli wp plugin install all-in-one-wp-migration --activate
   ```
   ou via l'admin (Extensions → Ajouter).
2. Se connecter à l'admin → **All-in-One WP Migration → Import**, et déposer le fichier
   `.wpress` (176 Mo, sous la limite gratuite de 300 Mo).
3. Confirmer l'écrasement, puis **Sauvegarder les permaliens** (Réglages → Permaliens)
   après l'import.
4. Mettre à jour l'URL du site vers `http://localhost:8080` :
   ```bash
   docker-compose run --rm cli wp search-replace 'https://VOTRE-DOMAINE' 'http://localhost:8080'
   ```

Le thème restauré apparaîtra dans `wp-content/themes/` ; active-le ensuite via
l'admin ou `wp theme activate <nom-du-theme>`.

## Dépannage : pages en 404 (permalinks / `.htaccess`)

Si l'admin fonctionne mais que les permaliens « jolis » renvoient une 404, c'est un
`.htaccess` vide (artefact d'installation ou d'import `.wpress`). Le mu-plugin
`wp-content/mu-plugins/00-rewrite-docker.php` force la détection `mod_rewrite`, car le
test loopback de WordPress échoue derrière le mapping de port (8080 → 80).

Pour régénérer les règles :

```bash
# Reconstruit les règles en base + réécrit le .htaccess
docker-compose run --rm cli wp rewrite flush
docker-compose run --rm cli wp eval 'require_once ABSPATH . "wp-admin/includes/misc.php"; save_mod_rewrite_rules();'
```

> `save_mod_rewrite_rules()` écrit réellement le `.htaccess` (il exige
> `got_mod_rewrite()`, que le mu-plugin force à `true`). Ensuite revérifier une URL,
> par exemple `curl -I http://localhost:8080/a-propos/`.

## Notes sur les permissions (Linux)

- `wp-content/themes/` appartient à l'utilisateur local : éditable librement depuis
  l'éditeur.
- `wp-content/plugins/`, `uploads/`, `upgrade/` appartiennent à `www-data` (UID 33) :
  c'est ce qui permet à WordPress d'installer des plugins et d'écrire les médias sans
  mot de passe FTP (`FS_METHOD = direct`).
- Après l'import du `.wpress`, les fichiers du thème restauré appartiennent à
  `www-data`. Pour les éditer, réattribue-les à ton utilisateur :
  ```bash
  sudo chown -R "$(id -u):$(id -g)" wp-content/themes/<nom-du-theme>
  ```

## Skills d'assistance (Cline / Claude Code)

Le projet embarque des règles `/skills` dans `.clinerules/` (Cline) et `.claude/skills/`
(Claude Code) : `wp-security`, `wp-aesthetics`, `wp-ecodesign`, `tested-maintainable`,
`token-efficient`, `local-read-optimizer`.
