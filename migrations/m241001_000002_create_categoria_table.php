<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%categoria}}`.
 */
class m241001_000002_create_categoria_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%categoria}}', [
            'id' => $this->primaryKey(),
            'nombre' => $this->string(100)->notNull()->unique(),
            'descripcion' => $this->string(255)->null(),
        ]);

        // Create index for unique nombre
        $this->createIndex(
            'idx-categoria-nombre',
            '{{%categoria}}',
            'nombre'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%categoria}}');
    }
}
