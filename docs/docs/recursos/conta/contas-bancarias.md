# Contas Bancárias

Para listar as contas bancárias cadastradas na sua conta PagHiper utilize o método `banks`:

```php
use DevAjMeireles\PagHiper\Facades\PagHiper;

$banks = PagHiper::account()->banks();
```

Cada conta da lista em `bank_account_list` contém `bank_code`, `bank_name`, `account_type` e `bank_account_id`. 
O `bank_account_id` é o identificador usado para [solicitar saques](saque.md).

<div class="alert alert-warning">
    A PagHiper só exibe nesta lista as contas bancárias que já receberam ao menos um saque manual pelo painel da PagHiper.
</div>

## Casts

Você também pode usar os [casts](../utilidades/casts.md) disponíveis para transformar a resposta, exceto os casts 
de retorno automático.
