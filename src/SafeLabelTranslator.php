<?php

namespace JeffersonGoncalves\Filament\SensibleDefaults;

use Illuminate\Translation\Translator;

/**
 * `translateLabel()` runs every label through `__()`. When the JSON catalog
 * has no entry, Laravel falls back to a group lookup, so a label such as
 * `'validation'` (or `'Site'` on a case-insensitive filesystem) resolves to
 * the whole group file and Filament's `getLabel()` throws a TypeError.
 *
 * Only array results requested by a Filament `getLabel()` are replaced by the
 * original key, so `__('messages')` still returns the group everywhere else.
 */
class SafeLabelTranslator extends Translator
{
    public static function from(Translator $translator): self
    {
        $safe = new self($translator->getLoader(), $translator->getLocale());

        foreach (get_object_vars($translator) as $property => $value) {
            $safe->{$property} = $value;
        }

        return $safe;
    }

    /**
     * @param  string  $key
     * @param  array<string, mixed>  $replace
     * @param  string|null  $locale
     * @param  bool  $fallback
     * @return string|array<mixed>
     */
    public function get($key, array $replace = [], $locale = null, $fallback = true)
    {
        $line = parent::get($key, $replace, $locale, $fallback);

        if (is_array($line) && $this->isResolvingFilamentLabel()) {
            return $key;
        }

        return $line;
    }

    protected function isResolvingFilamentLabel(): bool
    {
        // ponytail: only reached on the rare array result, so the backtrace cost stays off the hot path.
        foreach (debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 8) as $frame) {
            if (
                in_array($frame['function'], ['getLabel', 'getDefaultLabel'], true)
                && str_starts_with($frame['class'] ?? '', 'Filament\\')
            ) {
                return true;
            }
        }

        return false;
    }
}
