<?php
use yii\helpers\Html;

?>
<div class="pdf-report">
    <div class="header">
        <h1>TOP-10 авторов по количеству книг</h1>
        <h2>За <?= $year ?> год</h2>
        <p>Дата формирования отчета: <?= date('d.m.Y H:i') ?></p>
    </div>

    <?php if (empty($authors)): ?>
        <p>За выбранный год книги не найдены.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 35%;">Автор</th>
                    <th style="width: 15%;">Количество книг</th>
                    <th style="width: 45%;">Список книг</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($authors as $index => $author): ?>
                <tr>
                    <td style="text-align: center;"><?= $index + 1 ?></td>
                    <td><strong><?= Html::encode($author->getFullName()) ?></strong></td>
                    <td style="text-align: center;"><?= $author->getBooks()->where(['published_year' => $year])->count() ?></td>
                    <td>
                        <?php 
                        $books = $author->getBooks()
                            ->where(['published_year' => $year])
                            ->select('title')
                            ->column();
                        echo Html::encode(implode(', ', array_slice($books, 0, 5)));
                        if (count($books) > 5) {
                            echo '... (и еще ' . (count($books) - 5) . ')';
                        }
                        ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>