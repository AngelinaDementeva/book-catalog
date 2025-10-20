<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Каталог книг';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-index">
    <div class="jumbotron">
        <h1>Добро пожаловать в каталог книг!</h1>
        <p class="lead">Здесь вы можете найти книги, авторов и подписаться на уведомления о новых книгах.</p>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Книги</h5>
                    <p class="card-text">Просматривайте каталог книг, добавляйте новые книги и редактируйте существующие.</p>
                    <?= Html::a('Перейти к книгам', ['/book/index'], ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Авторы</h5>
                    <p class="card-text">Управляйте авторами книг и подписывайтесь на уведомления о новых книгах.</p>
                    <?= Html::a('Перейти к авторам', ['/author/index'], ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Отчеты</h5>
                    <p class="card-text">Просматривайте отчеты о самых продуктивных авторах.</p>
                    <?= Html::a('Перейти к отчетам', ['/reports/top-authors'], ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (Yii::$app->user->isGuest): ?>
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="alert alert-info">
                <h4>Для гостей</h4>
                <p>Вы можете просматривать книги и авторов, а также подписываться на уведомления о новых книгах.</p>
                <p>Для добавления и редактирования книг необходимо <?= Html::a('войти в систему', ['/site/login']) ?> или <?= Html::a('зарегистрироваться', ['/site/signup']) ?>.</p>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
