<?php
/* @var $this yii\web\View */
/* @var $model app\models\Book */
/* @var $authors app\models\Author[] */
/* @var $selectedAuthors array */
?>
<h1>Редактировать книгу</h1>

<?= $this->render('_form', [
    'model' => $model,
    'authors' => $authors,
    'selectedAuthors' => $selectedAuthors,
]) ?>


