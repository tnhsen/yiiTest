<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Cart;
use yii\filters\VerbFilter;
use app\models\Addresses;
use app\models\Orders;
use app\models\OrderItem;

class CartController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'add' => ['post'],
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $items = Cart::find()->all();
        $totalPrice = 0;
        foreach ($items as $item) {
            $totalPrice += ($item->price * $item->quantity);
        }

        return $this->render('index', [
            'items' => $items,
            'totalPrice' => $totalPrice,
        ]);
    }

    public function actionAdd()
    {
        $request = Yii::$app->request;
        if ($request->isPost) {
            $model = Cart::find()->where(['product_id' => $request->post('product_id')])->one();
            if (!$model) {
                $model = new Cart();
                $model->product_id = $request->post('product_id');
                $model->product_name = $request->post('title');
                $model->price = $request->post('price');
                $model->image = $request->post('image');
                $model->quantity = 1;
            } else {
                $model->quantity += 1;
            }
            $model->save();
            
        }
        Yii::$app->session->setFlash('success', 'Add product to cart success!!');
        return $this->redirect(Yii::$app->request->referrer ?: ['product/index']);
    }

    public function actionDelete($id)
    {
        $item = Cart::findOne($id);
        if ($item) {
            $item->delete();
            Yii::$app->session->setFlash('info', 'delete product from cart success!');
        }
        return $this->redirect(['index']);
    }

    public function actionIncrease($id)
    {
        $item = Cart::findOne($id);
        if ($item) {
            $item->quantity += 1;
            $item->save();
            Yii::$app->session->setFlash('success', 'Increase product quantity success!');
        }
        return $this->redirect(['index']);
    }

    public function actionDecrease($id)
    {
        $item = Cart::findOne($id);
        if ($item && $item->quantity > 1) {
            $item->quantity -= 1;
            $item->save();
            Yii::$app->session->setFlash('info', 'Decrease product quantity success!');
        } elseif ($item && $item->quantity == 1) {
            $item->delete();
            Yii::$app->session->setFlash('info', 'delete product from cart success!');
        }

        return $this->redirect(['index']);
    }

    public function actionCheckout()
    {
        $items = Cart::find()->all();
        if (empty($items)) return $this->redirect(['index']);

        $addressModel = new Addresses();
        $oldAddresses = Addresses::find()->orderBy(['created_at' => SORT_DESC])->all();
        $totalPrice = Cart::find()->sum('price * quantity');

        if ($this->request->isPost) {
            if ($addressModel->load($this->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    $existingAddress = Addresses::find()
                        ->where([
                            'fullname' => $addressModel->fullname,
                            'phone' => $addressModel->phone,
                            'address_detail' => $addressModel->address_detail
                        ])->one();

                    $order = new Orders();

                    if ($existingAddress) {
                        $order->address_id = $existingAddress->id;
                    } else {
                        if ($addressModel->save()) {
                            $order->address_id = $addressModel->id;
                        } else {
                            throw new \Exception("Can't save your addresses");
                        }
                    }

                    $order->total_amount = $totalPrice;
                    if ($order->save()) {
                        foreach ($items as $cartItem) {
                            $orderItem = new OrderItem();
                            $orderItem->order_id = $order->id;
                            $orderItem->product_id = $cartItem->product_id;
                            $orderItem->product_name = $cartItem->product_name;
                            $orderItem->price = $cartItem->price;
                            $orderItem->quantity = $cartItem->quantity;
                            $orderItem->image = $cartItem->image;
                            $orderItem->save();
                        }
                        Cart::deleteAll();
                        $transaction->commit();
                        Yii::$app->session->setFlash('success', 'Checkout success!!');
                        return $this->redirect(['order/history']);
                    }
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('error', $e->getMessage());
                }
            }
        }
        return $this->render('checkout', [
            'addressModel' => $addressModel,
            'oldAddresses' => $oldAddresses,
            'items' => $items,
            'totalPrice' => $totalPrice
        ]);
    }

    public function actionReorder($order_id)
    {
        $oldItems = OrderItem::find()->where(['order_id' => $order_id])->all();
        Cart::deleteAll();
        foreach ($oldItems as $old) {
            $cart = new Cart();
            $cart->product_id = $old->product_id;
            $cart->product_name = $old->product_name;
            $cart->price = $old->price;
            $cart->image = $old->image;
            $cart->quantity = $old->quantity;
            $cart->save();
        }
        return $this->redirect(['checkout']);
    }
}
