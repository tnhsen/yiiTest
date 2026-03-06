<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Orders;
use app\models\OrderItem;
use app\models\Addresses;

class OrderController extends Controller
{
    public function actionHistory()
    {
        $orders = Orders::find()->orderBy(['created_at' => SORT_DESC])->all();
        return $this->render('history', ['orders' => $orders]);
    }

    public function actionDetail($id)
    {
        $order = Orders::findOne($id);
        if(!$order){
            throw new \yii\web\NotFoundHttpException('Not Found Order!!');
        }

        $address = Addresses::findOne($order->address_id);
        $item = OrderItem::find()->where(['order_id' => $id])->all();

        return $this->render('detail', [
            'order' => $order,
            'address' => $address,
            'items' => $item,
        ]);
    }
}