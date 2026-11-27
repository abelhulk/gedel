# GEDEL – Gestion de la délibération

Plate-forme d'aide à la délibération pour les écoles secondaires (PHP / MySQL).

## Installation (XAMPP)

1. Copier le dossier dans `htdocs/GEDEL`.
2. Importer la base : `mysql -uroot < sql/gdel.sql` (ou via phpMyAdmin).
3. Régler l'accès à la base dans **`db_config.php`** (un seul fichier), ou par les
   variables d'environnement `GEDEL_DB_HOST`, `GEDEL_DB_USER`, `GEDEL_DB_PASS`, `GEDEL_DB_NAME`.
4. Ouvrir http://localhost/GEDEL/

Comptes de démonstration (base d'exemple) : admin `admin/admin`, responsable `prefet/prefet`,
enseignant `jean/jean`.

## Modernisation (novembre 2026)

- **Compatible PHP 7/8** : `mysql_compat.php` remplace l'extension `mysql_*`
  (supprimée en PHP 7) par mysqli ; FPDF et PHPExcel corrigés pour PHP 8.
- **Connexion sécurisée** : requêtes préparées (fin de l'injection SQL au login),
  régénération de l'ID de session, mot de passe retiré de la session,
  cookie de session `HttpOnly`.
- **Contrôle d'accès** : `exigerConnexion()` (dans `code.php`) bloque réellement
  les pages réservées et vérifie le type de compte.
- **Fichiers sensibles protégés** : `sql/` et `db_config.php` ne sont plus servis par Apache.
- PDF : plus de plantage quand le logo d'une école est absent.

## Reste à faire (recommandé)

- Hacher les mots de passe (`password_hash` / `password_verify`) : les colonnes
  `pass`/`passe` font 20 caractères et stockent le mot de passe en clair.
- Passer les autres requêtes (formulaires, cotes…) en requêtes préparées PDO.
- Échapper les sorties (`htmlspecialchars`) contre le XSS, ajouter des jetons CSRF.
- Le type de compte « école » interroge des colonnes `loginAdmin`/`passAdmin`
  absentes de la table `ecoles`.
