# Saque

Para solicitar um saque utilize o método `withdraw`, informando o `bank_account_id` da conta bancária de destino, 
obtido através da [listagem de contas bancárias](contas-bancarias.md):

```php
use DevAjMeireles\PagHiper\Facades\PagHiper;

$withdraw = PagHiper::account()->withdraw(4547699);
```

A resposta contém o valor sacado em `cash_out_value_cents` e a tarifa do saque em `cash_out_fee_cents`, ambos em 
centavos. O valor é depositado em até 2 dias úteis.

<div class="alert alert-warning">
    O saque é sempre do saldo total disponível na sua conta PagHiper, não existe saque de um valor específico. Além 
    disso, o saque via API só está disponível para contas que já tiveram ao menos um saque liquidado manualmente pelo 
    painel da PagHiper.
</div>

Quando a PagHiper recusa o saque, uma excessão `PagHiperRejectException` é lançada com a mensagem retornada pela 
PagHiper.

## Casts

Você também pode usar os [casts](../utilidades/casts.md) disponíveis para transformar a resposta, exceto os casts 
de retorno automático.
