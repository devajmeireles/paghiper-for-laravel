# Listando

Para listar os Boletos Bancários da sua conta PagHiper utilize o método `list`:

```php
use DevAjMeireles\PagHiper\Facades\PagHiper;

$billets = PagHiper::billet()->list();
```

Sem nenhum filtro, a PagHiper retorna os boletos dos últimos 90 dias. Para refinar a busca, envie um objeto `Filter`:

```php
use DevAjMeireles\PagHiper\DTO\Objects\Filter;
use DevAjMeireles\PagHiper\Facades\PagHiper;

$billets = PagHiper::billet()->list(
    Filter::make()
        ->set('status', 'paid')
        ->set('filter_date', 'paid_date')
        ->set('initial_date', now()->subMonth())
        ->set('final_date', now())
        ->set('limit', 100)
        ->set('page', 1)
);
```

Todos os filtros disponíveis estão descritos em [Filtros](../utilidades/filtros.md).

A resposta contém `current_page`, `total_page` e a lista de boletos em `transaction_list`.

## Casts

Você também pode usar os [casts](../utilidades/casts.md) disponíveis para transformar a resposta.
