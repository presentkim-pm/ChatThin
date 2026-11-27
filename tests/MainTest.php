<?php

declare(strict_types=1);

namespace kim\present\chatthin\tests;

use kim\present\chatthin\Main;
use pocketmine\network\mcpe\protocol\TextPacket;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class MainTest extends TestCase{

    private const TAG = "\u{a7}\u{3000}";

    public function testThinTag() : void{
        self::assertSame(self::TAG, Main::THIN_TAG);
    }

    /** @return iterable<string, array{string, string}> */
    public static function toThinProvider() : iterable{
        yield 'plain text' => ['Hello', 'Hello' . self::TAG];
        yield 'empty' => ['', self::TAG];
        yield 'translation key gets the % prefix' => ['commands.help.description', '%commands.help.description' . self::TAG];
        yield 'existing % is not doubled' => ['%commands.help.description', '%commands.help.description' . self::TAG];
        yield 'many % are collapsed' => ['%%%a.b', '%a.b' . self::TAG];
        yield 'every key in a sentence' => ['See a.b and %c.d.e!', 'See %a.b and %c.d.e!' . self::TAG];
        yield 'a number with a dot is a key too' => ['1.5', '%1.5' . self::TAG];
        yield 'text without a dot' => ['no_dots here', 'no_dots here' . self::TAG];
    }

    #[DataProvider('toThinProvider')]
    public function testToThin(string $input, string $expected) : void{
        self::assertSame($expected, Main::toThin($input));
    }

    /** @return iterable<string, array{TextPacket, string}> */
    public static function textPacketProvider() : iterable{
        yield 'raw' => [TextPacket::raw('hello'), 'hello' . self::TAG];
        yield 'system' => [self::ofType(TextPacket::TYPE_SYSTEM, 'hello'), 'hello' . self::TAG];
        yield 'chat' => [self::ofType(TextPacket::TYPE_CHAT, 'hello'), 'hello' . self::TAG];
        yield 'whisper' => [self::ofType(TextPacket::TYPE_WHISPER, 'hello'), 'hello' . self::TAG];
        yield 'announcement' => [self::ofType(TextPacket::TYPE_ANNOUNCEMENT, 'hello'), 'hello' . self::TAG];
        yield 'translation' => [TextPacket::translation('chat.type.text', ['a', 'b']), '%chat.type.text' . self::TAG];
        yield 'tip is untouched' => [TextPacket::tip('hello'), 'hello'];
        yield 'popup is untouched' => [TextPacket::popup('hello'), 'hello'];
        yield 'translated popup is untouched' => [TextPacket::translatedPopup('some.key'), 'some.key'];
        yield 'jukebox popup is untouched' => [TextPacket::jukeboxPopup('record.nowPlaying'), 'record.nowPlaying'];
        yield 'json is untouched, it must stay valid JSON' => [self::ofType(TextPacket::TYPE_JSON, '{"rawtext":[]}'), '{"rawtext":[]}'];
        yield 'json whisper is untouched' => [self::ofType(TextPacket::TYPE_JSON_WHISPER, '{"rawtext":[]}'), '{"rawtext":[]}'];
        yield 'json announcement is untouched' => [self::ofType(TextPacket::TYPE_JSON_ANNOUNCEMENT, '{"rawtext":[]}'), '{"rawtext":[]}'];
    }

    #[DataProvider('textPacketProvider')]
    public function testThinTextPacket(TextPacket $pk, string $expectedMessage) : void{
        Main::thinTextPacket($pk);
        self::assertSame($expectedMessage, $pk->message);
    }

    private static function ofType(int $type, string $message) : TextPacket{
        $pk = new TextPacket();
        $pk->type = $type;
        $pk->message = $message;
        return $pk;
    }
}
