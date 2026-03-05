<?php

/** @var yii\web\View $this */
/** @var app\models\Book $model */
/** @var app\models\Author[] $authors */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;

$authorList = ArrayHelper::map($authors, 'id', function ($author) {
    return $author->fullName;
});
?>
<div class="book-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'year')->textInput(['type' => 'number', 'min' => 1000, 'max' => date('Y')]) ?>

    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 5]) ?>

    <?= $form->field($model, 'authorIds')->checkboxList($authorList) ?>

    <?= $form->field($model, 'coverFile')->fileInput(['accept' => 'image/*']) ?>

    <?php if ($model->cover_image): ?>
        <div class="mb-3">
            <label>Текущая обложка:</label><br>
            <?= Html::img(Yii::getAlias('@web/uploads/') . $model->cover_image, [
                'class' => 'img-thumbnail',
                'style' => 'max-height:150px',
            ]) ?>
        </div>
    <?php endif; ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
