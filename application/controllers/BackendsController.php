<?php

// SPDX-FileCopyrightText: 2026 Icinga GmbH <https://icinga.com>
// SPDX-License-Identifier: GPL-3.0-or-later

namespace Icinga\Module\Test5480\Controllers;

use GuzzleHttp\Psr7\ServerRequest;
use Icinga\Module\Test5480\Form\BackendForm;
use ipl\Html\Html;
use ipl\Web\Compat\CompatController;
use ipl\Web\Widget\Link;
use ipl\Web\Url;

/**
 * Demonstrates ConfigSectionForm with rename disabled.
 *
 * BackendForm sets allowRename = false as a class property, so edit forms
 * never show a name field. The section name is fixed after creation.
 * Deletion is still available on edit forms.
 */
class BackendsController extends CompatController
{
    public function indexAction(): void
    {
        $config = $this->Config('backends');

        $items = [];
        foreach ($config as $section => $_data) {
            $items[] = Html::tag(
                'li',
                null,
                new Link($section, Url::fromPath('test5480/backends/edit', ['name' => $section]))
            );
        }

        if (empty($items)) {
            $items[] = Html::tag('li', null, 'No backends yet.');
        }

        $this->addContent(Html::tag('ul', null, $items));
        $this->addContent(new Link('Create Backend', Url::fromPath('test5480/backends/create')));
    }

    public function createAction(): void
    {
        $form = new BackendForm($this->Config('backends'));
        $form->setCsrfCounterMeasureId('42')->handleRequest(ServerRequest::fromGlobals());
        $this->addContent($form);
    }

    public function editAction(): void
    {
        $section = $this->params->getRequired('name');

        $form = new BackendForm($this->Config('backends'), $section);

        // Rename is disabled in BackendForm (allowRename = false), so no ON_RENAME
        // listener needed. Wire up ON_DELETE to return to the list.
        $form->on(BackendForm::ON_DELETE, function () {
            $this->redirectNow('test5480/backends');
        });

        $form->setCsrfCounterMeasureId('42')->handleRequest(ServerRequest::fromGlobals());
        $this->addContent($form);
    }
}
