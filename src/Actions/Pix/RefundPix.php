<?php

namespace DevAjMeireles\PagHiper\Actions\Pix;

use DevAjMeireles\PagHiper\Exceptions\PagHiperRejectException;
use DevAjMeireles\PagHiper\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\Response;

class RefundPix
{
    public const END_POINT = 'invoice/refund/';

    /** @throws PagHiperRejectException */
    public static function execute(string|Model $transaction): Response
    {
        $response = Request::resource('pix')
            ->execute(self::END_POINT, [
                'status'         => 'refunded',
                'transaction_id' => $transaction,
            ]);

        if ($response->json('refund_request.result') === 'reject') {
            throw new PagHiperRejectException($response->json('refund_request.response_message'));
        }

        return $response;
    }
}
