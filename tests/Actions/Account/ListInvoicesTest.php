<?php

use DevAjMeireles\PagHiper\Actions\Account\ListInvoices;
use DevAjMeireles\PagHiper\Enums\Cast;
use DevAjMeireles\PagHiper\Exceptions\PagHiperRejectException;
use DevAjMeireles\PagHiper\PagHiper;
use Illuminate\Http\Client\{Request, Response};
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

function fakeInvoiceListResult(): array
{
    return [
        'result'           => 'success',
        'response_message' => 'lista encontrada',
        'invoice_list'     => [
            [
                'invoice_id'          => '22740',
                'invoice_cod'         => 'P7WVZHMPB',
                'invoice_value_cents' => 88920,
                'invoice_date'        => '2018-01-31',
                'invoice_customer'    => 'EMPRESA DE EXEMPLO LTDA ME',
                'invoice_customer_id' => '00000000000000',
                'invoice_url'         => 'http://e-gov.betha.com.br/e-nota/visualizarnotaeletronica?link=XXXXXXXXXXXX',
                'invoice_description' => 'Servico de cobranca via boleto bancario e gestao de recebiveis Ref Janeiro 2018',
                'invoice_type'        => 'tarifa',
            ],
        ],
        'http_code' => '201',
    ];
}

it('should be able to list invoices casting to array', function () {
    fakeBilletResponse(ListInvoices::END_POINT, 'invoice_list_request', $result = fakeInvoiceListResult());

    $invoices = (new PagHiper())->account()->invoices();

    expect($invoices)
        ->toBeArray()
        ->and($invoices)
        ->toBe($result);
});

it('should be able to list invoices casting to json', function () {
    fakeBilletResponse(ListInvoices::END_POINT, 'invoice_list_request', $result = fakeInvoiceListResult());

    $invoices = (new PagHiper())->account(Cast::Json)->invoices();

    expect($invoices)
        ->toBeJson()
        ->and($invoices)
        ->toBe(collect($result)->toJson());
});

it('should be able to list invoices casting to collection', function (Cast $cast) {
    fakeBilletResponse(ListInvoices::END_POINT, 'invoice_list_request', fakeInvoiceListResult());

    $invoices = (new PagHiper())->account($cast)->invoices();

    expect($invoices)
        ->toBeInstanceOf(Collection::class)
        ->and($invoices->get('invoice_list'))
        ->toHaveCount(1);
})->with([
    Cast::Collect,
    Cast::Collection,
]);

it('should be able to list invoices casting to original response', function () {
    fakeBilletResponse(ListInvoices::END_POINT, 'invoice_list_request', fakeInvoiceListResult());

    $invoices = (new PagHiper())->account(Cast::Response)->invoices();

    expect($invoices)
        ->toBeInstanceOf(Response::class)
        ->and($invoices->json('invoice_list_request.invoice_list.0.invoice_cod'))
        ->toBe('P7WVZHMPB');
});

it('should call the invoice list endpoint of the billet host', function () {
    fakeBilletResponse(ListInvoices::END_POINT, 'invoice_list_request', fakeInvoiceListResult());

    (new PagHiper())->account()->invoices();

    Http::assertSent(fn (Request $request) => $request->url() === 'https://api.paghiper.com/invoice/list/');
});

it('should be able to throw exception due response reject', function () {
    $this->expectException(PagHiperRejectException::class);
    $this->expectExceptionMessage('token ou apiKey inválidos');

    fakeBilletResponse(ListInvoices::END_POINT, 'invoice_list_request', [
        'result'           => 'reject',
        'response_message' => 'token ou apiKey inválidos',
        'http_code'        => '200',
    ]);

    (new PagHiper())->account()->invoices();
});
