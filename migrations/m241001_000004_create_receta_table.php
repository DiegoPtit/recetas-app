<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%receta}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%usuario}}`
 * - `{{%categoria}}`
 */
class m241001_000004_create_receta_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%receta}}', [
            'id' => $this->primaryKey(),
            'usuario_id' => $this->integer()->notNull(),
            'categoria_id' => $this->integer()->notNull(),
            'titulo' => $this->string(255)->notNull(),
            'descripcion' => $this->text()->null(),
            'imagen' => $this->string(255)->null(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        // Create index for foreign key usuario_id
        $this->createIndex(
            'idx-receta-usuario_id',
            '{{%receta}}',
            'usuario_id'
        );

        // Create index for foreign key categoria_id
        $this->createIndex(
            'idx-receta-categoria_id',
            '{{%receta}}',
            'categoria_id'
        );

        // Add foreign key for table `{{%usuario}}`
        $this->addForeignKey(
            'fk-receta-usuario_id',
            '{{%receta}}',
            'usuario_id',
            '{{%usuario}}',
            'id',
            'CASCADE'
        );

        // Add foreign key for table `{{%categoria}}`
        $this->addForeignKey(
            'fk-receta-categoria_id',
            '{{%receta}}',
            'categoria_id',
            '{{%categoria}}',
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
            'fk-receta-usuario_id',
            '{{%receta}}'
        );

        $this->dropForeignKey(
            'fk-receta-categoria_id',
            '{{%receta}}'
        );

        // Drop indexes
        $this->dropIndex(
            'idx-receta-usuario_id',
            '{{%receta}}'
        );

        $this->dropIndex(
            'idx-receta-categoria_id',
            '{{%receta}}'
        );

        $this->dropTable('{{%receta}}');
    }
}
