<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
/* @var $this yii\web\View */
/* @var $model app\models\Author */
?>
<h1><?= Html::encode($model->full_name) ?></h1>

<p>
    <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
    <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
        'class' => 'btn btn-danger',
        'data' => [
            'confirm' => 'Удалить этого автора?',
            'method' => 'post',
        ],
    ]) ?>
</p>

<?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id',
        'full_name',
    ],
]) ?>

<h3>Книги автора</h3>
<ul>
<?php foreach ($model->books as $book): ?>
    <li><?= Html::a(Html::encode($book->title) . ' (' . $book->publication_year . ')', ['book/view', 'id' => $book->id]) ?></li>
<?php endforeach; ?>
</ul>

<h3>Подписка</h3>
<p>
    <?= Html::a('Подписаться', ['/subscription/subscribe', 'author_id' => $model->id], ['class' => 'btn btn-success']) ?>
</p>

<?php if (!empty($model->subscriptions)): ?>
    <h4>Ваши подписки</h4>
    <ul>
        <?php foreach ($model->subscriptions as $subscription): ?>
            <?php if ($subscription->is_active): ?>
                <li>
                    <?= Html::encode($subscription->phone) ?> — активна
                    <?= Html::a('Отписаться', ['/subscription/unsubscribe', 'id' => $subscription->id], [
                        'class' => 'btn btn-link btn-sm',
                        'data' => [
                            'confirm' => 'Отменить подписку?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>


