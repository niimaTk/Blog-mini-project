<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var app\models\Articles $model */

$this->title = $model->title;

?>

<div class="articles-view container mt-4" dir="rtl">

    <h1><?= Html::encode($model->title) ?></h1>

    <hr style="height:4px;border-width:0;color:black;background-color:#3697b6">

    <div class="mb-3">
        <strong>نویسنده:</strong>
        <?= Html::encode($model->author->username) ?>
    </div>

    <div class="mb-3">
        <strong>دسته بندی:</strong>
        <?= Html::encode($model->category->title) ?>
    </div>

    <div class="mb-3">
        <strong>تاریخ انتشار:</strong>
        <?= Html::encode($model->created_at) ?>
    </div>

    <hr style="height:4px;border-width:0;color:black;background-color:#3697b6">

    <?php if ($model->image): ?>

        <div class="mb-4 text-center">

            <img
                    src="<?= Yii::getAlias('@web') . '/uploads/' . $model->image ?>"
                    class="img-fluid rounded"
                    style="max-width:600px;"
                    alt="<?= Html::encode($model->title) ?>"
            >

        </div>

    <?php endif; ?>

    <hr style="height:4px;border-width:0;color:black;background-color:#3697b6">

    <div class="article-content">
        <?= nl2br(Html::encode($model->content)) ?>
    </div>

    <hr>

    <div class="my-4">
        <?= Html::a(
                'افزودن به علاقه مندی',
                ['favorites/add-favorite', 'id' => $model->id],
                ['class' => "btn btn-outline-danger"]
        ) ?>
    </div>

    <?php if ($model->pdf_file): ?>

        <?php
        $pdfUrl = Yii::getAlias('@web') . '/uploads/' . $model->pdf_file;
        ?>

        <div class="card my-4">
            <div class="card-body text-center">

                <h4 class="mb-3">فایل PDF مقاله</h4>

                <?= Html::a(
                        'دانلود فایل PDF',
                        $pdfUrl,
                        [
                                'class' => "btn btn-outline-dark",
                                'download' => true,
                        ]
                ) ?>

            </div>
        </div>

    <?php endif; ?>

    <hr>

    <h3>نظرات کاربران</h3>

    <?php if ($model->comments): ?>

        <?php foreach ($model->comments as $comment): ?>

            <div class="card mb-2 " style="max-width:400px;">
                <div class="card-body py-2 px-3">

                    <strong class="d-block mb-1">
                        <?= Html::encode($comment->user->username) ?>
                    </strong>

                    <small>
                        <?= Html::encode($comment->comment) ?>
                    </small>

                </div>
            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>هنوز نظری ثبت نشده است.</p>

    <?php endif; ?>

    <hr style="height:4px;border-width:0;color:black;background-color:#3697b6">

    <h3>ثبت نظر</h3>

    <?php $form = ActiveForm::begin([
            'action' => ['articles/add-comment', 'id' => $model->id],
            'method' => 'post',
    ]); ?>

    <?= $form->field($commentModel, 'comment')
            ->textarea([
                    'rows' => 4,
                    'placeholder' => 'نظر خود را بنویسید...'
            ]) ?>

    <div class="form-group mt-3">
        <?= Html::submitButton(
                'ثبت نظر',
                ['class' => 'btn btn-primary']
        ) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <?php
    $canUpdate =
            Yii::$app->user->can('updatePost') ||
            Yii::$app->user->can('updateOwnPost', ['article' => $model]);

    $canDelete = Yii::$app->user->can('deletePost');
    ?>

    <?php if ($canUpdate || $canDelete): ?>
        <div class="my-3">

            <?php if ($canUpdate): ?>
                <?= Html::a(
                        'ویرایش مقاله',
                        ['update', 'id' => $model->id],
                        ['class' => "btn btn-outline-primary"]
                ) ?>
            <?php endif; ?>

            <?php if ($canDelete): ?>
                <?= Html::a(
                        'حذف مقاله',
                        ['delete', 'id' => $model->id],
                        [
                                'class' => "btn btn-outline-danger",
                                'data' => [
                                        'confirm' => 'آیا از حذف این مقاله مطمئن هستید؟',
                                        'method' => 'post',
                                ],
                        ]
                ) ?>
            <?php endif; ?>

        </div>
    <?php endif; ?>

</div>