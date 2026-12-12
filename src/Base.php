<?php

declare(strict_types=1);

namespace Daepa\Base;

use InvalidArgumentException;
use Daepa\Base\Traits\Decoder;
use Daepa\Base\Traits\Encoder;

/**
 * Undocumented class
 */
class Base {
    use Encoder;
    use Decoder;

    /**
     * Reverse index of symbols list for decoding
     * 
     * @var array<string,int>
     */
    protected readonly array $indexes;

    /**
     * Number of bits each symbol represents. (`log($this->base, 2)`)
     *
     * @var integer
     */
    protected readonly int $bitsPerSymbol;

    /**
     * Bitmask for symbol extraction (`$this->base - 1`)
     *
     * @var integer
     */
    protected readonly int $symbolMask;
    
    /**
     * Encode/decode base, must be power of 2
     *
     * @var integer
     */
    public readonly int $base;

    public function __construct(
        /**
         * A string containing symbols for encoding in order
         *
         * @var string
         */
        public readonly  string $symbols,
        /**
         * Optional padding character
         *
         * @var string|null
         */
        public readonly ?string $padding = null,
    ) {
        $base = \strlen($symbols);
        if ($base < 2) { throw new InvalidArgumentException("Symbols set must contain at least two symbols."); }
        if (($base & ($base - 1)) !== 0) { throw new InvalidArgumentException( "Symbols set size {$base} is not a power of two."); }
        
        if ($padding !== null) {
            if (\strlen($padding) !== 1) { throw new InvalidArgumentException( "Padding must be exactly one character."); }
            if (\str_contains($symbols, $padding)) { throw new InvalidArgumentException( "Padding is a member of symbols."); }
        }

        $bitsPerSymbol = 0;
        for ($n = $base; $n > 1; $n >>= 1) { ++$bitsPerSymbol; }

        $indexes = [];
        foreach (\str_split($symbols) as $index => $symbol) {
            if (isset($indexes[$symbol])) { throw new InvalidArgumentException("Duplicate symbol \"{$symbol}\" in symbols set."); }
            $indexes[$symbol] = $index;
        }

        $this->base          = $base;
        $this->bitsPerSymbol = $bitsPerSymbol;
        $this->symbolMask    = $base - 1;
        $this->indexes       = $indexes;
    }

    /**
     * Encodes a byte string into base-x string
     *
     * @param string $value String to be encoded
     * @return string Encoded string
     */
    public function encode(string $value): string {
        $buffer = 0;
        $bits   = 0;
        $result = '';

        foreach (\unpack('C*', $value) as $byte) {
            $buffer  = ($buffer << 8) | $byte;
            $bits   += 8;

            while ($bits >= $this->bitsPerSymbol) {
                $bits   -= $this->bitsPerSymbol;
                $result .= $this->symbols[($buffer >> $bits) & $this->symbolMask];
            }

            /*
             * Keep only unread bits.
             */
            if ($bits > 0) { $buffer &= (1 << $bits) - 1; } else { $buffer = 0; }
        }

        if ($bits > 0) { $result .= $this->symbols[($buffer << ($this->bitsPerSymbol - $bits)) & $this->symbolMask]; }

        return $result;
    }

    /**
     * Decodes a base-x string into byte string
     *
     * @param string $value String to be decoded
     * @return string Decoded string
     */
    public function decode(string $value): string {
        $buffer = 0;
        $bits   = 0;
        $result = '';

        foreach (\str_split($value) as $symbol) {
            $index   = ($this->indexes[$symbol] ?? throw new InvalidArgumentException( "Invalid symbol \"{$symbol}\".")) & $this->symbolMask;
            $buffer  = ($buffer << $this->bitsPerSymbol) | $index;
            $bits   += $this->bitsPerSymbol;

            while ($bits >= 8) {
                $bits   -= 8;
                $result .= \chr(($buffer >> $bits) & 0xFF);
            }
            if ($bits > 0) { $buffer &= (1 << $bits) - 1; } else { $buffer = 0; }
        }

        return $result;
    }

    /**
     * Pads the end of a given byte string with a padding character (if defined) with the alignment (when specified)
     * 
     * @param string $value String to pad
     * @param mixed $alignment Alignment width in bytes
     * @return string Padded result
     */
    protected function pad(string $value, ?int $alignment = null): string {
        if ($this->padding === null || $alignment === null) { return $value; }
        $remainder = \strlen($value) % $alignment;
        if ($remainder === 0) { return $value; }
        return \str_pad($value, \strlen($value) + ($alignment - $remainder), $this->padding, STR_PAD_RIGHT);
    }

    /**
     * Removes the padding at the end of a given byte string if a padding character is defined
     * 
     * @param string $value String to remove padding
     * @return string Unpadded result
     */
    protected function unpad(string $value): string {
        if ($this->padding === null) { return $value; }
        return \rtrim($value, $this->padding);
    }
}