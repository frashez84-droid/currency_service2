# Install

- Заходим на `dev-db` сервер в контейнер `mysql`

```bash
docker compose exec app bash
```

- Заходим в СУБД

```bash
mysql -p$MYSQL_ROOT_PASSWORD
```

- Создаем базу данных

```sql
create database <ENVIRONMENT_NAME>_<MICROSERVICE_NAME>_<APP_NAME>;
```

- Создаем пользователя базы данных

```sql
create user '<ENVIRONMENT_NAME>_<MICROSERVICE_NAME>_<APP_NAME>'@'%' identified by '<PASSWORD>';
```

- Назначаем пользователю права на базу

```sql
grant all privileges on <ENVIRONMENT_NAME>_<MICROSERVICE_NAME>_<APP_NAME>.* to '<ENVIRONMENT_NAME>_<MICROSERVICE_NAME>_<APP_NAME>'@'%';
```

- Заходим в [Rabbitmq](https://rabbitmq.dev.tastyteam.cc/)
- Создаем пользователя `<NAMESPACE>-<MICROSERVICE_NAME>`
- Создаем виртуальный хост `<NAMESPACE>`
- Даем пользователю все права на виртуальный хост
- Заходим в репу проекта
- Встаем на последний тег
- Устанавливаем

```bash
helm --namespace <NAMESPACE> install <MICROSERVICE_NAME> helm/ --set config.dbHost=<DB_HOST>,config.dbPort=<DB_PORT>,config.dbDatabase=<DB_DATABASE>,config.dbUsername=<DB_USERNAME>,config.appDebug=true,config.logLevel=debug
```

- Создаем `APP_KEY`

```bash
kubectl exec -it <MICROSERVICE_POD> -- php artisan key:generate —show
```

- Кодируем ключ в base64

```bash
echo -n "<APP_KEY>" | base64
```

- Редактируем секрет, вставляем кодированные ключи в значения соответствующих переменных

```bash
kubectl edit secret <MICROSERVICE_NAME>
```

- Перезагружаем

```bash
kubectl rollout restart deployment <MICROSERVICE_NAME>
```