# PDF de Múltiplos Boletos

Para reunir vários Boletos Bancários em um único PDF utilize o método `pdf`, informando os `transaction_id` dos 
boletos:

```php
use DevAjMeireles\PagHiper\Facades\PagHiper;

$pdf = PagHiper::billet()->pdf([
    'HF97T5SH2ZQNLF6Z',
    'BPV661O7AVLORCN5',
]);
```

Por padrão os boletos são gerados no formato A4. Para o formato carnê, com 3 boletos por página, informe o 
formato `boletoCarne`:

```php
use DevAjMeireles\PagHiper\Facades\PagHiper;

$pdf = PagHiper::billet()->pdf(['HF97T5SH2ZQNLF6Z', 'BPV661O7AVLORCN5'], 'boletoCarne');
```

A PagHiper aplica as seguintes regras:

- No máximo 40 boletos por requisição
- Somente boletos com o status `pending` são adicionados ao PDF

<div class="alert alert-warning">
    A documentação da PagHiper não descreve a resposta deste recurso. O pacote interpreta a resposta a partir de 
    <code>status_request</code>, da mesma forma que o SDK oficial da PagHiper. Recomendamos usar o cast 
    <code>Cast::Response</code> para inspecionar a resposta completa.
</div>

## Casts

Você também pode usar os [casts](../utilidades/casts.md) disponíveis para transformar a resposta.
