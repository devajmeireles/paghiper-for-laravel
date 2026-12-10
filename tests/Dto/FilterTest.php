<?php

use DevAjMeireles\PagHiper\DTO\Objects\Filter;
use Illuminate\Support\Carbon;

it('should return an empty array when no filter is set', function () {
    expect(Filter::make()->toArray())->toBe([]);
});

it('should return valid filter instance using make with array', function () {
    expect(Filter::make([
        'status'             => 'paid',
        'initial_date'       => '2026-01-01',
        'final_date'         => '2026-01-31',
        'filter_date'        => 'paid_date',
        'due_date'           => '2026-02-10',
        'payer_cpf_cnpj'     => '12345678901',
        'order_id'           => '9995',
        'value_cents'        => 100000,
        'value_cents_filter' => '<=',
        'limit'              => 100,
        'page'               => 3,
    ])->toArray())->toBe([
        'status'             => 'paid',
        'initial_date'       => '2026-01-01',
        'final_date'         => '2026-01-31',
        'filter_date'        => 'paid_date',
        'due_date'           => '2026-02-10',
        'payer_cpf_cnpj'     => '12345678901',
        'order_id'           => '9995',
        'value_cents'        => 100000,
        'value_cents_filter' => '<=',
        'limit'              => 100,
        'page'               => 3,
    ]);
});

it('should be able to construct filter object using make and set', function () {
    $filter = Filter::make()
        ->set('status', 'pending')
        ->set('payer_cpf_cnpj', '12345678901');

    expect($filter->toArray())->toBe([
        'status'         => 'pending',
        'payer_cpf_cnpj' => '12345678901',
    ]);
});

it('should format dates to the format expected by paghiper', function () {
    $filter = Filter::make()
        ->set('initial_date', Carbon::parse('2026-01-01 15:30:00'))
        ->set('final_date', new DateTimeImmutable('2026-01-31 08:00:00'))
        ->set('due_date', Carbon::parse('2026-02-10'));

    expect($filter->toArray())->toBe([
        'initial_date' => '2026-01-01',
        'final_date'   => '2026-01-31',
        'due_date'     => '2026-02-10',
    ]);
});
