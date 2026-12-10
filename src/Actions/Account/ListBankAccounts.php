<?php

namespace DevAjMeireles\PagHiper\Actions\Account;

use DevAjMeireles\PagHiper\Exceptions\PagHiperRejectException;
use DevAjMeireles\PagHiper\Request;
use Illuminate\Http\Client\Response;

class ListBankAccounts
{
    public const END_POINT = 'bank_accounts/list/';

    /** @throws PagHiperRejectException */
    public static function execute(): Response
    {
        $response = Request::resource('billet')->execute(self::END_POINT);

        if ($response->json('bank_account_list_request.result') === 'reject') {
            throw new PagHiperRejectException($response->json('bank_account_list_request.response_message'));
        }

        return $response;
    }
}
