<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

use yii\helpers\Html;

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";

?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $url => $priority): ?>
  <url>
    <loc><?= Html::encode($base . $url) ?></loc>
    <priority><?= Html::encode($priority) ?></priority>
  </url>
<?php endforeach ?>
</urlset>
