<?php

use yii\helpers\Html;
?>

<div class="product-detail">
    <p><?= Html::a('← Back to Products', ['index'], ['class' => 'btn btn-default']) ?></p>

    <div class="row">
        <div class="col-md-4">
            <?= Html::img($product['image'], ['class' => 'img-responsive', 'style' => 'width:100%']) ?>
        </div>
        <div class="col-md-8">
            <h1><?= Html::encode($product['title']) ?></h1>
            <p class="label label-info"><?= Html::encode($product['category']) ?></p>
            <h3 class="text-danger">$<?= Html::encode($product['price']) ?></h3>
            <hr>
            <p><?= Html::encode($product['description']) ?></p>

            <?= \yii\helpers\Html::beginForm(['cart/add'], 'post') ?>
                <?= \yii\helpers\Html::hiddenInput('product_id', $product['id']) ?>
                <?= \yii\helpers\Html::hiddenInput('title', $product['title']) ?>
                <?= \yii\helpers\Html::hiddenInput('price', $product['price']) ?>
                <?= \yii\helpers\Html::hiddenInput('image', $product['image']) ?>

                <button type="submit" class="btn btn-success btn-lg">Add to Cart</button>
            <?= \yii\helpers\Html::endForm() ?>
        </div>
    </div>
</div>