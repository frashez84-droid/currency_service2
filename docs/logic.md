```mermaid
graph
    subgraph Routers
        CurrencyControllerGetCurrencies(GET /currencies)
        PairControllerGetRate(GET /rate)
    end

    subgraph Commands
        ActivateCurrencyCommand(app:activate-currency)
        CreateCurrencyCommand(app:create-currency)
        DeactivateCurrencyCommand(app:deactivate-currency)
        DeleteCurrencyCommand(app:delete-currency)
        RestoreCurrencyCommand(app:restore-currency)
        UpdatePairsRateProcessCommand(app:update-pairs-rate-process)
        SetStaticRateCommand(app:set-rate)
    end

    subgraph Jobs
        UpdatePairRateJob
    end

    CurrencyControllerGetCurrencies --> GetCurrenciesAction
    PairControllerGetRate --> GetSavedRateAction

    ActivateCurrencyCommand --> ActivateCurrencyAction
    CreateCurrencyCommand --> CreateCurrencyAction
    DeactivateCurrencyCommand --> DeactivateCurrencyAction
    DeleteCurrencyCommand --> DeleteCurrencyAction
    RestoreCurrencyCommand --> RestoreCurrencyAction
    UpdatePairsRateProcessCommand --> UpdateActivePairsRateAction
    SetStaticRateCommand -. Установить статический курс пары в БД .-> SetStaticRateAction

    ActivateCurrencyAction --> CurrencyActivatedEvent
    CreateCurrencyAction --> CurrencyCreatedEvent
    DeactivateCurrencyAction --> CurrencyDeactivatedEvent
    DeleteCurrencyAction --> CurrencyDeletedEvent
    GetCurrenciesAction
    GetSavedRateAction
    RestoreCurrencyAction --> CurrencyRestoredEvent
    UpdateActivePairsRateAction -- Запрашиваем обновление всех курсов --> UpdatePairRateJob

    UpdatePairRateJob --> PairUpdatedEvent

    CurrencyActivatedEvent -. Обновить курсы с этой валютой .-> UpdateCurrencyActivePairsRateListener
    CurrencyCreatedEvent -. Создать пары с остальными валютами .-> CreateCurrencyPairsListener
    CurrencyDeactivatedEvent -. Удалить курс .-> ClearCurrencyPairsRateListener
    CurrencyDeletedEvent -. Удалить пары .-> DeleteCurrencyPairsListener
    CurrencyRestoredEvent -. Создать пары с новыми валютами .-> CreateCurrencyPairsListener
    PairCreatedEvent -. Обновить курс .-> UpdatePairRateListener
    PairDeletedEvent
    PairUpdatedEvent

    ClearCurrencyPairsRateListener --> PairUpdatedEvent
    CreateCurrencyPairsListener -- Создаем новые пары --> PairCreatedEvent
    CreateCurrencyPairsListener -- Восстанавливаем удаленные пары --> PairRestoredEvent
    DeleteCurrencyPairsListener --> PairDeletedEvent
    UpdateCurrencyActivePairsRateListener -- Запрашиваем обновление курса пары --> UpdatePairRateJob
    UpdatePairRateListener -- Запрашиваем обновление курса пары --> UpdatePairRateJob
```
