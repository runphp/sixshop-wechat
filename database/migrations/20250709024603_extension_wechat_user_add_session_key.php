<?php

use think\migration\Migrator;
use think\migration\db\Column;

class ExtensionWechatUserAddSessionKey extends Migrator
{
    /**
     * Change Method.
     *
     * Write your reversible migrations using this method.
     *
     * More information on writing migrations is available here:
     * http://docs.phinx.org/en/latest/migrations.html#the-abstractmigration-class
     *
     * The following commands can be used in this method and Phinx will
     * automatically reverse them when rolling back:
     *
     *    createTable
     *    renameTable
     *    addColumn
     *    renameColumn
     *    addIndex
     *    addForeignKey
     *
     * Remember to call "create()" or "update()" and NOT "save()" when working
     * with the Table class.
     */
    public function change(): void
    {
        $table = $this->table('extension_wechat_user');
        $table->addColumn('session_key', 'string', ['limit' => 255, 'comment' => '微信会话密钥', 'after' => 'openid'])
            ->addIndex(['appid', 'openid'], [
                'name' => 'idx_appid_openid'
            ])
            ->update();
    }
}
