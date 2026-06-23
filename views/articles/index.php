<?php

use yii\helpers\Html;

/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'مقالات';
?>
<div class="articles-view container mt-4" dir="rtl">

<div class="container">

    <h1 class="mb-4">
        <?= Html::encode($this->title) ?>
    </h1>

    <div class="row">

        <?php foreach ($dataProvider->models as $article): ?>

            <div class="col-md-4 mb-4">

                <div class="card h-100 shadow-sm">

                    <?php if ($article->image): ?>

                        <img
                                src="<?= Yii::getAlias('@web') . '/uploads/' . $article->image ?>"
                                class="card-img-top"
                                style="height:250px; object-fit:cover;"
                                alt="<?= Html::encode($article->title) ?>"
                        >

                    <?php endif; ?>

                    <div class="card-body">

                        <h5 class="card-title">
                            <?= Html::encode($article->title) ?>
                        </h5>

                        <p class="card-text">

                            <?= Html::encode(
                                    mb_substr($article->content, 0, 120)
                            ) ?>

                            ...

                        </p>

                    </div>

                    <div class="card-footer bg-white border-0">

                        <?= Html::a(
                                'ادامه مطلب',
                                ['view', 'id' => $article->id],
                                ['class' => 'btn btn-primary w-100']
                        ) ?>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>