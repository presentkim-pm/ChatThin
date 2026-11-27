<?php

/**
 *  ____                           _   _  ___
 * |  _ \ _ __ ___  ___  ___ _ __ | |_| |/ (_)_ __ ___
 * | |_) | '__/ _ \/ __|/ _ \ '_ \| __| ' /| | '_ ` _ \
 * |  __/| | |  __/\__ \  __/ | | | |_| . \| | | | | | |
 * |_|   |_|  \___||___/\___|_| |_|\__|_|\_\_|_| |_| |_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author       PresentKim (debe3721@gmail.com)
 * @link         https://github.com/PresentKim
 * @license      https://www.gnu.org/licenses/lgpl-3.0 LGPL-3.0 License
 *
 *   (\ /)
 *  ( . .) ♥
 *  c(")(")
 *
 * @noinspection PhpUnused
 */

declare(strict_types=1);

namespace kim\present\chatthin;

use kim\present\removeplugindatafolder\PluginDataFolderEraser;
use pocketmine\event\Listener;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;
use pocketmine\network\mcpe\protocol\TextPacket;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\TextFormat;

use function preg_replace;

final class Main extends PluginBase implements Listener{

    public const THIN_TAG = TextFormat::ESCAPE . "\u{3000}";

    protected function onEnable() : void{
        PluginDataFolderEraser::erase($this);
        $this->getServer()->getPluginManager()->registerEvents($this, $this);
    }

    /**
     * @priority HIGHEST
     *
     * @param DataPacketSendEvent $event
     */
    public function onDataPacketSendEvent(DataPacketSendEvent $event) : void{
        foreach($event->getPackets() as $pk){
            if($pk instanceof TextPacket){
                self::thinTextPacket($pk);
            }elseif($pk instanceof AvailableCommandsPacket){
                foreach($pk->commandData as $commandData){
                    $commandData->description = self::toThin($commandData->description);
                }
            }
        }
    }

    /** Applies the thin font tag to the message of the given packet, depending on its type */
    public static function thinTextPacket(TextPacket $pk) : void{
        $pk->message = match ($pk->type) {
            // The client does not render the tag in popups and tips, and JSON messages must stay valid JSON
            TextPacket::TYPE_POPUP,
            TextPacket::TYPE_JUKEBOX_POPUP,
            TextPacket::TYPE_TIP,
            TextPacket::TYPE_JSON,
            TextPacket::TYPE_JSON_WHISPER,
            TextPacket::TYPE_JSON_ANNOUNCEMENT => $pk->message,

            TextPacket::TYPE_TRANSLATION       => self::toThin($pk->message),

            default                            => $pk->message . self::THIN_TAG
        };
    }

    public static function toThin(string $str) : string{
        return (preg_replace("/%*(([a-z0-9_]+\.)+[a-z0-9_]+)/i", "%$1", $str) ?? $str) . self::THIN_TAG;
    }
}
