<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $model app\models\Book */
/* @var $form yii\widgets\ActiveForm */
/* @var $authors app\models\Author[] */
/* @var $selectedAuthors array */
?>

<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

<?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'publication_year')->input('number') ?>
<?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
<?= $form->field($model, 'coverFile')->fileInput() ?>

<?= $form->field($model, 'authors')->checkboxList(
    ArrayHelper::map($authors, 'id', 'full_name'),
    [
        'itemOptions' => function($index, $label, $name, $checked, $value) use ($selectedAuthors) {
            return ['checked' => in_array($value, (array) $selectedAuthors)];
        }
    ]
)->label('Авторы') ?>

<div class="form-group">
    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>


