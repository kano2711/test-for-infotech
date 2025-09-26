<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'TOP-10 авторов по количеству книг';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="top-authors-report">
    <h1><?= Html::encode($this->title) ?></h1>

    <!-- Форма фильтрации -->
    <div class="report-filter" style="margin-bottom: 20px;">
        <?php $form = \yii\widgets\ActiveForm::begin([
            'method' => 'get',
            'action' => ['top-authors-report'],
        ]); ?>
        
        <div class="row">
            <div class="col-md-4">
                <label>Год публикации:</label>
                <?= Html::dropDownList('year', $selectedYear, array_combine($availableYears, $availableYears), [
                    'class' => 'form-control',
                    'prompt' => 'Выберите год'
                ]) ?>
            </div>
            <div class="col-md-4" style="margin-top: 25px;">
                <?= Html::submitButton('Показать', ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Скачать PDF', Url::current(['download' => 'pdf']), [
                    'class' => 'btn btn-success',
                    'target' => '_blank'
                ]) ?>
            </div>
        </div>
        
        <?php \yii\widgets\ActiveForm::end(); ?>
    </div>

    <!-- Результаты -->
    <?php if (empty($topAuthors)): ?>
        <div class="alert alert-info">
            <?php if ($selectedYear): ?>
                За <?= $selectedYear ?> год книги не найдены.
            <?php else: ?>
                Выберите год для отображения отчета.
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="report-results">
            <h3>TOP-10 авторов за <?= $selectedYear ?> год</h3>
            
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th class="number">#</th>
                        <th>Автор</th>
                        <th>Количество книг</th>
                        <th>Книги</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($topAuthors as $index => $author): ?>
                    <tr>
                        <td class="number"><?= $index + 1 ?></td>
                        <td>
                            <strong><?= Html::encode($author->getFullName()) ?></strong>
                        </td>
                        <td>
                            <span class="badge badge-primary"><?= $author->getBooks()->where(['published_year' => $selectedYear])->count() ?></span>
                        </td>
                        <td>
                            <?php 
                            $books = $author->getBooks()
                                ->where(['published_year' => $selectedYear])
                                ->select('title')
                                ->column();
                            echo Html::encode(implode(', ', $books));
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="text-center">
                <?= Html::a('Скачать PDF версию', Url::current(['download' => 'pdf']), [
                    'class' => 'btn btn-success btn-lg',
                    'target' => '_blank'
                ]) ?>
            </div>
        </div>
    <?php endif; ?>
</div>