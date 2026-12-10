# Filtros

O objeto `Filter` é usado pelas listagens de [Boleto Bancário](../boleto/listando.md) e de [PIX](../pix/listando.md).
Todos os filtros são opcionais e somente os filtros definidos são enviados para a PagHiper.

```php
use DevAjMeireles\PagHiper\DTO\Objects\Filter;

$filter = Filter::make()
    ->set('status', 'paid')
    ->set('filter_date', 'create_date')
    ->set('initial_date', '2026-01-01')
    ->set('final_date', '2026-01-31');
```

| Filtro               | Descrição                                                                                     |
|----------------------|-----------------------------------------------------------------------------------------------|
| `status`             | `pending`, `canceled`, `paid`, `processing` ou `refunded`. No boleto também `reserved`        |
| `initial_date`       | Data inicial. Quando não enviada, a PagHiper considera os últimos 90 dias                     |
| `final_date`         | Data final. Quando não enviada, a PagHiper considera a data atual                             |
| `filter_date`        | Qual data é usada no período: `create_date`, `paid_date` ou `due_date`                        |
| `due_date`           | Lista apenas o que vence na data informada                                                    |
| `payer_cpf_cnpj`     | CPF ou CNPJ do pagador                                                                        |
| `order_id`           | Código de referência do pedido                                                                |
| `value_cents`        | Valor em centavos                                                                             |
| `value_cents_filter` | Operador usado com `value_cents`: `=`, `>=`, `<=`, `>` ou `<`                                 |
| `limit`              | Quantidade por página, de `1` a `100`                                                         |
| `page`               | Página desejada, de `1` a `999`                                                               |

As datas aceitam uma string no formato `Y-m-d` ou qualquer instância de `DateTimeInterface`, como o `Carbon`, que é 
convertida automaticamente para o formato esperado pela PagHiper.

<div class="alert alert-warning">
    A PagHiper exige o <code>filter_date</code> sempre que <code>initial_date</code> ou <code>final_date</code> forem 
    enviados. Sem ele, a listagem é recusada e uma excessão <code>PagHiperRejectException</code> é lançada.
</div>
