<?php

namespace Daepa\Base\Traits;

/**
 * Denotes implementation of `encode(string):string` function
 */
trait Encoder {
    /**
     * Encodes a byte string into another byte string
     *
     * @param string $value String to be encoded
     * @return string Encoded string
     */
    abstract public function encode(string $value): string;
}