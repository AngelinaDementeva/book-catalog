<?php
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\models\Book */
/* @var $authors app\models\Author[] */
/* @var $selectedAuthors array */
?>
<h1>Новая книга</h1>

<?= $this->render('_form', [
    'model' => $model,
    'authors' => $authors,
    'selectedAuthors' => $selectedAuthors,
]) ?>


