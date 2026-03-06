<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
?>

<div class="checkout-container">
    <h1>Checkout</h1>
    <div class="row">
        <div class="col-md-7">
            <h3>Choose from old addresses</h3>
            <div class="list-group" style="max-height: 200px; overflow-y: auto; margin-bottom: 20px;">
                <?php if (!empty($oldAddresses)): ?>
                    <?php foreach ($oldAddresses as $addr): ?>
                        <a href="#" class="list-group-item old-address-item" 
                           data-fullname="<?= Html::encode($addr->fullname) ?>"
                           data-detail="<?= Html::encode($addr->address_detail) ?>"
                           data-phone="<?= Html::encode($addr->phone) ?>">
                            <strong><?= Html::encode($addr->fullname) ?></strong> (<?= Html::encode($addr->phone) ?>)<br>
                            <small class="text-muted"><?= Html::encode($addr->address_detail) ?></small>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">You have no addresses</p>
                <?php endif; ?>
            </div>

            <hr>

            <h3>Addresses</h3>
            <?php $form = ActiveForm::begin(['id' => 'address-form']); ?>
                <?= $form->field($addressModel, 'fullname')->textInput(['id' => 'addr-fullname']) ?>
                <?= $form->field($addressModel, 'address_detail')->textarea(['id' => 'addr-detail', 'rows' => 3]) ?>
                <?= $form->field($addressModel, 'phone')->textInput(['id' => 'addr-phone']) ?>
                
                <div class="form-group">
                    <?= Html::submitButton('Confirm order', ['class' => 'btn btn-success btn-lg']) ?>
                </div>
            <?php ActiveForm::end(); ?>
        </div>

        <div class="col-md-5">
            </div>
    </div>
</div>

<script>
document.querySelectorAll('.old-address-item').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('addr-fullname').value = this.dataset.fullname;
        document.getElementById('addr-detail').value = this.dataset.detail;
        document.getElementById('addr-phone').value = this.dataset.phone;
        
        document.querySelectorAll('.old-address-item').forEach(i => i.classList.remove('active'));
        this.classList.add('active');
    });
});
</script>