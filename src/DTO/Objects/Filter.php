<?php

namespace DevAjMeireles\PagHiper\DTO\Objects;

use DateTimeInterface;
use DevAjMeireles\PagHiper\Traits\MakeableObject;
use Illuminate\Contracts\Support\Arrayable;

class Filter implements Arrayable
{
    use MakeableObject;

    public function __construct(
        private ?string $status = null,
        private string|DateTimeInterface|null $initial_date = null,
        private string|DateTimeInterface|null $final_date = null,
        private ?string $filter_date = null,
        private string|DateTimeInterface|null $due_date = null,
        private ?string $payer_cpf_cnpj = null,
        private ?string $order_id = null,
        private ?int $value_cents = null,
        private ?string $value_cents_filter = null,
        private ?int $limit = null,
        private ?int $page = null,
    ) {
        //
    }

    public function toArray(): array
    {
        $filter = [
            'status'             => $this->status,
            'initial_date'       => $this->date($this->initial_date),
            'final_date'         => $this->date($this->final_date),
            'filter_date'        => $this->filter_date,
            'due_date'           => $this->date($this->due_date),
            'payer_cpf_cnpj'     => $this->payer_cpf_cnpj,
            'order_id'           => $this->order_id,
            'value_cents'        => $this->value_cents,
            'value_cents_filter' => $this->value_cents_filter,
            'limit'              => $this->limit,
            'page'               => $this->page,
        ];

        return array_filter($filter, fn (mixed $value) => $value !== null);
    }

    private function date(string|DateTimeInterface|null $date): ?string
    {
        return $date instanceof DateTimeInterface ? $date->format('Y-m-d') : $date;
    }
}
