
# Atelier Symfony

## Informations

- Nom : [Ton nom complet]
- Groupe : [Ton groupe]
- Version PHP : [Ta version PHP]

## Installation

Cloner le projet :

```bash
git clone URL_DU_DEPOT
cd atelier-symfony
```

Installer les dépendances :

```bash
composer install
```

## Configuration

Configurer la connexion à la base de données dans `.env.local`.

Exemple :

```env
DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"
```

## Création de la base de données

Exécuter les migrations :

```bash
php bin/console doctrine:migrations:migrate -n
```

Charger les données de test :

```bash
php bin/console doctrine:fixtures:load -n
```

## Lancer le projet

```bash
php -S 0.0.0.0:8000 -t public
```

Ouvrir ensuite :

http://localhost:8000

## Comptes de connexion

### Compte bénévole
- Email : [Email du bénévole]
- Mot de passe : [Mot de passe du fixture]

### Compte technicien
- Email : [Email du technicien]
- Mot de passe : [Mot de passe du fixture]

## Captures d'écran

Les captures des pages sont disponibles dans :

`docs/captures/`

## État du projet

- Partie 1 : [Terminée / Non terminée]
- Partie 2 : [Terminée / Non terminée]
- Partie 3 : [Terminée / Non terminée]
- Partie 4 : [Terminée / Non terminée]
- Partie 5 : [Terminée / Non terminée]
- Partie 6 : [Terminée / Non terminée]
- Partie 7 : [Terminée / Non terminée]
- Partie 8 : [Terminée / Non terminée]
- Partie 9 : [Terminée / Non terminée]
- Partie 10 : [Terminée / Non terminée]
- Partie 11 : [Terminée / Non terminée]

## Problèmes connus

[Indiquer honnêtement les fonctionnalités qui ne fonctionnent pas encore.]
