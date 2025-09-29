#!/bin/bash

case "$1" in
  start)
    docker-compose up -d
    ;;
  stop)
    docker-compose down
    ;;
  restart)
    docker-compose down && docker-compose up -d
    ;;
  build)
    docker-compose build --no-cache
    ;;
  ssh)
    docker exec -it creditdebit-php bash
    ;;
  init)
    docker-compose up -d
    docker exec -it creditdebit-php composer install
    docker exec -it creditdebit-php php bin/console doctrine:migrations:migrate --no-interaction
    ;;
  test)
    docker exec -it creditdebit-php php bin/phpunit
    ;;
  *)
    echo "Usage: $0 {start|stop|restart|build|ssh|init|test}"
    ;;
esac
