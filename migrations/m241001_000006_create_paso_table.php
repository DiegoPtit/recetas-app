<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%paso}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%receta}}`
 */
class m241001_000006_create_paso_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%paso}}', [
            'id' => $this->primaryKey(),
            'receta_id' => $this->integer()->notNull(),
            'numero' => $this->integer()->notNull(),
            'descripcion' => $this->text()->notNull(),
        ]);

        // Create index for foreign key receta_id
        $this->createIndex(
            'idx-paso-receta_id',
            '{{%paso}}',
            'receta_id'
        );

        // Create index for ordering by numero
        $this->createIndex(
            'idx-paso-receta_id-numero',
            '{{%paso}}',
            ['receta_id', 'numero']
        );

        // Add foreign key for table `{{%receta}}`
        $this->addForeignKey(
            'fk-paso-receta_id',
            '{{%paso}}',
            'receta_id',
            '{{%receta}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Drop foreign key first
        $this->dropForeignKey(
            'fk-paso-receta_id',
            '{{%paso}}'
        );

        // Drop indexes
        $this->dropIndex(
            'idx-paso-receta_id',
            '{{%paso}}'
        );

        $this->dropIndex(
            'idx-paso-receta_id-numero',
            '{{%paso}}'
        );

        $this->dropTable('{{%paso}}');
    }
}
