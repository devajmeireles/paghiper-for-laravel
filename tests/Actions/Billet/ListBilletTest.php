<?php

use DevAjMeireles\PagHiper\Actions\Billet\ListBillet;
use DevAjMeireles\PagHiper\DTO\Objects\Filter;
use DevAjMeireles\PagHiper\Enums\Cast;
use DevAjMeireles\PagHiper\Exceptions\PagHiperRejectException;
use DevAjMeireles\PagHiper\PagHiper;
use Illuminate\Http\Client\{Request, Response};
use Illuminate\Support\{Carbon, Collection};
use Illuminate\Support\Facades\Http;

function fakeBilletListResult(): array
{
    return [
        'result'           => 'success',
        'response_message' => 'lista encontrada',
        'current_page'     => 1,
        'total_page'       => 1,
        'transaction_list' => [
            [
                'transaction_id'   => '11J0AUC4A5VPETRD',
                'order_id'         => '9995',
                'status'           => 'canceled',
                'status_date'      => '2026-10-28 12:11:46',
                'due_date'         => '2026-10-28',
                'value_cents'      => 300,
                'discount_cents'   => 0,
                'value_fee_cents'  => 239,
                'payer_email'      => 'payer_email@paghiper.com',
                'payer_name'       => 'teste',
                'payer_cpf_cnpj'   => '12345678901',
                'payer_phone'      => null,
                'create_date'      => '2026-10-28 11:45:31',
                'paid_date'        => '',
                'value_cents_paid' => 0,
                'bank_slip'        => [
                    'digitable_line' => '0331234567899876543211234567899876543211234567890',
                    'url_slip'       => 'https://www.paghiper.com/checkout/boleto/XXXXXXXXXXXXXXX',
                    'url_slip_pdf'   => 'https://www.paghiper.com/checkout/boleto/XXXXXXXXXXXXXXX/pdf',
                ],
                'items' => [
                    [
                        'item_id'     => '1',
                        'description' => 'teste',
                        'quantity'    => 1,
                        'price_cents' => 300,
                    ],
                ],
            ],
        ],
        'http_code' => 201,
    ];
}

it('should be able to list billets casting to array', function () {
    fakeBilletResponse(ListBillet::END_POINT, 'transaction_list_request', $result = fakeBilletListResult());

    $list = (new PagHiper())->billet()->list();

    expect($list)
        ->toBeArray()
        ->and($list)
        ->toBe($result);
});

it('should be able to list billets casting to json', function () {
    fakeBilletResponse(ListBillet::END_POINT, 'transaction_list_request', $result = fakeBilletListResult());

    $list = (new PagHiper())->billet(Cast::Json)->list();

    expect($list)
        ->toBeJson()
        ->and($list)
        ->toBe(collect($result)->toJson());
});

it('should be able to list billets casting to collection', function (Cast $cast) {
    fakeBilletResponse(ListBillet::END_POINT, 'transaction_list_request', fakeBilletListResult());

    $list = (new PagHiper())->billet($cast)->list();

    expect($list)
        ->toBeInstanceOf(Collection::class)
        ->and($list->get('transaction_list'))
        ->toHaveCount(1);
})->with([
    Cast::Collect,
    Cast::Collection,
]);

it('should be able to list billets casting to original response', function () {
    fakeBilletResponse(ListBillet::END_POINT, 'transaction_list_request', fakeBilletListResult());

    $list = (new PagHiper())->billet(Cast::Response)->list();

    expect($list)
        ->toBeInstanceOf(Response::class)
        ->and($list->json('transaction_list_request.transaction_list.0.transaction_id'))
        ->toBe('11J0AUC4A5VPETRD');
});

it('should send only the credentials when listing billets without filter', function () {
    fakeBilletResponse(ListBillet::END_POINT, 'transaction_list_request', fakeBilletListResult());

    (new PagHiper())->billet()->list();

    Http::assertSent(fn (Request $request) => $request->url() === 'https://api.paghiper.com/transaction/list/'
        && collect($request->data())->keys()->sort()->values()->all() === ['apiKey', 'token']);
});

it('should send the filter to the billet list endpoint', function () {
    fakeBilletResponse(ListBillet::END_POINT, 'transaction_list_request', fakeBilletListResult());

    (new PagHiper())->billet()->list(
        Filter::make()
            ->set('status', 'paid')
            ->set('filter_date', 'paid_date')
            ->set('initial_date', Carbon::parse('2026-01-01'))
            ->set('final_date', '2026-01-31')
            ->set('limit', 50)
            ->set('page', 2)
    );

    Http::assertSent(fn (Request $request) => $request->url() === 'https://api.paghiper.com/transaction/list/'
        && $request['status'] === 'paid'
        && $request['filter_date'] === 'paid_date'
        && $request['initial_date'] === '2026-01-01'
        && $request['final_date'] === '2026-01-31'
        && $request['limit'] === 50
        && $request['page'] === 2
        && !array_key_exists('order_id', $request->data()));
});

it('should be able to throw exception due response reject', function (string $message) {
    $this->expectException(PagHiperRejectException::class);
    $this->expectExceptionMessage($message);

    fakeBilletResponse(ListBillet::END_POINT, 'transaction_list_request', [
        'result'           => 'reject',
        'response_message' => $message,
        'http_code'        => 200,
    ]);

    (new PagHiper())->billet()->list();
})->with([
    'invalid credentials' => 'token ou apiKey inválidos',
    'missing filter date' => 'filter_date requerido inválido',
]);
