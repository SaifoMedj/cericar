<?php
use app\assets\AppAsset;
use yii\helpers\Html;

AppAsset::register($this);
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<header class="topbar">
    <h1>CeriCar</h1>
    <nav class="main-nav">
        <a class="ajax-nav"
           href="#"
           data-url="<?= Yii::$app->urlManager->createUrl(['site/rechercher-voyage', 'nav' => 1]) ?>">Rechercher un voyage </a>
        <a class="ajax-nav"
           href="#"
           data-url="<?= Yii::$app->urlManager->createUrl(['site/compte', 'nav' => 1]) ?>">Mon compte </a>
        <a class="ajax-nav"
           href="#"
           data-url="<?= Yii::$app->urlManager->createUrl(['site/proposer', 'nav' => 1]) ?>">Proposer un voyge</a>
    </nav>
    <div class="user-area">
        <?php if (!Yii::$app->user->isGuest): ?>
            <div class="user-badge">
                <?= Html::encode(Yii::$app->user->identity->pseudo ?? 'Utilisateur') ?>
            </div>
            <button id="logout-btn" class="btn btn-outline-light btn-sm">Déconnexion</button>
        <?php endif; ?>
    </div>
</header>

<div class="container">
    <div class="notification-banner" id="notification-banner">
        <span id="notification-message"></span>
    </div>

    <div id="page-content">
        <?= $content ?>
    </div>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
