<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%usuario}}`.
 */
class m241001_000001_create_usuario_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%usuario}}', [
            'id' => $this->primaryKey(),
            'nombre' => $this->string(100)->notNull(),
            'email' => $this->string(100)->notNull()->unique(),
            'password_hash' => $this->string(255)->notNull(),
            'authKey' => $this->string(255)->notNull(),
            'accessToken' => $this->string(255)->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'isadmon' => $this->integer()->defaultValue(0),
            'google_id' => $this->string(50)->null(),
            'google_access_token' => $this->string(255)->null(),
        ]);

        // Create index for unique email
        $this->createIndex(
            'idx-usuario-email',
            '{{%usuario}}',
            'email'
        );

        // Create index for google_id (unique when not null)
        $this->createIndex(
            'idx-usuario-google_id',
            '{{%usuario}}',
            'google_id'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%usuario}}');
    }
}
