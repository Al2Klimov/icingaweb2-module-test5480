<?php

// SPDX-FileCopyrightText: 2026 Icinga GmbH <https://icinga.com>
// SPDX-License-Identifier: GPL-3.0-or-later

namespace Icinga\Module\Test5480\Controllers;

use GuzzleHttp\Psr7\ServerRequest;
use Icinga\Module\Test5480\Form\ProfileForm;
use ipl\Html\Html;
use ipl\Web\Compat\CompatController;
use ipl\Web\Widget\Link;
use ipl\Web\Url;

/**
 * Demonstrates a full ConfigSectionForm lifecycle:
 *
 * - indexAction: lists all sections, links to create/edit
 * - createAction: create form (section = null), re-renders on success
 * - editAction: edit form with rename + delete, wires up ON_DELETE and ON_RENAME
 */
class ProfilesController extends CompatController
{
    public function indexAction(): void
    {
        $config = $this->Config('profiles');

        $items = [];
        foreach ($config as $section => $_data) {
            $items[] = Html::tag(
                'li',
                null,
                new Link($section, Url::fromPath('test5480/profiles/edit', ['name' => $section]))
            );
        }

        if (empty($items)) {
            $items[] = Html::tag('li', null, 'No profiles yet.');
        }

        $this->addContent(Html::tag('ul', null, $items));
        $this->addContent(new Link('Create Profile', Url::fromPath('test5480/profiles/create')));
    }

    public function createAction(): void
    {
        $form = new ProfileForm($this->Config('profiles'));
        $form->setCsrfCounterMeasureId('42')->handleRequest(ServerRequest::fromGlobals());
        $this->addContent($form);
    }

    public function editAction(): void
    {
        $section = $this->params->getRequired('name');

        $form = new ProfileForm($this->Config('profiles'), $section);

        $form->on(ProfileForm::ON_DELETE, function () {
            $this->redirectNow('test5480/profiles');
        });

        $form->on(ProfileForm::ON_RENAME, function (ProfileForm $form, string $oldName, string $newName) {
            $this->redirectNow(Url::fromPath('test5480/profiles/edit', ['name' => $newName]));
        });

        $form->setCsrfCounterMeasureId('42')->handleRequest(ServerRequest::fromGlobals());
        $this->addContent($form);
    }
}
