<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Status Management';
?>

<div class="status-index">
    <h3><?= Html::encode($this->title) ?></h3>

    <table class="table table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Value</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr class="item-row" style="cursor: pointer;"
                    data-id="<?= Html::encode($item->id) ?>"
                    data-value="<?= Html::encode($item->value) ?>"
                    data-status="<?= Html::encode($item->status) ?>">
                    <td><?= Html::encode($item->value) ?></td>
                    <td>
                        <?php if (!empty($item->status)): ?>
                            <span class="badge bg-success"><?= Html::encode($item->status) ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm <?= !empty($item->status) ? 'btn-success' : 'btn-outline-primary' ?> select-btn">Select</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <hr>

    <div class="card mb-3 border-dark">
        <div class="card-body">
            <h4 class="card-title text-dark">Edit Data</h4>
            <?php $form1 = ActiveForm::begin(['action' => ['status-test/save']]); ?>
            <?= Html::hiddenInput('id', '', ['class' => 'id-value']) ?>
            <div class="row">
                <div class="col-md-5">
                    <?= Html::textInput('value', '', ['id' => 'input-value', 'class' => 'form-control', 'placeholder' => 'Value', 'required' => true]) ?>
                </div>
                <div class="col-md-5">
                    <?= Html::textInput('status', '', ['id' => 'input-status', 'class' => 'form-control', 'placeholder' => 'Status']) ?>
                </div>
                <div class="col-md-2">
                    <?= Html::submitButton('Save Edit', ['class' => 'btn btn-primary w-100']) ?>
                </div>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>

    <div class="card mb-3 border-dark">
        <div class="card-body">
            <h6 class="card-title text-dark">Add Email</h6>
            <?php $form2 = ActiveForm::begin(['action' => ['status-test/save']]); ?>
            <div class="row">
                <div class="col-md-5">
                    <?= Html::input('email', 'value', '', ['class' => 'form-control', 'placeholder' => 'Enter Email', 'required' => true]) ?>
                </div>
                <div class="col-md-5">
                    <?= Html::textInput('status', '', ['class' => 'form-control', 'placeholder' => 'Status']) ?>
                </div>
                <div class="col-md-2">
                    <?= Html::submitButton('Submit Email', ['class' => 'btn btn-info text-white w-100']) ?>
                </div>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>

    <div class="card mb-3 border-dark">
        <div class="card-body">
            <h6 class="card-title text-dark">Add Phone</h6>
            <?php $form3 = ActiveForm::begin(['action' => ['status-test/save']]); ?>
            <div class="row">
                <div class="col-md-5">
                    <?= Html::textInput('value', '', [
                        'class' => 'form-control',
                        'placeholder' => 'Ex. 0812345678 or 021234567',
                        'pattern'=>'0[0-9]{1,2}-?[0-9]{3}-?[0-9]{3,4}',
                        'title' => 'please enter the right number',
                        'required' => true
                    ]) ?>
                </div>
                <div class="col-md-5">
                    <?= Html::textInput('status', '', ['class' => 'form-control', 'placeholder' => 'Status']) ?>
                </div>
                <div class="col-md-2">
                    <?= Html::submitButton('Submit Phone', ['class' => 'btn btn-success w-100']) ?>
                </div>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<?php
$script = <<< JS
    $('.item-row, .select-btn').on('click', function() {
        var row = $(this).closest('tr');
        var id = row.data('id');
        var value = row.data('value').toString().trim();
        var status = row.data('status').toString().trim();
        
        $('.id-value').val(id);

        $('#input-value').val(value);
        $('#input-status').val(status);
        
        $('.item-row').removeClass('table-primary');
        row.addClass('table-primary');
    });
JS;
$this->registerJs($script);
?>