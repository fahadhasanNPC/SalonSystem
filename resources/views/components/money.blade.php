@props(['amount' => 0, 'decimals' => 2]){{ config('salon.currency') }}{{ number_format((float) $amount, $decimals) }}
