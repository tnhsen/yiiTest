<?php
use yii\helpers\Html;
?>

<div class="order-detail">
    <div class="row">
        <div class="col-md-8">
            <h3>Detail of orderId#<?= Html::encode($order->id) ?></h3>
        </div>
        <div class="col-md-4 text-right">
            <?= Html::a('<i class="glyphicon glyphicon-refresh"></i> Reorder', 
                ['cart/reorder', 'order_id' => $order->id], 
                [
                    'class' => 'btn btn-primary',
                    'data-confirm' => 'These product will add to cart. Do you want to proceed?',
                    'data-method' => 'post',
                ]) 
            ?>
        </div>
    </div>

    <div class="well" style="margin-top: 20px;">
        <strong>Receiver:</strong> <?= Html::encode($address->fullname) ?> <br>
        <strong>Phone:</strong> <?= Html::encode($address->phone) ?> <br>
        <strong>Address:</strong> <?= Html::encode($address->address_detail) ?>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr class="active">
                <th>Product</th>
                <th class="text-right">Price</th>
                <th class="text-center">Quantity</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td>
                    <?= Html::img($item->image, ['width' => '30', 'style' => 'margin-right:10px']) ?>
                    <?= Html::encode($item->product_name) ?>
                </td>
                <td class="text-right">$<?= number_format($item->price, 2) ?></td>
                <td class="text-center"><?= $item->quantity ?></td>
                <td class="text-right">$<?= number_format($item->price * $item->quantity, 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="warning">
                <td colspan="3" class="text-right"><strong>Total amount:</strong></td>
                <td class="text-right"><strong>$<?= number_format($order->total_amount, 2) ?></strong></td>
            </tr>
        </tfoot>
    </table>

    <p>
        <?= Html::a('← Back to history', ['history'], ['class' => 'btn btn-default']) ?>
    </p>
</div>