[TOC]

# Database

## currencies

- `string` `code` primary
- `string` `type`
- `bool` `active` default true
- `timestamp` `created_at` default CURRENT_TIMESTAMP
- `timestamp|null` `updated_at`  useCurrentOnUpdate
- `timestamp|null` `deleted_at`

## pairs

- `string` `currency_from_code` ON DELETE CASCADE
    - → [currencies](#currencies).code
- `string` `currency_to_code` ON DELETE CASCADE
    - → [currencies](#currencies).code
- primary `currency_from_code` + `currency_to_code`
- `string|null` `rate`
- `timestamp` `created_at` default CURRENT_TIMESTAMP
- `timestamp|null` `updated_at` useCurrentOnUpdate
- `timestamp|null` `deleted_at`

## static_pairs

- `string` `currency_from_code` ON DELETE CASCADE
    - → [currencies](#currencies).code
- `string` `currency_to_code` ON DELETE CASCADE
    - → [currencies](#currencies).code
- primary `currency_from_code` + `currency_to_code`
- `string|null` `rate`
- `timestamp` `created_at` default CURRENT_TIMESTAMP
- `timestamp|null` `updated_at` useCurrentOnUpdate
- `timestamp|null` `deleted_at`

# Enums

## CurrencyTypeEnum

- `Fiat`: `fiat`
- `Crypto`: `crypto`
- `Virtual`: `virtual`

# Entities

## CurrencyEntity

- `string` `code`
- [CurrencyTypeEnum](#currencytypeenum) `type`
- `bool` `active`
- `DateTime|null` `deletedAt`

## PairEntity

- `string` `currencyFromCode`
- `string` `currencyToCode`
- `string|null` `rate`
- `DateTime|null` `updatedAt`
- `DateTime|null` `deletedAt`

# Repositories

## CurrencyRepository

- Данные в БД [currencies](#currencies)
- Отдает [CurrencyEntity](#currencyentity)
- Методы
    - GetCurrencies() — получить все валюты
    - GetCurrency(string code, withDeleted=false) - получить валюту
    - CreateCurrency(string code, [CurrencyTypeEnum](#currencytypeenum) type) - создать новую валюту
    - DeleteCurrency(string code) - удалить валюту
    - RestoreCurrency(string code) - восстановить удаленную валюту
    - UpdateCurrencyActivity(string code, bool active) - изменить активность валюты

## PairRepository

- Данные в БД [pairs](#pairs)
- Отдает [PairEntity](#pairentity)
- Методы
    - GetPairs(onlyActive=false) - получить все пары
    - GetPair(string fromCode, string toCode, withDeleted=false) - получить пару
    - GetPairsByCurrency(string code, onlyActive=false, withDeleted=false) - получить пары, связанные с валютой
    - CreatePair(string fromCode, string toCode) - создать новую пару
    - DeletePair(string fromCode, string toCode) - удалить пару
    - RestorePair(string fromCode, string toCode) - восстановить удаленную пару
    - UpdatePairRate(string fromCode, string toCode, string rate, withDeleted=false) - обновить курс пары

## StaticPairRepository

- Данные в БД [static_pairs](#static_pairs)
- Отдает [PairEntity](#pairentity)
- Методы
    - SetPairRate(string $currencyFromCode, string $currencyToCode, string $rate) - установить курс пары
    - GetPair(string $currencyFromCode, string $currencyToCode, withDeleted=false) - получить пару

# Actions

## GetCurrenciesAction

Получение списка валют системы

- `GetCurrenciesAction(): CurrencyData[]`
- HTTP controller
- Алгоритм
    1. [CurrencyRepository](#currencyrepository).GetCurrencies
    2. Отдаем `CurrencyData[]`
        - `string` `code`
        - `string` `type`
        - `bool` `active`

## CreateCurrencyAction

Создание новой валюты и соответствующих ей пар

- `CreateCurrencyAction(string Code, TypeEnum Type): string code`
- console command `app:create-urrency {code} {type}`
- Алгоритм
    1. [CurrencyRepository](#currencyrepository).CreateCurrency
    2. CurrencyCreatedEvent

## DeleteCurrencyAction

Удаление валюты

- `DeleteCurrencyAction(string Code): void`
- console command `app:delete-currency {code}`
- Алгоритм
    1. [CurrencyRepository](#currencyrepository).GetCurrency
    2. Если валюта активна, то исключение о том, что удалять можно только деактивированные
    3. [CurrencyRepository](#currencyrepository).DeleteCurrency
    4. CurrencyDeletedEvent

## RestoreCurrencyAction

Восстановление удаленной валюты

- `RestoreCurrencyAction(string Code): void`
- console command `app:restore-currency {code}`
- Алгоритм
    1. [CurrencyRepository](#currencyrepository).GetCurrency
        1. `withDeleted=true`
    2. Исключения, если не найдена или не удалена
    3. [CurrencyRepository](#currencyrepository).RestoreCurrency
    4. CurrencyRestoredEvent

## ActivateCurrencyAction

Активация валюты

- `ActivateCurrencyAction(string Code): void`
- console command `app:activate-currency {code}`
- Алгоритм
    1. [CurrencyRepository](#currencyrepository).GetCurrency
    2. Исключения, если не найдена или уже активирована
    3. [CurrencyRepository](#currencyrepository).UpdateCurrencyActivity
    4. CurrencyActivatedEvent

## DeactivateCurrencyAction

Деактивация валюты

- `DeactivateCurrencyAction(string Code): void`
- console command `app:deactivate-currency {code}`
- Алгоритм
    1. [CurrencyRepository](#currencyrepository).GetCurrency
    2. Исключения, если не найдена или уже деактивирована
    3. [CurrencyRepository](#currencyrepository).UpdateCurrencyActivity
    4. CurrencyDeactivatedEvent

## GetSavedRateAction

Получение курса активных валют A→B на основе сохраненных данных

- `GetSavedRateAction(string CurrencyFromCode, string CurrencyToCode): string rate`
- HTTP controller
- Алгоритм
    1. Для обоих валют [CurrencyRepository](#currencyrepository).GetCurrency
        1. Проверяем не идентичны ли они
        2. Проверяем их активность
    2. [PairRepository](#pairrepository).GetPair
        1. Если не найдена, пробуем получить обратную
        2. Исключения, если пара не найдена или `rate` = `null`
    3. Отдаем курс
        - Если пара была обратная, то и курс инвертируем

## UpdateActivePairsRateAction

Обновление курсов всех активных валютных пар

- `UpdateActivePairsRateAction(): void`
- console command `app:update-pairs-rate-process`
    - Для отдельного контейнера
    - Повторяет вызов экшена с частотой, заданной в конфиге
- Алгоритм
    1. [PairRepository](#pairrepository).GetPairs
        1. `onlyActive=true`
    2. Для каждой пары
        1. [UpdatePairRateJob](#updatepairratejob)

## SetStaticRateAction

Запись в БД статического курса валютной пары

- `SetStaticRateAction(string $currencyFromCode, string $currencyToCode, string $rate): void`
- console command `app:set-rate`
- Алгоритм
    1. [StaticPairRepository](#StaticPairRepository).SetPairRate

# Event Listeners

## UpdateCurrencyActivePairsRateListener

Обновить курсы всех активных пар, связанных с конкретной валютой

- `UpdateCurrencyActivePairsRateListener(string CurrencyCode): void`
- Алгоритм
    1. [PairRepository](#pairrepository).GetPairsByCurrency
        1. `onlyActive=true`
    2. Для каждой пары
        1. [UpdatePairRateJob](#updatepairratejob)

## CreateCurrencyPairsListener

Создание валютных пар для валюты

- `CreateCurrencyPairsListener(string CurrencyCode): void`
- Алгоритм
    1. [CurrencyRepository](#currencyrepository).GetCurrencies
    2. Находим в списке исходную валюту
    3. Проходим по всему списку (кроме исходной валюты), для каждой:
        1. Формируем новые пары исходная+очередная
            - Только прямые, без обратных
        2. Для каждой получившейся пары
            1. Пробуем получить её через [PairRepository](#pairrepository).GetPair
                1. `withDeleted=true`
            2. Если не удалось, то пробуем получить обратную
            3. Если пара найдена и не удалена
                1. пропускаем
            4. Если пара найдена, но удалена
                1. [PairRepository](#pairrepository).RestorePair
                2. PairRestoredEvent
            5. Если пара не найдена
                1. [PairRepository](#pairrepository).CreatePair
                2. PairCreatedEvent

## DeleteCurrencyPairsListener

Удалить пары, связанные с валютой

- `DeleteCurrencyPairsListener(string Code): void`
- Алгоритм
    1. [PairRepository](#pairrepository).GetPairsByCurrency
    2. Для каждой пары
        1. [PairRepository](#pairrepository).DeletePair
        2. PairDeletedEvent

## ClearCurrencyPairsRateListener

Стереть курсы пар, связанных с валютой

- `ClearCurrencyPairsRateListener(string Code): void`
- Алгоритм
    1. [PairRepository](#pairrepository).GetPairsByCurrency
        1. `withDeleted=true`
    2. По каждой паре
        1. Установить `rate=null` через [PairRepository](#pairrepository).UpdatePairRate
            1. `withDeleted=true`
        2. PairUpdatedEvent

# Queue Jobs

## UpdatePairRateJob

Обновление курса валютной пары

- `UpdatePairRateJob(string fromCode, string toCode): void`
- Алгоритм
    1. [PairRepository](#pairrepository).GetPair
    2. Для обоих валют [CurrencyRepository](#currencyrepository).GetCurrency
    3. Исключение, если среди них есть не активные
    4. Получаем актуальный курс через [ActualRateService](#actualrateservice).getActualRate
    5. Сохраняем курс через [PairRepository](#pairrepository).UpdatePairRate

# Events and listeners

См. [logic.md](logic.md)

# Services

## ActualRateService

Загружает актуальные курсы валют из внешних источников и внутренних алгоритмов

- Подключается через DI singleton
- Свойства
    - `AbstractRateProvider[] $providers`
- Методы
    - `__construct(): void`
        - Загружает список провайдеров из конфига
        - Создает их инстансы
        - Сохраняет в `$providers`
    - `getActualRate(CurrencyEntity $currencyFrom, CurrencyEntity $currencyTo): ActualRateData`
        - Получает актуальный курс и возвращает информацию о нём
        - Алгоритм
            1. Проходим по каждому провайдеру из `$providers` (при отлавливании исключения логируем и переходим к следующему)
                1. Если провайдер не работает с этими типами валют, то пропускаем его
                    1. Для обеих валют берем их типы и проверяем, чтобы провайдер имел оба соответствующих интерфейса ([Интерфейсы поддержки провайдером типов валют](#интерфейсы-поддержки-провайдером-типов-валют)
                2. Запрашиваем у провайдера курс через [RateProvider](#rate-providers).getActualRate
                3. Останавливаем перебор, возвращаем полученный курс
            2. Если курс не получен, выбрасываем исключение
            3. Формируем и возвращаем `ActualRateData`
        - `ActualRateData`
            - `string $rate`

# Interfaces

## ActualRateProviderContract

Контракт для провайдеров актуальных курсов

- `getActualRate(string CurrencyFromCode, CurrencyToCode): string`

## Интерфейсы поддержки провайдером типов валют

- `RateProviderSupportFiatTypeInterface`
- `RateProviderSupportCryptoTypeInterface`
- `RateProviderSupportVirtualTypeInterface`

# Rate Providers

Позволяют получить актуальные курсы валют

- Extends `AbstractRateProvider`
- Implements
    - [ActualRateProviderContract](#actualrateprovidercontract)
    - Один или несколько [интерфейсов поддержки типов валют](#интерфейсы-поддержки-провайдером-типов-валют)
- Работающие с внешними источниками
    - Для начала берем те, что уже используются, основываясь на драйверах из [legacy CurrencyConverter](https://gitlab.com/tastydropru/tdrunew/-/tree/master/app/controllers/Services/Common/CurrencyConverter)
- Работающие на основе внутренних алгоритмов
    - Специальный для курсов виртуальных валют на основе конфига
    - Позже тут может быть к примеру провайдер, который подсчитывает кросс-курс на основе уже известных курсов (например, для виртуальных валют)
