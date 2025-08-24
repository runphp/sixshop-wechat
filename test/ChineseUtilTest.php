<?php
declare(strict_types=1);

namespace SixShop\Wechat;

use PHPUnit\Framework\TestCase;

class ChineseUtilTest extends TestCase
{

    public function testRandomCreateChinese()
    {
        $chinese = ChineseUtil::randomCreateChinese();
        $this->assertSame(1, mb_strlen($chinese, 'UTF-8'));
        ChineseUtil::randomChineseName();
    }
}