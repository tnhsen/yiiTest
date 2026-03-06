<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "status_test".
 *
 * @property int $id
 * @property string $value
 * @property string $status
 */
class StatusTest extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'status_test';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['value'], 'required'], 
            [['status'], 'safe'], 
            [['value', 'status'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'value' => 'Value',
            'status' => 'Status',
        ];
    }
}
