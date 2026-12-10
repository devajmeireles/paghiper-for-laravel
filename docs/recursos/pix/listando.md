# Listando

Para listar os PIX da sua conta PagHiper utilize o método `list`:

```php
use DevAjMeireles\PagHiper\Facades\PagHiper;

$pix = PagHiper::pix()->list();
```

Sem nenhum filtro, a PagHiper retorna os PIX dos últimos 90 dias. Para refinar a busca, envie um objeto `Filter`:

```php
use DevAjMeireles\PagHiper\DTO\Objects\Filter;
use DevAjMeireles\PagHiper\Facades\PagHiper;

$pix = PagHiper::pix()->list(
    Filter::make()
        ->set('status', 'pending')
        ->set('payer_cpf_cnpj', '12345678901')
);
```

Todos os filtros disponíveis estão descritos em [Filtros](../utilidades/filtros.md).

A resposta contém `current_page`, `total_page` e a lista de PIX em `transaction_list`.

## Casts

Você também pode usar os [casts](../utilidades/casts.md) disponíveis para transformar a resposta.
