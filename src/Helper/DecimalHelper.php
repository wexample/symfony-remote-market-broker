<?php

namespace Wexample\SymfonyRemoteMarketBroker\Helper;

use InvalidArgumentException;

/**
 * Amounts, prices and quantities are kept as the decimal text a broker sends —
 * `0.00012345`, `213.87279` —: a float would round what a crypto account holds
 * to the eighth decimal, and a currency's minor unit does not fit one.
 */
final class DecimalHelper
{
    /**
     * @return string the value, once known to be a plain decimal number
     *
     * @throws InvalidArgumentException not one: `1e3`, ` 12`, an empty text
     */
    public static function decimal(
        string $value,
        string $field
    ): string {
        if (1 !== preg_match('/^-?\d+(\.\d+)?$/', $value)) {
            throw new InvalidArgumentException(sprintf('%s is not a decimal number: "%s".', $field, $value));
        }

        return $value;
    }

    /**
     * A computed number as decimal text: ten decimals at most, without the
     * exponent a float is printed with, nor a trailing zero.
     */
    public static function fromFloat(
        float $value,
        int $decimals = 10
    ): string {
        $text = rtrim(rtrim(number_format($value, $decimals, '.', ''), '0'), '.');

        return '' === $text || '-0' === $text ? '0' : $text;
    }

    /**
     * @throws InvalidArgumentException not a decimal number, or not above zero
     */
    public static function positive(
        string $value,
        string $field
    ): string {
        self::decimal($value, $field);
        if (1 !== preg_match('/[1-9]/', $value) || str_starts_with($value, '-')) {
            throw new InvalidArgumentException(sprintf('%s must be above zero: "%s".', $field, $value));
        }

        return $value;
    }
}
