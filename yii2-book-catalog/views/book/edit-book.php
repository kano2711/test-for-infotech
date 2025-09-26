<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Редактировать книгу';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-edit-book">
    <h1><?= Html::encode($this->title) ?></h1>
    <?php $form = ActiveForm::begin(['id' => 'edit-book-form']); ?>
        <?= $form->field($book, 'title')->textInput(['maxlength' => true]) ?>
        <?= $form->field($book, 'published_year')->textInput() ?>
        <?= $form->field($book, 'isbn')->textInput(['maxlength' => true]) ?>
        <?= $form->field($book, 'description')->textarea(['rows' => 4]) ?>
        <?= $form->field($book, 'image')->textInput(['maxlength' => true]) ?>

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
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
            <?= Html::button('Удалить книгу', [
                'class' => 'btn btn-danger',
                'onclick' => 'deleteBook(' . $book->id . ');'
            ]) ?>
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

    function deleteBook(bookId) {
        if (!confirm('Вы уверены, что хотите удалить книгу?')) return;
        fetch('/site/delete-book?id=' + bookId, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = '/site/my-books';
            } else {
                alert('Ошибка при удалении книги');
            }
        });
    }
    </script>
</div>
