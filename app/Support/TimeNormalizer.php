<?php

namespace App\Support;

use DateTime;

class TimeNormalizer
{
    public static function normalize(mixed $value): mixed
    {
        if (!is_string($value)) {
            return $value;
        }

        $raw = trim($value);

        if ($raw === '') {
            return $raw;
        }

        $candidates = [
            $raw,
            str_replace([' ', '.'], '', mb_strtolower($raw)),
        ];

        $formats = ['H:i', 'H:i:s', 'g:ia', 'h:ia'];

        foreach ($candidates as $candidate) {
            foreach ($formats as $format) {
                $date = DateTime::createFromFormat('!' . $format, $candidate);
                $errors = DateTime::getLastErrors();

                if (!$date instanceof DateTime) {
                    continue;
                }

                $isCleanParse = $errors === false
                    || ($errors['warning_count'] === 0 && $errors['error_count'] === 0);

                if ($isCleanParse) {
                    return $date->format('H:i');
                }
            }
        }

        return $raw;
    }
}
