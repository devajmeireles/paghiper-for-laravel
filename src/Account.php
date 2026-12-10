<?php

namespace DevAjMeireles\PagHiper;

use DevAjMeireles\PagHiper\Actions\Account\{CashOut, ListBankAccounts, ListInvoices};
use DevAjMeireles\PagHiper\Traits\ShareableBaseConstructor;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;

class Account
{
    use ShareableBaseConstructor;

    public function banks(): Response|Collection|array|string
    {
        $response = ListBankAccounts::execute();

        return $this->cast->response($response, 'bank_account_list_request');
    }

    public function invoices(): Response|Collection|array|string
    {
        $response = ListInvoices::execute();

        return $this->cast->response($response, 'invoice_list_request');
    }

    public function withdraw(int|string $bank): Response|Collection|array|string
    {
        $response = CashOut::execute($bank);

        return $this->cast->response($response, 'cash_out_request');
    }
}
