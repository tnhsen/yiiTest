<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>

<div class="product-index">
    <div class="row">
        <?php foreach ($products as $product): ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="<?= Html::encode($product['image']) ?>" class="card-img-top p-3" style="height: 200px; object-fit: contain;">
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title" style="height: 3em; overflow: hidden;"><?= Html::encode($product['title']) ?></h6>
                        <p class="text-primary font-weight-bold">$<?= Html::encode($product['price']) ?></p>
                        
                        <div class="mt-auto">
                            <?= Html::a('View Detail', ['product/view-detail', 'id' => $product['id']], [
                                'class' => 'btn btn-outline-info btn-block btn-sm mb-2'
                            ]) ?>

                            <?= Html::beginForm(['cart/add'], 'post') ?>
                                <?= Html::hiddenInput('product_id', $product['id']) ?>
                                <?= Html::hiddenInput('title', $product['title']) ?>
                                <?= Html::hiddenInput('price', $product['price']) ?>
                                <?= Html::hiddenInput('image', $product['image']) ?>
                                
                                <button type="submit" class="btn btn-success btn-block btn-sm">
                                    <i class="glyphicon glyphicon-shopping-cart"></i> Add to Cart
                                </button>
                            <?= Html::endForm() ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>