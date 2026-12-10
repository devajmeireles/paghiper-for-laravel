<?php

use DevAjMeireles\PagHiper\Actions\Account\CashOut;
use DevAjMeireles\PagHiper\Enums\Cast;
use DevAjMeireles\PagHiper\Exceptions\PagHiperRejectException;
use DevAjMeireles\PagHiper\PagHiper;
use Illuminate\Http\Client\{Request, Response};
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

function fakeCashOutResult(): array
{
    return [
        'result'               => 'success',
        'response_message'     => 'Saque efetuado com sucesso. O valor será depositado em até 2 dias úteis.',
        'cash_out_value_cents' => '130223',
        'cash_out_fee_cents'   => '200',
        'http_code'            => '201',
    ];
}

it('should be able to cash out casting to array', function () {
    fakeBilletResponse(CashOut::END_POINT, 'cash_out_request', $result = fakeCashOutResult());

    $withdraw = (new PagHiper())->account()->withdraw(4547699);

    expect($withdraw)
        ->toBeArray()
        ->and($withdraw)
        ->toBe($result);
});

it('should be able to cash out casting to json', function () {
    fakeBilletResponse(CashOut::END_POINT, 'cash_out_request', $result = fakeCashOutResult());

    $withdraw = (new PagHiper())->account(Cast::Json)->withdraw(4547699);

    expect($withdraw)
        ->toBeJson()
        ->and($withdraw)
        ->toBe(collect($result)->toJson());
});

it('should be able to cash out casting to collection', function (Cast $cast) {
    fakeBilletResponse(CashOut::END_POINT, 'cash_out_request', fakeCashOutResult());

    $withdraw = (new PagHiper())->account($cast)->withdraw(4547699);

    expect($withdraw)
        ->toBeInstanceOf(Collection::class)
        ->and($withdraw->get('cash_out_value_cents'))
        ->toBe('130223');
})->with([
    Cast::Collect,
    Cast::Collection,
]);

it('should be able to cash out casting to original response', function () {
    fakeBilletResponse(CashOut::END_POINT, 'cash_out_request', fakeCashOutResult());

    $withdraw = (new PagHiper())->account(Cast::Response)->withdraw(4547699);

    expect($withdraw)
        ->toBeInstanceOf(Response::class)
        ->and($withdraw->json('cash_out_request.cash_out_fee_cents'))
        ->toBe('200');
});

it('should send the bank account to the cash out endpoint', function (int|string $bank) {
    fakeBilletResponse(CashOut::END_POINT, 'cash_out_request', fakeCashOutResult());

    (new PagHiper())->account()->withdraw($bank);

    Http::assertSent(fn (Request $request) => $request->url() === 'https://api.paghiper.com/bank_accounts/cash_out/'
        && $request['bank_account_id'] === $bank);
})->with([
    'integer id' => 4547699,
    'string id'  => '4547699',
]);

it('should be able to throw exception due response reject', function () {
    $this->expectException(PagHiperRejectException::class);
    $this->expectExceptionMessage('token ou apiKey inválidos');

    fakeBilletResponse(CashOut::END_POINT, 'cash_out_request', [
        'result'           => 'reject',
        'response_message' => 'token ou apiKey inválidos',
        'http_code'        => '200',
    ]);

    (new PagHiper())->account()->withdraw(4547699);
});
