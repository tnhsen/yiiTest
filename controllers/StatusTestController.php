<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\StatusTest;
use yii\web\NotFoundHttpException;

class StatusTestController extends Controller
{
    public function actionIndex()
    {
        $items = StatusTest::find()->all();

        return $this->render('index', [
            'items' => $items,
        ]);
    }

    public function actionSave()
    {
        $request = Yii::$app->request;

        if($request->isPost){
            $id = $request->post('id');
            $value = $request->post('value');
            $status = $request->post('status');

            $model = StatusTest::findOne(['id'=>$id]);
            if(!$model){
                $model = new StatusTest();
            }
            $model->value = $value;
            $model->status = $status;

            if($model->save()){
                Yii::$app->session->setFlash('success', 'Save info success');
            }else{
                // Yii::$app->session->setFlash('error', 'Error to save info');
                Yii::$app->session->setFlash('error', 'Error: ' . json_encode($model->getErrors()));
            }
        }
        return $this->redirect(Yii::$app->request->referrer ?: ['status-test/index']);
    }
}