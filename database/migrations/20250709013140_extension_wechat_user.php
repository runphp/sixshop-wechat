<?php

use think\migration\Migrator;
use think\migration\db\Column;

class ExtensionWechatUser extends Migrator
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
        $table = $this->table('extension_wechat_user', ['engine' => 'InnoDB', 'comment' => '微信用户表']);
        $table
            ->addColumn(Column::integer('user_id')->setSigned(false)->setComment('用户ID'))
            ->addColumn(Column::string('openid')->setComment('微信openid'))
            ->addColumn(Column::string('appid')->setComment('微信appid'))
            ->addColumn(Column::string('nickname')->setComment('昵称'))
            ->addColumn(Column::string('avatar')->setComment('头像'))
            ->addTimestamps('create_time', 'update_time')
            ->addSoftDelete()
            ->create();
    }
}
