<?php

namespace DevAjMeireles\PagHiper\Actions\Pix;

use DevAjMeireles\PagHiper\DTO\Objects\Filter;
use DevAjMeireles\PagHiper\Exceptions\PagHiperRejectException;
use DevAjMeireles\PagHiper\Request;
use Illuminate\Http\Client\Response;

class ListPix
{
    public const END_POINT = 'invoice/list/';

    /** @throws PagHiperRejectException */
    public static function execute(?Filter $filter = null): Response
    {
        $response = Request::resource('pix')
            ->execute(self::END_POINT, $filter?->toArray() ?? []);

        if ($response->json('transaction_list_request.result') === 'reject') {
            throw new PagHiperRejectException($response->json('transaction_list_request.response_message'));
        }

        return $response;
    }
}
