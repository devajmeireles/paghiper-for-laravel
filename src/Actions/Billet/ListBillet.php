<?php

namespace DevAjMeireles\PagHiper\Actions\Billet;

use DevAjMeireles\PagHiper\DTO\Objects\Filter;
use DevAjMeireles\PagHiper\Exceptions\PagHiperRejectException;
use DevAjMeireles\PagHiper\Request;
use Illuminate\Http\Client\Response;

class ListBillet
{
    public const END_POINT = 'transaction/list/';

    /** @throws PagHiperRejectException */
    public static function execute(?Filter $filter = null): Response
    {
        $response = Request::resource('billet')
            ->execute(self::END_POINT, $filter?->toArray() ?? []);

        if ($response->json('transaction_list_request.result') === 'reject') {
            throw new PagHiperRejectException($response->json('transaction_list_request.response_message'));
        }

        return $response;
    }
}
