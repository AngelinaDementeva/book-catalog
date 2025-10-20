<?php
use yii\helpers\Html;
use yii\grid\GridView;
/* @var $this yii\web\View */
/* @var $searchModel app\models\BookSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
?>
<h1>Книги</h1>

<p><?= Html::a('Добавить книгу', ['create'], ['class' => 'btn btn-success']) ?></p>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        'id',
        'title',
        'publication_year',
        'isbn',
        ['class' => 'yii\\grid\\ActionColumn'],
    ],
]); ?>


