<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'ТОП 10 авторов';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="reports-top-authors">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="year-select">Выберите год:</label>
                <select id="year-select" class="form-control" onchange="changeYear()">
                    <?php for ($i = date('Y'); $i >= 2000; $i--): ?>
                        <option value="<?= $i ?>" <?= $i == $year ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
    </div>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'full_name:text:Автор',
            [
                'attribute' => 'books_count',
                'label' => 'Количество книг',
                'value' => function ($model) {
                    return $model->books_count;
                },
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}',
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        return Html::a('Просмотр', ['/author/view', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']);
                    },
                ],
            ],
        ],
    ]); ?>

    <script>
    function changeYear() {
        var year = document.getElementById('year-select').value;
        window.location.href = '<?= \yii\helpers\Url::to(['/reports/top-authors']) ?>?year=' + year;
    }
    </script>
</div>
