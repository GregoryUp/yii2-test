<?php

/** @var yii\web\View $this */
/** @var app\models\Author $model */
/** @var app\models\Book[] $books */

use yii\bootstrap5\Html;
use yii\widgets\DetailView;

$this->title = $model->fullName;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (!Yii::$app->user->isGuest): ?>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить этого автора?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>

        <?php if (Yii::$app->user->isGuest): ?>
            <?= Html::a('Подписаться на новые книги', ['/subscription/create', 'author_id' => $model->id], [
                'class' => 'btn btn-outline-primary',
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label' => 'ФИО',
                'value' => $model->fullName,
            ],
            'first_name',
            'last_name',
            'middle_name',
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>

    <h3>Книги автора</h3>
    <?php if (!empty($books)): ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Название</th>
                    <th>Год</th>
                    <th>ISBN</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?= Html::a(Html::encode($book->title), ['/book/view', 'id' => $book->id]) ?></td>
                        <td><?= Html::encode($book->year) ?></td>
                        <td><?= Html::encode($book->isbn) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-muted">У этого автора пока нет книг.</p>
    <?php endif; ?>
</div>
