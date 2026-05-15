# Commands

```
docker exec -it beatport-player-redis-1 redis-cli

docker exec -it beatport-player-mysql-1 mysql -psecret beatport_player

docker exec beatport-player-mysql-1 mysqldump -psecret beatport_player > dump.sql
docker exec -it beatport-player-mysql-1 bash

mysql -psecret beatport_player < dump.sql

docker exec -it beatport-player-api-importer-php-1 composer require
docker exec -it beatport-player-api-importer-php-1 composer update
docker exec -it beatport-player-api-importer-php-1 composer install

docker exec -it beatport-player-api-importer-php-1 php bin/console doctrine:schema:validate
docker exec -it beatport-player-api-importer-php-1 php bin/console doctrine:schema:update --force
docker exec -it beatport-player-api-importer-php-1 php bin/console doctrine:schema:drop --full-database --force

docker exec -it beatport-player-api-importer-php-1 php bin/console doctrine:migrations:migrate
docker exec -it beatport-player-api-importer-php-1 php bin/console doctrine:migrations:diff
docker exec -it beatport-player-api-importer-php-1 php bin/console doctrine:migrations:status

docker exec -it beatport-player-api-importer-php-1 php bin/console messenger:consume bus-2

docker exec -it beatport-player-api-importer-php-1 php bin/console tracks:import
```

