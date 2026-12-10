# Notas Fiscais

Para listar as notas fiscais emitidas pela PagHiper, referentes às tarifas de intermediação cobradas da sua conta, 
utilize o método `invoices`:

```php
use DevAjMeireles\PagHiper\Facades\PagHiper;

$invoices = PagHiper::account()->invoices();
```

A PagHiper retorna as 6 últimas notas fiscais emitidas em `invoice_list`. Cada nota contém, entre outros, 
`invoice_cod`, `invoice_value_cents`, `invoice_date` e `invoice_url`.

## Casts

Você também pode usar os [casts](../utilidades/casts.md) disponíveis para transformar a resposta, exceto os casts 
de retorno automático.
