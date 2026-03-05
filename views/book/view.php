<?php

/** @var yii\web\View $this */
/** @var app\models\Book $model */

use yii\bootstrap5\Html;
use yii\widgets\DetailView;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
        <p>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить эту книгу?',
                    'method' => 'post',
                ],
            ]) ?>
        </p>
    <?php endif; ?>

    <?php if ($model->cover_image): ?>
        <div class="mb-3">
            <?= Html::img(Yii::getAlias('@web/uploads/') . $model->cover_image, [
                'class' => 'img-thumbnail',
                'style' => 'max-height:300px',
                'alt' => $model->title,
            ]) ?>
        </div>
    <?php endif; ?>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'year',
            [
                'label' => 'Авторы',
                'format' => 'raw',
                'value' => function ($model) {
                    $links = [];
                    foreach ($model->authors as $author) {
                        $links[] = Html::a(Html::encode($author->fullName), ['/author/view', 'id' => $author->id]);
                    }
                    return $links ? implode(', ', $links) : '—';
                },
            ],
            'isbn',
            'description:ntext',
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>
</div>
