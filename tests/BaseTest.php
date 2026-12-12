<?php

declare(strict_types=1);

namespace Daepa\Base\Tests;

use InvalidArgumentException;
use Daepa\Base\Base;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;


final class TestableBase extends Base
{
    public function pad(string $value, ?int $alignment = null): string {
        return parent::pad($value, $alignment);
    }

    public function unpad(string $value): string {
        return parent::unpad($value);
    }
}

enum Charsets: string {
    
    case BASE2 = "01";
    
    case BASE4 = "0123";
    
    case BASE8 = "01234567";
    
    case BASE16 = "0123456789ABCDEF";

    /**
     * Base 32 charset based on crockford just for test suit,
     * since it includes and is compatible with hexadecimal symbols.
     */
    case BASE32 = "0123456789ABCDEFGHJKMNPQRSTVWXYZ";
    
    /**
     * Standard Base 64 characters in the standard order.
     * It does not start with digit sequence weirdly,
     * however in this form it's better understood by human (and machine alike).
     */
    case BASE64 = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/";

    /**
     * All 256 symbols of extended ASCII (one byte) in order
     */
    case BASE256 = "\x00\x01\x02\x03\x04\x05\x06\x07\x08\x09\x0A\x0B\x0C\x0D\x0E\x0F" .
                   "\x10\x11\x12\x13\x14\x15\x16\x17\x18\x19\x1A\x1B\x1C\x1D\x1E\x1F" .
                   "\x20\x21\x22\x23\x24\x25\x26\x27\x28\x29\x2A\x2B\x2C\x2D\x2E\x2F" .
                   "\x30\x31\x32\x33\x34\x35\x36\x37\x38\x39\x3A\x3B\x3C\x3D\x3E\x3F" .
                   "\x40\x41\x42\x43\x44\x45\x46\x47\x48\x49\x4A\x4B\x4C\x4D\x4E\x4F" .
                   "\x50\x51\x52\x53\x54\x55\x56\x57\x58\x59\x5A\x5B\x5C\x5D\x5E\x5F" .
                   "\x60\x61\x62\x63\x64\x65\x66\x67\x68\x69\x6A\x6B\x6C\x6D\x6E\x6F" .
                   "\x70\x71\x72\x73\x74\x75\x76\x77\x78\x79\x7A\x7B\x7C\x7D\x7E\x7F" .
                   "\x80\x81\x82\x83\x84\x85\x86\x87\x88\x89\x8A\x8B\x8C\x8D\x8E\x8F" .
                   "\x90\x91\x92\x93\x94\x95\x96\x97\x98\x99\x9A\x9B\x9C\x9D\x9E\x9F" .
                   "\xA0\xA1\xA2\xA3\xA4\xA5\xA6\xA7\xA8\xA9\xAA\xAB\xAC\xAD\xAE\xAF" .
                   "\xB0\xB1\xB2\xB3\xB4\xB5\xB6\xB7\xB8\xB9\xBA\xBB\xBC\xBD\xBE\xBF" .
                   "\xC0\xC1\xC2\xC3\xC4\xC5\xC6\xC7\xC8\xC9\xCA\xCB\xCC\xCD\xCE\xCF" .
                   "\xD0\xD1\xD2\xD3\xD4\xD5\xD6\xD7\xD8\xD9\xDA\xDB\xDC\xDD\xDE\xDF" .
                   "\xE0\xE1\xE2\xE3\xE4\xE5\xE6\xE7\xE8\xE9\xEA\xEB\xEC\xED\xEE\xEF" .
                   "\xF0\xF1\xF2\xF3\xF4\xF5\xF6\xF7\xF8\xF9\xFA\xFB\xFC\xFD\xFE\xFF";

    /**
     * Alias of BASE2
     */
    public const Charsets BINARY = Charsets::BASE2;
    
    /**
     * Alias of BASE4
     */
    public const Charsets QUATERNARY = Charsets::BASE4;
    
    /**
     * Alias of BASE8
     */
    public const Charsets OCTAL = Charsets::BASE8;
    
    /**
     * Alias of BASE16
     */
    public const Charsets HEXADECIMAL = Charsets::BASE16;
}


#[CoversClass(Base::class)]
final class BaseTest extends TestCase
{
    #[TestWith([Charsets::BASE2->value , 2 ], "Base 2" )]
    #[TestWith([Charsets::BASE4->value , 4 ], "Base 4" )]
    #[TestWith([Charsets::BASE8->value , 8 ], "Base 8" )]
    #[TestWith([Charsets::BASE16->value, 16], "Base 16")]
    #[TestWith([Charsets::BASE32->value, 32], "Base 32")]
    #[TestWith([Charsets::BASE64->value, 64], "Base 64")]
    public function testConstructorExposesBaseAndSymbols(string $symbols, $base): void
    {
        $baseX = new Base($symbols);

        self::assertSame($base   , $baseX->base   , "Base"   );
        self::assertSame($symbols, $baseX->symbols, "Symbol" );
        self::assertNull($baseX->padding          , "Padding");
    }

    #[TestWith(["0"   , "Symbols set must contain at least two symbols."], "too few symbols"           )]
    #[TestWith(["012" , "Symbols set size 3 is not a power of two."     ], "size is not a power of two")]
    #[TestWith(["0011", "Duplicate symbol \"0\" in symbols set."        ], "duplicate symbol"          )]
    public function testConstructorRejectsInvalidSymbols(string $symbols, string $message): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIs($message);

        new Base($symbols);
    }

    #[TestWith([Charsets::BASE2->value, "==", "Padding must be exactly one character."], "base2 - padding is too long"  )]
    #[TestWith([Charsets::BASE2->value, "0" , "Padding is a member of symbols."       ], "base2 - padding is in symbols")]
    public function testConstructorRejectsInvalidPadding(
        string $symbols,
        ?string $padding,
        string $message,
    ): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIs($message);

        new Base($symbols, $padding);
    }

    #[TestWith([Charsets::BASE2->value, "\0"  , "00000000"], "base2 - zeros"       )]
    #[TestWith([Charsets::BASE2->value, "\xff", "11111111"], "base2 - ones"        )]
    #[TestWith([Charsets::BASE16->value, "foo", "666F6F"  ], "base16 - simple text")]
    #[TestWith([Charsets::BASE64->value, "Man", "TWFu"    ], "base64 - simple text")]
    public function testEncodeDecodeOnKnownEncodings(
        string $symbols,
        string $value,
        string $expected,
    ): void {
        $base = new Base($symbols);

        self::assertSame($expected, $base->encode($value)   , "Encoding");
        self::assertSame($value   , $base->decode($expected), "Decoding");
    }

    #[TestWith([Charsets::BASE2->value, ""], "base2 - empty")]
    #[TestWith([Charsets::BASE2->value, "A\n\0Z"], "base2 - binary text")]
    #[TestWith([Charsets::BASE4->value, Charsets::BASE256->value], "base4 - binary data")]
    #[TestWith([Charsets::BASE16->value, "hello, world"], "base16 - simple text")]
    #[TestWith([Charsets::BASE64->value, Charsets::BASE256->value], "base64 - binary data")]
    #[TestWith([Charsets::BASE256->value, Charsets::BASE256->value], "base256 - binary data")]
    public function testEncodeDecodeRoundTrips(string $symbols, string $value): void
    {
        $base = new Base($symbols);

        self::assertSame($value, $base->decode($base->encode($value)));
    }

    #[TestWith([Charsets::BASE8->value, "8123321", "8"], "base8 - boundary prefix")]
    #[TestWith([Charsets::BASE8->value, "1238321", "8"], "base8 - boundary infix")]
    #[TestWith([Charsets::BASE8->value, "1233218", "8"], "base8 - boundary postfix")]
    #[TestWith([Charsets::BASE8->value, "-123321", "-"], "base8 - minus prefix")]
    #[TestWith([Charsets::BASE8->value, "123-321", "-"], "base8 - minus infix")]
    #[TestWith([Charsets::BASE8->value, "123321-", "-"], "base8 - minus postfix")]
    #[TestWith([Charsets::BASE8->value, "+123321", "+"], "base8 - plus prefix")]
    #[TestWith([Charsets::BASE8->value, "123+321", "+"], "base8 - plus infix")]
    #[TestWith([Charsets::BASE8->value, "123321+", "+"], "base8 - plus postfix")]
    #[TestWith([Charsets::BASE8->value, "*123321", "*"], "base8 - multiply prefix")]
    #[TestWith([Charsets::BASE8->value, "123*321", "*"], "base8 - multiply infix")]
    #[TestWith([Charsets::BASE8->value, "123321*", "*"], "base8 - multiply postfix")]
    #[TestWith([Charsets::BASE8->value, "/123321", "/"], "base8 - divide prefix")]
    #[TestWith([Charsets::BASE8->value, "123/321", "/"], "base8 - divide infix")]
    #[TestWith([Charsets::BASE8->value, "123321/", "/"], "base8 - divide postfix")]
    #[TestWith([Charsets::BASE8->value, "khooz", "k"], "base8 - simple text")]
    #[TestWith([Charsets::BASE2->value, "A\n\0Z", "A"], "base2 - binary text")]
    #[TestWith([Charsets::BASE4->value, Charsets::BASE256->value, "\0"], "base4 - binary data")]
    #[TestWith([Charsets::BASE16->value, "hello, world", "h"], "base16 - simple text")]
    #[TestWith([Charsets::BASE64->value, Charsets::BASE256->value, "\0"], "base64 - binary data")]
    public function testDecodeRejectsInvalidSymbol(string $symbols, string $value, string $unexpected): void
    {
        $base = new Base($symbols);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIs("Invalid symbol \"{$unexpected}\".");

        $base->decode($value);
    }

    #[TestWith([Charsets::BASE2->value, "=", 4, "", ""], "base2 - empty binary")]
    #[TestWith([Charsets::BASE2->value, "=", 4, "101", "101="], "base2 - lack digit binary")]
    #[TestWith([Charsets::BASE2->value, "=", 4, "1010", "1010"], "base2 - boundary binary")]
    #[TestWith([Charsets::BASE2->value, "=", 4, "10101", "10101==="], "base2 - overshoot binary")]
    public function testPaddingValues(
        string $symbols,
        ?string $padding,
        int $alignment,
        string $value,
        string $expected,

    ): void {
        $base = new TestableBase($symbols, $padding);
        self::assertSame($expected, $base->pad($value, $alignment), "padding with alignment failed");
        self::assertSame($value, $base->pad($value), "padding null-alignment identity failed");
    }

    #[TestWith([Charsets::BASE2->value, "", ""], "base2 - empty binary")]
    #[TestWith([Charsets::BASE2->value, "101=", "101"], "base2 - lack digit binary")]
    #[TestWith([Charsets::BASE2->value, "1010", "1010"], "base2 - boundary binary")]
    #[TestWith([Charsets::BASE2->value, "10101===", "10101"], "base2 - overshoot binary")]
    #[TestWith([Charsets::BASE2->value, "101=====", "101"], "base2 - overshoot padding binary")]
    public function testUnpaddingValues(
        string $symbols,
        string $value,
        string $expected,

    ): void {
        $base = new TestableBase($symbols, "=");
        self::assertSame($expected, $base->unpad($value));
    }
}
