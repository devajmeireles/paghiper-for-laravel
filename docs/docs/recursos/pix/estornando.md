# Estornando

Para estornar um PIX pago utilize o método `refund`:

```php
use DevAjMeireles\PagHiper\Facades\PagHiper;

$pix = PagHiper::pix()->refund('HF97T5SH2ZQNLF6Z');
```

A PagHiper só realiza o estorno quando todas as regras abaixo são atendidas:

- O estorno é sempre do valor total do PIX, não existe estorno parcial
- O PIX precisa estar com o status `paid` ou `completed`
- O prazo máximo é de 60 dias após o pagamento
- A sua conta PagHiper precisa ter saldo suficiente para cobrir o estorno

Quando alguma regra não é atendida, a PagHiper recusa o estorno e uma excessão `PagHiperRejectException` é lançada 
com a mensagem retornada pela PagHiper, como por exemplo: `Não foi possível estornar o pedido. Fora do prazo de reembolso`.

<div class="alert alert-warning">
    A PagHiper responde a maior parte das recusas de estorno com HTTP 200. Por isso, não confie apenas no código HTTP 
    da resposta: a excessão é lançada sempre que a PagHiper retornar uma recusa.
</div>

## Casts

Você também pode usar os [casts](../utilidades/casts.md) disponíveis para transformar a resposta.
