<?php

namespace app\controllers;

use Yii;
use app\models\Subscription;
use app\models\Author;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class SubscriptionController extends Controller
{
    public function actionCreate(int $author_id): Response|string
    {
        $author = Author::findOne($author_id);
        if (!$author) {
            throw new NotFoundHttpException('Автор не найден.');
        }

        $model = new Subscription();
        $model->author_id = $author_id;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', "Вы подписались на новые книги автора «{$author->fullName}».");
            return $this->redirect(['/author/view', 'id' => $author_id]);
        }

        return $this->render('create', [
            'model' => $model,
            'author' => $author,
        ]);
    }
}
