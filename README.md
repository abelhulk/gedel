# GEDEL – Gestion de la délibération

Plate-forme d'aide à la délibération pour les écoles secondaires (PHP / MySQL).

## Installation (XAMPP)

1. Copier le dossier dans `htdocs/GEDEL`.
2. Importer la base : `mysql -uroot < sql/gdel.sql` (ou via phpMyAdmin).
3. Régler l'accès à la base dans **`db_config.php`** (un seul fichier), ou par les
   variables d'environnement `GEDEL_DB_HOST`, `GEDEL_DB_USER`, `GEDEL_DB_PASS`, `GEDEL_DB_NAME`.
4. Ouvrir http://localhost/GEDEL/

Comptes de la base d'exemple de 2016 : admin `admin/admin`, responsable `prefet/prefet`,
enseignant `jean/jean`.

## Données de test

`sql/donnees_test.sql` crée une école complète, **INSTITUT DEMO GEDEL** (année 2026-2027,
période en cours : P2) : 2 classes (1re CO, 3e Scientifique), 12 cours attribués,
24 élèves et leurs cotes du 1er semestre (P1, P2, EX1).

```bash
/opt/lampp/bin/mysql -uroot gdel < sql/donnees_test.sql
```

Le fichier peut être rechargé à tout moment : il supprime puis recrée uniquement l'école de démo.

| Rôle | Type de compte | Login | Mot de passe |
|---|---|---|---|
| Préfet | Responsable | `demo_prefet` | `demo1234` |
| Titulaire de la 1re CO | Titulaire | `demo_titulaire` | `demo1234` |
| Enseignant | Enseignant | `demo_prof1` / `demo_prof2` | `demo1234` |

## Modernisation (novembre 2026)

- **Compatible PHP 7/8** : `mysql_compat.php` remplace l'extension `mysql_*`
  (supprimée en PHP 7) par mysqli ; FPDF et PHPExcel corrigés pour PHP 8.
- **Connexion sécurisée** : requêtes préparées (fin de l'injection SQL au login),
  régénération de l'ID de session, mot de passe retiré de la session,
  cookie de session `HttpOnly`.
- **Contrôle d'accès** : `exigerConnexion()` (dans `code.php`) bloque réellement
  les pages réservées et vérifie le type de compte.
- **Fichiers sensibles protégés** : `sql/` et `db_config.php` ne sont plus servis par Apache.
- PDF : plus de plantage quand le logo d'une école est absent ; accents corrects
  (FPDF convertit l'UTF-8) ; `each()` remplacé.
- **Ajouts réparés** : élèves, classes, cours, enseignants, titulaires, responsables,
  écoles échouaient tous sous MariaDB en mode strict (`" "` inséré dans un id numérique).
- **Bulletin** : maxima par cours, totaux, pourcentages et année scolaire corrigés.
- **Exports et impressions protégés** (`garde_session.php`) : PDF, palmarès et CSV
  des cotes n'étaient pas réservés aux utilisateurs connectés.
- **Suppression d'élève** réparée, réservée au préfet et limitée à son école.

## Reste à faire (recommandé)

- Hacher les mots de passe (`password_hash` / `password_verify`) : les colonnes
  `pass`/`passe` font 20 caractères et stockent le mot de passe en clair.
- Passer les autres requêtes (formulaires, cotes…) en requêtes préparées PDO.
- Échapper les sorties (`htmlspecialchars`) contre le XSS, ajouter des jetons CSRF.
- Le type de compte « école » interroge des colonnes `loginAdmin`/`passAdmin`
  absentes de la table `ecoles`. Dans le formulaire de connexion, c'est la valeur
  par défaut (« Choix dans la liste ») ; l'option « Elève » n'est pas gérée.
- Liens morts (404) : `detail_ecole.php`, `detail_classe.php`, `validePalm.php`.
- Le bulletin parle de « trimestres » alors que l'année est découpée en semestres.
- Mise en page : panneaux qui se chevauchent sous ~1000 px de large.
- Environ 70 avertissements PHP (variables non définies) à nettoyer.
