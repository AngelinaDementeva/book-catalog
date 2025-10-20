<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

$this->title = 'Подписка на автора';
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['/author/index']];
$this->params['breadcrumbs'][] = ['label' => $author->full_name, 'url' => ['/author/view', 'id' => $author->id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="subscription-subscribe">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="author-info">
        <h3>Автор: <?= Html::encode($author->full_name) ?></h3>
    </div>

    <p>Подпишитесь на уведомления о новых книгах этого автора. Мы будем отправлять SMS на указанный номер телефона.</p>

    <?php $form = ActiveForm::begin(['id' => 'subscription-form']); ?>

        <?= $form->field($model, 'author_id')->hiddenInput()->label(false) ?>

        <?= $form->field($model, 'phone')->textInput(['placeholder' => '+7XXXXXXXXXX']) ?>

        <div class="form-group">
            <?= Html::submitButton('Подписаться', ['class' => 'btn btn-primary']) ?>
        </div>

    <?php ActiveForm::end(); ?>

    <div class="mt-3">
        <p><small>Подписка бесплатна. Вы можете отписаться в любое время.</small></p>
    </div>
</div>
