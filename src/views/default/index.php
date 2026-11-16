<?php

use Ua0leg\Yii2ActionLog\models\ActionLog;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Json;

/* @var $this yii\web\View */
/* @var $searchModel Ua0leg\Yii2ActionLog\models\ActionLogSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Action Log';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="action-log-index">

    <p>
        <?= Html::a('Statistics', ['stat'], ['class' => 'btn btn-outline-primary btn-sm']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel'  => $searchModel,
        'columns'      => [
            [
                'attribute' => 'id',
                'format'    => 'raw',
                'value'     => static function (ActionLog $model) {
                    return Html::a($model->num, ['view', 'id' => $model->id]);
                },
                'headerOptions' => ['style' => 'width:60px'],
            ],
            'table_name',
            [
                'attribute' => 'id_model',
                'value'     => static function (ActionLog $model) {
                    return $model->id_model ? $model->actionModelLabel : '';
                },
            ],
            [
                'attribute' => 'id_user',
                'format'    => 'raw',
                'value'     => static function (ActionLog $model) {
                    if (!$model->id_user) {
                        return '';
                    }
                    $label = $model->getUserLabel();
                    $idSuffix = '#' . (int) $model->id_user;
                    if ($label === '' || $label === $idSuffix) {
                        return Html::encode($idSuffix);
                    }

                    return Html::encode($label) . ' <span class="text-muted">' . $idSuffix . '</span>';
                },
            ],
            [
                'attribute' => 'ipv4',
                'label'     => 'IP',
                'value'     => static function (ActionLog $model) {
                    return $model->ipv4 ? $model->ip : '';
                },
            ],
            [
                'attribute' => 'action',
                'filter'    => ActionLog::actionsFilter(),
                'value'     => static function (ActionLog $model) {
                    return $model->actionName;
                },
            ],
            'created_at:datetime',
            [
                'label'  => 'Before / After',
                'format' => 'raw',
                'value'  => function (ActionLog $model) {
                    $diff = ActionLog::diffRows($model->before, $model->after);
                    if ($diff !== []) {
                        $html = $this->render('_diff', [
                            'log'        => $model,
                            'diff'       => $diff,
                            'showRevert' => false,
                        ]);
                    } else {
                        $parts = [];
                        if ($model->before) {
                            $parts[] = '<pre class="mb-0">' . Html::encode(Json::encode(ActionLog::decodeSnapshot($model->before), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) . '</pre>';
                        }
                        if ($model->after) {
                            $parts[] = '<pre class="mb-0">' . Html::encode(Json::encode(ActionLog::decodeSnapshot($model->after), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) . '</pre>';
                        }
                        $html = $parts !== [] ? implode('', $parts) : '';
                    }
                    if ($html === '') {
                        return '';
                    }

                    return '<div style="max-height:300px;overflow:auto">' . $html . '</div>';
                },
            ],
            ['class' => ActionColumn::class, 'template' => '{view} {delete}'],
        ],
    ]) ?>

</div>
