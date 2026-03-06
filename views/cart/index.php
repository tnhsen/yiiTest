<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'My Shopping Cart';
?>

<div class="cart-index">
    <h1><i class="glyphicon glyphicon-shopping-cart"></i> <?= Html::encode($this->title) ?></h1>

    <table class="table table-hover shadow-sm">
        <thead class="thead-dark">
            <tr>
                <th>Product</th>
                <th>Name</th>
                <th class="text-right">Price</th>
                <th class="text-center">Quantity</th>
                <th class="text-right">Subtotal</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= Html::img($item->image, ['width' => '50']) ?></td>
                    <td><?= Html::encode($item->product_name) ?></td>
                    <td class="text-right">$<?= number_format($item->price, 2) ?></td>

                    <td class="text-center" style="width: 150px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-btn">
                                <?= Html::a('-', ['decrease', 'id' => $item->id], ['class' => 'btn btn-default']) ?>
                            </span>
                            <input type="text" class="form-control text-center" value="<?= $item->quantity ?>" readonly>
                            <span class="input-group-btn">
                                <?= Html::a('+', ['increase', 'id' => $item->id], ['class' => 'btn btn-default']) ?>
                            </span>
                        </div>
                    </td>

                    <td class="text-right">$<?= number_format($item->price * $item->quantity, 2) ?></td>

                    <td class="text-center">
                        <?= Html::a('Remove', ['delete', 'id' => $item->id], [
                            'class' => 'btn btn-danger btn-sm',
                            'data-method' => 'post',
                            'data-confirm' => 'Delete this product from cart?',
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="info">
                <td colspan="4" class="text-right"><strong>Total Amount:</strong></td>
                <td class="text-right"><strong>$<?= number_format($totalPrice, 2) ?></strong></td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div class="row" style="margin-top: 20px;">
        <div class="col-md-6">
            <?= Html::a('← Continue Shopping', ['product/index'], ['class' => 'btn btn-default']) ?>
        </div>
        <div class="col-md-6 text-right">
            <?= Html::a('Proceed to Checkout', ['cart/checkout'], [
                'class' => 'btn btn-primary btn-sm',
                'style' => 'font-size: 18px; padding: 10px 30px;'
            ]) ?>
        </div>
    </div>
</div>