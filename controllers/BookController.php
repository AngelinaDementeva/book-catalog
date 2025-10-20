<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use app\models\Book;
use app\models\BookSearch;
use app\models\Author;
use app\models\BookAuthor;
use yii\web\UploadedFile;

class BookController extends Controller
{
    /**
     * CRUD для книг: листинг, просмотр, создание/редактирование с обложкой и авторами,
     * удаление с очисткой файла обложки (логика в модели Book).
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['?', '@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        // Поиск и список книг с фильтрами
        $searchModel = new BookSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        // Создание книги: сохраняем модель, загружаем обложку, привязываем авторов
        $model = new Book();
        $selectedAuthors = [];

        if ($model->load(Yii::$app->request->post())) {
            $model->coverFile = UploadedFile::getInstance($model, 'coverFile');
            
            if ($model->save()) {
                $model->upload();
                
                // Сохраняем связи с авторами
                $selectedAuthors = Yii::$app->request->post('Book')['authors'] ?? [];
                $this->saveBookAuthors($model->id, $selectedAuthors);
                
                Yii::$app->session->setFlash('success', 'Книга успешно создана.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'authors' => Author::find()->all(),
            'selectedAuthors' => $selectedAuthors,
        ]);
    }

    public function actionUpdate($id)
    {
        // Редактирование книги: можно сменить обложку и состав авторов
        $model = $this->findModel($id);
        $selectedAuthors = $model->getAuthors()->select('id')->column();

        if ($model->load(Yii::$app->request->post())) {
            $model->coverFile = UploadedFile::getInstance($model, 'coverFile');
            
            if ($model->save()) {
                $model->upload();
                
                // Обновляем связи с авторами
                $selectedAuthors = Yii::$app->request->post('Book')['authors'] ?? [];
                $this->saveBookAuthors($model->id, $selectedAuthors);
                
                Yii::$app->session->setFlash('success', 'Книга успешно обновлена.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'authors' => Author::find()->all(),
            'selectedAuthors' => $selectedAuthors,
        ]);
    }

    public function actionDelete($id)
    {
        // Удаляем запись, обложка удалится в beforeDelete модели Book
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Книга успешно удалена.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Book::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Книга не найдена.');
    }

    protected function saveBookAuthors($bookId, $authorIds)
    {
        // Пересобираем связи книга—автор: удаляем старые, записываем новые
        BookAuthor::deleteAll(['book_id' => $bookId]);
        
        // Создаем новые связи
        foreach ($authorIds as $authorId) {
            $bookAuthor = new BookAuthor();
            $bookAuthor->book_id = $bookId;
            $bookAuthor->author_id = $authorId;
            $bookAuthor->save();
        }
    }
}
