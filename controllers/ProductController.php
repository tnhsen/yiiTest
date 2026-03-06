<?php 

namespace app\controllers;

use yii\web\Controller;
use GuzzleHttp\Client;
use app\models\Cart;
use Yii;

class ProductController extends Controller
{

    const API_URL = 'https://fakestoreapi.com/products';

    public function actionIndex()
    {
        $client = new Client();
        $response = $client->request('GET', self::API_URL);
        $products = json_decode($response->getBody()->getContents(), true);

        return $this->render('index', [
            'products' => $products,
            ]);
    }

    public function actionViewDetail($id)
    {
        $clident = new \GuzzleHttp\Client();
        $response = $clident->request('GET', self::API_URL . '/' .$id);
        $product = json_decode($response->getBody()->getContents(), true);

        return $this->render('detail', [
            'product' => $product,
        ]);

    }

}