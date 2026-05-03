<?php

namespace QadrLabs\Rupiah;

enum RupiahStyle: string
{
    // The standard Indonesian currency prefix: "Rp 1.500.000"
    case WithPrefix = 'Rp';

    // The ISO 4217 currency code: "IDR 1.500.000"
    case ISO = 'IDR';

    // No prefix, useful for tables or custom display contexts: "1.500.000"
    case Plain = '';
}