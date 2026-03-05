<?php

/** @var yii\web\View $this */

use yii\bootstrap5\Html;

$this->title = Yii::$app->name;
?>
<div class="site-index">
    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Каталог книг</h1>
        <p class="lead">Каталог книг с возможностью управления авторами и подпиской на новинки.</p>
        <p>
            <?= Html::a('Книги', ['/book/index'], ['class' => 'btn btn-lg btn-primary me-2']) ?>
            <?= Html::a('Авторы', ['/author/index'], ['class' => 'btn btn-lg btn-outline-secondary me-2']) ?>
            <?= Html::a('Отчёт — ТОП 10 авторов', ['/report/index'], ['class' => 'btn btn-lg btn-outline-info']) ?>
        </p>
    </div>

    <?php if (Yii::$app->user->isGuest): ?>
        <div class="text-center">
            <p class="text-muted">
                Для добавления и редактирования книг необходимо
                <?= Html::a('войти', ['/site/login']) ?> или
                <?= Html::a('зарегистрироваться', ['/site/signup']) ?>.
            </p>
            <p class="text-muted">Гости могут просматривать каталог и подписываться на авторов.</p>
        </div>
    <?php endif; ?>
</div>
