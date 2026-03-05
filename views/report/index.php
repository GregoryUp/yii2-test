<?php

/** @var yii\web\View $this */
/** @var array $authors */
/** @var int $year */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'ТОП 10 авторов за ' . $year . ' год';
$this->params['breadcrumbs'][] = 'Отчёт';
?>
<div class="report-index">
    <h1>ТОП 10 авторов</h1>
    <p class="text-muted">Авторы, выпустившие больше всего книг за выбранный год.</p>

    <form method="get" class="row g-3 mb-4">
        <div class="col-auto">
            <label class="col-form-label">Год:</label>
        </div>
        <div class="col-auto">
            <?= Html::input('number', 'year', $year, [
                'class' => 'form-control',
                'min' => 1000,
                'max' => date('Y'),
            ]) ?>
        </div>
        <div class="col-auto">
            <?= Html::submitButton('Показать', ['class' => 'btn btn-primary']) ?>
        </div>
    </form>

    <?php if (!empty($authors)): ?>
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Автор</th>
                    <th>Количество книг</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($authors as $i => $author): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <?= Html::a(
                                Html::encode(implode(' ', array_filter([$author['last_name'], $author['first_name'], $author['middle_name']]))),
                                ['/author/view', 'id' => $author['id']]
                            ) ?>
                        </td>
                        <td><?= (int)$author['book_count'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">
            За <?= Html::encode($year) ?> год книги не найдены.
        </div>
    <?php endif; ?>
</div>
