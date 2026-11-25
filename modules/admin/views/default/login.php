<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\admin\models\AdminLoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Вход в админ-панель';
$this->params['fullWidth'] = true;
?>
<div class="admin-login-page"
     style="background-image: url('<?= Yii::getAlias('@web/images/layouts/mountain-field-clouds-sky.jpeg') ?>');">
    <div class="admin-login-shell">
        <div class="admin-ui-card admin-login-card">
            <h1 class="admin-login-card__title">Админ-панель</h1>
            <p class="admin-login-card__lead">Вход для администраторов</p>

            <?php $form = ActiveForm::begin([
                'id' => 'admin-login-form',
                'fieldConfig' => [
                    'options' => ['class' => 'mb-3'],
                    'inputOptions' => ['class' => 'form-control'],
                ],
            ]) ?>

            <?= $form->field($model, 'username')
                ->textInput([
                    'autofocus' => true,
                    'autocomplete' => 'username',
                ])
                ->label('Логин') ?>

            <?= $form->field($model, 'password')
                ->passwordInput(['autocomplete' => 'current-password'])
                ->label('Пароль') ?>

            <div class="form-check mb-3">
                <?= Html::activeCheckbox($model, 'rememberMe', [
                    'class' => 'form-check-input',
                    'id' => 'adminRememberMe',
                    'label' => false,
                ]) ?>
                <label class="form-check-label" for="adminRememberMe">Запомнить меня</label>
            </div>

            <?= Html::submitButton('Войти', [
                'class' => 'btn admin-btn-primary w-100',
                'name' => 'admin-login-button',
            ]) ?>

            <?php ActiveForm::end() ?>
        </div>

        <p class="admin-login-footer">
            &copy; <?= date('Y') ?> <?= Html::encode(Yii::$app->name) ?> · только для администраторов
        </p>
    </div>
</div>