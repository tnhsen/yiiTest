<?php
use yii\helpers\Html;
use app\models\Addresses;
?>

<h1>History</h1>
<table class="table table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>DATE</th>
            <th>RECEIVER</th>
            <th>TOTAL</th>
            <th>ACTION</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
            <?php $address = Addresses::findOne($order->address_id); ?>
            <tr>
                <td>#<?= $order->id ?></td>
                <td><?= date('d/m/Y H:i', strtotime($order->created_at)) ?></td>
                <td><?= Html::encode($address->fullname) ?></td>
                <td>$<?= number_format($order->total_amount, 2) ?></td>
                <td>
                    <?= Html::a('Detail', ['detail', 'id' => $order->id], ['class' => 'btn btn-info btn-sm']) ?>
                    <?= Html::a('Reorder', ['cart/reorder', 'order_id' => $order->id], ['class' => 'btn btn-primary btn-sm']) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>