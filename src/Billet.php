<?php

namespace DevAjMeireles\PagHiper;

use DevAjMeireles\PagHiper\Actions\Billet\{CancelBillet, CreateBillet, ListBillet, MultipleBillet, NotificationBillet, StatusBillet};
use DevAjMeireles\PagHiper\DTO\Objects\{Basic, Filter, Item, Payer};
use DevAjMeireles\PagHiper\DTO\Objects\Billet\PagHiperBilletNotification;
use DevAjMeireles\PagHiper\Enums\Cast;
use DevAjMeireles\PagHiper\Traits\ShareableBaseConstructor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class Billet
{
    use ShareableBaseConstructor;

    public function create(Basic $basic, Payer|Model $payer, array|Item $items): Response|Collection|array|string
    {
        $response = CreateBillet::execute($basic, $payer, $items);

        return $this->cast->response($response, 'create_request');
    }

    public function status(string $transaction): Response|Collection|array|string
    {
        $response = StatusBillet::execute($transaction);

        return $this->cast->response($response, 'status_request');
    }

    public function cancel(string $transaction): Response|Collection|array|string
    {
        $response = CancelBillet::execute($transaction);

        return $this->cast->response($response, 'cancellation_request');
    }

    public function list(?Filter $filter = null): Response|Collection|array|string
    {
        $response = ListBillet::execute($filter);

        return $this->cast->response($response, 'transaction_list_request');
    }

    public function pdf(array $transactions, string $type = 'boletoA4'): Response|Collection|array|string
    {
        $response = MultipleBillet::execute($transactions, $type);

        return $this->cast->response($response, 'status_request');
    }

    public function notification(string|Request $notification, ?string $transaction = null): PagHiperBilletNotification|Response|Collection|array|string
    {
        $response = NotificationBillet::execute($notification, $transaction);

        if ($this->cast === Cast::BilletNotification) {
            return PagHiperBilletNotification::make($response);
        }

        return $this->cast->response($response, 'status_request');
    }
}
