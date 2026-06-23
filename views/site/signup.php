<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\models\SignupForm $model */

$this->title = 'ثبت نام';
?>

<div class="site-signup" dir="rtl">
    <h1>ثبت نام</h1>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'username')->textInput()->label('نام کاربری') ?>

    <?= $form->field($model, 'password')->passwordInput()->label('رمز عبور') ?>

    <div class="form-group">
        <?= Html::submitButton('ثبت نام', ['class' => 'btn btn-outline-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>