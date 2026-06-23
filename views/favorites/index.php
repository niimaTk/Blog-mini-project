<?php

use yii\helpers\Html;

/** @var app\models\Favorites[] $favorites */

$this->title = 'علاقه‌مندی‌های من';
?>

<div class="favorites-index" dir="rtl">

    <h1><?= Html::encode($this->title) ?></h1>

    <hr style="height:4px;border-width:0;color:black;background-color:#151212">

    <?php if (empty($favorites)): ?>

        <div class="alert alert-info">
            هنوز مقاله‌ای به علاقه‌مندی‌های خود اضافه نکرده‌اید.
        </div>

    <?php else: ?>

        <div class="row">

            <?php foreach ($favorites as $favorite): ?>

                <div class="col-md-4 mb-4">

                    <div class="card h-100 shadow-sm">

                        <?php if ($favorite->article->image): ?>

                            <img
                                    src="<?= Yii::getAlias('@web') . '/uploads/' . $favorite->article->image ?>"
                                    class="card-img-top"
                                    style="height:250px; object-fit:cover;"
                                    alt="<?= Html::encode($favorite->article->title) ?>"
                            >

                        <?php endif; ?>

                        <div class="card-body">

                            <h5 class="card-title">

                                <?= Html::a(
                                        Html::encode($favorite->article->title),
                                        [
                                                '/articles/view',
                                                'id' => $favorite->article_id
                                        ],
                                        [
                                                'style' => 'text-decoration:none;'
                                        ]
                                ) ?>

                            </h5>

                            <p class="card-text">

                                <?= Html::encode(
                                        mb_substr(
                                                $favorite->article->content,
                                                0,
                                                120
                                        )
                                ) ?>

                                ...

                            </p>

                        </div>

                        <div class="card-footer bg-white border-0">

                            <?= Html::a(
                                    'مشاهده مقاله',
                                    [
                                            '/articles/view',
                                            'id' => $favorite->article_id
                                    ],
                                    [
                                            'class' => 'btn btn-primary w-100 mb-2'
                                    ]
                            ) ?>

                            <?= Html::a(
                                    'حذف از علاقه‌مندی',
                                    [
                                            'delete',
                                            'id' => $favorite->id
                                    ],
                                    [
                                            'class' => 'btn btn-danger w-100',
                                            'data' => [
                                                    'confirm' => 'آیا مطمئن هستید؟',
                                                    'method' => 'post',
                                            ],
                                    ]
                            ) ?>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>