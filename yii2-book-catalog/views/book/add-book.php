<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Добавить книгу';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-add-book">
    <h1><?= Html::encode($this->title) ?></h1>
    <?php $form = ActiveForm::begin(['id' => 'add-book-form']); ?>
        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'published_year')->textInput() ?>
        <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
        <?= $form->field($model, 'image')->textInput(['maxlength' => true]) ?>

        <label>Авторы</label>
        <div id="authors-list">
            <?php foreach ($authors as $i => $author): ?>
                <div class="author-input mb-2 row">
                    <div class="col-md-4"><input type="text" name="authors[<?= $i ?>][family_name]" value="<?= Html::encode($author['family_name'] ?? '') ?>" class="form-control" placeholder="Фамилия"></div>
                    <div class="col-md-4"><input type="text" name="authors[<?= $i ?>][first_name]" value="<?= Html::encode($author['first_name'] ?? '') ?>" class="form-control" placeholder="Имя"></div>
                    <div class="col-md-4"><input type="text" name="authors[<?= $i ?>][patronymic]" value="<?= Html::encode($author['patronymic'] ?? '') ?>" class="form-control" placeholder="Отчество"></div>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="btn btn-secondary mb-3" onclick="addAuthorField()">+</button>

        <div class="form-group">
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
        </div>
    <?php ActiveForm::end(); ?>

    <script>
    function addAuthorField() {
        var list = document.getElementById('authors-list');
        var i = list.children.length;
        var div = document.createElement('div');
        div.className = 'author-input mb-2 row';
        div.innerHTML = '<div class="col-md-4"><input type="text" name="authors['+i+'][family_name]" class="form-control" placeholder="Фамилия"></div>' +
            '<div class="col-md-4"><input type="text" name="authors['+i+'][first_name]" class="form-control" placeholder="Имя"></div>' +
            '<div class="col-md-4"><input type="text" name="authors['+i+'][patronymic]" class="form-control" placeholder="Отчество"></div>';
        list.appendChild(div);
    }
    </script>
</div>
