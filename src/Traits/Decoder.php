<?php

namespace Daepa\Base\Traits;

/**
 * Denotes implementation of `decode(string):string` function
 */
trait Decoder {
    /**
     * Decodes a byte string into another byte string
     *
     * @param string $value String to be decoded
     * @return string Decoded string
     */
    abstract public function decode(string $value): string;
}