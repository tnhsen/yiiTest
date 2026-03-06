<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cart".
 *
 * @property int $id
 * @property int $product_id
 * @property string $product_name
 * @property float $price
 * @property string|null $image
 * @property int|null $quantity
 * @property string $created_at
 */
class Cart extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cart';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['image'], 'default', 'value' => null],
            [['quantity'], 'default', 'value' => 1],
            [['product_id', 'product_name', 'price'], 'required'],
            [['product_id', 'quantity'], 'integer'],
            [['price'], 'number'],
            [['image'], 'string'],
            [['created_at'], 'safe'],
            [['product_name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'product_id' => 'Product ID',
            'product_name' => 'Product Name',
            'price' => 'Price',
            'image' => 'Image',
            'quantity' => 'Quantity',
            'created_at' => 'Created At',
        ];
    }

}
