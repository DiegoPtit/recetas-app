<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%receta_ingrediente}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%receta}}`
 * - `{{%ingrediente}}`
 */
class m241001_000005_create_receta_ingrediente_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%receta_ingrediente}}', [
            'receta_id' => $this->integer()->notNull(),
            'ingrediente_id' => $this->integer()->notNull(),
            'cantidad' => $this->string(50)->null(),
        ]);

        // Create composite primary key
        $this->addPrimaryKey(
            'pk-receta_ingrediente',
            '{{%receta_ingrediente}}',
            ['receta_id', 'ingrediente_id']
        );

        // Create index for foreign key receta_id
        $this->createIndex(
            'idx-receta_ingrediente-receta_id',
            '{{%receta_ingrediente}}',
            'receta_id'
        );

        // Create index for foreign key ingrediente_id
        $this->createIndex(
            'idx-receta_ingrediente-ingrediente_id',
            '{{%receta_ingrediente}}',
            'ingrediente_id'
        );

        // Add foreign key for table `{{%receta}}`
        $this->addForeignKey(
            'fk-receta_ingrediente-receta_id',
            '{{%receta_ingrediente}}',
            'receta_id',
            '{{%receta}}',
            'id',
            'CASCADE'
        );

        // Add foreign key for table `{{%ingrediente}}`
        $this->addForeignKey(
            'fk-receta_ingrediente-ingrediente_id',
            '{{%receta_ingrediente}}',
            'ingrediente_id',
            '{{%ingrediente}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Drop foreign keys first
        $this->dropForeignKey(
            'fk-receta_ingrediente-receta_id',
            '{{%receta_ingrediente}}'
        );

        $this->dropForeignKey(
            'fk-receta_ingrediente-ingrediente_id',
            '{{%receta_ingrediente}}'
        );

        // Drop indexes
        $this->dropIndex(
            'idx-receta_ingrediente-receta_id',
            '{{%receta_ingrediente}}'
        );

        $this->dropIndex(
            'idx-receta_ingrediente-ingrediente_id',
            '{{%receta_ingrediente}}'
        );

        $this->dropTable('{{%receta_ingrediente}}');
    }
}
