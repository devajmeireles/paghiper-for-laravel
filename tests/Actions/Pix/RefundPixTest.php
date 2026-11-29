<?php

use DevAjMeireles\PagHiper\Actions\Pix\RefundPix;
use DevAjMeireles\PagHiper\Enums\Cast;
use DevAjMeireles\PagHiper\Exceptions\PagHiperRejectException;
use DevAjMeireles\PagHiper\PagHiper;
use Illuminate\Http\Client\{Request, Response};
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

it('should be able to refund pix casting to array', function () {
    $transaction = 'BPV661O7AVLORCN5';

    $result = [
        "result"           => "success",
        "response_message" => "O Pix $transaction foi estornado com Sucesso",
        "http_code"        => "201",
    ];

    fakePixResponse(RefundPix::END_POINT, 'refund_request', $result);

    $refund = (new PagHiper())->pix()->refund($transaction);

    expect($refund)
        ->toBeArray()
        ->and($refund)
        ->toBe($result);
});

it('should be able to refund pix casting to json', function () {
    $transaction = 'BPV661O7AVLORCN5';

    $result = [
        "result"           => "success",
        "response_message" => "O Pix $transaction foi estornado com Sucesso",
        "http_code"        => "201",
    ];

    fakePixResponse(RefundPix::END_POINT, 'refund_request', $result);

    $refund = (new PagHiper())->pix(Cast::Json)->refund($transaction);

    expect($refund)
        ->toBeJson()
        ->and($refund)
        ->toBe(collect($result)->toJson());
});

it('should be able to refund pix casting to collection', function (Cast $cast) {
    $transaction = 'BPV661O7AVLORCN5';

    $result = [
        "result"           => "success",
        "response_message" => "O Pix $transaction foi estornado com Sucesso",
        "http_code"        => "201",
    ];

    fakePixResponse(RefundPix::END_POINT, 'refund_request', $result);

    $refund = (new PagHiper())->pix($cast)->refund($transaction);

    expect($refund)
        ->toBeInstanceOf(Collection::class)
        ->and($refund->get('response_message'))
        ->toBe("O Pix $transaction foi estornado com Sucesso");
})->with([
    Cast::Collect,
    Cast::Collection,
]);

it('should be able to refund pix casting to original response', function () {
    $transaction = 'BPV661O7AVLORCN5';

    $result = [
        "result"           => "success",
        "response_message" => "O Pix $transaction foi estornado com Sucesso",
        "http_code"        => "201",
    ];

    fakePixResponse(RefundPix::END_POINT, 'refund_request', $result);

    $refund = (new PagHiper())->pix(Cast::Response)->refund($transaction);

    expect($refund)
        ->toBeInstanceOf(Response::class)
        ->and($refund->json('refund_request.response_message'))
        ->toBe("O Pix $transaction foi estornado com Sucesso");
});

it('should send the refunded status to the refund endpoint', function () {
    $transaction = 'BPV661O7AVLORCN5';

    fakePixResponse(RefundPix::END_POINT, 'refund_request', [
        "result"           => "success",
        "response_message" => "O Pix $transaction foi estornado com Sucesso",
        "http_code"        => "201",
    ]);

    (new PagHiper())->pix()->refund($transaction);

    Http::assertSent(fn (Request $request) => $request->url() === 'https://pix.paghiper.com/invoice/refund/'
        && $request['status'] === 'refunded'
        && $request['transaction_id'] === $transaction);
});

it('should be able to throw exception due response reject', function (string $message) {
    $this->expectException(PagHiperRejectException::class);
    $this->expectExceptionMessage($message);

    $result = [
        'result'           => 'reject',
        'response_message' => $message,
    ];

    fakePixResponse(RefundPix::END_POINT, 'refund_request', $result);

    (new PagHiper())->pix()->refund('BPV661O7AVLORCN5');
})->with([
    'invalid credentials'   => 'token ou apiKey inválidos',
    'refund window expired' => 'Não foi possível estornar o pedido. Fora do prazo de reembolso',
    'already refunded'      => 'status atual do pedido é refunded',
]);
