<?php

/** @var yii\web\View $this */
/** @var app\models\Subscription $model */
/** @var app\models\Author $author */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Подписка на автора: ' . $author->fullName;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['/author/index']];
$this->params['breadcrumbs'][] = ['label' => $author->fullName, 'url' => ['/author/view', 'id' => $author->id]];
$this->params['breadcrumbs'][] = 'Подписка';
?>
<div class="subscription-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Введите ваш номер телефона, чтобы получать SMS-уведомления о новых книгах автора
        <strong><?= Html::encode($author->fullName) ?></strong>.
    </p>

    <div class="row">
        <div class="col-lg-5">
            <?php $form = ActiveForm::begin(); ?>

            <?= Html::activeHiddenInput($model, 'author_id') ?>

            <?= $form->field($model, 'phone')->textInput([
                'placeholder' => '+79001234567',
                'maxlength' => true,
            ])->hint('Формат: +79001234567') ?>

            <div class="form-group">
                <?= Html::submitButton('Подписаться', ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Назад', ['/author/view', 'id' => $author->id], ['class' => 'btn btn-link']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
