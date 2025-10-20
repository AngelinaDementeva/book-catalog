<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\data\ActiveDataProvider;
use app\models\Author;

class ReportsController extends Controller
{
    public function actionTopAuthors()
    {
        $year = Yii::$app->request->get('year', date('Y'));
        
        $query = Author::find()
            ->select([
                'authors.*',
                'COUNT(books.id) as books_count'
            ])
            ->joinWith('books')
            ->where(['books.publication_year' => $year])
            ->groupBy('authors.id')
            ->orderBy(['books_count' => SORT_DESC])
            ->limit(10);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => false,
        ]);

        return $this->render('top-authors', [
            'dataProvider' => $dataProvider,
            'year' => $year,
        ]);
    }
}
