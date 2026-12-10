<?php

use DevAjMeireles\PagHiper\Actions\Billet\MultipleBillet;
use DevAjMeireles\PagHiper\Enums\Cast;
use DevAjMeireles\PagHiper\Exceptions\PagHiperRejectException;
use DevAjMeireles\PagHiper\PagHiper;
use Illuminate\Http\Client\{Request, Response};
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

function fakeMultipleBilletResult(): array
{
    return [
        'result'           => 'success',
        'response_message' => 'boletos gerados',
        'http_code'        => '201',
    ];
}

it('should be able to combine billets casting to array', function () {
    fakeBilletResponse(MultipleBillet::END_POINT, 'status_request', $result = fakeMultipleBilletResult());

    $pdf = (new PagHiper())->billet()->pdf(['HF97T5SH2ZQNLF6Z', 'BPV661O7AVLORCN5']);

    expect($pdf)
        ->toBeArray()
        ->and($pdf)
        ->toBe($result);
});

it('should be able to combine billets casting to json', function () {
    fakeBilletResponse(MultipleBillet::END_POINT, 'status_request', $result = fakeMultipleBilletResult());

    $pdf = (new PagHiper())->billet(Cast::Json)->pdf(['HF97T5SH2ZQNLF6Z']);

    expect($pdf)
        ->toBeJson()
        ->and($pdf)
        ->toBe(collect($result)->toJson());
});

it('should be able to combine billets casting to collection', function (Cast $cast) {
    fakeBilletResponse(MultipleBillet::END_POINT, 'status_request', fakeMultipleBilletResult());

    $pdf = (new PagHiper())->billet($cast)->pdf(['HF97T5SH2ZQNLF6Z']);

    expect($pdf)
        ->toBeInstanceOf(Collection::class)
        ->and($pdf->get('result'))
        ->toBe('success');
})->with([
    Cast::Collect,
    Cast::Collection,
]);

it('should be able to combine billets casting to original response', function () {
    fakeBilletResponse(MultipleBillet::END_POINT, 'status_request', fakeMultipleBilletResult());

    $pdf = (new PagHiper())->billet(Cast::Response)->pdf(['HF97T5SH2ZQNLF6Z']);

    expect($pdf)
        ->toBeInstanceOf(Response::class)
        ->and($pdf->json('status_request.result'))
        ->toBe('success');
});

it('should send the transactions and the format to the multiple bank slip endpoint', function (?string $type, string $expected) {
    fakeBilletResponse(MultipleBillet::END_POINT, 'status_request', fakeMultipleBilletResult());

    $billet = (new PagHiper())->billet();

    $type ? $billet->pdf(['a' => 'HF97T5SH2ZQNLF6Z', 'b' => 'BPV661O7AVLORCN5'], $type) : $billet->pdf(['a' => 'HF97T5SH2ZQNLF6Z', 'b' => 'BPV661O7AVLORCN5']);

    Http::assertSent(fn (Request $request) => $request->url() === 'https://api.paghiper.com/transaction/multiple_bank_slip/'
        && $request['transactions'] === ['HF97T5SH2ZQNLF6Z', 'BPV661O7AVLORCN5']
        && $request['type_bank_slip'] === $expected);
})->with([
    'default format' => [null, 'boletoA4'],
    'carnet format'  => ['boletoCarne', 'boletoCarne'],
]);

it('should be able to throw exception due response reject', function () {
    $this->expectException(PagHiperRejectException::class);
    $this->expectExceptionMessage('token ou apiKey inválidos');

    fakeBilletResponse(MultipleBillet::END_POINT, 'status_request', [
        'result'           => 'reject',
        'response_message' => 'token ou apiKey inválidos',
        'http_code'        => '200',
    ]);

    (new PagHiper())->billet()->pdf(['HF97T5SH2ZQNLF6Z']);
});
