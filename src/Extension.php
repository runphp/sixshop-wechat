<?php
declare(strict_types=1);

namespace SixShop\Wechat;

use SixShop\Core\ExtensionAbstract;
use SixShop\Wechat\Hook\WechatUserHook;

class Extension extends ExtensionAbstract
{

    public function getHooks(): array
    {
        return [
            WechatUserHook::class
        ];
    }

    protected function getBaseDir(): string
    {
        return dirname(__DIR__);
    }
}