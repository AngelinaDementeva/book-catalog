<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
/* @var $this yii\web\View */
/* @var $model app\models\Book */
?>
<h1><?= Html::encode($model->title) ?></h1>

<p>
    <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
    <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
        'class' => 'btn btn-danger',
        'data' => [
            'confirm' => 'Удалить эту книгу?',
            'method' => 'post',
        ],
    ]) ?>
</p>

<?php if ($model->cover_image): ?>
    <p><img src="<?= Html::encode($model->getCoverUrl()) ?>" alt="cover" style="max-width:200px"></p>
<?php endif; ?>

<?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id',
        'title',
        'publication_year',
        'isbn',
        'description:ntext',
    ],
]) ?>

<h3>Авторы</h3>
<ul>
<?php foreach ($model->authors as $author): ?>
    <li><?= Html::a(Html::encode($author->full_name), ['author/view', 'id' => $author->id]) ?></li>
<?php endforeach; ?>
</ul>


