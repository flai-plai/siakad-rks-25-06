<?php

use app\models\StudyPrograms;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\SearchStudyPrograms $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Study Programs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="study-programs-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Study Programs', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            'code',
            'name',
            'created_at',
            'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, StudyPrograms $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
