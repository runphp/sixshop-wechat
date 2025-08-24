<?php
declare(strict_types=1);
namespace SixShop\Wechat\Facade;

use think\Facade;

/**
 * @method static string openid(int $userID) 获取用户openid
 */
class WechatUser extends Facade
{
    protected static function getFacadeClass(): string
    {
        return \SixShop\Wechat\WechatUser::class;
    }
}