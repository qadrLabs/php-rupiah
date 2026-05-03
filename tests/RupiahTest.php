<?php

use QadrLabs\Rupiah\Rupiah;
use QadrLabs\Rupiah\RupiahStyle;

it('formats a basic amount with the Rp prefix', function () {
    expect(Rupiah::format(1500000))->toBe('Rp 1.500.000');
});

it('formats zero correctly', function () {
    // Zero is a valid amount and should format without error.
    expect(Rupiah::format(0))->toBe('Rp 0');
});

it('formats using the ISO style', function () {
    expect(Rupiah::format(2500000, RupiahStyle::ISO))->toBe('IDR 2.500.000');
});

it('formats without any prefix using the Plain style', function () {
    expect(Rupiah::format(750000, RupiahStyle::Plain))->toBe('750.000');
});

it('rounds a float value before formatting', function () {
    // 99999.5 rounds up to 100000.
    expect(Rupiah::format(99999.5))->toBe('Rp 100.000');
});

it('parses a Rp prefixed string back to an integer', function () {
    expect(Rupiah::parse('Rp 1.500.000'))->toBe(1500000);
});

it('parses an IDR prefixed string back to an integer', function () {
    expect(Rupiah::parse('IDR 2.500.000'))->toBe(2500000);
});

it('parses a plain formatted string back to an integer', function () {
    expect(Rupiah::parse('750.000'))->toBe(750000);
});
