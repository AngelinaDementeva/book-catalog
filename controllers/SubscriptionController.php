<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Subscription;
use app\models\Author;

class SubscriptionController extends Controller
{
    /**
     * Подписки по телефону на новых авторских книг: гость вводит номер, мы создаём/активируем запись,
     * отписка по id возможна из ссылки на странице автора, уведомления рассылает SmsService.
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionSubscribe()
    {
        // Оформляем подписку: если запись с таким author_id и phone уже есть, просто активируем
        $model = new Subscription();

        if ($model->load(Yii::$app->request->post())) {
            // Проверяем, не существует ли уже такая подписка
            $existingSubscription = Subscription::find()
                ->where(['author_id' => $model->author_id, 'phone' => $model->phone])
                ->one();

            if ($existingSubscription) {
                if ($existingSubscription->is_active) {
                    Yii::$app->session->setFlash('info', 'Вы уже подписаны на этого автора.');
                } else {
                    $existingSubscription->is_active = true;
                    $existingSubscription->save();
                    Yii::$app->session->setFlash('success', 'Подписка активирована.');
                }
            } else {
                $model->is_active = true;
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Подписка успешно оформлена.');
                } else {
                    Yii::$app->session->setFlash('error', 'Ошибка при оформлении подписки.');
                }
            }
            
            return $this->redirect(['author/view', 'id' => $model->author_id]);
        }

        $authorId = Yii::$app->request->get('author_id');
        $author = Author::findOne($authorId);
        
        if (!$author) {
            throw new NotFoundHttpException('Автор не найден.');
        }

        $model->author_id = $authorId;

        return $this->render('subscribe', [
            'model' => $model,
            'author' => $author,
        ]);
    }

    public function actionUnsubscribe($id)
    {
        // Отписка по идентификатору: помечаем подписку неактивной
        $model = $this->findModel($id);
        $authorId = $model->author_id;
        
        $model->is_active = false;
        $model->save();
        
        Yii::$app->session->setFlash('success', 'Подписка отменена.');
        return $this->redirect(['author/view', 'id' => $authorId]);
    }

    protected function findModel($id)
    {
        if (($model = Subscription::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Подписка не найдена.');
    }
}
