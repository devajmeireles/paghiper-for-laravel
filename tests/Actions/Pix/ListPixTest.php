<?php

use DevAjMeireles\PagHiper\Actions\Pix\ListPix;
use DevAjMeireles\PagHiper\DTO\Objects\Filter;
use DevAjMeireles\PagHiper\Enums\Cast;
use DevAjMeireles\PagHiper\Exceptions\PagHiperRejectException;
use DevAjMeireles\PagHiper\PagHiper;
use Illuminate\Http\Client\{Request, Response};
use Illuminate\Support\{Carbon, Collection};
use Illuminate\Support\Facades\Http;

function fakePixListResult(): array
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
                'due_datetime'     => '2026-10-28 23:59:59',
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
                'pix_code'         => [
                    'qrcode_image_url' => 'https://pix.paghiper.com/pixcode/?XXXXXXXXXXXXXXX.png',
                    'emv'              => '00020101021226770014BR.GOV.BCB.PIX2555api.itau/pix/qr/v1/XXXXXXXXXXXXXXX',
                    'pix_url'          => 'https://pix.paghiper.com/qrcode/180068c7/11J0AUC4A5VPETRD/30039',
                    'bacen_url'        => 'https://pix.bcb.gov.br/qr/XXXXXXXXXXXXXXX',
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

it('should be able to list pix casting to array', function () {
    fakePixResponse(ListPix::END_POINT, 'transaction_list_request', $result = fakePixListResult());

    $list = (new PagHiper())->pix()->list();

    expect($list)
        ->toBeArray()
        ->and($list)
        ->toBe($result);
});

it('should be able to list pix casting to json', function () {
    fakePixResponse(ListPix::END_POINT, 'transaction_list_request', $result = fakePixListResult());

    $list = (new PagHiper())->pix(Cast::Json)->list();

    expect($list)
        ->toBeJson()
        ->and($list)
        ->toBe(collect($result)->toJson());
});

it('should be able to list pix casting to collection', function (Cast $cast) {
    fakePixResponse(ListPix::END_POINT, 'transaction_list_request', fakePixListResult());

    $list = (new PagHiper())->pix($cast)->list();

    expect($list)
        ->toBeInstanceOf(Collection::class)
        ->and($list->get('transaction_list'))
        ->toHaveCount(1);
})->with([
    Cast::Collect,
    Cast::Collection,
]);

it('should be able to list pix casting to original response', function () {
    fakePixResponse(ListPix::END_POINT, 'transaction_list_request', fakePixListResult());

    $list = (new PagHiper())->pix(Cast::Response)->list();

    expect($list)
        ->toBeInstanceOf(Response::class)
        ->and($list->json('transaction_list_request.transaction_list.0.transaction_id'))
        ->toBe('11J0AUC4A5VPETRD');
});

it('should send only the credentials when listing pix without filter', function () {
    fakePixResponse(ListPix::END_POINT, 'transaction_list_request', fakePixListResult());

    (new PagHiper())->pix()->list();

    Http::assertSent(fn (Request $request) => $request->url() === 'https://pix.paghiper.com/invoice/list/'
        && collect($request->data())->keys()->sort()->values()->all() === ['apiKey', 'token']);
});

it('should send the filter to the pix list endpoint', function () {
    fakePixResponse(ListPix::END_POINT, 'transaction_list_request', fakePixListResult());

    (new PagHiper())->pix()->list(
        Filter::make()
            ->set('status', 'paid')
            ->set('filter_date', 'paid_date')
            ->set('initial_date', Carbon::parse('2026-01-01'))
            ->set('final_date', '2026-01-31')
            ->set('limit', 50)
            ->set('page', 2)
    );

    Http::assertSent(fn (Request $request) => $request->url() === 'https://pix.paghiper.com/invoice/list/'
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

    fakePixResponse(ListPix::END_POINT, 'transaction_list_request', [
        'result'           => 'reject',
        'response_message' => $message,
        'http_code'        => 200,
    ]);

    (new PagHiper())->pix()->list();
})->with([
    'invalid credentials' => 'token ou apiKey inválidos',
    'missing filter date' => 'filter_date requerido inválido',
]);
