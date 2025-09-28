<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%ingrediente}}`.
 */
class m241001_000003_create_ingrediente_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%ingrediente}}', [
            'id' => $this->primaryKey(),
            'nombre' => $this->string(100)->notNull()->unique(),
        ]);

        // Create index for unique nombre
        $this->createIndex(
            'idx-ingrediente-nombre',
            '{{%ingrediente}}',
            'nombre'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%ingrediente}}');
    }
}
