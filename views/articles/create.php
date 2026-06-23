<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>

<div class="articles-form">

    <?php $form = ActiveForm::begin([
            'options'=>[
                    'enctype'=>'multipart/form-data'
            ]
    ]); ?>

    <?= $form->field($model,'title')->textInput() ?>

    <?= $form->field($model,'content')->textarea([
            'rows'=>6
    ]) ?>

    <?= $form->field($model,'category_id')->textInput() ?>

    <?= $form->field($model,'imageFile')->fileInput() ?>

    <?= $form->field($model,'pdfFile')->fileInput() ?>

    <div class="form-group">

        <?= Html::submitButton(
                'Save',
                [
                        'class'=>'btn btn-success'
                ]
        ) ?>

    </div>


    <?php ActiveForm::end(); ?>


</div>