<?php

namespace Milwad\LaravelValidate\Traits;

trait IbanTrait
{
    /**
     * Set value of $countries property.
     */
    private function setCountries(?array $countries): void
    {
        if (empty($countries)) {
            $this->countries = [];

            return;
        }

        if (is_array($countries[0])) {
            $countries = $countries[0];
        }

        foreach ($countries as $country) {
            $this->countries[] = $country;
        }
    }

    /**
     * Check IBAN is valid.
     */
    private function isIbanValid(string $iban): bool
    {
        if (! $this->checkIbanFormat($iban)) {
            return false;
        }

        /*
         * Connect Iban title with value (code) ex: 8330001234567NO .
         */
        $parsedIban = substr($iban, 4).substr($iban, 0, 4);

        /*
         * Replace iban value with character map.
         */
        $parsedIban = strtr($parsedIban, $this->characterMap);

        return bcmod($parsedIban, '97', 0) === '1';
    }

    /**
     * Check IBAN format is valid.
     */
    private function checkIbanFormat(string $iban): bool
    {
        if (! preg_match('/^[A-Z]{2}\d{2}[A-Z0-9]+$/D', $iban)) {
            return false;
        }

        $country = substr($iban, 0, 2);

        return isset($this->ibanLengthByCountry[$country])
            && strlen($iban) === $this->ibanLengthByCountry[$country]
            && (empty($this->countries) || in_array($country, $this->countries, true));
    }
}
