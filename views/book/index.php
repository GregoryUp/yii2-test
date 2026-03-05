<?php

/** @var yii\web\View $this */
/** @var app\models\BookSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\bootstrap5\Html;
use yii\grid\GridView;

$this->title = 'Книги';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
        <p><?= Html::a('Добавить книгу', ['create'], ['class' => 'btn btn-success']) ?></p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'title',
                'format' => 'raw',
                'value' => function ($model) {
                    return Html::a(Html::encode($model->title), ['view', 'id' => $model->id]);
                },
            ],
            'year',
            'isbn',
            [
                'label' => 'Авторы',
                'attribute' => 'authorName',
                'value' => function ($model) {
                    return $model->authorsString ?: '—';
                },
            ],
            [
                'attribute' => 'cover_image',
                'format' => 'raw',
                'filter' => false,
                'value' => function ($model) {
                    if ($model->cover_image) {
                        return Html::img(Yii::getAlias('@web/uploads/') . $model->cover_image, [
                            'style' => 'max-height:50px',
                        ]);
                    }
                    return '—';
                },
            ],
        ],
    ]); ?>
</div>
