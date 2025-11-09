<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

use app\modules\site\assets\SiteAsset;
use app\widgets\telegram\Telegram;

SiteAsset::register($this);
$section = Yii::$app->request->get('section');

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
	<?= $this->render('//layouts/_head') ?>
</head>
<body class="hold-transition layout-top-nav layout-navbar-fixed text-sm site">
	<?php $this->beginBody() ?>
	<div class="wrapper">
		<?= $this->render('_navbar', compact('section')) ?>
		<div class="content-wrapper">
			<?= $content ?>
		</div>
		<?= $this->render('_footer', compact('section')) ?>
	</div>
	<?= Telegram::widget() ?>
	<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
