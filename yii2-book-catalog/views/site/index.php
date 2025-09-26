
<?php
use yii\widgets\ListView;
use yii\helpers\Html;

$this->title = 'Каталог книг';
?>
<div class="site-index">
    <h1><?= Html::encode($this->title) ?></h1>
    <div class="mb-3">
        <?php
        $isGuestUser = Yii::$app->user->isGuest && Yii::$app->request->cookies->getValue('guest_id') !== null;
        ?>
        <?php if (!Yii::$app->user->isGuest && !$isGuestUser): ?>
            <?= Html::a('Добавить книгу', ['book/add-book'], ['class' => 'btn btn-success']) ?>
            <?= Html::a('Мои книги (редактировать)', ['book/my-books'], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
    </div>
    <div class="book-list">
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'itemOptions' => ['class' => 'book-block mb-4 p-3 border rounded shadow-sm'],
            'layout' => "{items}\n{pager}",
            'itemView' => function ($model, $key, $index, $widget) {
                /** @var $model app\models\Book */
                $authors = $model->authors;
                $isGuestUser = Yii::$app->user->isGuest && Yii::$app->request->cookies->getValue('guest_id') !== null;
                $authorsList = '';
                if ($authors) {
                    $authorsList = implode(', ', array_map(function($a) use ($isGuestUser, $model) {
                        $authorHtml = Html::encode($a->fullName);
                        // if ($isGuestUser) {
                            $authorHtml .= ' ' . Html::button('Подписаться', [
                                'class' => 'btn btn-outline-success btn-sm',
                                'onclick' => 'subscribeAuthor(' . $a->id . ',' . $model->id . ');'
                            ]);
                        // }
                        return $authorHtml;
                    }, $authors));
                }
                return '<div class="row align-items-center">
                    <div class="col-md-2">'
                        . ($model->image ? Html::img($model->image, ['class' => 'img-fluid', 'alt' => $model->title]) : '<div class="bg-light text-center p-4">Нет фото</div>') .
                    '</div>
                    <div class="col-md-10">
                        <h4>' . Html::encode($model->title) . '</h4>
                        <div><b>Авторы:</b> ' . $authorsList . '</div>
                        <div><b>Год издания:</b> ' . Html::encode($model->published_year) . '</div>
                        <div><b>Дата добавления:</b> ' . Html::encode($model->created_at ?? '') . '</div>
                        <div class="mt-2">' . Html::encode($model->description) . '</div>
                    </div>
                </div>';
            },
        ]) ?>
    </div>
<script>
function subscribeAuthor(authorId, bookId) {

    const guestId = getCookie('guest_id');
    
    // Если нет куки - запускаем процесс авторизации
    if (!guestId) {
        handleGuestAuth(() => subscribeAuthor(authorId, bookId));
        return;
    }

    // Если есть кука - выполняем подписку
    if (!confirm('Подписаться на автора?')) return;
    
    fetch('index.php?r=guest/subscribe-author', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({author_id: authorId})
    })
    .then(handleResponse)
    .then(data => {
        if (data.success) {
            alert('Подписка оформлена!');
        } else {
            alert(data.error || 'Ошибка подписки');
        }
    })
    .catch(error => console.error('Error:', error));
}

// Обработка авторизации гостя
function handleGuestAuth(retryCallback) {
    const phone = prompt('Введите ваш телефон для подписки:');
    if (!phone) return;

    fetch('index.php?r=guest/guest-login', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({Guest: {phone: phone}})
    })
    .then(handleResponse)
    .then(data => {
        if (data.success) {
            // После успешной авторизации повторяем исходный запрос
            retryCallback();
        } else {
            alert('Ошибка: ' + (data.errors?.phone?.[0] || 'Неизвестная ошибка'));
        }
    });
}


function handleResponse(response) {
    if (response.status === 403) {
        // Обработка устаревших кук
        document.cookie = 'guest_id=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
        return {success: false, error: 'Сессия устарела'};
    }
    return response.json();
}

// Получение куки по имени
function getCookie(name) {
    const value = `; ${document.cookie}`;
    const parts = value.split(`; ${name}=`);
    return parts.length === 2 ? parts.pop().split(';').shift() : null;
}

</script>
</div>
