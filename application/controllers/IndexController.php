<?php

// SPDX-FileCopyrightText: 2026 Icinga GmbH <https://icinga.com>
// SPDX-License-Identifier: GPL-3.0-or-later

namespace Icinga\Module\Test5480\Controllers;

use ipl\Html\Html;
use ipl\Html\HtmlElement;
use ipl\Web\Compat\CompatController;
use ipl\Web\Widget\Link;
use ipl\Web\Url;

class IndexController extends CompatController
{
    public function indexAction(): void
    {
        $demos = [
            'test5480/profiles' => 'Profiles — full CRUD (create, rename, delete, ON_DELETE/ON_RENAME events)',
            'test5480/backends' => 'Backends — rename disabled (allowRename = false via class property)',
            'test5480/groups'   => 'Groups — deletion disabled (setAllowDeletion(false) via controller)',
        ];

        $items = [];
        foreach ($demos as $path => $label) {
            $items[] = new HtmlElement('li', null, new Link($label, Url::fromPath($path)));
        }

        $this->addContent(Html::tag('ul', null, $items));
    }
}
