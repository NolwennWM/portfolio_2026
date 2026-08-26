# Portfolio 2026

Portfolio personnel de Nolwenn Weber-Marquiset, reconstruit avec Symfony.

## Stack

- Symfony 8
- PHP 8.5
- PostgreSQL
- Docker Compose
- FrankenPHP et Caddy
- Doctrine ORM
- AssetMapper

## Demarrage local

1. Creez les fichiers d'environnement locaux adaptes a votre machine.
2. Demarrez les conteneurs :

   ```bash
   docker compose up --build --wait
   ```

3. Ouvrez `https://localhost` et acceptez le certificat de developpement si necessaire.

## Commandes utiles

Toutes les commandes Symfony s'executent dans le conteneur PHP :

```bash
docker compose exec php php bin/console cache:clear
docker compose exec php php bin/console doctrine:migrations:migrate
docker compose exec php php bin/console app:create-admin
```

## Securite

Ne versionnez jamais les fichiers `.env.local` ou `.env.<environment>.local`, ni des secrets de production.
Definissez les variables sensibles de production directement dans l'environnement de deploiement.

## Credits

La configuration Docker est basee sur
[Symfony Docker](https://github.com/dunglas/symfony-docker), cree par
[Kevin Dunglas](https://dunglas.dev), sous licence MIT.

## Licence

Ce projet est distribue sous licence [MIT](LICENSE).
