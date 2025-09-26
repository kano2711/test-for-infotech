<?php
use yii\helpers\Html;

$this->title = 'Мои книги';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-my-books">
    <h1><?= Html::encode($this->title) ?></h1>
    <?php if (empty($books)): ?>
        <p>У вас пока нет добавленных книг.</p>
    <?php else: ?>
        <div class="row">
            <?php foreach ($books as $book): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <?php if ($book->image): ?>
                            <img src="<?= Html::encode($book->image) ?>" class="card-img-top" alt="<?= Html::encode($book->title) ?>">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= Html::encode($book->title) ?></h5>
                            <p class="card-text"><?= Html::encode($book->description) ?></p>
                            <p><b>Авторы:</b> <?= Html::encode($book->getAuthorsNames()) ?></p>
                            <p><b>Год издания:</b> <?= Html::encode($book->published_year) ?></p>
                            <p><b>Дата добавления:</b> <?= Html::encode($book->created_at ?? '') ?></p>
                            <?= Html::a('Редактировать', ['book/edit-book', 'id' => $book->id], ['class' => 'btn btn-primary']) ?>
                            <?= Html::button('Удалить', [
                                'class' => 'btn btn-danger',
                                'onclick' => 'deleteBook(' . $book->id . ');'
                            ]) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<script>
function deleteBook(bookId) {
    if (!confirm('Вы уверены, что хотите удалить книгу?')) return;
    fetch('index.php?r=site/delete-book&id=' + bookId, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            alert('Ошибка при удалении книги');
        }
    });
}
</script>
</div>
