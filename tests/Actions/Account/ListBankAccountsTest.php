<?php

use DevAjMeireles\PagHiper\Actions\Account\ListBankAccounts;
use DevAjMeireles\PagHiper\Enums\Cast;
use DevAjMeireles\PagHiper\Exceptions\{PagHiperRejectException, UnsupportedCastTypeExcetion};
use DevAjMeireles\PagHiper\PagHiper;
use Illuminate\Http\Client\{Request, Response};
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

function fakeBankAccountListResult(): array
{
    return [
        'result'            => 'success',
        'response_message'  => 'lista encontrada',
        'bank_account_list' => [
            [
                'bank_code'       => '341',
                'bank_name'       => 'Itaú',
                'account_type'    => 'Corrente',
                'bank_account_id' => 2177227,
            ],
            [
                'bank_code'       => '104',
                'bank_name'       => 'Caixa Econômica',
                'account_type'    => 'Corrente',
                'bank_account_id' => 3427869,
            ],
        ],
        'http_code' => '201',
    ];
}

it('should be able to list bank accounts casting to array', function () {
    fakeBilletResponse(ListBankAccounts::END_POINT, 'bank_account_list_request', $result = fakeBankAccountListResult());

    $banks = (new PagHiper())->account()->banks();

    expect($banks)
        ->toBeArray()
        ->and($banks)
        ->toBe($result);
});

it('should be able to list bank accounts casting to json', function () {
    fakeBilletResponse(ListBankAccounts::END_POINT, 'bank_account_list_request', $result = fakeBankAccountListResult());

    $banks = (new PagHiper())->account(Cast::Json)->banks();

    expect($banks)
        ->toBeJson()
        ->and($banks)
        ->toBe(collect($result)->toJson());
});

it('should be able to list bank accounts casting to collection', function (Cast $cast) {
    fakeBilletResponse(ListBankAccounts::END_POINT, 'bank_account_list_request', fakeBankAccountListResult());

    $banks = (new PagHiper())->account($cast)->banks();

    expect($banks)
        ->toBeInstanceOf(Collection::class)
        ->and($banks->get('bank_account_list'))
        ->toHaveCount(2);
})->with([
    Cast::Collect,
    Cast::Collection,
]);

it('should be able to list bank accounts casting to original response', function () {
    fakeBilletResponse(ListBankAccounts::END_POINT, 'bank_account_list_request', fakeBankAccountListResult());

    $banks = (new PagHiper())->account(Cast::Response)->banks();

    expect($banks)
        ->toBeInstanceOf(Response::class)
        ->and($banks->json('bank_account_list_request.bank_account_list.0.bank_account_id'))
        ->toBe(2177227);
});

it('should send only the credentials to the bank accounts endpoint', function () {
    fakeBilletResponse(ListBankAccounts::END_POINT, 'bank_account_list_request', fakeBankAccountListResult());

    (new PagHiper())->account()->banks();

    Http::assertSent(fn (Request $request) => $request->url() === 'https://api.paghiper.com/bank_accounts/list/'
        && collect($request->data())->keys()->sort()->values()->all() === ['apiKey', 'token']);
});

it('should be able to throw exception due response reject', function () {
    $this->expectException(PagHiperRejectException::class);
    $this->expectExceptionMessage('token ou apiKey inválidos');

    fakeBilletResponse(ListBankAccounts::END_POINT, 'bank_account_list_request', [
        'result'           => 'reject',
        'response_message' => 'token ou apiKey inválidos',
        'http_code'        => '200',
    ]);

    (new PagHiper())->account()->banks();
});

it('should not be able to use notification casts on account', function (Cast $cast) {
    $this->expectException(UnsupportedCastTypeExcetion::class);

    (new PagHiper())->account($cast);
})->with([
    Cast::BilletNotification,
    Cast::PixNotification,
]);
