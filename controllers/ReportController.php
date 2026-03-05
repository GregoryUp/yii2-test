<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Author;

class ReportController extends Controller
{
    public function actionIndex(): string
    {
        $year = (int)Yii::$app->request->get('year', date('Y'));

        $authors = Author::find()
            ->select([
                '{{%author}}.*',
                'COUNT({{%book_author}}.book_id) AS book_count',
            ])
            ->innerJoin('{{%book_author}}', '{{%author}}.id = {{%book_author}}.author_id')
            ->innerJoin('{{%book}}', '{{%book}}.id = {{%book_author}}.book_id AND {{%book}}.year = :year', [':year' => $year])
            ->groupBy('{{%author}}.id')
            ->orderBy(['book_count' => SORT_DESC])
            ->limit(10)
            ->asArray()
            ->all();

        return $this->render('index', [
            'authors' => $authors,
            'year' => $year,
        ]);
    }
}
