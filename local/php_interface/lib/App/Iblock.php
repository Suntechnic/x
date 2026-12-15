<?php

namespace App;

use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Loader;

class Iblock
{
    /** @var array<string, int> */
    private static array $refIdByCode = [];

    /**
     * Возвращает ID инфоблока по его символьному коду.
     */
    public static function getIdByCode (string $Code): int
    {
        if ($Code === '') return 0;

        if (isset(self::$refIdByCode[$Code])) {
            return self::$refIdByCode[$Code];
        }

        $IblockId = 0;

        if (Loader::includeModule('iblock')) {
            $dctIblock = IblockTable::getList([
                'select' => ['ID'],
                'filter' => ['=CODE' => $Code],
                'limit' => 1,
                'cache' => ['ttl' => 3600],
            ])->fetch();

            if ($dctIblock) {
                $IblockId = (int)$dctIblock['ID'];
            }
        }

        self::$refIdByCode[$Code] = $IblockId;

        return $IblockId;
    }
}
