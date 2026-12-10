<?php

namespace DevAjMeireles\PagHiper\Actions\Billet;

use DevAjMeireles\PagHiper\Exceptions\PagHiperRejectException;
use DevAjMeireles\PagHiper\Request;
use Illuminate\Http\Client\Response;

class MultipleBillet
{
    public const END_POINT = 'transaction/multiple_bank_slip/';

    /** @throws PagHiperRejectException */
    public static function execute(array $transactions, string $type = 'boletoA4'): Response
    {
        $response = Request::resource('billet')
            ->execute(self::END_POINT, [
                'transactions'   => array_values($transactions),
                'type_bank_slip' => $type,
            ]);

        // The docs don't show this envelope; the official PagHiper SDK reads it from status_request.
        if ($response->json('status_request.result') === 'reject') {
            throw new PagHiperRejectException($response->json('status_request.response_message'));
        }

        return $response;
    }
}
