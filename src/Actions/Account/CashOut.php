<?php

namespace DevAjMeireles\PagHiper\Actions\Account;

use DevAjMeireles\PagHiper\Exceptions\PagHiperRejectException;
use DevAjMeireles\PagHiper\Request;
use Illuminate\Http\Client\Response;

class CashOut
{
    public const END_POINT = 'bank_accounts/cash_out/';

    /** @throws PagHiperRejectException */
    public static function execute(int|string $bank): Response
    {
        $response = Request::resource('billet')
            ->execute(self::END_POINT, [
                'bank_account_id' => $bank,
            ]);

        if ($response->json('cash_out_request.result') === 'reject') {
            throw new PagHiperRejectException($response->json('cash_out_request.response_message'));
        }

        return $response;
    }
}
