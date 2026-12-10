<?php

namespace DevAjMeireles\PagHiper;

use DevAjMeireles\PagHiper\Actions\Pix\{CancelPix, CreatePix, ListPix, NotificationPix, RefundPix, StatusPix};
use DevAjMeireles\PagHiper\DTO\Objects\{Basic, Filter, Item, Payer, Pix\PagHiperPixNotification};
use DevAjMeireles\PagHiper\Enums\Cast;
use DevAjMeireles\PagHiper\Traits\ShareableBaseConstructor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class Pix
{
    use ShareableBaseConstructor;

    public function create(Basic $basic, Payer|Model $payer, array|Item $items): Response|Collection|array|string
    {
        $response = CreatePix::execute($basic, $payer, $items);

        return $this->cast->response($response, 'pix_create_request');
    }

    public function status(string $transaction): Response|Collection|array|string
    {
        $response = StatusPix::execute($transaction);

        return $this->cast->response($response, 'status_request');
    }

    public function cancel(string $transaction): Response|Collection|array|string
    {
        $response = CancelPix::execute($transaction);

        return $this->cast->response($response, 'cancellation_request');
    }

    public function refund(string $transaction): Response|Collection|array|string
    {
        $response = RefundPix::execute($transaction);

        return $this->cast->response($response, 'refund_request');
    }

    public function list(?Filter $filter = null): Response|Collection|array|string
    {
        $response = ListPix::execute($filter);

        return $this->cast->response($response, 'transaction_list_request');
    }

    public function notification(string|Request $notification, ?string $transaction = null): PagHiperPixNotification|Response|Collection|array|string
    {
        $response = NotificationPix::execute($notification, $transaction);

        if ($this->cast === Cast::PixNotification) {
            return PagHiperPixNotification::make($response);
        }

        return $this->cast->response($response, 'status_request');
    }
}
