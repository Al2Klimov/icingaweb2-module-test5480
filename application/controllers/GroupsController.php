<?php

// SPDX-FileCopyrightText: 2026 Icinga GmbH <https://icinga.com>
// SPDX-License-Identifier: GPL-3.0-or-later

namespace Icinga\Module\Test5480\Controllers;

use GuzzleHttp\Psr7\ServerRequest;
use Icinga\Module\Test5480\Form\GroupForm;
use ipl\Html\Html;
use ipl\Web\Compat\CompatController;
use ipl\Web\Widget\Link;
use ipl\Web\Url;

/**
 * Demonstrates ConfigSectionForm with deletion disabled via the fluent setter.
 *
 * The controller calls $form->setAllowDeletion(false) before handleRequest(),
 * keeping the delete button off the edit form. Renaming is still allowed, so
 * ON_RENAME is wired up to redirect to the updated URL.
 */
class GroupsController extends CompatController
{
    public function indexAction(): void
    {
        $config = $this->Config('groups');

        $items = [];
        foreach ($config as $section => $_data) {
            $items[] = Html::tag(
                'li',
                null,
                new Link($section, Url::fromPath('test5480/groups/edit', ['name' => $section]))
            );
        }

        if (empty($items)) {
            $items[] = Html::tag('li', null, 'No groups yet.');
        }

        $this->addContent(Html::tag('ul', null, $items));
        $this->addContent(new Link('Create Group', Url::fromPath('test5480/groups/create')));
    }

    public function createAction(): void
    {
        $form = new GroupForm($this->Config('groups'));
        $form->setCsrfCounterMeasureId('42')->handleRequest(ServerRequest::fromGlobals());
        $this->addContent($form);
    }

    public function editAction(): void
    {
        $section = $this->params->getRequired('name');

        $form = (new GroupForm($this->Config('groups'), $section))
            ->setAllowDeletion(false);

        // No ON_DELETE listener since deletion is disabled.
        // Redirect to the new name's edit URL after a rename.
        $form->on(GroupForm::ON_RENAME, function (GroupForm $form, string $oldName, string $newName) {
            $this->redirectNow(Url::fromPath('test5480/groups/edit', ['name' => $newName]));
        });

        $form->setCsrfCounterMeasureId('42')->handleRequest(ServerRequest::fromGlobals());
        $this->addContent($form);
    }
}
